<?php
namespace App\Reports;
abstract class ReportGenerator { abstract public function generateReport(array $filters = []): array; }
