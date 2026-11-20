<?php

namespace App\Http\Controllers\Barangay;

use App\Http\Controllers\Controller;
use App\Models\Report;
use App\Support\BarangayReports;
use Carbon\CarbonInterface;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Symfony\Component\HttpFoundation\StreamedResponse;

/**
 * Download the barangay queue as a CSV, with the same tab, search and category filters as the screen.
 * Staff fields only: no reporter name, phone or IP, because the file leaves the system.
 */
class ReportExportController extends Controller
{
    private const HEADINGS = ['Reference', 'Category', 'Status', 'Priority', 'Location', 'Landmark', 'Description', 'Reported', 'Verified', 'Crew', 'Visit day', 'Resolved'];

    public function __invoke(Request $request): StreamedResponse
    {
        $barangay = (string) $request->user()->barangay;

        $query = BarangayReports::query($barangay, Report::normalizeStreamFilter($request->query('status')), BarangayReports::criteria($request))
            ->with('latestWorkOrder')
            ->urgentFirst();

        $fileName = 'civicpatrol-'.Str::slug($barangay).'-reports-'.now('Asia/Manila')->format('Y-m-d').'.csv';

        return response()->streamDownload(function () use ($query) {
            $out = fopen('php://output', 'w');
            fwrite($out, "\xEF\xBB\xBF"); // so Excel opens it as UTF-8
            fputcsv($out, self::HEADINGS, escape: '');

            $manila = fn (?CarbonInterface $date): string => $date?->copy()->setTimezone('Asia/Manila')->format('Y-m-d H:i') ?? '';

            foreach ($query->cursor() as $report) {
                fputcsv($out, array_map($this->safeCell(...), [
                    $report->reference_code,
                    $report->category_label,
                    Report::STATUS_LABELS[$report->status] ?? $report->status,
                    $report->priority,
                    $report->location_details,
                    $report->landmark,
                    $report->description,
                    $manila($report->created_at),
                    $manila($report->verified_at),
                    $report->assigned_unit,
                    $manila($report->latestWorkOrder?->scheduled_at),
                    $manila($report->resolved_at),
                ]), escape: '');
            }

            fclose($out);
        }, $fileName, ['Content-Type' => 'text/csv; charset=UTF-8']);
    }

    /** Stops a resident's text from running as a spreadsheet formula (=, +, -, @ at the start of a cell). */
    private function safeCell(?string $value): string
    {
        $value = (string) $value;

        return $value !== '' && in_array($value[0], ['=', '+', '-', '@', "\t", "\r"], true) ? "'".$value : $value;
    }
}
