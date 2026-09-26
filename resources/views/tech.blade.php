<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TECHNICIAN DASHBOARD |  CivicPatrol Panabo City Hazard & Repair Tracker </title>

    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">

    <!-- App CSS (Vite) -->
    @vite(['resources/css/app.css'])

    <style>
        :root {
            --cp-green: #198754;
            --cp-green-dark: #146c43;
            --cp-black: #111111;
            --cp-card-bg: #ffffff;
        }

        body {
            padding-top: 68px;
            background-color: #f4f6f8 !important;
            color: #212529;
        }

        /* Stat Boxes */
        .stat-box {
            background-color: var(--cp-card-bg);
            border: 1px solid #e3e8ec;
            border-radius: 0.5rem;
            padding: 0.75rem;
            text-align: center;
            box-shadow: 0 0.125rem 0.25rem rgba(0, 0, 0, 0.03);
        }

        /* Upload Area */
        .upload-area {
            border: 2px dashed var(--cp-green);
            background-color: #f8faf8;
            border-radius: 0.5rem;
        }

        /* Active Ticket Card Highlight */
        .active-ticket-card {
            border-left: 5px solid var(--cp-green) !important;
        }

        /* Custom Theme Overrides */
        .bg-theme-black {
            background-color: var(--cp-black) !important;
        }

        .text-theme-green {
            color: var(--cp-green) !important;
        }

        .btn-theme-green {
            background-color: var(--cp-green);
            color: #ffffff;
            border: none;
        }

        .btn-theme-green:hover {
            background-color: var(--cp-green-dark);
            color: #ffffff;
        }

        .btn-outline-theme-green {
            color: var(--cp-green);
            border-color: var(--cp-green);
        }

        .btn-outline-theme-green:hover {
            background-color: var(--cp-green);
            color: #ffffff;
        }

        .border-theme-green {
            border-color: var(--cp-green) !important;
        }

        /* Refined CivicPatrol field-operations visual system */
        :root {
            --cp-green: #16804a;
            --cp-green-dark: #11663a;
            --cp-green-light: #eaf5ed;
            --cp-black: #12231b;
            --cp-card-bg: #ffffff;
            --cp-bg: #f3f6f3;
            --cp-border: #e1e9e1;
        }
        body { color: #1b2a21; background: var(--cp-bg) !important; line-height: 1.55; -webkit-font-smoothing: antialiased; }
        a, button { -webkit-tap-highlight-color: transparent; }
        a:focus-visible, button:focus-visible, input:focus-visible, textarea:focus-visible, select:focus-visible {
            outline: 3px solid rgba(22,128,74,.4);
            outline-offset: 2px;
        }

        .navbar.bg-theme-black { min-height: 68px; background: rgba(18,35,27,.98) !important; box-shadow: 0 7px 24px rgba(0,0,0,.12); }
        .navbar-brand { letter-spacing: .035em; }
        .navbar-brand .badge { padding: .4rem .55rem; font-size: .62rem !important; letter-spacing: .08em; }
        .navbar .badge.bg-success-subtle { color: #1c6739 !important; background: #e6f4e9 !important; border-radius: 999px; }
        .navbar .btn-outline-light { width: 36px; height: 34px; display: grid; place-items: center; border-radius: 9px; }

        header.bg-theme-black {
            background: linear-gradient(115deg, #162b20, #1b3a2a) !important;
            border-top: 0 !important;
            box-shadow: 0 5px 18px rgba(18,35,27,.08) !important;
        }
        header .text-theme-green { color: #b8e986 !important; }
        header .text-white-50 { color: rgba(255,255,255,.72) !important; }
        header .small { line-height: 1.5; }
        header .text-theme-green:last-child { white-space: nowrap; }

        main.container-fluid { max-width: 1680px; margin-right: auto; margin-left: auto; padding-right: clamp(.75rem, 1.5vw, 1.5rem) !important; padding-left: clamp(.75rem, 1.5vw, 1.5rem) !important; }
        .stat-box {
            min-height: 80px;
            padding: .85rem .65rem;
            border: 1px solid var(--cp-border);
            border-radius: 13px;
            box-shadow: 0 6px 18px rgba(20,48,29,.045);
        }
        .stat-box span:first-child { font-size: .65rem !important; letter-spacing: .07em; }
        .stat-box .h4 { font-size: clamp(1.15rem, 2.5vw, 1.5rem); }
        .active-ticket-card, main > section.card, main > .card {
            overflow: hidden;
            border: 1px solid var(--cp-border) !important;
            border-radius: 15px;
            box-shadow: 0 10px 28px rgba(20,48,29,.055) !important;
        }
        .active-ticket-card { border-left: 4px solid var(--cp-green) !important; }
        .active-ticket-card .card-header { padding: 1.1rem 1.2rem !important; }
        .active-ticket-card .card-body { padding: 0 1.2rem 1.2rem !important; }
        .active-ticket-card h5 { font-size: 1.03rem; letter-spacing: -.015em; }
        .active-ticket-card .bg-light.border { background: #f7faf7 !important; border-color: #e4ebe4 !important; border-radius: 11px !important; }
        .active-ticket-card blockquote { line-height: 1.55; background: #fbfcfb !important; border-radius: 0 9px 9px 0 !important; }
        .active-ticket-card .badge { border-radius: 7px; }
        .active-ticket-card .btn, .card .btn { border-radius: 9px; }
        .btn-theme-green { color: #fff; background: var(--cp-green); font-weight: 700; transition: background .2s ease, transform .2s ease, box-shadow .2s ease; }
        .btn-theme-green:hover { color: #fff; background: var(--cp-green-dark); transform: translateY(-1px); box-shadow: 0 6px 14px rgba(22,128,74,.2); }
        .btn-outline-theme-green { border-width: 1px; font-weight: 700; }
        .form-control, .form-select { min-height: 43px; color: #25362b; border-color: #d9e3da; border-radius: 9px; box-shadow: none; }
        .form-control:focus, .form-select:focus { border-color: #58a876; box-shadow: 0 0 0 3px rgba(22,128,74,.1); }
        textarea.form-control { min-height: 82px; }
        .upload-area { background: #f8fbf8; border: 1.5px dashed #83b997; border-radius: 12px; }
        .upload-area .btn { min-height: 38px; }
        .form-check-input { cursor: pointer; }
        .form-check-input:checked { background-color: var(--cp-green); border-color: var(--cp-green); }
        .form-check-label { cursor: pointer; }
        form > .btn[type="submit"] { min-height: 52px; border-radius: 10px; letter-spacing: .025em; box-shadow: 0 7px 18px rgba(22,128,74,.16) !important; }

        main > section.card:not(.active-ticket-card) { border-color: #e2e9e2 !important; }
        main > section.card:not(.active-ticket-card) .card-header { padding: 1rem 1.15rem !important; }
        main > section.card:not(.active-ticket-card) .card-header h6 { letter-spacing: .025em; }
        .table-responsive { scrollbar-width: thin; }
        .table { min-width: 700px; }
        .table thead th { padding: .75rem .9rem; color: #77847a; background: #f6f9f6; border-bottom-color: #e6ece6; font-size: .68rem; letter-spacing: .07em; white-space: nowrap; }
        .table tbody td { padding: .78rem .9rem; color: #405046; border-color: #eef2ee; }
        .table tbody td:first-child { color: #293a2e; white-space: nowrap; }
        .table-hover tbody tr:hover { --bs-table-hover-bg: #f5faf5; }
        .table .badge { padding: .38rem .55rem; }

        .alert.bg-theme-black { background: linear-gradient(105deg, #14271e, #1b3a2a) !important; border-radius: 13px; }
        .alert.bg-theme-black .text-theme-green { color: #b8e986 !important; }
        footer.bg-theme-black { background: #10231a !important; }

        @media (max-width: 767.98px) {
            header .container-fluid > .d-flex { align-items: flex-start !important; }
            header .container-fluid > .d-flex > div:last-child { display: flex; flex-wrap: wrap; gap: .2rem .45rem; }
            .active-ticket-card .card-header { align-items: flex-start !important; flex-direction: column; }
            .active-ticket-card .card-header > .badge { align-self: flex-start; }
            .active-ticket-card .row.g-2 > div { padding-top: .2rem; padding-bottom: .2rem; }
            .upload-area .d-flex { flex-wrap: wrap; }
            .upload-area .btn { flex: 1 1 190px; }
        }
        @media (max-width: 575.98px) {
            body { padding-top: 64px; }
            .navbar { min-height: 64px; }
            .navbar .container-fluid { flex-wrap: nowrap; gap: .45rem; }
            .navbar-brand { min-width: 0; overflow: hidden; font-size: .82rem !important; text-overflow: ellipsis; white-space: nowrap; }
            .navbar-brand .badge { display: none; }
            .navbar .text-white-50.small { font-size: .67rem !important; white-space: nowrap; }
            header .container-fluid > .d-flex { font-size: .76rem !important; }
            header .text-theme-green:last-child { white-space: normal; }
            .stat-box { min-height: 73px; padding: .7rem .35rem; }
            .stat-box span:first-child { font-size: .58rem !important; letter-spacing: .03em; }
            .stat-box .h4 { font-size: 1.12rem; }
            .active-ticket-card .card-header, .active-ticket-card .card-body { padding-right: .9rem !important; padding-left: .9rem !important; }
            .active-ticket-card h5 { font-size: .95rem; }
            .active-ticket-card .card-header .badge { font-size: .72rem !important; }
            .upload-area .d-flex { flex-direction: column; }
            .upload-area .btn { width: 100%; flex-basis: auto; }
            .table { min-width: 650px; }
        }
        /* Light entrance and interaction polish; keep the existing layout and behavior. */
        @keyframes techDashboardEnter {
            from { opacity: 0; transform: translate3d(0, 12px, 0); }
            to { opacity: 1; transform: translate3d(0, 0, 0); }
        }
        @keyframes techNavEnter {
            from { opacity: 0; transform: translate3d(0, -8px, 0); }
            to { opacity: 1; transform: translate3d(0, 0, 0); }
        }
        .navbar { animation: techNavEnter .45s cubic-bezier(.2, .7, .25, 1) both; }
        body > header { animation: techDashboardEnter .45s cubic-bezier(.2, .7, .25, 1) .06s both; }
        main > section:first-of-type > div .stat-box {
            animation: techDashboardEnter .42s cubic-bezier(.2, .7, .25, 1) both;
        }
        main > section:first-of-type > div:nth-child(1) .stat-box { animation-delay: .1s; }
        main > section:first-of-type > div:nth-child(2) .stat-box { animation-delay: .16s; }
        main > section:first-of-type > div:nth-child(3) .stat-box { animation-delay: .22s; }
        main > section:first-of-type > div:nth-child(4) .stat-box { animation-delay: .28s; }
        main > section:nth-of-type(2),
        main > section:nth-of-type(3),
        main > section:nth-of-type(4) {
            animation: techDashboardEnter .48s cubic-bezier(.2, .7, .25, 1) both;
        }
        main > section:nth-of-type(2) { animation-delay: .18s; }
        main > section:nth-of-type(3) { animation-delay: .26s; }
        main > section:nth-of-type(4) { animation-delay: .34s; }
        main > .alert { animation: techDashboardEnter .48s cubic-bezier(.2, .7, .25, 1) .4s both; }
        body > footer { animation: techDashboardEnter .45s cubic-bezier(.2, .7, .25, 1) .42s both; }

        .stat-box,
        .active-ticket-card,
        main > section.card:not(.active-ticket-card),
        .upload-area {
            transition: transform .22s ease, box-shadow .22s ease, border-color .22s ease, background-color .22s ease;
        }
        .stat-box:hover {
            transform: translateY(-2px);
            border-color: rgba(22, 128, 74, .24);
            box-shadow: 0 10px 22px rgba(20, 48, 29, .08);
        }
        .active-ticket-card:hover,
        main > section.card:not(.active-ticket-card):hover {
            box-shadow: 0 14px 34px rgba(20, 48, 29, .085) !important;
        }
        .upload-area:hover {
            background: #f2f8f3;
            border-color: #5d9d73;
        }
        .btn,
        .form-control,
        .form-select,
        .form-check-input,
        .navbar .btn-outline-light,
        .table tbody tr {
            transition: color .2s ease, background-color .2s ease, border-color .2s ease,
                        box-shadow .2s ease, transform .2s ease;
        }
        .btn:active { transform: translateY(1px); }
        .form-control:focus,
        .form-select:focus { transform: translateY(-1px); }
        .table-hover tbody tr { transition: background-color .18s ease; }
        .navbar .btn-outline-light:hover { color: #12231b; background: #fff; border-color: #fff; }
        .active-ticket-card .card-header .badge,
        .stat-box .h4 { transition: color .2s ease, background-color .2s ease; }

        @media (prefers-reduced-motion: reduce) {
            *, *::before, *::after { animation: none !important; transition: none !important; scroll-behavior: auto !important; }
            .navbar,
            body > header,
            main > section,
            main > .alert,
            body > footer,
            main > section:first-of-type > div .stat-box { opacity: 1 !important; transform: none !important; }
        }
    </style>
</head>
<body class="d-flex flex-column min-vh-100">

    <!-- NAVBAR -->
    <nav class="navbar navbar-dark bg-theme-black fixed-top border-bottom border-dark-subtle py-2">
        <div class="container-fluid px-3">
           <div class="d-flex align-items-center mb-2 px-2">
           <a class="navbar-brand d-flex align-items-center me-4 text-white fw-bold text-decoration-none" href="{{ url('/') }}" aria-label="CivicPatrol home">
            <span class="brand-mark rounded-3 me-2 d-inline-flex align-items-center justify-content-center" style="background-color: #a3e635; color: #0d2319; width: 38px; height: 38px;">
                <i class="bi bi-shield-check fs-5"></i>
            </span>
            <span class="brand-word tracking-wide" style="font-size: 1.25rem;">
                CIVIC<span style="color: #a3e635;">PATROL</span><span class="badge bg-success ms-2 fs-6">FIELD CREW</span>
            </span>
        </a>
        </div>

         
            <div class="d-flex align-items-center gap-2">
                <span class="badge bg-success-subtle text-success border border-success d-none d-sm-inline-block">
                    <i class="bi bi-wifi me-1"></i>Online (Synced)
                </span>
                <span class="text-white-50 small fw-semibold">Tech: TECH-2026-402</span>
                <a href="{{ url('/portal') }}" class="btn btn-sm btn-outline-light ms-1 py-0 px-2" title="Logout">
                    <i class="bi bi-box-arrow-right"></i>
                </a>
            </div>
        </div>
    </nav>

    <!-- TECHNICIAN SHIFT HEADER -->
    <header class="bg-theme-black text-white py-2 mb-3 shadow-sm border-top border-secondary border-opacity-25">
        <div class="container-fluid px-3">
            <div class="d-flex flex-column flex-sm-row justify-content-between align-items-sm-center gap-1 small">
                <div>
                    <i class="bi bi-person-badge text-theme-green me-1"></i>
                    <strong>WELCOME, TECH-2026-402</strong> <span class="text-white-50">(Bucket Truck Unit 03 - Lighting Repair)</span>
                </div>
                <div class="text-white-50">
                    <span>Assigned Zone: <strong>Brgy. Poblacion & Brgy. San Francisco</strong></span>
                    <span class="ms-2 text-theme-green"><i class="bi bi-geo-alt-fill me-1"></i>GPS Lock: Active</span>
                </div>
            </div>
        </div>
    </header>

    <main class="container-fluid px-3 mb-5">

        <!-- 1. DAILY WORK ORDER SUMMARY -->
        <section class="row g-2 mb-3">
            <div class="col-3">
                <div class="stat-box">
                    <span class="text-muted d-block fw-bold text-uppercase" style="font-size: 0.65rem;">Assigned</span>
                    <span class="h4 fw-bold text-dark mb-0">4</span>
                </div>
            </div>
            <div class="col-3">
                <div class="stat-box">
                    <span class="text-theme-green d-block fw-bold text-uppercase" style="font-size: 0.65rem;">In Progress</span>
                    <span class="h4 fw-bold text-theme-green mb-0">1</span>
                </div>
            </div>
            <div class="col-3">
                <div class="stat-box">
                    <span class="text-success d-block fw-bold text-uppercase" style="font-size: 0.65rem;">Completed</span>
                    <span class="h4 fw-bold text-success mb-0">3</span>
                </div>
            </div>
            <div class="col-3">
                <div class="stat-box">
                    <span class="text-secondary d-block fw-bold text-uppercase" style="font-size: 0.65rem;">Pending</span>
                    <span class="h4 fw-bold text-dark mb-0">2</span>
                </div>
            </div>
        </section>

        <!-- 2. ACTIVE WORK ORDER (CURRENTLY ON-SITE) -->
        <section class="card shadow-sm border-0 mb-4 active-ticket-card">
            <div class="card-header bg-white py-3 border-0 d-flex flex-wrap justify-content-between align-items-center gap-2">
                <div class="d-flex align-items-center gap-2">
                    <span class="badge bg-success fs-6"><i class="bi bi-pin-map-fill me-1"></i>IN PROGRESS</span>
                    <h5 class="fw-bold mb-0 text-dark">TICKET #CVC-2026-104</h5>
                </div>
                <span class="badge bg-light text-dark border border-secondary fw-semibold">
                    <i class="bi bi-hourglass-split me-1 text-danger"></i>SLA REMAINING: 03:15:00
                </span>
            </div>

            <div class="card-body p-3 pt-0">
                <!-- HAZARD DETAILS & NAVIGATION -->
                <div class="bg-light p-3 rounded mb-3 border">
                    <div class="row g-2 mb-2">
                        <div class="col-md-6">
                            <span class="d-block text-muted small fw-semibold">HAZARD TYPE:</span>
                            <strong class="text-dark">Broken Streetlight (Pole ID: P-402)</strong>
                        </div>
                        <div class="col-md-6">
                            <span class="d-block text-muted small fw-semibold">LOCATION:</span>
                            <strong class="text-dark">Brgy. Poblacion, Near Public Market</strong>
                        </div>
                    </div>

                    <div class="d-flex flex-column flex-sm-row justify-content-between align-items-sm-center gap-2 pt-2 border-top">
                        <span class="small text-muted"><i class="bi bi-crosshair me-1"></i>Coordinates: Lat 7.3061, Lng 125.6836</span>
                        <a href="#" class="btn btn-sm btn-theme-green fw-bold">
                            <i class="bi bi-map-fill me-1"></i>NAVIGATE VIA GOOGLE MAPS / WAZE
                        </a>
                    </div>
                </div>

                <!-- RESIDENT REPORT INFO -->
                <div class="mb-3">
                    <label class="form-label small fw-bold text-dark mb-1">RESIDENT ISSUE DESCRIPTION:</label>
                    <blockquote class="blockquote fs-6 bg-white p-2 rounded border border-start-0 border-3 border-theme-green mb-2 text-secondary">
                        "Street light flickers constantly and turns off completely after midnight."
                    </blockquote>
                    <a href="#" class="btn btn-sm btn-link text-theme-green text-decoration-none p-0 fw-semibold">
                        <i class="bi bi-image me-1"></i>View Initial Reported Photo 
                    </a>
                </div>

                <hr class="my-3 text-secondary opacity-25">

                <!-- REPAIR & RESOLUTION FORM -->
                <form action="#" method="POST" enctype="multipart/form-data">
                    <h6 class="fw-bold text-dark mb-3"><i class="bi bi-wrench-adjustable text-theme-green me-1"></i>REPAIR & RESOLUTION FORM</h6>

                    <div class="mb-3">
                        <label for="actionTaken" class="form-label small fw-bold text-dark">a. Action Taken / Material Used:</label>
                        <textarea class="form-control" id="actionTaken" rows="2" placeholder="Describe actions taken..." required>Replaced 100W LED module driver unit and re-insulated faulty junction box</textarea>
                    </div>

                    <div class="mb-3">
                        <label class="form-label small fw-bold text-dark">b. Attach Proof Completion Photo <span class="text-danger">*</span></label>
                        <div class="p-3 text-center upload-area">
                            <div class="d-flex justify-content-center gap-2 mb-2">
                                <button type="button" class="btn btn-sm btn-theme-green fw-bold">
                                    <i class="bi bi-camera-fill me-1"></i>TAKE AFTER-REPAIR PHOTO
                                </button>
                                <button type="button" class="btn btn-sm btn-outline-secondary fw-semibold">
                                    <i class="bi bi-folder2-open me-1"></i>Choose File
                                </button>
                            </div>
                            <span class="badge bg-success-subtle text-success border border-success p-2 small">
                                <i class="bi bi-check-circle-fill me-1"></i>Attached: repair_p402_completed.jpg (1.2 MB)
                            </span>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label small fw-bold text-dark d-block">c. Update Ticket Status:</label>
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="radio" name="ticketStatus" id="statusInProgress">
                            <label class="form-check-label small fw-semibold" for="statusInProgress">In Progress</label>
                        </div>
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="radio" name="ticketStatus" id="statusPending" checked>
                            <label class="form-check-label small fw-bold text-dark" for="statusPending">Pending Admin Verification</label>
                        </div>
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="radio" name="ticketStatus" id="statusBlocked">
                            <label class="form-check-label small fw-semibold text-danger" for="statusBlocked">Issue Blocked / Escalated</label>
                        </div>
                    </div>

                    <button type="submit" class="btn btn-theme-green btn-lg w-100 fw-bold py-3 mt-2 shadow-sm">
                        <i class="bi bi-cloud-upload-fill me-2"></i>SUBMIT REPAIR LOG FOR ADMIN CLOSURE
                    </button>
                </form>
            </div>
        </section>

        <!-- 3. ASSIGNED WORK QUEUE (NEXT JOBS) -->
        <section class="card shadow-sm border-0 mb-4 bg-white">
            <div class="card-header bg-white py-3 border-0">
                <h6 class="fw-bold text-dark mb-0"><i class="bi bi-list-task me-2 text-theme-green"></i>ASSIGNED WORK QUEUE (NEXT JOBS)</h6>
            </div>
            <div class="table-responsive">
                <table class="table align-middle table-hover mb-0">
                    <thead class="table-light text-secondary small text-uppercase">
                        <tr>
                            <th scope="col">Ticket ID</th>
                            <th scope="col">Asset / Hazard Type</th>
                            <th scope="col">Location</th>
                            <th scope="col">Urgency</th>
                            <th scope="col" class="text-end">Action</th>
                        </tr>
                    </thead>
                    <tbody class="small">
                        <tr>
                            <td class="fw-bold">CVC-2026-108</td>
                            <td>Pole P-405 (Exposed Wire)</td>
                            <td>Brgy. Poblacion</td>
                            <td><span class="badge bg-danger">High</span></td>
                            <td class="text-end">
                                <button class="btn btn-sm btn-theme-green fw-bold py-0 px-2">Start</button>
                            </td>
                        </tr>
                        <tr>
                            <td class="fw-bold">CVC-2026-110</td>
                            <td>Pole P-501 (Dim LED)</td>
                            <td>Brgy. San Francisco</td>
                            <td><span class="badge bg-dark text-white">Medium</span></td>
                            <td class="text-end">
                                <button class="btn btn-sm btn-outline-theme-green fw-bold py-0 px-2">Start</button>
                            </td>
                        </tr>
                        <tr>
                            <td class="fw-bold">CVC-2026-114</td>
                            <td>Fallen Branch on Light</td>
                            <td>Brgy. Poblacion</td>
                            <td><span class="badge bg-secondary">Low</span></td>
                            <td class="text-end">
                                <button class="btn btn-sm btn-outline-theme-green fw-bold py-0 px-2">Start</button>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </section>

        <!-- 4. RECENT SUBMISSIONS (TODAY) -->
        <section class="card shadow-sm border-0 mb-4 bg-white">
            <div class="card-header bg-white py-3 border-0">
                <h6 class="fw-bold text-dark mb-0"><i class="bi bi-clock-history me-2 text-theme-green"></i>RECENT SUBMISSIONS (TODAY)</h6>
            </div>
            <div class="table-responsive">
                <table class="table align-middle table-hover mb-0">
                    <thead class="table-light text-secondary small text-uppercase">
                        <tr>
                            <th scope="col">Ticket ID</th>
                            <th scope="col">Location</th>
                            <th scope="col">Submitted At</th>
                            <th scope="col">Status</th>
                        </tr>
                    </thead>
                    <tbody class="small">
                        <tr>
                            <td class="fw-bold">CVC-2026-098</td>
                            <td>Brgy. San Francisco</td>
                            <td>10:15 AM</td>
                            <td><span class="badge bg-light text-dark border border-secondary"> Pending Admin Verification</span></td>
                        </tr>
                        <tr>
                            <td class="fw-bold">CVC-2026-092</td>
                            <td>Brgy. Poblacion</td>
                            <td>08:45 AM</td>
                            <td><span class="badge bg-success-subtle text-success border border-success">Verified & Closed</span></td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </section>

        <!-- OFFLINE DATA SYNC BANNER -->
        <div class="alert bg-theme-black text-white border-0 d-flex align-items-center gap-3 p-3 mb-0 shadow-sm" role="alert">
            <i class="bi bi-wifi-off fs-3 text-theme-green"></i>
            <div class="small">
                <strong>Auto-Sync Enabled:</strong> All photo uploads and status logs automatically buffer if cellular signal is lost on-site and sync upon reconnecting.
            </div>
        </div>

    </main>

    <!-- FOOTER -->
    <footer class="bg-theme-black text-white-50 py-3 mt-auto border-top border-secondary border-opacity-25">
        <div class="container-fluid px-3 text-center text-md-start">
            <div class="row align-items-center">
                <div class="col-md-6 mb-2 mb-md-0">
                    <p class="mb-0 text-white fw-semibold small">CivicPatrol | Panabo City Public Asset Protection</p>
                    <small style="font-size: 0.75rem;">Emergency Contacts | Terms of Use | LGU Public Works Department</small>
                </div>
                <div class="col-md-6 text-md-end">
                    <small style="font-size: 0.75rem;">&copy; {{ date('Y') }} Panabo City LGU. All rights reserved.</small>
                </div>
            </div>
        </div>
    </footer>

</body>
</html>
