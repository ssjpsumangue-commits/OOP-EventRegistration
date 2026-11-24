<?php
namespace App\Reports;
use App\Models\Registration;
class RegistrationReportGenerator extends ReportGenerator
{
    public function generateReport(array $filters = []): array
    {
        $query = Registration::with(['user','event','ticket.ticketType']);
        if (! empty($filters['event_id'])) $query->where('event_id', $filters['event_id']);
        if (! empty($filters['from'])) $query->whereDate('registered_at', '>=', $filters['from']);
        if (! empty($filters['to'])) $query->whereDate('registered_at', '<=', $filters['to']);
        return ['title'=>'Registration report','rows'=>$query->latest('registered_at')->get(),'total'=>$query->count()];
    }
}
