<?php

namespace Tests\Feature;

use App\Models\Report;
use App\Models\User;
use App\Models\WorkOrder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Tests\TestCase;

/**
 * Overdue = waiting too long at one step (config/reports.php):
 * Received > 3 days, Verified but not dispatched > 5 days, crew blocked > 2 days.
 */
class OverdueReportsTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    protected function setUp(): void
    {
        parent::setUp();

        $this->travelTo(Carbon::parse('2026-11-18 09:00:00'));
        $this->admin = User::factory()->create(['role' => 'admin', 'is_active' => true]);
    }

    private function pending(string $created, string $barangay = 'Cacao'): Report
    {
        return Report::factory()->create(['status' => 'pending', 'created_at' => $created, 'barangay' => $barangay]);
    }

    private function blocked(string $blockedAt): Report
    {
        $report = Report::factory()->status('in_progress')->create(['created_at' => '2026-11-01 09:00']);
        WorkOrder::factory()->blocked()->create([
            'report_id' => $report->id,
            'assigned_by' => $this->admin->id,
            'blocked_at' => $blockedAt,
        ]);

        return $report;
    }

    public function test_reports_waiting_too_long_at_a_step_are_overdue(): void
    {
        $oldPending = $this->pending('2026-11-14 09:00');                  // 4 days in Received
        $freshPending = $this->pending('2026-11-17 09:00');                // 1 day
        $oldVerified = Report::factory()->create([
            'status' => 'in_review', 'created_at' => '2026-11-01 09:00', 'verified_at' => '2026-11-12 09:00', // 6 days
        ]);
        $freshVerified = Report::factory()->create([
            'status' => 'in_review', 'created_at' => '2026-11-01 09:00', 'verified_at' => '2026-11-16 09:00', // 2 days
        ]);
        $longBlocked = $this->blocked('2026-11-15 09:00');                 // 3 days
        $justBlocked = $this->blocked('2026-11-17 18:00');                 // 15 hours
        $oldResolved = Report::factory()->create([
            'status' => 'resolved', 'created_at' => '2026-10-01 09:00', 'resolved_at' => '2026-10-02 09:00',
        ]);

        $overdue = Report::query()->overdue()->pluck('id')->sort()->values()->all();

        $this->assertSame(collect([$oldPending->id, $oldVerified->id, $longBlocked->id])->sort()->values()->all(), $overdue);
        $this->assertNotContains($freshPending->id, $overdue);
        $this->assertNotContains($freshVerified->id, $overdue);
        $this->assertNotContains($justBlocked->id, $overdue);
        $this->assertNotContains($oldResolved->id, $overdue);
    }

    public function test_each_overdue_report_says_why(): void
    {
        $this->assertSame('4 days waiting for review', $this->pending('2026-11-14 09:00')->overdueReason());
        $this->assertNull($this->pending('2026-11-17 09:00')->overdueReason());
        $this->assertSame('Blocked for 3 days', $this->blocked('2026-11-15 09:00')->load('latestWorkOrder')->overdueReason());
    }

    public function test_thresholds_come_from_config(): void
    {
        config(['reports.overdue_days.pending' => 10]);

        $this->pending('2026-11-14 09:00');

        $this->assertSame(0, Report::query()->overdue()->count());
    }

    public function test_citizen_stream_has_an_overdue_tab(): void
    {
        $old = $this->pending('2026-11-14 09:00');
        $fresh = $this->pending('2026-11-17 09:00');

        $this->actingAs($this->admin)
            ->get(route('admin.reports', ['status' => 'overdue']))
            ->assertOk()
            ->assertViewHas('overdueCount', 1)
            ->assertViewHas('reports', fn ($reports) => $reports->pluck('id')->all() === [$old->id])
            ->assertSee('4 days waiting for review');

        $this->assertNotSame($old->id, $fresh->id);
    }

    public function test_barangay_portal_counts_only_its_own_overdue_reports(): void
    {
        $official = User::factory()->create(['role' => 'barangay', 'barangay' => 'Cacao', 'is_active' => true]);
        $mine = $this->pending('2026-11-14 09:00', 'Cacao');
        $this->pending('2026-11-14 09:00', 'Gredu (Poblacion)');

        $this->actingAs($official)
            ->get(route('barangay.dashboard', ['status' => 'overdue']))
            ->assertOk()
            ->assertViewHas('overdueCount', 1)
            ->assertViewHas('reports', fn ($reports) => $reports->pluck('id')->all() === [$mine->id]);
    }
}
