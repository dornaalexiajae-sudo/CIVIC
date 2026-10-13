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

    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <!-- Leaflet (for the live map) -->
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css">

    <!-- App CSS (Vite) — must load AFTER Bootstrap so our navbar overrides win -->
    @vite(['resources/css/app.css', 'resources/js/app.js', 'resources/js/components.js'])

    <!-- Preload hero image for faster first paint -->
    <link rel="preload" as="image" href="/images/herofinal.jpg">

    {{-- Brand colors now live once in styles.css (imported by app.css) --}}
    <style>
        /* CivicPatrol shared polish layer: tokens, one reveal/motion system, footer, scrollbar, focus rings, reduced motion */
        :root {
            --ease-out: cubic-bezier(.2, .7, .25, 1);
            --ease-spring: cubic-bezier(.16, 1, .3, 1);
            --rv-dur: .68s;
            --rv-item-dur: .52s;
        }

        html { scrollbar-gutter: stable }
        ::-webkit-scrollbar { width: 10px }
        ::-webkit-scrollbar-track { background: #12231b }
        ::-webkit-scrollbar-thumb { background: #16804a; border-radius: 5px }
        ::-webkit-scrollbar-thumb:hover { background: #11663a }
        * { scrollbar-width: thin; scrollbar-color: #16804a #12231b }

        a, button, [role="button"] { -webkit-tap-highlight-color: transparent }

        a:focus-visible, button:focus-visible, input:focus-visible, select:focus-visible, textarea:focus-visible, [tabindex]:focus-visible {
            outline: 3px solid rgba(22, 128, 74, .42);
            outline-offset: 2px;
        }

        /* ---------- single reveal system ---------- */
        .js-reveal .reveal, .js-reveal .faq-reveal, .js-reveal .section-reveal {
            opacity: 0;
            transform: translate3d(var(--faq-x, var(--section-x, 0)), 24px, 0) scale(.99);
            transition: opacity var(--rv-dur) var(--ease-out), transform calc(var(--rv-dur) + .1s) var(--ease-out);
            will-change: opacity, transform;
        }
        .js-reveal .reveal.reveal-from-left { transform: translate3d(-34px, 16px, 0) }
        .js-reveal .reveal.reveal-from-right { transform: translate3d(34px, 16px, 0) }
        .js-reveal .reveal.active, .js-reveal .faq-reveal.is-visible, .js-reveal .section-reveal.is-visible {
            opacity: 1;
            transform: translate3d(0, 0, 0) scale(1);
        }
        .js-reveal .cascade-item, .js-reveal .rainfall-item {
            opacity: 0;
            transform: translate3d(var(--rain-x, var(--cascade-x, 0)), -18px, 0) scale(.985);
            transform-origin: center;
            transition: opacity var(--rv-item-dur) var(--ease-out), transform calc(var(--rv-item-dur) + .12s) var(--ease-spring);
            transition-delay: var(--rain-delay, var(--cascade-delay, 0ms));
        }
        .js-reveal .reveal.active .cascade-item, .js-reveal .faq-reveal.is-visible .rainfall-item, .js-reveal .section-reveal.is-visible .cascade-item {
            opacity: 1;
            transform: translate3d(0, 0, 0) scale(1);
        }

        /* ---------- shared footer hardening ---------- */
        body>footer, body>.site-footer, body>.footer {
            flex-shrink: 0;
            width: 100%;
            background: #10231a !important;
            background-image: none !important;
            color: rgba(255, 255, 255, .68);
        }
        body>footer .footer-link, body>.site-footer .footer-link {
            color: rgba(255, 255, 255, .64);
            text-decoration: none;
            transition: color .2s ease;
        }
        body>footer .footer-link:hover { color: #b8e986 }
        body>footer .col-lg-2 .footer-link { text-decoration: none !important }

        /* ---------- reduced motion ---------- */
        @media (prefers-reduced-motion:reduce) {
            html { scroll-behavior: auto }
            *, *::before, *::after {
                animation-duration: .01ms !important;
                animation-iteration-count: 1 !important;
                transition-duration: .01ms !important;
                transition-delay: 0ms !important;
            }
            .js-reveal .reveal, .js-reveal .faq-reveal, .js-reveal .section-reveal, .js-reveal .cascade-item, .js-reveal .rainfall-item {
                opacity: 1 !important;
                transform: none !important
            }
        }

        @media (max-width:767.98px) {
            body { padding-top: var(--nav-h-mobile, 66px) }
        }

        /* ---------- page-specific ---------- */
        body {
            font-family: Inter, ui-sans-serif, system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif;
            color: #1b2a21;
            background: #f4f7f4;
            line-height: 1.65;
            -webkit-font-smoothing: antialiased;
            overflow-x: hidden;
            padding-top: var(--nav-h, 76px)
        }
        html { scroll-behavior: smooth }

        .section-dark, .section-white, .section-offwhite, .section-accent-green {
            padding: clamp(3.5rem, 7vw, 5.75rem) 0;
            transition: background-color .5s ease
        }
        .section-white { background: #fff; color: var(--brand-black) }
        .section-offwhite { background: #f4f7f4; color: var(--brand-black) }
        .section-dark { background: #12231b; color: var(--brand-white) }
        .section-accent-green {
            background: linear-gradient(145deg, #14271e 0%, #19372a 55%, #183e2b 100%);
            color: var(--brand-white);
            border-top: 1px solid rgba(184, 233, 134, .17);
            border-bottom: 1px solid rgba(184, 233, 134, .17)
        }
        .section-accent-green .text-success { color: var(--brand-lime) !important }
        .section-accent-green .btn-success { color: #10251a; background: var(--brand-lime); border-color: var(--brand-lime) }
        .section-accent-green .btn-success:hover { color: #10251a; background: #c9f39f; border-color: #c9f39f }
        .section-white h2, .section-offwhite h2 { letter-spacing: -.035em }
        .section-white .lead, .section-offwhite .lead { line-height: 1.65 }

        .hero-section {
            min-height: 540px;
            padding: 150px 0 110px;
            display: flex;
            align-items: center;
            text-align: left;
            background-image: linear-gradient(105deg, rgba(12, 29, 21, .91), rgba(12, 29, 21, .58)), url('/images/herofinal.jpg');
            background-position: center;
            background-size: cover;
            border-bottom: 3px solid var(--brand-green)
        }
        .hero-section .container { position: relative }
        .hero-section .container::before {
            position: absolute;
            top: -35px;
            left: 12px;
            width: 54px;
            height: 4px;
            content: "";
            background: var(--brand-lime);
            border-radius: 99px
        }
        .hero-section .col-lg-9 { max-width: 850px }
        .hero-section .badge { color: #10251a !important; background: var(--brand-lime) !important; letter-spacing: .11em }
        .hero-section h1 { max-width: 780px; font-size: clamp(2.55rem, 5.4vw, 4.55rem); line-height: 1.06; letter-spacing: -.045em }
        .hero-section p { max-width: 640px; color: rgba(255, 255, 255, .81) !important; line-height: 1.65 }
        .hero-section .btn { border-radius: 10px; transition: transform .2s ease, box-shadow .2s ease, background-color .2s ease }
        .hero-section .btn-success { color: #10251a; background: var(--brand-lime); border-color: var(--brand-lime) }
        .hero-section .btn-success:hover { color: #10251a; background: #c9f39f; border-color: #c9f39f }
        .hero-section .btn-outline-light:hover { background: var(--brand-white); color: var(--brand-black); transform: translateY(-2px) }

        .custom-zoom-card {
            position: relative;
            height: 280px;
            overflow: hidden;
            border: 1px solid rgba(255, 255, 255, .13);
            border-radius: 16px;
            box-shadow: 0 12px 28px rgba(0, 0, 0, .19) !important;
            cursor: pointer;
            transition: transform .4s cubic-bezier(.165, .84, .44, 1), box-shadow .4s ease, border-color .4s ease
        }
        .custom-zoom-card img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            filter: saturate(.88);
            transition: transform .6s cubic-bezier(.165, .84, .44, 1)
        }
        .custom-zoom-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 12px 24px rgba(25, 135, 84, .3) !important;
            border-color: var(--brand-green)
        }
        .custom-zoom-card:hover img { transform: scale(1.1) }
        .card-img-overlay-custom {
            position: absolute;
            inset: 0;
            display: flex;
            flex-direction: column;
            justify-content: flex-end;
            padding: 1.4rem;
            color: var(--brand-white);
            background: linear-gradient(to top, rgba(0, 0, 0, .95) 10%, rgba(0, 0, 0, .4) 60%, transparent 100%);
            transition: background .3s ease
        }
        .custom-zoom-card:hover .card-img-overlay-custom {
            background: linear-gradient(to top, rgba(0, 0, 0, .98) 20%, rgba(25, 135, 84, .5) 100%)
        }
        .card-img-overlay-custom .card-title { color: var(--brand-lime) !important; letter-spacing: -.015em }
        .card-img-overlay-custom .card-text { max-width: 31ch; line-height: 1.55 }

        /* Feed skeleton — light-scoped to match the white card */
        #feedSkeleton.state-card { background: #fff; border-color: #e4ebe4; box-shadow: none; }
        #feedSkeleton .skeleton { background: #e8eee9; }
        #feedSkeleton .skeleton::after { background: linear-gradient(90deg, transparent, rgba(22, 128, 74, .10), transparent); }

        .btn-success { background-color: var(--brand-green); border-color: var(--brand-green); transition: all .3s ease }
        .btn-success:hover {
            background-color: var(--brand-green-dark);
            border-color: var(--brand-green-dark);
            transform: translateY(-2px);
            box-shadow: 0 6px 16px rgba(25, 135, 84, .4)
        }
        .hover-glow { border-radius: 14px; transition: transform .3s ease, box-shadow .3s ease, border-color .3s ease }
        .hover-glow:hover {
            transform: translateY(-4px);
            box-shadow: 0 8px 20px rgba(14, 42, 25, .13);
            border-color: var(--brand-green) !important
        }
        .card { border-radius: 14px }
        .card-header { border-top-left-radius: 14px !important; border-top-right-radius: 14px !important }
        .about-img { transition: transform .5s ease }
        .about-img:hover { transform: scale(1.03) }

        .infinite-scroll-container {
            height: 340px;
            overflow: hidden;
            position: relative;
            mask-image: linear-gradient(to bottom, transparent, #000 7%, #000 93%, transparent)
        }
        .infinite-scroll-content { animation: scrollUp 18s linear infinite }
        .infinite-scroll-container:hover .infinite-scroll-content,
        .infinite-scroll-container:focus-within .infinite-scroll-content { animation-play-state: paused }
        .infinite-scroll-content>div>div { border-radius: 11px }
        @keyframes scrollUp {
            0% { transform: translateY(0) }
            100% { transform: translateY(-50%) }
        }

        /* Live map (single definition) */
        #homeMap {
            height: 372px;
            min-height: 320px;
            width: 100%;
            z-index: 1;
            border-radius: 0 0 .375rem .375rem;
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
            min-height: 320px
        }

        #tracking-section { scroll-margin-top: 92px }
        #tracking-section .card { border-radius: 16px }
        #tracking-section .form-control {
            min-height: 54px;
            color: #1b2a21 !important;
            background: #fff !important;
            border: 1px solid #d9e3da !important;
            border-radius: 10px
        }
        #tracking-section .form-control::placeholder { color: #77867b !important; opacity: 1 }
        #tracking-section .btn { min-height: 54px; border-radius: 10px }

        #reviewCarousel .card { border-radius: 16px; background: #193329 !important }
        #reviewCarousel .carousel-item { padding: 0 38px }
        #reviewCarousel .carousel-control-prev { left: -5px }
        #reviewCarousel .carousel-control-next { right: -5px }

        .btn:not(:disabled):hover, .btn:not(:disabled):focus-visible { transform: translateY(-2px) }
        .form-control, .form-select { transition: border-color .2s ease, box-shadow .2s ease, background-color .2s ease }
        .hover-green { transition: color .2s ease-in-out }
        .hover-green:hover { color: var(--brand-lime) !important; text-decoration: underline !important }

        @media (max-width:767.98px) {
            .hero-section { min-height: 490px; padding: 125px 0 78px; text-align: center }
            .hero-section .container::before { left: 50%; transform: translateX(-50%) }
            .hero-section .btn { padding: .85rem 1.1rem !important; font-size: 1rem }
            .section-white .d-flex.gap-4, .section-white .d-flex.gap-4>div { align-items: flex-start !important }
            .custom-zoom-card { height: 250px }
        }

        @media (max-width:575.98px) {
            .hero-section { min-height: 460px; padding: 112px 0 66px }
            .hero-section h1 { font-size: clamp(2.35rem, 11vw, 3.2rem) }
            .hero-section .d-flex.gap-3 { gap: .7rem !important }
            .hero-section .btn { width: 100% }
            .section-white .d-flex.gap-4 { flex-direction: column; gap: 1rem !important }
            .custom-zoom-card { height: 235px }
            #reviewCarousel .carousel-item { padding: 0 20px }
            #reviewCarousel .carousel-control-prev { left: -12px }
            #reviewCarousel .carousel-control-next { right: -12px }
        }

        @media (prefers-reduced-motion:reduce) {
            .infinite-scroll-content { animation: none !important }
        }

        /* ---------- Intro doors ---------- */
        #cpIntro {
            position: fixed;
            inset: 0;
            z-index: 9999;
            display: flex;
            align-items: center;
            justify-content: center;
            pointer-events: all;
        }
        .cp-door {
            position: absolute;
            top: 0;
            bottom: 0;
            width: 50.5%;
            background:
                radial-gradient(ellipse at 0% 50%, rgba(184, 233, 134, .06), transparent 55%),
                linear-gradient(160deg, #14271e, #10231a);
            transition: transform 1s cubic-bezier(.7, 0, .2, 1) .15s;
        }
        .cp-door-left { left: 0; border-right: 2px solid rgba(184, 233, 134, .35); }
        .cp-door-right { right: 0; border-left: 2px solid rgba(184, 233, 134, .35); }

        /* lime seam glow before opening */
        #cpIntro::after {
            content: "";
            position: absolute;
            top: 0;
            bottom: 0;
            left: 50%;
            width: 3px;
            transform: translateX(-50%);
            background: linear-gradient(180deg, transparent, var(--brand-lime), transparent);
            filter: blur(1px);
            opacity: .9;
            animation: cpSeam 1.4s ease-in-out infinite;
            transition: opacity .3s ease;
        }
        @keyframes cpSeam {
            0%, 100% { opacity: .35 }
            50% { opacity: .95 }
        }
        .cp-intro-brand {
            position: relative;
            z-index: 2;
            text-align: center;
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: .6rem;
            animation: cpIntroZoom 2.4s cubic-bezier(.16, 1, .3, 1) both;
            transition: opacity .4s ease, transform .4s ease;
        }
        .cp-intro-mark {
            width: 76px;
            height: 76px;
            display: grid;
            place-items: center;
            background: var(--brand-lime-bright);
            color: #0d2319;
            border-radius: 22px;
            font-size: 2.2rem;
            box-shadow: 0 0 0 8px rgba(163, 230, 53, .12), 0 18px 44px rgba(0, 0, 0, .4);
        }
        .cp-intro-word { font-size: 1.7rem; font-weight: 800; letter-spacing: .14em; color: #fff; }
        .cp-intro-word span { color: var(--brand-lime); }
        .cp-intro-tag { color: rgba(255, 255, 255, .55); font-size: .72rem; letter-spacing: .18em; text-transform: uppercase; }
        @keyframes cpIntroZoom {
            0% { opacity: 0; transform: scale(.85) translateY(10px); }
            25% { opacity: 1; transform: scale(1) translateY(0); }
            80% { opacity: 1; transform: scale(1); }
            100% { opacity: 1; transform: scale(1.04); }
        }

        /* open state */
        #cpIntro.cp-open .cp-door-left { transform: translateX(-101%); }
        #cpIntro.cp-open .cp-door-right { transform: translateX(101%); }
        #cpIntro.cp-open::after { opacity: 0; }
        #cpIntro.cp-open .cp-intro-brand { opacity: 0; transform: scale(1.12); }
        #cpIntro.cp-done { display: none; }

        @media (prefers-reduced-motion: reduce) {
            .cp-door, .cp-intro-brand, #cpIntro::after {
                transition: none !important;
                animation: none !important;
            }
            #cpIntro { display: none !important; }
        }
    </style>
</head>

<body class="d-flex flex-column min-vh-100">
    <!-- INTRO DOORS -->
    <div id="cpIntro" aria-hidden="true">
        <div class="cp-door cp-door-left"></div>
        <div class="cp-door cp-door-right"></div>
        <div class="cp-intro-brand">
            <span class="cp-intro-mark"><i class="bi bi-shield-check"></i></span>
            <span class="cp-intro-word">CIVIC<span>PATROL</span></span>
            <small class="cp-intro-tag">Panabo City Hazard &amp; Repair Tracker</small>
        </div>
    </div>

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
                        {{-- Goes to the report page. In demo mode that page's form posts to /demo/report (session array). --}}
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
                                <h5 class="card-title fw-bold"><i class="bi bi-trash me-2"></i>Natural Calamity Issues</h5>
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
                                {{-- SKELETON: show while ticket data loads --}}
                                <div id="feedSkeleton" class="state-card" aria-busy="true" aria-label="Loading tickets">
                                    <div class="d-flex align-items-center gap-3 mb-3">
                                        <div class="skeleton rounded-circle" style="width:44px;height:44px"></div>
                                        <div class="flex-grow-1">
                                            <div class="skeleton mb-2" style="height:12px;width:70%"></div>
                                            <div class="skeleton" style="height:10px;width:45%"></div>
                                        </div>
                                    </div>
                                    <div class="skeleton mb-2" style="height:11px;width:100%"></div>
                                    <div class="skeleton mb-2" style="height:11px;width:85%"></div>
                                    <div class="skeleton" style="height:11px;width:60%"></div>
                                </div>

                                {{-- REAL FEED: hidden until "loaded" (already an array in the file, no database) --}}
                                <div id="solvedFeed" class="d-none">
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
                                            {{-- Second half: identical copy for the seamless -50% loop --}}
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
                        'name' => 'Jesryl Comeling',
                        'role' => 'Brgy. Sto. Niño Resident',
                        ],
                        [
                        'quote' => 'As a barangay official, this system cut our complaint log processing time in half. Everything is documented and transparent from day one.',
                        'name' => 'John Stuart',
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
                        {{-- ORIGINAL (database): tracker form pointing at the real /track route
                        <form class="row g-3 align-items-center" action="{{ url('/track') }}" method="GET">
                        --}}
                        {{-- DEMO: tracker form pointing at the session-based /demo/track route (GET) --}}
                        <form class="row g-3 align-items-center" action="{{ url('/demo/track') }}" method="GET">
                            <div class="col-md-9">
                                <label for="ticket_code" class="visually-hidden">Ticket code</label>
                                <input type="text" id="ticket_code" name="ticket_code"
                                    class="form-control form-control-lg bg-black text-white border-secondary"
                                    placeholder="Enter Code (e.g., CVC-2026-003)" required>
                            </div>
                            <div class="col-md-3">
                                <button type="submit" class="btn btn-success btn-lg w-100 fw-bold">Track Status</button>
                            </div>
                        </form>

                        {{-- EMPTY STATE: hidden until a search finds nothing --}}
                        <div id="trackEmpty" class="state-card empty-state d-none mt-3">
                            <div class="empty-icon"><i class="bi bi-inbox"></i></div>
                            <h5 class="text-white">No Tickets Found</h5>
                            <p>We couldn't find any reports matching that code. Try a different ticket code.</p>
                            <a href="{{ url('/home') }}" class="btn-reset"><i class="bi bi-arrow-counterclockwise"></i>Reset search</a>
                        </div>

                        {{-- RESULT STATE: filled in from the tracker lookup --}}
                        <div id="trackResult" class="d-none mt-3">
                            <div class="border border-success border-opacity-25 rounded p-3" style="background:rgba(255,255,255,.06)">
                                <div class="d-flex justify-content-between align-items-center mb-2">
                                    <strong class="text-white" id="trackResultCode">—</strong>
                                    <span class="badge bg-warning text-dark" id="trackResultStatus">—</span>
                                </div>
                                <p class="small text-white-50 mb-1" id="trackResultTitle">—</p>
                                <p class="small text-white-50 mb-2" id="trackResultPlace">—</p>
                                <div class="progress" style="height:8px">
                                    <div class="progress-bar bg-success" id="trackResultBar" style="width:0%"></div>
                                </div>
                                <small class="text-white-50 d-block mt-2"><i class="bi bi-clock-history me-1"></i><span id="trackResultDate">—</span></small>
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

    {{-- ORIGINAL (database): live map that loads reports from the real route('map.reports')
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            const el = document.getElementById("homeMap");
            if (!el || typeof L === "undefined") return;

            const CITY_HALL = [7.3079, 125.6845]; // Panabo City Hall
            const map = L.map(el, { scrollWheelZoom: false }).setView(CITY_HALL, 13);

            L.tileLayer("https://tile.openstreetmap.org/{z}/{x}/{y}.png", {
                maxZoom: 19,
                attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a>'
            }).addTo(map);

            L.marker(CITY_HALL).addTo(map)
                .bindPopup("<b>Panabo City Hall</b><br>Reported hazards appear here.");

            const statusColors = {
                pending: "#dc3545",
                dispatched: "#fd7e14",
                in_review: "#6f42c1",
                in_progress: "#0d6efd",
                resolved: "#198754",
                rejected: "#6c757d"
            };

            const statusIcon = status => L.divIcon({
                className: "",
                html: `<span style="display:block;width:16px;height:16px;border-radius:50%;
                       background:${statusColors[status] || "#6c757d"};border:2px solid #fff;
                       box-shadow:0 0 4px rgba(0,0,0,.5)"></span>`,
                iconSize: [16, 16],
                iconAnchor: [8, 8]
            });

            const escapeHtml = s => String(s ?? "").replace(/[&<>"']/g, c =>
                ({ "&": "&amp;", "<": "&lt;", ">": "&gt;", '"': "&quot;", "'": "&#39;" }[c]));

            const layer = L.layerGroup().addTo(map);
            const markersById = {};
            const fullMapUrl = "{{ url('/map') }}";
            const targetId = new URLSearchParams(window.location.search).get("report");
            let deepLinked = false;

            async function loadReports() {
                try {
                    const res = await fetch("{{ route('map.reports') }}", {
                        headers: { "Accept": "application/json" }
                    });
                    if (!res.ok) throw new Error("Request failed");
                    const reports = await res.json();

                    layer.clearLayers();
                    Object.keys(markersById).forEach(k => delete markersById[k]);
                    const bounds = [];

                    reports.forEach(r => {
                        const lat = parseFloat(r.latitude);
                        const lng = parseFloat(r.longitude);
                        if (isNaN(lat) || isNaN(lng)) return;

                        const latlng = [lat, lng];
                        bounds.push(latlng);

                        const marker = L.marker(latlng, { icon: statusIcon(r.status) })
                            .addTo(layer)
                            .bindPopup(`
                                <b>${escapeHtml(r.title)}</b><br>
                                <small>${escapeHtml(r.address)}</small><br>
                                <small>Status: ${escapeHtml(r.status)}</small><br>
                                <a href="${fullMapUrl}?report=${encodeURIComponent(r.id)}">View details</a>
                            `);
                        markersById[String(r.id)] = marker;
                    });

                    // Deep link: ?report=ID zooms to that report and opens its popup (only once)
                    if (targetId && !deepLinked && markersById[targetId]) {
                        deepLinked = true;
                        const m = markersById[targetId];
                        map.setView(m.getLatLng(), 17);
                        m.openPopup();
                    } else if (bounds.length && !deepLinked) {
                        map.fitBounds(bounds, { padding: [30, 30], maxZoom: 15 });
                    }
                } catch (e) {
                    console.error("Could not load reports", e);
                }
            }

            loadReports();
            setInterval(loadReports, 60000);

            // Fix map tiles not rendering inside animated/hidden containers
            setTimeout(() => map.invalidateSize(), 300);
            setTimeout(() => map.invalidateSize(), 1200);
        });
    </script>
    --}}

    <!-- DEMO: live map, reading the session array (GET /demo/reports). New reports come from the Report page (POST /demo/report). -->
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            const el = document.getElementById("homeMap");
            if (!el || typeof L === "undefined") return;

            const DEMO_REPORTS_URL = "{{ url('/demo/reports') }}"; // GET -> list from session array

            const CITY_HALL = [7.3079, 125.6845]; // Panabo City Hall
            const map = L.map(el, { scrollWheelZoom: false }).setView(CITY_HALL, 13);

            L.tileLayer("https://tile.openstreetmap.org/{z}/{x}/{y}.png", {
                maxZoom: 19,
                attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a>'
            }).addTo(map);

            L.marker(CITY_HALL).addTo(map)
                .bindPopup("<b>Panabo City Hall</b><br>Reported hazards appear here.");

            const statusColors = {
                pending: "#dc3545",
                dispatched: "#fd7e14",
                in_review: "#6f42c1",
                in_progress: "#0d6efd",
                resolved: "#198754",
                rejected: "#6c757d"
            };

            const statusIcon = status => L.divIcon({
                className: "",
                html: `<span style="display:block;width:16px;height:16px;border-radius:50%;
                       background:${statusColors[status] || "#6c757d"};border:2px solid #fff;
                       box-shadow:0 0 4px rgba(0,0,0,.5)"></span>`,
                iconSize: [16, 16],
                iconAnchor: [8, 8]
            });

            const escapeHtml = s => String(s ?? "").replace(/[&<>"']/g, c =>
                ({ "&": "&amp;", "<": "&lt;", ">": "&gt;", '"': "&quot;", "'": "&#39;" }[c]));

            const layer = L.layerGroup().addTo(map);
            const markersById = {};
            const targetId = new URLSearchParams(window.location.search).get("report");
            let deepLinked = false;
            let firstLoad = true;

            async function loadReports() {
                try {
                    const res = await fetch(DEMO_REPORTS_URL, { headers: { "Accept": "application/json" } });
                    if (!res.ok) throw new Error("Request failed");
                    const reports = await res.json();

                    layer.clearLayers();
                    Object.keys(markersById).forEach(k => delete markersById[k]);
                    const bounds = [];

                    reports.forEach(r => {
                        const lat = parseFloat(r.latitude);
                        const lng = parseFloat(r.longitude);
                        if (isNaN(lat) || isNaN(lng)) return;

                        const latlng = [lat, lng];
                        bounds.push(latlng);

                        const marker = L.marker(latlng, { icon: statusIcon(r.status) })
                            .addTo(layer)
                            .bindPopup(`
                                <b>${escapeHtml(r.title)}</b><br>
                                <small>${escapeHtml(r.address)}</small><br>
                                <small>Status: ${escapeHtml(r.status)}</small><br>
                                <small>Code: ${escapeHtml(r.reference)}</small><br>
                                <a href="#tracking-section" class="cp-track-link" data-ref="${escapeHtml(r.reference)}">Track this ticket</a>
                            `);
                        markersById[String(r.id)] = marker;
                    });

                    // Deep link: ?report=CODE zooms to that report and opens its popup (only once)
                    if (targetId && !deepLinked && markersById[targetId]) {
                        deepLinked = true;
                        const m = markersById[targetId];
                        map.setView(m.getLatLng(), 17);
                        m.openPopup();
                    } else if (bounds.length && firstLoad && !deepLinked) {
                        map.fitBounds(bounds, { padding: [30, 30], maxZoom: 15 });
                    }
                    firstLoad = false;
                } catch (e) {
                    console.error("Could not load reports", e);
                }
            }

            loadReports();
            setInterval(loadReports, 60000);

            // "Track this ticket" link inside a map popup fills the tracker and searches
            document.addEventListener("click", function(e) {
                const link = e.target.closest(".cp-track-link");
                if (!link) return;
                e.preventDefault();
                const input = document.getElementById("ticket_code");
                const form = document.querySelector("#tracking-section form");
                input.value = link.dataset.ref;
                form.requestSubmit();
            });

            // Fix map tiles not rendering inside animated/hidden containers
            setTimeout(() => map.invalidateSize(), 300);
            setTimeout(() => map.invalidateSize(), 1200);
        });
    </script>

    <!-- FEED SKELETON: demo loading simulation -->
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            setTimeout(function() {
                var sk = document.getElementById('feedSkeleton');
                var feed = document.getElementById('solvedFeed');
                if (sk && feed) {
                    sk.classList.add('d-none');
                    feed.classList.remove('d-none');
                }
            }, 1500);
        });
    </script>

    <!-- TICKET TRACKER: lookup (GET). In demo mode the form action is /demo/track, so this reads the session array -->
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            const form = document.querySelector('#tracking-section form');
            const empty = document.getElementById('trackEmpty');
            const result = document.getElementById('trackResult');
            if (!form || !empty || !result) return;

            // ORIGINAL (database): form.action was {{ url('/track') }}, so this called /track/{reference}
            // DEMO: form.action is now {{ url('/demo/track') }}, so this calls /demo/track/{reference}
            const TRACK_URL = form.action;
            const STATUSES = {
                pending:     { label: 'Pending Dispatch', badge: 'bg-secondary',         progress: 25 },
                in_review:   { label: 'In Review',        badge: 'bg-info text-dark',    progress: 40 },
                in_progress: { label: 'In Progress',      badge: 'bg-warning text-dark', progress: 60 },
                resolved:    { label: 'Solved',           badge: 'bg-success',           progress: 100 },
                rejected:    { label: 'Rejected',         badge: 'bg-danger',            progress: 100 }
            };

            const showEmpty = () => {
                result.classList.add('d-none');
                empty.classList.remove('d-none');
                empty.scrollIntoView({ behavior: 'smooth', block: 'center' });
            };

            form.addEventListener('submit', async function(e) {
                e.preventDefault();
                const code = document.getElementById('ticket_code').value.trim().toUpperCase();
                if (!code) return;

                const btn = form.querySelector('button[type="submit"]');
                const label = btn.innerHTML;
                btn.disabled = true;
                btn.innerHTML = '<span class="spinner-border spinner-border-sm me-2" aria-hidden="true"></span>Searching…';

                try {
                    const res = await fetch(TRACK_URL + '/' + encodeURIComponent(code), {
                        headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' }
                    });
                    if (!res.ok) return showEmpty();

                    const r = await res.json();
                    if (!r || !r.status) return showEmpty();

                    const s = STATUSES[r.status] || { label: r.status, badge: 'bg-secondary', progress: 0 };
                    const fmt = d => new Date(d).toLocaleDateString('en-PH', { year: 'numeric', month: 'short', day: 'numeric' });
                    const date = r.resolved
                        ? 'Reported ' + fmt(r.submitted) + ' · Fixed ' + fmt(r.resolved)
                        : 'Reported ' + fmt(r.submitted);

                    empty.classList.add('d-none');
                    document.getElementById('trackResultCode').textContent = r.reference || code;
                    document.getElementById('trackResultStatus').textContent = s.label;
                    document.getElementById('trackResultStatus').className = 'badge ' + s.badge;
                    document.getElementById('trackResultTitle').textContent = r.category || 'Reported hazard';
                    document.getElementById('trackResultPlace').textContent = 'Updated ' + fmt(r.updated);
                    document.getElementById('trackResultDate').textContent = date;
                    document.getElementById('trackResultBar').style.width = s.progress + '%';
                    result.classList.remove('d-none');
                    result.scrollIntoView({ behavior: 'smooth', block: 'center' });
                } catch (err) {
                    showEmpty();
                } finally {
                    btn.disabled = false;
                    btn.innerHTML = label;
                }
            });

            // Coming from the Report page success link (/?code=CVC-2026-004): fill and search automatically.
            // Delayed so it runs after the intro doors have opened.
            const presetCode = new URLSearchParams(window.location.search).get('code');
            if (presetCode) {
                document.getElementById('ticket_code').value = presetCode.trim();
                setTimeout(() => form.requestSubmit(), 2300);
            }
        });
    </script>

    <!-- INTRO DOORS — runs after #cpIntro markup exists -->
    <script>
        (function() {
            const intro = document.getElementById('cpIntro');
            if (!intro) return;

            document.body.style.overflow = 'hidden';

            const open = () => {
                intro.classList.add('cp-open');
                sessionStorage.setItem('cpIntroSeen', '1');
                document.body.style.overflow = '';
                setTimeout(() => {
                    intro.classList.add('cp-done'); // fully gone → zero perf cost
                }, 1300);
            };

            // Hold the doors for the logo animation, then open
            setTimeout(open, 1700);

            // Clicking the doors skips the wait
            intro.addEventListener('click', open, { once: true });
        })();
    </script>
</body>

</html>