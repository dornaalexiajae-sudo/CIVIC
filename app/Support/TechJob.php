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

    /**
     * The day the admin set for the visit, in crew words: "Today", "Tomorrow", "Thu, Nov 20",
     * or "Overdue · was Nov 16". Tone drives the styling: late, today, later or none.
     *
     * @return array{label: string, tone: string}
     */
    public static function visitDay(WorkOrder $workOrder): array
    {
        $day = $workOrder->scheduled_at?->copy()->startOfDay();

        return match (true) {
            $day === null => ['label' => 'No day set', 'tone' => 'none'],
            $day->isToday() => ['label' => 'Today', 'tone' => 'today'],
            $day->isTomorrow() => ['label' => 'Tomorrow', 'tone' => 'later'],
            $day->isPast() => ['label' => 'Overdue · was '.$day->format('M j'), 'tone' => 'late'],
            default => ['label' => $day->format('D, M j'), 'tone' => 'later'],
        };
    }

    /** Everything the ticket popup needs, carried on the button that opens it. */
    public static function modalAttributes(WorkOrder $workOrder, string $view): ComponentAttributeBag
    {
        $report = $workOrder->report;
        $visit = self::visitDay($workOrder);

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
            'data-visit' => $visit['label'],
            'data-visit-tone' => $visit['tone'],
            'data-remarks' => $workOrder->remarks,
            'data-view' => $view,
            'data-blocked' => $workOrder->blocked_at && $workOrder->review_status !== 'rejected' ? '1' : '0',
        ]);
    }
}
