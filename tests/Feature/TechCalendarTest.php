<?php

namespace Tests\Feature;

use App\Models\Report;
use App\Models\User;
use App\Models\WorkOrder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TechCalendarTest extends TestCase
{
    use RefreshDatabase;

    private User $tech;

    protected function setUp(): void
    {
        parent::setUp();

        $this->tech = User::factory()->create(['role' => 'technician', 'unit' => 'Road Repair Team', 'is_active' => true]);
    }

    public function test_dashboard_shows_this_months_jobs_for_the_crew_only(): void
    {
        $mine = WorkOrder::factory()->create(['unit' => 'Road Repair Team', 'scheduled_at' => now()->startOfMonth()->addDays(9)]);
        $otherCrew = WorkOrder::factory()->create(['unit' => 'Forestry Response Unit', 'scheduled_at' => now()]);

        $response = $this->actingAs($this->tech)->get(route('tech.dashboard'))->assertOk()->assertSee('Job calendar');

        $jobs = $response->viewData('calendar')['jobs']->flatten();
        $this->assertTrue($jobs->contains('id', $mine->id));
        $this->assertFalse($jobs->contains('id', $otherCrew->id));
    }

    public function test_jobs_without_a_schedule_fall_back_to_their_dispatch_day(): void
    {
        $order = WorkOrder::factory()->create(['unit' => 'Road Repair Team', 'scheduled_at' => null]);

        $calendar = $this->actingAs($this->tech)->get(route('tech.dashboard'))->viewData('calendar');

        $this->assertTrue($calendar['jobs']->has($order->created_at->toDateString()));
    }

    public function test_month_navigation_shows_a_future_scheduled_visit(): void
    {
        $nextMonth = now()->startOfMonth()->addMonth();
        $order = WorkOrder::factory()->create(['unit' => 'Road Repair Team', 'scheduled_at' => $nextMonth->copy()->addDays(14)]);

        $calendar = $this->actingAs($this->tech)
            ->get(route('tech.dashboard', ['month' => $nextMonth->format('Y-m')]))
            ->assertOk()
            ->assertSee($nextMonth->format('F Y'))
            ->viewData('calendar');

        $this->assertTrue($calendar['jobs']->flatten()->contains('id', $order->id));
    }

    public function test_bad_month_values_fall_back_to_this_month(): void
    {
        $calendar = $this->actingAs($this->tech)
            ->get(route('tech.dashboard', ['month' => '2026-13']))
            ->assertOk()
            ->viewData('calendar');

        $this->assertTrue($calendar['month']->isSameMonth(now()));
    }

    public function test_admin_dispatch_puts_the_job_on_the_chosen_day(): void
    {
        $admin = User::factory()->create(['role' => 'admin', 'is_active' => true]);
        $report = Report::factory()->status('in_review')->create(['category' => 'road']);
        $day = now()->addDays(3)->toDateString();

        $this->actingAs($admin)->post(route('admin.reports.dispatch', $report), [
            'assigned_unit' => 'Road Repair Team',
            'scheduled_for' => $day,
        ])->assertSessionHasNoErrors();

        $calendar = $this->actingAs($this->tech)
            ->get(route('tech.dashboard', ['month' => now()->addDays(3)->format('Y-m')]))
            ->viewData('calendar');

        $this->assertTrue($calendar['jobs']->has($day));
    }
}
