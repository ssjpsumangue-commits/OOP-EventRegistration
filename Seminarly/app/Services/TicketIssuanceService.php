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
        $code = 'SM-'.$registration->event_id.'-'.Str::upper(Str::random(8));
        $path = 'ticket-marks/'.$code.'.svg';
        $ticket = Ticket::create(['registration_id' => $registration->id, 'ticket_type_id' => $type->id, 'ticket_code' => $code, 'qr_code' => $path, 'status' => 'valid']);
        Storage::disk('public')->put($path, $this->codes->generate($code));
        return $ticket;
    }
}
