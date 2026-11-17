<?php

namespace Tests\Feature;

use App\Jobs\SendReportStatusSms;
use App\Models\Report;
use App\Services\SmsService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Client\Request as HttpRequest;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Bus;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Testing\TestResponse;
use Tests\TestCase;

class ReportSmsTest extends TestCase
{
    use RefreshDatabase;

    public function test_submitting_a_report_that_opts_in_queues_the_received_sms(): void
    {
        Bus::fake([SendReportStatusSms::class]);

        $this->submitReport(['phone' => '09175550101', 'sms_updates' => '1'])->assertCreated();

        $report = Report::sole();
        $this->assertTrue($report->sms_updates);
        Bus::assertDispatchedAfterResponse(SendReportStatusSms::class,
            fn (SendReportStatusSms $job) => $job->reportId === $report->id && $job->status === 'pending');
    }

    public function test_a_phone_number_without_the_opt_in_gets_no_texts(): void
    {
        Bus::fake([SendReportStatusSms::class]);

        $this->submitReport(['phone' => '09175550101'])->assertCreated();

        $report = Report::sole();
        $this->assertFalse($report->sms_updates);
        $report->update(['status' => 'in_review']);
        Bus::assertNotDispatchedAfterResponse(SendReportStatusSms::class);
    }

    public function test_opting_in_without_a_phone_number_is_rejected(): void
    {
        $this->submitReport(['sms_updates' => '1'])
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['phone' => 'Add your mobile number']);

        $this->assertDatabaseCount('reports', 0);
    }

    /**
     * @param  array<string, mixed>  $overrides
     */
    private function submitReport(array $overrides = []): TestResponse
    {
        Storage::fake('public');
        config(['panabo.verify_with_osm' => false]);

        return $this->postJson(route('reports.store'), $overrides + [
            'category' => 'road',
            'latitude' => 7.3085,
            'longitude' => 125.6850,
            'description' => 'Deep pothole in the middle of the road.',
            'photo' => UploadedFile::fake()->image('hazard.jpg', 800, 600),
        ]);
    }

    public function test_status_changes_queue_an_sms_but_other_edits_do_not(): void
    {
        Bus::fake([SendReportStatusSms::class]);
        $report = Report::factory()->create(['reporter_phone' => '09175550101']);

        $report->update(['landmark' => 'Near the chapel']);
        Bus::assertDispatchedAfterResponseTimes(SendReportStatusSms::class, 1); // only "received"

        $report->update(['status' => 'in_progress']);
        Bus::assertDispatchedAfterResponseTimes(SendReportStatusSms::class, 2);
        Bus::assertDispatchedAfterResponse(SendReportStatusSms::class,
            fn (SendReportStatusSms $job) => $job->status === 'in_progress');
    }

    public function test_no_sms_without_a_phone_number(): void
    {
        Bus::fake([SendReportStatusSms::class]);

        $report = Report::factory()->create(['reporter_phone' => null]);
        $report->update(['status' => 'in_review']);

        Bus::assertNotDispatchedAfterResponse(SendReportStatusSms::class);
    }

    public function test_job_sends_a_short_message_with_reference_label_and_track_link(): void
    {
        Http::fake();
        config(['services.sms.enabled' => true, 'services.sms.url' => 'https://sms.test/send']);
        $report = Report::factory()->status('in_progress')->create(['reporter_phone' => '0917 555 0101']);

        (new SendReportStatusSms($report->id, 'in_progress'))->handle(app(SmsService::class));

        Http::assertSentCount(1);
        Http::assertSent(function (HttpRequest $request) use ($report) {
            return $request['number'] === '639175550101'
                && str_contains($request['message'], $report->reference_code)
                && str_contains($request['message'], "'Crew working on it'")
                && str_contains($request['message'], '/track?code='.$report->reference_code)
                && mb_strlen($request['message']) <= 160;
        });
    }

    public function test_rejected_message_includes_a_short_reason_and_stays_under_160_chars(): void
    {
        Http::fake();
        config(['services.sms.enabled' => true, 'services.sms.url' => 'https://sms.test/send']);
        $report = Report::factory()->rejected(str_repeat('Duplicate of an earlier report. ', 6))->create();

        (new SendReportStatusSms($report->id, 'rejected'))->handle(app(SmsService::class));

        Http::assertSent(fn (HttpRequest $request) => str_contains($request['message'], 'not accepted')
            && str_contains($request['message'], 'Duplicate of an earlier report')
            && str_contains($request['message'], $report->reference_code)
            && mb_strlen($request['message']) <= 160);
    }

    public function test_job_skips_reports_without_a_phone(): void
    {
        Http::fake();
        config(['services.sms.enabled' => true, 'services.sms.url' => 'https://sms.test/send']);
        $report = Report::factory()->create(['reporter_phone' => null]);

        (new SendReportStatusSms($report->id, 'pending'))->handle(app(SmsService::class));

        Http::assertNothingSent();
    }

    public function test_logs_never_contain_the_full_phone_number(): void
    {
        config(['services.sms.enabled' => false]);
        Log::spy();

        (new SmsService)->send('09171234678', 'CivicPatrol: test');

        Log::shouldHaveReceived('info')->withArgs(fn (string $line) => str_contains($line, '6391*****678')
            && ! str_contains($line, '639171234678'))->once();
    }
}
