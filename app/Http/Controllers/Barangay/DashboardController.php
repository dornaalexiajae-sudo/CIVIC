<?php

namespace App\Http\Controllers\Barangay;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\DispatchReportRequest;
use App\Http\Requests\Admin\RejectReportRequest;
use App\Models\Report;
use App\Models\WorkOrder;
use App\Services\ReportWorkflow;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

/**
 * Barangay portal: a barangay official (users.role = barangay) sees only reports whose
 * reports.barangay matches users.barangay, and can verify, reject and dispatch them.
 * Approving repair proof stays with the City admin.
 */
class DashboardController extends Controller
{
    private const ACTIVE = ['pending', 'in_review', 'in_progress'];

    public function __construct(private ReportWorkflow $workflow) {}

    public function index(Request $request): View
    {
        $barangay = (string) $request->user()->barangay;

        $filter = $request->query('status');
        $filters = [...Report::STATUSES, 'blocked', 'urgent'];
        if (! in_array($filter, $filters, true)) {
            $filter = null;
        }

        $mine = fn () => Report::query()->where('barangay', $barangay);

        $reports = $mine()
            ->with('latestWorkOrder')
            ->when($filter === 'blocked', fn (Builder $q) => $q->whereHas('workOrders', fn (Builder $w) => $this->blockedScope($w)))
            ->when($filter === 'urgent', fn (Builder $q) => $q->where('priority', 'urgent')->whereIn('status', self::ACTIVE))
            ->when($filter && ! in_array($filter, ['blocked', 'urgent'], true), fn (Builder $q) => $q->where('status', $filter))
            ->orderByRaw("CASE WHEN priority = 'urgent' THEN 0 ELSE 1 END")
            ->latest()
            ->paginate(15)
            ->withQueryString();

        $counts = $mine()->select('status', DB::raw('count(*) as total'))->groupBy('status')->pluck('total', 'status');

        $upcoming = WorkOrder::query()
            ->with('report')
            ->whereHas('report', fn (Builder $q) => $q->where('barangay', $barangay))
            ->whereIn('status', ['assigned', 'in_progress'])
            ->where('review_status', '!=', 'approved')
            ->orderByRaw('COALESCE(scheduled_at, created_at)')
            ->limit(6)
            ->get();

        return view('admin.reports', [
            'portal' => 'barangay',
            'barangayName' => $barangay,
            'reports' => $reports,
            'units' => Report::UNITS,
            'filter' => $filter,
            'counts' => $counts,
            'urgentCount' => $mine()->where('priority', 'urgent')->whereIn('status', self::ACTIVE)->count(),
            'blockedCount' => WorkOrder::query()
                ->where(fn (Builder $w) => $this->blockedScope($w))
                ->whereHas('report', fn (Builder $q) => $q->where('barangay', $barangay))
                ->distinct()->count('report_id'),
            'blockReasons' => WorkOrder::BLOCK_REASONS,
            'summary' => [
                'needsAction' => ($counts['pending'] ?? 0) + ($counts['in_review'] ?? 0),
                'inProgress' => (int) ($counts['in_progress'] ?? 0),
                'resolvedThisMonth' => $mine()->where('resolved_at', '>=', now()->startOfMonth())->count(),
                'total' => (int) $counts->sum(),
            ],
            'upcoming' => $upcoming,
        ]);
    }

    /** Barangay confirms a report in its area is real (pending -> in_review). */
    public function verifyReport(Request $request, Report $report): RedirectResponse
    {
        $this->ensureInBarangay($request, $report);

        if ($report->status !== 'pending') {
            return back()->withErrors(['report' => 'Only reports waiting for review can be verified.']);
        }

        $this->workflow->verify($report, $request->user());

        return back()->with('success', "{$report->reference_code} verified. You can now dispatch a crew.");
    }

    public function rejectReport(RejectReportRequest $request, Report $report): RedirectResponse
    {
        $this->ensureInBarangay($request, $report);

        if (! in_array($report->status, ['pending', 'in_review'], true)) {
            return back()->withErrors(['report' => 'Only reports that have not been dispatched can be rejected.']);
        }

        $this->workflow->reject($report, $request->user(), $request->validated('rejection_reason'));

        return back()->with('success', "{$report->reference_code} rejected.");
    }

    public function dispatchReport(DispatchReportRequest $request, Report $report): RedirectResponse
    {
        $this->ensureInBarangay($request, $report);

        if ($report->status !== 'in_review') {
            return back()->withErrors(['report' => 'Verify this report before dispatching a crew.']);
        }

        $data = $request->validated();
        $this->workflow->dispatch($report, $request->user(), $data['assigned_unit'], $data['note'] ?? null, $data['scheduled_for'] ?? null);

        return back()->with('success', "{$report->reference_code} dispatched to {$data['assigned_unit']}.");
    }

    /** Officials only act on reports inside their own barangay. */
    private function ensureInBarangay(Request $request, Report $report): void
    {
        $barangay = $request->user()->barangay;

        abort_if(! $barangay || $report->barangay !== $barangay, 404);
    }

    private function blockedScope(Builder $query): Builder
    {
        return $query->whereNotNull('blocked_at')
            ->where('status', '!=', 'completed')
            ->where('review_status', '!=', 'submitted');
    }
}
