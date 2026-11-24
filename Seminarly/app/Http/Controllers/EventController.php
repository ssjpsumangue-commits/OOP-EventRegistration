<?php
namespace App\Http\Controllers;
use App\Models\{AuditLog, Event, Speaker};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class EventController extends Controller
{
    public function index(Request $request)
    {
        $query = Event::with(['speakers','ticketTypes'])->withCount(['registrations as confirmed_count'=>fn($q)=>$q->where('status','confirmed')])->where('status','published')->where('end_date','>=',now())->orderBy('start_date');
        if ($request->filled('q')) $query->where(fn($q)=>$q->where('title','like','%'.$request->q.'%')->orWhere('venue','like','%'.$request->q.'%')->orWhere('category','like','%'.$request->q.'%'));
        if ($request->filled('category')) $query->where('category',$request->category);
        if ($request->filled('month')) $query->whereMonth('start_date',$request->month);
        $events = $query->paginate(9)->withQueryString();
        return view('events.index',['events'=>$events,'categories'=>Event::where('status','published')->where('end_date','>=',now())->distinct()->orderBy('category')->pluck('category')]);
    }
    public function show(Event $event)
    {
        abort_unless($event->status === 'published' || auth()->user()?->isStaff(),404);
        $event->load(['speakers','schedules','ticketTypes']);
        return view('events.show',compact('event'));
    }
    public function manage(Request $request)
    {
        $this->staff(); $query=Event::withCount('registrations')->latest('start_date');
        if($request->filled('q')) $query->where('title','like','%'.$request->q.'%');
        if($request->filled('status')) $query->where('status',$request->status);
        return view('admin.events.index',['events'=>$query->paginate(12)->withQueryString()]);
    }
    public function create() { $this->staff(); return view('admin.events.form',['event'=>new Event(),'speakers'=>Speaker::orderBy('name')->get()]); }
    public function store(Request $request)
    {
        $this->staff(); $data=$this->validateEvent($request); unset($data['price'], $data['speakers']);
        $event=DB::transaction(function() use($data) { $event=Event::create($data); $event->ticketTypes()->create(['name'=>'General admission','price'=>request('price',0),'quantity'=>$event->capacity]); return $event; });
        $this->syncSpeakers($event,$request); $this->audit('event.created','Created '.$event->title);
        return redirect()->route('admin.events.edit',$event)->with('success','Event created. Add sessions and ticket options from the event editor.');
    }
    public function edit(Event $event) { $this->staff(); $event->load('speakers','ticketTypes','schedules'); return view('admin.events.form',['event'=>$event,'speakers'=>Speaker::orderBy('name')->get()]); }
    public function update(Request $request, Event $event)
    {
        $this->staff(); $data=$this->validateEvent($request);
        if ((int)$data['capacity'] < $event->registrations()->where('status','confirmed')->count()) throw \Illuminate\Validation\ValidationException::withMessages(['capacity'=>'Capacity cannot be lower than the confirmed registrations.']);
        unset($data['price'], $data['speakers']); $event->update($data); $this->syncSpeakers($event,$request);
        $event->ticketTypes()->first()?->update(['price'=>$request->input('price',0),'quantity'=>$event->capacity]);
        $this->audit('event.updated','Updated '.$event->title);
        return back()->with('success','Event details saved.');
    }
    public function destroy(Event $event)
    {
        $this->staff(); abort_if($event->registrations()->exists(),422,'Events with registrations cannot be removed.');
        $title=$event->title; $event->delete(); $this->audit('event.deleted','Removed '.$title);
        return back()->with('success','Event removed.');
    }
    public function addSchedule(Request $request, Event $event)
    {
        $this->staff(); $data=$request->validate(['session_title'=>'required|string|max:150','start_time'=>'required|date','end_time'=>'required|date|after:start_time','room'=>'nullable|string|max:120']);
        $event->schedules()->create($data); $this->audit('schedule.created','Added a session to '.$event->title); return back()->with('success','Session added to the program.');
    }
    public function deleteSchedule(Event $event, int $schedule)
    {
        $this->staff(); $event->schedules()->findOrFail($schedule)->delete(); return back()->with('success','Session removed.');
    }
    public function updateSchedule(Request $request, Event $event, int $schedule)
    {
        $this->staff(); $data=$request->validate(['session_title'=>'required|string|max:150','start_time'=>'required|date','end_time'=>'required|date|after:start_time','room'=>'nullable|string|max:120']);
        $event->schedules()->findOrFail($schedule)->update($data); return back()->with('success','Session updated.');
    }
    private function validateEvent(Request $request): array
    {
        return $request->validate(['title'=>'required|string|max:180','description'=>'required|string|max:5000','category'=>'required|string|max:80','venue'=>'required|string|max:180','start_date'=>'required|date','end_date'=>'required|date|after:start_date','registration_deadline'=>'required|date|before_or_equal:start_date','capacity'=>'required|integer|min:1|max:100000','status'=>'required|in:draft,published,cancelled','cover_color'=>'nullable|string|regex:/^#[0-9a-fA-F]{6}$/','price'=>'nullable|numeric|min:0|max:100000','speakers'=>'nullable|array','speakers.*'=>'exists:speakers,id']);
    }
    private function syncSpeakers(Event $event, Request $request): void { $event->speakers()->sync($request->input('speakers',[])); }
    private function audit(string $action,string $description): void { AuditLog::create(['user_id'=>auth()->id(),'action'=>$action,'description'=>$description]); }
    private function staff(): void { abort_unless(auth()->check() && auth()->user()->isStaff(),403); }
}
