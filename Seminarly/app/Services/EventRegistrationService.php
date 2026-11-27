<?php
namespace App\Services;
use App\Models\{AuditLog, Event, Registration, Ticket, TicketType, User};
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class EventRegistrationService
{
    public function __construct(private TicketIssuanceService $tickets) {}
    public function registerParticipant(User $participant, int $eventId, int $ticketTypeId): Registration
    {
        return DB::transaction(function () use ($participant, $eventId, $ticketTypeId) {
            if (! $participant->is_active || $participant->role !== 'attendee') throw ValidationException::withMessages(['event' => 'This account is not permitted to register for events.']);
            $event = Event::query()->lockForUpdate()->findOrFail($eventId);
            $type = TicketType::query()->where('event_id', $event->id)->lockForUpdate()->findOrFail($ticketTypeId);
            if (! $event->isRegistrationOpen()) throw ValidationException::withMessages(['event' => 'Registration is closed or all seats have been taken.']);
            if (! $type->hasAvailableQuantity()) throw ValidationException::withMessages(['ticket_type_id' => 'This ticket type has sold out.']);
            $registration = Registration::query()
                ->where('user_id', $participant->id)
                ->where('event_id', $event->id)
                ->lockForUpdate()
                ->first();

            if ($registration?->status === 'confirmed') {
                throw ValidationException::withMessages(['event' => 'You already have a registration for this event.']);
            }

            if ($registration && $registration->ticket?->attendance()->exists()) {
                throw ValidationException::withMessages(['event' => 'You have already checked in to this event, so this registration cannot be restored.']);
            }

            if ($registration) {
                $registration->update(['status' => 'confirmed', 'registered_at' => now()]);
            } else {
                $registration = Registration::create(['user_id' => $participant->id, 'event_id' => $event->id, 'status' => 'confirmed', 'registered_at' => now()]);
            }
            $type->reserveTicket();
            if ($registration->ticket) {
                $this->tickets->reissueTicket($registration->ticket, $type);
            } else {
                $this->tickets->issueTicket($registration, $type);
            }
            AuditLog::create(['user_id' => $participant->id, 'action' => $registration->wasRecentlyCreated ? 'registration.created' : 'registration.restored', 'description' => ($registration->wasRecentlyCreated ? 'Registered for ' : 'Re-registered for ').$event->title]);
            return $registration->load('ticket.ticketType', 'event');
        });
    }
    public function cancel(Registration $registration, User $actor): void
    {
        DB::transaction(function () use ($registration, $actor) {
            $registration = Registration::query()->lockForUpdate()->findOrFail($registration->id);
            if ($registration->status !== 'confirmed') throw ValidationException::withMessages(['registration' => 'This registration is already cancelled.']);
            if ($registration->ticket?->attendance()->exists()) throw ValidationException::withMessages(['registration' => 'A checked-in registration cannot be cancelled.']);
            if ($registration->event->start_date->isPast()) throw ValidationException::withMessages(['registration' => 'Past event registrations cannot be cancelled.']);
            $registration->update(['status' => 'cancelled']); $registration->ticket?->update(['status' => 'cancelled']);
            AuditLog::create(['user_id' => $actor->id, 'action' => 'registration.cancelled', 'description' => 'Cancelled registration #'.$registration->id]);
        });
    }
}
