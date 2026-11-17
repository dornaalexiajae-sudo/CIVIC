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

    public function test_barangay_must_be_one_of_panabos_barangays(): void
    {
        $response = $this->postJson(route('reports.store'), $this->validPayload(['barangay' => 'Gredu']));

        $response->assertUnprocessable()->assertJsonValidationErrors(['barangay']);
        $this->assertDatabaseCount('reports', 0);
    }

    public function test_barangay_can_be_left_blank(): void
    {
        $response = $this->postJson(route('reports.store'), $this->validPayload(['barangay' => '']));

        $response->assertCreated();
        $this->assertNull(Report::sole()->barangay);
    }
}
