<?php

namespace Tests\Feature;

use App\Models\Report;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use RuntimeException;
use Tests\TestCase;

class DoubleSubmitTest extends TestCase
{
    use RefreshDatabase;

    private int $runs = 0;

    protected function setUp(): void
    {
        parent::setUp();

        Storage::fake('public');
        config(['panabo.verify_with_osm' => false, 'double_submit.enabled' => true]);

        // One visitor: the same session cookie on every request (a browser does this by itself).
        $this->withCredentials()->withCookie(config('session.cookie'), Str::random(40));

        Route::middleware('web')->post('/_double/redirect', function () {
            $this->runs++;

            return redirect('/faq')->with('success', 'Saved once.');
        });
        Route::middleware('web')->post('/_double/invalid', function () {
            $this->runs++;

            return response()->json(['message' => 'Nope'], 422);
        });
    }

    /**
     * @return array<string, mixed>
     */
    private function reportPayload(): array
    {
        return [
            'category' => 'road',
            'latitude' => 7.3085,
            'longitude' => 125.6850,
            'barangay' => 'Gredu (Poblacion)',
            'description' => 'Deep pothole in the middle of the road.',
            'photo' => UploadedFile::fake()->image('hazard.jpg', 800, 600),
        ];
    }

    public function test_tapping_send_twice_files_one_report_and_answers_both_the_same(): void
    {
        $first = $this->postJson(route('reports.store'), $this->reportPayload())->assertCreated();
        $second = $this->postJson(route('reports.store'), $this->reportPayload())->assertCreated();

        $this->assertSame($first->json('reference'), $second->json('reference'));
        $this->assertDatabaseCount('reports', 1);
        $this->assertSame(Report::sole()->reference_code, $first->json('reference'));
    }

    public function test_a_second_tap_on_a_form_runs_the_action_once_and_keeps_its_message(): void
    {
        $this->post('/_double/redirect', ['id' => 5])->assertRedirect('/faq');
        $this->post('/_double/redirect', ['id' => 5])
            ->assertRedirect('/faq')
            ->assertSessionHas('success', 'Saved once.');

        $this->assertSame(1, $this->runs);
    }

    public function test_different_data_is_not_mistaken_for_a_double_tap(): void
    {
        $this->post('/_double/redirect', ['id' => 5]);
        $this->post('/_double/redirect', ['id' => 6]);

        $this->assertSame(2, $this->runs);
    }

    public function test_a_failed_request_can_be_sent_again(): void
    {
        $this->postJson('/_double/invalid', ['id' => 5])->assertStatus(422);
        $this->postJson('/_double/invalid', ['id' => 5])->assertStatus(422);

        $this->assertSame(2, $this->runs);
    }

    public function test_the_same_action_is_allowed_again_after_the_window(): void
    {
        $this->post('/_double/redirect', ['id' => 5]);
        $this->travel(10)->seconds();
        $this->post('/_double/redirect', ['id' => 5]);

        $this->assertSame(2, $this->runs);
    }

    public function test_a_cache_that_is_down_never_breaks_the_request(): void
    {
        Cache::partialMock()->shouldReceive('lock')->andThrow(new RuntimeException('cache is down'));

        $this->post('/_double/redirect', ['id' => 5])->assertRedirect('/faq');

        $this->assertSame(1, $this->runs);
    }

    public function test_the_guard_can_be_switched_off(): void
    {
        config(['double_submit.enabled' => false]);

        $this->post('/_double/redirect', ['id' => 5]);
        $this->post('/_double/redirect', ['id' => 5]);

        $this->assertSame(2, $this->runs);
    }
}
