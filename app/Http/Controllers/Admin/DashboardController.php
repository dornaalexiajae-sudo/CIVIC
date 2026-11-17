<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\DispatchReportRequest;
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
    /** Statuses that still need work from the City. */
    private const ACTIVE = ['pending', 'in_review', 'in_progress'];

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
            'resolved' => (int) $byCategoryStatus->where('category', $key)->where('status', 'resolved')->sum('total'),
            'active' => (int) $byCategoryStatus->where('category', $key)->whereIn('status', self::ACTIVE)->sum('total'),
        ])->values();

        $statusCounts = collect(Report::STATUSES)
            ->mapWithKeys(fn (string $status) => [$status => (int) $byCategoryStatus->where('status', $status)->sum('total')]);

        // Hours from "report received" to "crew dispatched" (or resolved, if it never went through dispatch).
        $responseHours = Report::query()
            ->where(fn (Builder $q) => $q->whereNotNull('dispatched_at')->orWhereNotNull('resolved_at'))
            ->get(['created_at', 'dispatched_at', 'resolved_at'])
            ->map(fn (Report $r) => $r->created_at->diffInMinutes($r->dispatched_at ?? $r->resolved_at) / 60)
            ->filter(fn (float $hours) => $hours >= 0);

        return view('admin.performance', [
            'totalReports' => (int) $byCategoryStatus->sum('total'),
            'awaitingDispatch' => $statusCounts['pending'] + $statusCounts['in_review'],
            'resolvedToday' => Report::whereDate('resolved_at', today())->count(),
            'urgentOpen' => Report::query()->where('priority', 'urgent')->whereIn('status', self::ACTIVE)->count(),
            'avgResponseHours' => $responseHours->isEmpty() ? null : round($responseHours->avg(), 1),
            'responseSample' => $responseHours->count(),
            'categoryBreakdown' => $categoryBreakdown,
            'statusCounts' => $statusCounts,
            ...$this->lastThirtyDays(),
            'needsAction' => Report::query()
                ->whereIn('status', ['pending', 'in_review'])
                ->orderByRaw("CASE WHEN priority = 'urgent' THEN 0 ELSE 1 END")
                ->latest()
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

        $reports = Report::query()
            ->where(fn (Builder $q) => $q->where('created_at', '>=', $start)->orWhere('resolved_at', '>=', $start))
            ->get(['created_at', 'resolved_at']);

        $days = collect(range(0, 29))->map(fn (int $i) => $start->copy()->addDays($i));
        $countOn = fn (string $column, Carbon $day) => $reports->filter(fn (Report $r) => $r->{$column}?->isSameDay($day))->count();

        $reported = $days->map(fn (Carbon $d) => $countOn('created_at', $d));
        $resolved = $days->map(fn (Carbon $d) => $countOn('resolved_at', $d));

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

        $reports = Report::query()
            ->where(fn (Builder $q) => $q->where('created_at', '>=', $earliest)->orWhere('resolved_at', '>=', $earliest))
            ->get(['id', 'category', 'barangay', 'created_at', 'resolved_at']);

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
     * @param  Collection<int, Report>  $reports
     * @param  callable(int): array{0: Carbon, 1: Carbon}  $bucket
     * @param  callable(Carbon): string  $label
     * @return array{trend: array<string, mixed>, barangays: array<string, mixed>}
     */
    private function trendRange(Collection $reports, string $unit, string $rangeLabel, int $count, callable $bucket, callable $label): array
    {
        $buckets = collect(range(0, $count - 1))->map($bucket);
        $start = $buckets->first()[0];
        $end = $buckets->last()[1];
        $prevStart = $start->copy()->sub($start->diff($end));

        $between = fn (?Carbon $at, Carbon $from, Carbon $to) => $at !== null && $at->between($from, $to);

        $reported = $buckets->map(fn (array $b) => $reports->filter(fn (Report $r) => $between($r->created_at, $b[0], $b[1]))->count());
        $resolved = $buckets->map(fn (array $b) => $reports->filter(fn (Report $r) => $between($r->resolved_at, $b[0], $b[1]))->count());
        $prevReported = $reports->filter(fn (Report $r) => $between($r->created_at, $prevStart, $start->copy()->subSecond()))->count();
        $prevResolved = $reports->filter(fn (Report $r) => $between($r->resolved_at, $prevStart, $start->copy()->subSecond()))->count();

        $inRange = $reports->filter(fn (Report $r) => $between($r->created_at, $start, $end));
        $barangays = $inRange->groupBy(fn (Report $r) => $r->barangay ?: 'Unknown')
            ->sortByDesc(fn (Collection $rows) => $rows->count())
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
                    $key => $barangays->map(fn (Collection $rows) => $rows->where('category', $key)->count())->values(),
                ]),
            ],
        ];
    }

    /* ------------------------------------------------------------
     | Citizen Stream
     * ------------------------------------------------------------ */

    public function reports(Request $request): View
    {
        $filter = $request->query('status');
        $filters = [...Report::STATUSES, 'blocked', 'urgent'];
        if (! in_array($filter, $filters, true)) {
            $filter = null;
        }

        $reports = Report::query()
            ->with('latestWorkOrder')
            ->when($filter === 'blocked', fn (Builder $q) => $q->whereHas('workOrders', fn (Builder $w) => $this->blockedScope($w)))
            ->when($filter === 'urgent', fn (Builder $q) => $q->where('priority', 'urgent')->whereIn('status', self::ACTIVE))
            ->when($filter && ! in_array($filter, ['blocked', 'urgent'], true), fn (Builder $q) => $q->where('status', $filter))
            ->orderByRaw("CASE WHEN priority = 'urgent' THEN 0 ELSE 1 END")
            ->latest()
            ->paginate(15)
            ->withQueryString();

        $counts = Report::query()->select('status', DB::raw('count(*) as total'))->groupBy('status')->pluck('total', 'status');

        return view('admin.reports', [
            'reports' => $reports,
            'units' => Report::UNITS,
            'filter' => $filter,
            'counts' => $counts,
            'urgentCount' => Report::query()->where('priority', 'urgent')->whereIn('status', self::ACTIVE)->count(),
            'blockedCount' => WorkOrder::query()->where(fn (Builder $w) => $this->blockedScope($w))->distinct()->count('report_id'),
            'blockReasons' => WorkOrder::BLOCK_REASONS,
        ]);
    }

    /** Admin confirms a citizen report is real (pending -> in_review). */
    public function verifyReport(Request $request, Report $report): RedirectResponse
    {
        if ($report->status !== 'pending') {
            return back()->withErrors(['report' => 'Only reports waiting for review can be verified.']);
        }

        $this->workflow->verify($report, $request->user());

        return back()->with('success', "{$report->reference_code} verified. You can now dispatch a crew.");
    }

    /** Admin rejects a citizen report (pending|in_review -> rejected) with a reason the resident sees. */
    public function rejectReport(RejectReportRequest $request, Report $report): RedirectResponse
    {
        if (! in_array($report->status, ['pending', 'in_review'], true)) {
            return back()->withErrors(['report' => 'Only reports that have not been dispatched can be rejected.']);
        }

        $this->workflow->reject($report, $request->user(), $request->validated('rejection_reason'));

        return back()->with('success', "{$report->reference_code} rejected.");
    }

    /** Admin assigns a crew to a verified report (in_review -> in_progress) and opens a work order. */
    public function dispatchReport(DispatchReportRequest $request, Report $report): RedirectResponse
    {
        if ($report->status !== 'in_review') {
            return back()->withErrors(['report' => 'Verify this report before dispatching a crew.']);
        }

        $data = $request->validated();
        $this->workflow->dispatch($report, $request->user(), $data['assigned_unit'], $data['note'] ?? null, $data['scheduled_for'] ?? null);

        return back()->with('success', "{$report->reference_code} dispatched to {$data['assigned_unit']}.");
    }

    /* ------------------------------------------------------------
     | Verification Queue (technician proof of work)
     * ------------------------------------------------------------ */

    public function verification(): View
    {
        $queue = WorkOrder::with(['report', 'technician'])
            ->where('review_status', 'submitted')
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
        if ($workOrder->review_status !== 'submitted') {
            return back()->withErrors(['proof' => 'This proof is not waiting for review.']);
        }

        $report = $workOrder->report;

        DB::transaction(function () use ($request, $workOrder, $report) {
            $workOrder->update([
                'review_status' => 'approved',
                'status' => 'completed',
                'completed_at' => now(),
            ]);

            $old = $report->status;
            $report->status = 'resolved'; // resolved_at is stamped by the model
            if (! $report->after_photo_path && $workOrder->proof_photo_path) {
                $report->after_photo_path = $workOrder->proof_photo_path;
            }
            $report->save();

            $this->workflow->logUpdate($report, $request->user(), 'Repair confirmed',
                'The City checked the repair photo and closed this report. Thank you for reporting!', $old, 'resolved');
        });

        return back()->with('success', "{$report->reference_code} approved and closed as resolved.");
    }

    /** Proof rejected: send the job back to the crew with a note. The report stays in progress. */
    public function rejectProof(RejectProofRequest $request, WorkOrder $workOrder): RedirectResponse
    {
        if ($workOrder->review_status !== 'submitted') {
            return back()->withErrors(['proof' => 'This proof is not waiting for review.']);
        }

        $report = $workOrder->report;

        DB::transaction(function () use ($request, $workOrder, $report) {
            $workOrder->update([
                'review_status' => 'rejected',
                'review_note' => $request->validated('review_note'),
                'status' => 'in_progress',
            ]);

            $this->workflow->logUpdate($report, $request->user(), 'Repair needs another look',
                'The City asked the crew to redo or re-photograph the repair.', $report->status, $report->status);
        });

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
                'status' => 'pending',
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

        return redirect()->route('admin.reports', ['status' => 'in_review'])
            ->with('success', "Incident logged as {$report->reference_code}. It is verified and ready to dispatch.");
    }

    /* ------------------------------------------------------------
     | Technicians / crews
     * ------------------------------------------------------------ */

    public function technicians(): View
    {
        $orders = WorkOrder::query()->where('status', '!=', 'cancelled')->get(['unit', 'status', 'review_status', 'blocked_at']);
        $technicians = User::query()->where('role', 'technician')->orderBy('name')->get(['id', 'name', 'email', 'unit', 'is_active']);

        $units = collect(Report::UNITS)->map(function (string $unit) use ($orders, $technicians) {
            $mine = $orders->where('unit', $unit);
            $notDone = $mine->where('status', '!=', 'completed');
            $blocked = $notDone->filter(fn (WorkOrder $w) => $w->blocked_at && $w->review_status !== 'submitted')->count();
            $awaiting = $notDone->where('review_status', 'submitted')->count();

            return [
                'name' => $unit,
                'members' => $technicians->where('unit', $unit)->values(),
                'open' => $notDone->count() - $awaiting - $blocked,
                'blocked' => $blocked,
                'awaiting' => $awaiting,
                'completed' => $mine->where('status', 'completed')->count(),
            ];
        });

        return view('admin.technicians', [
            'units' => $units,
            'technicianCount' => $technicians->count(),
            'activeTechnicians' => $technicians->where('is_active', true)->count(),
        ]);
    }

    /* ------------------------------------------------------------
     | Helpers
     * ------------------------------------------------------------ */

    /** Work orders a crew has flagged as blocked and not yet resolved or resubmitted. */
    private function blockedScope(Builder $query): Builder
    {
        return $query->whereNotNull('blocked_at')
            ->where('status', '!=', 'completed')
            ->where('review_status', '!=', 'submitted');
    }
}
