<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Carbon\Carbon;
use Illuminate\Contracts\Routing\UrlRoutable;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;

/**
 * DEMO ONLY: admin dashboard data lives in the session as plain arrays.
 * Nothing here touches the database.
 */
class DemoDashboardController extends Controller
{
    private const REPORTS = 'demo_admin_reports';
    private const PROOFS  = 'demo_admin_proofs';

    private const LABELS = [
        'streetlight' => 'Streetlights',
        'drainage'    => 'Drainage / Floods',
        'road'        => 'Damaged Roads',
        'tree'        => 'Fallen Trees',
        'calamity'    => 'Natural Calamity Issues',
        'other'       => 'Other Hazards',
    ];

    // status => [label, badge class]
    private const STATUS = [
        'pending'    => ['Pending review', 'bg-warning text-dark'],
        'verified'   => ['Verified',       'bg-info text-dark'],
        'dispatched' => ['Dispatched',     'bg-primary'],
        'resolved'   => ['Resolved',       'bg-success'],
        'rejected'   => ['Rejected',       'bg-danger'],
    ];

    private const UNITS = [
        'Electrical Crew A',
        'Electrical Crew B',
        'Drainage & Flood Unit',
        'Road Repair Team',
        'Forestry Response Unit',
    ];

    // ---------------------------------------------------------------- pages
    // NOTE: change the view names if your DashboardController uses different ones.

    public function performance() { return view('admin.performance'); }

    public function trends() { return view('admin.trends'); }

    public function technicians() { return view('admin.technicians'); }

    public function reports(Request $request)
    {
        $all = collect($this->loadReports())
            ->sortByDesc('created_at')
            ->values()
            ->map(fn ($r) => $this->wrap($r));

        $perPage = 8;
        $page    = LengthAwarePaginator::resolveCurrentPage();

        $reports = new LengthAwarePaginator(
            $all->forPage($page, $perPage)->values(),
            $all->count(),
            $perPage,
            $page,
            ['path' => $request->url(), 'query' => $request->query()]
        );

        return view('admin.reports', ['reports' => $reports, 'units' => self::UNITS]);
    }

    public function verification()
    {
        $queue = collect($this->proofs())->map(fn ($p) => (object) [
            'id'           => $p['id'],
            'reference'    => $p['reference'],
            'title'        => $p['title'],
            'location'     => $p['location'],
            'photo_url'    => $this->placeholder($p['reference'] . ' proof photo'),
            'field_note'   => $p['field_note'],
            'technician'   => $p['technician'],
            'submitted_at' => $p['submitted_at'],
        ])->values();

        return view('admin.verification', [
            'verificationQueue' => $queue,
            'pendingReviews'    => $queue->count(),
        ]);
    }

    // -------------------------------------------------------------- actions

    /** POST /admin/incidents (the "New Incident" modal) */
    public function store(Request $request)
    {
        $category = $request->input('category');
        $category = array_key_exists($category, self::LABELS) ? $category : 'other';

        $reports = $this->loadReports();
        $id      = $reports ? max(array_column($reports, 'id')) + 1 : 1;

        $reports[] = [
            'id'               => $id,
            'reference_code'   => sprintf('CVC-2026-%03d', $id),
            'category'         => $category,
            'description'      => trim((string) $request->input('description', 'Created by admin.')) ?: 'Created by admin.',
            'location_details' => trim((string) ($request->input('location_details') ?? $request->input('location') ?? $request->input('address') ?? '')),
            'barangay'         => trim((string) $request->input('barangay', '')),
            'landmark'         => trim((string) $request->input('landmark', '')),
            'asset_tag'        => null,
            'reporter_name'    => 'Admin (manual entry)',
            'reporter_phone'   => null,
            'latitude'         => (float) ($request->input('latitude') ?: 7.3072),
            'longitude'        => (float) ($request->input('longitude') ?: 125.6841),
            'status'           => 'pending',
            'assigned_unit'    => null,
            'admin_notes'      => null,
            'photo_path'       => 'demo/none.jpg',
            'created_at'       => now()->toIso8601String(),
        ];
        session([self::REPORTS => $reports]);

        return redirect()->route('admin.reports')->with('status', 'Incident created (demo).');
    }

    /** POST /admin/reports/{report}/verify */
    public function verifyReport(Request $request, int $report)
    {
        $this->mutate($report, fn ($r) => $r['status'] === 'pending'
            ? array_merge($r, ['status' => 'verified'])
            : $r);

        return redirect()->route('admin.reports')->with('status', 'Report verified (demo).');
    }

    /** POST /admin/reports/{report}/reject */
    public function rejectReport(Request $request, int $report)
    {
        $data = $request->validate(['note' => ['required', 'string', 'max:500']]);

        $this->mutate($report, fn ($r) => array_merge($r, [
            'status'      => 'rejected',
            'admin_notes' => $data['note'],
        ]));

        return redirect()->route('admin.reports')->with('status', 'Report rejected (demo).');
    }

    /** POST /admin/reports/{report}/dispatch */
    public function dispatchReport(Request $request, int $report)
    {
        $data = $request->validate([
            'assigned_unit' => ['required', 'in:' . implode(',', self::UNITS)],
            'note'          => ['nullable', 'string', 'max:500'],
        ]);

        $updated = $this->mutate($report, fn ($r) => $r['status'] === 'verified'
            ? array_merge($r, [
                'status'        => 'dispatched',
                'assigned_unit' => $data['assigned_unit'],
                'admin_notes'   => $data['note'] ?? null,
            ])
            : $r);

        // Demo shortcut: the crew's proof photo shows up in the Verification Queue right away.
        if ($updated && $updated['status'] === 'dispatched' && !collect($this->proofs())->contains('report_id', $report)) {
            $proofs   = $this->proofs();
            $proofs[] = [
                'id'           => $proofs ? max(array_column($proofs, 'id')) + 1 : 1,
                'report_id'    => $report,
                'reference'    => $updated['reference_code'],
                'title'        => self::LABELS[$updated['category']] ?? 'Other Hazards',
                'location'     => $this->locationOf($updated),
                'field_note'   => ($data['note'] ?? '') !== '' ? 'Done: ' . $data['note'] : 'Repair finished on site (demo).',
                'technician'   => $data['assigned_unit'],
                'submitted_at' => now()->format('M d, h:i A'),
            ];
            session([self::PROOFS => $proofs]);
        }

        return redirect()->route('admin.reports')->with('status', 'Technician dispatched (demo).');
    }

    /** POST /admin/proofs/{workOrder}/approve */
    public function approveProof(int $workOrder)
    {
        $proofs = $this->proofs();
        foreach ($proofs as $i => $p) {
            if ((int) $p['id'] === $workOrder) {
                $this->mutate((int) $p['report_id'], fn ($r) => array_merge($r, ['status' => 'resolved']));
                unset($proofs[$i]);
            }
        }
        session([self::PROOFS => array_values($proofs)]);

        return redirect()->route('admin.verification')->with('status', 'Proof approved, ticket closed (demo).');
    }

    /** POST /admin/proofs/{workOrder}/reject */
    public function rejectProof(Request $request, int $workOrder)
    {
        $note   = trim((string) $request->input('review_note', ''));
        $proofs = $this->proofs();

        foreach ($proofs as $i => $p) {
            if ((int) $p['id'] === $workOrder) {
                // Send the ticket back so it can be dispatched again.
                $this->mutate((int) $p['report_id'], fn ($r) => array_merge($r, [
                    'status'        => 'verified',
                    'assigned_unit' => null,
                    'admin_notes'   => $note !== '' ? $note : $r['admin_notes'],
                ]));
                unset($proofs[$i]);
            }
        }
        session([self::PROOFS => array_values($proofs)]);

        return redirect()->route('admin.verification')->with('status', 'Proof rejected (demo).');
    }

    /** POST /admin/logout (demo) */
    public function logout(Request $request)
    {
        $request->session()->forget('demo_admin');

        return redirect()->route('adminlogin')->with('status', 'Signed out of the demo.');
    }

    // -------------------------------------------------------------- helpers

    private function loadReports(): array
    {
        if (!session()->has(self::REPORTS)) {
            session([
                self::REPORTS => $this->seedReports(),
                self::PROOFS  => $this->seedProofs(),
            ]);
        }

        return session(self::REPORTS, []);
    }

    private function proofs(): array
    {
        $this->loadReports(); // makes sure the seed exists

        return session(self::PROOFS, []);
    }

    /** Change one report in the session. Returns the updated row (or null). */
    private function mutate(int $id, callable $fn): ?array
    {
        $all = $this->loadReports();
        $hit = null;

        foreach ($all as $i => $r) {
            if ((int) $r['id'] === $id) {
                $all[$i] = $hit = $fn($r);
                break;
            }
        }

        if ($hit !== null) {
            session([self::REPORTS => $all]);
        }

        return $hit;
    }

    private function locationOf(array $r): string
    {
        $text = implode(', ', array_filter([$r['location_details'] ?? null, $r['barangay'] ?? null]));

        return $text !== '' ? $text : 'Panabo City';
    }

    /**
     * Turns a session row into an object the Blade views can use like a model.
     * It also implements UrlRoutable so route('...', $report) works.
     */
    private function wrap(array $r): object
    {
        $r['category_label'] = self::LABELS[$r['category']] ?? 'Other Hazards';
        $r['location_label'] = $this->locationOf($r);
        [$r['status_label'], $r['status_class']] = self::STATUS[$r['status']] ?? [ucfirst($r['status']), 'bg-secondary'];
        $r['created_at'] = Carbon::parse($r['created_at']);

        return new class($r) implements UrlRoutable {
            public function __construct(private array $d) {}
            public function __get($key) { return $this->d[$key] ?? null; }
            public function __isset($key) { return isset($this->d[$key]); }
            public function getRouteKey() { return $this->d['id']; }
            public function getRouteKeyName() { return 'id'; }
            public function resolveRouteBinding($value, $field = null) { return null; }
            public function resolveChildRouteBinding($childType, $value, $field) { return null; }
        };
    }

    private function placeholder(string $text): string
    {
        $svg = '<svg xmlns="http://www.w3.org/2000/svg" width="400" height="300">'
            . '<rect width="100%" height="100%" fill="#dfe9e1"/>'
            . '<text x="50%" y="50%" font-family="sans-serif" font-size="20" fill="#4b5f52" text-anchor="middle">'
            . e($text) . '</text></svg>';

        return 'data:image/svg+xml;charset=UTF-8,' . rawurlencode($svg);
    }

    private function seedReports(): array
    {
        $row = fn (int $id, string $cat, string $status, string $desc, string $details, string $brgy,
                   ?string $landmark, float $lat, float $lng, int $hoursAgo, ?string $unit = null, ?string $notes = null) => [
            'id'               => $id,
            'reference_code'   => sprintf('CVC-2026-%03d', $id),
            'category'         => $cat,
            'description'      => $desc,
            'location_details' => $details,
            'barangay'         => $brgy,
            'landmark'         => $landmark,
            'asset_tag'        => $cat === 'streetlight' ? 'POLE-' . (100 + $id) : null,
            'reporter_name'    => $id % 2 ? 'Maria Santos' : null,
            'reporter_phone'   => $id % 2 ? '0917 555 01' . $id : null,
            'latitude'         => $lat,
            'longitude'        => $lng,
            'status'           => $status,
            'assigned_unit'    => $unit,
            'admin_notes'      => $notes,
            'photo_path'       => 'demo/none.jpg',
            'created_at'       => now()->subHours($hoursAgo)->toIso8601String(),
        ];

        return [
            $row(1, 'streetlight', 'pending',    'Streetlight is flickering all night near the gate.',  'Main road',       'Brgy. Poblacion',     'City Hall',        7.3085, 125.6850, 3),
            $row(2, 'drainage',    'pending',    'Clogged canal, floods whenever it rains.',            'Beside market',   'Brgy. San Francisco', 'Public Market',    7.3150, 125.6700, 8),
            $row(3, 'road',        'verified',   'Large pothole on the highway.',                       'Highway',         'Brgy. Gredu',         'Gas Station',      7.3120, 125.6900, 30),
            $row(4, 'streetlight', 'dispatched', 'Lamp post is out.',                                   'Corner street',   'Brgy. Poblacion',     'Chapel',           7.3101, 125.6812, 52, 'Electrical Crew A'),
            $row(5, 'tree',        'resolved',   'Fallen branch blocking the sidewalk.',                'School entrance', 'Brgy. New Pandan',    'Elementary School', 7.2990, 125.6770, 120),
            $row(6, 'other',       'rejected',   'Reported a problem in a different city.',             'Unknown',         'Brgy. Sto. Niño',     null,               7.3052, 125.6890, 200, null, 'Outside Panabo City.'),
        ];
    }

    private function seedProofs(): array
    {
        return [[
            'id'           => 1,
            'report_id'    => 4,
            'reference'    => 'CVC-2026-004',
            'title'        => 'Streetlights',
            'location'     => 'Corner street, Brgy. Poblacion',
            'field_note'   => 'Replaced the lamp and tested it at night.',
            'technician'   => 'Electrical Crew A',
            'submitted_at' => now()->subHour()->format('M d, h:i A'),
        ]];
    }
}