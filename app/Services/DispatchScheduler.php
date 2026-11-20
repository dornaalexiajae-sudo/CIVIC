<?php

namespace App\Services;

use App\Enums\WorkOrderStatus;
use App\Models\Report;
use App\Models\WorkOrder;
use Carbon\CarbonImmutable;
use Carbon\CarbonInterface;

/**
 * Suggests the crew visit date for the dispatch window (config('reports.dispatch')).
 *
 * - Urgent reports go out today (after the same-day cut-off: first thing tomorrow), even
 *   when the crew is busy; the reason then says so, so staff can pick another crew.
 * - Normal reports get the crew's first working day from tomorrow that is not full.
 */
class DispatchScheduler
{
    /** Furthest day a visit can be booked (matches DispatchReportRequest). */
    public const MAX_DAYS_AHEAD = 60;

    /**
     * @return array{date: string, label: string, urgent: bool, jobs_that_day: int, capacity: int, reason: string}
     */
    public function suggest(Report $report, string $unit, ?CarbonInterface $now = null): array
    {
        $now = $now ? CarbonImmutable::instance($now) : CarbonImmutable::now();
        $settings = (array) config('reports.dispatch');
        $capacity = max(1, (int) ($settings['crew_daily_jobs'] ?? 4));
        $workDays = array_map('intval', (array) ($settings['work_days'] ?? [1, 2, 3, 4, 5, 6]));
        $cutOffHour = (int) ($settings['urgent_same_day_until'] ?? 15);
        $targetDays = max(1, (int) ($settings['normal_within_days'] ?? 3));
        $urgent = $report->priority === 'urgent';

        $today = $now->startOfDay();
        $afterCutOff = $now->hour >= $cutOffHour;
        $start = $urgent && ! $afterCutOff ? $today : $today->addDay();
        $last = $today->addDays(self::MAX_DAYS_AHEAD);
        $load = $this->crewLoad($unit, $start, $last);

        $chosen = null;
        if ($urgent) {
            // Never push an urgent job later because the crew is busy: say so instead.
            $chosen = $start;
        } else {
            for ($day = $start; $day->lte($last); $day = $day->addDay()) {
                if (in_array($day->dayOfWeekIso, $workDays, true) && ($load[$day->toDateString()] ?? 0) < $capacity) {
                    $chosen = $day;
                    break;
                }
            }
            $chosen ??= $start;
        }

        $jobs = $load[$chosen->toDateString()] ?? 0;

        return [
            'date' => $chosen->toDateString(),
            'label' => $this->label($chosen, $today),
            'urgent' => $urgent,
            'jobs_that_day' => $jobs,
            'capacity' => $capacity,
            'reason' => $this->reason($urgent, $afterCutOff, $unit, $jobs, $capacity, $chosen, $today, $targetDays, $cutOffHour),
        ];
    }

    /**
     * Open (not blocked) jobs already booked for the crew, per day.
     *
     * @return array<string, int> 'Y-m-d' => count
     */
    public function crewLoad(string $unit, CarbonInterface $from, CarbonInterface $to): array
    {
        return WorkOrder::query()
            ->where('unit', $unit)
            ->whereIn('status', WorkOrderStatus::openValues())
            ->whereNull('blocked_at')
            ->whereBetween('scheduled_at', [$from->copy()->startOfDay(), $to->copy()->endOfDay()])
            ->get(['scheduled_at'])
            ->countBy(fn (WorkOrder $workOrder) => $workOrder->scheduled_at->toDateString())
            ->all();
    }

    private function label(CarbonImmutable $day, CarbonImmutable $today): string
    {
        return match (true) {
            $day->equalTo($today) => 'Today',
            $day->equalTo($today->addDay()) => 'Tomorrow',
            default => $day->format('D, M j'),
        };
    }

    private function reason(bool $urgent, bool $afterCutOff, string $unit, int $jobs, int $capacity, CarbonImmutable $day, CarbonImmutable $today, int $targetDays, int $cutOffHour): string
    {
        $booked = $jobs === 0 ? "{$unit} has no other jobs that day." : "{$unit} has {$jobs} of {$capacity} jobs booked that day.";

        if ($urgent) {
            $lead = $afterCutOff
                ? 'Urgent: reported after '.CarbonImmutable::createFromTime($cutOffHour)->format('g A').', so first thing tomorrow morning.'
                : 'Urgent: send the crew today.';
            $busy = $jobs >= $capacity ? " {$unit} is already full that day ({$jobs} jobs). Consider another crew." : ' '.$booked;

            return $lead.$busy;
        }

        $late = $day->gt($today->addDays($targetDays))
            ? " That is past the {$targetDays}-day target because the crew is fully booked. Consider another crew."
            : '';

        return "First open day for {$unit}. {$booked}{$late}";
    }
}
