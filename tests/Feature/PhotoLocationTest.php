<?php

namespace Tests\Feature;

use App\Http\Controllers\ReportController;
use App\Models\Report;
use App\Services\PhotoLocationMatcher;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class PhotoLocationTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        Storage::fake('public');
        config(['panabo.verify_with_osm' => false]);
    }

    /**
     * The pin is at the Poblacion centre; override the photo's location per test.
     *
     * @param  array<string, mixed>  $overrides
     * @return array<string, mixed>
     */
    private function payload(array $overrides = []): array
    {
        return array_merge([
            'category' => 'road',
            'latitude' => 7.3085,
            'longitude' => 125.6850,
            'barangay' => 'Gredu (Poblacion)',
            'description' => 'Deep pothole in the middle of the road.',
            'photo' => UploadedFile::fake()->image('hazard.jpg', 800, 600),
        ], $overrides);
    }

    public function test_a_photo_taken_far_from_the_pin_replaces_the_pin(): void
    {
        $this->postJson(route('reports.store'), $this->payload(['photo_latitude' => 7.43, 'photo_longitude' => 125.61]))
            ->assertCreated();

        $report = Report::sole();
        $this->assertEqualsWithDelta(7.43, (float) $report->latitude, 0.0001);
        $this->assertEqualsWithDelta(125.61, (float) $report->longitude, 0.0001);
    }

    public function test_a_photo_taken_near_the_pin_keeps_the_pin(): void
    {
        // About 25 m away: ordinary GPS drift, not a different place.
        $this->postJson(route('reports.store'), $this->payload(['photo_latitude' => 7.30872, 'photo_longitude' => 125.6850]))
            ->assertCreated();

        $this->assertEqualsWithDelta(7.3085, (float) Report::sole()->latitude, 0.00001);
    }

    public function test_a_report_without_photo_location_keeps_the_pin(): void
    {
        $this->postJson(route('reports.store'), $this->payload())->assertCreated();

        $this->assertEqualsWithDelta(7.3085, (float) Report::sole()->latitude, 0.00001);
    }

    public function test_a_photo_taken_outside_panabo_is_refused_even_with_the_pin_inside(): void
    {
        $this->postJson(route('reports.store'), $this->payload(['photo_latitude' => 7.3597, 'photo_longitude' => 125.7068]))
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['photo' => ReportController::PHOTO_OUTSIDE_MESSAGE]);

        $this->assertDatabaseCount('reports', 0);
    }

    public function test_photo_location_needs_both_coordinates(): void
    {
        $this->postJson(route('reports.store'), $this->payload(['photo_latitude' => 7.43]))
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['photo_longitude']);
    }

    public function test_the_matcher_measures_in_metres(): void
    {
        $matcher = new PhotoLocationMatcher;

        $this->assertEqualsWithDelta(111.2, $matcher->metresBetween(7.0, 125.0, 7.001, 125.0), 1.0);
        $this->assertFalse($matcher->reconcile(7.3085, 125.6850, 7.3090, 125.6850)['overridden']);
        $this->assertTrue($matcher->reconcile(7.3085, 125.6850, 7.3100, 125.6850)['overridden']);
    }
}
