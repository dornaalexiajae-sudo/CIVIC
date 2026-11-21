<?php

namespace Tests\Feature;

use App\Http\Requests\StoreReportRequest;
use App\Models\Report;
use App\Services\PanaboLocationChecker;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Testing\TestResponse;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

/** Reports are only accepted inside Panabo City's real border (config('panabo.boundary')), not just its bounding box. */
class PanaboBoundaryTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        Storage::fake('public');
        config(['panabo.verify_with_osm' => false]); // the polygon alone must decide
    }

    private function submitAt(float $lat, float $lng): TestResponse
    {
        return $this->postJson(route('reports.store'), [
            'category' => 'road',
            'latitude' => $lat,
            'barangay' => 'Gredu (Poblacion)',
            'longitude' => $lng,
            'description' => 'Deep pothole in the middle of the road near the chapel.',
            'photo' => UploadedFile::fake()->image('hazard.jpg', 800, 600),
        ]);
    }

    public function test_the_city_boundary_is_loaded(): void
    {
        $boundary = config('panabo.boundary');

        $this->assertIsArray($boundary);
        $this->assertGreaterThan(100, count($boundary));
        $this->assertCount(2, $boundary[0]);
    }

    /**
     * @return array<string, array{float, float, bool}>
     */
    public static function places(): array
    {
        return [
            'Panabo city centre' => [7.3072, 125.6841, true],
            'report form default pin' => [7.3061, 125.6836, true],
            'northern Panabo (beyond the old box)' => [7.43, 125.61, true],
            'Carmen (inside the box, outside the city)' => [7.3597, 125.7068, false],
            'Davao Gulf (inside the box, outside the city)' => [7.30, 125.735, false],
            'Tagum City' => [7.4478, 125.8078, false],
            'Davao City' => [7.07, 125.61, false],
        ];
    }

    #[DataProvider('places')]
    public function test_location_checker_follows_the_real_border(float $lat, float $lng, bool $inside): void
    {
        $this->assertSame($inside, app(PanaboLocationChecker::class)->check($lat, $lng)['inside']);
    }

    public function test_a_report_inside_the_box_but_outside_the_city_is_refused(): void
    {
        $this->submitAt(7.3597, 125.7068)
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['latitude' => StoreReportRequest::OUTSIDE_MESSAGE]);

        $this->assertSame(0, Report::count());
        $this->assertSame([], Storage::disk('public')->allFiles());
    }

    public function test_a_report_from_northern_panabo_is_now_accepted(): void
    {
        $this->submitAt(7.43, 125.61)->assertCreated();

        $this->assertSame(1, Report::count());
    }

    public function test_the_report_form_draws_and_checks_the_same_border(): void
    {
        $first = config('panabo.boundary')[0];

        $this->get(route('reports.create'))
            ->assertOk()
            ->assertSee('const PANABO_BOUNDARY = [['.$first[0].','.$first[1].']', false);
    }
}
