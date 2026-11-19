<?php

namespace Tests\Feature;

use App\Models\Report;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class HomeFixesTest extends TestCase
{
    use RefreshDatabase;

    public function test_home_shows_recent_repairs_with_both_photos_and_no_reporter_details(): void
    {
        Storage::fake('public');
        Storage::disk('public')->put('reports/before.jpg', 'x');
        Storage::disk('public')->put('reports/after.jpg', 'x');

        $fixed = Report::factory()->status('resolved')->create([
            'category' => 'road',
            'photo_path' => 'reports/before.jpg',
            'after_photo_path' => 'reports/after.jpg',
            'reporter_name' => 'Juan Tamad',
            'reporter_phone' => '09170000000',
            'created_at' => now()->subDays(3),
        ]);
        $noAfter = Report::factory()->status('resolved')->create(['photo_path' => 'reports/before.jpg']);

        $this->get('/')
            ->assertOk()
            ->assertSee('Fixed by the City')
            ->assertSee($fixed->reference_code)
            ->assertSee('Fixed in 3 days')
            ->assertSee('/storage/reports/after.jpg', false)
            ->assertDontSee($noAfter->reference_code)
            ->assertDontSee('Juan Tamad')
            ->assertDontSee('09170000000');
    }

    public function test_section_is_hidden_when_no_repair_has_both_photos(): void
    {
        Report::factory()->status('resolved')->create();

        $this->get('/')->assertOk()->assertDontSee('id="fixes-title"', false);
    }
}
