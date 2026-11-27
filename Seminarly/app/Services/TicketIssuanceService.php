<?php
namespace App\Services;
use App\Contracts\QRCodeGeneratorInterface;
use App\Models\{Registration, Ticket, TicketType};
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;

class TicketIssuanceService
{
    public function __construct(private QRCodeGeneratorInterface $codes) {}
    public function issueTicket(Registration $registration, TicketType $type): Ticket
    {
        [$code, $path] = $this->newTicketMark($registration);
        $ticket = Ticket::create(['registration_id' => $registration->id, 'ticket_type_id' => $type->id, 'ticket_code' => $code, 'qr_code' => $path, 'status' => 'valid']);
        Storage::disk('public')->put($path, $this->codes->generate($code));
        return $ticket;
    }

    public function reissueTicket(Ticket $ticket, TicketType $type): Ticket
    {
        $oldPath = $ticket->qr_code;
        [$code, $path] = $this->newTicketMark($ticket->registration);
        Storage::disk('public')->put($path, $this->codes->generate($code));
        $ticket->update(['ticket_type_id' => $type->id, 'ticket_code' => $code, 'qr_code' => $path, 'status' => 'valid']);
        if ($oldPath && $oldPath !== $path) Storage::disk('public')->delete($oldPath);
        return $ticket->refresh();
    }

    private function newTicketMark(Registration $registration): array
    {
        $code = 'SM-'.$registration->event_id.'-'.Str::upper(Str::random(8));
        return [$code, 'ticket-marks/'.$code.'.svg'];
    }
}
