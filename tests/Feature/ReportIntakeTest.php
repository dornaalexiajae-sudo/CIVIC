<?php

namespace Tests\Feature;

use App\Http\Requests\Api\StoreIntakeReportRequest;
use App\Jobs\ProcessIncomingReport;
use App\Models\Report;
use App\Support\IntakeStatus;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Queue;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Tests\TestCase;

class ReportIntakeTest extends TestCase
{
    use RefreshDatabase;

    private const KEY = '7b1f4f0e-6a43-4a8a-9f2b-2f3d2a1c9e10';

    protected function setUp(): void
    {
        parent::setUp();

        Storage::fake('public');
        Storage::fake('r2');
        config([
            'panabo.verify_with_osm' => false,
            'reports.photo_disk' => 'public',
            'reports.intake.staging_disk' => 'r2',
            'reports.ai_check.enabled' => false,
        ]);
    }

    private function photoKey(): string
    {
        return 'incoming/'.now()->format('Y-m-d').'/'.Str::ulid().'.jpg';
    }

    /** Puts a real JPEG into the fake R2 staging disk and returns its key. */
    private function stagePhoto(): string
    {
        $image = imagecreatetruecolor(400, 300);
        ob_start();
        imagejpeg($image);
        $bytes = ob_get_clean();

        $key = $this->photoKey();
        Storage::disk('r2')->put($key, $bytes);

        return $key;
    }

    /**
     * @param  array<string, mixed>  $overrides
     * @return array<string, mixed>
     */
    private function payload(array $overrides = []): array
    {
        return array_merge([
            'idempotency_key' => self::KEY,
            'category' => 'road',
            'latitude' => 7.3085,
            'barangay' => 'Gredu (Poblacion)',
            'longitude' => 125.6850,
            'description' => 'Deep pothole in the middle of the road.',
            'photo_keys' => [$this->photoKey()],
        ], $overrides);
    }

    public function test_upload_url_returns_a_presigned_put_for_an_incoming_key(): void
    {
        config(['filesystems.disks.r2' => [
            'driver' => 's3',
            'key' => 'test-key',
            'secret' => 'test-secret',
            'region' => 'auto',
            'bucket' => 'civicpatrol',
            'endpoint' => 'https://example.r2.cloudflarestorage.com',
            'use_path_style_endpoint' => true,
        ]]);
        Storage::forgetDisk('r2');

        $response = $this->getJson('/api/upload-url?content_type=image/jpeg&size=250000');

        $response->assertOk()->assertJsonPath('method', 'PUT');
        $this->assertMatchesRegularExpression(
            StoreIntakeReportRequest::PHOTO_KEY_PATTERN,
            $response->json('photo_key'),
        );
        $this->assertStringContainsString('X-Amz-Signature', $response->json('upload_url'));
    }

    public function test_upload_url_rejects_non_images_and_oversized_files(): void
    {
        $this->getJson('/api/upload-url?content_type=application/pdf&size=1000')->assertStatus(422);
        $this->getJson('/api/upload-url?content_type=image/jpeg&size='.(11 * 1024 * 1024))->assertStatus(422);
    }

    public function test_report_is_queued_and_answered_with_202(): void
    {
        Queue::fake();

        $this->postJson('/api/reports', $this->payload())
            ->assertStatus(202)
            ->assertJsonPath('status', 'queued');

        Queue::assertPushed(ProcessIncomingReport::class, 1);
        $this->assertSame(0, Report::count(), 'the request must not write to the database itself');
    }

    public function test_retry_with_the_same_idempotency_key_queues_only_one_job(): void
    {
        Queue::fake();
        $payload = $this->payload();

        $this->postJson('/api/reports', $payload)->assertStatus(202);
        $this->postJson('/api/reports', $payload)->assertStatus(202);

        Queue::assertPushed(ProcessIncomingReport::class, 1);
    }

    public function test_resending_a_report_that_gave_up_queues_a_fresh_attempt(): void
    {
        Queue::fake();
        $payload = $this->payload();

        $this->postJson('/api/reports', $payload)->assertStatus(202);
        IntakeStatus::failed(self::KEY, 'We could not save this report. Please send it again.');

        $this->postJson('/api/reports', $payload)->assertStatus(202)->assertJsonPath('status', 'queued');

        Queue::assertPushed(ProcessIncomingReport::class, 2);
    }

    public function test_retry_after_the_report_was_saved_returns_the_reference(): void
    {
        $report = new Report([
            'category' => 'road', 'status' => 'pending', 'source' => 'resident', 'priority' => 'normal',
            'latitude' => 7.3085, 'longitude' => 125.6850, 'description' => 'Deep pothole in the road.',
        ]);
        $report->idempotency_key = self::KEY;
        $report->save();

        Queue::fake();
        $this->postJson('/api/reports', $this->payload())
            ->assertOk()
            ->assertJsonPath('status', 'done')
            ->assertJsonPath('reference', $report->reference_code);
        Queue::assertNothingPushed();
    }

    public function test_invalid_payloads_are_refused(): void
    {
        Queue::fake();

        $this->postJson('/api/reports', $this->payload(['idempotency_key' => 'not-a-uuid']))->assertStatus(422);
        $this->postJson('/api/reports', $this->payload(['latitude' => 14.5, 'longitude' => 121.0]))->assertStatus(422);
        $this->postJson('/api/reports', $this->payload(['photo_keys' => []]))->assertStatus(422);
        $this->postJson('/api/reports', $this->payload(['photo_keys' => ['reports/someone-elses.jpg']]))->assertStatus(422);

        Queue::assertNothingPushed();
    }

    public function test_job_saves_the_report_moves_the_photo_and_clears_staging(): void
    {
        $staged = $this->stagePhoto();
        $job = new ProcessIncomingReport($this->payload([
            'photo_keys' => [$staged],
            'phone' => '09171234567',
            'submitted_ip' => '203.0.113.9',
        ]));

        app()->call([$job, 'handle']);

        $report = Report::where('idempotency_key', self::KEY)->firstOrFail();
        $this->assertSame('pending', $report->status);
        $this->assertSame('09171234567', $report->reporter_phone);
        Storage::disk('public')->assertExists($report->photo_path);
        Storage::disk('r2')->assertMissing($staged);
        $this->assertSame(
            ['status' => 'done', 'reference' => $report->reference_code],
            IntakeStatus::get(self::KEY),
        );

        $this->getJson('/api/reports/'.self::KEY)
            ->assertOk()
            ->assertExactJson(['status' => 'done', 'reference' => $report->reference_code]);
    }

    public function test_running_the_job_twice_creates_one_report(): void
    {
        $payload = $this->payload(['photo_keys' => [$this->stagePhoto()]]);

        app()->call([new ProcessIncomingReport($payload), 'handle']);
        app()->call([new ProcessIncomingReport($payload), 'handle']);

        $this->assertSame(1, Report::where('idempotency_key', self::KEY)->count());
    }

    public function test_extra_photos_become_report_photos(): void
    {
        $job = new ProcessIncomingReport($this->payload([
            'photo_keys' => [$this->stagePhoto(), $this->stagePhoto()],
        ]));

        app()->call([$job, 'handle']);

        $this->assertSame(1, Report::firstOrFail()->photos()->count());
    }

    public function test_a_file_that_is_not_an_image_fails_without_saving_anything(): void
    {
        $key = $this->photoKey();
        Storage::disk('r2')->put($key, 'this is not a picture');

        app()->call([new ProcessIncomingReport($this->payload(['photo_keys' => [$key]])), 'handle']);

        $this->assertSame(0, Report::count());
        $this->assertSame('failed', IntakeStatus::get(self::KEY)['status']);
        $this->assertSame([], Storage::disk('public')->allFiles());
    }

    public function test_a_photo_that_has_not_arrived_yet_is_retried(): void
    {
        $job = new ProcessIncomingReport($this->payload());

        $this->expectException(\RuntimeException::class);

        app()->call([$job, 'handle']);
    }

    public function test_unknown_status_key_is_404(): void
    {
        $this->getJson('/api/reports/'.self::KEY)->assertNotFound();
    }
}
