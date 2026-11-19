<?php

namespace App\Http\Controllers\Resident;

use App\Enums\ReportStatus;
use App\Http\Controllers\Controller;
use App\Models\Report;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    /** Dashboard tabs, mapped to report statuses. */
    private const FILTERS = [
        'open' => [ReportStatus::Pending, ReportStatus::InReview, ReportStatus::InProgress],
        'fixed' => [ReportStatus::Resolved],
        'rejected' => [ReportStatus::Rejected],
    ];

    public function index(Request $request): View
    {
        $user = $request->user();

        $filter = $request->query('filter');
        $filter = is_string($filter) && isset(self::FILTERS[$filter]) ? $filter : 'all';

        $counts = $user->reports()
            ->selectRaw('status, count(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status');

        $sum = fn (array $statuses) => collect($statuses)
            ->sum(fn (ReportStatus $s) => (int) ($counts[$s->value] ?? 0));

        $stats = [
            'all' => (int) $counts->sum(),
            'open' => $sum(self::FILTERS['open']),
            'fixed' => $sum(self::FILTERS['fixed']),
            'rejected' => $sum(self::FILTERS['rejected']),
        ];

        $reports = $user->reports()
            ->when($filter !== 'all', fn ($q) => $q->whereIn(
                'status',
                array_map(fn (ReportStatus $s) => $s->value, self::FILTERS[$filter])
            ))
            ->latest()
            ->latest('id')
            ->paginate(10)
            ->withQueryString();

        return view('resident.dashboard', [
            'user' => $user,
            'stats' => $stats,
            'filter' => $filter,
            'reports' => $reports,
            'labels' => Report::STATUS_LABELS,
        ]);
    }
}
