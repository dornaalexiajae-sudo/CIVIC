<?php

namespace Tests\Feature;

use App\Http\Controllers\Barangay\DashboardController as BarangayDashboard;
use App\Models\Report;
use App\Models\User;
use App\Models\WorkOrder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * A barangay hands a report up to the City LGU when the fix is beyond its equipment or budget.
 * After that only the City can send a crew; the reason stays staff-only.
 */
class BarangayEscalationTest extends TestCase
{
    use RefreshDatabase;

    private const HOME = 'Gredu (Poblacion)';

    private User $admin;

    private User $official;

    protected function setUp(): void
    {
        parent::setUp();

        $this->admin = User::factory()->create(['role' => 'admin', 'is_active' => true]);
        $this->official = User::factory()->create(['role' => 'barangay', 'barangay' => self::HOME, 'is_active' => true]);
    }

    private function verifiedReport(array $attributes = []): Report
    {
        return Report::factory()->status('in_review')->create(['barangay' => self::HOME, 'category' => 'road'] + $attributes);
    }

    private function blockedReport(): Report
    {
        $report = Report::factory()->status('in_progress')->create(['barangay' => self::HOME, 'assigned_unit' => 'Road Repair Team']);
        WorkOrder::factory()->create(['report_id' => $report->id, 'unit' => 'Road Repair Team', 'status' => 'assigned', 'blocked_at' => now(), 'blocked_reason' => 'no_materials']);

        return $report;
    }

    public function test_official_escalates_a_verified_report_to_the_city(): void
    {
        $report = $this->verifiedReport();

        $this->actingAs($this->official)
            ->post(route('barangay.reports.escalate', $report), ['escalation_reason' => 'budget', 'escalation_note' => 'Needs a backhoe.'])
            ->assertRedirect()->assertSessionHasNoErrors();

        $report->refresh();
        $this->assertTrue($report->isEscalated());
        $this->assertSame($this->official->id, $report->escalated_by);
        $this->assertSame('budget', $report->escalation_reason);
        $this->assertSame('Needs a backhoe.', $report->escalation_note);
        $this->assertSame('in_review', $report->status); // escalating does not change the status
        $this->assertDatabaseHas('report_updates', ['report_id' => $report->id, 'user_id' => $this->official->id, 'title' => 'Passed to the City']);
    }

    public function test_official_can_escalate_a_job_their_crew_flagged_as_blocked(): void
    {
        $report = $this->blockedReport();

        $this->actingAs($this->official)
            ->post(route('barangay.reports.escalate', $report), ['escalation_reason' => 'equipment'])
            ->assertSessionHasNoErrors();

        $this->assertTrue($report->refresh()->isEscalated());
        $this->assertNull($report->escalation_note);
    }

    public function test_barangay_cannot_dispatch_or_reassign_after_escalating(): void
    {
        $verified = $this->verifiedReport(['escalated_at' => now(), 'escalation_reason' => 'budget']);
        $blocked = $this->blockedReport();
        $blocked->update(['escalated_at' => now(), 'escalation_reason' => 'equipment']);

        $this->actingAs($this->official)
            ->post(route('barangay.reports.dispatch', $verified), ['assigned_unit' => 'Road Repair Team'])
            ->assertSessionHasErrors(['report' => BarangayDashboard::ESCALATED]);
        $this->post(route('barangay.reports.reassign', $blocked), ['assigned_unit' => 'Road Repair Team'])
            ->assertSessionHasErrors(['report' => BarangayDashboard::ESCALATED]);

        $this->assertSame('in_review', $verified->refresh()->status);
        $this->assertSame(1, WorkOrder::count());
    }

    public function test_the_city_can_dispatch_an_escalated_report(): void
    {
        $report = $this->verifiedReport(['escalated_at' => now(), 'escalation_reason' => 'budget']);

        $this->actingAs($this->admin)
            ->post(route('admin.reports.dispatch', $report), ['assigned_unit' => 'Road Repair Team'])
            ->assertSessionHasNoErrors();

        $this->assertSame('in_progress', $report->refresh()->status);
        $this->assertSame($this->admin->id, $report->workOrders()->sole()->assigned_by);
    }

    public function test_only_verified_or_blocked_open_reports_can_be_escalated_once(): void
    {
        $pending = Report::factory()->create(['barangay' => self::HOME]);
        $working = Report::factory()->status('in_progress')->create(['barangay' => self::HOME]);
        $closed = Report::factory()->status('resolved')->create(['barangay' => self::HOME]);
        $already = $this->verifiedReport(['escalated_at' => now(), 'escalation_reason' => 'budget']);

        $this->actingAs($this->official);
        foreach ([$pending, $working, $closed, $already] as $report) {
            $this->post(route('barangay.reports.escalate', $report), ['escalation_reason' => 'budget'])->assertSessionHasErrors('report');
        }

        $this->assertNull($pending->refresh()->escalated_at);
        $this->assertNull($working->refresh()->escalated_at);
        $this->assertNull($closed->refresh()->escalated_at);
    }

    public function test_a_reason_is_required_and_other_needs_a_note(): void
    {
        $report = $this->verifiedReport();

        $this->actingAs($this->official);
        $this->post(route('barangay.reports.escalate', $report))->assertSessionHasErrors('escalation_reason');
        $this->post(route('barangay.reports.escalate', $report), ['escalation_reason' => 'made-up'])->assertSessionHasErrors('escalation_reason');
        $this->post(route('barangay.reports.escalate', $report), ['escalation_reason' => 'other'])->assertSessionHasErrors('escalation_note');

        $this->assertNull($report->refresh()->escalated_at);
    }

    public function test_official_cannot_escalate_another_barangays_report_and_the_city_has_no_route(): void
    {
        $theirs = Report::factory()->status('in_review')->create(['barangay' => 'Cagangohan']);
        $mine = $this->verifiedReport();

        $this->actingAs($this->official)->post(route('barangay.reports.escalate', $theirs), ['escalation_reason' => 'budget'])->assertNotFound();
        $this->actingAs($this->admin)->post(route('barangay.reports.escalate', $mine), ['escalation_reason' => 'budget'])->assertForbidden();

        $this->assertNull($theirs->refresh()->escalated_at);
        $this->assertNull($mine->refresh()->escalated_at);
    }

    public function test_the_city_cannot_forward_an_escalated_report(): void
    {
        $report = $this->verifiedReport(['escalated_at' => now(), 'escalation_reason' => 'budget']);

        $this->actingAs($this->admin)->post(route('admin.reports.forward', $report))->assertSessionHasErrors('report');

        $this->assertNull($report->refresh()->forwarded_at);
    }

    public function test_screens_show_the_escalate_button_and_the_escalated_report(): void
    {
        $open = $this->verifiedReport();
        $escalated = $this->verifiedReport(['escalated_at' => now(), 'escalation_reason' => 'budget', 'escalation_note' => 'Too big for us.']);

        $this->actingAs($this->official)->get(route('barangay.reports'))
            ->assertOk()
            ->assertSee(route('barangay.reports.escalate', $open), false)
            ->assertDontSee(route('barangay.reports.escalate', $escalated), false)
            ->assertSee('Escalated to the City LGU')
            ->assertSee('Beyond our barangay budget — Too big for us.')
            ->assertSee('data-id="'.$open->id.'"', false)
            ->assertDontSee('data-id="'.$escalated->id.'"', false);

        $this->actingAs($this->admin)->get(route('admin.reports', ['status' => 'escalated']))
            ->assertOk()
            ->assertSee($escalated->reference_code)
            ->assertDontSee($open->reference_code)
            ->assertSee('Escalated by Brgy. '.self::HOME)
            ->assertSee('data-id="'.$escalated->id.'"', false);
    }

    public function test_escalated_tab_lists_only_open_escalated_reports_in_the_barangay(): void
    {
        $escalated = $this->verifiedReport(['escalated_at' => now(), 'escalation_reason' => 'budget']);
        $open = $this->verifiedReport();
        $closed = Report::factory()->status('resolved')->create(['barangay' => self::HOME, 'escalated_at' => now()]);

        $this->actingAs($this->official)->get(route('barangay.reports', ['status' => 'escalated']))
            ->assertOk()
            ->assertSee($escalated->reference_code)
            ->assertDontSee($open->reference_code)
            ->assertDontSee($closed->reference_code);
    }

    public function test_resident_tracker_shows_the_handover_but_not_the_reason(): void
    {
        $report = $this->verifiedReport();
        $this->actingAs($this->official)->post(route('barangay.reports.escalate', $report), ['escalation_reason' => 'budget', 'escalation_note' => 'internal budget gripe']);

        $this->getJson(route('home.track', $report->reference_code))
            ->assertOk()
            ->assertSee('Passed to the City')
            ->assertDontSee('internal budget gripe')
            ->assertDontSee('Beyond our barangay budget');
    }
}
