<?php

namespace Tests\Feature;

use App\Models\Report;
use App\Models\WorkOrder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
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

    public function test_map_data_filters_by_barangay_category_and_status_with_counts(): void
    {
        $roadOpen = Report::factory()->create(['barangay' => 'Cacao', 'category' => 'road']);
        Report::factory()->status('resolved')->create(['barangay' => 'Cacao', 'category' => 'road']);
        Report::factory()->create(['barangay' => 'Cacao', 'category' => 'drainage']);
        Report::factory()->create(['barangay' => 'Kasilak', 'category' => 'road']);
        Report::factory()->rejected()->create(['barangay' => 'Cacao', 'category' => 'road']);

        $response = $this->getJson(route('map.data', [
            'barangay' => 'Cacao',
            'category' => 'road',
            'status' => 'unrepaired',
        ]));

        $response->assertOk()
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.id', $roadOpen->id)
            // Status counts ignore the status filter: 2 road reports in Cacao, 1 fixed.
            ->assertJsonPath('meta.counts.status', ['all' => 2, 'unrepaired' => 1, 'solved' => 1])
            // Category counts ignore the category filter: open reports in Cacao.
            ->assertJsonPath('meta.counts.category.all', 2)
            ->assertJsonPath('meta.counts.category.road', 1)
            ->assertJsonPath('meta.counts.category.drainage', 1)
            ->assertJsonPath('meta.counts.category.tree', 0)
            // Barangay counts ignore the barangay filter: open road reports per barangay.
            ->assertJsonPath('meta.counts.barangay.Cacao', 1)
            ->assertJsonPath('meta.counts.barangay.Kasilak', 1);
    }

    public function test_map_data_filters_reports_without_a_barangay(): void
    {
        $noBarangay = Report::factory()->create(['barangay' => null]);
        Report::factory()->create(['barangay' => 'Cacao']);

        $this->getJson(route('map.data', ['barangay' => '__none__']))
            ->assertOk()
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.id', $noBarangay->id)
            ->assertJsonPath('meta.counts.barangay.__none__', 1);
    }

    public function test_map_data_search_matches_place_words_category_and_status_wording(): void
    {
        $laurel = Report::factory()->create([
            'barangay' => 'J.P. Laurel', 'category' => 'tree', 'landmark' => 'Panabo Public Market',
        ]);
        $fixed = Report::factory()->status('resolved')->create(['barangay' => 'Kasilak', 'category' => 'road']);
        Report::factory()->create(['barangay' => 'Cacao', 'category' => 'drainage', 'landmark' => null]);

        $this->getJson(route('map.data', ['q' => 'jplaurel']))
            ->assertOk()->assertJsonCount(1, 'data')->assertJsonPath('data.0.id', $laurel->id);

        $this->getJson(route('map.data', ['q' => 'public market']))
            ->assertOk()->assertJsonCount(1, 'data')->assertJsonPath('data.0.id', $laurel->id);

        $this->getJson(route('map.data', ['q' => 'Fixed']))
            ->assertOk()->assertJsonCount(1, 'data')->assertJsonPath('data.0.id', $fixed->id);

        $this->getJson(route('map.data', ['q' => 'pothole kasilak']))
            ->assertOk()->assertJsonCount(1, 'data')->assertJsonPath('data.0.id', $fixed->id);

        $this->getJson(route('map.data', ['q' => '%']))
            ->assertOk()->assertJsonCount(3, 'data');
    }

    public function test_map_data_rejects_unknown_filter_values(): void
    {
        $this->getJson(route('map.data', [
            'barangay' => 'Not A Barangay',
            'category' => 'volcano',
            'status' => 'rejected',
            'q' => str_repeat('a', 101),
        ]))
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['barangay', 'category', 'status', 'q']);
    }

    public function test_search_place_returns_a_place_inside_panabo(): void
    {
        config(['panabo.verify_with_osm' => true]);
        Http::fake([
            'nominatim.openstreetmap.org/search*' => Http::response([[
                'lat' => '7.3140',
                'lon' => '125.6790',
                'display_name' => 'Cacao, Panabo, Davao del Norte, Philippines',
                'boundingbox' => ['7.3000', '7.3300', '125.6600', '125.6950'],
            ]]),
            'nominatim.openstreetmap.org/reverse*' => Http::response(['address' => []]),
        ]);

        $this->getJson(route('map.search-place', ['q' => 'Cacao']))
            ->assertOk()
            ->assertJsonPath('place.latitude', 7.314)
            ->assertJsonPath('place.longitude', 125.679)
            ->assertJsonPath('place.bounds', [[7.3, 125.66], [7.33, 125.695]])
            ->assertJsonPath('place.label', 'Cacao, Panabo, Davao del Norte, Philippines');

        Http::assertSent(fn ($request) => str_contains($request->url(), 'bounded=1')
            && str_contains(urldecode($request->url()), 'Cacao, Panabo City'));
    }

    public function test_search_place_returns_the_barangay_the_place_belongs_to(): void
    {
        config(['panabo.verify_with_osm' => true]);
        Http::fake(['nominatim.openstreetmap.org/search*' => Http::response([[
            'lat' => '7.3140',
            'lon' => '125.6790',
            'display_name' => 'Rizal Street, Cagangohan, Panabo, Davao del Norte, Philippines',
            'address' => ['road' => 'Rizal Street', 'village' => 'Cagangohan', 'city' => 'Panabo'],
        ]])]);

        $this->getJson(route('map.search-place', ['q' => 'Rizal Street']))
            ->assertOk()
            ->assertJsonPath('place.barangay', 'Cagangohan')
            ->assertJsonPath('place.details', 'Rizal Street');
    }

    public function test_search_place_matches_a_barangay_typed_by_name_when_osm_gives_no_address(): void
    {
        config(['panabo.verify_with_osm' => true]);
        Http::fake(['nominatim.openstreetmap.org/search*' => Http::response([[
            'lat' => '7.3140',
            'lon' => '125.6790',
            'display_name' => 'Cagangohan, Panabo, Davao del Norte, Philippines',
        ]])]);

        $this->getJson(route('map.search-place', ['q' => 'Cagangohan']))
            ->assertOk()
            ->assertJsonPath('place.barangay', 'Cagangohan');
    }

    public function test_search_place_skips_a_hit_outside_panabo_and_uses_the_next_one_inside(): void
    {
        config(['panabo.verify_with_osm' => true]);
        Http::fake(['nominatim.openstreetmap.org/search*' => Http::response([
            ['lat' => '7.0700', 'lon' => '125.6100', 'display_name' => 'Davao City'],
            ['lat' => '7.3140', 'lon' => '125.6790', 'display_name' => 'Cagangohan, Panabo', 'address' => ['village' => 'Cagangohan']],
        ])]);

        $this->getJson(route('map.search-place', ['q' => 'Cagangohan']))
            ->assertOk()
            ->assertJsonPath('place.latitude', 7.314)
            ->assertJsonPath('place.barangay', 'Cagangohan');
    }

    public function test_search_place_ignores_results_outside_panabo_and_failures(): void
    {
        config(['panabo.verify_with_osm' => true]);
        Http::fake(['nominatim.openstreetmap.org/search*' => Http::sequence()
            ->push([['lat' => '7.0700', 'lon' => '125.6100', 'display_name' => 'Davao City']])
            ->push('', 503)]);

        $this->getJson(route('map.search-place', ['q' => 'Davao']))
            ->assertOk()->assertJsonPath('place', null);

        $this->getJson(route('map.search-place', ['q' => 'Down service']))
            ->assertOk()->assertJsonPath('place', null);
    }

    public function test_search_place_needs_a_query(): void
    {
        $this->getJson(route('map.search-place'))
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['q']);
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
