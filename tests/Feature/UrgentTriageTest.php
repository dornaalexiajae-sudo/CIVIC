<?php

namespace Tests\Feature;

use App\Models\Report;
use App\Models\User;
use App\Models\WorkOrder;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class UrgentTriageTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        Storage::fake('public');
        config(['panabo.verify_with_osm' => false]);
    }

    /**
     * @param  array<string, mixed>  $overrides
     * @return array<string, mixed>
     */
    private function payload(array $overrides = []): array
    {
        return array_merge([
            'category' => 'road',
            'latitude' => 7.3085,
            'barangay' => 'Gredu (Poblacion)',
            'longitude' => 125.6850,
            'description' => 'Deep pothole in the middle of the road.',
            'photo' => UploadedFile::fake()->image('hazard.jpg', 800, 600),
        ], $overrides);
    }

    public function test_resident_can_flag_a_report_as_urgent(): void
    {
        $normal = $this->postJson(route('reports.store'), $this->payload())->assertCreated()->json('reference');
        // A second resident (another IP); the same sender would be treated as a resend.
        $urgent = $this->withServerVariables(['REMOTE_ADDR' => '203.0.113.9'])
            ->postJson(route('reports.store'), $this->payload(['urgent' => '1']))->assertCreated()->json('reference');

        $this->assertSame('normal', Report::where('reference_code', $normal)->value('priority'));
        $this->assertSame('urgent', Report::where('reference_code', $urgent)->value('priority'));
    }

    public function test_calamity_reports_are_always_urgent(): void
    {
        $reference = $this->postJson(route('reports.store'), $this->payload(['category' => 'calamity', 'urgent' => false]))
            ->assertCreated()->json('reference');

        $this->assertSame('urgent', Report::where('reference_code', $reference)->value('priority'));
    }

    public function test_urgent_must_be_a_boolean(): void
    {
        $this->postJson(route('reports.store'), $this->payload(['urgent' => 'very']))
            ->assertUnprocessable()->assertJsonValidationErrors(['urgent']);
    }

    public function test_citizen_stream_lists_urgent_reports_first_with_a_badge_and_filter(): void
    {
        $admin = User::factory()->create(['role' => 'admin', 'is_active' => true]);
        $urgent = Report::factory()->create(['priority' => 'urgent', 'created_at' => now()->subDay()]);
        $normal = Report::factory()->create(['priority' => 'normal']);
        $closedUrgent = Report::factory()->status('resolved')->create(['priority' => 'urgent']);

        $this->actingAs($admin)->get(route('admin.reports'))
            ->assertOk()
            ->assertSeeInOrder([$urgent->reference_code, $normal->reference_code])
            ->assertSee('Urgent');

        $this->get(route('admin.reports', ['status' => 'urgent']))
            ->assertOk()
            ->assertSee($urgent->reference_code)
            ->assertDontSee($normal->reference_code)
            ->assertDontSee($closedUrgent->reference_code);

        $this->get(route('admin.performance'))->assertOk()->assertSee('1 urgent');
    }

    public function test_technician_queue_puts_urgent_jobs_first(): void
    {
        $tech = User::factory()->create(['role' => 'technician', 'unit' => 'Road Repair Team', 'is_active' => true]);
        $older = WorkOrder::factory()->create([
            'unit' => 'Road Repair Team',
            'created_at' => now()->subDay(),
            'report_id' => Report::factory()->status('in_progress')->create(['priority' => 'normal']),
        ]);
        $urgent = WorkOrder::factory()->create([
            'unit' => 'Road Repair Team',
            'report_id' => Report::factory()->status('in_progress')->create(['priority' => 'urgent']),
        ]);

        $response = $this->actingAs($tech)->get(route('tech.jobs'))->assertOk();

        $this->assertSame($urgent->id, $response->viewData('active')->id);
        $this->assertSame($older->id, $response->viewData('queue')->first()->id);
    }

    public function test_report_submissions_are_limited_to_20_per_hour_per_ip(): void
    {
        $request = Request::create('/reports', 'POST', server: ['REMOTE_ADDR' => '203.0.113.5']);
        $limit = RateLimiter::limiter('report-submissions')($request);

        $this->assertInstanceOf(Limit::class, $limit);
        $this->assertSame(20, $limit->maxAttempts);
        $this->assertSame(3600, $limit->decaySeconds);
        $this->assertSame('203.0.113.5', $limit->key);
    }
}
