@extends('layouts.admin', ['active' => 'barangay-overview'])

@section('title', 'Overview')
@section('page-title', 'Brgy. ' . $barangayName)
@section('page-subtitle', 'What needs your attention in your barangay today.')

@section('head')
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
@endsection

@section('header-actions')
    <a href="{{ route('barangay.reports.export') }}" class="btn btn-outline-secondary btn-sm rounded-pill px-3 fw-semibold">
        <i class="bi bi-download me-1" aria-hidden="true"></i> Export reports (CSV)
    </a>
    <a href="{{ route('barangay.reports') }}" class="btn btn-brand btn-sm rounded-pill px-3 fw-semibold">
        <i class="bi bi-list-check me-1" aria-hidden="true"></i> Open the queue
    </a>
@endsection

@section('content')
@php
    $shortLabels = ['streetlight' => 'Streetlights', 'drainage' => 'Drainage', 'road' => 'Roads', 'tree' => 'Trees', 'calamity' => 'Calamity', 'other' => 'Other'];
    $categoryMax = max(1, (int) $openByCategory->max());
    $severityClass = ['urgent' => 'is-urgent', 'warning' => 'is-warning', 'info' => ''];
@endphp

{{-- Not .pf: that class fits the City admin Overview to one screen (three rows). This page scrolls. --}}
<div class="ov bo-overview">
    @if ($blockedCount > 0 || $overdueCount > 0)
    <div class="ov-alert" role="status">
        <span><i class="bi bi-exclamation-octagon-fill me-1" aria-hidden="true"></i>
            @if ($blockedCount > 0)<strong>{{ $blockedCount }} {{ Str::plural('job', $blockedCount) }} blocked</strong> — a crew can't finish and needs a new visit day.@endif
            @if ($blockedCount > 0 && $overdueCount > 0) · @endif
            @if ($overdueCount > 0)<strong>{{ $overdueCount }} overdue</strong> — waiting longer than the City's service limit.@endif
        </span>
        <a href="{{ route('barangay.reports', ['status' => $blockedCount > 0 ? 'blocked' : 'overdue']) }}" class="btn btn-sm ov-btn ov-btn-danger">Show them</a>
    </div>
    @endif

    <section class="ov-card pf-band" aria-label="Your barangay at a glance">
        <a href="{{ route('barangay.reports', ['status' => 'pending']) }}" class="pf-fig pf-fig-link">
            <span class="pf-label">Needs your action</span>
            <span @class(['pf-value', 'is-alert' => $summary['needsAction'] > 0])>{{ $summary['needsAction'] }}</span>
            @if ($urgentCount > 0)
                <span class="pf-note is-urgent">{{ $urgentCount }} urgent</span>
            @else
                <span class="pf-note">To verify or dispatch</span>
            @endif
        </a>
        <a href="{{ route('barangay.reports', ['status' => 'in_progress']) }}" class="pf-fig pf-fig-link">
            <span class="pf-label">Crews working</span>
            <span class="pf-value">{{ $summary['inProgress'] }}</span>
            <span class="pf-note">Dispatched, not yet fixed</span>
        </a>
        <div class="pf-fig">
            <span class="pf-label">Fixed this month</span>
            <span class="pf-value">{{ $summary['resolvedThisMonth'] }}</span>
            <span class="pf-note">{{ $summary['total'] }} {{ Str::plural('report', $summary['total']) }} all time</span>
        </div>
        <div class="pf-fig">
            <span class="pf-label">Time to fix</span>
            <span class="pf-value">{{ $daysToFix !== null ? $daysToFix.'d' : '—' }}</span>
            <span class="pf-note">average, last 90 days</span>
        </div>
    </section>

    <div class="pf-row pf-row-wide">
        <section class="ov-card pf-panel" aria-labelledby="bo-queue-title">
            <header class="pf-head">
                <h2 id="bo-queue-title" class="pf-title">Needs action</h2>
                @if ($summary['needsAction'] > 5)
                    <a href="{{ route('barangay.reports', ['status' => 'pending']) }}" class="ov-link">See all {{ $summary['needsAction'] }}</a>
                @endif
            </header>
            @if ($needsActionReports->isEmpty())
                <p class="ov-empty"><i class="bi bi-inbox" aria-hidden="true"></i>Nothing waiting. New reports from your barangay land here first.</p>
            @else
                <ul class="pf-queue">
                    @foreach ($needsActionReports as $r)
                        <li>
                            <a href="{{ route('barangay.reports.show', $r) }}" class="pf-queue-row">
                                <span class="pf-queue-main">
                                    <span class="pf-queue-title">
                                        {{ $r->category_label }}
                                        @if ($r->priority === 'urgent')<span class="ov-urgent">Urgent</span>@endif
                                    </span>
                                    <span class="pf-queue-meta">
                                        <span class="ov-code">{{ $r->reference_code }}</span>
                                        · {{ $r->location_label }} · {{ $r->created_at->diffForHumans(short: true) }}
                                        @if ($r->isPossibleDuplicate() && $r->duplicateOf) · possible duplicate of {{ $r->duplicateOf->reference_code }}@endif
                                    </span>
                                </span>
                                @include('admin.partials.status-badge', ['status' => $r->status])
                                <i class="bi bi-chevron-right pf-chev" aria-hidden="true"></i>
                            </a>
                        </li>
                    @endforeach
                </ul>
            @endif
        </section>

        <section class="ov-card pf-panel" aria-labelledby="bo-visits-title">
            <header class="pf-head">
                <h2 id="bo-visits-title" class="pf-title">Upcoming crew visits</h2>
            </header>
            @forelse ($upcoming as $visit)
                @php $when = $visit->scheduled_at ?? $visit->created_at; @endphp
                <div class="bo-visit">
                    <div class="brgy-visit-date" aria-hidden="true">
                        <span class="d-block small text-uppercase text-muted fw-bold lh-1">{{ $when->format('M') }}</span>
                        <span class="d-block fs-5 fw-bold lh-1 text-dark">{{ $when->format('j') }}</span>
                    </div>
                    <div class="min-w-0 flex-grow-1">
                        <a href="{{ route('barangay.reports.show', $visit->report) }}" class="bo-visit-title">{{ $visit->report?->category_label }} · {{ $visit->unit }}</a>
                        <div class="small text-muted text-truncate">
                            <span class="visually-hidden">{{ $when->format('F j') }} · </span>{{ $visit->report?->reference_code }}@if ($visit->report?->location_details) · {{ $visit->report->location_details }}@endif
                        </div>
                    </div>
                    @if ($visit->blocked_at && $visit->review_status !== 'submitted')
                        <span class="badge st-blocked">Blocked</span>
                    @elseif ($visit->review_status === 'submitted')
                        <span class="ov-tag-line"><i class="bi bi-image" aria-hidden="true"></i>Proof sent</span>
                    @elseif ($when->isToday())
                        <span class="badge bg-dark">Today</span>
                    @elseif ($when->isPast())
                        <span class="ov-tag-line is-danger"><i class="bi bi-hourglass-split" aria-hidden="true"></i>Overdue</span>
                    @endif
                </div>
            @empty
                <p class="ov-empty"><i class="bi bi-calendar-week" aria-hidden="true"></i>No crew visits scheduled. Dispatch a verified report to book one.</p>
            @endforelse
        </section>
    </div>

    <div class="pf-row pf-row-wide">
        <section class="ov-card pf-panel" aria-labelledby="bo-trend-title">
            <header class="pf-head">
                <div>
                    <h2 id="bo-trend-title" class="pf-title">Reported vs fixed</h2>
                    <span class="pf-sub">Last 6 months</span>
                </div>
                <ul class="pf-keys" aria-label="Totals and legend">
                    <li><span class="pf-key" style="background: #111412"></span><strong>{{ array_sum($trend['reported']) }}</strong> reported</li>
                    <li><span class="pf-key" style="background: #0f7a43"></span><strong>{{ array_sum($trend['fixed']) }}</strong> fixed</li>
                </ul>
            </header>
            <div class="pf-chart"><canvas id="boTrend" role="img" aria-label="Reports received and fixed per month over the last 6 months"></canvas></div>
        </section>

        <section class="ov-card pf-panel" aria-labelledby="bo-cat-title">
            <header class="pf-head">
                <h2 id="bo-cat-title" class="pf-title">Open by category</h2>
            </header>
            @if ($openByCategory->isEmpty())
                <p class="ov-empty"><i class="bi bi-bar-chart" aria-hidden="true"></i>No open reports.</p>
            @else
                <ul class="pf-cats">
                    @foreach ($openByCategory as $key => $total)
                        <li>
                            <span class="pf-cat-name">{{ $shortLabels[$key] ?? ($categories[$key] ?? $key) }}</span>
                            <span class="pf-cat-track" role="img" aria-label="{{ $total }} open">
                                <span class="pf-cat-bar" style="width: {{ round($total / $categoryMax * 100) }}%"><span style="flex-grow: 1; background: #111412"></span></span>
                            </span>
                            <span class="pf-cat-n">{{ $total }}</span>
                        </li>
                    @endforeach
                </ul>
            @endif
        </section>
    </div>

    <div class="pf-row pf-row-wide">
        <section class="ov-card pf-panel" aria-labelledby="bo-activity-title">
            <header class="pf-head">
                <h2 id="bo-activity-title" class="pf-title">Recent activity</h2>
            </header>
            @forelse ($recentActivity as $update)
                <div class="bo-activity">
                    <div>
                        <a href="{{ route('barangay.reports.show', $update->report) }}" class="ov-code ov-code-link">{{ $update->report->reference_code }}</a>
                        <strong>{{ $update->title }}</strong>
                        <span class="small text-muted d-block">
                            {{ $update->user?->name ?? 'System' }} · {{ $update->created_at->diffForHumans() }}
                        </span>
                    </div>
                </div>
            @empty
                <p class="ov-empty"><i class="bi bi-clock-history" aria-hidden="true"></i>No activity yet.</p>
            @endforelse
        </section>

        <section class="ov-card pf-panel" aria-labelledby="bo-adv-title">
            <header class="pf-head">
                <h2 id="bo-adv-title" class="pf-title">Posted advisories</h2>
                <a href="{{ route('barangay.advisories.index') }}" class="ov-link">Manage</a>
            </header>
            @forelse ($liveAdvisories as $advisory)
                <div class="bo-activity">
                    <div>
                        <span @class(['bo-sev', $severityClass[$advisory->severity] ?? ''])>{{ $advisory->severity_label }}</span>
                        <strong>{{ $advisory->title }}</strong>
                        <span class="small text-muted d-block">{{ $advisory->expires_at ? 'Until '.$advisory->expires_at->setTimezone('Asia/Manila')->format('M j') : 'No end date' }}</span>
                    </div>
                </div>
            @empty
                <p class="ov-empty"><i class="bi bi-megaphone" aria-hidden="true"></i>Nothing posted. Residents see advisories on the public Advisories page.</p>
            @endforelse
            <a href="{{ route('barangay.advisories.create') }}" class="btn btn-sm ov-btn align-self-start"><i class="bi bi-plus-lg me-1" aria-hidden="true"></i>New advisory</a>
        </section>
    </div>
</div>
@endsection

@section('scripts')
<script>
    (function () {
        const canvas = document.getElementById('boTrend');
        if (!window.Chart || !canvas) return;
        const trend = @json($trend);

        Chart.defaults.color = '#5c625d';
        Chart.defaults.font.family = 'system-ui, -apple-system, "Segoe UI", sans-serif';
        Chart.defaults.font.size = 12;

        new Chart(canvas.getContext('2d'), {
            type: 'bar',
            data: {
                labels: trend.labels,
                datasets: [
                    { label: 'Reported', data: trend.reported, backgroundColor: '#111412', borderRadius: 3, maxBarThickness: 22 },
                    { label: 'Fixed', data: trend.fixed, backgroundColor: '#0f7a43', borderRadius: 3, maxBarThickness: 22 }
                ]
            },
            options: {
                responsive: true, maintainAspectRatio: false,
                plugins: { legend: { display: false }, tooltip: { backgroundColor: '#111412', padding: 10, cornerRadius: 8, boxPadding: 4 } },
                scales: {
                    x: { grid: { display: false }, border: { display: false } },
                    y: { beginAtZero: true, grid: { color: '#eceee9' }, border: { display: false }, ticks: { precision: 0, maxTicksLimit: 4 } }
                }
            }
        });
    })();
</script>
@endsection
