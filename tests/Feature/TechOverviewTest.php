<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\WorkOrder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TechOverviewTest extends TestCase
{
    use RefreshDatabase;

    private User $tech;

    protected function setUp(): void
    {
        parent::setUp();

        $this->tech = User::factory()->create(['role' => 'technician', 'unit' => 'Road Repair Team', 'is_active' => true]);
    }

    public function test_overview_shows_the_next_job_and_counts_only_this_crews_closed_work(): void
    {
        $open = WorkOrder::factory()->create(['unit' => 'Road Repair Team']);
        WorkOrder::factory()->create([
            'unit' => 'Road Repair Team', 'status' => 'completed', 'review_status' => 'approved',
            'completed_at' => now(), 'proof_submitted_at' => now(),
        ]);
        WorkOrder::factory()->create([
            'unit' => 'Forestry Response Unit', 'status' => 'completed', 'review_status' => 'approved', 'completed_at' => now(),
        ]);

        $response = $this->actingAs($this->tech)->get(route('tech.dashboard'))
            ->assertOk()
            ->assertSee($open->report->reference_code)
            ->assertSee('Open my jobs');

        $this->assertSame($open->id, $response->viewData('active')->id);
        $this->assertSame(1, $response->viewData('stats')['month']);
        $this->assertSame(1, $response->viewData('daily')->last()['count']);
    }

    public function test_coming_up_uses_the_crew_visit_day_labels(): void
    {
        WorkOrder::factory()->create(['unit' => 'Road Repair Team', 'scheduled_at' => today()->addDay()]);
        WorkOrder::factory()->create(['unit' => 'Road Repair Team', 'scheduled_at' => today()->addDays(3)]);

        $this->actingAs($this->tech)->get(route('tech.dashboard'))
            ->assertOk()
            ->assertSeeInOrder(['Coming up', 'Tomorrow', today()->addDays(3)->format('D, M j')]);
    }

    public function test_history_lists_sent_and_closed_jobs_but_not_open_ones(): void
    {
        $sent = WorkOrder::factory()->create(['unit' => 'Road Repair Team', 'review_status' => 'submitted', 'proof_submitted_at' => now()]);
        $closed = WorkOrder::factory()->create(['unit' => 'Road Repair Team', 'status' => 'completed', 'review_status' => 'approved', 'completed_at' => now()]);
        $open = WorkOrder::factory()->create(['unit' => 'Road Repair Team']);

        $this->actingAs($this->tech)->get(route('tech.history'))
            ->assertOk()
            ->assertSee($sent->report->reference_code)
            ->assertSee($closed->report->reference_code)
            ->assertDontSee($open->report->reference_code);
    }
}
