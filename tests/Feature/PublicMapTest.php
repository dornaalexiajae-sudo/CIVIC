<?php

namespace Tests\Feature;

use App\Models\Report;
use App\Models\WorkOrder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class PublicMapTest extends TestCase
{
    use RefreshDatabase;

    public function test_map_data_hides_rejected_reports_and_reporter_details(): void
    {
        $open = Report::factory()->create([
            'reporter_name' => 'Maria Santos',
            'reporter_phone' => '09175550101',
            'submitted_ip' => '203.0.113.9',
        ]);
        $rejected = Report::factory()->rejected()->create();

        $response = $this->getJson(route('map.data'));

        $response->assertOk()
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.id', $open->id)
            ->assertJsonPath('data.0.reference_code', $open->reference_code)
            ->assertJsonPath('data.0.status_label', 'Received');

        $body = $response->getContent();
        $this->assertStringNotContainsString($rejected->reference_code, $body);
        $this->assertStringNotContainsString('Maria Santos', $body);
        $this->assertStringNotContainsString('09175550101', $body);
        $this->assertStringNotContainsString('203.0.113.9', $body);
        $this->assertStringNotContainsString('reporter_', $body);
        $this->assertStringNotContainsString('submitted_ip', $body);
        $this->assertStringNotContainsString('description', $body);
    }

    public function test_report_detail_returns_timeline_and_hides_after_photo_until_approved(): void
    {
        Storage::fake('public');
        Storage::disk('public')->put('reports/after/proof.jpg', 'jpeg-bytes');

        $report = Report::factory()->status('in_progress')->create(['reporter_name' => 'Maria Santos']);
        $workOrder = WorkOrder::factory()->proofSubmitted()->create([
            'report_id' => $report->id,
            'proof_photo_path' => 'reports/after/proof.jpg',
        ]);

        $this->getJson(route('map.report', $report))
            ->assertOk()
            ->assertJsonPath('status_label', 'Crew working on it')
            ->assertJsonPath('photos.after', null)
            ->assertJsonPath('after_state', 'awaiting_verification')
            ->assertJsonPath('timeline.0.title', 'Report received')
            ->assertJsonMissingPath('description')
            ->assertDontSee('Maria Santos');

        $workOrder->update(['review_status' => 'approved']);

        $this->getJson(route('map.report', $report))
            ->assertOk()
            ->assertJsonPath('after_state', 'verified')
            ->assertJsonPath('photos.after', Storage::disk('public')->url('reports/after/proof.jpg'));
    }

    public function test_rejected_report_detail_is_not_public(): void
    {
        $report = Report::factory()->rejected()->create();

        $this->getJson(route('map.report', $report))->assertNotFound();
    }

    public function test_nearby_lists_open_reports_within_150_metres(): void
    {
        $near = Report::factory()->create(['latitude' => 7.30600, 'longitude' => 125.68400]);
        Report::factory()->create(['latitude' => 7.31600, 'longitude' => 125.68400]); // ~1.1 km away
        Report::factory()->status('resolved')->create(['latitude' => 7.30601, 'longitude' => 125.68401]);
        Report::factory()->rejected()->create(['latitude' => 7.30602, 'longitude' => 125.68402]);

        $response = $this->getJson(route('map.nearby', ['latitude' => 7.30610, 'longitude' => 125.68410]));

        $response->assertOk()
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.reference_code', $near->reference_code)
            ->assertJsonPath('data.0.status_label', 'Received');
        $this->assertStringNotContainsString('reporter_', $response->getContent());
    }

    public function test_nearby_rejects_points_outside_panabo(): void
    {
        $this->getJson(route('map.nearby', ['latitude' => 7.07, 'longitude' => 125.61]))
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['latitude']);
    }
}
