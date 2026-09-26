<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ADMIN DASHBOARD |  CivicPatrol Panabo City Hazard & Repair Tracker </title>

    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <!-- Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <style>
        :root {
            --sidebar-width: 250px;
            --brand-green: #10b981;
            --brand-green-hover: #059669;
            --brand-green-light: #ecfdf5;
            --brand-dark: #0f172a;
            --bg-light: #f8fafc;
            --border-color: #e2e8f0;
        }

        body {
            min-height: 100vh;
            background-color: var(--bg-light);
            font-family: system-ui, -apple-system, sans-serif;
            color: #0f172a;
        }

        /* Sidebar Navigation */
        .sidebar {
            width: var(--sidebar-width);
            height: 100vh;
            position: fixed;
            top: 0;
            left: 0;
            background-color: var(--brand-dark);
            border-right: 1px solid #1e293b;
            z-index: 1000;
        }

        .sidebar .nav-link {
            color: #94a3b8;
            padding: 0.75rem 1rem;
            border-radius: 8px;
            margin-bottom: 0.25rem;
            transition: all 0.2s ease;
            font-weight: 500;
        }

        .sidebar .nav-link:hover {
            color: #ffffff;
            background-color: rgba(255, 255, 255, 0.05);
        }

        .sidebar .nav-link.active {
            color: #ffffff;
            background-color: var(--brand-green);
        }

        .main-wrapper {
            margin-left: var(--sidebar-width);
            padding: 2rem;
        }

        /* Verification Cards Styling */
        .verification-card {
            background: #ffffff;
            border: 1px solid var(--border-color);
            border-radius: 12px;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.02);
        }

        .badge-green-subtle {
            background-color: var(--brand-green-light);
            color: #047857;
            border: 1px solid rgba(16, 185, 129, 0.25);
        }

        .badge-dark-subtle {
            background-color: #f1f5f9;
            color: #334155;
            border: 1px solid var(--border-color);
        }

        .thumb-container {
            position: relative;
            width: 110px;
            height: 110px;
            border-radius: 8px;
            overflow: hidden;
            cursor: pointer;
            flex-shrink: 0;
        }

        .thumb-container img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .thumb-overlay {
            position: absolute;
            inset: 0;
            background: rgba(15, 23, 42, 0.6);
            color: #ffffff;
            display: flex;
            align-items: center;
            justify-content: center;
            opacity: 0;
            transition: opacity 0.2s ease;
        }

        .thumb-container:hover .thumb-overlay {
            opacity: 1;
        }

        /* Category Indicator Cards */
        .category-card {
            border: 1px solid var(--border-color);
            border-radius: 10px;
            background-color: #ffffff;
            padding: 0.85rem 1rem;
            display: flex;
            align-items: center;
            gap: 0.75rem;
        }

        .category-card i {
            font-size: 1.25rem;
            color: var(--brand-green-hover);
            background-color: var(--brand-green-light);
            padding: 0.4rem 0.6rem;
            border-radius: 8px;
        }

        /* Dashboard Stat Cards */
        .stat-card {
            border: 1px solid var(--border-color);
            border-radius: 12px;
            background: #ffffff;
        }

        .icon-box {
            width: 44px;
            height: 44px;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .btn-brand {
            background-color: var(--brand-green);
            color: #ffffff;
            border: none;
            font-weight: 600;
        }

        .btn-brand:hover {
            background-color: var(--brand-green-hover);
            color: #ffffff;
        }

        @media (max-width: 991.98px) {
            .sidebar { width: 100%; height: auto; position: relative; }
            .main-wrapper { margin-left: 0; padding: 1rem; }
        }

        /* Polished CivicPatrol operations dashboard system */
        :root {
            --sidebar-width: 258px;
            --brand-green: #16804a;
            --brand-green-hover: #11663a;
            --brand-green-light: #eaf5ed;
            --brand-dark: #12231b;
            --bg-light: #f3f6f3;
            --border-color: #e2e9e2;
        }
        body { color: #1b2a21; background: var(--bg-light); -webkit-font-smoothing: antialiased; }
        a, button, .thumb-container { -webkit-tap-highlight-color: transparent; }
        a:focus-visible, button:focus-visible, .thumb-container:focus-visible { outline: 3px solid rgba(22,128,74,.42); outline-offset: 3px; }

        .sidebar {
            display: flex;
            flex-direction: column;
            padding: 1.25rem !important;
            background: linear-gradient(180deg, #12231b 0%, #142a20 100%);
            border-right: 1px solid rgba(255,255,255,.07);
            box-shadow: 10px 0 30px rgba(12, 29, 19, .055);
        }
        .sidebar > .d-flex:first-child { min-height: 42px; margin-bottom: 2rem !important; }
        .sidebar .text-success { color: #b8e986 !important; }
        .sidebar .nav-link {
            display: flex;
            align-items: center;
            min-height: 45px;
            margin-bottom: .35rem;
            padding: .72rem .85rem;
            border: 1px solid transparent;
            border-radius: 10px;
            font-size: .87rem;
        }
        .sidebar .nav-link i { width: 20px; font-size: 1rem; }
        .sidebar .nav-link.active { color: #f5fff6; background: rgba(22,128,74,.24); border-color: rgba(140,220,163,.18); box-shadow: inset 3px 0 #81d29b; }
        .sidebar .nav-link:hover:not(.active) { color: #fff; background: rgba(255,255,255,.07); }
        .sidebar .border-top { border-color: rgba(255,255,255,.12) !important; }
        .sidebar .btn-outline-success { color: #c4edce; border-color: rgba(169,226,184,.45); border-radius: 9px; }
        .sidebar .btn-outline-success:hover { color: #10251a; background: #b8e986; border-color: #b8e986; }

        .main-wrapper { max-width: 1800px; min-height: 100vh; margin-left: var(--sidebar-width); padding: clamp(1.25rem, 2.4vw, 2.4rem); }
        .main-wrapper > header { gap: 1.25rem; padding-bottom: 1.35rem; border-bottom: 1px solid #e2e9e2; }
        .main-wrapper > header h4 { color: #1a2c20 !important; font-size: clamp(1.2rem, 1.8vw, 1.55rem); letter-spacing: -.03em; }
        .main-wrapper > header p { margin-top: .35rem !important; color: #768278 !important; }
        .main-wrapper > header .btn { min-height: 39px; border-radius: 9px !important; }
        .btn-brand { background: #16804a; border-radius: 9px; box-shadow: 0 4px 10px rgba(22,128,74,.12); }
        .btn-brand:hover { background: #11663a; box-shadow: 0 7px 16px rgba(22,128,74,.2); }

        .main-wrapper section { scroll-margin-top: 1.2rem; }
        .main-wrapper section > h6, .main-wrapper section > .d-flex h6 { color: #758178 !important; letter-spacing: .08em; }
        .stat-card, .verification-card, .category-card {
            border: 1px solid #e1e9e1;
            border-radius: 14px;
            background: #fff;
            box-shadow: 0 7px 22px rgba(20,48,29,.045);
        }
        .stat-card { padding: 1.1rem !important; }
        .stat-card h6 { color: #34453a; letter-spacing: -.015em; }
        .stat-card > .d-flex > div > span { font-size: .68rem; letter-spacing: .075em; }
        .stat-card h3 { font-size: 1.8rem; letter-spacing: -.04em; }
        .icon-box { width: 46px; height: 46px; border-radius: 12px; }
        #analytics .stat-card { transition: transform .22s ease, box-shadow .22s ease; }
        #analytics .row:first-of-type .stat-card:hover { transform: translateY(-3px); box-shadow: 0 13px 28px rgba(20,48,29,.085); }
        #analytics .stat-card > div[style*="min-height"] { height: clamp(220px, 27vw, 330px); min-height: 0 !important; }
        #analytics .row.g-3 > .col-lg-8 .stat-card > div[style*="min-height"] { height: clamp(230px, 29vw, 340px); }

        #reports .stat-card { padding: .35rem !important; overflow: hidden; }
        #reports table { --bs-table-hover-bg: #f5faf5; }
        #reports .table { min-width: 790px; }
        #reports .table thead th { padding: .85rem .75rem; color: #728077; background: #f5f8f5; border-bottom-color: #e6ece6; font-size: .68rem; letter-spacing: .07em; white-space: nowrap; }
        #reports .table tbody td { padding: .85rem .75rem; color: #405046; border-color: #eef2ee; }
        #reports .table tbody tr:last-child td { border-bottom: 0; }
        #reports .table tbody td:first-child { color: #24362a; white-space: nowrap; }
        #reports .badge { padding: .38rem .55rem; font-weight: 650; }
        #reports .btn { white-space: nowrap; }

        .verification-card { height: 100%; padding: 1.15rem !important; transition: transform .22s ease, box-shadow .22s ease; }
        .verification-card:hover { transform: translateY(-2px); box-shadow: 0 14px 30px rgba(20,48,29,.09); }
        .verification-card h6 { color: #25362b !important; line-height: 1.4; }
        .verification-card .thumb-container { width: 118px; height: 118px; border-radius: 12px; box-shadow: 0 5px 14px rgba(0,0,0,.12); }
        .thumb-overlay { background: rgba(18,35,27,.72); }
        .verification-card .badge { padding: .38rem .56rem; font-weight: 650; }
        .verification-card .btn { min-height: 39px; border-radius: 8px; font-weight: 650; }
        .category-card { min-height: 76px; padding: .75rem !important; gap: .65rem; transition: transform .2s ease, box-shadow .2s ease; }
        .category-card:hover { transform: translateY(-2px); box-shadow: 0 9px 20px rgba(20,48,29,.08); }
        .category-card i { flex: 0 0 39px; width: 39px; height: 39px; display: grid; place-items: center; padding: 0; border-radius: 11px; font-size: 1.05rem; }
        .category-card > div { min-width: 0; }
        .category-card span { color: #2c3d31 !important; }

        .modal-content { overflow: hidden; border-radius: 16px; }
        .modal-header { padding: 1.2rem 1.25rem .3rem; }
        .modal-body { padding: 1.25rem; }
        .modal-footer { padding: .8rem 1.25rem 1.1rem; }
        .modal .form-control, .modal .form-select { min-height: 43px; border-color: #d9e3da; border-radius: 9px; }
        .modal textarea.form-control { min-height: auto; }
        .modal .btn { border-radius: 9px !important; }

        @media (max-width: 991.98px) {
            .sidebar { width: 100%; height: auto; position: relative; padding: .8rem 1rem !important; }
            .sidebar > .d-flex:first-child { margin-bottom: .6rem !important; }
            .sidebar .nav { display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: .45rem; }
            .sidebar .nav-link { justify-content: center; margin: 0; padding: .62rem .5rem; font-size: .8rem; }
            .sidebar .nav-link i { width: auto; }
            .sidebar .border-top { display: flex; align-items: center; justify-content: space-between; gap: 1rem; margin-top: .75rem !important; padding-top: .75rem !important; }
            .sidebar .border-top .d-flex { margin: 0 !important; }
            .sidebar .border-top .btn { width: auto !important; min-width: 110px; margin: 0 !important; }
            .main-wrapper { margin-left: 0; padding: 1.2rem; }
        }
        @media (max-width: 767.98px) {
            .main-wrapper > header { align-items: flex-start !important; flex-direction: column; }
            .main-wrapper > header > .d-flex { width: 100%; }
            .main-wrapper > header > .d-flex .btn { flex: 1; }
            #verification > .d-flex { align-items: flex-start !important; gap: .75rem; }
            .verification-card .d-flex.gap-3.align-items-center { align-items: flex-start !important; }
            .verification-card .thumb-container { width: 96px; height: 96px; }
        }
        @media (max-width: 575.98px) {
            .main-wrapper { padding: .9rem; }
            .sidebar { padding: .75rem !important; }
            .sidebar .nav { grid-template-columns: 1fr; }
            .sidebar .nav-link { justify-content: flex-start; min-height: 39px; }
            .sidebar .border-top { align-items: flex-start; flex-direction: column; }
            .sidebar .border-top .btn { width: 100% !important; }
            .main-wrapper > header h4 { font-size: 1.2rem; }
            #verification > .d-flex { flex-direction: column; }
            .verification-card .thumb-container { width: 82px; height: 82px; }
            .verification-card .d-flex.gap-3.align-items-center { gap: .7rem !important; }
            .verification-card .badge-dark-subtle { font-size: .65rem; }
            .category-card { min-height: 68px; }
        }
        /* Subtle entrance and interaction polish; no content or behavior changes. */
        @keyframes dashboardSlideIn {
            from { opacity: 0; transform: translate3d(0, 14px, 0); }
            to { opacity: 1; transform: translate3d(0, 0, 0); }
        }
        @keyframes sidebarSlideIn {
            from { opacity: 0; transform: translate3d(-12px, 0, 0); }
            to { opacity: 1; transform: translate3d(0, 0, 0); }
        }
        .sidebar { animation: sidebarSlideIn .45s cubic-bezier(.2, .7, .25, 1) both; }
        .main-wrapper > header {
            animation: dashboardSlideIn .48s cubic-bezier(.2, .7, .25, 1) .05s both;
        }
        .main-wrapper > section {
            animation: dashboardSlideIn .5s cubic-bezier(.2, .7, .25, 1) both;
        }
        .main-wrapper > section:nth-of-type(1) { animation-delay: .12s; }
        .main-wrapper > section:nth-of-type(2) { animation-delay: .2s; }
        .main-wrapper > section:nth-of-type(3) { animation-delay: .28s; }
        .main-wrapper > section:nth-of-type(4) { animation-delay: .36s; }

        .main-wrapper .stat-card,
        .main-wrapper .verification-card,
        .main-wrapper .category-card {
            transition: transform .22s ease, box-shadow .22s ease, border-color .22s ease;
        }
        .main-wrapper .stat-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 12px 28px rgba(20, 48, 29, .08);
        }
        .main-wrapper .category-card:hover {
            border-color: rgba(22, 128, 74, .24);
        }
        .sidebar .nav-link,
        .btn,
        .form-control,
        .form-select,
        .thumb-container,
        .table tbody tr {
            transition: color .2s ease, background-color .2s ease, border-color .2s ease,
                        box-shadow .2s ease, transform .2s ease;
        }
        .thumb-container img {
            transition: transform .28s ease;
        }
        .thumb-container:hover img,
        .thumb-container:focus-visible img {
            transform: scale(1.035);
        }
        .main-wrapper section { scroll-margin-top: 1rem; }

        @media (prefers-reduced-motion: reduce) {
            *, *::before, *::after { animation: none !important; transition: none !important; scroll-behavior: auto !important; }
            .sidebar,
            .main-wrapper > header,
            .main-wrapper > section { opacity: 1 !important; transform: none !important; }
        }
    </style>
</head>
<body>

    <!-- SIDEBAR NAVIGATION -->
    <aside class="sidebar p-3 d-flex flex-column">
        <div class="d-flex align-items-center mb-4 px-2">
           <a class="navbar-brand d-flex align-items-center me-4 text-white fw-bold text-decoration-none" href="{{ url('/') }}" aria-label="CivicPatrol home">
            <span class="brand-mark rounded-3 me-2 d-inline-flex align-items-center justify-content-center" style="background-color: #a3e635; color: #0d2319; width: 38px; height: 38px;">
                <i class="bi bi-shield-check fs-5"></i>
            </span>
            <span class="brand-word tracking-wide" style="font-size: 1.25rem;">
                CIVIC<span style="color: #a3e635;">PATROL</span>
            </span>
        </a>
        </div>

        <ul class="nav nav-pills flex-column mb-auto">
            <li class="nav-item">
                <a href="#analytics" class="nav-link active">
                    <i class="bi bi-speedometer2 me-2"></i> Performance
                </a>
            </li>
            <li class="nav-item">
                <a href="#reports" class="nav-link">
                    <i class="bi bi-exclamation-triangle-fill me-2"></i> Citizen Stream
                </a>
            </li>
            <li class="nav-item">
                <a href="#verification" class="nav-link">
                    <i class="bi bi-patch-check-fill me-2"></i> Verification Queue
                </a>
            </li>
        </ul>

        <!-- SIDEBAR FOOTER & LOGOUT -->
        <div class="border-top border-secondary border-opacity-25 pt-3 mt-auto">
            <div class="d-flex align-items-center text-white px-2 mb-2">
                <i class="bi bi-person-circle fs-4 me-2 text-secondary"></i>
                <div class="lh-1">
                    <strong class="d-block small">Control Center Admin</strong>
                    <small class="text-secondary" style="font-size: 0.75rem;">admin@civicpatrol.gov</small>
                </div>
            </div>
            <a href="{{ url ('/portal') }}" class="btn btn-outline-success btn-sm w-100 mt-2 fw-semibold">
                <i class="bi bi-box-arrow-right me-1"></i> Log Out
            </a>
        </div>
    </aside>

    <!-- MAIN DASHBOARD CONTENT -->
    <div class="main-wrapper">
        
        <!-- HEADER WITH TOP-RIGHT LOGOUT -->
        <header class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h4 class="fw-bold text-dark mb-0">Civic Operations Control Center</h4>
                <p class="text-muted small mb-0">Review field work proofs, dispatch crews, and clear incident reports.</p>
            </div>
            <div class="d-flex align-items-center gap-2">
                <button class="btn btn-outline-secondary btn-sm rounded-pill px-3 fw-semibold">
                    <i class="bi bi-arrow-clockwise me-1"></i> Refresh
                </button>
                <button class="btn btn-brand btn-sm rounded-pill px-3 fw-semibold">
                    <i class="bi bi-plus-lg me-1"></i> New Incident
                </button>
            </div>
        </header>

        <!-- 1. SYSTEM ANALYTICS SECTION -->
        <section id="analytics" class="mb-5">
            <h6 class="fw-bold text-muted text-uppercase small mb-3">System Performance</h6>
            
            <div class="row g-3 mb-4">
                <div class="col-12 col-sm-6 col-xl-3">
                    <div class="stat-card p-3">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <span class="text-uppercase text-muted fw-bold small">Total Incidents</span>
                                <h3 class="fw-bold mb-0 mt-1 text-dark">342</h3>
                            </div>
                            <div class="icon-box bg-light text-dark">
                                <i class="bi bi-file-earmark-text fs-5"></i>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-12 col-sm-6 col-xl-3">
                    <div class="stat-card p-3">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <span class="text-uppercase text-muted fw-bold small">Pending Dispatch</span>
                                <h3 class="fw-bold mb-0 mt-1 text-dark">28</h3>
                            </div>
                            <div class="icon-box bg-light text-dark">
                                <i class="bi bi-hourglass-split fs-5"></i>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-12 col-sm-6 col-xl-3">
                    <div class="stat-card p-3">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <span class="text-uppercase text-muted fw-bold small">Resolved Today</span>
                                <h3 class="fw-bold mb-0 mt-1 text-success">14</h3>
                            </div>
                            <div class="icon-box bg-success bg-opacity-10 text-success">
                                <i class="bi bi-check-circle fs-5"></i>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-12 col-sm-6 col-xl-3">
                    <div class="stat-card p-3">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <span class="text-uppercase text-muted fw-bold small">Avg Response Time</span>
                                <h3 class="fw-bold mb-0 mt-1 text-dark">4.2h</h3>
                            </div>
                            <div class="icon-box bg-light text-dark">
                                <i class="bi bi-clock-history fs-5"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row g-3">
                <div class="col-lg-8">
                    <div class="stat-card p-3 h-100">
                        <h6 class="fw-bold mb-3">Incident Reports Breakdown</h6>
                        <div style="min-height: 220px;">
                            <canvas id="categoryChart"></canvas>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4">
                    <div class="stat-card p-3 h-100">
                        <h6 class="fw-bold mb-3">Resolution Status</h6>
                        <div style="min-height: 220px;" class="d-flex align-items-center justify-content-center">
                            <canvas id="statusChart"></canvas>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- 2. RECENT CITIZEN REPORTS STREAM -->
        <section id="reports" class="mb-5">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h6 class="fw-bold text-muted text-uppercase small mb-0">Incoming Citizen Hazard Stream</h6>
            </div>

            <div class="stat-card p-3">
                <div class="table-responsive">
                    <table class="table align-middle table-hover mb-0">
                        <thead class="table-light small text-uppercase">
                            <tr>
                                <th>Incident ID</th>
                                <th>Category Field</th>
                                <th>Location</th>
                                <th>Assigned Unit</th>
                                <th>Status</th>
                                <th class="text-end">Action</th>
                            </tr>
                        </thead>
                        <tbody class="small">
                            <tr>
                                <td class="fw-bold">#CVC-2026-901</td>
                                <td><span class="badge bg-light text-dark border">Streetlight</span></td>
                                <td>Brgy. Poblacion (Market Zone)</td>
                                <td><i class="bi bi-person-badge me-1 text-success"></i> Electrical Crew A</td>
                                <td><span class="badge bg-success bg-opacity-10 text-success border border-success border-opacity-25">In Progress</span></td>
                                <td class="text-end">
                                    <button class="btn btn-sm btn-brand rounded-pill px-3" onclick="openDispatchModal('#CP-2026-901', 'Streetlight', 'Brgy. Poblacion (Market Zone)', 'Electrical Crew A')">
                                        Dispatch
                                    </button>
                                </td>
                            </tr>
                            <tr>
                                <td class="fw-bold">#CVC-2026-904</td>
                                <td><span class="badge bg-light text-dark border">Drainage / Flood</span></td>
                                <td>Brgy. San Francisco (Highway)</td>
                                <td><span class="text-muted">Unassigned</span></td>
                                <td><span class="badge bg-light text-dark border">Pending</span></td>
                                <td class="text-end">
                                    <button class="btn btn-sm btn-brand rounded-pill px-3" onclick="openDispatchModal('#CP-2026-904', 'Drainage / Flood', 'Brgy. San Francisco (Highway)', '')">
                                        Dispatch
                                    </button>
                                </td>
                            </tr>
                            <tr>
                                <td class="fw-bold">#CVC-2026-908</td>
                                <td><span class="badge bg-light text-dark border">Fallen Trees</span></td>
                                <td>Brgy. Gredu (Zone 3)</td>
                                <td><i class="bi bi-person-badge me-1 text-success"></i> Forestry Response Unit</td>
                                <td><span class="badge bg-success bg-opacity-10 text-success border border-success border-opacity-25">In Progress</span></td>
                                <td class="text-end">
                                    <button class="btn btn-sm btn-brand rounded-pill px-3" onclick="openDispatchModal('#CP-2026-908', 'Fallen Trees', 'Brgy. Gredu (Zone 3)', 'Forestry Response Unit')">
                                        Dispatch
                                    </button>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </section>

        <!-- 3. PHOTO PROOF VERIFICATION QUEUE SECTION -->
        <section id="verification" class="mb-5">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <div>
                    <h5 class="fw-bold text-dark mb-0 d-flex align-items-center gap-2">
                        <i class="bi bi-camera-fill text-success"></i> Photo Proof Verification Queue
                    </h5>
                    <small class="text-muted">High Priority — Review submitted field work photos to mark incidents as resolved.</small>
                </div>
                <span class="badge bg-danger rounded-pill px-3 py-2 fw-semibold">
                    <i class="bi bi-clock-history me-1"></i> 2 Pending Reviews
                </span>
            </div>

            <div class="row g-3">
                <!-- CARD 1 -->
                <div class="col-lg-6">
                    <div class="verification-card p-3">
                        <div class="d-flex justify-content-between align-items-start mb-2">
                            <div>
                                <div class="d-flex align-items-center gap-2 mb-1">
                                    <span class="badge bg-dark">#CVC-2026-880</span>
                                    <span class="badge badge-green-subtle"><i class="bi bi-hourglass-split me-1"></i>Review Needed</span>
                                </div>
                                <h6 class="fw-bold text-dark mb-1">Pothole Repair & Asphalt Resurfacing</h6>
                                <small class="text-muted"><i class="bi bi-geo-alt-fill text-danger me-1"></i>Brgy. Poblacion Main St.</small>
                            </div>
                        </div>

                        <hr class="my-2 border-secondary opacity-25">

                        <div class="d-flex gap-3 align-items-center my-3">
                            <div class="thumb-container" onclick="openPhotoModal('#CVC-2026-880', 'Pothole Repair & Asphalt Resurfacing', 'https://images.unsplash.com/photo-1515162816999-a0c47dc192f7?auto=format&fit=crop&w=800&q=80', 'Cold-mix asphalt patch applied and rolled. Road surface restored safely.')">
                                <img src="https://images.unsplash.com/photo-1515162816999-a0c47dc192f7?auto=format&fit=crop&w=800&q=80" alt="Proof Photo">
                                <div class="thumb-overlay">
                                    <span class="small fw-semibold"><i class="bi bi-arrows-angle-expand me-1"></i>Inspect</span>
                                </div>
                            </div>

                            <div class="flex-grow-1">
                                <span class="d-block text-uppercase text-muted fw-bold mb-1" style="font-size: 0.725rem; letter-spacing: 0.5px;">Technician Field Log</span>
                                <div class="p-2 rounded bg-light border mb-2 text-dark" style="font-size: 0.875rem;">
                                    "Cold-mix asphalt patch applied and rolled. Road surface restored safely."
                                </div>
                                <div class="d-flex align-items-center gap-2">
                                    <span class="badge badge-dark-subtle"><i class="bi bi-person-badge text-success me-1"></i>Public Works 01</span>
                                    <span class="badge badge-dark-subtle"><i class="bi bi-clock me-1"></i>Today, 10:15 AM</span>
                                </div>
                            </div>
                        </div>

                        <div class="row g-2 pt-1">
                            <div class="col-9">
                                <button class="btn btn-brand btn-sm w-100 py-2">
                                    <i class="bi bi-check-circle-fill me-1"></i> Approve Photo & Close Ticket
                                </button>
                            </div>
                            <div class="col-3">
                                <button class="btn btn-outline-danger btn-sm w-100 py-2">
                                    <i class="bi bi-x-circle me-1"></i> Reject
                                </button>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- CARD 2 -->
                <div class="col-lg-6">
                    <div class="verification-card p-3">
                        <div class="d-flex justify-content-between align-items-start mb-2">
                            <div>
                                <div class="d-flex align-items-center gap-2 mb-1">
                                    <span class="badge bg-dark">#CVC-2026-884</span>
                                    <span class="badge badge-green-subtle"><i class="bi bi-hourglass-split me-1"></i>Review Needed</span>
                                </div>
                                <h6 class="fw-bold text-dark mb-1">Streetlight Wiring Repair (Pole P-402)</h6>
                                <small class="text-muted"><i class="bi bi-geo-alt-fill text-danger me-1"></i>Brgy. San Francisco</small>
                            </div>
                        </div>

                        <hr class="my-2 border-secondary opacity-25">

                        <div class="d-flex gap-3 align-items-center my-3">
                            <div class="thumb-container" onclick="openPhotoModal('#CVC-2026-884', 'Streetlight Wiring Repair (Pole P-402)', 'https://images.unsplash.com/photo-1509391365360-2e959784a276?auto=format&fit=crop&w=800&q=80', 'Replaced blown transformer module and re-secured exposed power lines.')">
                                <img src="https://images.unsplash.com/photo-1509391365360-2e959784a276?auto=format&fit=crop&w=800&q=80" alt="Proof Photo">
                                <div class="thumb-overlay">
                                    <span class="small fw-semibold"><i class="bi bi-arrows-angle-expand me-1"></i>Inspect</span>
                                </div>
                            </div>

                            <div class="flex-grow-1">
                                <span class="d-block text-uppercase text-muted fw-bold mb-1" style="font-size: 0.725rem; letter-spacing: 0.5px;">Technician Field Log</span>
                                <div class="p-2 rounded bg-light border mb-2 text-dark" style="font-size: 0.875rem;">
                                    "Replaced blown transformer module and re-secured exposed power lines."
                                </div>
                                <div class="d-flex align-items-center gap-2">
                                    <span class="badge badge-dark-subtle"><i class="bi bi-person-badge text-success me-1"></i>Electrical Unit 03</span>
                                    <span class="badge badge-dark-subtle"><i class="bi bi-clock me-1"></i>Today, 09:30 AM</span>
                                </div>
                            </div>
                        </div>

                        <div class="row g-2 pt-1">
                            <div class="col-9">
                                <button class="btn btn-brand btn-sm w-100 py-2">
                                    <i class="bi bi-check-circle-fill me-1"></i> Approve Photo & Close Ticket
                                </button>
                            </div>
                            <div class="col-3">
                                <button class="btn btn-outline-danger btn-sm w-100 py-2">
                                    <i class="bi bi-x-circle me-1"></i> Reject
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- 4. CATEGORIES HIGHLIGHT OVERVIEW -->
        <section class="mb-5">
            <h6 class="fw-bold text-muted text-uppercase small mb-3">Incident Categories Overview</h6>
            <div class="row g-2">
                <div class="col-6 col-md-4 col-xl-2">
                    <div class="category-card">
                        <i class="bi bi-lightbulb"></i>
                        <div>
                            <span class="d-block fw-bold text-dark mb-0 small">Streetlights</span>
                            <small class="text-muted" style="font-size: 0.75rem;">42 Active</small>
                        </div>
                    </div>
                </div>
                <div class="col-6 col-md-4 col-xl-2">
                    <div class="category-card">
                        <i class="bi bi-water"></i>
                        <div>
                            <span class="d-block fw-bold text-dark mb-0 small">Drainage</span>
                            <small class="text-muted" style="font-size: 0.75rem;">18 Active</small>
                        </div>
                    </div>
                </div>
                <div class="col-6 col-md-4 col-xl-2">
                    <div class="category-card">
                        <i class="bi bi-sign-stop text-success"></i>
                        <div>
                            <span class="d-block fw-bold text-dark mb-0 small">Road Damage</span>
                            <small class="text-muted" style="font-size: 0.75rem;">31 Active</small>
                        </div>
                    </div>
                </div>
                <div class="col-6 col-md-4 col-xl-2">
                    <div class="category-card">
                        <i class="bi bi-tree"></i>
                        <div>
                            <span class="d-block fw-bold text-dark mb-0 small">Fallen Trees</span>
                            <small class="text-muted" style="font-size: 0.75rem;">7 Active</small>
                        </div>
                    </div>
                </div>
                <div class="col-6 col-md-4 col-xl-2">
                    <div class="category-card">
                        <i class="bi bi-trash"></i>
                        <div>
                            <span class="d-block fw-bold text-dark mb-0 small">Manmade</span>
                            <small class="text-muted" style="font-size: 0.75rem;">12 Active</small>
                        </div>
                    </div>
                </div>
                <div class="col-6 col-md-4 col-xl-2">
                    <div class="category-card">
                        <i class="bi bi-exclamation-circle"></i>
                        <div>
                            <span class="d-block fw-bold text-dark mb-0 small">Other Hazards</span>
                            <small class="text-muted" style="font-size: 0.75rem;">10 Active</small>
                        </div>
                    </div>
                </div>
            </div>
        </section>

    </div>

    <!-- DISPATCH MODAL -->
    <div class="modal fade" id="dispatchModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 shadow">
                <div class="modal-header border-0 pb-0">
                    <div>
                        <span class="badge bg-dark text-white" id="dispatchTicketId">#CP-2026-000</span>
                        <h6 class="modal-title fw-bold text-dark mt-1">Dispatch Technician</h6>
                    </div>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body p-4">
                    <div class="mb-3">
                        <label class="form-label small text-muted fw-bold mb-1">Issue Category Field</label>
                        <input type="text" class="form-control bg-light" id="dispatchCategory" readonly>
                    </div>

                    <div class="mb-3">
                        <label class="form-label small text-muted fw-bold mb-1">Incident Location</label>
                        <input type="text" class="form-control bg-light" id="dispatchLocation" readonly>
                    </div>

                    <div class="mb-3">
                        <label for="technicianSelect" class="form-label small text-muted fw-bold mb-1">Available Technician Teams</label>
                        <select class="form-select fw-semibold" id="technicianSelect"></select>
                    </div>

                    <div class="mb-3">
                        <label for="dispatchNotes" class="form-label small text-muted fw-bold mb-1">Dispatch Instructions</label>
                        <textarea class="form-control" id="dispatchNotes" rows="3" placeholder="Add specific details or field notes..."></textarea>
                    </div>

                    <div class="d-flex justify-content-end gap-2 pt-2">
                        <button type="button" class="btn btn-secondary btn-sm rounded-pill px-3" data-bs-dismiss="modal">Close</button>
                        <button type="button" class="btn btn-brand btn-sm rounded-pill px-4" data-bs-dismiss="modal">Dispatch</button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- CLEAN PHOTO INSPECTION MODAL -->
    <div class="modal fade" id="photoModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 shadow">
                <div class="modal-header border-0 pb-0">
                    <div>
                        <span class="badge bg-dark" id="modalIncidentId">#CP-2026-000</span>
                        <h6 class="modal-title fw-bold text-dark mt-1" id="modalIncidentTitle">Proof Photo Inspection</h6>
                    </div>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body p-3">
                    <img id="modalImage" src="" class="img-fluid rounded mb-3 border" style="max-height: 380px; width: 100%; object-fit: cover;" alt="Field Proof Photo">
                    
                    <div class="bg-light p-3 rounded border">
                        <p class="small text-dark mb-0" id="modalFieldNote">No additional notes.</p>
                    </div>
                </div>
                <div class="modal-footer border-0 pt-0">
                    <button type="button" class="btn btn-outline-danger btn-sm rounded-pill me-auto px-3">Reject Photo</button>
                    <button type="button" class="btn btn-brand btn-sm rounded-pill px-4" data-bs-dismiss="modal">Approve & Close Ticket</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Bootstrap 5 JavaScript Bundle -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    <!-- Modal & Analytics JavaScript -->
    <script>
        const technicianMapping = {
            'Streetlight': ['Electrical Crew A (Available)', 'Electrical Unit 02 (On Call)'],
            'Drainage / Flood': ['Public Works Crew 2 (Available)', 'Drainage Maintenance Alpha (Available)'],
            'Road Damage': ['Road Repair Crew 1 (Available)', 'Asphalt Operations Unit (Available)'],
            'Fallen Trees': ['Forestry Response Unit (Available)', 'Parks Emergency Unit (Available)']
        };

        const defaultTechnicians = ['General Rapid Response Unit (Available)', 'Field Support Unit 1 (Available)'];

        function openDispatchModal(id, category, location, currentAssigned) {
            document.getElementById('dispatchTicketId').innerText = id;
            document.getElementById('dispatchCategory').value = category;
            document.getElementById('dispatchLocation').value = location;

            const selectEl = document.getElementById('technicianSelect');
            selectEl.innerHTML = '';

            const availableTechs = technicianMapping[category] || defaultTechnicians;
            availableTechs.forEach(tech => {
                const option = document.createElement('option');
                option.value = tech;
                option.text = tech;
                if (currentAssigned && tech.includes(currentAssigned)) option.selected = true;
                selectEl.appendChild(option);
            });

            const dispatchModal = new bootstrap.Modal(document.getElementById('dispatchModal'));
            dispatchModal.show();
        }

        function openPhotoModal(id, title, imageUrl, note) {
            document.getElementById('modalIncidentId').innerText = id;
            document.getElementById('modalIncidentTitle').innerText = title;
            document.getElementById('modalImage').src = imageUrl;
            document.getElementById('modalFieldNote').innerText = `"${note}"`;
            
            const photoModal = new bootstrap.Modal(document.getElementById('photoModal'));
            photoModal.show();
        }

        document.addEventListener('DOMContentLoaded', function() {
            document.querySelectorAll('.thumb-container').forEach((thumb) => {
                thumb.tabIndex = 0;
                thumb.setAttribute('role', 'button');
                thumb.setAttribute('aria-label', 'Inspect field proof photo');
                thumb.addEventListener('keydown', (event) => {
                    if (event.key === 'Enter' || event.key === ' ') {
                        event.preventDefault();
                        thumb.click();
                    }
                });
            });

            Chart.defaults.color = '#68786d';
            Chart.defaults.font.family = 'system-ui, -apple-system, "Segoe UI", sans-serif';
            Chart.defaults.plugins.legend.labels.usePointStyle = true;
            Chart.defaults.plugins.legend.labels.boxWidth = 9;

            const ctxCategory = document.getElementById('categoryChart').getContext('2d');
            new Chart(ctxCategory, {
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

            const ctxStatus = document.getElementById('statusChart').getContext('2d');
            new Chart(ctxStatus, {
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
        });
    </script>
</body>
</html>
