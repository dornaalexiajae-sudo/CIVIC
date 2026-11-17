<?php

namespace Tests\Feature;

use App\Models\Report;
use App\Models\User;
use App\Models\WorkOrder;
use App\Services\ReportWorkflow;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ReportHistoryTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    private User $official;

    private Report $report;

    protected function setUp(): void
    {
        parent::setUp();

        $this->admin = User::factory()->create(['name' => 'Ana Admin', 'role' => 'admin', 'is_active' => true]);
        $this->official = User::factory()->create([
            'name' => 'Ben Barangay', 'role' => 'barangay', 'barangay' => 'Cacao', 'is_active' => true,
        ]);

        $this->report = Report::factory()->create(['barangay' => 'Cacao', 'category' => 'road']);

        $workflow = app(ReportWorkflow::class);
        $workflow->verify($this->report, $this->official);
        $workflow->dispatch($this->report->fresh(), $this->admin, 'Road Repair Team', 'Bring cold patch.', null);
    }

    public function test_admin_sees_who_changed_what_and_when(): void
    {
        $this->actingAs($this->admin)
            ->get(route('admin.reports.show', $this->report))
            ->assertOk()
            ->assertSee($this->report->reference_code)
            ->assertSeeInOrder(['Report received', 'Verified by your barangay', 'Crew dispatched'])
            ->assertSee('Ben Barangay')
            ->assertSee('Barangay official')
            ->assertSee('Ana Admin')
            ->assertSee('Pending review')
            ->assertSee('Verified')
            ->assertSee('Bring cold patch.')
            ->assertSee('Road Repair Team');
    }

    public function test_crew_blocker_and_proof_review_show_on_the_work_order(): void
    {
        $workOrder = $this->report->workOrders()->sole();
        $workOrder->update([
            'blocked_at' => now(),
            'blocked_reason' => 'no_materials',
            'blocked_note' => 'Waiting for asphalt.',
        ]);

        $this->actingAs($this->admin)
            ->get(route('admin.reports.show', $this->report))
            ->assertOk()
            ->assertSee(WorkOrder::BLOCK_REASONS['no_materials'])
            ->assertSee('Waiting for asphalt.')
            ->assertSee('st-blocked', false)
            ->assertDontSee('<span class="ov-tag ms-0">Assigned</span>', false);
    }

    public function test_summary_links_to_street_view_at_the_report_location(): void
    {
        $this->actingAs($this->admin)
            ->get(route('admin.reports.show', $this->report))
            ->assertOk()
            ->assertSee('map_action=pano&amp;viewpoint='.(float) $this->report->latitude.','.(float) $this->report->longitude, false);
    }

    public function test_list_links_each_report_to_its_history(): void
    {
        $this->actingAs($this->admin)
            ->get(route('admin.reports'))
            ->assertOk()
            ->assertSee(route('admin.reports.show', $this->report), false);
    }

    public function test_barangay_official_sees_history_for_their_own_barangay_only(): void
    {
        $this->actingAs($this->official)
            ->get(route('barangay.reports.show', $this->report))
            ->assertOk()
            ->assertSee('Crew dispatched');

        $elsewhere = Report::factory()->create(['barangay' => 'Gredu (Poblacion)']);

        $this->get(route('barangay.reports.show', $elsewhere))->assertNotFound();
    }

    public function test_technicians_and_guests_cannot_open_it(): void
    {
        $tech = User::factory()->create(['role' => 'technician', 'unit' => 'Road Repair Team', 'is_active' => true]);

        $this->actingAs($tech)->get(route('admin.reports.show', $this->report))->assertForbidden();

        auth()->logout();
        $this->get(route('admin.reports.show', $this->report))->assertRedirect();
    }
}
