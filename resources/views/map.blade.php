<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title> HAZARD & REPAIR MAP |  CivicPatrol Panabo City Hazard & Repair Tracker</title>

       <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">

    <!-- App CSS (Vite) -->
    @vite(['resources/css/app.css'])

    <!-- Leaflet CSS -->
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY=" crossorigin="" />


    <style>
        :root {
            --brand-green: #198754;
            --brand-green-dark: #146c43;
            --brand-green-light: #e8f5e9;
            --brand-black: #121212;
            --brand-dark-gray: #1a1a1a;
            --brand-white: #ffffff;
            --brand-offwhite: #f8f9fa;

            /* Custom CivicPatrol Map Tokens */
            --cp-green: #10b981;
            --cp-green-dark: #059669;
            --cp-green-glow: rgba(16, 185, 129, 0.3);
            --cp-transition-standard: all 0.3s cubic-bezier(0.165, 0.84, 0.44, 1);
        }

        html {
            scroll-behavior: smooth;
        }

        body {
            font-family: system-ui, -apple-system, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif;
            background-color: var(--brand-black);
            color: var(--brand-white);
            overflow-x: hidden;
        }

        /* Custom Scrollbar */
        ::-webkit-scrollbar {
            width: 10px;
        }

        ::-webkit-scrollbar-track {
            background: var(--brand-black);
        }

        ::-webkit-scrollbar-thumb {
            background: var(--brand-green);
            border-radius: 5px;
        }

        ::-webkit-scrollbar-thumb:hover {
            background: var(--brand-green-dark);
        }

        /* SECTION BACKGROUND TRANSITIONS */
        .section-light {
            background-color: #ffffff;
            transition: var(--cp-transition-standard);
        }

        .section-dark-accent {
            background: linear-gradient(135deg, #0f172a 0%, #1e293b 100%);
            color: #ffffff;
            border-top: 2px solid var(--cp-green);
            border-bottom: 2px solid var(--cp-green);
            transition: var(--cp-transition-standard);
        }

        .section-gray {
            background-color: #f1f5f9;
            transition: var(--cp-transition-standard);
        }

        /* INTERACTIVE CARDS & HOVER EFFECTS */
        .interactive-card {
            transition: var(--cp-transition-standard);
            border: 1px solid rgba(0, 0, 0, 0.08) !important;
        }

        .interactive-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 12px 24px -8px rgba(16, 185, 129, 0.2) !important;
            border-color: var(--cp-green) !important;
        }

        /* LEAFLET MAP VIEWPORT & CONTAINER STYLING */
        #leaflet-map {
            height: 580px;
            width: 100%;
            border-radius: 0.75rem;
            z-index: 1;
            transition: var(--cp-transition-standard);
            border: 2px solid #cbd5e1;
        }

        .map-wrapper {
            position: relative;
            border-radius: 0.75rem;
            overflow: hidden;
            transition: var(--cp-transition-standard);
        }

        .map-wrapper:hover #leaflet-map {
            border-color: var(--cp-green);
            box-shadow: 0 0 20px var(--cp-green-glow);
        }

        /* CUSTOM LEAFLET POPUP STYLING */
        .leaflet-popup-content-wrapper {
            background: #ffffff;
            border-radius: 0.5rem;
            padding: 0;
            overflow: hidden;
            box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.3);
            border: 1px solid rgba(0, 0, 0, 0.1);
        }

        .leaflet-popup-content {
            margin: 0 !important;
            width: 320px !important;
        }

        .leaflet-popup-tip {
            background: #ffffff;
        }

        .photo-box {
            height: 100px;
            background-color: #f1f5f9;
            border: 2px dashed #cbd5e1;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 0.375rem;
            transition: var(--cp-transition-standard);
        }

        .photo-box:hover {
            border-color: var(--cp-green);
            background-color: rgba(16, 185, 129, 0.05);
        }

        /* CUSTOM ICON MARKERS */
        .custom-pin {
            display: flex;
            align-items: center;
            justify-content: center;
            transition: var(--cp-transition-standard);
        }

        .custom-pin:hover {
            transform: scale(1.2);
            filter: drop-shadow(0 4px 8px rgba(16, 185, 129, 0.5));
        }

        /* Navbar Enhancements */
        .navbar {
            transition: all 0.3s ease-in-out;
            backdrop-filter: blur(10px);
            background-color: rgba(18, 18, 18, 0.95) !important;
        }

        .nav-link {
            transition: color 0.2s ease-in-out;
        }

        .nav-link:hover {
            color: var(--brand-green) !important;
        }

        /* Interactive Buttons */
        .btn-green {
            background-color: var(--cp-green);
            color: #ffffff;
            border: 1px solid var(--cp-green);
            transition: var(--cp-transition-standard);
        }

        .btn-green:hover {
            background-color: var(--cp-green-dark);
            color: #ffffff;
            border-color: var(--cp-green-dark);
            box-shadow: 0 4px 12px var(--cp-green-glow);
        }

        .btn-success {
            background-color: var(--brand-green);
            border-color: var(--brand-green);
            transition: all 0.3s ease;
        }

        .btn-success:hover {
            background-color: var(--brand-green-dark);
            border-color: var(--brand-green-dark);
            transform: translateY(-2px);
            box-shadow: 0 6px 16px rgba(25, 135, 84, 0.4);
        }

        .btn-outline-light {
            transition: all 0.3s ease;
        }

        .btn-outline-light:hover {
            background-color: var(--brand-white);
            color: var(--brand-black);
            transform: translateY(-2px);
        }

        .footer-link {
            color: rgba(255, 255, 255, 0.65);
            text-decoration: none;
            transition: color 0.2s ease;
        }

        .footer-link:hover {
            color: var(--cp-green);
            text-decoration: underline;
        }

        /* Refined CivicPatrol map-page visual system */
        :root {
            --brand-green: #16804a;
            --brand-green-dark: #11663a;
            --brand-green-light: #eaf5ed;
            --brand-black: #12231b;
            --brand-dark-gray: #193329;
            --brand-offwhite: #f4f7f4;
            --cp-green: #16804a;
            --cp-green-dark: #11663a;
            --cp-green-glow: rgba(22, 128, 74, .17);
            --cp-transition-standard: all .25s cubic-bezier(.2, .7, .25, 1);
        }

        body {
            color: #1b2a21;
            background: #f4f7f4;
            line-height: 1.55;
            -webkit-font-smoothing: antialiased;
        }

        a,
        button,
        .interactive-card {
            -webkit-tap-highlight-color: transparent;
        }

        a:focus-visible,
        button:focus-visible,
        input:focus-visible,
        select:focus-visible {
            outline: 3px solid rgba(22, 128, 74, .42);
            outline-offset: 2px;
        }

        .navbar {
            min-height: 76px;
            transition: all 0.3s ease-in-out;
            backdrop-filter: blur(10px);
            background: rgba(18, 35, 27, .96) !important;
            border-bottom: 1px solid rgba(184, 233, 134, .23) !important;
            box-shadow: 0 8px 28px rgba(0, 0, 0, .13) !important;
            padding-left: 9vh;
        }

        .navbar-brand {
            letter-spacing: .045em;
        }

        .navbar-brand .text-success {
            color: #b8e986 !important;
        }

        .nav-link {
            font-weight: 550;
        }

        .nav-link:hover,
        .nav-link:focus-visible {
            color: #b8e986 !important;
        }

        .navbar .btn-success {
            color: #10251a;
            background: #b8e986;
            border-color: #b8e986;
        }

        .navbar .btn-success:hover {
            color: #10251a;
            background: #c9f39f;
            border-color: #c9f39f;
        }

        /* Match the shared Admin / Tech Login pill-button treatment. */
        .nav-portal-btn {
            border-radius: 50rem;
            border: 1px solid rgba(255, 255, 255, .3);
            transition: all .25s ease-in-out;
        }

        .nav-portal-btn:hover {
            background-color: #fff !important;
            color: #12231b !important;
            border-color: #fff !important;
        }

        .section-light {
            background: #fff;
        }

        .section-gray {
            background: #f2f6f2;
        }

        .section-dark-accent {
            background: linear-gradient(145deg, #14271e 0%, #19372a 58%, #183e2b 100%);
            border-color: rgba(184, 233, 134, .16);
        }

        .section-light,
        .section-gray,
        .section-dark-accent {
            transition: background-color .25s ease;
        }

        .interactive-card {
            border: 1px solid #e2eae2 !important;
            border-radius: 16px;
            box-shadow: 0 12px 32px rgba(24, 53, 35, .065) !important;
        }

        .interactive-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 17px 36px rgba(24, 53, 35, .11) !important;
        }

        .section-light>.container>.interactive-card {
            padding: 1.25rem !important;
        }

        .section-light h4 {
            letter-spacing: -.025em;
        }

        .section-light p {
            line-height: 1.5;
        }

        .form-control,
        .form-select {
            min-height: 43px;
            border-color: #d9e3da;
            border-radius: 9px;
            box-shadow: none;
        }

        .form-control:focus,
        .form-select:focus {
            border-color: #58a876;
            box-shadow: 0 0 0 3px rgba(22, 128, 74, .1);
        }

        .form-control::placeholder {
            color: #89968c;
        }

        .form-check-input {
            width: 1.05rem;
            height: 1.05rem;
            margin-top: .2rem;
            cursor: pointer;
        }

        .form-check-input:checked {
            background-color: var(--cp-green);
            border-color: var(--cp-green);
        }

        .form-check-label {
            cursor: pointer;
        }

        .btn-green {
            min-height: 43px;
            border-radius: 9px;
            font-weight: 700;
        }

        .section-dark-accent.py-5 {
            padding-top: clamp(1.3rem, 3vw, 2.2rem) !important;
            padding-bottom: clamp(1.3rem, 3vw, 2.2rem) !important;
        }

        .map-wrapper {
            border: 5px solid rgba(255, 255, 255, .94);
            border-radius: 18px;
            background: #e7eee7;
            box-shadow: 0 24px 54px rgba(0, 0, 0, .22) !important;
        }

        #leaflet-map {
            height: clamp(440px, 68vh, 680px);
            border: 0;
            border-radius: 13px;
            background: #e5ece5;
        }

        .leaflet-container {
            font: inherit;
        }

        .leaflet-control-zoom a {
            color: #173d2a !important;
            background: #fff !important;
            border-color: #e0e8e0 !important;
        }

        .leaflet-control-zoom a:hover {
            color: #fff !important;
            background: var(--cp-green) !important;
        }

        .leaflet-control-attribution {
            font-size: 10px;
        }

        .leaflet-popup-content-wrapper {
            border-radius: 13px;
        }

        .leaflet-popup-content {
            width: 320px !important;
            max-width: calc(100vw - 90px);
        }

        .leaflet-popup-content .card {
            border-radius: 12px;
            overflow: hidden;
        }

        .leaflet-popup-content .card-header {
            border-radius: 0 !important;
        }

        .leaflet-popup-close-button {
            z-index: 2;
        }

        .custom-pin {
            filter: drop-shadow(0 3px 5px rgba(12, 31, 19, .2));
        }

        .custom-pin:hover {
            transform: translateY(-2px) scale(1.08);
        }

        .section-gray.py-5 {
            padding-top: clamp(2.6rem, 5vw, 4rem) !important;
            padding-bottom: clamp(2.6rem, 5vw, 4rem) !important;
        }

        .section-gray .card {
            padding: 1.25rem !important;
        }

        .section-gray h5 {
            letter-spacing: -.02em;
        }

        .section-gray .list-group-item {
            border-color: #edf1ed;
        }

        .section-gray .list-group-item:last-child {
            border-bottom: 0;
        }

        .section-gray .list-group-item h6 {
            color: #223329;
        }

        .section-gray .badge {
            white-space: nowrap;
        }

        footer {
            background: #10231a !important;
        }

        footer .navbar-brand .text-success {
            color: #b8e986 !important;
        }

        /* Keep the footer Quick Links free of underlines, including hover/focus. */
        body > footer .col-lg-2 .footer-link,
        body > footer .col-lg-2 .footer-link:hover,
        body > footer .col-lg-2 .footer-link:focus,
        body > footer .col-lg-2 .footer-link:focus-visible {
            text-decoration: none !important;
        }

        .footer-link:hover {
            color: #b8e986 !important;
        }

        @media (max-width: 767.98px) {
            .navbar {
                min-height: 66px;
            }

            main.flex-grow-1 {
                margin-top: 66px !important;
            }

            .section-light>.container>.interactive-card {
                padding: 1rem !important;
            }

            .section-dark-accent.py-5 {
                padding: 1rem 0 !important;
            }

            #leaflet-map {
                height: clamp(410px, 64vh, 570px);
            }

            .map-wrapper {
                border-width: 4px;
                border-radius: 15px;
            }

            #leaflet-map {
                border-radius: 11px;
            }
        }

        @media (max-width: 575.98px) {
            main.flex-grow-1 {
                margin-top: 62px !important;
            }

            .section-light .row.g-3 {
                row-gap: .75rem !important;
            }

            .section-light .form-check-inline {
                margin-right: .55rem;
            }

            .section-light .form-check-label {
                font-size: .83rem;
            }

            .section-light .col-lg-5.d-flex {
                align-items: flex-start !important;
                flex-direction: column;
            }

            .section-light .col-lg-5.d-flex .form-select {
                width: 100%;
            }

            #leaflet-map {
                height: clamp(390px, 59vh, 500px);
            }

            .leaflet-popup-content {
                width: 260px !important;
                max-width: calc(100vw - 88px);
            }

            .section-gray .list-group-item {
                gap: .6rem;
            }

            .section-gray .list-group-item h6 {
                font-size: .9rem;
            }

            .section-gray .list-group-item span.text-muted {
                font-size: .77rem;
            }
        }

        /* Section convergence and cascading content entrances. */
        .js-reveal main > section.section-reveal {
            opacity: 0;
            transform: translate3d(var(--section-x, 0), 24px, 0) scale(.985);
            transition: opacity .72s cubic-bezier(.2, .7, .25, 1),
                        transform .82s cubic-bezier(.2, .7, .25, 1);
            will-change: opacity, transform;
        }
        .js-reveal main > section.section-reveal.is-visible {
            opacity: 1;
            transform: translate3d(0, 0, 0) scale(1);
        }
        .js-reveal main > section.section-reveal .cascade-item {
            opacity: 0;
            transform: translate3d(var(--cascade-x, 0), -20px, 0) scale(.985);
            transition: opacity .52s cubic-bezier(.2, .7, .25, 1),
                        transform .64s cubic-bezier(.2, .7, .25, 1);
            transition-delay: var(--cascade-delay, 0ms);
        }
        .js-reveal main > section.section-reveal.is-visible .cascade-item {
            opacity: 1;
            transform: translate3d(0, 0, 0) scale(1);
        }

        @media (prefers-reduced-motion: reduce) {
            html {
                scroll-behavior: auto;
            }

            *,
            *::before,
            *::after {
                animation-duration: .01ms !important;
                animation-iteration-count: 1 !important;
                transition-duration: .01ms !important;
            }
        }
    </style>
</head>

<body class="d-flex flex-column min-vh-100">

    <!-- NAVBAR -->
    <x-navbar />
    <main class="flex-grow-1" style="margin-top: 70px;">

        <!-- SECTION 1: FILTER BAR (WHITE SECTION) -->
        <section class="section-light py-4 shadow-sm">
            <div class="container">
                <div class="card interactive-card shadow-sm border-0 p-3 bg-white">
                    <div class="row g-3 align-items-center">
                        <div class="col-md-4">
                            <h4 class="fw-bold text-dark mb-1">Panabo City Live Map</h4>
                            <p class="text-muted small mb-0">Visual transparency across active & resolved public assets.</p>
                        </div>
                        <div class="col-md-8">
                            <form class="row g-2 align-items-center" action="#" method="GET" onsubmit="event.preventDefault();">
                                <div class="col-sm-8">
                                    <input type="text" id="searchInput" class="form-control" placeholder="Search Barangay / Pole ID (e.g. Brgy. New Pandan or P-402)...">
                                </div>
                                <div class="col-sm-4">
                                    <button type="submit" class="btn btn-green w-100 fw-semibold">
                                        <i class="bi bi-search me-1"></i> Search
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>

                    <hr class="my-3 text-secondary opacity-25">

                    <div class="row g-3 align-items-center">
                        <div class="col-lg-7 d-flex flex-wrap align-items-center gap-3">
                            <span class="fw-bold text-dark small">Filter Status:</span>
                            <div class="form-check form-check-inline mb-0">
                                <input class="form-check-input" type="radio" name="statusFilter" id="showAll" checked>
                                <label class="form-check-label fw-semibold text-dark" for="showAll">Show All (23)</label>
                            </div>
                            <div class="form-check form-check-inline mb-0">
                                <input class="form-check-input" type="radio" name="statusFilter" id="showUnrepaired">
                                <label class="form-check-label fw-bold text-warning" for="showUnrepaired">
                                    <i class="bi bi-geo-alt-fill me-1"></i>Unrepaired / Pending (15)
                                </label>
                            </div>
                            <div class="form-check form-check-inline mb-0">
                                <input class="form-check-input" type="radio" name="statusFilter" id="showSolved">
                                <label class="form-check-label fw-bold text-success" for="showSolved">
                                    <i class="bi bi-patch-check-fill me-1"></i>Solved (8)
                                </label>
                            </div>
                        </div>
                        <div class="col-lg-5 d-flex align-items-center gap-2 justify-content-lg-end">
                            <span class="fw-bold text-dark small text-nowrap">Hazard Category:</span>
                            <select class="form-select form-select-sm border-secondary-subtle">
                                <option selected>All Categories</option>
                                <option value="streetlights">Broken Streetlights</option>
                                <option value="drainage">Clogged/Damaged Drainage</option>
                                <option value="roads">Uneven/Damaged Roads</option>
                                <option value="trees">Fallen/Hazardous Trees</option>
                                <option value="calamity">Calamity Debris/Floods</option>
                                <option value="other">Other Hazards & Concerns</option>
                            </select>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- SECTION 2: MAP VIEWPORT (DARK ACCENT SECTION TRANSITION) -->
        <section class="section-dark-accent py-5">
            <div class="container">
                <div class="map-wrapper shadow-lg">
                    <!-- LEAFLET MAP CONTAINER -->
                    <div id="leaflet-map"></div>
                </div>
            </div>
        </section>

        <!-- SECTION 3: MAP LEGEND & RECENT ACTIVITY (GRAY SECTION TRANSITION) -->
        <section class="section-gray py-5">
            <div class="container">
                <div class="row g-4">
                    <div class="col-md-5">
                        <div class="card interactive-card shadow-sm border-0 h-100 bg-white p-3">
                            <h5 class="fw-bold text-dark mb-3"><i class="bi bi-info-circle text-success me-2"></i>Map Legend</h5>
                            <ul class="list-group list-group-flush small">
                                <li class="list-group-item d-flex align-items-center px-2 py-2">
                                    <i class="bi bi-geo-alt-fill text-warning fs-5 me-3"></i>
                                    <div>
                                        <strong>Amber Pin:</strong> Reported / Unrepaired Hazard
                                    </div>
                                </li>
                                <li class="list-group-item d-flex align-items-center px-2 py-2">
                                    <i class="bi bi-patch-check-fill text-success fs-5 me-3"></i>
                                    <div>
                                        <strong>Green Pin:</strong> Repaired with Proof-of-Repair Photo
                                    </div>
                                </li>
                                <li class="list-group-item d-flex align-items-center px-2 py-2">
                                    <i class="bi bi-clock-history text-info fs-5 me-3"></i>
                                    <div>
                                        <strong>Clock Icon:</strong> SLA Countdown Active (In Progress)
                                    </div>
                                </li>
                            </ul>
                        </div>
                    </div>

                    <div class="col-md-7">
                        <div class="card interactive-card shadow-sm border-0 h-100 bg-white p-3">
                            <h5 class="fw-bold text-dark mb-3"><i class="bi bi-activity text-success me-2"></i>Recently Resolved Nearby</h5>
                            <div class="list-group list-group-flush small">
                                <div class="list-group-item px-2 py-2 d-flex justify-content-between align-items-center">
                                    <div>
                                        <h6 class="mb-0 fw-bold">Pole #P-402 LED Replacement</h6>
                                        <span class="text-muted">Brgy. New Pandan • Tech Team Alpha</span>
                                    </div>
                                    <span class="badge bg-success-subtle text-success border border-success">Solved</span>
                                </div>
                                <div class="list-group-item px-2 py-2 d-flex justify-content-between align-items-center">
                                    <div>
                                        <h6 class="mb-0 fw-bold">Canal Debris Clearing</h6>
                                        <span class="text-muted">Brgy. San Francisco • CENRO Crew</span>
                                    </div>
                                    <span class="badge bg-success-subtle text-success border border-success">Solved</span>
                                </div>
                                <div class="list-group-item px-2 py-2 d-flex justify-content-between align-items-center">
                                    <div>
                                        <h6 class="mb-0 fw-bold">Tree Branch Trimming</h6>
                                        <span class="text-muted">Brgy. Sto. Niño • CDRRMO Dispatch</span>
                                    </div>
                                    <span class="badge bg-success-subtle text-success border border-success">Solved</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

    </main>

    <!-- FOOTER -->
    <x-footer />


    <!-- Bootstrap 5 JS Bundle -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    <!-- Leaflet JS -->
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo=" crossorigin=""></script>

    <!-- Section reveal: inward movement with a staggered rainfall cascade -->
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            const sections = [...document.querySelectorAll("main > section")];
            const reduceMotion = window.matchMedia("(prefers-reduced-motion: reduce)").matches;
            if (reduceMotion || !("IntersectionObserver" in window)) return;

            sections.forEach((section, sectionIndex) => {
                section.classList.add("section-reveal");
                section.style.setProperty("--section-x", sectionIndex % 2 === 0 ? "-38px" : "38px");

                const items = [...section.querySelectorAll(
                    ":scope > .container > .interactive-card, " +
                    ":scope > .container > .map-wrapper, " +
                    ":scope > .container > .row > [class*='col-']"
                )];
                const midpoint = (items.length - 1) / 2;
                items.forEach((item, itemIndex) => {
                    item.classList.add("cascade-item");
                    item.style.setProperty("--cascade-delay", `${Math.min(itemIndex, 6) * 105}ms`);
                    item.style.setProperty("--cascade-x", itemIndex < midpoint ? "-14px" : "14px");
                });
            });

            document.documentElement.classList.add("js-reveal");
            const observer = new IntersectionObserver((entries, currentObserver) => {
                entries.forEach((entry) => {
                    if (entry.isIntersecting) {
                        entry.target.classList.add("is-visible");
                        currentObserver.unobserve(entry.target);
                    }
                });
            }, { threshold: 0.12, rootMargin: "0px 0px -35px 0px" });

            sections.forEach((section) => observer.observe(section));
        });
    </script>

    <!-- Leaflet Map Initialization Script -->
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            // Panabo City Coordinates: [Latitude, Longitude]
            const panaboCityCoords = [7.3072, 125.6841];

            // Initialize Leaflet Map
            const map = L.map('leaflet-map', {
                center: panaboCityCoords,
                zoom: 14,
                zoomControl: true
            });

            // CartoDB Tile Layer (Clean vector style matching palette)
            L.tileLayer('https://{s}.basemaps.cartocdn.com/rastertiles/voyager/{z}/{x}/{y}{r}.png', {
                attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors &copy; <a href="https://carto.com/attributions">CARTO</a>',
                subdomains: 'abcd',
                maxZoom: 19
            }).addTo(map);

            // Ensure tile sizing updates correctly after layout and viewport changes
            setTimeout(() => {
                map.invalidateSize();
            }, 200);
            if ('ResizeObserver' in window) {
                const mapResizeObserver = new ResizeObserver(() => map.invalidateSize());
                mapResizeObserver.observe(document.getElementById('leaflet-map'));
            } else {
                let mapResizeTimer;
                window.addEventListener('resize', () => {
                    window.clearTimeout(mapResizeTimer);
                    mapResizeTimer = window.setTimeout(() => map.invalidateSize(), 120);
                });
            }

            // Custom Leaflet Icons using Bootstrap Icons
            const solvedIcon = L.divIcon({
                className: 'custom-pin',
                html: `<i class="bi bi-patch-check-fill text-success fs-1"></i>`,
                iconSize: [36, 36],
                iconAnchor: [18, 36],
                popupAnchor: [0, -36]
            });

            const unrepairedIcon1 = L.divIcon({
                className: 'custom-pin',
                html: `<div class="text-center"><i class="bi bi-geo-alt-fill text-warning fs-1"></i><span class="badge bg-dark text-white d-block small" style="font-size: 0.65rem;">Clogged Drain</span></div>`,
                iconSize: [80, 50],
                iconAnchor: [40, 36],
                popupAnchor: [0, -36]
            });

            const unrepairedIcon2 = L.divIcon({
                className: 'custom-pin',
                html: `<div class="text-center"><i class="bi bi-geo-alt-fill text-warning fs-1"></i><span class="badge bg-dark text-white d-block small" style="font-size: 0.65rem;">Tree Hazard</span></div>`,
                iconSize: [80, 50],
                iconAnchor: [40, 36],
                popupAnchor: [0, -36]
            });

            // Popup HTML Template for Solved Item
            const solvedPopupContent = `
                <div class="card border-0">
                    <div class="card-header bg-dark text-white d-flex justify-content-between align-items-center py-2 border-bottom border-success">
                        <span class="fw-bold small"><i class="bi bi-ticket-perforated me-1 text-success"></i>#CVC-2026-089</span>
                        <span class="badge bg-success">SOLVED & VERIFIED</span>
                    </div>
                    <div class="card-body p-2 text-dark">
                        <p class="small mb-1"><strong>Location:</strong> Pole #P-402, Brgy. New Pandan</p>
                        <p class="small mb-2"><strong>Category:</strong> Broken Streetlight</p>

                        <div class="row g-1 mb-2 text-center">
                            <div class="col-6">
                                <span class="d-block text-muted text-uppercase fw-bold" style="font-size: 0.65rem;">Report Photo</span>
                                <div class="photo-box text-secondary">
                                    <div class="p-1">
                                        <i class="bi bi-camera me-1"></i>
                                        <small class="d-block" style="font-size: 0.6rem;">Broken LED</small>
                                    </div>
                                </div>
                            </div>
                            <div class="col-6">
                                <span class="d-block text-success text-uppercase fw-bold" style="font-size: 0.65rem;">Proof of Repair</span>
                                <div class="photo-box text-success bg-success-subtle border-success">
                                    <div class="p-1">
                                        <i class="bi bi-check-circle me-1"></i>
                                        <small class="d-block" style="font-size: 0.6rem;">New LED Module</small>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="bg-light p-2 rounded border small">
                            <p class="mb-0 text-muted" style="font-size: 0.7rem;"><strong>Repaired By:</strong> Tech Team Alpha</p>
                            <p class="mb-0 text-muted" style="font-size: 0.7rem;"><strong>Date:</strong> Sept 11, 2026</p>
                        </div>
                    </div>
                </div>
            `;

            // Adding Pins to Leaflet Map
            L.marker([7.3120, 125.6810], {
                    icon: unrepairedIcon1
                })
                .addTo(map)
                .bindPopup('<b>Brgy. San Francisco</b><br>Clogged Drainage reported.');

            L.marker([7.3020, 125.6890], {
                    icon: unrepairedIcon2
                })
                .addTo(map)
                .bindPopup('<b>Brgy. Sto. Niño</b><br>Hazardous tree branch trimming needed.');

            const solvedPin = L.marker([7.3072, 125.6841], {
                    icon: solvedIcon
                })
                .addTo(map)
                .bindPopup(solvedPopupContent);

            // Open the solved pin popup automatically on page load
            solvedPin.openPopup();
        });
    </script>
</body>

</html>