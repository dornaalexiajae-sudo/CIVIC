<?php

namespace Tests\Feature;

use App\Models\Report;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class SubmitReportTest extends TestCase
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
    private function validPayload(array $overrides = []): array
    {
        return array_merge([
            'category' => 'streetlight',
            'latitude' => 7.3085,
            'longitude' => 125.6850,
            'barangay' => 'Gredu (Poblacion)',
            'location_details' => 'Main road',
            'asset_tag' => 'POLE-101',
            'description' => 'Streetlight is flickering all night near the gate.',
            'photo' => UploadedFile::fake()->image('hazard.jpg', 800, 600),
            'full_name' => 'Maria Santos',
            'phone' => '0917 555 0101',
        ], $overrides);
    }

    public function test_resident_can_submit_a_report(): void
    {
        $response = $this->postJson(route('reports.store'), $this->validPayload());

        $response->assertCreated()->assertJsonStructure(['reference', 'message']);
        $this->assertMatchesRegularExpression('/^CP-[A-Z0-9]{8}$/', $response->json('reference'));

        $report = Report::where('reference_code', $response->json('reference'))->firstOrFail();
        $this->assertSame('pending', $report->status);
        $this->assertSame('POLE-101', $report->asset_tag);
        $this->assertSame('09175550101', $report->reporter_phone);
        $this->assertNotNull($report->photo_path);
        $this->assertStringStartsWith('reports/', $report->photo_path);
        Storage::disk('public')->assertExists($report->photo_path);

        $this->assertDatabaseHas('report_updates', [
            'report_id' => $report->id,
            'status' => 'pending',
            'title' => 'Report received',
        ]);
    }

    public function test_coordinates_outside_panabo_are_rejected(): void
    {
        $response = $this->postJson(route('reports.store'), $this->validPayload([
            'latitude' => 7.0731,
            'longitude' => 125.6128,
        ]));

        $response->assertUnprocessable()->assertJsonValidationErrors(['latitude']);
        $this->assertDatabaseCount('reports', 0);
    }

    public function test_photo_is_required(): void
    {
        $response = $this->postJson(route('reports.store'), $this->validPayload(['photo' => null]));

        $response->assertUnprocessable()->assertJsonValidationErrors(['photo']);
        $this->assertDatabaseCount('reports', 0);
    }

    public function test_extra_photos_are_stored_in_order_after_the_main_photo(): void
    {
        $this->postJson(route('reports.store'), $this->validPayload([
            'photos' => [
                UploadedFile::fake()->image('second.jpg', 640, 480),
                UploadedFile::fake()->image('third.png', 640, 480),
            ],
        ]))->assertCreated();

        $report = Report::sole();
        $this->assertNotNull($report->photo_url);
        $this->assertSame([1, 2], $report->photos->pluck('sort_order')->all());
        $report->photos->each(fn ($photo) => Storage::disk('public')->assertExists($photo->path));
        $this->assertCount(3, Storage::disk('public')->allFiles('reports'));
    }

    public function test_at_most_four_photos_are_accepted(): void
    {
        $this->postJson(route('reports.store'), $this->validPayload([
            'photos' => array_map(fn (int $i) => UploadedFile::fake()->image("extra{$i}.jpg", 320, 240), range(1, 4)),
        ]))
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['photos' => 'You can add up to 4 photos.']);

        $this->assertDatabaseCount('reports', 0);
    }

    public function test_every_extra_photo_must_be_an_image(): void
    {
        $this->postJson(route('reports.store'), $this->validPayload([
            'photos' => [UploadedFile::fake()->create('notes.pdf', 20, 'application/pdf')],
        ]))
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['photos.0']);
    }

    public function test_barangay_must_be_one_of_panabos_barangays(): void
    {
        $response = $this->postJson(route('reports.store'), $this->validPayload(['barangay' => 'Gredu']));

        $response->assertUnprocessable()->assertJsonValidationErrors(['barangay']);
        $this->assertDatabaseCount('reports', 0);
    }

    public function test_barangay_is_required(): void
    {
        $this->postJson(route('reports.store'), $this->validPayload(['barangay' => '']))
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['barangay']);

        $payload = $this->validPayload();
        unset($payload['barangay']);

        $this->postJson(route('reports.store'), $payload)
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['barangay']);
        $this->assertDatabaseCount('reports', 0);
    }

    public function test_resending_the_same_hazard_points_to_the_existing_ticket(): void
    {
        $first = $this->postJson(route('reports.store'), $this->validPayload())->assertCreated()->json('reference');

        $this->postJson(route('reports.store'), $this->validPayload(['latitude' => 7.3086]))
            ->assertConflict()
            ->assertJson(['duplicate' => true, 'reference' => $first])
            ->assertJsonPath('track_url', route('track.page', ['code' => $first]));

        $this->assertDatabaseCount('reports', 1);
    }

    public function test_same_phone_from_another_network_is_treated_as_a_resend(): void
    {
        $first = $this->postJson(route('reports.store'), $this->validPayload())->assertCreated()->json('reference');

        $this->withServerVariables(['REMOTE_ADDR' => '203.0.113.9'])
            ->postJson(route('reports.store'), $this->validPayload(['phone' => '+639175550101']))
            ->assertConflict()
            ->assertJson(['reference' => $first]);
    }

    public function test_another_resident_can_report_the_same_spot(): void
    {
        $this->postJson(route('reports.store'), $this->validPayload())->assertCreated();

        $this->withServerVariables(['REMOTE_ADDR' => '203.0.113.9'])
            ->postJson(route('reports.store'), $this->validPayload(['phone' => '09181112222']))
            ->assertCreated();

        $this->assertDatabaseCount('reports', 2);
    }

    public function test_a_different_hazard_or_a_different_spot_is_a_new_report(): void
    {
        $this->postJson(route('reports.store'), $this->validPayload())->assertCreated();

        $this->postJson(route('reports.store'), $this->validPayload([
            'category' => 'road',
            'asset_tag' => null,
        ]))->assertCreated();

        // ~110 m north of the first pin.
        $this->postJson(route('reports.store'), $this->validPayload(['latitude' => 7.3095]))->assertCreated();

        $this->assertDatabaseCount('reports', 3);
    }

    public function test_a_closed_or_day_old_report_does_not_block_a_new_one(): void
    {
        $this->postJson(route('reports.store'), $this->validPayload())->assertCreated();
        Report::query()->update(['status' => 'resolved']);

        $this->postJson(route('reports.store'), $this->validPayload())->assertCreated();

        $this->travel(25)->hours();
        $this->postJson(route('reports.store'), $this->validPayload())->assertCreated();

        $this->assertDatabaseCount('reports', 3);
    }
}
