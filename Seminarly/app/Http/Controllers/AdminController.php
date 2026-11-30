<?php
namespace App\Http\Controllers;
use App\Models\{AuditLog,Attendance,Event,Registration,Speaker,Ticket,User};
use App\Models\TicketType;
use App\Reports\{AttendanceReportGenerator,RegistrationReportGenerator};
use App\Services\{AttendanceService,ReportService};
use Illuminate\Http\Request;

class AdminController extends Controller
{
    private function staff(): void { abort_unless(auth()->check()&&auth()->user()->isStaff(),403); }
    private function administrator(): void { abort_unless(auth()->check()&&auth()->user()->role==='admin',403); }
    public function dashboard()
    {
        $this->staff();
        return view('admin.dashboard',['stats'=>['events'=>Event::where('status','published')->count(),'registrations'=>Registration::where('status','confirmed')->count(),'attendees'=>User::where('role','attendee')->count(),'checked_in'=>Attendance::count()],'events'=>Event::withCount(['registrations as confirmed_count'=>fn($q)=>$q->where('status','confirmed')])->orderBy('start_date')->limit(5)->get(),'activity'=>AuditLog::with('user')->latest()->limit(6)->get()]);
    }
    public function attendees(Request $request)
    {
        $this->staff(); $query=User::where('role','attendee')->withCount('registrations')->orderBy('name');
        if($request->filled('q')) $query->where(fn($q)=>$q->where('name','like','%'.$request->q.'%')->orWhere('email','like','%'.$request->q.'%'));
        return view('admin.attendees',['attendees'=>$query->paginate(15)->withQueryString()]);
    }
    public function users(Request $request)
    {
        $this->administrator(); $query=User::withCount('registrations')->orderBy('name');
        if($request->filled('q')) $query->where(fn($q)=>$q->where('name','like','%'.$request->q.'%')->orWhere('email','like','%'.$request->q.'%'));
        return view('admin.users',['users'=>$query->paginate(15)->withQueryString()]);
    }
    public function updateUser(Request $request, User $user)
    {
        $this->administrator(); $data=$request->validate(['role'=>'required|in:attendee,staff,admin','is_active'=>'required|boolean']);
        abort_if($user->id===auth()->id() && ($data['role']!=='admin' || ! $data['is_active']),422,'You cannot remove your own admin access.');
        $user->update($data); AuditLog::create(['user_id'=>auth()->id(),'action'=>'user.updated','description'=>'Updated access for '.$user->name]);
        return back()->with('success','Account access updated.');
    }
    public function speakers(Request $request)
    {
        $this->staff(); $query=Speaker::withCount('events')->orderBy('name');
        if($request->filled('q')) $query->where(fn($q)=>$q->where('name','like','%'.$request->q.'%')->orWhere('specialization','like','%'.$request->q.'%'));
        return view('admin.speakers',['speakers'=>$query->paginate(15)->withQueryString()]);
    }
    public function saveSpeaker(Request $request, ?Speaker $speaker=null)
    {
        $this->staff(); $data=$request->validate(['name'=>'required|string|max:150','specialization'=>'nullable|string|max:150','biography'=>'nullable|string|max:3000']);
        $speaker ? $speaker->update($data) : $speaker=Speaker::create($data);
        AuditLog::create(['user_id'=>auth()->id(),'action'=>'speaker.saved','description'=>'Saved speaker '.$speaker->name]); return back()->with('success','Speaker saved.');
    }
    public function deleteSpeaker(Speaker $speaker)
    {
        $this->staff(); $speaker->events()->detach(); $speaker->delete(); return back()->with('success','Speaker removed.');
    }
    public function saveTicketType(Request $request, Event $event, ?TicketType $ticketType=null)
    {
        $this->staff();
        if ($ticketType) abort_unless($ticketType->event_id===$event->id,404);
        $data=$request->validate(['name'=>'required|string|max:80','price'=>'required|numeric|min:0|max:100000','quantity'=>'required|integer|min:1|max:100000']);
        if ($ticketType && (int)$data['quantity'] < $ticketType->tickets()->where('status','valid')->count()) throw \Illuminate\Validation\ValidationException::withMessages(['quantity'=>'Quantity cannot be lower than the tickets already issued.']);
        if ($ticketType) $ticketType->update($data); else $event->ticketTypes()->create($data);
        AuditLog::create(['user_id'=>auth()->id(),'action'=>'ticket_type.saved','description'=>'Updated ticket options for '.$event->title]);
        return back()->with('success','Ticket option saved.');
    }
    public function deleteTicketType(Event $event, TicketType $ticketType)
    {
        $this->staff(); abort_unless($ticketType->event_id===$event->id,404);
        abort_if($ticketType->tickets()->exists(),422,'This ticket option has already been used.'); $ticketType->delete();
        return back()->with('success','Ticket option removed.');
    }
    public function checkin(Request $request)
    {
        $this->staff();
        $ticket = null;
        if ($request->filled('ticket_code')) {
            $request->validate(['ticket_code'=>'required|string|max:50']);
            $ticket = Ticket::with(['registration.user','registration.event','ticketType','attendance'])
                ->where('ticket_code', strtoupper(trim($request->ticket_code)))->first();
        }
        return view('admin.checkin',[
            'ticket'=>$ticket,
            'lookupAttempted'=>$request->filled('ticket_code'),
            'recent'=>Attendance::with(['ticket.registration.user','ticket.registration.event'])->latest('check_in_time')->limit(8)->get(),
        ]);
    }
    public function checkinStore(Request $request, AttendanceService $service)
    {
        $this->staff(); $data=$request->validate(['ticket_code'=>'required|string|max:50','payment_method'=>'nullable|in:cash,gcash']);
        $attendance=$service->checkIn($data['ticket_code'],auth()->user(),$data['payment_method'] ?? null);
        return redirect()->route('admin.checkin')->with('success','Payment recorded and '.$attendance->ticket->registration->user->name.' checked in. Attendance certificate issued.');
    }
    public function cashflow(Request $request)
    {
        $this->staff();
        $filters = $request->validate([
            'event_id'=>'nullable|exists:events,id',
            'payment_method'=>'nullable|in:cash,gcash',
            'from'=>'nullable|date',
            'to'=>'nullable|date|after_or_equal:from',
        ]);
        $query = Registration::query()
            ->whereNotNull('registrations.paid_at')
            ->whereNotNull('registrations.payment_amount')
            ->with(['user','event','ticket.ticketType','paidBy']);
        if (! empty($filters['event_id'])) $query->where('event_id',$filters['event_id']);
        if (! empty($filters['payment_method'])) $query->where('payment_method',$filters['payment_method']);
        if (! empty($filters['from'])) $query->whereDate('paid_at','>=',$filters['from']);
        if (! empty($filters['to'])) $query->whereDate('paid_at','<=',$filters['to']);

        $totals = [
            'cash'=>(float)(clone $query)->where('payment_method','cash')->sum('payment_amount'),
            'gcash'=>(float)(clone $query)->where('payment_method','gcash')->sum('payment_amount'),
            'all'=>(float)(clone $query)->sum('payment_amount'),
            'count'=>(clone $query)->count(),
        ];
        return view('admin.cashflow',[
            'payments'=>$query->latest('paid_at')->paginate(20)->withQueryString(),
            'totals'=>$totals,
            'events'=>Event::orderByDesc('start_date')->get(),
            'filters'=>$filters,
        ]);
    }
    public function reports(Request $request, ReportService $reports)
    {
        $this->staff(); $request->validate(['type'=>'nullable|in:registrations,attendance','event_id'=>'nullable|exists:events,id','from'=>'nullable|date','to'=>'nullable|date|after_or_equal:from']);
        $type=$request->input('type','registrations'); $generator=$type==='attendance'?new AttendanceReportGenerator:new RegistrationReportGenerator;
        return view('admin.reports',['report'=>$reports->createReport($generator,$request->only('event_id','from','to')),'type'=>$type,'events'=>Event::orderByDesc('start_date')->get(),'filters'=>$request->only('event_id','from','to')]);
    }
}
