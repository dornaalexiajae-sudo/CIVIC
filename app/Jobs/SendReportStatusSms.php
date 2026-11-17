<?php

namespace App\Jobs;

use App\Models\Report;
use App\Services\SmsService;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Str;

/**
 * Texts the resident (if they left a phone number) when their report is received or changes status.
 *
 * Dispatched from the Report model with dispatch()->afterResponse(): the SMS goes out right after
 * the HTTP response is sent, so it never slows the page down and works without a queue worker
 * (important for the defense demo). The job still implements ShouldQueue, so switching to a real
 * queue later is a one-line change in Report::booted().
 */
class SendReportStatusSms implements ShouldQueue
{
    use Queueable;

    public const MAX_LENGTH = 160;

    public function __construct(public int $reportId, public string $status) {}

    public function handle(SmsService $sms): void
    {
        $report = Report::find($this->reportId);
        if ($report === null || ! $report->reporter_phone) {
            return;
        }

        $sms->send($report->reporter_phone, $this->message($report));
    }

    /** Builds a single-SMS (<= 160 chars) English message for the given report and status. */
    public function message(Report $report): string
    {
        $code = $report->reference_code;
        $track = ' Track: '.url('/track?code='.$code);
        $label = Report::STATUS_LABELS[$this->status] ?? ucfirst(str_replace('_', ' ', $this->status));

        $body = match ($this->status) {
            'pending' => "CivicPatrol: We received your report {$code}.",
            'rejected' => "CivicPatrol: {$code} was not accepted.",
            default => "CivicPatrol: {$code} is now '{$label}'.",
        };

        if ($this->status === 'rejected' && $report->rejection_reason) {
            $room = self::MAX_LENGTH - Str::length($body.$track) - 1;
            if ($room > 10) {
                $body .= ' '.Str::limit(trim($report->rejection_reason), $room - 3, '...');
            }
        }

        return Str::limit($body.$track, self::MAX_LENGTH, '');
    }
}
