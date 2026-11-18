@extends('layouts.admin')

@section('title', 'Overview')
@section('page-title', 'Overview')
@section('page-subtitle')
    {{ auth()->user()->name }}@if (auth()->user()->unit) · {{ auth()->user()->unit }}@endif
    @if ($zone->isNotEmpty()) · Zone: {{ $zone->map(fn ($b) => \App\Support\TechJob::barangay($b))->implode(' & ') }}@endif
@endsection

@section('head')
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
@endsection

@section('content')
<div class="tp tp-main tp-ov">

    {{-- What to do now: the one job at the top of the crew's list. --}}
    @if ($active)
    @php
        $r = $active->report;
        $isRejected = $active->review_status === \App\Enums\ReviewStatus::Rejected->value;
        $isBlocked = ! $isRejected && $active->blocked_at;
    @endphp
    <section class="tp-panel tp-next mt-0" aria-labelledby="ov-next-title">
        <div class="tp-next-main">
            <p class="tp-meta">
                <span @class(['tp-tag', 'is-redo' => $isRejected, 'is-blocked' => $isBlocked, 'is-ok' => ! $isRejected && ! $isBlocked])>
                    {{ $isRejected ? 'Redo' : ($isBlocked ? 'Blocked' : 'Up next') }}
                </span>
                <span>#{{ $r->reference_code }}</span>
            </p>
            <h2 class="tp-job-title" id="ov-next-title">{{ $r->category_label }}@if ($r->asset_tag)<span class="tp-asset">{{ $r->asset_tag }}</span>@endif</h2>
            <p class="tp-where"><i class="bi bi-geo-alt-fill" aria-hidden="true"></i><span>{{ \App\Support\TechJob::place($r) }}</span></p>
        </div>
        <a href="{{ route('tech.jobs') }}" class="btn btn-theme-green btn-lg tp-next-btn">
            Open my jobs<i class="bi bi-arrow-right ms-2" aria-hidden="true"></i>
        </a>
    </section>
    @else
    <section class="tp-panel tp-empty mt-0">
        <i class="bi bi-check-circle tp-empty-icon" aria-hidden="true"></i>
        <div>
            <h2 class="tp-h2">All clear</h2>
            <p>No jobs waiting on your crew. New dispatches will show up in My jobs.</p>
        </div>
    </section>
    @endif

    {{-- The numbers --}}
    <section class="tp-figs" aria-label="Your numbers">
        <div class="tp-fig"><span class="tp-value">{{ $stats['todo'] }}</span><span class="tp-label">To do</span></div>
        <div class="tp-fig"><span class="tp-value">{{ $stats['pending'] }}</span><span class="tp-label">Awaiting admin</span></div>
        <div class="tp-fig"><span class="tp-value">{{ $stats['week'] }}</span><span class="tp-label">Closed this week</span></div>
        <div class="tp-fig"><span class="tp-value">{{ $stats['month'] }}</span><span class="tp-label">Closed this month</span></div>
        <div class="tp-fig">
            <span class="tp-value">{{ $stats['fix_days'] === null ? '—' : $stats['fix_days'] }}<small>{{ $stats['fix_days'] === null ? '' : ' days' }}</small></span>
            <span class="tp-label">Avg. time to fix (30 days)</span>
        </div>
    </section>

    <div class="tp-ov-grid">
        <section class="tp-panel" aria-labelledby="ov-chart-title">
            <header class="tp-panel-head">
                <h2 class="tp-h2" id="ov-chart-title">Jobs closed</h2>
                <span class="tp-meta">Last 14 days</span>
            </header>
            <div class="tp-chart">
                <canvas id="ovChart" role="img" aria-label="Jobs closed per day over the last 14 days: {{ $daily->sum('count') }} in total"></canvas>
            </div>
        </section>

        <div class="tp-ov-side">
            <section class="tp-panel" aria-labelledby="ov-soon-title">
                <header class="tp-panel-head">
                    <h2 class="tp-h2" id="ov-soon-title">Coming up</h2>
                    <a class="tp-link" href="{{ route('tech.calendar') }}">Calendar</a>
                </header>
                @forelse ($upcoming as $wo)
                <div class="tp-mini">
                    <span class="tp-mini-day">{{ $wo->scheduled_at->isToday() ? 'Today' : $wo->scheduled_at->format('D, M j') }}</span>
                    <span class="tp-mini-text">{{ $wo->report?->category_label }} · {{ $wo->report?->reference_code }}</span>
                </div>
                @empty
                <p class="tp-meta mb-0">Nothing scheduled in the next 7 days.</p>
                @endforelse
            </section>

            <section class="tp-panel" aria-labelledby="ov-done-title">
                <header class="tp-panel-head">
                    <h2 class="tp-h2" id="ov-done-title">Recently closed</h2>
                    <a class="tp-link" href="{{ route('tech.history') }}">History</a>
                </header>
                @forelse ($recentClosed as $wo)
                <div class="tp-mini">
                    <span class="tp-mini-day">{{ $wo->completed_at->format('M j') }}</span>
                    <span class="tp-mini-text">{{ $wo->report?->category_label }} · {{ $wo->report?->reference_code }}</span>
                </div>
                @empty
                <p class="tp-meta mb-0">No closed jobs yet.</p>
                @endforelse
            </section>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    (function () {
        var canvas = document.getElementById('ovChart');
        if (!canvas || !window.Chart) return;
        var rows = @json($daily);
        new Chart(canvas, {
            type: 'bar',
            data: {
                labels: rows.map(function (r) { return r.label; }),
                datasets: [{ data: rows.map(function (r) { return r.count; }), backgroundColor: '#111412', borderRadius: 3, maxBarThickness: 28 }]
            },
            options: {
                maintainAspectRatio: false,
                animation: window.matchMedia('(prefers-reduced-motion: reduce)').matches ? false : { duration: 500 },
                plugins: { legend: { display: false }, tooltip: { callbacks: { label: function (c) { return c.parsed.y + ' closed'; } } } },
                scales: {
                    x: { grid: { display: false }, ticks: { color: '#62695e', maxRotation: 0, autoSkip: true, maxTicksLimit: 7 } },
                    y: { beginAtZero: true, ticks: { precision: 0, color: '#62695e' }, grid: { color: '#ebecea' }, border: { display: false } }
                }
            }
        });
    })();
</script>
@endsection
