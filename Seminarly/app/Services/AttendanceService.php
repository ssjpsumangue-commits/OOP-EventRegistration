<?php
namespace App\Services;
use App\Models\{Attendance, AuditLog, Certificate, Ticket, User};
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class AttendanceService
{
    public function checkIn(string $code, User $staff, ?string $paymentMethod = null): Attendance
    {
        return DB::transaction(function () use ($code, $staff, $paymentMethod) {
            $ticket = Ticket::where('ticket_code', strtoupper(trim($code)))->lockForUpdate()->first();
            if (! $ticket || $ticket->status !== 'valid' || ! $ticket->registration->isEligible()) throw ValidationException::withMessages(['ticket_code' => 'Ticket not found or no longer valid.']);
            if ($ticket->attendance()->exists()) throw ValidationException::withMessages(['ticket_code' => 'This ticket has already been checked in.']);
            $registration = $ticket->registration;
            $amount = $ticket->ticketType->calculatePrice();
            if ($amount > 0 && ! in_array($paymentMethod, ['cash', 'gcash'], true)) {
                throw ValidationException::withMessages(['payment_method' => 'Select Cash or GCash to record this payment before check-in.']);
            }
            if ($registration->paid_at) {
                throw ValidationException::withMessages(['ticket_code' => 'Payment has already been recorded for this ticket.']);
            }
            if ($amount > 0) {
                $registration->update(['payment_method'=>$paymentMethod, 'payment_amount'=>$amount, 'paid_by'=>$staff->id, 'paid_at'=>now()]);
                AuditLog::create(['user_id'=>$staff->id, 'action'=>'payment.recorded', 'description'=>'Recorded '.strtoupper($paymentMethod).' payment of ₱'.number_format($amount, 2).' for ticket '.$ticket->ticket_code]);
            }
            $attendance = Attendance::create(['ticket_id' => $ticket->id, 'staff_id' => $staff->id, 'check_in_time' => now(), 'status' => 'checked_in']);
            Certificate::create(['attendance_id' => $attendance->id, 'certificate_code' => 'CERT-'.strtoupper(bin2hex(random_bytes(4))), 'issued_at' => now()]);
            AuditLog::create(['user_id' => $staff->id, 'action' => 'attendance.checked_in', 'description' => 'Checked in ticket '.$ticket->ticket_code]);
            return $attendance->load('ticket.registration.user', 'ticket.registration.event', 'certificate');
        });
    }
}
