<?php
namespace App\Reports;
use App\Models\Attendance;
class AttendanceReportGenerator extends ReportGenerator
{
    public function generateReport(array $filters = []): array
    {
        $query = Attendance::with(['ticket.registration.user','ticket.registration.event','certificate']);
        if (! empty($filters['event_id'])) $query->whereHas('ticket.registration', fn($q) => $q->where('event_id', $filters['event_id']));
        if (! empty($filters['from'])) $query->whereDate('check_in_time', '>=', $filters['from']);
        if (! empty($filters['to'])) $query->whereDate('check_in_time', '<=', $filters['to']);
        return ['title'=>'Attendance report','rows'=>$query->latest('check_in_time')->get(),'total'=>$query->count()];
    }
}
