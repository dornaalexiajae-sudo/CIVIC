<?php

namespace App\Http\Controllers\Barangay;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\DispatchReportRequest;
use App\Http\Requests\Admin\RejectReportRequest;
use App\Http\Requests\Barangay\StoreReportNoteRequest;
use App\Models\Report;
use App\Models\WorkOrder;
use App\Services\ReportWorkflow;
use App\Support\BarangayReports;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

/**
 * Barangay portal: a barangay official (users.role = barangay) sees only reports whose
 * reports.barangay matches users.barangay, and can verify and reject them. Dispatching (and
 * reassigning) a crew needs the City admin to forward the report first (Report::dispatchAllowedFor()).
 * Approving repair proof stays with the City admin.
 */
class DashboardController extends Controller
{
    /** Shown when a barangay tries to send a crew for a report the City has not forwarded. */
    public const NOT_FORWARDED = 'The City has not forwarded this report to your barangay yet, so only the City can send a crew for now.';

    public function __construct(private ReportWorkflow $workflow) {}

    /** The full report queue for this barangay: status tabs, search and category filter. */
    public function reports(Request $request): View
    {
        $barangay = (string) $request->user()->barangay;
        $filter = Report::normalizeStreamFilter($request->query('status'));
        $criteria = BarangayReports::criteria($request);

        $mine = fn () => Report::query()->where('barangay', $barangay);

        $reports = BarangayReports::query($barangay, $filter, $criteria)
            ->with(['latestWorkOrder', 'duplicateOf:id,reference_code', 'photos'])
            ->withCount('duplicates')
            ->urgentFirst()
            ->paginate(15)
            ->withQueryString();

        $counts = $mine()->select('status', DB::raw('count(*) as total'))->groupBy('status')->pluck('total', 'status');

        return view('admin.reports', [
            'portal' => 'barangay',
            'barangayName' => $barangay,
            'reports' => $reports,
            'units' => Report::UNITS,
            'filter' => $filter,
            'search' => $criteria['q'],
            'category' => $criteria['category'],
            'categories' => Report::CATEGORIES,
            'counts' => $counts,
            'urgentCount' => $mine()->urgentOpen()->count(),
            'blockedCount' => $mine()->blocked()->count(),
            'overdueCount' => $mine()->overdue()->count(),
            'forwardedCount' => $mine()->streamFilter('forwarded')->count(),
            'blockReasons' => WorkOrder::BLOCK_REASONS,
        ]);
    }

    /** Staff history of one report in this barangay (same page as the City admin's, plus staff notes). */
    public function showReport(Request $request, Report $report): View
    {
        $this->ensureInBarangay($request, $report);

        return view('admin.report-history', [
            'portal' => 'barangay',
            'report' => $report->loadHistory()->load(['notes' => fn ($notes) => $notes->latest()->latest('id')->with('author:id,name')]),
            'blockReasons' => WorkOrder::BLOCK_REASONS,
        ]);
    }

    /** Add a staff-only note to a report in this barangay. */
    public function storeNote(StoreReportNoteRequest $request, Report $report): RedirectResponse
    {
        $this->ensureInBarangay($request, $report);

        $report->notes()->create(['user_id' => $request->user()->id, 'body' => trim($request->validated('body'))]);

        return back()->with('success', 'Note saved. Only staff can see it.');
    }

    /** Barangay confirms a report in its area is real (pending -> in_review). */
    public function verifyReport(Request $request, Report $report): RedirectResponse
    {
        $this->ensureInBarangay($request, $report);

        if (! $report->canBeVerified()) {
            return back()->withErrors(['report' => 'Only reports waiting for review can be verified.']);
        }

        $this->workflow->verify($report, $request->user());

        return back()->with('success', "{$report->reference_code} verified. You can now dispatch a crew.");
    }

    public function rejectReport(RejectReportRequest $request, Report $report): RedirectResponse
    {
        $this->ensureInBarangay($request, $report);

        if (! $report->canBeRejected()) {
            return back()->withErrors(['report' => 'Only reports that have not been dispatched can be rejected.']);
        }

        $this->workflow->reject($report, $request->user(), $request->validated('rejection_reason'));

        return back()->with('success', "{$report->reference_code} rejected.");
    }

    /** Close a flagged report in this barangay as a duplicate of the original. */
    public function mergeDuplicate(Request $request, Report $report): RedirectResponse
    {
        $this->ensureInBarangay($request, $report);

        if (! $report->isPossibleDuplicate()) {
            return back()->withErrors(['report' => 'Only reports flagged as a possible duplicate and not yet dispatched can be merged.']);
        }

        $this->workflow->mergeDuplicate($report, $request->user());

        return back()->with('success', "{$report->reference_code} merged into {$report->duplicateOf->reference_code}.");
    }

    /** Clear the duplicate flag on a report in this barangay. */
    public function dismissDuplicate(Request $request, Report $report): RedirectResponse
    {
        $this->ensureInBarangay($request, $report);

        $this->workflow->dismissDuplicate($report);

        return back()->with('success', "{$report->reference_code} kept as its own report.");
    }

    public function dispatchReport(DispatchReportRequest $request, Report $report): RedirectResponse
    {
        $this->ensureInBarangay($request, $report);

        if (! $report->dispatchAllowedFor($request->user())) {
            return back()->withErrors(['report' => self::NOT_FORWARDED]);
        }

        if (! $report->canBeDispatched()) {
            return back()->withErrors(['report' => 'Verify this report before dispatching a crew.']);
        }

        $data = $request->validated();
        $this->workflow->dispatch($report, $request->user(), $data['assigned_unit'], $data['note'] ?? null, $data['scheduled_for'] ?? null);

        return back()->with('success', "{$report->reference_code} dispatched to {$data['assigned_unit']}.");
    }

    /** A crew flagged the job as blocked: send it to the same or another crew on a new day. */
    public function reassignReport(DispatchReportRequest $request, Report $report): RedirectResponse
    {
        $this->ensureInBarangay($request, $report);

        if (! $report->dispatchAllowedFor($request->user())) {
            return back()->withErrors(['report' => self::NOT_FORWARDED]);
        }

        if (! $report->canBeReassigned()) {
            return back()->withErrors(['report' => 'Only jobs a crew has flagged as blocked can be reassigned.']);
        }

        $data = $request->validated();
        $this->workflow->reassign($report, $report->latestWorkOrder, $request->user(), $data['assigned_unit'], $data['note'] ?? null, $data['scheduled_for'] ?? null);

        return back()->with('success', "{$report->reference_code} reassigned to {$data['assigned_unit']}.");
    }

    /** Officials only act on reports inside their own barangay. */
    private function ensureInBarangay(Request $request, Report $report): void
    {
        $barangay = $request->user()->barangay;

        abort_if(! $barangay || $report->barangay !== $barangay, 404);
    }
}
