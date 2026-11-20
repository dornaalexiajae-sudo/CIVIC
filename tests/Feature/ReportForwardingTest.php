<?php

namespace Tests\Feature;

use App\Http\Controllers\Barangay\DashboardController as BarangayDashboard;
use App\Models\Report;
use App\Models\User;
use App\Models\WorkOrder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Testing\TestResponse;
use Tests\TestCase;

/**
 * Hierarchy: every report is visible to the City and to its barangay. The City can always dispatch;
 * the barangay can dispatch only after the City forwards (refers) the report to it.
 */
class ReportForwardingTest extends TestCase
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

    private function dispatchAs(User $user, Report $report): TestResponse
    {
        $route = $user->isAdmin() ? 'admin.reports.dispatch' : 'barangay.reports.dispatch';

        return $this->actingAs($user)->post(route($route, $report), ['assigned_unit' => 'Road Repair Team']);
    }

    public function test_a_new_report_is_seen_by_both_the_city_and_its_barangay(): void
    {
        $report = Report::factory()->create(['barangay' => self::HOME]);

        $this->actingAs($this->admin)->get(route('admin.reports'))->assertOk()->assertSee($report->reference_code);
        $this->actingAs($this->official)->get(route('barangay.reports'))->assertOk()->assertSee($report->reference_code);
    }

    public function test_barangay_cannot_dispatch_a_report_that_was_not_forwarded(): void
    {
        $report = $this->verifiedReport();

        $this->dispatchAs($this->official, $report)->assertSessionHasErrors(['report' => BarangayDashboard::NOT_FORWARDED]);

        $this->assertSame('in_review', $report->refresh()->status);
        $this->assertSame(0, WorkOrder::count());
    }

    public function test_the_city_can_dispatch_without_forwarding(): void
    {
        $report = $this->verifiedReport();

        $this->dispatchAs($this->admin, $report)->assertSessionHasNoErrors();

        $this->assertSame('in_progress', $report->refresh()->status);
    }

    public function test_city_forwards_a_report_and_then_the_barangay_can_dispatch(): void
    {
        $report = $this->verifiedReport();

        $this->actingAs($this->admin)
            ->post(route('admin.reports.forward', $report), ['forward_note' => 'Please check the canal first.'])
            ->assertRedirect()->assertSessionHasNoErrors();

        $report->refresh();
        $this->assertTrue($report->isForwarded());
        $this->assertSame($this->admin->id, $report->forwarded_by);
        $this->assertSame('Please check the canal first.', $report->forward_note);
        $this->assertSame('in_review', $report->status); // forwarding does not change the status
        $this->assertDatabaseHas('report_updates', ['report_id' => $report->id, 'user_id' => $this->admin->id, 'title' => 'Referred to your barangay']);

        $this->dispatchAs($this->official, $report)->assertSessionHasNoErrors();
        $this->assertSame('in_progress', $report->refresh()->status);
        $this->assertSame($this->official->id, $report->workOrders()->sole()->assigned_by);
    }

    public function test_after_forwarding_the_city_can_still_dispatch(): void
    {
        $report = $this->verifiedReport(['forwarded_at' => now(), 'forwarded_by' => $this->admin->id]);

        $this->dispatchAs($this->admin, $report)->assertSessionHasNoErrors();

        $this->assertSame('in_progress', $report->refresh()->status);
    }

    public function test_barangay_can_still_verify_and_reject_before_forwarding(): void
    {
        $pending = Report::factory()->create(['barangay' => self::HOME]);
        $other = Report::factory()->create(['barangay' => self::HOME]);

        $this->actingAs($this->official)->post(route('barangay.reports.verify', $pending))->assertSessionHasNoErrors();
        $this->post(route('barangay.reports.reject', $other), ['rejection_reason' => 'Already fixed by the barangay.'])->assertSessionHasNoErrors();

        $this->assertSame('in_review', $pending->refresh()->status);
        $this->assertSame('rejected', $other->refresh()->status);
    }

    public function test_barangay_cannot_reassign_a_blocked_job_that_was_not_forwarded(): void
    {
        $report = Report::factory()->status('in_progress')->create(['barangay' => self::HOME, 'assigned_unit' => 'Road Repair Team']);
        $job = WorkOrder::factory()->create(['report_id' => $report->id, 'unit' => 'Road Repair Team', 'status' => 'assigned', 'blocked_at' => now(), 'blocked_reason' => 'no_access']);

        $this->actingAs($this->official)
            ->post(route('barangay.reports.reassign', $report), ['assigned_unit' => 'Road Repair Team'])
            ->assertSessionHasErrors(['report' => BarangayDashboard::NOT_FORWARDED]);

        $this->assertNotSame('cancelled', $job->refresh()->status);
    }

    public function test_a_report_cannot_be_forwarded_twice_or_without_a_barangay_or_once_closed(): void
    {
        $forwarded = $this->verifiedReport(['forwarded_at' => now()]);
        $noBarangay = Report::factory()->create(['barangay' => null]);
        $closed = Report::factory()->status('resolved')->create(['barangay' => self::HOME]);

        $this->actingAs($this->admin);
        $this->post(route('admin.reports.forward', $forwarded))->assertSessionHasErrors('report');
        $this->post(route('admin.reports.forward', $noBarangay))->assertSessionHasErrors('report');
        $this->post(route('admin.reports.forward', $closed))->assertSessionHasErrors('report');

        $this->assertNull($noBarangay->refresh()->forwarded_at);
        $this->assertNull($closed->refresh()->forwarded_at);
    }

    public function test_only_the_city_can_forward(): void
    {
        $report = $this->verifiedReport();

        $this->actingAs($this->official)->post(route('admin.reports.forward', $report))->assertForbidden();

        $this->assertNull($report->refresh()->forwarded_at);
    }

    public function test_screens_show_who_can_act(): void
    {
        $waiting = $this->verifiedReport();
        $forwarded = $this->verifiedReport(['forwarded_at' => now(), 'forward_note' => 'Your call on the crew.']);

        // City: a Forward button for the one not yet forwarded, a tag for the other.
        $this->actingAs($this->admin)->get(route('admin.reports'))
            ->assertOk()
            ->assertSee(route('admin.reports.forward', $waiting), false)
            ->assertDontSee(route('admin.reports.forward', $forwarded), false)
            ->assertSee('Forwarded to Brgy. '.self::HOME);

        // Barangay: no Dispatch for the waiting one, Dispatch + City note for the forwarded one.
        $this->actingAs($this->official)->get(route('barangay.reports'))
            ->assertOk()
            ->assertSee('Waiting for City to forward')
            ->assertSee('Forwarded to you by the City')
            ->assertSee('City note: Your call on the crew.')
            ->assertSee('data-id="'.$forwarded->id.'"', false)
            ->assertDontSee('data-id="'.$waiting->id.'"', false);
    }

    public function test_forwarded_tab_lists_only_open_forwarded_reports(): void
    {
        $forwarded = $this->verifiedReport(['forwarded_at' => now()]);
        $notForwarded = $this->verifiedReport();
        $closedForwarded = Report::factory()->status('resolved')->create(['barangay' => self::HOME, 'forwarded_at' => now()]);

        $this->actingAs($this->official)->get(route('barangay.reports', ['status' => 'forwarded']))
            ->assertOk()
            ->assertSee($forwarded->reference_code)
            ->assertDontSee($notForwarded->reference_code)
            ->assertDontSee($closedForwarded->reference_code);
    }

    public function test_resident_tracker_shows_the_referral(): void
    {
        $report = $this->verifiedReport();
        $this->actingAs($this->admin)->post(route('admin.reports.forward', $report), ['forward_note' => 'internal staff note']);

        $this->getJson(route('home.track', $report->reference_code))
            ->assertOk()
            ->assertSee('Referred to your barangay')
            ->assertDontSee('internal staff note');
    }
}
