<?php

namespace App\Console\Commands;

use App\Enums\ReportStatus;
use App\Models\Report;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;

/**
 * Data retention under the Data Privacy Act (RA 10173): keep residents' personal data only as
 * long as the City needs it. Runs daily (routes/console.php).
 */
#[Signature('reports:prune-personal-data')]
#[Description('Erase submitter IPs after 90 days and resident names/phones 30 days after a report is closed')]
class PrunePersonalData extends Command
{
    public const IP_DAYS = 90;

    public const CONTACT_DAYS = 30;

    public function handle(): int
    {
        // Bulk updates skip model events (no SMS) and toBase() leaves updated_at untouched.
        $ips = Report::query()
            ->whereNotNull('submitted_ip')
            ->where('created_at', '<', now()->subDays(self::IP_DAYS))
            ->toBase()->update(['submitted_ip' => null, 'device_id' => null]);

        $cutoff = now()->subDays(self::CONTACT_DAYS);
        $contacts = Report::query()
            ->where(fn ($q) => $q->whereNotNull('reporter_name')->orWhereNotNull('reporter_phone'))
            ->where(fn ($q) => $q
                ->where(fn ($r) => $r->where('status', ReportStatus::Resolved->value)->where('resolved_at', '<', $cutoff))
                ->orWhere(fn ($r) => $r->where('status', ReportStatus::Rejected->value)->where('updated_at', '<', $cutoff)))
            ->toBase()->update(['reporter_name' => null, 'reporter_phone' => null]);

        $this->info("Cleared submitter IP on {$ips} report(s) and name/phone on {$contacts} report(s).");

        return self::SUCCESS;
    }
}
