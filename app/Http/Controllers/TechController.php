<?php

namespace App\Http\Controllers;

// Kept: only the BLOCK_REASONS constant is read from it (no database query happens).
use App\Models\WorkOrder;
use Carbon\Carbon;
use Illuminate\Contracts\Routing\UrlRoutable;
use Illuminate\Http\Request;

// ORIGINAL imports (database version) - commented out for the demo:
// use App\Models\ReportUpdate;
// use Illuminate\Support\Facades\DB;
// use Illuminate\Support\Facades\Storage;

/**
 * DEMO ONLY: technician jobs live in the session as plain arrays.
 * Nothing active in this file touches the database.
 *
 * Session keys used:
 *   "demo_tech"       -> the signed-in demo technician (set in routes/web.php)
 *   "demo_tech_jobs"  -> the work orders (seeded the first time)
 *
 * The ORIGINAL database methods are kept below as comments.
 */
class TechController extends Controller
{
    private const JOBS = 'demo_tech_jobs';

    private const LABELS = [
        'streetlight' => 'Streetlights',
        'drainage'    => 'Drainage / Floods',
        'road'        => 'Damaged Roads',
        'tree'        => 'Fallen Trees',
        'calamity'    => 'Natural Calamity Issues',
        'other'       => 'Other Hazards',
    ];

    // ====================================================================
    // DEMO (session arrays) - ACTIVE
    // ====================================================================

    /** GET /tech  (technician dashboard) */
    public function index(Request $request)
    {
        $unit = session('demo_tech.unit');

        // This crew's jobs, wrapped so the Blade view can use them like models
        $jobs = collect($this->loadJobs())
            ->filter(fn ($j) => $j['unit'] === $unit)
            ->map(fn ($j) => $this->wrapJob($j))
            ->values();

        // This crew's open jobs, plus anything submitted today
        $all = $jobs->filter(fn ($wo) =>
            in_array($wo->status, ['assigned', 'in_progress'], true)
            || ($wo->proof_submitted_at && $wo->proof_submitted_at->isToday())
        );

        $open = $all->filter(fn ($wo) =>
            in_array($wo->status, ['assigned', 'in_progress'], true)
            && $wo->review_status !== 'approved'
        );

        // Jobs the crew still has to act on (not yet waiting on admin)
        // Order: redo first, then normal jobs, then blocked ones, oldest first within each
        $todo = $open
            ->filter(fn ($wo) => in_array($wo->review_status, [null, 'none', 'rejected'], true))
            ->sortBy(function ($wo) {
                $blocked = $wo->blocked_at && $wo->review_status !== 'rejected';
                $rank = $wo->review_status === 'rejected' ? 0 : ($blocked ? 2 : 1);
                return $rank * 10_000_000_000 + $wo->created_at->timestamp;
            })
            ->values();

        $recent = $all
            ->filter(fn ($wo) => $wo->proof_submitted_at && $wo->proof_submitted_at->isToday())
            ->sortByDesc('proof_submitted_at')
            ->values();

        return view('tech', [
            'active' => $todo->first(),
            'queue'  => $todo->slice(1)->values(),
            'recent' => $recent,
            'zone'   => $todo->map(fn ($wo) => $wo->report->barangay)->filter()->unique()->values(),
            'stats'  => [
                'assigned'    => $open->count(),
                'in_progress' => $todo->count(),
                'completed'   => $recent->where('review_status', 'approved')->count(),
                'pending'     => $open->where('review_status', 'submitted')->count(),
            ],
        ]);
    }

    /** POST /tech/jobs/{workOrder}/proof */
    public function submitProof(Request $request, int $workOrder)
    {
        $job = $this->findJob($workOrder);

        abort_if($job === null, 404);
        abort_unless($job['unit'] === session('demo_tech.unit'), 403);
        abort_unless(in_array($job['review_status'], ['none', 'rejected'], true), 422, 'Proof already submitted.');

        $data = $request->validate([
            'proof_photo'  => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:10240'],
            'action_taken' => ['required', 'string', 'min:5', 'max:1000'],
        ]);

        // The photo itself is NOT stored in demo mode, only its file name.
        $photoName = $request->file('proof_photo')->getClientOriginalName();

        $this->mutateJob($workOrder, fn ($j) => array_merge($j, [
            'proof_photo_name'   => $photoName,
            'field_log'          => $data['action_taken'],
            'proof_submitted_at' => now()->toIso8601String(),
            'review_status'      => 'submitted',
            'status'             => 'in_progress',
            'blocked_at'         => null,   // a submitted job is no longer blocked
            'blocked_reason'     => null,
            'blocked_note'       => null,
        ]));

        return redirect()->route('tech.dashboard')
            ->with('success', 'Proof submitted. The admin will review it shortly.');
    }

    /** POST /tech/jobs/{workOrder}/block */
    public function block(Request $request, int $workOrder)
    {
        $job = $this->findJob($workOrder);

        abort_if($job === null, 404);
        abort_unless($job['unit'] === session('demo_tech.unit'), 403);
        abort_unless(in_array($job['review_status'], [null, 'none', 'rejected'], true), 422, 'This job is already submitted.');

        $data = $request->validate([
            'block_reason' => ['required', 'in:' . implode(',', array_keys(WorkOrder::BLOCK_REASONS))],
            'block_note'   => ['nullable', 'string', 'max:500'],
        ]);

        $this->mutateJob($workOrder, fn ($j) => array_merge($j, [
            'blocked_at'     => now()->toIso8601String(),
            'blocked_reason' => $data['block_reason'],
            'blocked_note'   => $data['block_note'] ?? null,
        ]));

        return redirect()->route('tech.dashboard')->with('success', 'Ticket escalated to admin.');
    }

    // -------------------------------------------------------------- helpers
    // (names differ from the public actions on purpose: PHP cannot have two methods with one name)

    private function loadJobs(): array
    {
        if (!session()->has(self::JOBS)) {
            session([self::JOBS => $this->seedJobs()]);
        }

        return session(self::JOBS, []);
    }

    private function findJob(int $id): ?array
    {
        foreach ($this->loadJobs() as $j) {
            if ((int) $j['id'] === $id) {
                return $j;
            }
        }

        return null;
    }

    /** Change one job in the session. Returns the updated row (or null). */
    private function mutateJob(int $id, callable $fn): ?array
    {
        $all = $this->loadJobs();
        $hit = null;

        foreach ($all as $i => $j) {
            if ((int) $j['id'] === $id) {
                $all[$i] = $hit = $fn($j);
                break;
            }
        }

        if ($hit !== null) {
            session([self::JOBS => $all]);
        }

        return $hit;
    }

    /**
     * Turns a session row into an object the Blade view can use like a WorkOrder model
     * ($wo->report->barangay, $wo->created_at->diffForHumans(), route('tech.proof', $wo), ...).
     */
    private function wrapJob(array $j): object
    {
        $parse = fn ($v) => $v ? Carbon::parse($v) : null;

        $j['created_at']         = Carbon::parse($j['created_at']);
        $j['proof_submitted_at'] = $parse($j['proof_submitted_at'] ?? null);
        $j['blocked_at']         = $parse($j['blocked_at'] ?? null);

        $r = $j['report'];
        $r['category_label'] = self::LABELS[$r['category']] ?? 'Other Hazards';
        $r['created_at']     = Carbon::parse($r['created_at']);

        $j['report'] = new class($r) {
            public function __construct(private array $d) {}
            public function __get($key) { return $this->d[$key] ?? null; }
            public function __isset($key) { return isset($this->d[$key]); }
        };

        return new class($j) implements UrlRoutable {
            public function __construct(private array $d) {}
            public function __get($key) { return $this->d[$key] ?? null; }
            public function __isset($key) { return isset($this->d[$key]); }
            public function getKey() { return $this->d['id']; }
            public function getRouteKey() { return $this->d['id']; }
            public function getRouteKeyName() { return 'id'; }
            public function resolveRouteBinding($value, $field = null) { return null; }
            public function resolveChildRouteBinding($childType, $value, $field) { return null; }
        };
    }

    private function seedJobs(): array
    {
        $blockKey = array_key_first(WorkOrder::BLOCK_REASONS);

        $job = function (int $id, string $unit, string $cat, string $brgy, string $details,
                         ?string $landmark, string $desc, int $hoursAgo, array $over = []) {
            $created = now()->subHours($hoursAgo)->toIso8601String();

            return array_merge([
                'id'                 => $id,
                'unit'               => $unit,
                'status'             => 'assigned',
                'review_status'      => 'none',
                'review_note'        => null,
                'created_at'         => $created,
                'proof_photo_name'   => null,
                'proof_photo_path'   => null,
                'field_log'          => null,
                'proof_submitted_at' => null,
                'blocked_at'         => null,
                'blocked_reason'     => null,
                'blocked_note'       => null,
                'report'             => [
                    'id'               => 100 + $id,
                    'reference_code'   => sprintf('CVC-2026-%03d', 10 + $id),
                    'category'         => $cat,
                    'description'      => $desc,
                    'location_details' => $details,
                    'barangay'         => $brgy,
                    'landmark'         => $landmark,
                    'location_label'   => implode(', ', array_filter([$details, $brgy])),
                    'asset_tag'        => $cat === 'streetlight' ? 'POLE-' . (200 + $id) : null,
                    'latitude'         => 7.2900 + ($id * 0.0035),
                    'longitude'        => 125.6700 + ($id * 0.0040),
                    'photo_path'       => 'demo/none.jpg',
                    'status'           => 'dispatched',
                    'created_at'       => $created,
                ],
            ], $over);
        };

        return [
            // Electrical Crew A (the main demo account): one redo, one normal, one blocked,
            // one waiting for admin review, one already approved today
            $job(1, 'Electrical Crew A', 'streetlight', 'Brgy. Poblacion', 'Main road', 'City Hall',
                 'Streetlight is flickering all night near the gate.', 6),
            $job(2, 'Electrical Crew A', 'streetlight', 'Brgy. Gredu', 'Corner street', 'Chapel',
                 'Lamp post is out.', 30, [
                     'status'        => 'in_progress',
                     'review_status' => 'rejected',
                     'review_note'   => 'The photo is too dark. Please retake it.',
                 ]),
            $job(3, 'Electrical Crew A', 'streetlight', 'Brgy. San Francisco', 'Near the plaza', 'Basketball court',
                 'Two lamps are out on the same pole.', 20, [
                     'blocked_at'     => now()->subHours(2)->toIso8601String(),
                     'blocked_reason' => $blockKey,
                     'blocked_note'   => 'Needs a taller ladder truck.',
                 ]),
            $job(4, 'Electrical Crew A', 'streetlight', 'Brgy. Poblacion', 'Beside the school', 'Elementary School',
                 'Broken streetlight near the school entrance.', 12, [
                     'status'             => 'in_progress',
                     'review_status'      => 'submitted',
                     'proof_photo_name'   => 'lamp-fixed.jpg',
                     'field_log'          => 'Replaced the lamp and tested it at night.',
                     'proof_submitted_at' => now()->subHour()->toIso8601String(),
                 ]),
            $job(5, 'Electrical Crew A', 'streetlight', 'Brgy. New Pandan', 'Highway', 'Gas Station',
                 'Dim light on the highway curve.', 40, [
                     'status'             => 'in_progress',
                     'review_status'      => 'approved',
                     'proof_photo_name'   => 'highway-light.jpg',
                     'field_log'          => 'Swapped the bulb and cleaned the cover.',
                     'proof_submitted_at' => now()->subHours(3)->toIso8601String(),
                 ]),

            // Other crews
            $job(6, 'Electrical Crew B', 'streetlight', 'Brgy. Sto. Niño', 'Market road', 'Public Market',
                 'Streetlight keeps turning off by itself.', 9),
            $job(7, 'Drainage & Flood Unit', 'drainage', 'Brgy. San Francisco', 'Beside market', 'Public Market',
                 'Clogged canal, floods whenever it rains.', 14, ['status' => 'in_progress']),
            $job(8, 'Road Repair Team', 'road', 'Brgy. Gredu', 'Highway', 'Gas Station',
                 'Large pothole on the highway.', 26),
            $job(9, 'Forestry Response Unit', 'tree', 'Brgy. New Pandan', 'School entrance', 'Elementary School',
                 'Fallen branch blocking the sidewalk.', 18),
        ];
    }

    // ====================================================================
    // ORIGINAL (database version) - commented out for the demo, not deleted
    // ====================================================================

    /*
    public function index(Request $request)
    {
        $unit = $request->user()->unit;

        // This crew's open jobs, plus anything submitted today
        $all = WorkOrder::with('report')
            ->where('unit', $unit)
            ->where(function ($q) {
                $q->whereIn('status', ['assigned', 'in_progress'])
                  ->orWhereDate('proof_submitted_at', today());
            })
            ->get();

        $open = $all->filter(fn ($wo) =>
            in_array($wo->status, ['assigned', 'in_progress'], true)
            && $wo->review_status !== 'approved'
        );

        // Jobs the crew still has to act on (not yet waiting on admin)
        // Order: redo first, then normal jobs, then blocked ones, oldest first within each
        $todo = $open
            ->filter(fn ($wo) => in_array($wo->review_status, [null, 'none', 'rejected'], true))
            ->sortBy(function ($wo) {
                $blocked = $wo->blocked_at && $wo->review_status !== 'rejected';
                $rank = $wo->review_status === 'rejected' ? 0 : ($blocked ? 2 : 1);
                return $rank * 10_000_000_000 + $wo->created_at->timestamp;
            })
            ->values();

        $recent = $all
            ->filter(fn ($wo) => $wo->proof_submitted_at?->isToday())
            ->sortByDesc('proof_submitted_at')
            ->values();

        return view('tech', [
            'active' => $todo->first(),
            'queue'  => $todo->slice(1)->values(),
            'recent' => $recent,
            'zone'   => $todo->pluck('report.barangay')->filter()->unique()->values(),
            'stats'  => [
                'assigned'    => $open->count(),
                'in_progress' => $todo->count(),
                'completed'   => $recent->where('review_status', 'approved')->count(),
                'pending'     => $open->where('review_status', 'submitted')->count(),
            ],
        ]);
    }

    public function submitProof(Request $request, WorkOrder $workOrder)
    {
        abort_unless($workOrder->unit === $request->user()->unit, 403);
        abort_unless(in_array($workOrder->review_status, ['none', 'rejected'], true), 422, 'Proof already submitted.');

        $data = $request->validate([
            'proof_photo'  => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:10240'],
            'action_taken' => ['required', 'string', 'min:5', 'max:1000'],
        ]);

        $path = $request->file('proof_photo')->store('proofs/' . now()->format('Y/m'), 'public');

        DB::transaction(function () use ($request, $workOrder, $data, $path) {
            $oldPhoto = $workOrder->proof_photo_path;

            $workOrder->update([
                'proof_photo_path'   => $path,
                'field_log'          => $data['action_taken'],
                'proof_submitted_at' => now(),
                'review_status'      => 'submitted',
                'status'             => 'in_progress',
                'blocked_at'         => null,   // a submitted job is no longer blocked
                'blocked_reason'     => null,
                'blocked_note'       => null,
            ]);

            ReportUpdate::create([
                'report_id'  => $workOrder->report_id,
                'user_id'    => $request->user()->id,
                'old_status' => 'in_progress',
                'new_status' => 'in_progress',
                'note'       => 'Proof of work submitted by ' . $request->user()->unit . '.',
            ]);

            if ($oldPhoto) {
                Storage::disk('public')->delete($oldPhoto);
            }
        });

        return redirect()->route('tech.dashboard')
            ->with('success', 'Proof submitted. The admin will review it shortly.');
    }

    public function block(Request $request, WorkOrder $workOrder)
    {
        abort_unless($workOrder->unit === $request->user()->unit, 403);
        abort_unless(in_array($workOrder->review_status, [null, 'none', 'rejected'], true), 422, 'This job is already submitted.');

        $data = $request->validate([
            'block_reason' => ['required', 'in:' . implode(',', array_keys(WorkOrder::BLOCK_REASONS))],
            'block_note'   => ['nullable', 'string', 'max:500'],
        ]);

        DB::transaction(function () use ($request, $workOrder, $data) {
            $workOrder->update([
                'blocked_at'     => now(),
                'blocked_reason' => $data['block_reason'],
                'blocked_note'   => $data['block_note'] ?? null,
            ]);

            ReportUpdate::create([
                'report_id'  => $workOrder->report_id,
                'user_id'    => $request->user()->id,
                'old_status' => $workOrder->status,
                'new_status' => $workOrder->status,
                'note'       => 'Blocker reported by ' . $request->user()->unit . ': '
                                . WorkOrder::BLOCK_REASONS[$data['block_reason']],
            ]);
        });

        return redirect()->route('tech.dashboard')->with('success', 'Ticket escalated to admin.');
    }
    */
}