<?php

namespace App\Http\Controllers\Admin;

use App\Enums\ReportStatus;
use App\Enums\ReviewStatus;
use App\Enums\WorkOrderStatus;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\DispatchReportRequest;
use App\Http\Requests\Admin\ForwardReportRequest;
use App\Http\Requests\Admin\RejectProofRequest;
use App\Http\Requests\Admin\RejectReportRequest;
use App\Http\Requests\Admin\StoreIncidentRequest;
use App\Models\Report;
use App\Models\ReportUpdate;
use App\Models\User;
use App\Models\WorkOrder;
use App\Services\ReportWorkflow;
use App\Support\PhotoStore;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

/**
 * Admin portal (database-backed). Report lifecycle:
 * pending --verify--> in_review --dispatch--> in_progress --approve proof--> resolved;
 * pending|in_review --reject--> rejected. Every status change writes a ReportUpdate.
 */
class DashboardController extends Controller
{
    public function __construct(private ReportWorkflow $workflow) {}

    /* ------------------------------------------------------------
     | Performance
     * ------------------------------------------------------------ */

    public function performance(): View
    {
        $byCategoryStatus = Report::query()
            ->select('category', 'status', DB::raw('count(*) as total'))
            ->groupBy('category', 'status')
            ->get();

        $categoryBreakdown = collect(Report::CATEGORIES)->map(fn (string $label, string $key) => [
            'key' => $key,
            'label' => $label,
            'resolved' => (int) $byCategoryStatus->where('category', $key)->where('status', ReportStatus::Resolved->value)->sum('total'),
            'active' => (int) $byCategoryStatus->where('category', $key)->whereIn('status', ReportStatus::activeValues())->sum('total'),
        ])->values();

        $statusCounts = collect(Report::STATUSES)
            ->mapWithKeys(fn (string $status) => [$status => (int) $byCategoryStatus->where('status', $status)->sum('total')]);

        // Hours from "report received" to "crew dispatched" (or resolved, if it never went through dispatch).
        $response = Report::query()
            ->where(fn (Builder $q) => $q->whereNotNull('dispatched_at')->orWhereNotNull('resolved_at'))
            ->whereRaw('COALESCE(dispatched_at, resolved_at) >= created_at')
            ->toBase()
            ->selectRaw('AVG(TIMESTAMPDIFF(SECOND, created_at, COALESCE(dispatched_at, resolved_at))) / 3600 AS hours, COUNT(*) AS sample')
            ->first();

        return view('admin.performance', [
            'totalReports' => (int) $byCategoryStatus->sum('total'),
            'awaitingDispatch' => $statusCounts[ReportStatus::Pending->value] + $statusCounts[ReportStatus::InReview->value],
            'resolvedToday' => Report::whereDate('resolved_at', today())->count(),
            'urgentOpen' => Report::query()->urgentOpen()->count(),
            'avgResponseHours' => $response->hours === null ? null : round((float) $response->hours, 1),
            'responseSample' => (int) $response->sample,
            'categoryBreakdown' => $categoryBreakdown,
            'statusCounts' => $statusCounts,
            ...$this->lastThirtyDays(),
            'needsAction' => Report::query()
                ->whereIn('status', ReportStatus::triageValues())
                ->urgentFirst()
                ->limit(6)
                ->get(['id', 'reference_code', 'category', 'barangay', 'status', 'priority', 'created_at']),
        ]);
    }

    /**
     * Daily reported/resolved counts for the last 30 days, plus this-week vs last-week totals.
     *
     * @return array{daily: array{labels: list<string>, reported: list<int>, resolved: list<int>}, week: array{reported: int, reportedPrev: int, resolved: int, resolvedPrev: int}}
     */
    private function lastThirtyDays(): array
    {
        $today = now()->startOfDay();
        $start = $today->copy()->subDays(29);

        $reportedPerDay = $this->countPerDay('created_at', $start);
        $resolvedPerDay = $this->countPerDay('resolved_at', $start);

        $days = collect(range(0, 29))->map(fn (int $i) => $start->copy()->addDays($i));

        $reported = $days->map(fn (Carbon $d) => $reportedPerDay[$d->toDateString()] ?? 0);
        $resolved = $days->map(fn (Carbon $d) => $resolvedPerDay[$d->toDateString()] ?? 0);

        return [
            'daily' => [
                'labels' => $days->map(fn (Carbon $d) => $d->format('M j'))->all(),
                'reported' => $reported->all(),
                'resolved' => $resolved->all(),
            ],
            'week' => [
                'reported' => $reported->slice(23)->sum(),
                'reportedPrev' => $reported->slice(16, 7)->sum(),
                'resolved' => $resolved->slice(23)->sum(),
                'resolvedPrev' => $resolved->slice(16, 7)->sum(),
            ],
        ];
    }

    /* ------------------------------------------------------------
     | Trends & barangays
     * ------------------------------------------------------------ */

    public function trends(): View
    {
        $now = now();
        $earliest = $now->copy()->startOfMonth()->subMonths(23);

        // Per-day counts for the last 24 months (at most ~730 rows each), bucketed below.
        $reports = [
            'reported' => $this->countPerDay('created_at', $earliest),
            'resolved' => $this->countPerDay('resolved_at', $earliest),
        ];

        $ranges = [
            'week' => $this->trendRange($reports, 'per day', '— last 7 days', 7, fn (int $i) => [
                $now->copy()->startOfDay()->subDays(6 - $i),
                $now->copy()->startOfDay()->subDays(6 - $i)->endOfDay(),
            ], fn (Carbon $start) => $start->format('D')),
            'month' => $this->trendRange($reports, 'per week', '— last 4 weeks', 4, fn (int $i) => [
                $now->copy()->startOfDay()->subDays(27 - 7 * $i),
                $now->copy()->startOfDay()->subDays(21 - 7 * $i)->endOfDay(),
            ], fn (Carbon $start) => $start->format('M j')),
            'year' => $this->trendRange($reports, 'per month', '— last 12 months', 12, fn (int $i) => [
                $now->copy()->startOfMonth()->subMonths(11 - $i),
                $now->copy()->startOfMonth()->subMonths(11 - $i)->endOfMonth(),
            ], fn (Carbon $start) => $start->format('M')),
        ];

        return view('admin.trends', [
            'trendData' => collect($ranges)->map(fn (array $r) => $r['trend']),
            'barangayData' => collect($ranges)->map(fn (array $r) => $r['barangays']),
            'categories' => Report::CATEGORIES,
        ]);
    }

    /**
     * Buckets reports into $count periods ending now, plus the same-length period before it.
     *
     * @param  array{reported: Collection<string, int>, resolved: Collection<string, int>}  $reports  per-day counts keyed 'Y-m-d'
     * @param  callable(int): array{0: Carbon, 1: Carbon}  $bucket
     * @param  callable(Carbon): string  $label
     * @return array{trend: array<string, mixed>, barangays: array<string, mixed>}
     */
    private function trendRange(array $reports, string $unit, string $rangeLabel, int $count, callable $bucket, callable $label): array
    {
        $buckets = collect(range(0, $count - 1))->map($bucket);
        $start = $buckets->first()[0];
        $end = $buckets->last()[1];
        $prevStart = $start->copy()->sub($start->diff($end));

        // Buckets are whole days, so summing per-day counts between two dates is exact.
        $sum = fn (Collection $perDay, Carbon $from, Carbon $to) => $perDay
            ->filter(fn (int $n, string $day) => $day >= $from->toDateString() && $day <= $to->toDateString())
            ->sum();

        $reported = $buckets->map(fn (array $b) => $sum($reports['reported'], $b[0], $b[1]));
        $resolved = $buckets->map(fn (array $b) => $sum($reports['resolved'], $b[0], $b[1]));
        $prevReported = $sum($reports['reported'], $prevStart, $start->copy()->subSecond());
        $prevResolved = $sum($reports['resolved'], $prevStart, $start->copy()->subSecond());

        // Top 8 barangays by reports in the range, with a count per category.
        $barangays = Report::query()
            ->whereBetween('created_at', [$start, $end])
            ->toBase()
            ->selectRaw("COALESCE(NULLIF(barangay, ''), 'Unknown') AS name, category, COUNT(*) AS total")
            ->groupBy('name', 'category')
            ->get()
            ->groupBy('name')
            ->sortByDesc(fn (Collection $rows) => $rows->sum('total'))
            ->take(8);

        return [
            'trend' => [
                'unit' => $unit,
                'rangeLabel' => $rangeLabel,
                'labels' => $buckets->map(fn (array $b) => $label($b[0]))->values(),
                'reported' => $reported->values(),
                'resolved' => $resolved->values(),
                'prevAvgReported' => round($prevReported / $count, 1),
                'prevAvgResolved' => round($prevResolved / $count, 1),
            ],
            'barangays' => [
                'labels' => $barangays->keys()->values(),
                'categories' => collect(Report::CATEGORIES)->mapWithKeys(fn (string $catLabel, string $key) => [
                    $key => $barangays->map(fn (Collection $rows) => (int) $rows->where('category', $key)->sum('total'))->values(),
                ]),
            ],
        ];
    }

    /**
     * Number of reports per calendar day for a timestamp column, from $from onwards.
     *
     * @param  'created_at'|'resolved_at'  $column
     * @return Collection<string, int> keyed 'Y-m-d'
     */
    private function countPerDay(string $column, Carbon $from): Collection
    {
        return Report::query()
            ->where($column, '>=', $from)
            ->toBase()
            ->selectRaw("DATE({$column}) AS day, COUNT(*) AS total")
            ->groupBy('day')
            ->pluck('total', 'day')
            ->map(fn ($total) => (int) $total);
    }

    /* ------------------------------------------------------------
     | Citizen Stream
     * ------------------------------------------------------------ */

    public function reports(Request $request): View
    {
        $filter = Report::normalizeStreamFilter($request->query('status'));

        $reports = Report::query()
            ->with(['latestWorkOrder', 'duplicateOf:id,reference_code', 'photos'])
            ->withCount('duplicates')
            ->streamFilter($filter)
            ->urgentFirst()
            ->paginate(15)
            ->withQueryString();

        $counts = Report::query()->select('status', DB::raw('count(*) as total'))->groupBy('status')->pluck('total', 'status');

        return view('admin.reports', [
            'reports' => $reports,
            'units' => Report::UNITS,
            'filter' => $filter,
            'counts' => $counts,
            'urgentCount' => Report::query()->urgentOpen()->count(),
            'blockedCount' => Report::query()->blocked()->count(),
            'overdueCount' => Report::query()->overdue()->count(),
            'forwardedCount' => Report::query()->streamFilter('forwarded')->count(),
            'escalatedCount' => Report::query()->streamFilter('escalated')->count(),
            'blockReasons' => WorkOrder::BLOCK_REASONS,
        ]);
    }

    /** Staff history of one report: every timeline row with who did it, and each crew job. */
    public function showReport(Report $report): View
    {
        return view('admin.report-history', [
            'report' => $report->loadHistory(),
            'blockReasons' => WorkOrder::BLOCK_REASONS,
        ]);
    }

    /** Admin confirms a citizen report is real (pending -> in_review). */
    public function verifyReport(Request $request, Report $report): RedirectResponse
    {
        if (! $report->canBeVerified()) {
            return back()->withErrors(['report' => 'Only reports waiting for review can be verified.']);
        }

        $this->workflow->verify($report, $request->user());

        return back()->with('success', "{$report->reference_code} verified. You can now dispatch a crew.");
    }

    /** Admin rejects a citizen report (pending|in_review -> rejected) with a reason the resident sees. */
    public function rejectReport(RejectReportRequest $request, Report $report): RedirectResponse
    {
        if (! $report->canBeRejected()) {
            return back()->withErrors(['report' => 'Only reports that have not been dispatched can be rejected.']);
        }

        $this->workflow->reject($report, $request->user(), $request->validated('rejection_reason'));

        return back()->with('success', "{$report->reference_code} rejected.");
    }

    /** Close a flagged report as a duplicate; its resident is pointed to the original. */
    public function mergeDuplicate(Request $request, Report $report): RedirectResponse
    {
        if (! $report->isPossibleDuplicate()) {
            return back()->withErrors(['report' => 'Only reports flagged as a possible duplicate and not yet dispatched can be merged.']);
        }

        $this->workflow->mergeDuplicate($report, $request->user());

        return back()->with('success', "{$report->reference_code} merged into {$report->duplicateOf->reference_code}.");
    }

    /** Clear the duplicate flag: staff checked and it is a separate hazard. */
    public function dismissDuplicate(Report $report): RedirectResponse
    {
        $this->workflow->dismissDuplicate($report);

        return back()->with('success', "{$report->reference_code} kept as its own report.");
    }

    /** Admin assigns a crew to a verified report (in_review -> in_progress) and opens a work order. */
    /** Refer the report to the barangay it was reported in, with an optional note for its officials. */
    public function forwardReport(ForwardReportRequest $request, Report $report): RedirectResponse
    {
        if (! $report->canBeForwarded()) {
            return back()->withErrors(['report' => match (true) {
                $report->isEscalated() => "{$report->reference_code} was escalated to the City by its barangay. Send a crew instead.",
                $report->isForwarded() => "{$report->reference_code} was already forwarded to its barangay.",
                default => 'Only open reports with a barangay can be forwarded.',
            }]);
        }

        $this->workflow->forward($report, $request->user(), $request->validated('forward_note'));

        return back()->with('success', "{$report->reference_code} forwarded to Brgy. {$report->barangay}.");
    }

    public function dispatchReport(DispatchReportRequest $request, Report $report): RedirectResponse
    {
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
        if (! $report->canBeReassigned()) {
            return back()->withErrors(['report' => 'Only jobs a crew has flagged as blocked can be reassigned.']);
        }

        $data = $request->validated();
        $this->workflow->reassign($report, $report->latestWorkOrder, $request->user(), $data['assigned_unit'], $data['note'] ?? null, $data['scheduled_for'] ?? null);

        return back()->with('success', "{$report->reference_code} reassigned to {$data['assigned_unit']}.");
    }

    /* ------------------------------------------------------------
     | Verification Queue (technician proof of work)
     * ------------------------------------------------------------ */

    public function verification(): View
    {
        $queue = WorkOrder::with(['report', 'technician'])
            ->where('review_status', ReviewStatus::Submitted->value)
            ->latest('proof_submitted_at')
            ->get();

        return view('admin.verification', [
            'verificationQueue' => $queue,
            'pendingReviews' => $queue->count(),
        ]);
    }

    /** Proof accepted: close the work order and resolve the report. */
    public function approveProof(Request $request, WorkOrder $workOrder): RedirectResponse
    {
        if ($workOrder->review_status !== ReviewStatus::Submitted->value) {
            return back()->withErrors(['proof' => 'This proof is not waiting for review.']);
        }

        $report = $workOrder->report;
        $this->workflow->approveProof($workOrder, $request->user());

        return back()->with('success', "{$report->reference_code} approved and closed as resolved.");
    }

    /** Proof rejected: send the job back to the crew with a note. The report stays in progress. */
    public function rejectProof(RejectProofRequest $request, WorkOrder $workOrder): RedirectResponse
    {
        if ($workOrder->review_status !== ReviewStatus::Submitted->value) {
            return back()->withErrors(['proof' => 'This proof is not waiting for review.']);
        }

        $report = $workOrder->report;
        $this->workflow->rejectProof($workOrder, $request->user(), $request->validated('review_note'));

        return back()->with('success', "Proof for {$report->reference_code} sent back to {$workOrder->unit}.");
    }

    /* ------------------------------------------------------------
     | New Incident (manual entry by staff)
     * ------------------------------------------------------------ */

    public function store(StoreIncidentRequest $request): RedirectResponse
    {
        $data = $request->validated();

        $report = DB::transaction(function () use ($request, $data) {
            $report = Report::create([
                'category' => $data['category'],
                'status' => ReportStatus::Pending->value,
                'source' => 'admin',
                'priority' => $data['priority'],
                'latitude' => $data['latitude'],
                'longitude' => $data['longitude'],
                'barangay' => $data['barangay'],
                'location_details' => $data['location_details'] ?? null,
                'description' => $data['description'],
                'photo_path' => $request->hasFile('photo') ? PhotoStore::save($request->file('photo'), 'reports') : null,
            ]);

            // Staff logged it themselves, so it is already verified and ready to dispatch.
            $this->workflow->verify($report, $request->user());

            return $report;
        });

        return redirect()->route('admin.reports', ['status' => ReportStatus::InReview->value])
            ->with('success', "Incident logged as {$report->reference_code}. It is verified and ready to dispatch.");
    }

    /* ------------------------------------------------------------
     | Technicians / crews
     * ------------------------------------------------------------ */

    public function technicians(): View
    {
        $orders = WorkOrder::query()->where('status', '!=', WorkOrderStatus::Cancelled->value)->get(['unit', 'status', 'review_status', 'blocked_at']);
        $technicians = User::query()->where('role', 'technician')->orderBy('name')->get(['id', 'name', 'email', 'unit', 'is_active']);

        $units = collect(Report::UNITS)->map(function (string $unit) use ($orders, $technicians) {
            $mine = $orders->where('unit', $unit);
            $notDone = $mine->where('status', '!=', WorkOrderStatus::Completed->value);
            $blocked = $notDone->filter(fn (WorkOrder $w) => $w->isBlocked())->count();
            $awaiting = $notDone->where('review_status', ReviewStatus::Submitted->value)->count();

            return [
                'name' => $unit,
                'members' => $technicians->where('unit', $unit)->values(),
                'open' => $notDone->count() - $awaiting - $blocked,
                'blocked' => $blocked,
                'awaiting' => $awaiting,
                'completed' => $mine->where('status', WorkOrderStatus::Completed->value)->count(),
            ];
        });

        return view('admin.technicians', [
            'units' => $units,
            'technicianCount' => $technicians->count(),
            'activeTechnicians' => $technicians->where('is_active', true)->count(),
        ]);
    }
}
