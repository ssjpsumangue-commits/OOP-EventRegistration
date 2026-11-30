<?php
namespace App\Http\Controllers;
use App\Contracts\QRCodeGeneratorInterface;
use App\Models\{Event,Registration,Ticket};
use App\Services\EventRegistrationService;
use Illuminate\Http\Request;

class RegistrationController extends Controller
{
    public function store(Request $request, Event $event, EventRegistrationService $service)
    {
        abort_unless(auth()->user()->role==='attendee',403);
        $data=$request->validate(['ticket_type_id'=>'required|integer']);
        $service->registerParticipant(auth()->user(),$event->id,(int)$data['ticket_type_id']);
        return redirect()->route('my-tickets')->with('success','You’re registered. Your ticket is ready.');
    }
    public function index()
    {
        $registrations=auth()->user()->registrations()->where('status','confirmed')->whereHas('ticket', fn($query) => $query->where('status','valid'))->with(['event','ticket.ticketType','ticket.attendance.certificate'])->latest('registered_at')->paginate(10);
        return view('tickets.index',compact('registrations'));
    }
    public function cancel(Registration $registration, EventRegistrationService $service)
    {
        abort_unless($registration->user_id===auth()->id() || auth()->user()->isStaff(),403);
        $service->cancel($registration,auth()->user()); return back()->with('success','Registration cancelled.');
    }
    public function ticket(Ticket $ticket, QRCodeGeneratorInterface $markGenerator)
    {
        $ticket->loadMissing('registration');
        abort_unless($ticket->status === 'valid' && $ticket->registration->status === 'confirmed',404);
        abort_unless($ticket->registration->user_id===auth()->id() || auth()->user()->isStaff(),403);
        $ticket->load('registration.user','registration.event','ticketType','attendance.certificate');
        $ticketMark = 'data:image/svg+xml;base64,'.base64_encode($markGenerator->generate($ticket->ticket_code));
        return view('tickets.show',compact('ticket','ticketMark'));
    }
    public function certificate(Ticket $ticket)
    {
        abort_unless($ticket->registration->user_id===auth()->id() || auth()->user()->isStaff(),403);
        $ticket->load('registration.user','registration.event','attendance.staff','attendance.certificate');
        abort_unless($ticket->attendance?->certificate,404);
        return view('tickets.certificate',compact('ticket'));
    }
}
