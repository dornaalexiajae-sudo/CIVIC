@extends('layouts.admin', ['active' => 'trends'])

@section('title', 'Trends & Barangays')
@section('page-title', 'Trend Analytics & Barangay Hotspots')
@section('page-subtitle', 'Reports received vs. resolved, and which barangays need the most attention.')

@section('head')
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
@endsection

@section('header-actions')
    <button type="button" class="btn btn-outline-secondary btn-sm rounded-pill px-3 fw-semibold" onclick="location.reload()">
        <i class="bi bi-arrow-clockwise me-1"></i> Refresh
    </button>
@endsection

@section('content')
<section id="trends" class="ov">
    <div class="d-flex justify-content-end">
        <div class="ov-seg range-toggle" role="group" aria-label="Time range">
            <button type="button" data-range="week" aria-pressed="true">Week</button>
            <button type="button" data-range="month" aria-pressed="false">Month</button>
            <button type="button" data-range="year" aria-pressed="false">Year</button>
        </div>
    </div>

    <div class="ov-stats">
        <div class="ov-card ov-stat">
            <span class="ov-stat-label">Avg reported <span id="trendAvgReportedLabel"></span></span>
            <span class="ov-stat-value" id="trendAvgReported">—</span>
            <span class="ov-delta" id="trendAvgReportedChange"></span>
        </div>
        <div class="ov-card ov-stat">
            <span class="ov-stat-label">Avg resolved <span id="trendAvgResolvedLabel"></span></span>
            <span class="ov-stat-value" id="trendAvgResolved">—</span>
            <span class="ov-delta" id="trendAvgResolvedChange"></span>
        </div>
        <div class="ov-card ov-stat">
            <span class="ov-stat-label">Resolution rate</span>
            <span class="ov-stat-value" id="trendResolutionRate">—</span>
            <span class="ov-delta" id="trendResolutionRateChange"></span>
        </div>
        <div class="ov-card ov-stat">
            <span class="ov-stat-label">Top hotspot</span>
            <span class="ov-stat-value is-sm" id="trendTopBarangay">—</span>
            <span class="ov-delta" id="trendTopBarangayCount"></span>
        </div>
    </div>

    <div class="ov-row ov-row-wide">
        <section class="ov-card ov-panel" aria-labelledby="trend-title">
            <header class="ov-panel-head">
                <h2 id="trend-title" class="ov-panel-title">Reported vs resolved <span class="ov-muted fw-normal" id="trendChartRangeLabel"></span></h2>
                <ul class="ov-legend" aria-label="Legend">
                    <li><span class="ov-swatch ov-swatch-line" style="--c:#111412" data-dashed></span>Reported</li>
                    <li><span class="ov-swatch ov-swatch-line" style="--c:#0f7a43"></span>Resolved</li>
                </ul>
            </header>
            <div class="ov-chart ov-chart-tall"><canvas id="trendChart" role="img" aria-label="Reports received and resolved over the selected range"></canvas></div>
        </section>

        <section class="ov-card ov-panel" aria-labelledby="brgy-title">
            <header class="ov-panel-head">
                <h2 id="brgy-title" class="ov-panel-title">Reports by barangay</h2>
                <select class="form-select ov-select" id="categoryFilter" aria-label="Filter barangay chart by issue category">
                    <option value="all" selected>All categories</option>
                    @foreach ($categories as $key => $label)
                    <option value="{{ $key }}">{{ $label }}</option>
                    @endforeach
                </select>
            </header>
            <div class="ov-chart"><canvas id="barangayChart" role="img" aria-label="Reports per barangay, most first"></canvas></div>
            <p class="ov-callout mb-0">
                <i class="bi bi-geo-alt-fill" aria-hidden="true"></i>
                <span id="barangayCallout" aria-live="polite">Loading barangay breakdown…</span>
            </p>
        </section>
    </div>
</section>
@endsection

@section('scripts')
<script>
    const INK = '#5c625d', GRID = '#eceee9', GREEN = '#0f7a43', AMBER = '#111412', BLUE = '#b4b9b3', HOT = '#ffc414';
    Chart.defaults.color = INK;
    Chart.defaults.font.family = 'system-ui, -apple-system, "Segoe UI", sans-serif';
    Chart.defaults.font.size = 12;
    Chart.defaults.plugins.legend.display = false;
    Chart.defaults.plugins.tooltip.backgroundColor = '#111412';
    Chart.defaults.plugins.tooltip.padding = 10;
    Chart.defaults.plugins.tooltip.cornerRadius = 8;
    Chart.defaults.plugins.tooltip.boxPadding = 4;

    // Real counts from the reports table (DashboardController::trends).
    const trendData = @json($trendData);
    const barangayCategoryData = @json($barangayData);
    const categoryLabels = @json($categories);

    const sum = (arr) => arr.reduce((a, b) => a + b, 0);
    const avg = (arr) => arr.length ? Math.round((sum(arr) / arr.length) * 10) / 10 : 0;
    const brgy = (name) => name === 'Unknown' ? 'Unknown barangay' : 'Brgy. ' + name.replace(/^(brgy\.?|barangay)\s*/i, '');
    const totalsForRange = (range) => {
        const src = barangayCategoryData[range];
        return src.labels.map((_, i) => Object.values(src.categories).reduce((total, arr) => total + arr[i], 0));
    };

    function renderChangeBadge(el, current, previous) {
        el.innerHTML = '';
        if (!previous) { el.textContent = 'No earlier data to compare'; return; }
        const pct = Math.round(((current - previous) / previous) * 100);
        const icon = document.createElement('i');
        icon.className = 'bi ' + (pct === 0 ? 'bi-dash' : (pct > 0 ? 'bi-arrow-up-right' : 'bi-arrow-down-right'));
        icon.setAttribute('aria-hidden', 'true');
        el.append(icon, (pct > 0 ? '+' : '') + pct + '% vs prior period');
    }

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

    const trendCtx = document.getElementById('trendChart').getContext('2d');
    const fade = trendCtx.createLinearGradient(0, 0, 0, 300);
    fade.addColorStop(0, 'rgba(15,122,67,.12)');
    fade.addColorStop(1, 'rgba(15,122,67,.12)');

    const trendChart = new Chart(trendCtx, {
        type: 'line',
        data: {
            labels: [],
            datasets: [
                { label: 'Reported', data: [], borderColor: AMBER, borderWidth: 2, borderDash: [5, 4], cubicInterpolationMode: 'monotone', fill: false, pointRadius: 0, pointHoverRadius: 5, pointHoverBorderWidth: 2, pointHoverBorderColor: '#fff', pointHoverBackgroundColor: AMBER },
                { label: 'Resolved', data: [], borderColor: GREEN, borderWidth: 2, cubicInterpolationMode: 'monotone', fill: true, backgroundColor: fade, pointRadius: 0, pointHoverRadius: 5, pointHoverBorderWidth: 2, pointHoverBorderColor: '#fff', pointHoverBackgroundColor: GREEN }
            ]
        },
        options: {
            responsive: true, maintainAspectRatio: false,
            interaction: { mode: 'index', intersect: false },
            scales: {
                x: { grid: { display: false }, border: { display: false }, ticks: { maxRotation: 0 } },
                y: { beginAtZero: true, grid: { color: GRID }, border: { display: false }, ticks: { precision: 0, maxTicksLimit: 5 } }
            }
        },
        plugins: [crosshair]
    });

    const barangayChart = new Chart(document.getElementById('barangayChart').getContext('2d'), {
        type: 'bar',
        data: { labels: [], datasets: [{ label: 'Reports', data: [], backgroundColor: [], borderRadius: 4, borderSkipped: false, maxBarThickness: 22 }] },
        options: {
            indexAxis: 'y', responsive: true, maintainAspectRatio: false,
            scales: {
                x: { beginAtZero: true, grid: { color: GRID }, border: { display: false }, ticks: { precision: 0, maxTicksLimit: 5 } },
                // Short tick names (no "Brgy." / "(Poblacion)") so long names are not clipped; tooltip keeps the full name.
                y: { grid: { display: false }, border: { display: false }, ticks: { callback(v) { return String(this.getLabelForValue(v)).replace(/^Brgy\. /, '').replace(/ \(Poblacion\)$/, ''); } } }
            }
        }
    });

    let currentRange = 'week';
    let currentCategory = 'all';

    function updateBarangayChart() {
        const src = barangayCategoryData[currentRange];
        const values = currentCategory === 'all' ? totalsForRange(currentRange) : (src.categories[currentCategory] || []);
        const order = src.labels.map((label, i) => ({ label, value: values[i] || 0 }))
            .filter(o => o.value > 0)
            .sort((a, b) => b.value - a.value);

        barangayChart.data.labels = order.map(o => brgy(o.label));
        barangayChart.data.datasets[0].data = order.map(o => o.value);
        // The top hotspot is the only highlighted bar; it is also named in the callout below.
        barangayChart.data.datasets[0].backgroundColor = order.map((_, i) => i === 0 ? HOT : BLUE);
        barangayChart.update();

        const callout = document.getElementById('barangayCallout');
        const top = order[0];
        if (!top) {
            document.getElementById('trendTopBarangay').textContent = '—';
            document.getElementById('trendTopBarangayCount').textContent = 'No reports in this period';
            callout.textContent = 'No reports in this period' + (currentCategory === 'all' ? '.' : ' for this category.');
            return;
        }

        const totalCityWide = sum(order.map(o => o.value));
        document.getElementById('trendTopBarangay').textContent = brgy(top.label);
        document.getElementById('trendTopBarangayCount').textContent = top.value + (top.value === 1 ? ' report' : ' reports');

        callout.innerHTML = '';
        const strong = (text) => { const el = document.createElement('strong'); el.textContent = text; return el; };
        if (currentCategory === 'all') {
            const idx = src.labels.indexOf(top.label);
            const mostly = Object.entries(src.categories)
                .map(([key, arr]) => ({ key, count: arr[idx] }))
                .sort((a, b) => b.count - a.count)[0];
            callout.append(strong(brgy(top.label)), ' has the most reports this ' + currentRange + ' — mostly ',
                strong((categoryLabels[mostly.key] || mostly.key).toLowerCase()), ' (' + mostly.count + ' of ' + top.value + ').');
        } else {
            callout.append('For ', strong((categoryLabels[currentCategory] || currentCategory).toLowerCase()), ', ',
                strong(brgy(top.label)), ' has the most reports this ' + currentRange + ' (' + top.value + ' of ' + totalCityWide + ' citywide).');
        }
    }

    function applyRange(range) {
        currentRange = range;
        const t = trendData[range];
        const avgReported = avg(t.reported);
        const avgResolved = avg(t.resolved);
        const totalReported = sum(t.reported);
        const rate = totalReported ? Math.round((sum(t.resolved) / totalReported) * 100) : null;
        const prevRate = t.prevAvgReported ? Math.round((t.prevAvgResolved / t.prevAvgReported) * 100) : null;

        document.getElementById('trendAvgReported').textContent = avgReported;
        document.getElementById('trendAvgResolved').textContent = avgResolved;
        document.getElementById('trendAvgReportedLabel').textContent = t.unit;
        document.getElementById('trendAvgResolvedLabel').textContent = t.unit;
        document.getElementById('trendResolutionRate').textContent = rate === null ? '—' : rate + '%';
        document.getElementById('trendChartRangeLabel').textContent = t.rangeLabel;

        renderChangeBadge(document.getElementById('trendAvgReportedChange'), avgReported, t.prevAvgReported);
        renderChangeBadge(document.getElementById('trendAvgResolvedChange'), avgResolved, t.prevAvgResolved);
        renderChangeBadge(document.getElementById('trendResolutionRateChange'), rate || 0, prevRate);

        trendChart.data.labels = t.labels;
        trendChart.data.datasets[0].data = t.reported;
        trendChart.data.datasets[1].data = t.resolved;
        trendChart.update();

        updateBarangayChart();
    }

    document.querySelectorAll('.range-toggle [data-range]').forEach((btn) => {
        btn.addEventListener('click', () => {
            document.querySelectorAll('.range-toggle [data-range]').forEach((b) => b.setAttribute('aria-pressed', 'false'));
            btn.setAttribute('aria-pressed', 'true');
            applyRange(btn.dataset.range);
        });
    });

    document.getElementById('categoryFilter').addEventListener('change', (e) => {
        currentCategory = e.target.value;
        updateBarangayChart();
    });

    applyRange('week');
</script>
@endsection
