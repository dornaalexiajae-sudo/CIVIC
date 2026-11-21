<?php

namespace Tests\Feature;

use App\Http\Controllers\ReportController;
use App\Models\Report;
use App\Services\SpamGuard;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Tests\TestCase;

class SpamGuardTest extends TestCase
{
    use RefreshDatabase;

    /** The address the test client sends from. */
    private const IP = '127.0.0.1';

    protected function setUp(): void
    {
        parent::setUp();

        Storage::fake('public');
        config(['panabo.verify_with_osm' => false, 'reports.spam.enabled' => true]);

        // JSON requests only carry cookies in tests when asked to (a browser always sends them).
        $this->withCredentials();
    }

    /**
     * Another category than the new report's, so the duplicate finder never answers first.
     *
     * @param  array<string, mixed>  $attributes
     */
    private function earlier(int $secondsAgo, string $description = 'Broken streetlight at the corner.', array $attributes = []): Report
    {
        return Report::factory()->create(array_merge([
            'category' => 'streetlight',
            'description' => $description,
            'submitted_ip' => self::IP,
            'created_at' => now()->subSeconds($secondsAgo),
        ], $attributes));
    }

    /**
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

    public function test_a_second_report_seconds_after_the_first_is_refused(): void
    {
        $this->earlier(10);

        $this->postJson(route('reports.store'), $this->payload())
            ->assertStatus(429)
            ->assertJsonPath('message', SpamGuard::MESSAGE_TOO_FAST)
            ->assertHeader('Retry-After');

        $this->assertDatabaseCount('reports', 1);
    }

    public function test_a_different_report_after_the_cooldown_is_accepted(): void
    {
        $this->earlier(300);

        $this->postJson(route('reports.store'), $this->payload())->assertCreated();
    }

    public function test_another_sender_is_not_affected(): void
    {
        $this->earlier(10, attributes: ['submitted_ip' => '198.51.100.7']);

        $this->postJson(route('reports.store'), $this->payload())->assertCreated();
    }

    public function test_the_same_words_sent_twice_before_are_refused(): void
    {
        $this->earlier(3600, 'Deep pothole in the middle of the road!');
        $this->earlier(7200, 'deep pothole in the middle of the road');

        $this->postJson(route('reports.store'), $this->payload())
            ->assertStatus(429)
            ->assertJsonPath('message', SpamGuard::MESSAGE_REPEATED);
    }

    public function test_one_repeat_alone_is_allowed_but_a_repeat_inside_a_burst_is_not(): void
    {
        $this->earlier(3600, 'Deep pothole in the middle of the road.');

        $this->postJson(route('reports.store'), $this->payload())->assertCreated();

        // Three reports in the last ten minutes make a burst: 50 points + 60 for the repeated words.
        Report::query()->delete();
        $this->earlier(3600, 'Deep pothole in the middle of the road.');
        $this->earlier(300, 'Broken water pipe beside the bridge.');
        $this->earlier(200, 'Flooded drain near the school gate.');
        $this->earlier(100, 'Fallen tree blocking the sidewalk today.');

        $this->postJson(route('reports.store'), $this->payload())->assertStatus(429);
    }

    public function test_four_reports_in_ten_minutes_block_the_fifth(): void
    {
        foreach ([100, 200, 300, 400] as $seconds) {
            $this->earlier($seconds, "Different hazard number {$seconds} on this street.");
        }

        $response = $this->postJson(route('reports.store'), $this->payload())->assertStatus(429);

        $this->assertGreaterThan(0, (int) $response->headers->get('Retry-After'));
    }

    public function test_a_filled_honeypot_is_refused(): void
    {
        $this->postJson(route('reports.store'), $this->payload(['website' => 'http://spam.example']))
            ->assertStatus(429)
            ->assertJsonPath('message', SpamGuard::MESSAGE_BOT);

        $this->assertDatabaseCount('reports', 0);
    }

    public function test_a_new_device_is_given_an_id_that_is_saved_with_its_report(): void
    {
        $response = $this->postJson(route('reports.store'), $this->payload())->assertCreated();

        $deviceId = Report::sole()->device_id;
        $this->assertTrue(Str::isUuid($deviceId));
        $response->assertCookie(ReportController::DEVICE_COOKIE);
    }

    public function test_the_same_device_is_recognised_when_its_ip_changes(): void
    {
        $device = (string) Str::uuid();
        $this->earlier(10, attributes: ['submitted_ip' => '198.51.100.7', 'device_id' => $device]);

        $this->withCookie(ReportController::DEVICE_COOKIE, $device)
            ->postJson(route('reports.store'), $this->payload())
            ->assertStatus(429);
    }

    public function test_a_device_over_the_daily_limit_is_refused(): void
    {
        foreach (range(1, 10) as $n) {
            $this->earlier(3600 * 2 + $n * 60, "Hazard number {$n} at a different corner of town.");
        }

        $this->postJson(route('reports.store'), $this->payload())
            ->assertStatus(429)
            ->assertJsonPath('message', SpamGuard::MESSAGE_DAILY);
    }

    public function test_a_device_refused_again_and_again_is_banned_then_freed(): void
    {
        $device = (string) Str::uuid();
        $recent = $this->earlier(10, attributes: ['device_id' => $device]);

        // Three refusals (too fast) in a row start a ban.
        foreach (range(1, 3) as $ignored) {
            $this->withCookie(ReportController::DEVICE_COOKIE, $device)
                ->postJson(route('reports.store'), $this->payload())
                ->assertStatus(429)
                ->assertJsonPath('message', SpamGuard::MESSAGE_TOO_FAST);
        }

        // Even a report that would have passed is now refused, with the ban message.
        $recent->delete();
        $this->withCookie(ReportController::DEVICE_COOKIE, $device)
            ->postJson(route('reports.store'), $this->payload())
            ->assertStatus(429)
            ->assertJsonPath('message', SpamGuard::MESSAGE_BANNED)
            ->assertHeader('Retry-After');

        // Clearing the cookie does not help: the same IP without a cookie is held too.
        $this->defaultCookies = [];
        $this->postJson(route('reports.store'), $this->payload())
            ->assertStatus(429)
            ->assertJsonPath('message', SpamGuard::MESSAGE_BANNED);

        // Another device on the same IP is not affected.
        $this->withCookie(ReportController::DEVICE_COOKIE, (string) Str::uuid())
            ->postJson(route('reports.store'), $this->payload())
            ->assertCreated();

        $this->travel(16)->minutes();
        $this->withCookie(ReportController::DEVICE_COOKIE, $device)
            ->postJson(route('reports.store'), $this->payload(['category' => 'streetlight', 'description' => 'Fallen branch across the footpath.']))
            ->assertCreated();
    }

    public function test_the_guard_can_be_switched_off(): void
    {
        config(['reports.spam.enabled' => false]);
        $this->earlier(5);

        $this->postJson(route('reports.store'), $this->payload())->assertCreated();
    }

    public function test_similarity_ignores_case_punctuation_and_word_order(): void
    {
        $guard = new SpamGuard;

        $this->assertSame(1.0, $guard->similarity('Deep pothole, near school!', 'near SCHOOL deep pothole'));
        $this->assertLessThan(0.3, $guard->similarity('Deep pothole near school', 'Flooded drain by the market'));
        $this->assertSame(0.0, $guard->similarity('', 'anything'));
    }
}
