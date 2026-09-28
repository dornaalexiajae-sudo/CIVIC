@extends('layouts.admin', ['active' => 'performance'])

@section('title', 'Performance')
@section('page-title', 'Civic Operations Control Center')
@section('page-subtitle', 'Review field work proofs, dispatch crews, and clear incident reports.')

@section('head')
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
@endsection

@section('header-actions')
    <button type="button" class="btn btn-outline-secondary btn-sm rounded-pill px-3 fw-semibold" onclick="location.reload()">
        <i class="bi bi-arrow-clockwise me-1"></i> Refresh
    </button>
    <button type="button" class="btn btn-brand btn-sm rounded-pill px-3 fw-semibold" data-bs-toggle="modal" data-bs-target="#newIncidentModal">
        <i class="bi bi-plus-lg me-1"></i> New Incident
    </button>
@endsection

@section('content')
<section id="analytics" class="mb-5">
    <h6 class="fw-bold text-muted text-uppercase small mb-3">System Performance</h6>

    <div class="row g-3 mb-4">
        <div class="col-12 col-sm-6 col-xl-3">
            <div class="stat-card p-3">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <span class="text-uppercase text-muted fw-bold small">Total Incidents</span>
                        <h3 class="fw-bold mb-0 mt-1 text-dark">{{ $totalIncidents ?? 342 }}</h3>
                    </div>
                    <div class="icon-box bg-light text-dark"><i class="bi bi-file-earmark-text fs-5"></i></div>
                </div>
            </div>
        </div>
        <div class="col-12 col-sm-6 col-xl-3">
            <div class="stat-card p-3">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <span class="text-uppercase text-muted fw-bold small">Pending Dispatch</span>
                        <h3 class="fw-bold mb-0 mt-1 text-dark">{{ $pendingDispatch ?? 28 }}</h3>
                    </div>
                    <div class="icon-box bg-light text-dark"><i class="bi bi-hourglass-split fs-5"></i></div>
                </div>
            </div>
        </div>
        <div class="col-12 col-sm-6 col-xl-3">
            <div class="stat-card p-3">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <span class="text-uppercase text-muted fw-bold small">Resolved Today</span>
                        <h3 class="fw-bold mb-0 mt-1 text-success">{{ $resolvedToday ?? 14 }}</h3>
                    </div>
                    <div class="icon-box bg-success bg-opacity-10 text-success"><i class="bi bi-check-circle fs-5"></i></div>
                </div>
            </div>
        </div>
        <div class="col-12 col-sm-6 col-xl-3">
            <div class="stat-card p-3">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <span class="text-uppercase text-muted fw-bold small">Avg Response Time</span>
                        <h3 class="fw-bold mb-0 mt-1 text-dark">{{ $avgResponseTime ?? '4.2h' }}</h3>
                    </div>
                    <div class="icon-box bg-light text-dark"><i class="bi bi-clock-history fs-5"></i></div>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-3">
        <div class="col-lg-8">
            <div class="stat-card p-3 h-100">
                <h6 class="fw-bold mb-3">Incident Reports Breakdown</h6>
                <div style="min-height: 220px;"><canvas id="categoryChart"></canvas></div>
            </div>
        </div>
        <div class="col-lg-4">
            <div class="stat-card p-3 h-100">
                <h6 class="fw-bold mb-3">Resolution Status</h6>
                <div style="min-height: 220px;" class="d-flex align-items-center justify-content-center"><canvas id="statusChart"></canvas></div>
            </div>
        </div>
    </div>
</section>

<section class="mb-5">
    <h6 class="fw-bold text-muted text-uppercase small mb-3">Incident Categories Overview</h6>
    <div class="row g-2">
        <div class="col-6 col-md-4 col-xl-2">
            <div class="category-card">
                <i class="bi bi-lightbulb"></i>
                <div><span class="d-block fw-bold text-dark mb-0 small">Streetlights</span><small class="text-muted" style="font-size: 0.75rem;">42 Active</small></div>
            </div>
        </div>
        <div class="col-6 col-md-4 col-xl-2">
            <div class="category-card">
                <i class="bi bi-water"></i>
                <div><span class="d-block fw-bold text-dark mb-0 small">Drainage</span><small class="text-muted" style="font-size: 0.75rem;">18 Active</small></div>
            </div>
        </div>
        <div class="col-6 col-md-4 col-xl-2">
            <div class="category-card">
                <i class="bi bi-sign-stop text-success"></i>
                <div><span class="d-block fw-bold text-dark mb-0 small">Road Damage</span><small class="text-muted" style="font-size: 0.75rem;">31 Active</small></div>
            </div>
        </div>
        <div class="col-6 col-md-4 col-xl-2">
            <div class="category-card">
                <i class="bi bi-tree"></i>
                <div><span class="d-block fw-bold text-dark mb-0 small">Fallen Trees</span><small class="text-muted" style="font-size: 0.75rem;">7 Active</small></div>
            </div>
        </div>
        <div class="col-6 col-md-4 col-xl-2">
            <div class="category-card">
                <i class="bi bi-trash"></i>
                <div><span class="d-block fw-bold text-dark mb-0 small">Manmade</span><small class="text-muted" style="font-size: 0.75rem;">12 Active</small></div>
            </div>
        </div>
        <div class="col-6 col-md-4 col-xl-2">
            <div class="category-card">
                <i class="bi bi-exclamation-circle"></i>
                <div><span class="d-block fw-bold text-dark mb-0 small">Other Hazards</span><small class="text-muted" style="font-size: 0.75rem;">10 Active</small></div>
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

    new Chart(document.getElementById('categoryChart').getContext('2d'), {
        type: 'bar',
        data: {
            labels: ['Streetlights', 'Drainage', 'Damaged Roads', 'Fallen Trees', 'Manmade', 'Other'],
            datasets: [
                { label: 'Resolved', data: [42, 28, 35, 12, 19, 15], backgroundColor: '#16804a', borderRadius: 5, borderSkipped: false },
                { label: 'Active Issues', data: [8, 5, 12, 2, 4, 3], backgroundColor: '#e6ad43', borderRadius: 5, borderSkipped: false }
            ]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            scales: {
                x: { stacked: true, grid: { display: false }, border: { display: false } },
                y: { stacked: true, beginAtZero: true, grid: { color: '#edf1ed' }, border: { display: false }, ticks: { precision: 0 } }
            }
        }
    });

    new Chart(document.getElementById('statusChart').getContext('2d'), {
        type: 'doughnut',
        data: {
            labels: ['Resolved', 'In Progress', 'Pending Action'],
            datasets: [{
                data: [151, 41, 28],
                backgroundColor: ['#16804a', '#4d84a5', '#e6ad43'],
                borderColor: '#ffffff',
                borderWidth: 3,
                hoverOffset: 5
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            cutout: '70%',
            plugins: { legend: { position: 'bottom' } }
        }
    });
</script>
@endsection