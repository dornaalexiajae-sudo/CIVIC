<?php

namespace Tests\Feature;

use App\Models\Report;
use App\Models\User;
use App\Models\WorkOrder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Tests\TestCase;

class DispatchSuggestionTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    protected function setUp(): void
    {
        parent::setUp();

        config([
            'reports.dispatch.urgent_same_day_until' => 15,
            'reports.dispatch.normal_within_days' => 3,
            'reports.dispatch.crew_daily_jobs' => 2,
            'reports.dispatch.work_days' => [1, 2, 3, 4, 5, 6],
        ]);
        $this->admin = User::factory()->create(['role' => 'admin', 'is_active' => true]);
    }

    private function bookJobs(string $unit, string $day, int $count): void
    {
        WorkOrder::factory()->count($count)->create(['unit' => $unit, 'scheduled_at' => Carbon::parse($day)->setTime(8, 0)]);
    }

    public function test_urgent_report_is_suggested_for_today(): void
    {
        $this->travelTo(Carbon::parse('2026-11-18 10:00')); // Wednesday morning
        $report = Report::factory()->status('in_review')->create(['priority' => 'urgent']);

        $this->actingAs($this->admin)
            ->getJson(route('admin.reports.dispatch-suggestion', [$report, 'unit' => 'Road Repair Team']))
            ->assertOk()
            ->assertJsonPath('date', '2026-11-18')
            ->assertJsonPath('label', 'Today')
            ->assertJsonPath('urgent', true)
            ->assertJsonPath('reason', 'Urgent: send the crew today. Road Repair Team has no other jobs that day.');
    }

    public function test_urgent_report_after_the_cut_off_goes_out_tomorrow_morning(): void
    {
        $this->travelTo(Carbon::parse('2026-11-18 16:30'));
        $report = Report::factory()->status('in_review')->create(['priority' => 'urgent']);

        $this->actingAs($this->admin)
            ->getJson(route('admin.reports.dispatch-suggestion', [$report, 'unit' => 'Road Repair Team']))
            ->assertOk()
            ->assertJsonPath('date', '2026-11-19')
            ->assertJsonPath('label', 'Tomorrow')
            ->assertJsonPath('reason', fn (string $reason) => str_starts_with($reason, 'Urgent: reported after 3 PM'));
    }

    public function test_urgent_report_stays_today_even_when_the_crew_is_full_and_says_so(): void
    {
        $this->travelTo(Carbon::parse('2026-11-18 09:00'));
        $this->bookJobs('Road Repair Team', '2026-11-18', 2);
        $report = Report::factory()->status('in_review')->create(['priority' => 'urgent']);

        $this->actingAs($this->admin)
            ->getJson(route('admin.reports.dispatch-suggestion', [$report, 'unit' => 'Road Repair Team']))
            ->assertOk()
            ->assertJsonPath('date', '2026-11-18')
            ->assertJsonPath('jobs_that_day', 2)
            ->assertJsonPath('reason', fn (string $reason) => str_contains($reason, 'Consider another crew'));
    }

    public function test_normal_report_gets_the_crews_first_open_working_day(): void
    {
        $this->travelTo(Carbon::parse('2026-11-18 10:00')); // Wednesday
        $this->bookJobs('Road Repair Team', '2026-11-19', 2); // Thursday full
        $this->bookJobs('Road Repair Team', '2026-11-20', 1); // Friday has room
        $this->bookJobs('Electrical Crew A', '2026-11-20', 5); // other crews don't count
        $report = Report::factory()->status('in_review')->create(['priority' => 'normal']);

        $this->actingAs($this->admin)
            ->getJson(route('admin.reports.dispatch-suggestion', [$report, 'unit' => 'Road Repair Team']))
            ->assertOk()
            ->assertJsonPath('date', '2026-11-20')
            ->assertJsonPath('urgent', false)
            ->assertJsonPath('jobs_that_day', 1)
            ->assertJsonPath('reason', 'First open day for Road Repair Team. Road Repair Team has 1 of 2 jobs booked that day.');
    }

    public function test_normal_report_skips_sunday_and_ignores_blocked_or_finished_jobs(): void
    {
        $this->travelTo(Carbon::parse('2026-11-20 10:00')); // Friday
        $this->bookJobs('Road Repair Team', '2026-11-21', 2); // Saturday full
        WorkOrder::factory()->blocked()->create(['unit' => 'Road Repair Team', 'scheduled_at' => '2026-11-23 08:00']);
        WorkOrder::factory()->create(['unit' => 'Road Repair Team', 'scheduled_at' => '2026-11-23 08:00', 'status' => 'completed']);
        $report = Report::factory()->status('in_review')->create(['priority' => 'normal']);

        $this->actingAs($this->admin)
            ->getJson(route('admin.reports.dispatch-suggestion', [$report, 'unit' => 'Road Repair Team']))
            ->assertOk()
            ->assertJsonPath('date', '2026-11-23') // Monday: Sunday is not a work day
            ->assertJsonPath('jobs_that_day', 0);
    }

    public function test_dispatch_without_a_date_uses_the_suggestion(): void
    {
        $this->travelTo(Carbon::parse('2026-11-18 10:00'));
        $report = Report::factory()->status('in_review')->create(['priority' => 'urgent']);

        $this->actingAs($this->admin)
            ->post(route('admin.reports.dispatch', $report), ['assigned_unit' => 'Road Repair Team'])
            ->assertRedirect();

        $this->assertSame('2026-11-18 08:00', $report->latestWorkOrder()->first()->scheduled_at->format('Y-m-d H:i'));
    }

    public function test_unit_must_be_a_real_crew(): void
    {
        $report = Report::factory()->status('in_review')->create();

        $this->actingAs($this->admin)
            ->getJson(route('admin.reports.dispatch-suggestion', [$report, 'unit' => 'Nobody']))
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['unit']);
    }

    public function test_barangay_official_only_gets_suggestions_for_their_barangay(): void
    {
        $official = User::factory()->create(['role' => 'barangay', 'barangay' => 'Cacao', 'is_active' => true]);
        $own = Report::factory()->status('in_review')->create(['barangay' => 'Cacao']);
        $other = Report::factory()->status('in_review')->create(['barangay' => 'Kasilak']);

        $this->actingAs($official)
            ->getJson(route('barangay.reports.dispatch-suggestion', [$own, 'unit' => 'Road Repair Team']))
            ->assertOk();

        $this->actingAs($official)
            ->getJson(route('barangay.reports.dispatch-suggestion', [$other, 'unit' => 'Road Repair Team']))
            ->assertNotFound();
    }

    public function test_residents_cannot_see_crew_schedules(): void
    {
        $report = Report::factory()->status('in_review')->create();

        $this->getJson(route('admin.reports.dispatch-suggestion', [$report, 'unit' => 'Road Repair Team']))
            ->assertUnauthorized();
    }
}
