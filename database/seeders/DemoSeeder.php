<?php

namespace Database\Seeders;

use App\Models\Report;
use App\Models\User;
use App\Models\WorkOrder;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Storage;

/**
 * Defense demo data: sample Panabo reports in every status, with timelines and work orders.
 * Ported from the old session seeds ($demoStore in routes/web.php, DemoMapController::seed,
 * DemoDashboardController::seedReports/seedProofs, TechController::seedJobs).
 *
 * Needs AdminSeeder and TechnicianSeeder to have run first.
 */
class DemoSeeder extends Seeder
{
    /**
     * Demo photos copied onto the public disk: "demo/{category}.jpg" is the resident's photo and
     * "demo/{category}-after.jpg" the crew's proof of the same spot. A missing file seeds no photo.
     */
    private const PHOTOS = [
        'demo/streetlight.jpg' => 'images/demo/streetlight.jpg',
        'demo/streetlight-after.jpg' => 'images/demo/after.jpg',
        'demo/road.jpg' => 'images/road.jpg',
        'demo/road-after.jpg' => 'images/demo/road-after.jpg',
        'demo/drainage.jpg' => 'images/cloggeddrainage.jpg',
        'demo/drainage-after.jpg' => 'images/demo/drainage-after.jpg',
        'demo/tree.jpg' => 'images/trees.jpg',
        'demo/tree-after.jpg' => 'images/demo/tree-after.jpg',
        'demo/calamity.jpg' => 'images/debris.jpg',
    ];

    private ?User $admin = null;

    public function run(): void
    {
        $this->admin = User::where('role', 'admin')->orderBy('id')->first();
        $photos = $this->copyDemoPhotos();

        foreach ($this->reports() as $row) {
            $this->seedReport($row, $photos);
        }
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    private function reports(): array
    {
        return [
            // --- pending: just received
            ['category' => 'streetlight', 'status' => 'pending', 'barangay' => 'Gredu (Poblacion)', 'lat' => 7.30850, 'lng' => 125.68500,
                'details' => 'Main road near the gate', 'landmark' => 'City Hall', 'asset_tag' => 'POLE-101',
                'description' => 'Streetlight is flickering all night near the gate.', 'hours' => 3, 'name' => 'Maria Santos', 'phone' => '09175550101'],
            ['category' => 'road', 'status' => 'pending', 'barangay' => 'San Francisco (Poblacion)', 'lat' => 7.31250, 'lng' => 125.67700,
                'details' => 'Main road', 'landmark' => 'Public Market',
                'description' => 'Large pothole on the main road, motorcycles swerve to avoid it.', 'hours' => 6],
            ['category' => 'calamity', 'status' => 'pending', 'barangay' => 'Cagangohan', 'lat' => 7.29600, 'lng' => 125.69900,
                'details' => 'Riverbank behind the chapel', 'landmark' => 'Bridge',
                'description' => 'Riverbank erosion after heavy rain, the path is getting narrow.', 'hours' => 5, 'name' => 'Jose Dela Cruz', 'phone' => '09185550102'],
            ['category' => 'drainage', 'status' => 'pending', 'barangay' => 'Santo Niño (Poblacion)', 'lat' => 7.30520, 'lng' => 125.68900,
                'details' => 'Beside the market', 'landmark' => 'Public Market',
                'description' => 'Clogged canal beside the market, floods whenever it rains.', 'hours' => 8],

            // --- in_review: verified by the City, waiting for a crew
            ['category' => 'drainage', 'status' => 'in_review', 'barangay' => 'J.P. Laurel', 'lat' => 7.30400, 'lng' => 125.68000,
                'details' => 'Purok 3 canal', 'landmark' => 'Barangay Hall',
                'description' => 'Canal grate is broken and blocked with garbage.', 'hours' => 30, 'name' => 'Ana Reyes', 'phone' => '09275550103'],
            ['category' => 'road', 'status' => 'in_review', 'barangay' => 'New Visayas', 'lat' => 7.31800, 'lng' => 125.68800,
                'details' => 'National highway', 'landmark' => 'Gas Station',
                'description' => 'Large pothole on the highway, near the gas station entrance.', 'hours' => 26],
            ['category' => 'tree', 'status' => 'in_review', 'barangay' => 'Kasilak', 'lat' => 7.29200, 'lng' => 125.67100,
                'details' => 'Road to the school', 'landmark' => 'Day Care Center',
                'description' => 'Leaning acacia tree with cracked trunk over the road.', 'hours' => 20],

            // --- in_progress: crew dispatched (various work-order states)
            ['category' => 'streetlight', 'status' => 'in_progress', 'barangay' => 'San Francisco (Poblacion)', 'lat' => 7.31500, 'lng' => 125.67000,
                'details' => 'Near the plaza', 'landmark' => 'Basketball court', 'asset_tag' => 'POLE-203',
                'description' => 'Two lamps are out on the same pole.', 'hours' => 50,
                'work_order' => ['unit' => 'Electrical Crew A', 'state' => 'blocked']],
            ['category' => 'streetlight', 'status' => 'in_progress', 'barangay' => 'Gredu (Poblacion)', 'lat' => 7.31010, 'lng' => 125.68120,
                'details' => 'Corner street', 'landmark' => 'Chapel', 'asset_tag' => 'POLE-104',
                'description' => 'Lamp post is out, the corner is very dark at night.', 'hours' => 52, 'name' => 'Liza Mendoza', 'phone' => '09175550104',
                'work_order' => ['unit' => 'Electrical Crew A', 'state' => 'redo']],
            ['category' => 'streetlight', 'status' => 'in_progress', 'barangay' => 'New Pandan (Poblacion)', 'lat' => 7.30100, 'lng' => 125.67900,
                'details' => 'Beside the school', 'landmark' => 'Elementary School', 'asset_tag' => 'POLE-204',
                'description' => 'Broken streetlight near the school entrance.', 'hours' => 40,
                'work_order' => ['unit' => 'Electrical Crew A', 'state' => 'submitted']],
            ['category' => 'drainage', 'status' => 'in_progress', 'barangay' => 'Salvacion', 'lat' => 7.29000, 'lng' => 125.66400,
                'details' => 'Purok 5 drainage line', 'landmark' => 'Covered court',
                'description' => 'Drainage overflowing onto the road after every rain.', 'hours' => 60,
                'work_order' => ['unit' => 'Drainage & Flood Unit', 'state' => 'submitted']],
            ['category' => 'road', 'status' => 'in_progress', 'barangay' => 'Quezon', 'lat' => 7.32300, 'lng' => 125.67500,
                'details' => 'Farm-to-market road', 'landmark' => 'Rice mill',
                'description' => 'Road shoulder collapsed, one lane is unsafe for trucks.', 'hours' => 72, 'name' => 'Ramon Garcia', 'phone' => '09995550105',
                'work_order' => ['unit' => 'Road Repair Team', 'state' => 'assigned']],
            ['category' => 'streetlight', 'status' => 'in_progress', 'barangay' => 'Datu Abdul Dadia', 'lat' => 7.28400, 'lng' => 125.68300,
                'details' => 'Highway curve', 'landmark' => 'Waiting shed', 'asset_tag' => 'POLE-310',
                'description' => 'Dim light on the highway curve, hard to see at night.', 'hours' => 45,
                'work_order' => ['unit' => 'Electrical Crew B', 'state' => 'assigned']],

            // --- resolved: proof approved
            ['category' => 'streetlight', 'status' => 'resolved', 'barangay' => 'Gredu (Poblacion)', 'lat' => 7.30950, 'lng' => 125.68300,
                'details' => 'Near the corner store', 'landmark' => 'Sari-sari store', 'asset_tag' => 'POLE-101',
                'description' => 'Broken streetlight near the corner store.', 'hours' => 120, 'resolved_hours' => 72,
                'work_order' => ['unit' => 'Electrical Crew A', 'state' => 'approved']],
            ['category' => 'tree', 'status' => 'resolved', 'barangay' => 'New Pandan (Poblacion)', 'lat' => 7.29900, 'lng' => 125.67700,
                'details' => 'School entrance', 'landmark' => 'Elementary School',
                'description' => 'Fallen branch blocking the sidewalk.', 'hours' => 168, 'resolved_hours' => 120, 'name' => 'Maria Santos', 'phone' => '09175550101',
                'work_order' => ['unit' => 'Forestry Response Unit', 'state' => 'approved']],
            ['category' => 'drainage', 'status' => 'resolved', 'barangay' => 'Santo Niño (Poblacion)', 'lat' => 7.30600, 'lng' => 125.68700,
                'details' => 'Market canal', 'landmark' => 'Public Market',
                'description' => 'Clogged canal beside the market.', 'hours' => 200, 'resolved_hours' => 50,
                'work_order' => ['unit' => 'Drainage & Flood Unit', 'state' => 'approved']],
            ['category' => 'road', 'status' => 'resolved', 'barangay' => 'Southern Davao', 'lat' => 7.27800, 'lng' => 125.67600,
                'details' => 'Barangay road', 'landmark' => 'Health Center',
                'description' => 'Deep pothole in front of the health center.', 'hours' => 260, 'resolved_hours' => 30,
                'work_order' => ['unit' => 'Road Repair Team', 'state' => 'approved']],

            // --- rejected
            ['category' => 'other', 'status' => 'rejected', 'barangay' => 'Santo Niño (Poblacion)', 'lat' => 7.30480, 'lng' => 125.68950,
                'details' => 'Unknown', 'landmark' => null,
                'description' => 'Reported a problem that is in a different city.', 'hours' => 200,
                'rejection_reason' => 'The hazard is outside Panabo City.'],
            ['category' => 'road', 'status' => 'rejected', 'barangay' => 'Kauswagan', 'lat' => 7.31400, 'lng' => 125.69500,
                'details' => 'Purok 2', 'landmark' => 'Chapel',
                'description' => 'Same pothole as an earlier report on this road.', 'hours' => 90,
                'rejection_reason' => 'Duplicate of an existing report that is already being handled.'],
        ];
    }

    /**
     * @param  array<string, mixed>  $row
     * @param  array<string, string|null>  $photos
     */
    private function seedReport(array $row, array $photos): void
    {
        $created = now()->subHours($row['hours']);
        $status = $row['status'];
        $reached = fn (string $step) => array_search($status, ['pending', 'in_review', 'in_progress', 'resolved'], true)
            >= array_search($step, ['pending', 'in_review', 'in_progress', 'resolved'], true)
            && $status !== 'rejected';

        $verifiedAt = $created->copy()->addHours(2);
        $dispatchedAt = $created->copy()->addHours(5);
        $resolvedAt = isset($row['resolved_hours']) ? now()->subHours($row['resolved_hours']) : null;
        $unit = $row['work_order']['unit'] ?? null;

        $report = new Report;
        $report->forceFill([
            'category' => $row['category'],
            'status' => $status,
            'source' => 'resident',
            'priority' => in_array($row['category'], ['calamity', 'tree'], true) ? 'high' : 'normal',
            'latitude' => $row['lat'],
            'longitude' => $row['lng'],
            'barangay' => $row['barangay'],
            'location_details' => $row['details'],
            'landmark' => $row['landmark'],
            'asset_tag' => $row['asset_tag'] ?? null,
            'description' => $row['description'],
            'photo_path' => $photos["demo/{$row['category']}.jpg"] ?? null,
            'after_photo_path' => $status === 'resolved' ? ($photos["demo/{$row['category']}-after.jpg"] ?? null) : null,
            'reporter_name' => $row['name'] ?? null,
            'reporter_phone' => $row['phone'] ?? null,
            'submitted_ip' => '127.0.0.1',
            'assigned_unit' => $unit,
            'dispatched_at' => $reached('in_progress') ? $dispatchedAt : null,
            'verified_by' => $reached('in_review') ? $this->admin?->id : null,
            'verified_at' => $reached('in_review') ? $verifiedAt : null,
            'rejection_reason' => $row['rejection_reason'] ?? null,
            'resolved_at' => $resolvedAt,
            'created_at' => $created,
            'updated_at' => $resolvedAt ?? $created,
        ])->save();

        // The model's created hook wrote "Report received" with today's time; backdate it.
        $report->updates()->update(['created_at' => $created, 'updated_at' => $created]);

        if ($status === 'rejected') {
            $this->addUpdate($report, $created->copy()->addHours(3), 'Report not accepted', $row['rejection_reason'], 'rejected', 'pending');

            return;
        }

        if ($reached('in_review')) {
            $this->addUpdate($report, $verifiedAt, 'Verified by City', 'A city inspector confirmed the hazard.', 'in_review', 'pending');
        }

        if ($reached('in_progress')) {
            $this->addUpdate($report, $dispatchedAt, 'Crew dispatched', "Assigned to {$unit}.", 'in_progress', 'in_review');
            $this->seedWorkOrder($report, $row['work_order']['state'], $dispatchedAt, $resolvedAt, $photos);
        }

        if ($status === 'resolved') {
            $this->addUpdate($report, $resolvedAt, 'Repair confirmed', 'The City checked the repair photo and closed this report. Thank you for reporting!', 'resolved', 'in_progress');
        }
    }

    /**
     * @param  array<string, string|null>  $photos
     */
    private function seedWorkOrder(Report $report, string $state, Carbon $dispatchedAt, ?Carbon $resolvedAt, array $photos): void
    {
        $technician = User::where('role', 'technician')->where('unit', $report->assigned_unit)->first();
        $proofPhoto = $photos["demo/{$report->category}-after.jpg"] ?? null;

        $attributes = [
            'report_id' => $report->id,
            'technician_id' => $technician?->id,
            'assigned_by' => $this->admin?->id ?? $technician?->id,
            'unit' => $report->assigned_unit,
            'scheduled_at' => $dispatchedAt->copy()->addDay(),
            'status' => 'assigned',
            'review_status' => 'none',
            'remarks' => 'Please check the site and send a clear proof photo.',
        ];

        $attributes = array_merge($attributes, match ($state) {
            'blocked' => [
                'blocked_at' => now()->subHours(2),
                'blocked_reason' => 'no_materials',
                'blocked_note' => 'Needs a taller ladder truck.',
            ],
            'redo' => [
                'status' => 'in_progress',
                'review_status' => 'rejected',
                'review_note' => 'The photo is too dark. Please retake it in daylight.',
                'proof_photo_path' => $proofPhoto,
                'field_log' => 'Replaced the bulb.',
                'proof_submitted_at' => now()->subHours(10),
            ],
            'submitted' => [
                'status' => 'in_progress',
                'review_status' => 'submitted',
                'proof_photo_path' => $proofPhoto,
                'field_log' => 'Repair finished and tested on site.',
                'proof_submitted_at' => now()->subHour(),
            ],
            'approved' => [
                'status' => 'completed',
                'review_status' => 'approved',
                'proof_photo_path' => $proofPhoto,
                'field_log' => 'Repair finished and checked on site by the crew.',
                'proof_submitted_at' => $resolvedAt?->copy()->subHours(4),
                'completed_at' => $resolvedAt?->copy()->subHours(4),
            ],
            default => [],
        });

        $workOrder = new WorkOrder;
        $workOrder->forceFill($attributes + ['created_at' => $dispatchedAt, 'updated_at' => $dispatchedAt])->save();
    }

    private function addUpdate(Report $report, Carbon $at, string $title, ?string $note, string $status, string $oldStatus): void
    {
        $update = $report->updates()->make([
            'user_id' => $this->admin?->id,
            'title' => $title,
            'note' => $note,
            'status' => $status,
            'old_status' => $oldStatus,
            'new_status' => $status,
        ]);
        $update->created_at = $at;
        $update->updated_at = $at;
        $update->save();
    }

    /**
     * Copies the bundled demo photos onto the public disk so PhotoStore::url() can serve them.
     *
     * @return array<string, string|null> disk path, or null when the source image is missing
     */
    private function copyDemoPhotos(): array
    {
        $paths = [];
        foreach (self::PHOTOS as $diskPath => $publicFile) {
            $source = public_path($publicFile);
            if (! is_file($source)) {
                $paths[$diskPath] = null;

                continue;
            }
            Storage::disk('public')->put($diskPath, file_get_contents($source));
            $paths[$diskPath] = $diskPath;
        }

        return $paths;
    }
}
