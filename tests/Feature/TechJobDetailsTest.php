<?php

namespace Tests\Feature;

use App\Models\Report;
use App\Models\User;
use App\Models\WorkOrder;
use App\Support\TechJob;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TechJobDetailsTest extends TestCase
{
    use RefreshDatabase;

    public function test_active_job_shows_visit_day_priority_sender_and_instructions(): void
    {
        $tech = User::factory()->create(['role' => 'technician', 'unit' => 'Road Repair Team', 'is_active' => true]);
        $admin = User::factory()->create(['role' => 'admin', 'name' => 'Dispatch Desk']);
        WorkOrder::factory()->create([
            'unit' => 'Road Repair Team',
            'assigned_by' => $admin->id,
            'scheduled_at' => today(),
            'remarks' => 'Bring cold-mix asphalt and cones.',
            'report_id' => Report::factory()->status('in_progress')->create(['priority' => 'urgent']),
        ]);

        $this->actingAs($tech)->get(route('tech.jobs'))
            ->assertOk()
            ->assertSeeInOrder(['Visit', 'Today', 'Priority', 'Urgent', 'Sent by', 'Dispatch Desk'])
            ->assertSee('Bring cold-mix asphalt and cones.');
    }

    public function test_job_due_today_comes_before_an_older_job_set_for_a_later_day(): void
    {
        $tech = User::factory()->create(['role' => 'technician', 'unit' => 'Road Repair Team', 'is_active' => true]);
        $later = WorkOrder::factory()->create([
            'unit' => 'Road Repair Team',
            'created_at' => now()->subDays(2),
            'scheduled_at' => today()->addDays(3),
            'report_id' => Report::factory()->status('in_progress')->create(['priority' => 'normal']),
        ]);
        $dueToday = WorkOrder::factory()->create([
            'unit' => 'Road Repair Team',
            'scheduled_at' => today(),
            'report_id' => Report::factory()->status('in_progress')->create(['priority' => 'normal']),
        ]);

        $response = $this->actingAs($tech)->get(route('tech.jobs'))
            ->assertOk()
            ->assertSee('data-visit="Today"', false);

        $this->assertSame($dueToday->id, $response->viewData('active')->id);
        $this->assertSame($later->id, $response->viewData('queue')->first()->id);
    }

    public function test_visit_day_labels(): void
    {
        $this->travelTo(now()->setDate(2026, 11, 18)->setTime(9, 0));

        $label = fn (?string $at) => TechJob::visitDay(new WorkOrder(['scheduled_at' => $at]));

        $this->assertSame(['label' => 'No day set', 'tone' => 'none'], $label(null));
        $this->assertSame(['label' => 'Today', 'tone' => 'today'], $label('2026-11-18 15:00'));
        $this->assertSame(['label' => 'Tomorrow', 'tone' => 'later'], $label('2026-11-19 08:00'));
        $this->assertSame(['label' => 'Fri, Nov 20', 'tone' => 'later'], $label('2026-11-20 08:00'));
        $this->assertSame(['label' => 'Overdue · was Nov 16', 'tone' => 'late'], $label('2026-11-16 08:00'));
    }
}
