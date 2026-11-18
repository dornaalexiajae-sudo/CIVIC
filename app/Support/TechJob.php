<?php

namespace App\Support;

use App\Models\Report;
use App\Models\WorkOrder;
use Illuminate\View\ComponentAttributeBag;

/**
 * Display helpers shared by the technician pages (jobs, calendar, overview, history).
 */
class TechJob
{
    /** Barangay names may already carry a "Brgy." prefix; never print it twice. */
    public static function barangay(?string $name): string
    {
        return $name ? 'Brgy. '.preg_replace('/^(brgy\.?|barangay)\s*/i', '', $name) : 'Unknown barangay';
    }

    public static function place(Report $report): string
    {
        return self::barangay($report->barangay).($report->location_details ? ' ('.$report->location_details.')' : '');
    }

    public static function urgency(Report $report): string
    {
        return ucfirst($report->priority ?: 'normal');
    }

    /** Everything the ticket popup needs, carried on the button that opens it. */
    public static function modalAttributes(WorkOrder $workOrder, string $view): ComponentAttributeBag
    {
        $report = $workOrder->report;

        return new ComponentAttributeBag([
            'data-bs-toggle' => 'modal',
            'data-bs-target' => '#ticketModal',
            'data-id' => $workOrder->id,
            'data-ticket' => $report->reference_code,
            'data-hazard' => $report->category_label,
            'data-asset' => $report->asset_tag,
            'data-location' => self::place($report),
            'data-coords' => $report->latitude.', '.$report->longitude,
            'data-description' => $report->description,
            'data-photo' => $report->photo_url,
            'data-urgency' => self::urgency($report),
            'data-view' => $view,
        ]);
    }
}
