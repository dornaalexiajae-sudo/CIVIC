<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ABOUT | CivicPatrol Panabo City Hazard & Repair Tracker </title>

    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">

    <!-- App CSS (Vite) -->
    @vite(['resources/css/app.css'])

    <style>
        :root {
            --brand-green: #198754;
            --brand-green-dark: #146c43;
            --brand-green-light: #e8f5e9;
            --brand-black: #121212;
            --brand-dark-gray: #1a1a1a;
            --brand-white: #ffffff;
            --brand-offwhite: #f8f9fa;
        }

        body {
            font-family: system-ui, -apple-system, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif;
            background-color: var(--brand-black);
            color: var(--brand-white);
            overflow-x: hidden;
        }

        /* Modern Smooth Scrolling */
        html {
            scroll-behavior: smooth;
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

        /* Section Background Alternations */
        .section-dark {
            background-color: var(--brand-black);
            color: var(--brand-white);
            padding: 80px 0;
            transition: background-color 0.5s ease;
        }

        .section-accent-green {
            background: linear-gradient(180deg, var(--brand-black) 0%, var(--brand-dark-gray) 50%, #0d2818 100%);
            color: var(--brand-white);
            padding: 80px 0;
            border-top: 1px solid rgba(25, 135, 84, 0.3);
            border-bottom: 1px solid rgba(25, 135, 84, 0.3);
            transition: all 0.5s ease;
        }

        .section-white {
            background-color: var(--brand-white);
            color: var(--brand-black);
            padding: 80px 0;
            transition: background-color 0.5s ease;
        }

        .section-offwhite {
            background-color: var(--brand-offwhite);
            color: var(--brand-black);
            padding: 80px 0;
            transition: background-color 0.5s ease;
        }

        /* Hero Section Styling */
        .hero-section-about {
            background: linear-gradient(rgba(18, 18, 18, 0.85), rgba(18, 18, 18, 0.95)), url('/images/herofinal.jpg') center/cover no-repeat;
            padding: 140px 0 90px;
            border-bottom: 3px solid var(--brand-green);
        }

        /* Interactive Card Hover Animations */
        .hover-card {
            transition: transform 0.3s cubic-bezier(0.165, 0.84, 0.44, 1), box-shadow 0.3s ease, border-color 0.3s ease;
        }

        .hover-card:hover {
            transform: translateY(-6px);
            box-shadow: 0 10px 24px rgba(25, 135, 84, 0.25) !important;
            border-color: var(--brand-green) !important;
        }

        /* Workflow Step Numbering Badge */
        .step-number {
            width: 36px;
            height: 36px;
            background-color: var(--brand-green);
            color: var(--brand-white);
            font-weight: bold;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.1rem;
        }

        /* Feature Card Custom Borders */
        .feature-card {
            background-color: var(--brand-dark-gray);
            border-left: 4px solid var(--brand-green);
            transition: transform 0.3s ease, background-color 0.3s ease;
        }

        .feature-card:hover {
            transform: translateY(-4px);
            background-color: #222222;
        }

        /* Infinite Horizontal Logo Scroll */
        .logo-slider-container {
            overflow: hidden;
            white-space: nowrap;
            position: relative;
            padding: 20px 0;
        }

        .logo-slider-container::before,
        .logo-slider-container::after {
            content: "";
            position: absolute;
            top: 0;
            width: 100px;
            height: 100%;
            z-index: 2;
            pointer-events: none;
        }

        .logo-slider-container::before {
            left: 0;
            background: linear-gradient(to right, var(--brand-offwhite) 0%, transparent 100%);
        }

        .logo-slider-container::after {
            right: 0;
            background: linear-gradient(to left, var(--brand-offwhite) 0%, transparent 100%);
        }

        .logo-slider-track {
            display: inline-flex;
            align-items: center;
            min-width: max-content;
            animation: scrollLeft 25s linear infinite;
        }

        .logo-slider-container:hover .logo-slider-track {
            animation-play-state: paused;
        }

        .partner-logo-item {
            flex: 0 0 auto;
            width: 220px;
            margin: 0 15px;
            padding: 20px 15px;
            background: var(--brand-white);
            border: 1px solid rgba(0, 0, 0, 0.08);
            border-radius: 12px;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            transition: transform 0.3s ease, box-shadow 0.3s ease, border-color 0.3s ease;
        }

        .partner-logo-item:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 20px rgba(25, 135, 84, 0.2);
            border-color: var(--brand-green);
        }

        .partner-logo-item img {
            max-height: 55px;
            max-width: 130px;
            object-fit: contain;
            filter: grayscale(100%);
            opacity: 0.75;
            transition: filter 0.3s ease, opacity 0.3s ease;
        }

        .partner-logo-item:hover img {
            filter: grayscale(0%);
            opacity: 1;
        }

        @keyframes scrollLeft {
            0% {
                transform: translateX(0);
            }

            100% {
                transform: translateX(-50%);
            }
        }

        .footer-link {
            color: rgba(255, 255, 255, 0.65);
            text-decoration: none;
            transition: color 0.2s ease;
        }

        .footer-link:hover {
            color: var(--brand-green);
            text-decoration: underline;
        }

        /* Keep Quick Links in the shared footer un-underlined in every state. */
        body > footer .col-lg-2 .footer-link,
        body > footer .col-lg-2 .footer-link:hover,
        body > footer .col-lg-2 .footer-link:focus,
        body > footer .col-lg-2 .footer-link:focus-visible {
            text-decoration: none !important;
        }

        /* Scroll Reveal Animation */
        /* Scroll reveal stays visible by default; JS enables the entrance effect. */
        .reveal { opacity: 1; transform: none; }
        .js-reveal .reveal {
            opacity: 0;
            transform: translate3d(0, 30px, 0);
            transition: opacity .8s cubic-bezier(.2, .7, .25, 1),
                        transform .8s cubic-bezier(.2, .7, .25, 1);
        }
        .js-reveal .reveal.active {
            opacity: 1;
            transform: translate3d(0, 0, 0);
        }

        /* Sections converge inward; cards arrive in a soft rainfall cascade. */
        .js-reveal .reveal.reveal-from-left { transform: translate3d(-36px, 16px, 0); }
        .js-reveal .reveal.reveal-from-right { transform: translate3d(36px, 16px, 0); }
        .js-reveal .reveal.reveal-from-left.active,
        .js-reveal .reveal.reveal-from-right.active { transform: translate3d(0, 0, 0); }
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

        /* Polished CivicPatrol visual system */
        :root {
            --brand-green: #16804a;
            --brand-green-dark: #11663a;
            --brand-green-light: #eaf5ed;
            --brand-black: #12231b;
            --brand-dark-gray: #193329;
            --brand-offwhite: #f4f7f4;
            --brand-lime: #b8e986;
        }

        body {
            padding-top: 72px;
            color: #1b2a21;
            background: #f4f7f4;
            line-height: 1.65;
            -webkit-font-smoothing: antialiased;
        }

        a,
        button,
        .hover-card,
        .partner-logo-item {
            -webkit-tap-highlight-color: transparent;
        }

        a:focus-visible,
        button:focus-visible,
        input:focus-visible {
            outline: 3px solid rgba(22, 128, 74, .45);
            outline-offset: 3px;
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
            color: var(--brand-lime) !important;
        }

        .nav-link {
            font-weight: 550;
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

        .hero-section-about {
            position: relative;
            display: flex;
            align-items: center;
            min-height: 365px;
            padding: 76px 0 68px;
            background-image: linear-gradient(105deg, rgba(12, 29, 21, .92), rgba(12, 29, 21, .58)), url('/images/herofinal.jpg');
            background-position: center 45%;
            background-size: cover;
            border-bottom: 0;
            text-align: left !important;
        }

        .hero-section-about .container {
            position: relative;
        }

        .hero-section-about .container::before {
            display: block;
            width: 48px;
            height: 4px;
            margin-bottom: 24px;
            content: "";
            background: var(--brand-lime);
            border-radius: 99px;
        }

        .hero-section-about .badge {
            color: #10251a !important;
            background: var(--brand-lime) !important;
            letter-spacing: .12em;
        }

        .hero-section-about h1 {
            font-size: clamp(2.7rem, 6vw, 4.35rem);
            line-height: 1.05;
            letter-spacing: -.045em;
        }

        .hero-section-about p {
            max-width: 730px;
            margin-left: 0 !important;
            color: rgba(255, 255, 255, .82) !important;
            line-height: 1.65;
        }

        .section-dark,
        .section-white,
        .section-offwhite,
        .section-accent-green {
            padding: clamp(3.5rem, 7vw, 5.5rem) 0;
        }

        .section-dark {
            background: #12231b;
        }

        .section-white {
            background: #fff;
        }

        .section-offwhite {
            background: #f4f7f4;
        }

        .section-accent-green {
            background: linear-gradient(145deg, #14271e 0%, #19372a 55%, #183e2b 100%);
            border-color: rgba(184, 233, 134, .17);
        }

        .section-accent-green .text-success {
            color: var(--brand-lime) !important;
        }

        .section-accent-green h2 {
            letter-spacing: -.035em;
        }

        .section-white h2,
        .section-offwhite h2 {
            letter-spacing: -.035em;
        }

        .section-white .card,
        .section-dark .card {
            border-radius: 16px;
        }

        .section-white .card {
            box-shadow: 0 18px 48px rgba(21, 51, 34, .09) !important;
        }

        .hover-card {
            border-radius: 15px;
            transition: transform .28s cubic-bezier(.2, .7, .25, 1), box-shadow .28s ease, border-color .28s ease;
        }

        .hover-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 34px rgba(7, 32, 18, .18) !important;
        }

        .step-number {
            width: 40px;
            height: 40px;
            color: #10251a;
            background: var(--brand-lime);
            font-size: .95rem;
            box-shadow: 0 0 0 5px rgba(184, 233, 134, .11);
        }

        .section-accent-green .card {
            background: rgba(15, 35, 26, .78) !important;
            border-color: rgba(255, 255, 255, .13) !important;
        }

        .section-accent-green .card .text-success {
            color: var(--brand-lime) !important;
        }

        .feature-card {
            padding: 1.25rem !important;
            background: #1a3428;
            border-left: 3px solid var(--brand-lime);
            border-radius: 12px !important;
        }

        .feature-card:hover {
            background: #214332;
        }

        .feature-card .text-success {
            color: var(--brand-lime) !important;
        }

        .logo-slider-container {
            padding: 24px 0;
            border-radius: 16px;
            mask-image: linear-gradient(to right, transparent, #000 7%, #000 93%, transparent);
        }

        .logo-slider-container:hover .logo-slider-track,
        .logo-slider-container:focus-within .logo-slider-track {
            animation-play-state: paused;
        }

        .partner-logo-item {
            width: 215px;
            min-height: 135px;
            margin: 0 12px;
            padding: 20px 16px;
            border-color: #e2e9e2;
            border-radius: 14px;
            box-shadow: 0 8px 22px rgba(20, 54, 31, .055);
        }

        .partner-logo-item img {
            max-height: 58px;
        }

        .partner-logo-item span {
            letter-spacing: .01em;
        }

        footer {
            background: #10231a !important;
        }

        footer .navbar-brand .text-success {
            color: var(--brand-lime) !important;
        }

        .footer-link:hover {
            color: var(--brand-lime) !important;
        }

        /* Keep content visible when JavaScript or IntersectionObserver is unavailable. */
        .reveal {
            opacity: 1;
            transform: none;
        }

        .js-reveal .reveal {
            opacity: 0;
            transform: translateY(22px);
        }

        .js-reveal .reveal.active {
            opacity: 1;
            transform: translateY(0);
        }

        @media (max-width: 767.98px) {
            body {
                padding-top: 66px;
            }

            .navbar {
                min-height: 66px;
            }

            .hero-section-about {
                min-height: 330px;
                padding: 55px 0;
                text-align: center !important;
            }

            .hero-section-about .container::before {
                margin-right: auto;
                margin-left: auto;
            }

            .hero-section-about p {
                margin-right: auto !important;
                margin-left: auto !important;
            }

            .partner-logo-item {
                width: 190px;
                min-height: 125px;
            }
        }

        @media (max-width: 575.98px) {
            .hero-section-about {
                min-height: 300px;
                padding: 44px 0;
            }

            .hero-section-about h1 {
                font-size: clamp(2.4rem, 12vw, 3.2rem);
            }

            .section-white .card {
                padding: 1.25rem !important;
            }

            .section-white .card-body {
                padding: .35rem !important;
            }

            .partner-logo-item {
                width: 170px;
                min-height: 118px;
                margin: 0 8px;
            }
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

            .reveal,
            .js-reveal .reveal {
                opacity: 1;
                transform: none;
            }

            .logo-slider-container {
                overflow-x: auto;
                scrollbar-width: none;
                mask-image: none;
            }

            .logo-slider-container::-webkit-scrollbar {
                display: none;
            }

            .logo-slider-track {
                animation: none !important;
            }
        }
    </style>
</head>

<body class="d-flex flex-column min-vh-100">

    <!-- NAVBAR -->
    <x-navbar />

    <!-- PAGE HEADER / HERO -->
    <header class="hero-section-about text-white text-center">
        <div class="container reveal active">
            <span class="badge bg-success mb-3 px-3 py-2 text-uppercase tracking-wider fw-bold">Platform Overview</span>
            <h1 class="display-4 fw-bold mb-3">About CivicPatrol</h1>
            <p class="lead col-lg-8 mx-auto mb-0 text-light opacity-90 fs-5">
                Empowering Panabo City through fast hazard reporting and transparent public asset management.
            </p>
        </div>
    </header>

    <main>
        <!-- 1. MISSION STATEMENT & CORE GOALS -->
        <section class="section-white">
            <div class="container reveal">
                <div class="card shadow-lg border-0 bg-white p-4 hover-card">
                    <div class="card-body">
                        <div class="d-flex align-items-center mb-3">
                            <i class="bi bi-building-check text-success display-6 me-3"></i>
                            <h2 class="h3 fw-bold text-dark mb-0">Building a Safer, More Responsive Panabo City</h2>
                        </div>
                        <p class="fs-5 text-secondary mb-0">
                            CivicPatrol is Panabo City's centralized digital platform designed to bridge the gap between citizens and LGU field personnel. By combining geotagging, real-time ticket tracking, and verified visual proof of repairs, CivicPatrol ensures every reported hazard is addressed with speed and accountability.
                        </p>
                    </div>
                </div>
            </div>
        </section>

        <!-- 2. HOW IT WORKS - 4-STEP WORKFLOW -->
        <section class="section-accent-green">
            <div class="container reveal">
                <div class="text-center mb-5">
                    <span class="text-success fw-bold text-uppercase small">Simplified Process</span>
                    <h2 class="fw-bold text-white display-6">How CivicPatrol Works</h2>
                </div>
                <div class="row g-4">
                    <div class="col-md-3 col-sm-6">
                        <div class="card h-100 shadow p-3 hover-card bg-dark text-white border-secondary">
                            <div class="card-body d-flex flex-column">
                                <div class="d-flex align-items-center justify-content-between mb-3">
                                    <span class="step-number">1</span>
                                    <i class="bi bi-geo-alt text-success display-6"></i>
                                </div>
                                <h5 class="fw-bold card-title text-white">1. REPORT</h5>
                                <p class="card-text text-light opacity-75 small">Resident tags location, attaches a photo, and receives a reference code.</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3 col-sm-6">
                        <div class="card h-100 shadow p-3 hover-card bg-dark text-white border-secondary">
                            <div class="card-body d-flex flex-column">
                                <div class="d-flex align-items-center justify-content-between mb-3">
                                    <span class="step-number">2</span>
                                    <i class="bi bi-person-gear text-success display-6"></i>
                                </div>
                                <h5 class="fw-bold card-title text-white">2. DISPATCH</h5>
                                <p class="card-text text-light opacity-75 small">Admin assigns LGU techs based on issue domain & coverage zone.</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3 col-sm-6">
                        <div class="card h-100 shadow p-3 hover-card bg-dark text-white border-secondary">
                            <div class="card-body d-flex flex-column">
                                <div class="d-flex align-items-center justify-content-between mb-3">
                                    <span class="step-number">3</span>
                                    <i class="bi bi-tools text-success display-6"></i>
                                </div>
                                <h5 class="fw-bold card-title text-white">3. REPAIR</h5>
                                <p class="card-text text-light opacity-75 small">Field team fixes issue and uploads Proof-of-Repair photo.</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3 col-sm-6">
                        <div class="card h-100 shadow p-3 hover-card bg-dark text-white border-secondary">
                            <div class="card-body d-flex flex-column">
                                <div class="d-flex align-items-center justify-content-between mb-3">
                                    <span class="step-number">4</span>
                                    <i class="bi bi-patch-check text-success display-6"></i>
                                </div>
                                <h5 class="fw-bold card-title text-white">4. VERIFY</h5>
                                <p class="card-text text-light opacity-75 small">Admin audits proof photo & officially closes the ticket.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

       <section class="partners-section py-5" aria-labelledby="partners-title">
    <div class="container">
        <h2 id="partners-title" class="text-center h4 mb-2">
            Response and Coordination Agencies
        </h2>
        <p class="text-center text-muted mb-4">
            Agencies that may coordinate on hazard reports and public-safety response.
        </p>

        <div class="logo-slider-container">
            <div class="logo-slider-track">
                {{-- First set --}}
                <div class="partner-logo-item">
                    <img src="{{ asset('images/partners/lgu-panabo.png') }}" alt="Panabo City LGU">
                    <span>Panabo LGU</span>
                </div>
                <div class="partner-logo-item">
                    <img src="{{ asset('images/partners/city-engineering.png') }}" alt="City Engineering">
                    <span>City Engineering</span>
                </div>
                <div class="partner-logo-item">
                    <img src="{{ asset('images/partners/cenro.png') }}" alt="CENRO Panabo">
                    <span>CENRO</span>
                </div>
                <div class="partner-logo-item">
                    <img src="{{ asset('images/partners/cdrrmo.png') }}" alt="CDRRMO">
                    <span>CDRRMO</span>
                </div>
                <div class="partner-logo-item">
                    <img src="{{ asset('images/partners/dpwh.png') }}" alt="DPWH">
                    <span>DPWH</span>
                </div>
                <div class="partner-logo-item">
                    <img src="{{ asset('images/partners/pnp.png') }}" alt="Panabo PNP">
                    <span>Panabo PNP</span>
                </div>

                {{-- Duplicate set for the seamless scrolling loop --}}
                <div class="partner-logo-item" aria-hidden="true">
                    <img src="{{ asset('images/partners/lgu-panabo.png') }}" alt="">
                    <span>Panabo LGU</span>
                </div>
                <div class="partner-logo-item" aria-hidden="true">
                    <img src="{{ asset('images/partners/city-engineering.png') }}" alt="">
                    <span>City Engineering</span>
                </div>
                <div class="partner-logo-item" aria-hidden="true">
                    <img src="{{ asset('images/partners/cenro.png') }}" alt="">
                    <span>CENRO</span>
                </div>
                <div class="partner-logo-item" aria-hidden="true">
                    <img src="{{ asset('images/partners/cdrrmo.png') }}" alt="">
                    <span>CDRRMO</span>
                </div>
                <div class="partner-logo-item" aria-hidden="true">
                    <img src="{{ asset('images/partners/dpwh.png') }}" alt="">
                    <span>DPWH</span>
                </div>
                <div class="partner-logo-item" aria-hidden="true">
                    <img src="{{ asset('images/partners/pnp.png') }}" alt="">
                    <span>Panabo PNP</span>
                </div>
            </div>
        </div>
    </div>
</section>

        <!-- 4. ACCOUNTABILITY & TRANSPARENCY COMMITMENT -->
        <section class="section-dark">
            <div class="container reveal">
                <div class="card shadow-lg border-secondary bg-dark text-white p-4 hover-card">
                    <div class="card-body">
                        <h3 class="fw-bold text-white mb-4">Our Commitment to Transparency</h3>
                        <div class="row g-4">
                            <div class="col-md-4">
                                <div class="p-3 rounded feature-card h-100">
                                    <h6 class="fw-bold text-white"><i class="bi bi-camera text-success me-2"></i>Photo-Verified Repairs</h6>
                                    <p class="small text-light opacity-75 mb-0">Every ticket requires visual proof before closing.</p>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="p-3 rounded feature-card h-100">
                                    <h6 class="fw-bold text-white"><i class="bi bi-hourglass-split text-success me-2"></i>Live SLA Countdown</h6>
                                    <p class="small text-light opacity-75 mb-0">Track real-time progress from report to resolution.</p>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="p-3 rounded feature-card h-100">
                                    <h6 class="fw-bold text-white"><i class="bi bi-map text-success me-2"></i>Open Data Access</h6>
                                    <p class="small text-light opacity-75 mb-0">Citizens can explore the Hazard & Repair Map to see ongoing and resolved public safety work across all barangays.</p>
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

    <!-- Scroll Reveal JavaScript -->
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            const reveals = document.querySelectorAll(".reveal");
            const reduceMotion = window.matchMedia("(prefers-reduced-motion: reduce)").matches;

            if (reduceMotion || !("IntersectionObserver" in window)) {
                reveals.forEach((reveal) => reveal.classList.add("active"));
                return;
            }

            /* Prepare section directions and card delays before enabling hidden states. */
            reveals.forEach((reveal, revealIndex) => {
                reveal.classList.add(revealIndex % 2 === 0 ? "reveal-from-left" : "reveal-from-right");

                let items = [...reveal.querySelectorAll(".row > [class*='col-']")];
                if (items.length === 0) {
                    items = [...reveal.querySelectorAll(".hover-card, .feature-card")];
                }
                const midpoint = (items.length - 1) / 2;
                items.forEach((item, itemIndex) => {
                    item.classList.add("cascade-item");
                    item.style.setProperty("--cascade-delay", `${Math.min(itemIndex, 6) * 100}ms`);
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

            reveals.forEach((reveal) => {
                observer.observe(reveal);
            });
        });
    </script>
</body>

</html>