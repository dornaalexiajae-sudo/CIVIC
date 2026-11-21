<?php

namespace Tests\Feature;

use App\Models\Report;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ReportConfirmationTest extends TestCase
{
    use RefreshDatabase;

    public function test_submitting_a_report_returns_the_confirmation_page_url(): void
    {
        Storage::fake('public');
        config(['panabo.verify_with_osm' => false]);

        $response = $this->postJson(route('reports.store'), [
            'category' => 'road',
            'latitude' => 7.3085,
            'barangay' => 'Gredu (Poblacion)',
            'longitude' => 125.6850,
            'description' => 'Deep pothole in the middle of the road.',
            'photo' => UploadedFile::fake()->image('hazard.jpg', 800, 600),
        ])->assertCreated();

        $code = Report::sole()->reference_code;
        $response->assertJson(['reference' => $code, 'confirm_url' => route('reports.sent', $code)]);
    }

    public function test_confirmation_page_shows_the_code_and_next_steps(): void
    {
        $report = Report::factory()->create(['category' => 'streetlight']);

        $this->get(route('reports.sent', strtolower($report->reference_code)))
            ->assertOk()
            ->assertSee($report->reference_code)
            ->assertSee('What happens next')
            ->assertSee(route('track.page', ['code' => $report->reference_code]), false);
    }

    public function test_confirmation_page_never_shows_the_residents_details(): void
    {
        $report = Report::factory()->create([
            'reporter_name' => 'Juan Dela Cruz',
            'reporter_phone' => '09175550101',
        ]);

        $this->get(route('reports.sent', $report->reference_code))
            ->assertOk()
            ->assertDontSee('Juan Dela Cruz')
            ->assertDontSee('09175550101')
            ->assertDontSee($report->submitted_ip);
    }

    public function test_unknown_code_returns_not_found(): void
    {
        $this->get('/report/sent/CP-ZZZZZZZZ')->assertNotFound();
    }
}
