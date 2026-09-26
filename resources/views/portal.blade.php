<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PORTAL | CivicPatrol Panabo City Hazard & Repair Tracker </title>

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

            /* Custom CivicPatrol Map Tokens */
            --cp-green: #10b981;
            --cp-green-dark: #059669;
            --cp-green-glow: rgba(16, 185, 129, 0.3);
            --cp-transition-standard: all 0.3s cubic-bezier(0.165, 0.84, 0.44, 1);
        }

        body {
            padding-top: 76px;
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

        .portal-card {
            transition: transform 0.2s ease, box-shadow 0.2s ease;
            border: 2px solid transparent;
        }

        .portal-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 0.5rem 1.5rem rgba(0, 0, 0, 0.15) !important;
        }

        .portal-card-admin:hover {
            border-color: #198754;
        }

        .portal-card-tech:hover {
            border-color: #198754;
        }

        .icon-box {
            width: 64px;
            height: 64px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 50%;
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

        /* Match homepage footer typography and keep Quick Links un-underlined. */
        body > footer {
            color: rgba(255, 255, 255, .68);
            background: #10231a !important;
            font-size: 1rem !important;
        }
        body > footer h6 { font-size: 1rem !important; }
        body > footer .small { font-size: .875rem !important; }
        body > footer .container > .row:first-child > .col-lg-2 a.footer-link,
        body > footer .container > .row:first-child > .col-lg-2 a.footer-link:hover,
        body > footer .container > .row:first-child > .col-lg-2 a.footer-link:focus,
        body > footer .container > .row:first-child > .col-lg-2 a.footer-link:focus-visible {
            text-decoration: none !important;
        }

        /* Polished CivicPatrol portal visual system */
        :root {
            --brand-green: #16804a;
            --brand-green-dark: #11663a;
            --brand-green-light: #eaf5ed;
            --brand-black: #12231b;
            --brand-dark-gray: #193329;
            --brand-offwhite: #f4f7f4;
            --cp-green: #16804a;
            --cp-green-dark: #11663a;
            --cp-green-glow: rgba(22, 128, 74, .18);
            --cp-transition-standard: all .25s cubic-bezier(.2, .7, .25, 1);
        }

        body {
            color: #1b2a21;
            background: #f3f7f3 !important;
            line-height: 1.6;
            -webkit-font-smoothing: antialiased;
        }

        a,
        button,
        .portal-card {
            -webkit-tap-highlight-color: transparent;
        }

        a:focus-visible,
        button:focus-visible {
            outline: 3px solid rgba(22, 128, 74, .42);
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
            letter-spacing: .043em;
        }

        .navbar-brand .text-success {
            color: #b8e986 !important;
        }

        .nav-link {
            font-weight: 553;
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

        /* Match the CivicPatrol About-page navbar and Admin / Tech Login pill. */
        .navbar {
            min-height: 72px;
            background: rgba(18, 35, 27, .97) !important;
            border-bottom: 1px solid rgba(184, 233, 134, .21) !important;
            box-shadow: 0 8px 26px rgba(0, 0, 0, .14) !important;
        }
        .navbar .nav-link {
            padding: .55rem .8rem;
            color: rgba(255, 255, 255, .72) !important;
            font-size: .95rem;
            font-weight: 603;
            line-height: 1.25;
            white-space: nowrap;
            transition: color .2s ease-in-out;
        }
        .navbar .nav-link:hover,
        .navbar .nav-link:focus-visible { color: #b8e986 !important; }
        .navbar .nav-link.active { color: #fff !important; }
        .navbar .nav-portal-btn {
            display: inline-flex;
            min-height: 43px;
            align-items: center;
            justify-content: center;
            gap: .4rem;
            padding: .5rem 1rem;
            color: #f4f7f4 !important;
            background: transparent !important;
            border: 1px solid rgba(255, 255, 255, .35) !important;
            border-radius: 50rem;
            font-size: .876em;
            font-weight: 650;
            line-height: 1.2;
            white-space: nowrap;
            transition: color .25s ease-in-out, background-color .25s ease-in-out, border-color .25s ease-in-out;
        }
        .navbar .nav-portal-btn:hover,
        .navbar .nav-portal-btn:focus-visible {
            color: #12231b !important;
            background: #fff !important;
            border-color: #fff !important;
        }

        header.bg-dark {
            position: relative;
            overflow: hidden;
            padding: clamp(2.7rem, 6vw, 4.25rem) 0 !important;
            color: #fff;
            background: radial-gradient(ellipse at 85% 0%, rgba(184, 233, 134, .16), transparent 32%), linear-gradient(125deg, #10251d, #194a33) !important;
            border-bottom: 1px solid rgba(184, 233, 134, .19);
        }

        header.bg-dark .container {
            position: relative;
            z-index: 1;
        }

        header.bg-dark h1 {
            font-size: clamp(1.8rem, 4vw, 2.55rem);
            letter-spacing: -.04em;
        }

        header.bg-dark p {
            max-width: 620px;
            margin-right: auto;
            margin-left: auto;
            color: rgba(255, 255, 255, .73) !important;
            font-size: .95rem;
        }

        main.container {
            max-width: 1120px;
            padding-top: 1.1rem;
        }

        .alert-success {
            gap: 1.25rem;
            color: #24402d;
            background: #edf7ee;
            border: 1px solid #d1e8d4 !important;
            border-left: 4px solid #16804a !important;
            border-radius: 13px;
            box-shadow: 0 8px 24px rgba(25, 70, 36, .055) !important;
        }

        .alert-success .bi-megaphone-fill {
            display: grid;
            flex: 0 0 42px;
            width: 42px;
            height: 42px;
            place-items: center;
            color: #16804a !important;
            background: #dff0e2;
            border-radius: 12px;
        }

        .alert-success .text-muted {
            color: #647368 !important;
        }

        .alert-success .btn-success {
            border-radius: 9px;
            font-size: .86rem;
        }

        main>section.card {
            padding: clamp(1.25rem, 3vw, 2rem) !important;
            border: 1px solid #e3ebe3 !important;
            border-radius: 18px;
            box-shadow: 0 18px 48px rgba(21, 51, 34, .075) !important;
        }

        main>section.card>.text-center h2 {
            letter-spacing: -.035em;
        }

        main>section.card>.text-center p {
            color: #758279 !important;
        }

        .portal-card {
            position: relative;
            overflow: hidden;
            padding: 1.1rem !important;
            background: #fff !important;
            border: 1px solid #e1e9e1 !important;
            border-radius: 15px;
            box-shadow: 0 8px 24px rgba(20, 50, 31, .055) !important;
            transition: transform .25s ease, box-shadow .25s ease, border-color .25s ease;
        }

        .portal-card::before {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 4px;
            content: "";
            background: #16804a;
            opacity: .72;
        }

        .portal-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 18px 35px rgba(20, 50, 31, .12) !important;
        }

        .portal-card-admin:hover {
            border-color: #16804a !important;
        }

        .portal-card-tech:hover {
            border-color:  #16804a !important;
        }

        .portal-card-tech::before {
            background: #16804a;
        }

        .portal-card .card-body {
            padding: 1rem;
        }

        .portal-card h3 {
            font-size: 1rem;
            letter-spacing: -.015em;
        }

        .portal-card .icon-box {
            flex: 0 0 58px;
            width: 58px;
            height: 58px;
            color: #16804a !important;
            background: #eaf5ed !important;
            border-radius: 16px;
        }

        .portal-card-tech .icon-box {
            color:  #16804a !important;
            background: #eaf2f9 !important;
        }

        .portal-card .badge {
            padding: .42rem .62rem;
            font-size: .68rem;
            font-weight: 700;
            letter-spacing: .025em;
        }

        .portal-card p {
            min-height: 3em;
            line-height: 1.55;
        }

        .portal-card ul {
            padding-top: .25rem;
        }

        .portal-card li {
            color: #59685e !important;
            line-height: 1.45;
        }

        .portal-card li i {
            color: #16804a !important;
        }

        .portal-card .btn {
            min-height: 46px;
            border-radius: 9px;
            letter-spacing: .035em;
        }

        .portal-card-tech .btn-success {
            background:  #16804a;
            border-color:  #16804a;
        }

        .portal-card-tech .btn-success:hover {
            background: #16804a;
            border-color:  #16804a;
        }

        main>section.card hr {
            opacity: .6;
        }

        main>section.card>.text-center.text-muted {
            color: #758279 !important;
            line-height: 1.8;
        }

        main>section.card>.text-center.text-muted .bi-headset {
            color: #16804a;
        }

        main>section.card>.text-center.text-muted a {
            color: #16804a;
            font-weight: 650;
        }

        footer {
            background: #10231a !important;
        }

        footer .navbar-brand .text-success {
            color: #b8e986 !important;
        }

        .footer-link:hover {
            color: #b8e986 !important;
        }

        @media (max-width: 767.98px) {
            body {
                padding-top: 66px;
            }

            main.container {
                padding-top: .7rem;
            }

            .alert-success {
                align-items: stretch !important;
            }

            .alert-success>.d-flex {
                align-items: flex-start !important;
            }

            .alert-success>.btn {
                white-space: normal !important;
            }
        }

        @media (max-width: 575.98px) {
            header.bg-dark {
                padding: 2.3rem 0 !important;
            }

            main>section.card {
                border-radius: 15px;
            }

            .portal-card {
                padding: .65rem !important;
            }

            .portal-card .card-body {
                padding: .85rem;
            }

            .portal-card .d-flex.align-items-center.gap-3 {
                gap: .75rem !important;
            }

            .portal-card .icon-box {
                flex-basis: 50px;
                width: 50px;
                height: 50px;
                border-radius: 14px;
            }

            .portal-card h3 {
                font-size: .93rem;
            }

            .portal-card p {
                min-height: 0;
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
        }
    </style>
</head>

<body class="bg-light d-flex flex-column min-vh-100">
    <!-- NAVBAR -->
    <x-navbar />

    <!-- PAGE HEADER -->
    <header class="bg-dark text-white py-4 mb-4">
        <div class="container text-center">
            <h1 class="h3 fw-bold mb-1">CivicPatrol Staff & Field Access</h1>
            <p class="text-white-50 small mb-0">Select your portal to log in and manage Panabo City public infrastructure.</p>
        </div>
    </header>

    <main class="container mb-5">

        <!-- PUBLIC NOTICE / RESIDENT SAFETY NET -->
        <div class="alert alert-success border-success d-flex flex-column flex-md-row align-items-center justify-content-between p-3 mb-4 shadow-sm" role="alert">
            <div class="d-flex align-items-center mb-2 mb-md-0">
                <i class="bi bi-megaphone-fill fs-4 me-3 text-success"></i>
                <div>
                    <strong class="d-block text-dark">Are you a resident reporting a hazard?</strong>
                    <span class="small text-muted">No login required to file public reports or track repairs!</span>
                </div>
            </div>
            <a href="{{ url('/report') }}" class="btn btn-success fw-semibold text-nowrap">
                <i class="bi bi-plus-circle me-1"></i>Click Here to File a Hazard Report
            </a>
        </div>

        <!-- PORTAL SELECTION CONTAINER -->
        <section class="card shadow-sm border-0 p-4 bg-white mb-4">
            <div class="text-center mb-4">
                <h2 class="h4 fw-bold text-dark mb-1">CHOOSE YOUR ACCESS PORTAL</h2>
                <p class="text-muted small mb-3">Select your designated role to proceed to the secure authentication gate.</p>

                {{-- Notice for residents placed here --}}
                <div class="alert alert-secondary text-center small mx-auto" style="max-width: 600px;" role="alert">
                    <i class="bi bi-info-circle me-1"></i>
                    This portal is restricted to <strong>CivicPatrol Administrators and Technicians only</strong>.
                </div>
            </div>

            <div class="row g-4 justify-content-center">

                <!-- ADMINISTRATIVE DISPATCH PORTAL -->
                <div class="col-md-6 col-lg-5">
                    <div class="card h-100 shadow-sm portal-card portal-card-admin bg-light p-3">
                        <div class="card-body d-flex flex-column">
                            <div class="d-flex align-items-center gap-3 mb-3">
                                <div class="icon-box bg-success-subtle text-success">
                                    <i class="bi bi-building fs-2"></i>
                                </div>
                                <div>
                                    <h3 class="h5 fw-bold mb-0 text-dark">ADMINISTRATIVE DISPATCH</h3>
                                    <span class="badge bg-success text-white">Management</span>
                                </div>
                            </div>

                            <p class="text-muted small mb-3">
                                Designated for Municipal Managers, Department Heads, and LGU Dispatch Officers.
                            </p>

                            <ul class="list-unstyled small text-secondary mb-4 flex-grow-1">
                                <li class="mb-2"><i class="bi bi-check-circle-fill text-success me-2"></i>Review & Assign Public Tickets</li>
                                <li class="mb-2"><i class="bi bi-check-circle-fill text-success me-2"></i>SLA Performance Analytics</li>
                                <li class="mb-2"><i class="bi bi-check-circle-fill text-success me-2"></i>Resource & Crew Allocation</li>
                            </ul>

                            <a href="{{ url('/adminlogin') }}" class="btn btn-success w-100 fw-bold py-2">
                                LOG IN AS ADMIN <i class="bi bi-arrow-right ms-1"></i>
                            </a>
                        </div>
                    </div>
                </div>

                <!-- FIELD TECHNICIAN PORTAL -->
                <div class="col-md-6 col-lg-5">
                    <div class="card h-100 shadow-sm portal-card portal-card-tech bg-light p-3">
                        <div class="card-body d-flex flex-column">
                            <div class="d-flex align-items-center gap-3 mb-3">
                                <div class="icon-box bg-success-subtle text-success">
                                    <i class="bi bi-tools fs-2"></i>
                                </div>
                                <div>
                                    <h3 class="h5 fw-bold mb-0 text-dark">FIELD TECHNICIAN PORTAL</h3>
                                    <span class="badge bg-success text-white">Field Operations</span>
                                </div>
                            </div>

                            <p class="text-muted small mb-3">
                                Designated for Field Crews, On-Site Repair Teams, and Inspection Officers.
                            </p>

                            <ul class="list-unstyled small text-secondary mb-4 flex-grow-1">
                                <li class="mb-2"><i class="bi bi-check-circle-fill text-success me-2"></i>View Assigned Work Orders</li>
                                <li class="mb-2"><i class="bi bi-check-circle-fill text-success me-2"></i>Update Repair Status & Proof Photos</li>
                                <li class="mb-2"><i class="bi bi-check-circle-fill text-success me-2"></i>Quick PIN & Mobile Access</li>
                            </ul>

                            <a href="{{ url('/techlogin') }}" class="btn btn-success w-100 fw-bold py-2">
                                LOG IN AS TECHNICIAN <i class="bi bi-arrow-right ms-1"></i>
                            </a>
                        </div>
                    </div>
                </div>

                <hr class="my-4 text-secondary opacity-25">

                <div class="text-center text-muted small">
                    <i class="bi bi-headset me-1"></i>Need assistance? Contact LGU IT Helpdesk: <strong>(084) XXX-XXXX</strong> | <a href="mailto:support@panabocity.gov.ph" class="text-decoration-none">support@panabocity.gov.ph</a>
                </div>
        </section>

    </main>

    <!-- FOOTER -->
    <x-footer />

</body>

</html>