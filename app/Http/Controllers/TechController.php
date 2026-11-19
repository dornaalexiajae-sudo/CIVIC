<?php

namespace App\Http\Controllers;

use App\Enums\ReviewStatus;
use App\Enums\WorkOrderStatus;
use App\Http\Requests\Tech\BlockWorkOrderRequest;
use App\Http\Requests\Tech\SubmitProofRequest;
use App\Models\ReportUpdate;
use App\Models\WorkOrder;
use App\Support\PhotoStore;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

/**
 * Technician field portal. A crew sees the work orders dispatched to its unit
 * (users.unit == work_orders.unit) that are not completed yet.
 */
class TechController extends Controller
{
    /** GET /tech — the crew's landing page: what is next and how the crew is doing. */
    public function overview(Request $request): View
    {
        $unit = $request->user()->unit;
        $board = $this->board($unit);

        $closed = WorkOrder::query()
            ->where('unit', $unit)
            ->where('review_status', ReviewStatus::Approved->value)
            ->whereNotNull('completed_at');

        // Days from dispatch to proof, over the last 30 days of approved jobs.
        $fixDays = (clone $closed)
            ->where('completed_at', '>=', now()->subDays(30))
            ->get(['created_at', 'proof_submitted_at', 'completed_at'])
            ->map(fn (WorkOrder $wo) => $wo->created_at->diffInHours($wo->proof_submitted_at ?? $wo->completed_at) / 24);

        $perDay = (clone $closed)
            ->where('completed_at', '>=', today()->subDays(13))
            ->get(['completed_at'])
            ->countBy(fn (WorkOrder $wo) => $wo->completed_at->toDateString());

        return view('tech.overview', [
            'active' => $board['todo']->first(),
            'zone' => $board['zone'],
            'stats' => [
                'todo' => $board['todo']->count(),
                'pending' => $board['open']->where('review_status', ReviewStatus::Submitted->value)->count(),
                'week' => (clone $closed)->where('completed_at', '>=', now()->startOfWeek())->count(),
                'month' => (clone $closed)->where('completed_at', '>=', now()->startOfMonth())->count(),
                'fix_days' => $fixDays->isEmpty() ? null : round($fixDays->avg(), 1),
            ],
            'daily' => collect(range(13, 0))->map(fn (int $ago) => [
                'label' => today()->subDays($ago)->format('M j'),
                'count' => $perDay->get(today()->subDays($ago)->toDateString(), 0),
            ]),
            'upcoming' => $board['todo']
                ->filter(fn (WorkOrder $wo) => $wo->scheduled_at && $wo->scheduled_at->between(today(), today()->addDays(7)->endOfDay()))
                ->sortBy('scheduled_at')
                ->values(),
            'recentClosed' => (clone $closed)->with('report')->latest('completed_at')->limit(5)->get(),
        ]);
    }

    /** GET /tech/jobs — the work screen: active job, queue, and what was sent today. */
    public function index(Request $request): View
    {
        $board = $this->board($request->user()->unit);

        $recent = $board['all']
            ->filter(fn (WorkOrder $wo) => $wo->proof_submitted_at?->isToday())
            ->sortByDesc('proof_submitted_at')
            ->values();

        return view('tech', [
            'active' => $board['todo']->first(),
            'queue' => $board['todo']->slice(1)->values(),
            'recent' => $recent,
            'zone' => $board['zone'],
            'stats' => [
                'assigned' => $board['open']->count(),
                'in_progress' => $board['todo']->count(),
                'completed' => $recent->where('review_status', ReviewStatus::Approved->value)->count(),
                'pending' => $board['open']->where('review_status', ReviewStatus::Submitted->value)->count(),
            ],
        ]);
    }

    /** GET /tech/calendar — the crew's month of work orders. */
    public function calendarPage(Request $request): View
    {
        return view('tech.calendar', [
            'calendar' => $this->calendar($request->user()->unit, $request->query('month')),
        ]);
    }

    /** GET /tech/history — jobs this crew has sent for checking or closed. */
    public function history(Request $request): View
    {
        $jobs = WorkOrder::with('report')
            ->where('unit', $request->user()->unit)
            ->where(function (Builder $q) {
                $q->whereIn('review_status', [ReviewStatus::Submitted->value, ReviewStatus::Approved->value])
                    ->orWhere('status', WorkOrderStatus::Completed->value);
            })
            ->orderByRaw('COALESCE(completed_at, proof_submitted_at, updated_at) DESC')
            ->paginate(20);

        return view('tech.history', ['jobs' => $jobs]);
    }

    /**
     * This crew's open jobs (plus anything submitted today), and the ones it still has to act on.
     *
     * @return array{all: Collection<int, WorkOrder>, open: Collection<int, WorkOrder>, todo: Collection<int, WorkOrder>, zone: Collection<int, string>}
     */
    private function board(?string $unit): array
    {
        $all = WorkOrder::with(['report', 'assigner:id,name'])
            ->where('unit', $unit)
            ->where(function (Builder $q) {
                $q->whereIn('status', WorkOrderStatus::openValues())
                    ->orWhereDate('proof_submitted_at', today());
            })
            ->get();

        $open = $all->filter(fn (WorkOrder $wo) => in_array($wo->status, WorkOrderStatus::openValues(), true)
            && $wo->review_status !== ReviewStatus::Approved->value
        );

        // Jobs the crew still has to act on (not yet waiting on admin).
        // Order: redo first, then normal jobs, then blocked ones. Within each: urgent reports first,
        // then jobs due now (overdue, today or no visit day) before ones set for a later day, then oldest.
        $todo = $open
            ->filter(fn (WorkOrder $wo) => in_array($wo->review_status, ReviewStatus::crewActionableValues(), true))
            ->sortBy(function (WorkOrder $wo) {
                $blocked = $wo->blocked_at && $wo->review_status !== ReviewStatus::Rejected->value;
                $rank = $wo->review_status === ReviewStatus::Rejected->value ? 0 : ($blocked ? 2 : 1);

                $urgent = $wo->report?->priority === 'urgent' ? 0 : 1;
                $later = $wo->scheduled_at && $wo->scheduled_at->isAfter(today()->endOfDay()) ? 1 : 0;

                return $rank * 1_000_000_000_000 + $urgent * 100_000_000_000 + $later * 10_000_000_000 + $wo->created_at->timestamp;
            })
            ->values();

        return [
            'all' => $all,
            'open' => $open,
            'todo' => $todo,
            'zone' => $todo->pluck('report.barangay')->filter()->unique()->values(),
        ];
    }

    /**
     * Month calendar of this crew's work orders, placed on their scheduled day
     * (or the dispatch day for older orders without a schedule).
     *
     * @return array{month: Carbon, prev: string, next: string, weeks: array<int, array<int, Carbon>>, jobs: Collection<string, Collection<int, WorkOrder>>}
     */
    private function calendar(?string $unit, mixed $month): array
    {
        $start = is_string($month) && preg_match('/^\d{4}-(0[1-9]|1[0-2])$/', $month)
            ? Carbon::createFromFormat('!Y-m', $month)
            : now()->startOfMonth();

        $gridStart = $start->copy()->startOfWeek(Carbon::SUNDAY);
        $gridEnd = $start->copy()->endOfMonth()->endOfWeek(Carbon::SATURDAY);

        $jobs = WorkOrder::with('report:id,reference_code,category,asset_tag,barangay,location_details,priority,description,photo_path,latitude,longitude')
            ->where('unit', $unit)
            ->where('status', '!=', WorkOrderStatus::Cancelled->value)
            ->whereRaw('COALESCE(scheduled_at, created_at) BETWEEN ? AND ?', [$gridStart, $gridEnd])
            ->orderByRaw('COALESCE(scheduled_at, created_at)')
            ->get()
            ->groupBy(fn (WorkOrder $wo) => ($wo->scheduled_at ?? $wo->created_at)->toDateString());

        $weeks = [];
        for ($day = $gridStart->copy(), $i = 0; $day->lte($gridEnd); $day->addDay(), $i++) {
            $weeks[intdiv($i, 7)][] = $day->copy();
        }

        return [
            'month' => $start,
            'prev' => $start->copy()->subMonth()->format('Y-m'),
            'next' => $start->copy()->addMonth()->format('Y-m'),
            'weeks' => $weeks,
            'jobs' => $jobs,
        ];
    }

    /** POST /tech/jobs/{workOrder}/proof — repair done, photo sent for the City to check. */
    public function submitProof(SubmitProofRequest $request, WorkOrder $workOrder): RedirectResponse
    {
        if ($workOrder->status === WorkOrderStatus::Cancelled->value) {
            return back()->withErrors(['proof_photo' => 'This job was reassigned by the City and is no longer yours.']);
        }
        if (! $workOrder->acceptsCrewUpdates()) {
            return back()->withErrors(['proof_photo' => 'Proof was already submitted for this job.']);
        }

        $path = PhotoStore::save($request->file('proof_photo'), 'proofs');
        $user = $request->user();

        DB::transaction(function () use ($user, $workOrder, $request, $path) {
            $oldPhoto = $workOrder->proof_photo_path;

            $workOrder->update([
                'technician_id' => $workOrder->technician_id ?? $user->id,
                'proof_photo_path' => $path,
                'field_log' => $request->validated('action_taken'),
                'proof_submitted_at' => now(),
                'review_status' => ReviewStatus::Submitted->value,
                'status' => WorkOrderStatus::InProgress->value,
                'blocked_at' => null,   // a submitted job is no longer blocked
                'blocked_reason' => null,
                'blocked_note' => null,
            ]);

            $this->logUpdate($workOrder, $user->id, 'Repair done — waiting for City check',
                'The crew finished the repair and sent a photo. The City will check it soon.');

            if ($oldPhoto && $oldPhoto !== $path) {
                DB::afterCommit(fn () => PhotoStore::delete($oldPhoto));
            }
        });

        return redirect()->route('tech.jobs')
            ->with('success', 'Proof submitted. The admin will review it shortly.');
    }

    /** POST /tech/jobs/{workOrder}/block — crew can't finish; the admin sees it as Blocked. */
    public function block(BlockWorkOrderRequest $request, WorkOrder $workOrder): RedirectResponse
    {
        if ($workOrder->status === WorkOrderStatus::Cancelled->value) {
            return back()->withErrors(['block_reason' => 'This job was reassigned by the City and is no longer yours.']);
        }
        if (! $workOrder->acceptsCrewUpdates()) {
            return back()->withErrors(['block_reason' => 'This job is already submitted.']);
        }
        if ($workOrder->blocked_at && $workOrder->review_status !== 'rejected') {
            return back()->withErrors(['block_reason' => 'This job is already escalated. The admin will sort it out.']);
        }

        $data = $request->validated();
        $user = $request->user();

        DB::transaction(function () use ($user, $workOrder, $data) {
            $workOrder->update([
                'technician_id' => $workOrder->technician_id ?? $user->id,
                'blocked_at' => now(),
                'blocked_reason' => $data['block_reason'],
                'blocked_note' => $data['block_note'] ?? null,
            ]);

            // Resident-facing wording stays general; the reason itself is on the work order for staff.
            $this->logUpdate($workOrder, $user->id, 'Crew reported a delay',
                'The crew hit a problem on site. The City is sorting it out.');
        });

        return redirect()->route('tech.jobs')->with('success', 'Ticket escalated to admin.');
    }

    private function logUpdate(WorkOrder $workOrder, int $userId, string $title, string $note): void
    {
        $status = $workOrder->report->status;

        ReportUpdate::create([
            'report_id' => $workOrder->report_id,
            'user_id' => $userId,
            'title' => $title,
            'note' => $note,
            'status' => $status,
            'old_status' => $status,
            'new_status' => $status,
        ]);
    }
}
