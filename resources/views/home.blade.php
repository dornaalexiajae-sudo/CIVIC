<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>HOME | CivicPatrol Panabo City Hazard & Repair Tracker </title>
    <meta name="description" content="CivicPatrol is Panabo City's official hazard reporting and repair tracking portal. Report streetlights, drainage, road damage and more — then track fixes in real time.">
    <meta property="og:title" content="CivicPatrol - Panabo City Hazard & Repair Tracker">
    <meta property="og:description" content="Report city hazards. Track fixes in real time. Official municipal portal of Panabo City.">
    <meta property="og:type" content="website">
    {{-- <link rel="icon" href="/favicon.ico"> --}}
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <!-- Leaflet (for the live map) -->
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css">

    <!-- Preload hero image for faster first paint -->
    <link rel="preload" as="image" href="/images/herofinal.jpg">

    <style>
        /* ============================================================
       SINGLE DESIGN SYSTEM — merged from previous duplicate blocks
       ============================================================ */
        :root {
            --brand-green: #16804a;
            --brand-green-dark: #11663a;
            --brand-green-light: #eaf5ed;
            --brand-black: #12231b;
            --brand-dark-gray: #193329;
            --brand-white: #ffffff;
            --brand-offwhite: #f4f7f4;
            --brand-lime: #b8e986;
        }

        body {
            font-family: system-ui, -apple-system, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif;
            color: #1b2a21;
            background: #f4f7f4;
            line-height: 1.65;
            -webkit-font-smoothing: antialiased;
            overflow-x: hidden;
        }

        a,
        button,
        .custom-zoom-card,
        .hover-glow {
            -webkit-tap-highlight-color: transparent;
        }

        a:focus-visible,
        button:focus-visible,
        input:focus-visible {
            outline: 3px solid rgba(22, 128, 74, .45);
            outline-offset: 3px;
        }

        html {
            scroll-behavior: smooth;
        }

        /* Scrollbar — webkit + Firefox */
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

        * {
            scrollbar-width: thin;
            scrollbar-color: var(--brand-green) var(--brand-black);
        }

        /* ============================================================
       NAVBAR
       ============================================================ */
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
            color: var(--brand-lime) !important;
        }

        .nav-link {
            font-weight: 550;
            transition: color 0.2s ease-in-out;
        }

        .nav-link:hover,
        .nav-link:focus-visible {
            color: var(--brand-lime) !important;
        }

        .navbar .btn-success {
            color: #10251a;
            background: var(--brand-lime);
            border-color: var(--brand-lime);
        }

        .navbar .btn-success:hover {
            color: #10251a;
            background: #c9f39f;
            border-color: #c9f39f;
        }

        /* Match the About page's Admin / Tech Login pill button. */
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

        /* ============================================================
       SECTIONS
       ============================================================ */
        .section-dark,
        .section-white,
        .section-offwhite,
        .section-accent-green {
            padding: clamp(3.5rem, 7vw, 5.75rem) 0;
            transition: background-color 0.5s ease;
        }

        .section-white {
            background: #fff;
            color: var(--brand-black);
        }

        .section-offwhite {
            background: #f4f7f4;
            color: var(--brand-black);
        }

        .section-dark {
            background: #12231b;
            color: var(--brand-white);
        }

        .section-accent-green {
            background: linear-gradient(145deg, #14271e 0%, #19372a 55%, #183e2b 100%);
            color: var(--brand-white);
            border-top: 1px solid rgba(184, 233, 134, .17);
            border-bottom: 1px solid rgba(184, 233, 134, .17);
        }

        .section-accent-green .text-success {
            color: var(--brand-lime) !important;
        }

        .section-accent-green .btn-success {
            color: #10251a;
            background: var(--brand-lime);
            border-color: var(--brand-lime);
        }

        .section-accent-green .btn-success:hover {
            color: #10251a;
            background: #c9f39f;
            border-color: #c9f39f;
        }

        .section-white h2,
        .section-offwhite h2 {
            letter-spacing: -.035em;
        }

        .section-white .lead,
        .section-offwhite .lead {
            line-height: 1.65;
        }

        /* ============================================================
       HERO — left aligned (removed conflicting text-center class)
       ============================================================ */
        .hero-section {
            min-height: 540px;
            padding: 150px 0 110px;
            background-image: linear-gradient(105deg, rgba(12, 29, 21, .91), rgba(12, 29, 21, .58)), url('/images/herofinal.jpg');
            background-position: center;
            background-size: cover;
            border-bottom: 3px solid var(--brand-green);
            display: flex;
            align-items: center;
            text-align: left;
        }

        .hero-section .container {
            position: relative;
        }

        .hero-section .container::before {
            position: absolute;
            top: -35px;
            left: 12px;
            width: 54px;
            height: 4px;
            content: "";
            background: var(--brand-lime);
            border-radius: 99px;
        }

        .hero-section .col-lg-9 {
            max-width: 850px;
        }

        .hero-section .badge {
            color: #10251a !important;
            background: var(--brand-lime) !important;
            letter-spacing: .11em;
        }

        .hero-section h1 {
            max-width: 780px;
            font-size: clamp(2.55rem, 5.4vw, 4.55rem);
            line-height: 1.06;
            letter-spacing: -.045em;
        }

        .hero-section p {
            max-width: 640px;
            color: rgba(255, 255, 255, .81) !important;
            line-height: 1.65;
        }

        .hero-section .btn {
            border-radius: 10px;
            transition: transform .2s ease, box-shadow .2s ease, background-color .2s ease;
        }

        .hero-section .btn-success {
            color: #10251a;
            background: var(--brand-lime);
            border-color: var(--brand-lime);
        }

        .hero-section .btn-success:hover {
            color: #10251a;
            background: #c9f39f;
            border-color: #c9f39f;
        }

        .hero-section .btn-outline-light:hover {
            background-color: var(--brand-white);
            color: var(--brand-black);
            transform: translateY(-2px);
        }

        /* ============================================================
       ZOOM CARDS
       ============================================================ */
        .custom-zoom-card {
            position: relative;
            height: 280px;
            overflow: hidden;
            border: 1px solid rgba(255, 255, 255, .13);
            border-radius: 16px;
            box-shadow: 0 12px 28px rgba(0, 0, 0, .19) !important;
            transition: transform 0.4s cubic-bezier(0.165, 0.84, 0.44, 1), box-shadow 0.4s ease;
            cursor: pointer;
        }

        .custom-zoom-card img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            filter: saturate(.88);
            transition: transform 0.6s cubic-bezier(0.165, 0.84, 0.44, 1);
        }

        .custom-zoom-card:hover img {
            transform: scale(1.1);
        }

        .custom-zoom-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 12px 24px rgba(25, 135, 84, 0.3) !important;
            border-color: var(--brand-green);
        }

        .card-img-overlay-custom {
            position: absolute;
            inset: 0;
            background: linear-gradient(to top, rgba(0, 0, 0, 0.95) 10%, rgba(0, 0, 0, 0.4) 60%, transparent 100%);
            display: flex;
            flex-direction: column;
            justify-content: flex-end;
            padding: 1.4rem;
            color: var(--brand-white);
            transition: background 0.3s ease;
        }

        .custom-zoom-card:hover .card-img-overlay-custom {
            background: linear-gradient(to top, rgba(0, 0, 0, 0.98) 20%, rgba(25, 135, 84, 0.5) 100%);
        }

        .card-img-overlay-custom .card-title {
            color: var(--brand-lime) !important;
            letter-spacing: -.015em;
        }

        .card-img-overlay-custom .card-text {
            max-width: 31ch;
            line-height: 1.55;
        }

        /* ============================================================
       MISC COMPONENTS
       ============================================================ */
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

        .hover-glow {
            border-radius: 14px;
            transition: transform 0.3s ease, box-shadow 0.3s ease, border-color 0.3s ease;
        }

        .hover-glow:hover {
            transform: translateY(-4px);
            box-shadow: 0 8px 20px rgba(14, 42, 25, .13);
            border-color: var(--brand-green) !important;
        }

        .card {
            border-radius: 14px;
        }

        .card-header {
            border-top-left-radius: 14px !important;
            border-top-right-radius: 14px !important;
        }

        /* About images — pure CSS hover instead of inline JS */
        .about-img {
            transition: transform 0.5s ease;
        }

        .about-img:hover {
            transform: scale(1.03);
        }

        /* ============================================================
       INFINITE SCROLL — seamless loop (two identical halves)
       ============================================================ */
        .infinite-scroll-container {
            height: 340px;
            overflow: hidden;
            position: relative;
            mask-image: linear-gradient(to bottom, transparent, #000 7%, #000 93%, transparent);
        }

        .infinite-scroll-content {
            animation: scrollUp 18s linear infinite;
        }

        .infinite-scroll-container:hover .infinite-scroll-content,
        .infinite-scroll-container:focus-within .infinite-scroll-content {
            animation-play-state: paused;
        }

        .infinite-scroll-content>div>div {
            border-radius: 11px;
        }

        @keyframes scrollUp {
            0% {
                transform: translateY(0);
            }

            100% {
                transform: translateY(-50%);
            }
        }

        /* ============================================================
       MAP / TRACKING / REVIEWS / FOOTER
       ============================================================ */
        #homeMap {
            height: 372px;
            min-height: 320px;
            width: 100%;
            z-index: 1;
        }

        .map-fallback {
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            text-align: center;
            padding: 3rem;
            background: #f4f7f4;
            height: 100%;
            min-height: 320px;
        }

        #tracking-section {
            scroll-margin-top: 92px;
        }

        #tracking-section .card {
            border-radius: 16px;
        }

        #tracking-section .form-control {
            min-height: 54px;
            color: #1b2a21 !important;
            background: #fff !important;
            border: 1px solid #d9e3da !important;
            border-radius: 10px;
        }

        #tracking-section .form-control::placeholder {
            color: #77867b !important;
            opacity: 1;
        }

        #tracking-section .btn {
            min-height: 54px;
            border-radius: 10px;
        }

        #reviewCarousel .card {
            border-radius: 16px;
            background: #193329 !important;
        }

        #reviewCarousel .carousel-item {
            padding: 0 38px;
        }

        #reviewCarousel .carousel-control-prev {
            left: -5px;
        }

        #reviewCarousel .carousel-control-next {
            right: -5px;
        }

        footer {
            background: #10231a !important;
        }

        footer .navbar-brand .text-success {
            color: var(--brand-lime) !important;
        }

        .footer-link {
            color: rgba(255, 255, 255, 0.5);
            text-decoration: none;
            transition: color 0.2s ease-in-out;
        }

        .footer-link:hover {
            color: var(--brand-lime) !important;
            text-decoration: underline;
        }

        /* Keep Quick Links in the shared footer un-underlined in every state. */
        body > footer .col-lg-2 .footer-link,
        body > footer .col-lg-2 .footer-link:hover,
        body > footer .col-lg-2 .footer-link:focus,
        body > footer .col-lg-2 .footer-link:focus-visible {
            text-decoration: none !important;
        }

        .hover-green {
            transition: color 0.2s ease-in-out;
        }

        .hover-green:hover {
            color: var(--brand-lime) !important;
            text-decoration: underline !important;
        }

        /* ============================================================
       SCROLL REVEAL — hidden only when JS is confirmed available
       ============================================================ */
        .reveal {
            opacity: 1;
            transform: none;
        }

        .js-reveal .reveal {
            opacity: 0;
            transform: translateY(22px);
            transition: all 0.8s cubic-bezier(0.165, 0.84, 0.44, 1);
        }

        .js-reveal .reveal.active {
            opacity: 1;
            transform: translateY(0);
        }

        /* Alternate sections toward the center, then cascade cards like rainfall. */
        .js-reveal .reveal.reveal-from-left {
            transform: translate3d(-34px, 16px, 0);
        }
        .js-reveal .reveal.reveal-from-right {
            transform: translate3d(34px, 16px, 0);
        }
        .js-reveal .reveal.reveal-from-left.active,
        .js-reveal .reveal.reveal-from-right.active {
            transform: translate3d(0, 0, 0);
        }
        .js-reveal .reveal .cascade-item {
            opacity: 0;
            transform: translate3d(var(--cascade-x, 0), -22px, 0) scale(.985);
            transition: opacity .55s cubic-bezier(.2, .7, .25, 1),
                        transform .68s cubic-bezier(.2, .7, .25, 1);
            transition-delay: var(--cascade-delay, 0ms);
        }
        .js-reveal .reveal.active .cascade-item {
            opacity: 1;
            transform: translate3d(0, 0, 0) scale(1);
        }

        /* ============================================================
       SMOOTH INTERACTION TRANSITIONS
       ============================================================ */
        :where(a, button, .btn, .nav-link, .navbar-brand, .form-control, .form-select,
               .accordion-button, .carousel-control-prev, .carousel-control-next,
               .hover-glow, .custom-zoom-card, .footer-link, .hover-green) {
            transition-duration: .24s;
            transition-timing-function: cubic-bezier(.2, .7, .25, 1);
        }

        :where(a, button, .btn, .nav-link, .navbar-brand, .form-control, .form-select,
               .accordion-button, .carousel-control-prev, .carousel-control-next,
               .hover-glow, .custom-zoom-card, .footer-link, .hover-green) {
            transition-property: color, background-color, border-color, box-shadow, transform, opacity;
        }

        .btn:not(:disabled):hover,
        .btn:not(:disabled):focus-visible {
            transform: translateY(-2px);
        }

        .form-control,
        .form-select {
            transition-property: border-color, box-shadow, background-color;
            transition-duration: .2s;
            transition-timing-function: ease;
        }

        /* ============================================================
       RESPONSIVE
       ============================================================ */
        @media (max-width: 767.98px) {
            .navbar {
                min-height: 66px;
            }

            .hero-section {
                min-height: 490px;
                padding: 125px 0 78px;
                text-align: center;
            }

            .hero-section .container::before {
                left: 50%;
                transform: translateX(-50%);
            }

            .hero-section .btn {
                padding: .85rem 1.1rem !important;
                font-size: 1rem;
            }

            .section-white .d-flex.gap-4,
            .section-white .d-flex.gap-4>div {
                align-items: flex-start !important;
            }

            .custom-zoom-card {
                height: 250px;
            }
        }

        @media (max-width: 575.98px) {
            .hero-section {
                min-height: 460px;
                padding: 112px 0 66px;
            }

            .hero-section h1 {
                font-size: clamp(2.35rem, 11vw, 3.2rem);
            }

            .hero-section .d-flex.gap-3 {
                gap: .7rem !important;
            }

            .hero-section .btn {
                width: 100%;
            }

            .section-white .d-flex.gap-4 {
                flex-direction: column;
                gap: 1rem !important;
            }

            .custom-zoom-card {
                height: 235px;
            }

            #reviewCarousel .carousel-item {
                padding: 0 20px;
            }

            #reviewCarousel .carousel-control-prev {
                left: -12px;
            }

            #reviewCarousel .carousel-control-next {
                right: -12px;
            }
        }

        /* ============================================================
       REDUCED MOTION
       ============================================================ */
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

            .reveal,
            .js-reveal .reveal {
                opacity: 1;
                transform: none;
            }

            .infinite-scroll-content {
                animation: none !important;
            }
        }
    </style>
</head>

<body class="d-flex flex-column min-vh-100">

    <!-- NAVBAR -->
    <x-navbar />

    <!-- HERO SECTION -->
    <header class="hero-section text-white">
        <div class="container">
            <div class="row">
                <div class="col-lg-9 reveal">
                    <span class="badge mb-3 px-3 py-2 text-uppercase fw-bold">HAZARD PREVENTION PORTAL</span>
                    <h1 class="display-4 fw-bold mb-3">Report City Hazards. Track Fixes in Real-Time.</h1>
                    <p class="lead mb-4 fs-5">
                        Help keep Panabo City safe, well-lit, and fully functional by connecting directly with field repair crews.
                    </p>
                    <div class="d-flex gap-3 flex-wrap">
                        <a href="{{ url('/report') }}" class="btn btn-success btn-lg px-4 py-3 fw-bold">
                            <i class="bi bi-plus-circle me-2"></i>Report an Issue Now
                        </a>
                        <a href="#tracking-section" class="btn btn-outline-light btn-lg px-4 py-3 fw-semibold">
                            <i class="bi bi-search me-2"></i>Track Your Ticket
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </header>

    <main>

        <!-- 1. ABOUT / SYSTEM HEADER -->
        <section class="section-white">
            <div class="container reveal">
                <div class="row align-items-center g-5">
                    <div class="col-lg-6">
                        <span class="text-success fw-bold text-uppercase small">About CivicPatrol</span>
                        <h2 class="fw-bold text-dark mb-3 display-6">Empowering Citizens for a Safer Panabo City</h2>
                        <p class="text-secondary fs-6 lead">
                            CivicPatrol is an official municipal asset management and report tracking platform designed to streamline communication between Panabo City residents and the Local Government Unit (LGU).
                        </p>
                        <p class="text-secondary fs-6">
                            By capturing geo-tagged locations and issue details directly from field submissions, our system accelerates repair dispatch times, tracks resolution SLAs, and enforces LGU accountability through direct proof-of-repair uploads.
                        </p>
                        <div class="d-flex gap-4 mt-4">
                            <div class="d-flex align-items-center">
                                <i class="bi bi-geo-alt-fill text-success fs-2 me-2"></i>
                                <span class="fw-bold text-dark">GPS Location Tagging</span>
                            </div>
                            <div class="d-flex align-items-center">
                                <i class="bi bi-clock-history text-success fs-2 me-2"></i>
                                <span class="fw-bold text-dark">Real-Time Ticket Tracking</span>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-6">
                        <div class="overflow-hidden rounded shadow-lg">
                            <img src="/images/panabo.jpg" alt="Aerial view of Panabo City" loading="lazy"
                                class="img-fluid rounded hover-glow w-100 about-img">
                        </div>
                    </div>
                </div>

                <div class="row align-items-center g-5 mt-4">
                    <div class="col-lg-6 order-lg-2">
                        <span class="text-success fw-bold text-uppercase small">Why CivicPatrol</span>
                        <h2 class="fw-bold text-dark mb-3 display-6">Focusing on Community Impact & Transparency</h2>
                        <p class="text-secondary fs-6 lead">
                            CivicPatrol bridges the gap between public vigilance and LGU response. By modernizing issue reporting, we eliminate administrative delays and ensure every barangay concern is logged with complete transparency.
                        </p>
                        <p class="text-secondary fs-6">
                            By leveraging real-time public feedback and data-driven field dispatch, we aim to build resilient public infrastructure that supports economic progress and elevates civic pride.
                        </p>
                        <div class="d-flex gap-4 mt-4">
                            <div class="d-flex align-items-center">
                                <i class="bi bi-people-fill text-success fs-2 me-2"></i>
                                <span class="fw-bold text-dark">Community-Driven</span>
                            </div>
                            <div class="d-flex align-items-center">
                                <i class="bi bi-building-check text-success fs-2 me-2"></i>
                                <span class="fw-bold text-dark">LGU Accountability</span>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-6 order-lg-1">
                        <div class="overflow-hidden rounded shadow-lg">
                            <img src="/images/community.jpg" alt="Panabo City community members at a public gathering" loading="lazy"
                                class="img-fluid rounded hover-glow w-100 about-img">
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- 2. REPORTING CATEGORIES -->
        <section class="section-accent-green">
            <div class="container reveal">
                <div class="text-center mb-5">
                    <span class="text-success fw-bold text-uppercase small">Reporting Categories</span>
                    <h2 class="fw-bold text-white display-6">What Can You Report?</h2>
                    <p class="text-light opacity-75">Select a category to view the common infrastructure issues we handle.</p>
                </div>

                <div class="row g-4">
                    <div class="col-md-4 col-sm-6">
                        <div class="card custom-zoom-card shadow">
                            <img src="/images/streetlight.jpg" alt="Streetlight at night" loading="lazy">
                            <div class="card-img-overlay-custom">
                                <h5 class="card-title fw-bold"><i class="bi bi-lightbulb me-2"></i>Streetlights</h5>
                                <p class="card-text small opacity-90">Pole ID tags, broken bulbs, and exposed wiring hazards.</p>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-4 col-sm-6">
                        <div class="card custom-zoom-card shadow">
                            <img src="/images/cloggeddrainage.jpg" alt="Clogged drainage canal" loading="lazy">
                            <div class="card-img-overlay-custom">
                                <h5 class="card-title fw-bold"><i class="bi bi-water me-2"></i>Drainage / Floods</h5>
                                <p class="card-text small opacity-90">Clogged culverts, broken canal covers, and standing water.</p>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-4 col-sm-6">
                        <div class="card custom-zoom-card shadow">
                            <img src="/images/road.jpg" alt="Damaged asphalt road with potholes" loading="lazy">
                            <div class="card-img-overlay-custom">
                                <h5 class="card-title fw-bold"><i class="bi bi-cone-striped me-2"></i>Damaged Roads</h5>
                                <p class="card-text small opacity-90">Severe potholes, asphalt cracks, and missing manhole covers.</p>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-4 col-sm-6">
                        <div class="card custom-zoom-card shadow">
                            <img src="/images/trees.jpg" alt="Fallen tree blocking a road" loading="lazy">
                            <div class="card-img-overlay-custom">
                                <h5 class="card-title fw-bold"><i class="bi bi-tree me-2"></i>Fallen Trees</h5>
                                <p class="card-text small opacity-90">Obstructive branches, storm-damaged trees, and sidewalk blockages.</p>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-4 col-sm-6">
                        <div class="card custom-zoom-card shadow">
                            <img src="/images/debris.jpg" alt="Storm debris on a public road" loading="lazy">
                            <div class="card-img-overlay-custom">
                                <h5 class="card-title fw-bold"><i class="bi bi-trash me-2"></i>Manmade Issues</h5>
                                <p class="card-text small opacity-90">Landslide debris, post-disaster cleanup, and emergency access hazards.</p>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-4 col-sm-6">
                        <div class="card custom-zoom-card shadow">
                            <img src="/images/others.jpg" alt="Other public safety hazards" loading="lazy">
                            <div class="card-img-overlay-custom">
                                <h5 class="card-title fw-bold"><i class="bi bi-exclamation-triangle me-2"></i>Other Hazards</h5>
                                <p class="card-text small opacity-90">Road debris, public property damage, and safety risks.</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="text-center mt-5">
                    <a href="{{ url('/about') }}" class="btn btn-success btn-lg px-5 fw-bold shadow">Learn More</a>
                </div>
            </div>
        </section>

        <!-- 3. LIVE MAP & SOLVED ISSUES TRACKER -->
        <section class="section-offwhite">
            <div class="container reveal">
                <div class="text-center mb-4">
                    <h2 class="fw-bold text-dark">Live Map & Fixed Issues Tracker</h2>
                    <p class="text-muted">Real-time status of community-reported infrastructure resolutions</p>
                </div>
                <div class="row g-4">
                    <!-- Left: Solved issues feed -->
                    <div class="col-lg-5">
                        <div class="card shadow-sm border-0 h-100 hover-glow">
                            <div class="card-header bg-success text-white fw-bold py-3 d-flex align-items-center justify-content-between">
                                <span><i class="bi bi-check-circle-fill me-2"></i>Recently Solved Issues</span>
                                <span class="badge bg-white text-success">Live Updates</span>
                            </div>
                            <div class="card-body p-3">
                                <div class="infinite-scroll-container">
                                    <div class="infinite-scroll-content d-flex flex-column gap-3">
                                        {{-- First half of the loop --}}
                                        <div>
                                            @foreach([
                                            ['barangay' => 'Brgy. Gredu', 'title' => 'Broken Streetlight Repaired', 'date' => 'Sept 18, 2026'],
                                            ['barangay' => 'Brgy. Sto. Niño', 'title' => 'Clogged Canal Cleaned', 'date' => 'Sept 17, 2026'],
                                            ['barangay' => 'Brgy. San Francisco', 'title' => 'Pothole Asphalt Sealed', 'date' => 'Sept 16, 2026'],
                                            ['barangay' => 'Brgy. New Pandan', 'title' => 'Fallen Tree Cleared', 'date' => 'Sept 15, 2026'],
                                            ['barangay' => 'Brgy. Cacao', 'title' => 'Drainage Cover Replaced', 'date' => 'Sept 14, 2026'],
                                            ] as $issue)
                                            <div class="border border-success-subtle rounded p-3 bg-white shadow-sm mb-3">
                                                <div class="d-flex justify-content-between align-items-center mb-1">
                                                    <span class="badge bg-success">SOLVED</span>
                                                    <small class="text-muted fw-bold">{{ $issue['barangay'] }}</small>
                                                </div>
                                                <h6 class="fw-bold text-dark mb-1">{{ $issue['title'] }}</h6>
                                                <small class="text-muted d-block"><i class="bi bi-calendar-check me-1"></i>Fixed on: {{ $issue['date'] }}</small>
                                            </div>
                                            @endforeach
                                        </div>
                                        {{-- Second half: identical copy, hidden from screen readers, for the seamless -50% loop --}}
                                        <div aria-hidden="true">
                                            @foreach([
                                            ['barangay' => 'Brgy. Gredu', 'title' => 'Broken Streetlight Repaired', 'date' => 'Sept 18, 2026'],
                                            ['barangay' => 'Brgy. Sto. Niño', 'title' => 'Clogged Canal Cleaned', 'date' => 'Sept 17, 2026'],
                                            ['barangay' => 'Brgy. San Francisco', 'title' => 'Pothole Asphalt Sealed', 'date' => 'Sept 16, 2026'],
                                            ['barangay' => 'Brgy. New Pandan', 'title' => 'Fallen Tree Cleared', 'date' => 'Sept 15, 2026'],
                                            ['barangay' => 'Brgy. Cacao', 'title' => 'Drainage Cover Replaced', 'date' => 'Sept 14, 2026'],
                                            ] as $issue)
                                            <div class="border border-success-subtle rounded p-3 bg-white shadow-sm mb-3">
                                                <div class="d-flex justify-content-between align-items-center mb-1">
                                                    <span class="badge bg-success">SOLVED</span>
                                                    <small class="text-muted fw-bold">{{ $issue['barangay'] }}</small>
                                                </div>
                                                <h6 class="fw-bold text-dark mb-1">{{ $issue['title'] }}</h6>
                                                <small class="text-muted d-block"><i class="bi bi-calendar-check me-1"></i>Fixed on: {{ $issue['date'] }}</small>
                                            </div>
                                            @endforeach
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Right: Live map -->
                    <div class="col-lg-7">
                        <div class="card shadow-sm border-0 h-100 hover-glow">
                            <div class="card-header bg-white d-flex justify-content-between align-items-center py-3 border-bottom">
                                <h5 class="fw-bold mb-0 text-dark">
                                    <i class="bi bi-map-fill text-success me-2"></i>Panabo City Geolocation Map
                                </h5>
                                <a href="{{ url('/map') }}" class="btn btn-sm btn-outline-success fw-bold">Open Full Map</a>
                            </div>
                            <div class="card-body p-0">
                                <div id="homeMap"></div>
                                <noscript>
                                    <div class="map-fallback">
                                        <i class="bi bi-geo-alt-fill text-success display-3 mb-2"></i>
                                        <h6 class="fw-bold text-dark mb-1">Map requires JavaScript</h6>
                                        <p class="text-muted small mb-0">Enable JavaScript to view the interactive hazard map, or use the Full Map page.</p>
                                    </div>
                                </noscript>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- 4. RESIDENT REVIEWS -->
        <section class="section-dark">
            <div class="container reveal">
                <h4 class="fw-bold mb-4 text-white text-center">What Residents Say</h4>
                <div id="reviewCarousel" class="carousel slide" data-bs-ride="carousel">
                    <div class="carousel-inner">
                        @php
                        $reviews = [
                        [
                        'quote' => 'Reported a broken street lamp outside our neighborhood in Brgy. Gredu. The crew arrived and replaced the fixture in less than 48 hours!',
                        'name' => 'John Mark Genite',
                        'role' => 'Panabo City Resident',
                        ],
                        [
                        'quote' => 'Tracking the status with my reference code gave me complete peace of mind. You can actually see photo evidence after the fix is completed.',
                        'name' => 'Alexia Jae S. Dorna',
                        'role' => 'Local Business Owner',
                        ],
                        [
                        'quote' => 'The clogged canal near our market flooded every rainy season. After reporting it here, the LGU cleared it and the water finally flows properly.',
                        'name' => 'Rene Villanueva',
                        'role' => 'Brgy. Sto. Niño Resident',
                        ],
                        [
                        'quote' => 'As a barangay official, this system cut our complaint log processing time in half. Everything is documented and transparent from day one.',
                        'name' => 'Ma. Lourdes Seno',
                        'role' => 'Barangay Kagawad',
                        ],
                        ];
                        @endphp
                        @foreach($reviews as $index => $review)
                        <div class="carousel-item {{ $index === 0 ? 'active' : '' }}">
                            <div class="row justify-content-center">
                                <div class="col-md-8">
                                    <div class="card text-white border-secondary p-4 text-center hover-glow">
                                        <div class="mb-3 text-warning">
                                            <i class="bi bi-star-fill fs-5"></i>
                                            <i class="bi bi-star-fill fs-5"></i>
                                            <i class="bi bi-star-fill fs-5"></i>
                                            <i class="bi bi-star-fill fs-5"></i>
                                            <i class="bi bi-star-fill fs-5"></i>
                                        </div>
                                        <p class="fst-italic text-light fs-6">"{{ $review['quote'] }}"</p>
                                        <h6 class="fw-bold text-success mb-0">— {{ $review['name'] }}</h6>
                                        <small class="text-muted">{{ $review['role'] }}</small>
                                    </div>
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </div>

                    <button class="carousel-control-prev" type="button" data-bs-target="#reviewCarousel" data-bs-slide="prev">
                        <span class="carousel-control-prev-icon bg-success rounded-circle p-3" aria-hidden="true"></span>
                        <span class="visually-hidden">Previous</span>
                    </button>
                    <button class="carousel-control-next" type="button" data-bs-target="#reviewCarousel" data-bs-slide="next">
                        <span class="carousel-control-next-icon bg-success rounded-circle p-3" aria-hidden="true"></span>
                        <span class="visually-hidden">Next</span>
                    </button>
                </div>
            </div>
        </section>

        <!-- 5. TICKET TRACKER -->
        <section id="tracking-section" class="section-accent-green">
            <div class="container reveal">
                <div class="card border-0 p-4 bg-dark text-white shadow-lg border-start border-success border-4 hover-glow">
                    <div class="card-body">
                        <h5 class="fw-bold mb-3 text-white">
                            <i class="bi bi-search text-success me-2"></i>Already reported an issue?
                        </h5>
                        <form class="row g-3 align-items-center" action="{{ url('/track') }}" method="GET">
                            <div class="col-md-9">
                                <label for="ticket_code" class="visually-hidden">Ticket code</label>
                                <input type="text" id="ticket_code" name="ticket_code"
                                    class="form-control form-control-lg bg-black text-white border-secondary"
                                    placeholder="Enter Code (e.g., CVC-2026-890)" required>
                            </div>
                            <div class="col-md-3">
                                <button type="submit" class="btn btn-success btn-lg w-100 fw-bold">Track Status</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </section>

    </main>

    <!-- FOOTER -->
    <x-footer/>

    
    <!-- Bootstrap 5 JS Bundle -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <!-- Leaflet JS -->
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>

    <!-- Reveal animations -->
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            const reveals = document.querySelectorAll(".reveal");
            const reduceMotion = window.matchMedia("(prefers-reduced-motion: reduce)").matches;

            if (reduceMotion || !("IntersectionObserver" in window)) {
                reveals.forEach((reveal) => reveal.classList.add("active"));
                return;
            }

            /* Set up motion classes before enabling hidden/reveal styles. */
            reveals.forEach((reveal, revealIndex) => {
                reveal.classList.add(revealIndex % 2 === 0 ? "reveal-from-left" : "reveal-from-right");

                const items = [...new Set(reveal.querySelectorAll(
                    ".row > [class*='col-'], .custom-zoom-card, .card.hover-glow"
                ))];
                const midpoint = (items.length - 1) / 2;
                items.forEach((item, itemIndex) => {
                    item.classList.add("cascade-item");
                    item.style.setProperty("--cascade-delay", `${Math.min(itemIndex, 5) * 95}ms`);
                    item.style.setProperty("--cascade-x", itemIndex < midpoint ? "-16px" : "16px");
                });
            });

            document.documentElement.classList.add("js-reveal");
            const observer = new IntersectionObserver((entries, currentObserver) => {
                entries.forEach((entry) => {
                    if (entry.isIntersecting) {
                        entry.target.classList.add("active");
                        currentObserver.unobserve(entry.target);
                    }
                });
            }, {
                threshold: 0.12,
                rootMargin: "0px 0px -35px 0px"
            });

            reveals.forEach((reveal) => observer.observe(reveal));
        });
    </script>

    <!-- Live map (dark theme tiles to match the site palette) -->
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            const mapEl = document.getElementById("homeMap");
            if (!mapEl || typeof L === "undefined") return;

            // Panabo City, Davao del Norte
            const panaboCenter = [7.2906, 125.5216];

            const map = L.map("homeMap", {
                scrollWheelZoom: false
            }).setView(panaboCenter, 13);

            L.tileLayer("https://{s}.basemaps.cartocdn.com/dark_all/{z}/{x}/{y}{r}.png", {
                attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> &copy; <a href="https://carto.com/">CARTO</a>',
                subdomains: "abcd",
                maxZoom: 19
            }).addTo(map);

            // Example marker — replace with real report markers from your backend
            L.marker(panaboCenter)
                .addTo(map)
                .bindPopup("<strong>Panabo City Hall</strong><br>Reported hazards appear here.")
                .openPopup();

            // Fix map tiles not rendering inside hidden/collapsed containers
            setTimeout(() => map.invalidateSize(), 300);
        });
    </script>
</body>

</html>