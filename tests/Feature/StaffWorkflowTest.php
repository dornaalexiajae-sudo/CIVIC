<?php

namespace Tests\Feature;

use App\Models\Report;
use App\Models\User;
use App\Models\WorkOrder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class StaffWorkflowTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    protected function setUp(): void
    {
        parent::setUp();

        Storage::fake('public');
        config(['panabo.verify_with_osm' => false]);

        $this->admin = User::factory()->create(['role' => 'admin', 'is_active' => true]);
    }

    private function technician(string $unit): User
    {
        return User::factory()->create(['role' => 'technician', 'unit' => $unit, 'is_active' => true]);
    }

    public function test_full_lifecycle_from_verify_to_resolved(): void
    {
        $report = Report::factory()->create(['category' => 'streetlight']);
        $tech = $this->technician('Electrical Crew A');

        $this->actingAs($this->admin)->post(route('admin.reports.verify', $report))->assertRedirect();
        $report->refresh();
        $this->assertSame('in_review', $report->status);
        $this->assertSame($this->admin->id, $report->verified_by);
        $this->assertNotNull($report->verified_at);

        $this->post(route('admin.reports.dispatch', $report), ['assigned_unit' => 'Electrical Crew A', 'note' => 'Bring a ladder.'])
            ->assertRedirect();
        $report->refresh();
        $this->assertSame('in_progress', $report->status);
        $this->assertSame('Electrical Crew A', $report->assigned_unit);
        $this->assertNotNull($report->dispatched_at);

        $workOrder = $report->workOrders()->sole();
        $this->assertSame('assigned', $workOrder->status);
        $this->assertSame($this->admin->id, $workOrder->assigned_by);

        $this->actingAs($tech)->get(route('tech.jobs'))->assertOk()->assertSee($report->reference_code);

        $this->post(route('tech.proof', $workOrder), [
            'proof_photo' => UploadedFile::fake()->image('after.jpg', 800, 600),
            'action_taken' => 'Replaced the bulb and tested it.',
        ])->assertRedirect(route('tech.jobs'));

        $workOrder->refresh();
        $this->assertSame('submitted', $workOrder->review_status);
        $this->assertNotNull($workOrder->proof_submitted_at);
        Storage::disk('public')->assertExists($workOrder->proof_photo_path);

        $this->actingAs($this->admin)->get(route('admin.verification'))->assertOk()->assertSee($report->reference_code);

        $this->post(route('admin.proofs.approve', $workOrder))->assertRedirect();

        $report->refresh();
        $workOrder->refresh();
        $this->assertSame('resolved', $report->status);
        $this->assertNotNull($report->resolved_at);
        $this->assertSame($workOrder->proof_photo_path, $report->after_photo_path);
        $this->assertSame('completed', $workOrder->status);
        $this->assertSame('approved', $workOrder->review_status);

        $timeline = $report->updates()->orderBy('id')->get();
        $this->assertSame(
            ['Report received', 'Verified by City', 'Crew dispatched', 'Repair done — waiting for City check', 'Repair confirmed'],
            $timeline->pluck('title')->all()
        );
        $this->assertSame(['pending', 'in_review', 'in_progress', 'in_progress', 'resolved'], $timeline->pluck('new_status')->all());
        $this->assertSame($this->admin->id, $timeline->last()->user_id);
        $this->assertSame($tech->id, $timeline[3]->user_id);
    }

    public function test_dispatch_requires_a_verified_report(): void
    {
        $report = Report::factory()->create();

        $this->actingAs($this->admin)
            ->post(route('admin.reports.dispatch', $report), ['assigned_unit' => 'Road Repair Team'])
            ->assertSessionHasErrors('report');

        $this->assertSame('pending', $report->fresh()->status);
        $this->assertSame(0, WorkOrder::count());
    }

    public function test_reject_report_requires_a_reason(): void
    {
        $report = Report::factory()->create();

        $this->actingAs($this->admin)
            ->post(route('admin.reports.reject', $report), ['rejection_reason' => ''])
            ->assertSessionHasErrors('rejection_reason');
        $this->assertSame('pending', $report->fresh()->status);

        $this->post(route('admin.reports.reject', $report), ['rejection_reason' => 'Outside Panabo City.'])
            ->assertSessionHasNoErrors();

        $report->refresh();
        $this->assertSame('rejected', $report->status);
        $this->assertSame('Outside Panabo City.', $report->rejection_reason);
        $this->assertSame('Report not accepted', $report->updates()->latest('id')->first()->title);
    }

    public function test_rejected_proof_goes_back_to_the_crew(): void
    {
        $workOrder = WorkOrder::factory()->proofSubmitted()->create(['unit' => 'Road Repair Team']);

        $this->actingAs($this->admin)
            ->post(route('admin.proofs.reject', $workOrder), ['review_note' => 'Photo is too dark.'])
            ->assertSessionHasNoErrors();

        $workOrder->refresh();
        $this->assertSame('rejected', $workOrder->review_status);
        $this->assertSame('in_progress', $workOrder->status);
        $this->assertSame('in_progress', $workOrder->report->status);
    }

    public function test_technician_cannot_touch_another_units_work_order(): void
    {
        $workOrder = WorkOrder::factory()->create(['unit' => 'Road Repair Team']);
        $tech = $this->technician('Electrical Crew A');

        $this->actingAs($tech)->post(route('tech.proof', $workOrder), [
            'proof_photo' => UploadedFile::fake()->image('after.jpg'),
            'action_taken' => 'Fixed it.',
        ])->assertForbidden();

        $this->post(route('tech.block', $workOrder), ['block_reason' => 'no_materials'])->assertForbidden();

        $this->get(route('tech.jobs'))->assertOk()->assertDontSee($workOrder->report->reference_code);
        $this->assertSame('none', $workOrder->fresh()->review_status);
    }

    public function test_blocked_job_is_visible_to_the_admin(): void
    {
        $workOrder = WorkOrder::factory()->create(['unit' => 'Road Repair Team']);
        $other = Report::factory()->status('in_progress')->create();
        $tech = $this->technician('Road Repair Team');

        $this->actingAs($tech)
            ->post(route('tech.block', $workOrder), ['block_reason' => 'access_denied', 'block_note' => 'Gate is locked.'])
            ->assertRedirect(route('tech.jobs'));

        $workOrder->refresh();
        $this->assertNotNull($workOrder->blocked_at);
        $this->assertSame('Crew reported a delay', $workOrder->report->updates()->latest('id')->first()->title);

        $this->actingAs($this->admin)
            ->get(route('admin.reports', ['status' => 'blocked']))
            ->assertOk()
            ->assertSee($workOrder->report->reference_code)
            ->assertSee(WorkOrder::BLOCK_REASONS['access_denied'])
            ->assertSee('Gate is locked.')
            ->assertDontSee($other->reference_code);
    }

    public function test_an_escalated_job_cannot_be_escalated_again(): void
    {
        $workOrder = WorkOrder::factory()->create(['unit' => 'Road Repair Team']);
        $tech = $this->technician('Road Repair Team');

        $this->actingAs($tech)
            ->post(route('tech.block', $workOrder), ['block_reason' => 'access_denied', 'block_note' => 'Gate is locked.']);

        $this->actingAs($tech)
            ->post(route('tech.block', $workOrder), ['block_reason' => 'other', 'block_note' => 'Second try.'])
            ->assertSessionHasErrors('block_reason');

        $workOrder->refresh();
        $this->assertSame('access_denied', $workOrder->blocked_reason);
        $this->assertSame('Gate is locked.', $workOrder->blocked_note);
    }

    public function test_admin_can_log_a_new_incident_with_a_map_pin(): void
    {
        $this->actingAs($this->admin)->post(route('admin.incidents.store'), [
            'category' => 'road',
            'barangay' => 'Gredu (Poblacion)',
            'location_details' => 'Near the market',
            'latitude' => 7.3085,
            'longitude' => 125.6850,
            'priority' => 'high',
            'description' => 'Deep pothole reported by phone call.',
            'photo' => UploadedFile::fake()->image('pothole.jpg'),
        ])->assertRedirect(route('admin.reports', ['status' => 'in_review']));

        $report = Report::sole();
        $this->assertSame('admin', $report->source);
        $this->assertSame('in_review', $report->status);
        $this->assertSame('high', $report->priority);
        $this->assertSame($this->admin->id, $report->verified_by);
        $this->assertNotNull($report->photo_path);
    }

    public function test_logged_incident_needs_a_photo(): void
    {
        $this->actingAs($this->admin)->post(route('admin.incidents.store'), [
            'category' => 'road',
            'barangay' => 'Gredu (Poblacion)',
            'latitude' => 7.3085,
            'longitude' => 125.6850,
            'priority' => 'normal',
            'description' => 'Deep pothole reported by phone call.',
        ])->assertSessionHasErrors(['photo'], null, 'incident');

        $this->assertDatabaseCount('reports', 0);
    }

    public function test_logged_incident_description_must_be_real_words(): void
    {
        foreach (['sdfghjkl qwrtzx asdf', 'asdasd lkjlkj fghfgh', 'deep asdfgh on road'] as $description) {
            $this->actingAs($this->admin)->post(route('admin.incidents.store'), [
                'category' => 'road',
                'barangay' => 'Gredu (Poblacion)',
                'latitude' => 7.3085,
                'longitude' => 125.6850,
                'priority' => 'normal',
                'description' => $description,
                'photo' => UploadedFile::fake()->image('pothole.jpg'),
            ])->assertSessionHasErrors(['description'], null, 'incident');
        }

        $this->assertDatabaseCount('reports', 0);
    }

    public function test_logged_incident_pin_must_be_inside_panabo(): void
    {
        config(['panabo.verify_with_osm' => false]);

        $this->actingAs($this->admin)->post(route('admin.incidents.store'), [
            'category' => 'road',
            'barangay' => 'Gredu (Poblacion)',
            'latitude' => 7.0731, // Davao City
            'longitude' => 125.6128,
            'priority' => 'normal',
            'description' => 'Deep pothole reported by phone call.',
            'photo' => UploadedFile::fake()->image('pothole.jpg'),
        ])->assertSessionHasErrors(['latitude'], null, 'incident');

        $this->assertDatabaseCount('reports', 0);
    }

    public function test_the_log_a_report_window_checks_words_and_pins_in_the_browser(): void
    {
        $this->actingAs($this->admin)->get(route('admin.reports'))
            ->assertOk()
            ->assertSee('id="incMapStatus"', false)
            ->assertSee(json_encode(route('map.place')), false)
            ->assertSee('data-readable-rules=', false);
    }

    public function test_dashboard_pages_render_with_real_data(): void
    {
        Report::factory()->count(3)->create();
        Report::factory()->status('resolved')->create(['dispatched_at' => now()]);
        WorkOrder::factory()->blocked()->create();

        $this->actingAs($this->admin);
        foreach (['admin.performance', 'admin.trends', 'admin.reports', 'admin.verification', 'admin.technicians'] as $route) {
            $this->get(route($route))->assertOk();
        }
    }
}
