<?php

namespace App\Jobs;

use App\Enums\ReportStatus;
use App\Models\Report;
use App\Services\SmsService;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Queue\Jobs\SyncJob;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use RuntimeException;
use Throwable;

/**
 * Texts the resident (if they left a phone number) when their report is received or changes status.
 *
 * Two delivery modes, chosen in Report::notifyResident() by config('services.sms.queue'):
 *  - off (default): dispatch()->afterResponse(). Sent right after the page responds, no worker
 *    needed (safe for the defense demo). A provider failure is logged by SmsService, not retried.
 *  - on (SMS_QUEUE=true): pushed to the queue. Needs `php artisan queue:work`. A provider failure
 *    throws, so the worker retries it ($tries / $backoff) and, after the last try, records it in
 *    failed_jobs and calls failed().
 */
class SendReportStatusSms implements ShouldQueue
{
    use Queueable;

    public const MAX_LENGTH = 160;

    /** Attempts on a queue worker before the job lands in failed_jobs. */
    public int $tries = 3;

    /** @var list<int> Seconds to wait before the 2nd and 3rd attempts. */
    public array $backoff = [60, 300];

    public function __construct(public int $reportId, public string $status) {}

    public function handle(SmsService $sms): void
    {
        $report = Report::find($this->reportId);

        // No report or no valid PH number: retrying can't help.
        if ($report === null || SmsService::normalize($report->reporter_phone) === null) {
            return;
        }

        if ($sms->send($report->reporter_phone, $this->message($report))) {
            return;
        }

        if ($this->runningOnWorker()) {
            throw new RuntimeException('SMS provider did not accept the message.');
        }
    }

    /** Called by the worker after the last failed attempt. */
    public function failed(?Throwable $exception): void
    {
        Log::error("SMS for report {$this->reportId} ({$this->status}) gave up after {$this->tries} tries: ".($exception?->getMessage() ?? 'unknown error'));
    }

    /** Builds a single-SMS (<= 160 chars) English message for the given report and status. */
    public function message(Report $report): string
    {
        $code = $report->reference_code;
        $track = ' Track: '.url('/track?code='.$code);
        $label = Report::STATUS_LABELS[$this->status] ?? ucfirst(str_replace('_', ' ', $this->status));

        $body = match ($this->status) {
            ReportStatus::Pending->value => "CivicPatrol: We received your report {$code}.",
            ReportStatus::Rejected->value => "CivicPatrol: {$code} was not accepted.",
            default => "CivicPatrol: {$code} is now '{$label}'.",
        };

        if ($this->status === ReportStatus::Rejected->value && $report->rejection_reason) {
            $room = self::MAX_LENGTH - Str::length($body.$track) - 1;
            if ($room > 10) {
                $body .= ' '.Str::limit(trim($report->rejection_reason), $room - 3, '...');
            }
        }

        return Str::limit($body.$track, self::MAX_LENGTH, '');
    }

    /** True on a real queue worker (retries possible); false when run inline / after the response. */
    private function runningOnWorker(): bool
    {
        return $this->job !== null && ! $this->job instanceof SyncJob;
    }
}
