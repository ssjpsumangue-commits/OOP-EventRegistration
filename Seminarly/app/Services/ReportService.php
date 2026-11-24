<?php
namespace App\Services;
use App\Reports\ReportGenerator;
class ReportService { public function createReport(ReportGenerator $generator, array $filters = []): array { return $generator->generateReport($filters); } }
