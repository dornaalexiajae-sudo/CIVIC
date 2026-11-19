@extends('layouts.admin', ['active' => 'performance'])

@section('title', 'Overview')
@section('page-title', 'Overview')

@section('head')
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/motion@11.11.13/dist/motion.js"></script>
@endsection

@section('header-actions')
    <button type="button" class="btn btn-brand btn-sm rounded-pill px-3 fw-semibold" data-bs-toggle="modal" data-bs-target="#newIncidentModal">
        <i class="bi bi-plus-lg me-1"></i> Log a report
    </button>
@endsection

@section('content')
@php
    $statusOrder = ['pending', 'in_review', 'in_progress', 'resolved', 'rejected'];
    $statusPins = ['pending' => '#ffffff', 'in_review' => '#111412', 'in_progress' => '#ffc414', 'resolved' => '#0f7a43', 'rejected' => '#b4b9b3'];
    $staffLabels = ['pending' => 'Pending review', 'in_review' => 'Verified', 'in_progress' => 'In progress', 'resolved' => 'Resolved', 'rejected' => 'Rejected'];
    $delta = fn (int $now, int $prev): string => ($now - $prev > 0 ? '+' : '') . ($now - $prev) . ' vs last week';
    $thirtyReported = array_sum($daily['reported']);
    $thirtyResolved = array_sum($daily['resolved']);

    // Categories with reports, biggest first; bar lengths are relative to the biggest.
    $shortLabels = ['streetlight' => 'Streetlights', 'drainage' => 'Drainage', 'road' => 'Roads', 'tree' => 'Trees', 'calamity' => 'Calamity', 'other' => 'Other'];
    $categories = $categoryBreakdown
        ->map(fn ($c) => ['label' => $shortLabels[$c['key']] ?? $c['label'], 'total' => $c['resolved'] + $c['active']] + $c)
        ->filter(fn ($c) => $c['total'] > 0)
        ->sortByDesc('total')
        ->values();
    $categoryMax = max(1, (int) $categories->max('total'));
@endphp

<div class="ov pf">
    {{-- One band of headline numbers. The first one is the job: clear the queue. --}}
    <section class="ov-card pf-band" aria-label="This week at a glance">
        <a href="{{ route('admin.reports', ['status' => 'pending']) }}" class="pf-fig pf-fig-link">
            <span class="pf-label">Waiting for action</span>
            <span class="pf-value" data-count="{{ $awaitingDispatch }}">{{ $awaitingDispatch }}</span>
            @if ($urgentOpen > 0)
                <span class="pf-note is-urgent">{{ $urgentOpen }} urgent</span>
            @else
                <span class="pf-note">No urgent reports</span>
            @endif
        </a>
        <div class="pf-fig">
            <span class="pf-label">Reported this week</span>
            <span class="pf-value" data-count="{{ $week['reported'] }}">{{ $week['reported'] }}</span>
            <span class="pf-note">{{ $delta($week['reported'], $week['reportedPrev']) }}</span>
        </div>
        <div class="pf-fig">
            <span class="pf-label">Resolved this week</span>
            <span class="pf-value" data-count="{{ $week['resolved'] }}">{{ $week['resolved'] }}</span>
            <span class="pf-note">{{ $delta($week['resolved'], $week['resolvedPrev']) }}</span>
        </div>
        <div class="pf-fig">
            <span class="pf-label">Time to dispatch</span>
            <span class="pf-value">{{ $avgResponseHours !== null ? $avgResponseHours . 'h' : '—' }}</span>
            <span class="pf-note">average · {{ $responseSample }} {{ Str::plural('report', $responseSample) }}</span>
        </div>
    </section>

    {{-- Work first: the queue, next to where everything stands. --}}
    <div class="pf-row pf-row-wide">
        <section class="ov-card pf-panel" aria-labelledby="pf-queue-title">
            <header class="pf-head">
                <h2 id="pf-queue-title" class="pf-title">Needs action</h2>
                @if ($awaitingDispatch > 0)
                    <a href="{{ route('admin.reports', ['status' => 'pending']) }}" class="ov-link">See all {{ $awaitingDispatch }}</a>
                @endif
            </header>
            @if ($needsAction->isEmpty())
                <p class="ov-empty"><i class="bi bi-inbox" aria-hidden="true"></i>Nothing waiting. New reports land here first.</p>
            @else
                <ul class="pf-queue">
                    @foreach ($needsAction as $r)
                        <li>
                            <a href="{{ route('admin.reports', ['status' => $r->status]) }}" class="pf-queue-row">
                                <span class="pf-queue-main">
                                    <span class="pf-queue-title">
                                        {{ $r->category_label }}
                                        @if ($r->priority === 'urgent')
                                            <span class="ov-urgent">Urgent</span>
                                        @endif
                                    </span>
                                    <span class="pf-queue-meta">
                                        <span class="ov-code">{{ $r->reference_code }}</span>
                                        · {{ $r->barangay ?: 'No barangay' }} · {{ $r->created_at->diffForHumans(short: true) }}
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

        <section class="ov-card pf-panel" aria-labelledby="pf-status-title">
            <header class="pf-head">
                <h2 id="pf-status-title" class="pf-title">Status</h2>
                <a href="{{ route('admin.reports') }}" class="ov-link">All reports</a>
            </header>
            {{-- Ring and list side by side, so the panel is no taller than the queue next to it. --}}
            <div class="pf-status-body">
            <div class="ov-donut">
                <canvas id="statusChart" role="img" aria-label="Reports by status"></canvas>
                <div class="ov-donut-center">
                    <strong data-count="{{ $totalReports }}">{{ number_format($totalReports) }}</strong>
                    <span>reports</span>
                </div>
            </div>
            <ul class="pf-status-list">
                @foreach ($statusOrder as $status)
                    <li>
                        <a href="{{ route('admin.reports', ['status' => $status]) }}">
                            <span class="pf-dot" style="background: {{ $statusPins[$status] }}"></span>
                            <span class="pf-status-name">{{ $staffLabels[$status] }}</span>
                            <span class="pf-status-n">{{ $statusCounts[$status] ?? 0 }}</span>
                        </a>
                    </li>
                @endforeach
            </ul>
            </div>
        </section>
    </div>

    {{-- Context: how it's moving, and where. --}}
    <div class="pf-row pf-row-wide">
        <section class="ov-card pf-panel" aria-labelledby="pf-trend-title">
            <header class="pf-head">
                <div>
                    <h2 id="pf-trend-title" class="pf-title">Reported vs resolved</h2>
                    <span class="pf-sub">Last 30 days</span>
                </div>
                <ul class="pf-keys" aria-label="Totals and legend">
                    <li><span class="pf-key" style="background: #111412"></span><strong>{{ $thirtyReported }}</strong> reported</li>
                    <li><span class="pf-key" style="background: #0f7a43"></span><strong>{{ $thirtyResolved }}</strong> resolved</li>
                </ul>
            </header>
            <div class="pf-chart"><canvas id="trendChart" role="img" aria-label="Reports received and resolved per day over the last 30 days"></canvas></div>
        </section>

        <section class="ov-card pf-panel" aria-labelledby="pf-cat-title">
            <header class="pf-head">
                <h2 id="pf-cat-title" class="pf-title">By category</h2>
                <ul class="pf-keys" aria-label="Legend">
                    <li><span class="pf-key" style="background: #0f7a43"></span>Resolved</li>
                    <li><span class="pf-key" style="background: #111412"></span>Open</li>
                </ul>
            </header>
            @if ($categories->isEmpty())
                <p class="ov-empty"><i class="bi bi-bar-chart" aria-hidden="true"></i>No reports yet.</p>
            @else
                <ul class="pf-cats">
                    @foreach ($categories as $c)
                        <li>
                            <span class="pf-cat-name">{{ $c['label'] }}</span>
                            <span class="pf-cat-track" role="img" aria-label="{{ $c['resolved'] }} resolved, {{ $c['active'] }} open">
                                <span class="pf-cat-bar" style="width: {{ round($c['total'] / $categoryMax * 100) }}%">
                                    @if ($c['resolved'] > 0)<span style="flex-grow: {{ $c['resolved'] }}; background: #0f7a43"></span>@endif
                                    @if ($c['active'] > 0)<span style="flex-grow: {{ $c['active'] }}; background: #111412"></span>@endif
                                </span>
                            </span>
                            <span class="pf-cat-n">{{ $c['total'] }}</span>
                        </li>
                    @endforeach
                </ul>
            @endif
        </section>
    </div>
</div>
@endsection

@section('scripts')
<script>
    (function () {
        const daily = @json($daily);
        const canvas = document.getElementById('trendChart');

        if (window.Chart && canvas) {
            Chart.defaults.color = '#5c625d';
            Chart.defaults.font.family = 'system-ui, -apple-system, "Segoe UI", sans-serif';
            Chart.defaults.font.size = 12;

            const line = (label, data, color) => ({
                label, data, borderColor: color, borderWidth: 2, pointRadius: 0, pointHoverRadius: 5,
                pointHoverBorderWidth: 2, pointHoverBorderColor: '#fff', pointHoverBackgroundColor: color,
                cubicInterpolationMode: 'monotone', fill: false
            });

            // Vertical guide under the hover tooltip.
            const crosshair = {
                id: 'crosshair',
                afterDatasetsDraw(chart) {
                    const a = chart.tooltip?.getActiveElements?.() || [];
                    if (!a.length) return;
                    const { ctx, chartArea } = chart, x = a[0].element.x;
                    ctx.save();
                    ctx.strokeStyle = '#c9cec6'; ctx.lineWidth = 1;
                    ctx.beginPath(); ctx.moveTo(x, chartArea.top); ctx.lineTo(x, chartArea.bottom); ctx.stroke();
                    ctx.restore();
                }
            };

            new Chart(canvas.getContext('2d'), {
                type: 'line',
                data: {
                    labels: daily.labels,
                    datasets: [line('Reported', daily.reported, '#111412'), line('Resolved', daily.resolved, '#0f7a43')]
                },
                options: {
                    responsive: true, maintainAspectRatio: false,
                    interaction: { mode: 'index', intersect: false },
                    plugins: {
                        legend: { display: false },
                        tooltip: { backgroundColor: '#111412', padding: 10, cornerRadius: 8, boxPadding: 4 }
                    },
                    scales: {
                        x: { grid: { display: false }, border: { display: false }, ticks: { maxTicksLimit: 6, maxRotation: 0 } },
                        y: { beginAtZero: true, grid: { color: '#eceee9' }, border: { display: false }, ticks: { precision: 0, maxTicksLimit: 4 } }
                    }
                },
                plugins: [crosshair]
            });
        }

        const statusCanvas = document.getElementById('statusChart');
        if (window.Chart && statusCanvas) {
            const statusCounts = @json($statusCounts);
            const statusOrder = @json($statusOrder);
            const statusPins = @json($statusPins);
            const statusLabels = @json($staffLabels);
            new Chart(statusCanvas.getContext('2d'), {
                type: 'doughnut',
                data: {
                    labels: statusOrder.map(s => statusLabels[s] || s),
                    datasets: [{
                        data: statusOrder.map(s => statusCounts[s] || 0),
                        backgroundColor: statusOrder.map(s => statusPins[s]),
                        borderColor: '#111412', borderWidth: 1.5, borderRadius: 0, hoverOffset: 4
                    }]
                },
                options: {
                    responsive: true, maintainAspectRatio: false, cutout: '76%',
                    plugins: { legend: { display: false }, tooltip: { backgroundColor: '#111412', padding: 10, cornerRadius: 8, boxPadding: 4 } }
                }
            });
        }

        // Motion: numbers count up once, bars draw in. Skipped for reduced motion.
        const M = window.Motion;
        if (!M || window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;
        const ease = [0.16, 1, 0.3, 1];
        M.animate('.pf-band, .pf-panel', { y: [10, 0] }, { delay: M.stagger(0.05), duration: 0.6, ease });
        M.animate('.pf-cat-bar', { scaleX: [0, 1] }, { delay: M.stagger(0.05, { startDelay: 0.2 }), duration: 0.8, ease });
        document.querySelectorAll('[data-count]').forEach(el => {
            const to = Number(el.dataset.count);
            if (!to) return;
            M.animate(0, to, { duration: 0.9, ease, onUpdate: v => { el.textContent = Math.round(v).toLocaleString(); } });
        });
    })();

    // Needs action: when the page is fitted to the window, show only the rows that fit whole.
    (function () {
        const list = document.querySelector('.pf-queue');
        if (!list) return;
        const fit = () => {
            const rows = [...list.children];
            rows.forEach(li => li.classList.remove('is-past-fold'));
            const bottom = list.getBoundingClientRect().bottom;
            const firstCut = rows.findIndex((li, i) => i > 0 && li.getBoundingClientRect().bottom > bottom + 1);
            if (firstCut > 0) rows.slice(firstCut).forEach(li => li.classList.add('is-past-fold'));
        };
        fit();
        let timer;
        window.addEventListener('resize', () => { clearTimeout(timer); timer = setTimeout(fit, 120); });
    })();
</script>
@endsection
