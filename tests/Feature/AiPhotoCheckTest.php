<?php

namespace Tests\Feature;

use App\Http\Controllers\ReportController;
use App\Models\Report;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Client\Request as HttpRequest;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;
use Illuminate\Testing\TestResponse;
use Tests\TestCase;

/** Resident photos are scored by Sightengine: clear fakes are refused, doubtful ones are flagged for staff. */
class AiPhotoCheckTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        Storage::fake('public');
        config([
            'panabo.verify_with_osm' => false,
            'reports.ai_check.enabled' => true,
            'reports.ai_check.reject_above' => 0.85,
            'reports.ai_check.flag_above' => 0.5,
            'reports.ai_check.fail_mode' => 'open',
            'services.sightengine.api_user' => 'test-user',
            'services.sightengine.api_secret' => 'test-secret',
        ]);
    }

    private function sightengineScores(float $score): void
    {
        Http::fake(['api.sightengine.com/*' => Http::response(['status' => 'success', 'type' => ['ai_generated' => $score]])]);
    }

    private function submit(): TestResponse
    {
        return $this->postJson(route('reports.store'), [
            'category' => 'road',
            'latitude' => 7.3085,
            'barangay' => 'Gredu (Poblacion)',
            'longitude' => 125.6850,
            'description' => 'Deep pothole in the middle of the road near the school.',
            'photo' => UploadedFile::fake()->image('hazard.jpg', 800, 600),
        ]);
    }

    public function test_a_real_photo_is_accepted_and_its_score_is_kept(): void
    {
        $this->sightengineScores(0.03);

        $this->submit()->assertCreated();

        $report = Report::sole();
        $this->assertSame(0.03, $report->ai_confidence_score);
        $this->assertFalse($report->is_ai_generated);

        Http::assertSent(fn (HttpRequest $request) => str_starts_with($request->url(), 'https://api.sightengine.com/1.0/check.json')
            && $request->isMultipart()
            && collect($request->data())->contains(fn ($part) => $part['name'] === 'models' && $part['contents'] === 'genai'));
    }

    public function test_a_clearly_ai_made_photo_is_refused_and_nothing_is_stored(): void
    {
        $this->sightengineScores(0.97);

        $this->submit()->assertUnprocessable()->assertJsonValidationErrors(['photo' => ReportController::AI_PHOTO_MESSAGE]);

        $this->assertSame(0, Report::count());
        $this->assertSame([], Storage::disk('public')->allFiles());
    }

    public function test_an_ai_made_extra_photo_is_refused_too(): void
    {
        Http::fake(['api.sightengine.com/*' => Http::sequence()
            ->push(['status' => 'success', 'type' => ['ai_generated' => 0.02]])
            ->push(['status' => 'success', 'type' => ['ai_generated' => 0.96]])]);

        $this->postJson(route('reports.store'), [
            'category' => 'road',
            'latitude' => 7.3085,
            'barangay' => 'Gredu (Poblacion)',
            'longitude' => 125.6850,
            'description' => 'Deep pothole in the middle of the road near the school.',
            'photo' => UploadedFile::fake()->image('hazard.jpg', 800, 600),
            'photos' => [UploadedFile::fake()->image('second.jpg', 800, 600)],
        ])->assertUnprocessable()->assertJsonValidationErrors(['photos.0' => ReportController::AI_PHOTO_MESSAGE]);

        $this->assertSame(0, Report::count());
        $this->assertSame([], Storage::disk('public')->allFiles());
    }

    public function test_a_doubtful_photo_is_accepted_but_flagged_for_staff(): void
    {
        $this->sightengineScores(0.62);

        $this->submit()->assertCreated();

        $report = Report::sole();
        $this->assertTrue($report->is_ai_generated);

        $admin = User::factory()->create(['role' => 'admin', 'is_active' => true]);
        $this->actingAs($admin)->get(route('admin.reports'))->assertOk()->assertSee('AI photo?');
        $this->get(route('admin.reports.show', $report))->assertOk()->assertSee('Photo may be AI-made · 62%');
    }

    public function test_service_down_fails_open_by_default_and_staff_see_not_checked(): void
    {
        Http::fake(['api.sightengine.com/*' => Http::response(['status' => 'failure', 'error' => ['message' => 'Incorrect API secret']], 401)]);

        $this->submit()->assertCreated();

        $report = Report::sole();
        $this->assertNull($report->ai_confidence_score);
        $this->assertFalse($report->is_ai_generated);

        $admin = User::factory()->create(['role' => 'admin', 'is_active' => true]);
        $this->actingAs($admin)->get(route('admin.reports.show', $report))->assertSee('Photo not checked for AI');
    }

    public function test_service_down_can_be_set_to_block_reports(): void
    {
        config(['reports.ai_check.fail_mode' => 'closed']);
        Http::fake(['api.sightengine.com/*' => Http::response('', 500)]);

        $this->submit()->assertStatus(503)->assertJsonPath('message', 'We could not check your photo right now. Please try again in a few minutes.');

        $this->assertSame(0, Report::count());
    }

    public function test_no_keys_means_no_call_and_the_report_goes_through(): void
    {
        config(['services.sightengine.api_user' => null]);
        Http::fake();

        $this->submit()->assertCreated();

        Http::assertNothingSent();
        $this->assertNull(Report::sole()->ai_confidence_score);
    }

    public function test_the_score_never_reaches_public_json(): void
    {
        $this->sightengineScores(0.62);
        $reference = $this->submit()->assertCreated()->json('reference');

        $this->getJson(route('home.track', $reference))->assertOk()
            ->assertJsonMissingPath('ai_confidence_score')->assertJsonMissingPath('is_ai_generated')->assertJsonMissingPath('data.ai_confidence_score');
        $this->getJson(route('map.data'))->assertOk()->assertDontSee('ai_confidence_score');
    }
}
