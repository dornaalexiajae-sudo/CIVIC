<?php

namespace Tests\Feature;

use App\Models\Report;
use App\Models\WorkOrder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class TrackReportTest extends TestCase
{
    use RefreshDatabase;

    public function test_tracking_returns_status_and_public_timeline(): void
    {
        $report = Report::factory()->create([
            'reporter_name' => 'Maria Santos',
            'reporter_phone' => '09175550101',
            'submitted_ip' => '203.0.113.9',
        ]);
        $report->update(['status' => 'in_review']);
        $report->updates()->create([
            'title' => 'Verified by City',
            'note' => 'A city inspector confirmed the hazard.',
            'status' => 'in_review',
            'old_status' => 'pending',
            'new_status' => 'in_review',
        ]);

        $response = $this->getJson(route('home.track', $report->reference_code));

        $response->assertOk()
            ->assertJsonPath('reference', $report->reference_code)
            ->assertJsonPath('barangay', $report->barangay)
            ->assertJsonPath('status', 'in_review')
            ->assertJsonPath('status_label', 'Verified by City')
            ->assertJsonPath('rejection_reason', null)
            ->assertJsonCount(2, 'timeline')
            ->assertJsonPath('timeline.0.status', 'pending')
            ->assertJsonPath('timeline.1.title', 'Verified by City');

        $body = $response->getContent();
        $this->assertStringNotContainsString('Maria Santos', $body);
        $this->assertStringNotContainsString('09175550101', $body);
        $this->assertStringNotContainsString('203.0.113.9', $body);
        $this->assertStringNotContainsString('reporter_', $body);
        $this->assertStringNotContainsString('submitted_ip', $body);
    }

    public function test_rejected_report_shows_reason(): void
    {
        $report = Report::factory()->rejected('The hazard is outside Panabo City.')->create();

        $this->getJson(route('home.track', $report->reference_code))
            ->assertOk()
            ->assertJsonPath('status_label', 'Not accepted')
            ->assertJsonPath('rejection_reason', 'The hazard is outside Panabo City.');
    }

    public function test_unknown_reference_returns_not_found(): void
    {
        $this->getJson(route('home.track', 'CP-NOPE0000'))->assertNotFound();
    }

    public function test_tracking_shows_after_photo_only_once_approved(): void
    {
        Storage::fake('public');
        Storage::disk('public')->put('reports/after/proof.jpg', 'jpeg-bytes');
        $report = Report::factory()->status('in_progress')->create();
        $workOrder = WorkOrder::factory()->proofSubmitted()->create([
            'report_id' => $report->id,
            'proof_photo_path' => 'reports/after/proof.jpg',
        ]);

        $this->getJson(route('home.track', $report->reference_code))
            ->assertOk()
            ->assertJsonPath('after_photo_url', null)
            ->assertJsonPath('after_state', 'awaiting_verification');

        $workOrder->update(['review_status' => 'approved']);

        $this->getJson(route('home.track', $report->reference_code))
            ->assertJsonPath('after_photo_url', '/storage/reports/after/proof.jpg');
    }

    public function test_short_track_link_redirects_to_tracker_page(): void
    {
        $this->get('/track/cp-ab12cd34')
            ->assertRedirect(route('track.page', ['code' => 'CP-AB12CD34']));
    }

    public function test_tracker_page_renders(): void
    {
        $this->get(route('track.page', ['code' => 'CP-AB12CD34']))
            ->assertOk()
            ->assertSee('Track your report')
            ->assertSee('CP-AB12CD34');
    }
}
