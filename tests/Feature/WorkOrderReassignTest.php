<?php

namespace Tests\Feature;

use App\Models\Report;
use App\Models\User;
use App\Models\WorkOrder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class WorkOrderReassignTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    protected function setUp(): void
    {
        parent::setUp();

        Storage::fake('public');

        $this->admin = User::factory()->create(['role' => 'admin', 'is_active' => true]);
    }

    private function blockedJob(string $barangay = 'Gredu (Poblacion)'): WorkOrder
    {
        $report = Report::factory()->status('in_progress')->create([
            'barangay' => $barangay,
            'assigned_unit' => 'Electrical Crew A',
        ]);

        return WorkOrder::factory()->blocked()->create([
            'report_id' => $report->id,
            'unit' => 'Electrical Crew A',
            'assigned_by' => $this->admin->id,
        ]);
    }

    public function test_admin_reassigns_a_blocked_job_to_another_crew(): void
    {
        $blocked = $this->blockedJob();
        $report = $blocked->report;
        $visit = now()->addDays(3)->toDateString();

        $this->actingAs($this->admin)
            ->post(route('admin.reports.reassign', $report), [
                'assigned_unit' => 'Electrical Crew B',
                'scheduled_for' => $visit,
                'note' => 'Parts are in the depot now.',
            ])
            ->assertRedirect()
            ->assertSessionHasNoErrors();

        $this->assertSame('cancelled', $blocked->fresh()->status);

        $report->refresh();
        $this->assertSame('in_progress', $report->status);
        $this->assertSame('Electrical Crew B', $report->assigned_unit);

        $new = $report->latestWorkOrder()->sole();
        $this->assertNotSame($blocked->id, $new->id);
        $this->assertSame('Electrical Crew B', $new->unit);
        $this->assertSame('assigned', $new->status);
        $this->assertNull($new->blocked_at);
        $this->assertSame($visit, $new->scheduled_at->toDateString());

        $this->assertDatabaseHas('report_updates', [
            'report_id' => $report->id,
            'user_id' => $this->admin->id,
            'title' => 'Crew rescheduled',
            'old_status' => 'in_progress',
            'new_status' => 'in_progress',
        ]);
    }

    public function test_reassigned_job_leaves_the_blocked_list(): void
    {
        $blocked = $this->blockedJob();

        $this->actingAs($this->admin)
            ->post(route('admin.reports.reassign', $blocked->report), ['assigned_unit' => 'Electrical Crew A'])
            ->assertSessionHasNoErrors();

        $this->get(route('admin.reports', ['status' => 'blocked']))
            ->assertOk()
            ->assertViewHas('blockedCount', 0)
            ->assertViewHas('reports', fn ($reports) => $reports->isEmpty());
    }

    public function test_only_blocked_jobs_can_be_reassigned(): void
    {
        $report = Report::factory()->status('in_progress')->create();
        $workOrder = WorkOrder::factory()->create(['report_id' => $report->id, 'assigned_by' => $this->admin->id]);

        $this->actingAs($this->admin)
            ->post(route('admin.reports.reassign', $report), ['assigned_unit' => 'Road Repair Team'])
            ->assertSessionHasErrors('report');

        $this->assertSame('assigned', $workOrder->fresh()->status);
        $this->assertSame(1, $report->workOrders()->count());
    }

    public function test_crew_cannot_submit_proof_on_a_cancelled_job(): void
    {
        $blocked = $this->blockedJob();
        $tech = User::factory()->create(['role' => 'technician', 'unit' => 'Electrical Crew A', 'is_active' => true]);

        $this->actingAs($this->admin)
            ->post(route('admin.reports.reassign', $blocked->report), ['assigned_unit' => 'Electrical Crew B']);

        $this->actingAs($tech)
            ->post(route('tech.proof', $blocked), [
                'proof_photo' => UploadedFile::fake()->image('after.jpg', 800, 600),
                'action_taken' => 'Replaced the bulb and tested it.',
            ])
            ->assertSessionHasErrors('proof_photo');

        $this->assertSame('none', $blocked->fresh()->review_status);
    }

    public function test_barangay_official_reassigns_a_blocked_job_in_their_barangay(): void
    {
        $official = User::factory()->create(['role' => 'barangay', 'barangay' => 'Gredu (Poblacion)', 'is_active' => true]);
        $blocked = $this->blockedJob();
        $blocked->report->update(['forwarded_at' => now()]); // the City referred it to the barangay

        $this->actingAs($official)
            ->post(route('barangay.reports.reassign', $blocked->report), ['assigned_unit' => 'Electrical Crew B'])
            ->assertSessionHasNoErrors();

        $this->assertSame('cancelled', $blocked->fresh()->status);
    }

    public function test_barangay_official_cannot_reassign_another_barangays_job(): void
    {
        $official = User::factory()->create(['role' => 'barangay', 'barangay' => 'Cacao', 'is_active' => true]);
        $blocked = $this->blockedJob('Gredu (Poblacion)');

        $this->actingAs($official)
            ->post(route('barangay.reports.reassign', $blocked->report), ['assigned_unit' => 'Electrical Crew B'])
            ->assertNotFound();

        $this->assertSame('assigned', $blocked->fresh()->status);
    }
}
