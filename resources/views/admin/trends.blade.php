@extends('layouts.admin', ['active' => 'trends'])

@section('title', 'Trends & Barangays')
@section('page-title', 'Trend Analytics & Barangay Hotspots')
@section('page-subtitle', 'Average issues reported vs. resolved, and which barangays need the most attention.')

@section('head')
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
@endsection

@section('header-actions')
    <button type="button" class="btn btn-outline-secondary btn-sm rounded-pill px-3 fw-semibold" onclick="location.reload()">
        <i class="bi bi-arrow-clockwise me-1"></i> Refresh
    </button>
@endsection

@section('content')
<section id="trends" class="mb-5">
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
        <div></div>
        <div class="btn-group range-toggle" role="group" aria-label="Time range">
            <button type="button" class="btn btn-sm rounded-pill px-3 fw-semibold me-1 active" data-range="week">Week</button>
            <button type="button" class="btn btn-sm rounded-pill px-3 fw-semibold me-1" data-range="month">Month</button>
            <button type="button" class="btn btn-sm rounded-pill px-3 fw-semibold" data-range="year">Year</button>
        </div>
    </div>

    <div class="row g-3 mb-3">
        <div class="col-12 col-sm-6 col-xl-3">
            <div class="stat-card p-3">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <span class="text-uppercase text-muted fw-bold small">Avg Reported</span>
                        <h3 class="fw-bold mb-0 mt-1 text-dark" id="trendAvgReported">—</h3>
                        <small class="text-muted"><span id="trendAvgReportedLabel"></span> <span class="trend-change" id="trendAvgReportedChange"></span></small>
                    </div>
                    <div class="icon-box bg-light text-dark"><i class="bi bi-inbox fs-5"></i></div>
                </div>
            </div>
        </div>
        <div class="col-12 col-sm-6 col-xl-3">
            <div class="stat-card p-3">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <span class="text-uppercase text-muted fw-bold small">Avg Resolved</span>
                        <h3 class="fw-bold mb-0 mt-1 text-success" id="trendAvgResolved">—</h3>
                        <small class="text-muted"><span id="trendAvgResolvedLabel"></span> <span class="trend-change" id="trendAvgResolvedChange"></span></small>
                    </div>
                    <div class="icon-box bg-success bg-opacity-10 text-success"><i class="bi bi-check-circle fs-5"></i></div>
                </div>
            </div>
        </div>
        <div class="col-12 col-sm-6 col-xl-3">
            <div class="stat-card p-3">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <span class="text-uppercase text-muted fw-bold small">Resolution Rate</span>
                        <h3 class="fw-bold mb-0 mt-1 text-dark" id="trendResolutionRate">—</h3>
                        <small class="text-muted">of avg reported <span class="trend-change" id="trendResolutionRateChange"></span></small>
                    </div>
                    <div class="icon-box bg-light text-dark"><i class="bi bi-pie-chart fs-5"></i></div>
                </div>
            </div>
        </div>
        <div class="col-12 col-sm-6 col-xl-3">
            <div class="stat-card p-3">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <span class="text-uppercase text-muted fw-bold small">Top Hotspot</span>
                        <h3 class="fw-bold mb-0 mt-1 text-dark" style="font-size: 1.25rem;" id="trendTopBarangay">—</h3>
                        <small class="text-muted" id="trendTopBarangayCount"></small>
                    </div>
                    <div class="icon-box bg-danger bg-opacity-10 text-danger"><i class="bi bi-geo-alt-fill fs-5"></i></div>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-3">
        <div class="col-lg-7">
            <div class="stat-card p-3 h-100">
                <h6 class="fw-bold mb-3">Reported vs. Resolved <span class="text-muted fw-normal" id="trendChartRangeLabel"></span></h6>
                <div style="min-height: 240px;"><canvas id="trendChart"></canvas></div>
            </div>
        </div>
        <div class="col-lg-5">
            <div class="stat-card p-3 h-100">
                <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
                    <h6 class="fw-bold mb-0">Average Reports by Barangay</h6>
                    <select class="form-select form-select-sm category-filter" id="categoryFilter" aria-label="Filter barangay chart by issue category">
                        <option value="all" selected>All Categories</option>
                        <option value="Streetlights">Streetlights</option>
                        <option value="Drainage">Drainage / Flood</option>
                        <option value="Road Damage">Road Damage</option>
                        <option value="Fallen Trees">Fallen Trees</option>
                        <option value="Manmade">Manmade</option>
                        <option value="Other">Other Hazards</option>
                    </select>
                </div>
                <div style="min-height: 190px;"><canvas id="barangayChart"></canvas></div>
                <div class="d-flex align-items-start gap-2 mt-3 p-2 rounded" style="background:#fdf2ee;border:1px solid rgba(220,53,69,.18);">
                    <i class="bi bi-exclamation-triangle-fill text-danger mt-1"></i>
                    <small class="text-dark" id="barangayCallout" aria-live="polite">Loading barangay breakdown…</small>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection

@section('scripts')
<script>
    Chart.defaults.color = '#68786d';
    Chart.defaults.font.family = 'system-ui, -apple-system, "Segoe UI", sans-serif';
    Chart.defaults.plugins.legend.labels.usePointStyle = true;
    Chart.defaults.plugins.legend.labels.boxWidth = 9;

    const trendData = {
        week: { unit: 'per day', rangeLabel: '— last 7 days', labels: ['Mon','Tue','Wed','Thu','Fri','Sat','Sun'], reported: [9,7,11,8,13,10,6], resolved: [6,5,9,7,10,8,5], prevAvgReported: 8, prevAvgResolved: 6 },
        month: { unit: 'per week', rangeLabel: '— last 4 weeks', labels: ['Week 1','Week 2','Week 3','Week 4'], reported: [52,61,47,58], resolved: [41,49,38,46], prevAvgReported: 44, prevAvgResolved: 35 },
        year: { unit: 'per year', rangeLabel: '— 2024–2026', labels: ['2024','2025','2026'], reported: [180,210,245], resolved: [140,168,196], prevAvgReported: 155, prevAvgResolved: 118 }
    };

    const barangayCategoryData = {
        week: { labels: ['New Pandan','Gredu','San Francisco','Poblacion','J.P. Laurel','Kasilak'], categories: { 'Streetlights':[6,2,1,1,0,0], 'Drainage':[1,2,3,1,1,0], 'Road Damage':[1,1,1,2,2,1], 'Fallen Trees':[0,1,0,0,1,1], 'Manmade':[1,1,1,1,0,1], 'Other':[0,0,0,0,0,0] } },
        month: { labels: ['New Pandan','Gredu','San Francisco','Poblacion','J.P. Laurel','Kasilak'], categories: { 'Streetlights':[18,7,4,4,2,1], 'Drainage':[4,8,10,3,3,2], 'Road Damage':[5,5,5,7,6,4], 'Fallen Trees':[2,2,1,1,2,3], 'Manmade':[4,3,3,3,1,1], 'Other':[1,1,1,1,1,1] } },
        year: { labels: ['New Pandan','Gredu','San Francisco','Poblacion','J.P. Laurel','Kasilak'], categories: { 'Streetlights':[84,34,20,18,10,6], 'Drainage':[20,40,48,16,14,10], 'Road Damage':[25,26,24,36,30,20], 'Fallen Trees':[10,10,8,6,10,14], 'Manmade':[24,16,14,16,10,7], 'Other':[8,6,4,4,6,4] } }
    };

    const avg = (arr) => Math.round(arr.reduce((a, b) => a + b, 0) / arr.length);
    const totalsForRange = (range) => {
        const cats = barangayCategoryData[range].categories;
        const labels = barangayCategoryData[range].labels;
        return labels.map((_, i) => Object.values(cats).reduce((sum, arr) => sum + arr[i], 0));
    };

    function renderChangeBadge(el, current, previous, higherIsBetter = true) {
        if (!previous) { el.innerHTML = ''; return; }
        const pct = Math.round(((current - previous) / previous) * 100);
        const good = higherIsBetter ? pct >= 0 : pct <= 0;
        const cls = pct === 0 ? 'flat' : (good ? 'up' : 'down');
        const arrow = pct === 0 ? '•' : (pct > 0 ? '▲' : '▼');
        el.className = 'trend-change ' + cls;
        el.innerHTML = arrow + ' ' + Math.abs(pct) + '% vs prior period';
    }

    const trendChart = new Chart(document.getElementById('trendChart').getContext('2d'), {
        type: 'line',
        data: {
            labels: trendData.week.labels,
            datasets: [
                { label: 'Reported', data: trendData.week.reported, borderColor: '#e6ad43', backgroundColor: 'rgba(230,173,67,.12)', tension: .35, fill: true, pointRadius: 3, pointBackgroundColor: '#e6ad43' },
                { label: 'Resolved', data: trendData.week.resolved, borderColor: '#16804a', backgroundColor: 'rgba(22,128,74,.12)', tension: .35, fill: true, pointRadius: 3, pointBackgroundColor: '#16804a' }
            ]
        },
        options: {
            responsive: true, maintainAspectRatio: false,
            scales: { x: { grid: { display: false }, border: { display: false } }, y: { beginAtZero: true, grid: { color: '#edf1ed' }, border: { display: false }, ticks: { precision: 0 } } },
            plugins: { legend: { position: 'bottom' } }
        }
    });

    const barangayChart = new Chart(document.getElementById('barangayChart').getContext('2d'), {
        type: 'bar',
        data: {
            labels: barangayCategoryData.week.labels,
            datasets: [{ label: 'Avg reports', data: totalsForRange('week'), backgroundColor: barangayCategoryData.week.labels.map((_, i) => i === 0 ? '#dc3545' : '#4d84a5'), borderRadius: 5, borderSkipped: false }]
        },
        options: {
            indexAxis: 'y', responsive: true, maintainAspectRatio: false,
            plugins: { legend: { display: false } },
            scales: { x: { beginAtZero: true, grid: { color: '#edf1ed' }, border: { display: false }, ticks: { precision: 0 } }, y: { grid: { display: false }, border: { display: false } } }
        }
    });

    let currentRange = 'week';
    let currentCategory = 'all';

    function updateBarangayChart() {
        const src = barangayCategoryData[currentRange];
        const labels = src.labels;
        const values = currentCategory === 'all' ? totalsForRange(currentRange) : src.categories[currentCategory];
        const order = labels.map((label, i) => ({ label, value: values[i] })).sort((a, b) => b.value - a.value);

        barangayChart.data.labels = order.map(o => o.label);
        barangayChart.data.datasets[0].data = order.map(o => o.value);
        barangayChart.data.datasets[0].backgroundColor = order.map((_, i) => i === 0 ? '#dc3545' : '#4d84a5');
        barangayChart.update();

        const top = order[0];
        const totalCityWide = order.reduce((sum, o) => sum + o.value, 0);
        document.getElementById('trendTopBarangay').innerText = 'Brgy. ' + top.label;
        document.getElementById('trendTopBarangayCount').innerText = top.value + ' avg reports';

        if (currentCategory === 'all') {
            const catsForTop = Object.entries(src.categories).map(([name, arr]) => ({ name, count: arr[labels.indexOf(top.label)] })).sort((a, b) => b.count - a.count)[0];
            document.getElementById('barangayCallout').innerHTML = '<strong>Brgy. ' + top.label + '</strong> has the most reports this ' + currentRange + ' — mostly <strong>' + catsForTop.name.toLowerCase() + '</strong> (' + catsForTop.count + ' of ' + top.value + ' issues there).';
        } else {
            document.getElementById('barangayCallout').innerHTML = 'For <strong>' + currentCategory.toLowerCase() + '</strong>, <strong>Brgy. ' + top.label + '</strong> has the most reports this ' + currentRange + ' (' + top.value + ' of ' + totalCityWide + ' citywide).';
        }
    }

    function applyRange(range) {
        currentRange = range;
        const t = trendData[range];
        const avgReported = avg(t.reported);
        const avgResolved = avg(t.resolved);
        const rate = Math.round((avgResolved / avgReported) * 100);
        const prevRate = t.prevAvgReported ? Math.round((t.prevAvgResolved / t.prevAvgReported) * 100) : null;

        document.getElementById('trendAvgReported').innerText = avgReported;
        document.getElementById('trendAvgResolved').innerText = avgResolved;
        document.getElementById('trendAvgReportedLabel').innerText = t.unit;
        document.getElementById('trendAvgResolvedLabel').innerText = t.unit;
        document.getElementById('trendResolutionRate').innerText = rate + '%';
        document.getElementById('trendChartRangeLabel').innerText = t.rangeLabel;

        renderChangeBadge(document.getElementById('trendAvgReportedChange'), avgReported, t.prevAvgReported, true);
        renderChangeBadge(document.getElementById('trendAvgResolvedChange'), avgResolved, t.prevAvgResolved, true);
        renderChangeBadge(document.getElementById('trendResolutionRateChange'), rate, prevRate, true);

        trendChart.data.labels = t.labels;
        trendChart.data.datasets[0].data = t.reported;
        trendChart.data.datasets[1].data = t.resolved;
        trendChart.update();

        updateBarangayChart();
    }

    document.querySelectorAll('.range-toggle [data-range]').forEach((btn) => {
        btn.addEventListener('click', () => {
            document.querySelectorAll('.range-toggle [data-range]').forEach((b) => b.classList.remove('active'));
            btn.classList.add('active');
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