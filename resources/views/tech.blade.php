<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TECHNICIAN DASHBOARD | CivicPatrol Panabo City Hazard & Repair Tracker </title>

    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">

    <!-- App CSS (Vite) -->
    @vite(['resources/css/app.css'])

    <style>
        /* ============================================================
   CivicPatrol shared polish layer
   - Design tokens, one reveal/motion system for every page,
     hardened footer, scrollbar, focus rings, reduced-motion guard.
   - JS hooks preserved: .reveal/.active, .faq-reveal/.is-visible,
     .section-reveal/.is-visible, .cascade-item, .rainfall-item,
     and the --faq-x/--section-x/--cascade-x/--rain-x/--cascade-delay/
     --rain-delay custom properties.
   - Extract to resources/css/civic-shared.css (imported by app.css)
     to remove the per-page duplication entirely.
   ============================================================ */
        :root {
            --ease-out: cubic-bezier(.2, .7, .25, 1);
            --ease-spring: cubic-bezier(.16, 1, .3, 1);
            --rv-dur: .68s;
            --rv-item-dur: .52s;
        }

        html {
            scrollbar-gutter: stable
        }

        ::-webkit-scrollbar {
            width: 10px
        }

        ::-webkit-scrollbar-track {
            background: #12231b
        }

        ::-webkit-scrollbar-thumb {
            background: #16804a;
            border-radius: 5px
        }

        ::-webkit-scrollbar-thumb:hover {
            background: #11663a
        }

        * {
            scrollbar-width: thin;
            scrollbar-color: #16804a #12231b
        }

        a,
        button,
        [role="button"] {
            -webkit-tap-highlight-color: transparent
        }

        a:focus-visible,
        button:focus-visible,
        input:focus-visible,
        select:focus-visible,
        textarea:focus-visible,
        [tabindex]:focus-visible {
            outline: 3px solid rgba(22, 128, 74, .42);
            outline-offset: 2px;
        }

        /* ---------- single reveal system (all pages, all hooks) ---------- */
        .js-reveal .reveal,
        .js-reveal .faq-reveal,
        .js-reveal .section-reveal {
            opacity: 0;
            transform: translate3d(var(--faq-x, var(--section-x, 0)), 24px, 0) scale(.99);
            transition: opacity var(--rv-dur) var(--ease-out),
                transform calc(var(--rv-dur) + .1s) var(--ease-out);
            will-change: opacity, transform;
        }

        .js-reveal .reveal.reveal-from-left {
            transform: translate3d(-34px, 16px, 0)
        }

        .js-reveal .reveal.reveal-from-right {
            transform: translate3d(34px, 16px, 0)
        }

        .js-reveal .reveal.active,
        .js-reveal .faq-reveal.is-visible,
        .js-reveal .section-reveal.is-visible {
            opacity: 1;
            transform: translate3d(0, 0, 0) scale(1);
        }

        .js-reveal .cascade-item,
        .js-reveal .rainfall-item {
            opacity: 0;
            transform: translate3d(var(--rain-x, var(--cascade-x, 0)), -18px, 0) scale(.985);
            transform-origin: center;
            transition: opacity var(--rv-item-dur) var(--ease-out),
                transform calc(var(--rv-item-dur) + .12s) var(--ease-spring);
            transition-delay: var(--rain-delay, var(--cascade-delay, 0ms));
        }

        .js-reveal .reveal.active .cascade-item,
        .js-reveal .faq-reveal.is-visible .rainfall-item,
        .js-reveal .section-reveal.is-visible .cascade-item {
            opacity: 1;
            transform: translate3d(0, 0, 0) scale(1);
        }

        /* ---------- shared footer hardening (replaces per-page override blocks) ---------- */
        body>footer,
        body>.site-footer,
        body>.footer {
            flex-shrink: 0;
            width: 100%;
            background: #10231a !important;
            background-image: none !important;
            color: rgba(255, 255, 255, .68);
        }

        body>footer .footer-link,
        body>.site-footer .footer-link {
            color: rgba(255, 255, 255, .64);
            text-decoration: none;
            transition: color .2s ease;
        }

        body>footer .footer-link:hover {
            color: #b8e986
        }

        body>footer .col-lg-2 .footer-link {
            text-decoration: none !important
        }

        /* ---------- reduced motion: single guard for every page ---------- */
        @media (prefers-reduced-motion:reduce) {
            html {
                scroll-behavior: auto
            }

            *,
            *::before,
            *::after {
                animation-duration: .01ms !important;
                animation-iteration-count: 1 !important;
                transition-duration: .01ms !important;
                transition-delay: 0ms !important;
            }

            .js-reveal .reveal,
            .js-reveal .faq-reveal,
            .js-reveal .section-reveal,
            .js-reveal .cascade-item,
            .js-reveal .rainfall-item {
                opacity: 1 !important;
                transform: none !important
            }
        }

        /* ---------- pages that opt into the navbar offset variable ---------- */
        @media (max-width:767.98px) {
            body {
                padding-top: var(--nav-h-mobile, 66px)
            }
        }

        /* ---------- page-specific ---------- */
        :root {
            --cp-green: #16804a;
            --cp-green-dark: #11663a;
            --cp-green-light: #eaf5ed;
            --cp-black: #12231b;
            --cp-card-bg: #fff;
            --cp-bg: #f3f6f3;
            --cp-border: #e1e9e1
        }

        body.tech-page {
            padding-top: 68px;
            color: #1b2a21;
            background: var(--cp-bg) !important;
            line-height: 1.55;
            -webkit-font-smoothing: antialiased
        }

        .navbar.bg-theme-black {
            min-height: 68px;
            background: rgba(18, 35, 27, .98) !important;
            box-shadow: 0 7px 24px rgba(0, 0, 0, .12);
            animation: techNavEnter .45s var(--ease-out) both
        }

        .navbar-brand {
            letter-spacing: .035em
        }

        .navbar-brand .badge {
            padding: .4rem .55rem;
            font-size: .62rem !important;
            letter-spacing: .08em
        }

        .navbar .badge.bg-success-subtle {
            color: #1c6739 !important;
            background: #e6f4e9 !important;
            border-radius: 999px
        }

        .navbar .btn-outline-light {
            width: 36px;
            height: 34px;
            display: grid;
            place-items: center;
            border-radius: 9px
        }

        .navbar .btn-outline-light:hover {
            color: #12231b;
            background: #fff;
            border-color: #fff
        }

        header.bg-theme-black {
            background: linear-gradient(115deg, #162b20, #1b3a2a) !important;
            box-shadow: 0 5px 18px rgba(18, 35, 27, .08) !important;
            animation: techDashboardEnter .45s var(--ease-out) .06s both
        }

        header .text-theme-green {
            color: #b8e986 !important
        }

        header .text-white-50 {
            color: rgba(255, 255, 255, .72) !important
        }

        header .small {
            line-height: 1.5
        }

        header .text-theme-green:last-child {
            white-space: nowrap
        }

        main.container-fluid {
            max-width: 1680px;
            margin-right: auto;
            margin-left: auto;
            padding-right: clamp(.75rem, 1.5vw, 1.5rem) !important;
            padding-left: clamp(.75rem, 1.5vw, 1.5rem) !important
        }

        .bg-theme-black {
            background-color: var(--cp-black) !important
        }

        .text-theme-green {
            color: var(--cp-green) !important
        }

        .btn-theme-green {
            background: var(--cp-green);
            color: #fff;
            border: 0;
            font-weight: 700;
            border-radius: 9px;
            transition: background-color .2s ease, transform .2s ease, box-shadow .2s ease
        }

        .btn-theme-green:hover {
            background: var(--cp-green-dark);
            color: #fff;
            transform: translateY(-1px);
            box-shadow: 0 6px 14px rgba(22, 128, 74, .2)
        }

        .btn-outline-theme-green {
            color: var(--cp-green);
            border: 1px solid var(--cp-green);
            font-weight: 700;
            border-radius: 9px;
            transition: background-color .2s ease, color .2s ease
        }

        .btn-outline-theme-green:hover {
            background: var(--cp-green);
            color: #fff
        }

        .border-theme-green {
            border-color: var(--cp-green) !important
        }

        .stat-box {
            min-height: 80px;
            padding: .85rem .65rem;
            text-align: center;
            background: #fff;
            border: 1px solid var(--cp-border);
            border-radius: 13px;
            box-shadow: 0 6px 18px rgba(20, 48, 29, .045);
            transition: transform .22s ease, border-color .22s ease, box-shadow .22s ease
        }

        .stat-box:hover {
            transform: translateY(-2px);
            border-color: rgba(22, 128, 74, .24);
            box-shadow: 0 10px 22px rgba(20, 48, 29, .08)
        }

        .stat-box span:first-child {
            font-size: .65rem !important;
            letter-spacing: .07em
        }

        .stat-box .h4 {
            font-size: clamp(1.15rem, 2.5vw, 1.5rem)
        }

        .active-ticket-card,
        main>section.card,
        main>.card {
            overflow: hidden;
            border: 1px solid var(--cp-border) !important;
            border-radius: 15px;
            box-shadow: 0 10px 28px rgba(20, 48, 29, .055) !important;
            transition: box-shadow .22s ease
        }

        .active-ticket-card:hover,
        main>section.card:not(.active-ticket-card):hover {
            box-shadow: 0 14px 34px rgba(20, 48, 29, .085) !important
        }

        .active-ticket-card {
            border-left: 4px solid var(--cp-green) !important
        }

        .active-ticket-card .card-header {
            padding: 1.1rem 1.2rem !important
        }

        .active-ticket-card .card-body {
            padding: 0 1.2rem 1.2rem !important
        }

        .active-ticket-card h5 {
            font-size: 1.03rem;
            letter-spacing: -.015em
        }

        .active-ticket-card .bg-light.border {
            background: #f7faf7 !important;
            border-color: #e4ebe4 !important;
            border-radius: 11px !important
        }

        .active-ticket-card blockquote {
            line-height: 1.55;
            background: #fbfcfb !important;
            border-radius: 0 9px 9px 0 !important
        }

        .active-ticket-card .badge {
            border-radius: 7px
        }

        .active-ticket-card .btn,
        .card .btn {
            border-radius: 9px
        }

        .form-control,
        .form-select {
            min-height: 43px;
            color: #25362b;
            border-color: #d9e3da;
            border-radius: 9px;
            box-shadow: none;
            transition: border-color .2s ease, box-shadow .2s ease
        }

        .form-control:focus,
        .form-select:focus {
            border-color: #58a876;
            box-shadow: 0 0 0 3px rgba(22, 128, 74, .1)
        }

        textarea.form-control {
            min-height: 82px
        }

        .upload-area {
            background: #f8fbf8;
            border: 1.5px dashed #83b997;
            border-radius: 12px;
            transition: background-color .2s ease, border-color .2s ease
        }

        .upload-area:hover {
            background: #f2f8f3;
            border-color: #5d9d73
        }

        .upload-area .btn {
            min-height: 38px
        }

        .form-check-input {
            cursor: pointer
        }

        .form-check-input:checked {
            background-color: var(--cp-green);
            border-color: var(--cp-green)
        }

        .form-check-label {
            cursor: pointer
        }

        form>.btn[type="submit"] {
            min-height: 52px;
            border-radius: 10px;
            letter-spacing: .025em;
            box-shadow: 0 7px 18px rgba(22, 128, 74, .16) !important
        }

        main>section.card:not(.active-ticket-card) .card-header {
            padding: 1rem 1.15rem !important
        }

        main>section.card:not(.active-ticket-card) .card-header h6 {
            letter-spacing: .025em
        }

        .table-responsive {
            scrollbar-width: thin
        }

        .table {
            min-width: 700px
        }

        .table thead th {
            padding: .75rem .9rem;
            color: #77847a;
            background: #f6f9f6;
            border-bottom-color: #e6ece6;
            font-size: .68rem;
            letter-spacing: .07em;
            white-space: nowrap
        }

        .table tbody td {
            padding: .78rem .9rem;
            color: #405046;
            border-color: #eef2ee
        }

        .table tbody td:first-child {
            color: #293a2e;
            white-space: nowrap
        }

        .table-hover tbody tr {
            transition: background-color .18s ease
        }

        .table-hover tbody tr:hover {
            --bs-table-hover-bg: #f5faf5
        }

        .table .badge {
            padding: .38rem .55rem
        }

        .alert.bg-theme-black {
            background: linear-gradient(105deg, #14271e, #1b3a2a) !important;
            border-radius: 13px
        }

        .alert.bg-theme-black .text-theme-green {
            color: #b8e986 !important
        }

        footer.bg-theme-black {
            background: #10231a !important
        }

        @keyframes techDashboardEnter {
            from {
                opacity: 0;
                transform: translate3d(0, 12px, 0)
            }

            to {
                opacity: 1;
                transform: translate3d(0, 0, 0)
            }
        }

        @keyframes techNavEnter {
            from {
                opacity: 0;
                transform: translate3d(0, -8px, 0)
            }

            to {
                opacity: 1;
                transform: translate3d(0, 0, 0)
            }
        }

        main>section:first-of-type>div .stat-box {
            animation: techDashboardEnter .42s var(--ease-out) both
        }

        main>section:first-of-type>div:nth-child(1) .stat-box {
            animation-delay: .1s
        }

        main>section:first-of-type>div:nth-child(2) .stat-box {
            animation-delay: .16s
        }

        main>section:first-of-type>div:nth-child(3) .stat-box {
            animation-delay: .22s
        }

        main>section:first-of-type>div:nth-child(4) .stat-box {
            animation-delay: .28s
        }

        main>section:nth-of-type(2) {
            animation: techDashboardEnter .48s var(--ease-out) .18s both
        }

        main>section:nth-of-type(3) {
            animation: techDashboardEnter .48s var(--ease-out) .26s both
        }

        main>section:nth-of-type(4) {
            animation: techDashboardEnter .48s var(--ease-out) .34s both
        }

        main>.alert {
            animation: techDashboardEnter .48s var(--ease-out) .4s both
        }

        body>footer {
            animation: techDashboardEnter .45s var(--ease-out) .42s both
        }

        .btn:active {
            transform: translateY(1px)
        }

        @media (max-width:767.98px) {
            header .container-fluid>.d-flex {
                align-items: flex-start !important
            }

            header .container-fluid>.d-flex>div:last-child {
                display: flex;
                flex-wrap: wrap;
                gap: .2rem .45rem
            }

            .active-ticket-card .card-header {
                align-items: flex-start !important;
                flex-direction: column
            }

            .active-ticket-card .card-header>.badge {
                align-self: flex-start
            }

            .upload-area .d-flex {
                flex-wrap: wrap
            }

            .upload-area .btn {
                flex: 1 1 190px
            }
        }

        @media (max-width:575.98px) {
            body.tech-page {
                padding-top: 64px
            }

            .navbar {
                min-height: 64px
            }

            .navbar .container-fluid {
                flex-wrap: nowrap;
                gap: .45rem
            }

            .navbar-brand {
                min-width: 0;
                overflow: hidden;
                font-size: .82rem !important;
                text-overflow: ellipsis;
                white-space: nowrap
            }

            .navbar-brand .badge {
                display: none
            }

            .navbar .text-white-50.small {
                font-size: .67rem !important;
                white-space: nowrap
            }

            header .container-fluid>.d-flex {
                font-size: .76rem !important
            }

            header .text-theme-green:last-child {
                white-space: normal
            }

            .stat-box {
                min-height: 73px;
                padding: .7rem .35rem
            }

            .stat-box span:first-child {
                font-size: .58rem !important;
                letter-spacing: .03em
            }

            .stat-box .h4 {
                font-size: 1.12rem
            }

            .active-ticket-card .card-header,
            .active-ticket-card .card-body {
                padding-right: .9rem !important;
                padding-left: .9rem !important
            }

            .active-ticket-card h5 {
                font-size: .95rem
            }

            .active-ticket-card .card-header .badge {
                font-size: .72rem !important
            }

            .upload-area .d-flex {
                flex-direction: column
            }

            .upload-area .btn {
                width: 100%;
                flex-basis: auto
            }

            .table {
                min-width: 650px
            }
        }

        /* ---------- v-polish upgrades (visual only) ---------- */
        .navbar .brand-mark {
            width: 34px;
            height: 34px;
            background: #a3e635;
            color: #0d2319;
            border-radius: 10px;
            font-size: 1.05rem;
            flex: 0 0 auto
        }

        .navbar .brand-word {
            font-size: 1.15rem;
            letter-spacing: .04em;
            white-space: nowrap
        }

        .stat-icon {
            display: block;
            font-size: 1.05rem;
            margin-bottom: .2rem
        }

        .sla-badge {
            display: inline-flex;
            align-items: center;
            gap: .4rem;
            padding: .45rem .85rem;
            background: #fff;
            border: 1px solid #f0d5d5;
            border-radius: 99px;
            color: #b02a37;
            font-size: .78rem;
            font-weight: 700;
            white-space: nowrap
        }

        .pulse-dot {
            width: 8px;
            height: 8px;
            border-radius: 50%;
            background: #dc3545;
            animation: slaPulse 1.6s ease-out infinite
        }

        @keyframes slaPulse {
            0% {
                box-shadow: 0 0 0 0 rgba(220, 53, 69, .45)
            }

            70% {
                box-shadow: 0 0 0 8px rgba(220, 53, 69, 0)
            }

            100% {
                box-shadow: 0 0 0 0 rgba(220, 53, 69, 0)
            }
        }

        /* Radio group -> pill selector */
        .status-pill {
            position: relative;
            padding: 0;
            margin-right: .5rem
        }

        .status-pill .form-check-input {
            position: absolute;
            inset: 0;
            width: 100%;
            height: 100%;
            margin: 0;
            opacity: 0;
            cursor: pointer
        }

        .status-pill .form-check-label {
            display: inline-block;
            padding: .42rem .95rem;
            border: 1px solid #d9e3da;
            border-radius: 99px;
            background: #fff;
            font-size: .8rem !important;
            font-weight: 600 !important;
            color: #59685e !important;
            transition: all .2s ease;
            cursor: pointer
        }

        .status-pill .form-check-label:hover {
            border-color: #83b997
        }

        .status-pill .form-check-input:checked+.form-check-label {
            background: var(--cp-green);
            border-color: var(--cp-green);
            color: #fff !important;
            box-shadow: 0 4px 10px rgba(22, 128, 74, .2)
        }

        .status-pill .form-check-input#statusBlocked:checked+.form-check-label {
            background: #b02a37;
            border-color: #b02a37
        }

        .status-pill .form-check-input:focus-visible+.form-check-label {
            outline: 3px solid rgba(22, 128, 74, .42);
            outline-offset: 2px
        }

        @media (prefers-reduced-motion: reduce) {
            .pulse-dot {
                animation: none
            }
        }

        /* ---------- action modal: quick view / completion / escalation ---------- */
        .modal-content {
            border: 0;
            border-radius: 15px;
            box-shadow: 0 18px 55px rgba(18, 35, 27, .18)
        }

        .modal-submit-btn {
            min-height: 48px;
            border-radius: 10px;
            letter-spacing: .025em
        }

        .modal-file-input {
            position: absolute;
            width: 1px;
            height: 1px;
            overflow: hidden;
            clip: rect(0, 0, 0, 0);
            white-space: nowrap;
            clip-path: inset(50%)
        }

        .modal .upload-area .btn {
            min-height: 38px
        }

        @media (max-width:575.98px) {
            #ticketModal .modal-dialog {
                margin: 0;
                max-width: none;
                height: 100%
            }

            #ticketModal .modal-content {
                min-height: 100%;
                border-radius: 0
            }
        }
    </style>
</head>

<body class="tech-page d-flex flex-column min-vh-100">

    <!-- NAVBAR -->
    <nav class="navbar navbar-dark bg-theme-black fixed-top border-bottom border-dark-subtle py-2">
        <div class="container-fluid px-3">
            <a class="cp-brand" href="{{ url('/') }}" aria-label="CivicPatrol home">
                <span class="cp-brand-mark"><i class="bi bi-shield-check"></i></span>
                <span class="cp-brand-word">CIVIC<em>PATROL</em></span>
                <span class="badge bg-success-subtle text-success border border-success d-none d-md-inline-block">FIELD CREW</span>
            </a>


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
            <div class="col-6 col-md-3">
                <div class="stat-box">
                    <i class="bi bi-clipboard-check stat-icon text-muted"></i>
                    <span class="text-muted d-block fw-bold text-uppercase" style="font-size: 0.65rem;">Assigned</span>
                    <span class="h4 fw-bold text-dark mb-0">4</span>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="stat-box">
                    <i class="bi bi-hourglass-split stat-icon text-theme-green"></i>
                    <span class="text-theme-green d-block fw-bold text-uppercase" style="font-size: 0.65rem;">In Progress</span>
                    <span class="h4 fw-bold text-theme-green mb-0">1</span>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="stat-box">
                    <i class="bi bi-check-circle-fill stat-icon text-success"></i>
                    <span class="text-success d-block fw-bold text-uppercase" style="font-size: 0.65rem;">Completed</span>
                    <span class="h4 fw-bold text-success mb-0">3</span>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="stat-box">
                    <i class="bi bi-clock stat-icon text-secondary"></i>
                    <span class="text-secondary d-block fw-bold text-uppercase" style="font-size: 0.65rem;">Pending</span>
                    <span class="h4 fw-bold text-dark mb-0">2</span>
                </div>
            </div>
        </section>

        <!-- 2. ACTIVE WORK ORDER (CURRENTLY ON-SITE) -->
        <section class="card shadow-sm border-0 mb-4 active-ticket-card">
            <div class="card-header bg-white py-3 border-0 d-flex flex-wrap justify-content-between align-items-center gap-2">
                <div class="d-flex align-items-center gap-2">
                    <span class="badge bg-success fs-6" id="activeTicketBadge"><i class="bi bi-pin-map-fill me-1"></i>IN PROGRESS</span>
                    <h5 class="fw-bold mb-0 text-dark">TICKET #CVC-2026-104</h5>
                </div>
                <span class="sla-badge">
                    <span class="pulse-dot" aria-hidden="true"></span>
                    <i class="bi bi-hourglass-split me-1"></i>SLA REMAINING: 03:15:00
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
                        <a href="https://www.google.com/maps?q=7.3061,125.6836" target="_blank" rel="noopener" class="btn btn-sm btn-theme-green fw-bold">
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

                <!-- FIELD ACTIONS (active ticket already shows its details, so these jump straight to the form) -->
                <h6 class="fw-bold text-dark mb-3"><i class="bi bi-wrench-adjustable text-theme-green me-1"></i>FIELD ACTIONS</h6>
                <div class="d-grid d-sm-flex gap-2">
                    <button type="button" class="btn btn-theme-green btn-lg fw-bold py-3 flex-fill"
                        data-bs-toggle="modal" data-bs-target="#ticketModal"
                        data-ticket="CVC-2026-104" data-hazard="Broken Streetlight (Pole ID: P-402)"
                        data-location="Brgy. Poblacion, Near Public Market" data-coords="7.3061, 125.6836"
                        data-description="Street light flickers constantly and turns off completely after midnight."
                        data-urgency="High" data-view="complete">
                        <i class="bi bi-check-circle-fill me-2"></i>MARK AS COMPLETE
                    </button>
                    <button type="button" class="btn btn-outline-danger btn-lg fw-bold py-3 flex-fill"
                        data-bs-toggle="modal" data-bs-target="#ticketModal"
                        data-ticket="CVC-2026-104" data-hazard="Broken Streetlight (Pole ID: P-402)"
                        data-location="Brgy. Poblacion, Near Public Market" data-coords="7.3061, 125.6836"
                        data-description="Street light flickers constantly and turns off completely after midnight."
                        data-urgency="High" data-view="blocked">
                        <i class="bi bi-exclamation-triangle-fill me-2"></i>REPORT BLOCKER / ESCALATE
                    </button>
                </div>
                <small class="text-muted d-block mt-2" style="font-size: 0.74rem;">
                    <i class="bi bi-shield-check me-1 text-theme-green"></i>Mark as Complete submits your repair log with proof photo and sets the ticket to <strong>Pending Admin Verification</strong>. Only an admin can verify and close the ticket.
                </small>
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
                                <button type="button" class="btn btn-sm btn-theme-green fw-bold py-0 px-2"
                                    data-bs-toggle="modal" data-bs-target="#ticketModal"
                                    data-ticket="CVC-2026-108" data-hazard="Pole P-405 (Exposed Wire)"
                                    data-location="Brgy. Poblacion" data-coords="7.3124, 125.6890"
                                    data-description="Exposed wiring near the base of the pole. Safety hazard for pedestrians, especially children walking to school."
                                    data-urgency="High" data-view="quick">Mark as Complete</button>
                            </td>
                        </tr>
                        <tr>
                            <td class="fw-bold">CVC-2026-110</td>
                            <td>Pole P-501 (Dim LED)</td>
                            <td>Brgy. San Francisco</td>
                            <td><span class="badge bg-dark text-white">Medium</span></td>
                            <td class="text-end">
                                <button type="button" class="btn btn-sm btn-outline-theme-green fw-bold py-0 px-2"
                                    data-bs-toggle="modal" data-bs-target="#ticketModal"
                                    data-ticket="CVC-2026-110" data-hazard="Pole P-501 (Dim LED)"
                                    data-location="Brgy. San Francisco" data-coords="7.2988, 125.6712"
                                    data-description="LED lamp is dim and flickers intermittently. Street section is poorly lit at night."
                                    data-urgency="Medium" data-view="quick">Mark as Complete</button>
                            </td>
                        </tr>
                        <tr>
                            <td class="fw-bold">CVC-2026-114</td>
                            <td>Fallen Branch on Light</td>
                            <td>Brgy. Poblacion</td>
                            <td><span class="badge bg-secondary">Low</span></td>
                            <td class="text-end">
                                <button type="button" class="btn btn-sm btn-outline-theme-green fw-bold py-0 px-2"
                                    data-bs-toggle="modal" data-bs-target="#ticketModal"
                                    data-ticket="CVC-2026-114" data-hazard="Fallen Branch on Light"
                                    data-location="Brgy. Poblacion" data-coords="7.3092, 125.6905"
                                    data-description="Large fallen branch resting on the light pole and hanging over the roadway."
                                    data-urgency="Low" data-view="quick">Mark as Complete</button>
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

    <!-- ================= ACTION MODAL: quick view / completion / escalation ================= -->
    <div class="modal fade" id="ticketModal" tabindex="-1" aria-label="Ticket actions" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable modal-lg">
            <div class="modal-content">
                <div class="modal-header border-0 pb-0">
                    <div class="d-flex align-items-center gap-2 flex-wrap">
                        <h6 class="fw-bold text-dark mb-0" id="mqTicketId">TICKET #CVC-2026-104</h6>
                        <span class="badge bg-danger" id="mqUrgency">High</span>
                    </div>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body pt-3">

                    <!-- VIEW 1: TICKET QUICK VIEW (queue rows open here first) -->
                    <div id="viewQuick">
                        <div class="bg-light p-3 rounded mb-3 border">
                            <div class="row g-2 mb-2">
                                <div class="col-md-6">
                                    <span class="d-block text-muted small fw-semibold">HAZARD TYPE:</span>
                                    <strong class="text-dark" id="mqHazard">—</strong>
                                </div>
                                <div class="col-md-6">
                                    <span class="d-block text-muted small fw-semibold">LOCATION:</span>
                                    <strong class="text-dark" id="mqLocation">—</strong>
                                </div>
                            </div>
                            <div class="d-flex flex-column flex-sm-row justify-content-between align-items-sm-center gap-2 pt-2 border-top">
                                <span class="small text-muted"><i class="bi bi-crosshair me-1"></i><span id="mqCoords">Coordinates: —</span></span>
                                <a href="#" target="_blank" rel="noopener" class="btn btn-sm btn-theme-green fw-bold" id="mqMapsLink">
                                    <i class="bi bi-map-fill me-1"></i>NAVIGATE VIA GOOGLE MAPS / WAZE
                                </a>
                            </div>
                        </div>

                        <div class="mb-2">
                            <label class="form-label small fw-bold text-dark mb-1">RESIDENT ISSUE DESCRIPTION:</label>
                            <blockquote class="blockquote fs-6 bg-white p-2 rounded border border-start-0 border-3 border-theme-green mb-2 text-secondary" id="mqDescription">—</blockquote>
                            <a href="#" class="btn btn-sm btn-link text-theme-green text-decoration-none p-0 fw-semibold">
                                <i class="bi bi-image me-1"></i>View Initial Reported Photo
                            </a>
                        </div>

                        <hr class="my-3 text-secondary opacity-25">

                        <h6 class="fw-bold text-dark mb-3"><i class="bi bi-wrench-adjustable text-theme-green me-1"></i>FIELD ACTIONS</h6>
                        <div class="d-grid d-sm-flex gap-2">
                            <button type="button" class="btn btn-theme-green btn-lg fw-bold py-3 flex-fill js-goto-view" data-view-target="complete">
                                <i class="bi bi-check-circle-fill me-2"></i>MARK AS COMPLETE
                            </button>
                            <button type="button" class="btn btn-outline-danger btn-lg fw-bold py-3 flex-fill js-goto-view" data-view-target="blocked">
                                <i class="bi bi-exclamation-triangle-fill me-2"></i>REPORT BLOCKER / ESCALATE
                            </button>
                        </div>
                        <small class="text-muted d-block mt-2" style="font-size: 0.74rem;">
                            <i class="bi bi-shield-check me-1 text-theme-green"></i>Mark as Complete submits your repair log with proof photo and sets the ticket to <strong>Pending Admin Verification</strong>. Only an admin can verify and close the ticket.
                        </small>
                    </div>

                    <!-- VIEW 2: COMPLETION FORM -->
                    <div id="viewComplete" hidden>
                        <button type="button" class="btn btn-link btn-sm text-theme-green text-decoration-none p-0 mb-3 js-back-quick">
                            <i class="bi bi-arrow-left me-1"></i>Back to ticket details
                        </button>
                        <h6 class="fw-bold text-dark mb-1"><i class="bi bi-check-circle-fill text-theme-green me-1"></i>Mark as Complete</h6>
                        <p class="small text-muted mb-3">Submitting sets this ticket to <strong>Pending Admin Verification</strong>. An admin reviews your proof photo before closure.</p>

                        <!-- Preview form: replace action="#" with your Laravel repair-log endpoint. -->
                        <form id="completeForm" action="#" method="POST" enctype="multipart/form-data">
                            @csrf
                            <!-- Status is determined by the action taken, not a manual picker. -->
                            <input type="hidden" name="status" value="pending_admin_verification">

                            <div class="mb-3">
                                <label for="actionTaken" class="form-label small fw-bold text-dark">Action Taken / Material Used <span class="text-danger">*</span></label>
                                <textarea class="form-control" id="actionTaken" name="action_taken" rows="3" placeholder="Describe actions taken..." required></textarea>
                            </div>

                            <div class="mb-1">
                                <label class="form-label small fw-bold text-dark">Proof Completion Photo <span class="text-danger">*</span></label>
                                <div class="p-3 text-center upload-area">
                                    <div class="d-flex justify-content-center gap-2 mb-2">
                                        <label class="btn btn-sm btn-theme-green fw-bold mb-0" for="completePhotoInput">
                                            <i class="bi bi-camera-fill me-1"></i>TAKE AFTER-REPAIR PHOTO
                                        </label>
                                        <label class="btn btn-sm btn-outline-secondary fw-semibold mb-0" for="completePhotoInput">
                                            <i class="bi bi-folder2-open me-1"></i>Choose File
                                        </label>
                                    </div>
                                    <span class="badge bg-success-subtle text-success border border-success p-2 small d-none" id="completePhotoBadge">
                                        <i class="bi bi-check-circle-fill me-1"></i><span id="completePhotoName"></span> (<span id="completePhotoSize"></span>)
                                    </span>
                                    <div>
                                        <button type="button" class="btn btn-link btn-sm text-danger p-0 small d-none" id="completePhotoRemove">
                                            <i class="bi bi-trash3 me-1"></i>Remove photo
                                        </button>
                                    </div>
                                    <input type="file" class="modal-file-input" id="completePhotoInput" name="proof_photo" accept="image/jpeg,image/png,image/webp" capture="environment" required>
                                </div>
                                <div class="small text-muted mt-1" style="font-size: 0.74rem;">JPG, PNG, or WEBP · Up to 10 MB · Required before admin verification.</div>
                            </div>
                        </form>
                    </div>

                    <!-- VIEW 3: BLOCKED / ESCALATION FORM -->
                    <div id="viewBlocked" hidden>
                        <button type="button" class="btn btn-link btn-sm text-theme-green text-decoration-none p-0 mb-3 js-back-quick">
                            <i class="bi bi-arrow-left me-1"></i>Back to ticket details
                        </button>
                        <h6 class="fw-bold text-dark mb-1"><i class="bi bi-exclamation-triangle-fill text-danger me-1"></i>Report Blocker / Escalate</h6>
                        <p class="small text-muted mb-3">The admin is notified immediately and can reassign, unblock, or escalate this ticket.</p>

                        <!-- Preview form: replace action="#" with your Laravel escalation endpoint. -->
                        <form id="blockedForm" action="#" method="POST">
                            @csrf
                            <!-- Status is determined by the action taken, not a manual picker. -->
                            <input type="hidden" name="status" value="blocked_escalated">

                            <div class="mb-3">
                                <label for="blockReason" class="form-label small fw-bold text-dark">Reason <span class="text-danger">*</span></label>
                                <select class="form-select" id="blockReason" name="block_reason" required>
                                    <option value="" selected disabled>Select a reason</option>
                                    <option value="no_materials">No materials available</option>
                                    <option value="no_budget">No budget approval</option>
                                    <option value="access_denied">Access denied or restricted</option>
                                    <option value="weather">Weather conditions</option>
                                    <option value="needs_contractor">Requires contractor / 3rd party</option>
                                    <option value="other">Other</option>
                                </select>
                            </div>

                            <div class="mb-1">
                                <label for="blockNote" class="form-label small fw-bold text-dark">Details <span class="text-muted fw-normal">(optional)</span></label>
                                <textarea class="form-control" id="blockNote" name="block_note" rows="3" placeholder="Add any details that help the admin act on this..."></textarea>
                            </div>
                        </form>
                    </div>

                </div>
                <div class="modal-footer border-0 pt-0">
                    <button type="button" class="btn btn-outline-secondary fw-semibold" data-bs-dismiss="modal" id="modalCancelBtn">Close</button>
                    <button type="submit" form="completeForm" class="btn btn-theme-green fw-bold px-4 modal-submit-btn" id="completeSubmitBtn" hidden>
                        <i class="bi bi-cloud-upload-fill me-2"></i>SUBMIT FOR ADMIN VERIFICATION
                    </button>
                    <button type="submit" form="blockedForm" class="btn btn-danger fw-bold px-4 modal-submit-btn" id="blockedSubmitBtn" hidden>
                        <i class="bi bi-send-fill me-2"></i>ESCALATE TICKET
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- TOAST -->
    <div class="toast-container position-fixed bottom-0 end-0 p-3">
        <div id="actionToast" class="toast align-items-center text-bg-dark border-0" role="alert" aria-live="polite" aria-atomic="true">
            <div class="d-flex">
                <div class="toast-body small" id="actionToastBody"></div>
                <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast" aria-label="Close"></button>
            </div>
        </div>
    </div>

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

    <!-- Bootstrap 5 JS (required for modals & toasts) -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        (function () {
            'use strict';

            /* ---------- toast ---------- */
            const toastEl = document.getElementById('actionToast');
            const toastBody = document.getElementById('actionToastBody');
            const toast = new bootstrap.Toast(toastEl, { delay: 4000 });
            function showToast(message) {
                toastBody.textContent = message;
                toast.show();
            }

            /* ---------- modal views ---------- */
            const ticketModalEl = document.getElementById('ticketModal');
            const views = {
                quick: document.getElementById('viewQuick'),
                complete: document.getElementById('viewComplete'),
                blocked: document.getElementById('viewBlocked')
            };
            const cancelBtn = document.getElementById('modalCancelBtn');
            const completeSubmitBtn = document.getElementById('completeSubmitBtn');
            const blockedSubmitBtn = document.getElementById('blockedSubmitBtn');
            let currentTicket = '';

            function showView(name) {
                Object.keys(views).forEach(function (key) {
                    views[key].hidden = key !== name;
                });
                completeSubmitBtn.hidden = name !== 'complete';
                blockedSubmitBtn.hidden = name !== 'blocked';
                cancelBtn.textContent = name === 'quick' ? 'Close' : 'Cancel';
            }

            function urgencyClass(level) {
                if (level === 'High') return 'bg-danger';
                if (level === 'Medium') return 'bg-dark text-white';
                return 'bg-secondary';
            }

            // Each opener button carries its ticket data + the starting view.
            function fillTicketModal(button) {
                currentTicket = button.dataset.ticket || '';
                document.getElementById('mqTicketId').textContent = 'TICKET #' + currentTicket;
                document.getElementById('mqHazard').textContent = button.dataset.hazard || '—';
                document.getElementById('mqLocation').textContent = button.dataset.location || '—';

                const coords = (button.dataset.coords || '').split(',');
                document.getElementById('mqCoords').textContent = coords.length === 2
                    ? 'Coordinates: Lat ' + coords[0].trim() + ', Lng ' + coords[1].trim()
                    : 'Coordinates: —';
                document.getElementById('mqMapsLink').href = 'https://www.google.com/maps?q=' + (button.dataset.coords || '');

                document.getElementById('mqDescription').textContent = '"' + (button.dataset.description || '—') + '"';

                const urgency = document.getElementById('mqUrgency');
                urgency.textContent = button.dataset.urgency || '—';
                urgency.className = 'badge ' + urgencyClass(button.dataset.urgency);
            }

            document.querySelectorAll('[data-ticket][data-view]').forEach(function (button) {
                button.addEventListener('click', function () {
                    fillTicketModal(button);
                    showView(button.dataset.view);
                });
            });

            // Quick view <-> form views.
            document.querySelectorAll('.js-goto-view').forEach(function (button) {
                button.addEventListener('click', function () {
                    showView(button.dataset.viewTarget);
                });
            });
            document.querySelectorAll('.js-back-quick').forEach(function (button) {
                button.addEventListener('click', function () {
                    showView('quick');
                });
            });

            /* ---------- active ticket badge ---------- */
            const activeTicketBadge = document.getElementById('activeTicketBadge');
            function setActiveBadge(status) {
                if (status === 'pending') {
                    activeTicketBadge.className = 'badge fs-6 bg-light text-dark border border-secondary';
                    activeTicketBadge.innerHTML = '<i class="bi bi-hourglass-split me-1"></i>PENDING ADMIN VERIFICATION';
                } else if (status === 'blocked') {
                    activeTicketBadge.className = 'badge fs-6 bg-danger';
                    activeTicketBadge.innerHTML = '<i class="bi bi-exclamation-triangle-fill me-1"></i>BLOCKED / ESCALATED';
                }
            }

            /* ---------- forms ---------- */
            const completeForm = document.getElementById('completeForm');
            const blockedForm = document.getElementById('blockedForm');
            const completePhotoInput = document.getElementById('completePhotoInput');
            const completePhotoBadge = document.getElementById('completePhotoBadge');
            const completePhotoRemove = document.getElementById('completePhotoRemove');

            function showCompletePhoto(file) {
                if (!file) return;
                if (!['image/jpeg', 'image/png', 'image/webp'].includes(file.type) || file.size > 10 * 1024 * 1024) {
                    completePhotoInput.value = '';
                    alert('Choose a JPG, PNG, or WEBP image under 10 MB.');
                    return;
                }
                document.getElementById('completePhotoName').textContent = file.name;
                document.getElementById('completePhotoSize').textContent = (file.size / 1024 / 1024).toFixed(2) + ' MB';
                completePhotoBadge.classList.remove('d-none');
                completePhotoRemove.classList.remove('d-none');
            }
            completePhotoInput.addEventListener('change', function () {
                showCompletePhoto(completePhotoInput.files[0]);
            });
            completePhotoRemove.addEventListener('click', function () {
                completePhotoInput.value = '';
                completePhotoBadge.classList.add('d-none');
                completePhotoRemove.classList.add('d-none');
            });

            /* ---------- dirty-guard on modal close ---------- */
            function isDirty() {
                return document.getElementById('actionTaken').value.trim() !== ''
                    || completePhotoInput.files.length > 0
                    || document.getElementById('blockReason').value !== ''
                    || document.getElementById('blockNote').value.trim() !== '';
            }
            ticketModalEl.addEventListener('hide.bs.modal', function (event) {
                if (ticketModalEl.dataset.submitted === '1') return;
                if (isDirty() && !window.confirm('Discard unsaved changes?')) {
                    event.preventDefault();
                }
            });
            ticketModalEl.addEventListener('hidden.bs.modal', function () {
                if (ticketModalEl.dataset.submitted === '1') {
                    completeForm.reset();
                    blockedForm.reset();
                    completePhotoBadge.classList.add('d-none');
                    completePhotoRemove.classList.add('d-none');
                    delete ticketModalEl.dataset.submitted;
                }
            });

            /* ---------- demo submissions (replace with Laravel routes) ---------- */
            completeForm.addEventListener('submit', function (event) {
                event.preventDefault();
                if (!completeForm.checkValidity()) {
                    completeForm.reportValidity();
                    return;
                }
                ticketModalEl.dataset.submitted = '1';
                bootstrap.Modal.getInstance(ticketModalEl).hide();
                if (currentTicket === 'CVC-2026-104') setActiveBadge('pending');
                showToast('Repair log submitted for ' + currentTicket + '. Status: Pending Admin Verification.');
            });

            blockedForm.addEventListener('submit', function (event) {
                event.preventDefault();
                if (!blockedForm.checkValidity()) {
                    blockedForm.reportValidity();
                    return;
                }
                ticketModalEl.dataset.submitted = '1';
                bootstrap.Modal.getInstance(ticketModalEl).hide();
                if (currentTicket === 'CVC-2026-104') setActiveBadge('blocked');
                showToast('Ticket ' + currentTicket + ' escalated. Admin has been notified.');
            });
        })();
    </script>
</body>

</html>