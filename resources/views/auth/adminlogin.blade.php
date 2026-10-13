<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ADMIN LOGIN | CivicPatrol Panabo City Hazard & Repair Tracker </title>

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
            --brand-green: #16804a;
            --brand-dark-green: #11663a;
            --brand-light-green: #eaf5ed;
            --brand-black: #12231b;
            --brand-lime: #b8e986
        }

        *,
        *::before,
        *::after {
            box-sizing: border-box
        }

        html,
        body.admin-login-page,
        body.tech-login-page {
            min-height: 100%;
            margin: 0 !important
        }

        body.admin-login-page,
        body.tech-login-page {
            min-height: 100vh;
            min-height: 100svh;
            padding: 0 !important;
            color: #1b2a21;
            background: #f4f7f4;
            line-height: 1.55;
            font-family: system-ui, -apple-system, "Segoe UI", Roboto, sans-serif;
            -webkit-font-smoothing: antialiased;
            overflow-x: hidden
        }

        .login-wrapper {
            min-height: 100vh;
            min-height: 100svh
        }

        .hero-section {
            position: relative;
            isolation: isolate;
            overflow: hidden;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            padding: clamp(2rem, 4vw, 3.5rem) !important;
            color: #fff;
            background-image: linear-gradient(115deg, rgba(12, 29, 21, .91), rgba(12, 29, 21, .58)), url('/images/herofinal.jpg');
            background-position: center;
            background-size: cover
        }

        .hero-section::after {
            position: absolute;
            z-index: -1;
            right: -120px;
            bottom: -180px;
            width: 420px;
            height: 420px;
            content: "";
            border: 1px solid rgba(255, 255, 255, .14);
            border-radius: 50%;
            box-shadow: 0 0 0 36px rgba(255, 255, 255, .035), 0 0 0 78px rgba(255, 255, 255, .025);
            pointer-events: none
        }

        .hero-nav {
            display: flex;
            align-items: center;

            width: 100%;
            animation: loginSlideInLeft .55s var(--ease-out) both
        }

        .hero-nav .text-success,
        .hero-section .text-success {
            color: var(--brand-lime) !important
        }

        .hero-nav .fw-bold {
            letter-spacing: .075em
        }

        .hero-brand {
            font-weight: 800;
            font-size: 1.5rem;
            letter-spacing: .05em;
            line-height: 1;
            text-decoration: none;
        }

        .hero-brand:hover {
            text-decoration: none;
        }

        .hero-brand .brand-civic {
            color: #ffffff;
        }

        .hero-brand .brand-patrol {
            color: #2ea765;
        }

        /* green "PATROL" like your image */

        .badge-official {
            color: #10251a !important;
            background: var(--brand-lime);
            font-size: .69rem;
            letter-spacing: .12em;
            font-weight: 800;
            padding: .4rem .9rem;
            border-radius: 50rem;
            text-transform: uppercase
        }

        .hero-section h1 {
            font-size: clamp(2.35rem, 4.1vw, 4rem);
            line-height: 1.07;
            letter-spacing: -.045em
        }

        .hero-section p {
            color: rgba(255, 255, 255, .79) !important;
            line-height: 1.75
        }

        .hero-section .border-top {
            border-color: rgba(255, 255, 255, .19) !important
        }

        .hero-section>.my-auto {
            animation: loginSlideInLeft .65s var(--ease-out) .12s both
        }

        .hero-section>.w-100 {
            animation: loginSlideInLeft .55s var(--ease-out) .22s both
        }

        .form-section {
            position: relative;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: clamp(1.25rem, 4vw, 3rem) !important;
            background: radial-gradient(ellipse at 100% 0%, rgba(22, 128, 74, .07), transparent 36%), #f4f7f4
        }

        .login-card {
            max-width: 440px;
            width: 100%;
            padding: clamp(1.4rem, 3vw, 2.5rem) !important;
            background: #fff;
            border: 1px solid #e2eae2;
            border-radius: 20px;
            box-shadow: 0 22px 60px rgba(18, 47, 29, .11);
            animation: loginSlideInRight .7s var(--ease-out) .08s both
        }

        .login-card>.mb-3 a {
            color: #6c7a70 !important;
            transition: color .2s ease
        }

        .login-card>.mb-3 a:hover {
            color: var(--brand-green) !important
        }

        .brand-icon-box {
            width: 62px;
            height: 62px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            background: linear-gradient(145deg, #eaf5ed, #dff0e3);
            border: 1px solid #d4e9d9;
            border-radius: 17px
        }

        .login-card h2 {
            letter-spacing: -.025em
        }

        .login-card .text-muted {
            color: #748178 !important
        }

        .login-card .form-label {
            color: #394a3e !important
        }

        .login-card .form-control,
        .login-card .input-group-text {
            min-height: 48px;
            border-color: #dce5dc;
            background-color: #fff !important
        }

        .login-card .input-group-text {
            min-width: 46px;
            justify-content: center;
            color: #738177 !important;
            background: #f8faf8 !important;
            border-radius: 10px 0 0 10px
        }

        .login-card .input-group .form-control {
            border-radius: 0 10px 10px 0;
            color: #1b2a21;
            box-shadow: none;
            transition: border-color .2s ease, box-shadow .2s ease
        }

        .login-card .form-control::placeholder {
            color: #a0aaa2
        }

        .login-card .form-control:focus {
            position: relative;
            z-index: 3;
            border-color: #55a372;
            box-shadow: 0 0 0 3px rgba(22, 128, 74, .12)
        }

        .login-card .form-control.is-invalid {
            background-image: none
        }

        .login-card .form-check-input {
            width: 1.05rem;
            height: 1.05rem;
            margin-top: .18rem;
            cursor: pointer
        }

        .login-card .form-check-input:checked {
            background-color: var(--brand-green);
            border-color: var(--brand-green)
        }

        .login-card .form-check-label {
            cursor: pointer
        }

        .login-card .text-success.text-decoration-none {
            font-weight: 650
        }

        .btn-green {
            min-height: 49px;
            color: #10251a;
            background: var(--brand-lime);
            border: 0;
            border-radius: 10px;
            font-weight: 750;
            box-shadow: 0 7px 17px rgba(22, 128, 74, .13);
            transition: background-color .2s ease, transform .2s ease, box-shadow .2s ease
        }

        .btn-green:hover {
            color: #10251a;
            background: #c9f39f;
            transform: translateY(-1px);
            box-shadow: 0 10px 22px rgba(22, 128, 74, .19)
        }

        .login-card .alert {
            border-radius: 10px
        }

        .login-card .alert-danger {
            color: #842029;
            background: #fff2f1;
            border-color: #f0cfcb
        }

        .login-card .alert-success {
            color: #245c35;
            background: #edf7ee;
            border-color: #d1e8d4
        }

        .login-card .text-center.mt-3 {
            padding-top: 1rem;
            border-top: 1px solid #edf1ed
        }

        .login-card .text-center.mt-3 small {
            color: #77847b !important
        }

        /* DEMO: signed-in panel + demo credentials hint */
        .demo-hint {
            background: #f3f9f4;
            border: 1px dashed #b7d9c2;
            border-radius: 10px;
            padding: .65rem .85rem;
            font-size: .78rem;
            color: #365443
        }

        .demo-hint code {
            color: #11663a;
            background: #e4f3ea;
            padding: .05rem .35rem;
            border-radius: 5px
        }

        .demo-link {
            display: flex;
            align-items: center;
            gap: .6rem;
            padding: .7rem .9rem;
            border: 1px solid #e2eae2;
            border-radius: 10px;
            color: #1b2a21;
            text-decoration: none;
            font-weight: 650;
            transition: background-color .15s ease, border-color .15s ease
        }

        .demo-link:hover {
            background: #f2f6f2;
            border-color: #b7d9c2;
            color: #11663a
        }

        @keyframes loginSlideInLeft {
            from {
                opacity: 0;
                transform: translate3d(-24px, 0, 0)
            }

            to {
                opacity: 1;
                transform: translate3d(0, 0, 0)
            }
        }

        @keyframes loginSlideInRight {
            from {
                opacity: 0;
                transform: translate3d(24px, 10px, 0) scale(.99)
            }

            to {
                opacity: 1;
                transform: translate3d(0, 0, 0) scale(1)
            }
        }

        @keyframes loginRainIn {
            from {
                opacity: 0;
                transform: translate3d(0, -10px, 0) scale(.99)
            }

            to {
                opacity: 1;
                transform: translate3d(0, 0, 0) scale(1)
            }
        }

        .login-card>.mb-3,
        .login-card>.text-center,
        .login-card>form,
        .login-card>.text-center.mt-3 {
            animation: loginRainIn .5s var(--ease-out) both
        }

        .login-card>.mb-3 {
            animation-delay: .22s
        }

        .login-card>.text-center.d-lg-none {
            animation-delay: .28s
        }

        .login-card>.text-center.mb-4 {
            animation-delay: .34s
        }

        .login-card>form {
            animation-delay: .44s
        }

        .login-card>.text-center.mt-3 {
            animation-delay: .56s
        }

        @media (min-width:992px) {
            .login-wrapper>.hero-section {
                flex: 0 0 58.333333%;
                width: 58.333333%;
                max-width: 58.333333%
            }

            .login-wrapper>.form-section {
                flex: 0 0 41.666667%;
                width: 41.666667%;
                max-width: 41.666667%
            }
        }

        @media (max-width:991.98px) {
            .form-section {
                min-height: 100vh;
                min-height: 100svh
            }

            .login-card {
                max-width: 460px
            }
        }

        @media (max-width:575.98px) {
            .form-section {
                align-items: flex-start !important;
                padding: 1.25rem !important
            }

            .login-card {
                margin: auto 0;
                padding: 1.35rem !important;
                border-radius: 17px
            }

            .login-card>.mb-3 {
                margin-bottom: 1.4rem !important
            }

            .login-card .text-center.mb-4 {
                margin-bottom: 1.5rem !important
            }
        }
    </style>
</head>

<body class="admin-login-page">

    <div class="container-fluid p-0">
        <div class="row g-0 login-wrapper">

            <!-- LEFT HERO SECTION (ADMIN PORTAL ACCESS) -->
            <div
                class="col-lg-7 d-none d-lg-flex hero-section text-white p-4 p-xl-5 flex-column justify-content-between">

                <!-- Top Brand Line -->
                <div class="hero-nav d-flex align-items-center justify-content-between">
                    <div class="fw-bold fs-5 tracking-wide">
                        <a href="{{ url('/') }}" class="cp-brand" aria-label="CivicPatrol home">
                            <span class="cp-brand-mark"><i class="bi bi-shield-check"></i></span>
                            <span class="cp-brand-word">CIVIC<em>PATROL</em></span>
                        </a>
                    </div>
                </div>

                <!-- Main Hero Headline Content -->
                <div class="my-auto text-center px-4 py-5">
                    <div class="mb-3">
                        <span class="badge badge-official fw-bold">ADMIN PORTAL ACCESS</span>
                    </div>
                    <h1 class="display-5 fw-bold text-white mb-3 lh-tight">
                        Central Command.<br>Operations & Oversight.
                    </h1>
                    <p class="text-white-50 mx-auto fs-6 max-w-lg mb-0" style="max-width: 580px;">
                        Manage civic reports, dispatch field repair teams, oversee asset maintenance, and analyze
                        city-wide infrastructure performance in real-time.
                    </p>
                </div>

                <!-- Bottom Footer Tagline -->
                <div class="w-100 text-white-50 small text-start border-top border-secondary-subtle pt-3">
                    <i class="bi bi-shield-lock me-1 text-success"></i> Panabo City Central Administration & System
                    Governance
                </div>
            </div>

            <!-- RIGHT FORM SECTION -->
            <div class="col-lg-5 form-section d-flex align-items-center justify-content-center p-4 p-sm-5">
                <div class="login-card p-4 p-sm-5">

                    <div class="mb-3">
                        <a href="{{ url('/portal') }}"
                            class="text-decoration-none text-muted small d-inline-flex align-items-center gap-1 hover-green">
                            <i class="bi bi-arrow-left"></i> Back to Main Portal
                        </a>
                    </div>

                    <!-- Mobile Header (visible only on mobile) -->
                    <div class="text-center d-lg-none mb-3">
                        <span class="fw-bold fs-4 text-dark">
                            CIVIC<span class="text-success">PATROL</span>
                        </span>
                    </div>

                    <!-- Header & Branding -->
                    <div class="text-center mb-4">
                        <div class="brand-icon-box mb-3">
                            <i class="bi bi-shield-lock-fill text-success fs-2"></i>
                        </div>
                        <h2 class="h4 fw-bold text-dark mb-1">Admin Portal Access</h2>
                        <p class="text-muted small mb-0">Enter your credentials to manage system operations.</p>
                    </div>

                    <!-- Session Status Alert -->
                    @if (session('status'))
                        <div class="alert alert-success alert-dismissible fade show small" role="alert">
                            {{ session('status') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert"
                                aria-label="Close"></button>
                        </div>
                    @endif

                    <!-- Global Error Alert -->
                    @if ($errors->any())
                        <div class="alert alert-danger alert-dismissible fade show small mb-4" role="alert">
                            <i class="bi bi-exclamation-triangle-fill me-1"></i>
                            {{ $errors->first() }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert"
                                aria-label="Close"></button>
                        </div>
                    @endif

                    @if (session('demo_admin'))
                        {{-- DEMO: signed-in panel (session) --}}
                        <div class="mb-3">
                            <p class="small text-muted mb-1">Signed in as</p>
                            <p class="fw-bold mb-0">{{ session('demo_admin.name') }}</p>
                            <p class="small text-muted mb-0">{{ session('demo_admin.email') }} &bull;
                                {{ session('demo_admin.logged_in_at') }}</p>
                        </div>

                        <div class="d-flex flex-column gap-2 mb-3">
                            <a href="{{ route('admin.performance') }}" class="demo-link"><i
                                    class="bi bi-speedometer2 text-success"></i> Open the Admin Dashboard</a>
                            <a href="{{ url('/map') }}" class="demo-link"><i
                                    class="bi bi-geo-alt-fill text-success"></i> Open the Live Map</a>
                            <a href="{{ url('/demo/reset') }}" class="demo-link"><i
                                    class="bi bi-arrow-counterclockwise text-success"></i> Reset demo data</a>
                        </div>

                        <form method="POST" action="{{ route('demo.adminlogout') }}">
                            @csrf
                            <button type="submit" class="btn btn-outline-secondary">Sign out</button>
                        </form>
                    @else
                        {{-- DEMO: login form (session + array) --}}
                        <form method="POST" action="{{ route('demo.adminlogin.submit') }}">
                            @csrf

                            <div class="mb-3">
                                <label for="email" class="form-label small fw-semibold text-secondary">Email
                                    Address</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light text-muted border-end-0"><i
                                            class="bi bi-envelope"></i></span>
                                    <input type="email"
                                        class="form-control border-start-0 @error('email') is-invalid @enderror"
                                        id="email" name="email" value="{{ old('email') }}"
                                        placeholder="admin@panabocity.gov.ph" required autofocus>
                                </div>
                            </div>

                            <div class="mb-3">
                                <label for="password"
                                    class="form-label small fw-semibold text-secondary">Password</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light text-muted border-end-0"><i
                                            class="bi bi-key"></i></span>
                                    <input type="password"
                                        class="form-control border-start-0 @error('password') is-invalid @enderror"
                                        id="password" name="password" placeholder="••••••••" required>
                                </div>
                            </div>

                            <div class="form-check mb-3">
                                <input class="form-check-input" type="checkbox" name="remember" id="remember"
                                    {{ old('remember') ? 'checked' : '' }}>
                                <label class="form-check-label small text-secondary" for="remember">Keep me signed in
                                    on this device</label>
                            </div>

                            <div class="demo-hint mb-3">
                                <i class="bi bi-info-circle me-1"></i> Demo login:
                                <code>admin@panabocity.gov.ph</code> / <code>admin123</code>
                            </div>

                            <button type="submit" class="btn btn-green w-100 mb-3 shadow-sm">
                                <i class="bi bi-box-arrow-in-right me-2"></i>Sign In to Admin Panel
                            </button>
                        </form>
                    @endif

                    {{-- ===================== ORIGINAL DATABASE LOGIN FORM (commented out, kept) =====================
                    <!-- Login Form -->
                    <form method="POST" action="{{ route('adminlogin') }}">
                        @csrf

                        <!-- Email Input -->
                        <div class="mb-3">
                            <label for="email" class="form-label small fw-semibold text-secondary">Email Address</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light text-muted border-end-0">
                                    <i class="bi bi-envelope"></i>
                                </span>
                                <input
                                    type="email"
                                    class="form-control border-start-0 @error('email') is-invalid @enderror"
                                    id="email"
                                    name="email"
                                    value="{{ old('email') }}"
                                    placeholder="admin@panabocity.gov.ph"
                                    required
                                    autofocus>
                            </div>
                        </div>

                        <!-- Password Input -->
                        <div class="mb-3">
                            <div class="d-flex justify-content-between align-items-center mb-1">
                                <label for="password" class="form-label small fw-semibold text-secondary mb-0">Password</label>
                                @if (Route::has('password.request'))
                                <a href="{{ route('password.request') }}" class="small text-success text-decoration-none">Forgot?</a>
                                @endif
                            </div>
                            <div class="input-group">
                                <span class="input-group-text bg-light text-muted border-end-0">
                                    <i class="bi bi-key"></i>
                                </span>
                                <input
                                    type="password"
                                    class="form-control border-start-0 @error('password') is-invalid @enderror"
                                    id="password"
                                    name="password"
                                    placeholder="••••••••"
                                    required>
                            </div>
                        </div>

                        <!-- Remember Me Checkbox -->
                        <div class="form-check mb-4">
                            <input class="form-check-input" type="checkbox" name="remember" id="remember" {{ old('remember') ? 'checked' : '' }}>
                            <label class="form-check-label small text-secondary" for="remember">
                                Keep me signed in on this device
                            </label>
                        </div>

                        <!-- Submit Button -->
                        <button type="submit" class="btn btn-green w-100 mb-3 shadow-sm">
                            <i class="bi bi-box-arrow-in-right me-2"></i>Sign In to Admin Panel
                        </button>
                    </form>
                    ===================== END ORIGINAL DATABASE LOGIN FORM ===================== --}}

                    <!-- Footer Note -->
                    <div class="text-center mt-3">
                        <small class="text-muted" style="font-size: 0.75rem;">
                            <i class="bi bi-lock me-1"></i> Authorized Personnel Only • Protected Area
                        </small>
                    </div>

                </div>
            </div>

        </div>
    </div>

    <!-- Bootstrap 5 JS Bundle -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>
