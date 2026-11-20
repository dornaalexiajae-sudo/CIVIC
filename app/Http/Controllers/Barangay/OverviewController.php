<?php

namespace App\Http\Controllers\Barangay;

use App\Enums\ReportStatus;
use App\Enums\ReviewStatus;
use App\Enums\WorkOrderStatus;
use App\Http\Controllers\Controller;
use App\Models\BarangayAdvisory;
use App\Models\Report;
use App\Models\ReportUpdate;
use App\Models\WorkOrder;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

/** Barangay home screen: this barangay's numbers, what needs doing today, crew visits and a 6-month trend. */
class OverviewController extends Controller
{
    /** How many recent months the trend chart covers. */
    private const TREND_MONTHS = 6;

    public function __invoke(Request $request): View
    {
        $barangay = (string) $request->user()->barangay;
        $mine = fn () => Report::query()->where('barangay', $barangay);

        $counts = $mine()->select('status', DB::raw('count(*) as total'))->groupBy('status')->pluck('total', 'status');

        $needsAction = $mine()
            ->whereIn('status', ReportStatus::triageValues())
            ->with('duplicateOf:id,reference_code')
            ->urgentFirst()
            ->limit(5)
            ->get();

        $upcoming = WorkOrder::query()
            ->with('report')
            ->whereHas('report', fn (Builder $q) => $q->where('barangay', $barangay))
            ->whereIn('status', WorkOrderStatus::openValues())
            ->where('review_status', '!=', ReviewStatus::Approved->value)
            ->orderByRaw('COALESCE(scheduled_at, created_at)')
            ->limit(6)
            ->get();

        $recentActivity = ReportUpdate::query()
            ->whereHas('report', fn (Builder $q) => $q->where('barangay', $barangay))
            ->with(['report:id,reference_code,category', 'user:id,name,role'])
            ->latest()->latest('id')
            ->limit(6)
            ->get();

        $openByCategory = $mine()->active()
            ->select('category', DB::raw('count(*) as total'))
            ->groupBy('category')
            ->orderByDesc('total')
            ->pluck('total', 'category');

        return view('barangay.overview', [
            'barangayName' => $barangay,
            'urgentCount' => $mine()->urgentOpen()->count(),
            'blockedCount' => $mine()->blocked()->count(),
            'overdueCount' => $mine()->overdue()->count(),
            'summary' => [
                'needsAction' => ($counts[ReportStatus::Pending->value] ?? 0) + ($counts[ReportStatus::InReview->value] ?? 0),
                'inProgress' => (int) ($counts[ReportStatus::InProgress->value] ?? 0),
                'resolvedThisMonth' => $mine()->where('resolved_at', '>=', now()->startOfMonth())->count(),
                'total' => (int) $counts->sum(),
            ],
            'daysToFix' => $this->averageDaysToFix($barangay),
            'needsActionReports' => $needsAction,
            'upcoming' => $upcoming,
            'recentActivity' => $recentActivity,
            'openByCategory' => $openByCategory,
            'categories' => Report::CATEGORIES,
            'trend' => $this->monthlyTrend($barangay),
            'liveAdvisories' => BarangayAdvisory::query()->where('barangay', $barangay)->live()->mostImportantFirst()->limit(3)->get(),
        ]);
    }

    /** Average days from report to fix over the last 90 days, or null when nothing was fixed. */
    private function averageDaysToFix(string $barangay): ?float
    {
        $fixed = Report::query()
            ->where('barangay', $barangay)
            ->where('status', ReportStatus::Resolved->value)
            ->where('resolved_at', '>=', now()->subDays(90))
            ->get(['created_at', 'resolved_at']);

        if ($fixed->isEmpty()) {
            return null;
        }

        return round($fixed->avg(fn (Report $report) => $report->created_at->diffInHours($report->resolved_at, absolute: true)) / 24, 1);
    }

    /**
     * Reports received and fixed per month for the last TREND_MONTHS months (Panabo-local months).
     *
     * @return array{labels: list<string>, reported: list<int>, fixed: list<int>}
     */
    private function monthlyTrend(string $barangay): array
    {
        $start = now('Asia/Manila')->startOfMonth()->subMonths(self::TREND_MONTHS - 1);

        $bucket = fn ($date): string => $date->copy()->setTimezone('Asia/Manila')->format('Y-m');

        $reported = Report::query()->where('barangay', $barangay)->where('created_at', '>=', $start->copy()->utc())
            ->pluck('created_at')->countBy($bucket);
        $fixed = Report::query()->where('barangay', $barangay)->where('resolved_at', '>=', $start->copy()->utc())
            ->pluck('resolved_at')->countBy($bucket);

        $labels = [];
        $reportedSeries = [];
        $fixedSeries = [];
        for ($i = 0; $i < self::TREND_MONTHS; $i++) {
            $month = $start->copy()->addMonths($i);
            $labels[] = $month->format('M');
            $reportedSeries[] = (int) ($reported[$month->format('Y-m')] ?? 0);
            $fixedSeries[] = (int) ($fixed[$month->format('Y-m')] ?? 0);
        }

        return ['labels' => $labels, 'reported' => $reportedSeries, 'fixed' => $fixedSeries];
    }
}
