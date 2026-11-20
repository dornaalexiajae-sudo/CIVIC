<?php

namespace Tests\Feature;

use App\Models\Report;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BarangayPortalTest extends TestCase
{
    use RefreshDatabase;

    private User $official;

    protected function setUp(): void
    {
        parent::setUp();

        $this->official = User::factory()->create([
            'role' => 'barangay',
            'barangay' => 'Gredu (Poblacion)',
            'email' => 'gredu@panabocity.gov.ph',
            'password' => 'Patrol#Brgy2026',
            'is_active' => true,
        ]);
    }

    public function test_official_signs_in_on_the_staff_page_and_lands_on_the_barangay_portal(): void
    {
        $this->post('/adminlogin', ['email' => 'gredu@panabocity.gov.ph', 'password' => 'Patrol#Brgy2026'])
            ->assertRedirect(route('barangay.dashboard'));

        $this->assertAuthenticatedAs($this->official);
    }

    public function test_official_only_sees_reports_from_their_barangay(): void
    {
        $mine = Report::factory()->create(['barangay' => 'Gredu (Poblacion)']);
        $other = Report::factory()->create(['barangay' => 'Cagangohan']);

        $this->actingAs($this->official)->get(route('barangay.reports'))
            ->assertOk()
            ->assertSee('Brgy. Gredu (Poblacion)')
            ->assertSee($mine->reference_code)
            ->assertDontSee($other->reference_code);
    }

    public function test_official_verifies_and_dispatches_with_a_visit_date(): void
    {
        $report = Report::factory()->create(['barangay' => 'Gredu (Poblacion)', 'category' => 'road']);
        $visit = now()->addDays(2)->toDateString();

        $this->actingAs($this->official)->post(route('barangay.reports.verify', $report))->assertRedirect();
        $this->assertSame('in_review', $report->refresh()->status);
        $this->assertSame($this->official->id, $report->verified_by);
        $this->assertDatabaseHas('report_updates', ['report_id' => $report->id, 'title' => 'Verified by your barangay']);

        $report->update(['forwarded_at' => now()]); // the City referred it to the barangay

        $this->post(route('barangay.reports.dispatch', $report), [
            'assigned_unit' => 'Road Repair Team',
            'scheduled_for' => $visit,
        ])->assertRedirect()->assertSessionHasNoErrors();

        $this->assertSame('in_progress', $report->refresh()->status);
        $workOrder = $report->workOrders()->sole();
        $this->assertSame('Road Repair Team', $workOrder->unit);
        $this->assertSame($this->official->id, $workOrder->assigned_by);
        $this->assertSame($visit, $workOrder->scheduled_at->toDateString());
    }

    public function test_official_can_reject_a_report_with_a_reason(): void
    {
        $report = Report::factory()->create(['barangay' => 'Gredu (Poblacion)']);

        $this->actingAs($this->official)
            ->post(route('barangay.reports.reject', $report), ['rejection_reason' => 'Already fixed by the barangay.'])
            ->assertRedirect();

        $this->assertSame('rejected', $report->refresh()->status);
        $this->assertSame('Already fixed by the barangay.', $report->rejection_reason);
    }

    public function test_official_cannot_act_on_another_barangays_report(): void
    {
        $report = Report::factory()->create(['barangay' => 'Cagangohan']);

        $this->actingAs($this->official)->post(route('barangay.reports.verify', $report))->assertNotFound();
        $this->assertSame('pending', $report->refresh()->status);
    }

    public function test_dispatch_date_cannot_be_in_the_past(): void
    {
        $report = Report::factory()->status('in_review')->create(['barangay' => 'Gredu (Poblacion)']);

        $this->actingAs($this->official)
            ->post(route('barangay.reports.dispatch', $report), [
                'assigned_unit' => 'Road Repair Team',
                'scheduled_for' => now()->subDay()->toDateString(),
            ])
            ->assertSessionHasErrors('scheduled_for');

        $this->assertSame('in_review', $report->refresh()->status);
    }

    public function test_official_cannot_open_city_admin_pages(): void
    {
        $this->actingAs($this->official)->get(route('admin.reports'))->assertForbidden();
        $this->actingAs($this->official)->get(route('admin.accounts.index'))->assertForbidden();
    }

    public function test_admin_cannot_open_the_barangay_portal(): void
    {
        $admin = User::factory()->create(['role' => 'admin', 'is_active' => true]);

        $this->actingAs($admin)->get(route('barangay.dashboard'))->assertForbidden();
    }
}
