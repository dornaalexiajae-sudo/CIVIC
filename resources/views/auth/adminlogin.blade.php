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
        :root {
            --brand-green: #198754;
            --brand-dark-green: #146c43;
            --brand-black: #111111;
            --brand-light-green: #e8f5e9;
        }

        body {
            min-height: 100vh;
            background-color: var(--brand-black);
            font-family: system-ui, -apple-system, "Segoe UI", Roboto, sans-serif;
            overflow-x: hidden;
        }

        /* Split Screen Container */
        .login-wrapper {
            min-height: 100vh;
        }

        /* Left Hero Section (Matching Landing Page Style) */
        .hero-section {
            background: linear-gradient(rgba(17, 17, 17, 0.85), rgba(17, 17, 17, 0.92)),
                url('/images/herofinal.jpg') center/cover no-repeat;
            position: relative;
            border-right: 1px solid rgba(255, 255, 255, 0.1);
        }

        /* Top Header Nav Mockup inside Hero */
        .hero-nav {
            width: 100%;
        }

        .hero-nav-link {
            color: #d1d5db;
            text-decoration: none;
            font-size: 0.875rem;
            transition: color 0.2s ease;
        }

        .hero-nav-link:hover,
        .hero-nav-link.active {
            color: #ffffff;
        }

        .badge-official {
            background-color: var(--brand-green);
            color: #ffffff;
            font-size: 0.75rem;
            letter-spacing: 0.5px;
            padding: 0.4rem 0.9rem;
            border-radius: 50rem;
            text-transform: uppercase;
        }

        /* Right Form Section Styling */
        .form-section {
            background-color: #0d0d0d;
        }

        .login-card {
            max-width: 420px;
            width: 100%;
            background: #ffffff;
            border-radius: 16px;
            border: 1px solid #e2e8f0;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.4);
        }

        .btn-green {
            background-color: var(--brand-green);
            color: #ffffff;
            border: none;
            padding: 0.75rem;
            font-weight: 600;
            border-radius: 8px;
            transition: all 0.2s ease;
        }

        .btn-green:hover {
            background-color: var(--brand-dark-green);
            color: #ffffff;
            transform: translateY(-1px);
        }

        .form-control:focus {
            border-color: var(--brand-green);
            box-shadow: 0 0 0 4px rgba(25, 135, 84, 0.15);
        }

        .brand-icon-box {
            width: 56px;
            height: 56px;
            background-color: var(--brand-light-green);
            border-radius: 14px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
        }

        /* Refined CivicPatrol administrator sign-in visual system */
        :root {
            --brand-green: #16804a;
            --brand-dark-green: #11663a;
            --brand-light-green: #eaf5ed;
            --brand-black: #12231b;
            --brand-lime: #b8e986;
        }

        *,
        *::before,
        *::after {
            box-sizing: border-box;
        }

        body {
            min-height: 100vh;
            min-height: 100svh;
            color: #1b2a21;
            background: #f4f7f4;
            line-height: 1.55;
            -webkit-font-smoothing: antialiased;
        }

        a,
        button {
            -webkit-tap-highlight-color: transparent;
        }

        a:focus-visible,
        button:focus-visible,
        input:focus-visible {
            outline: 3px solid rgba(22, 128, 74, .42);
            outline-offset: 3px;
        }

        .login-wrapper {
            min-height: 100vh;
            min-height: 100svh;
        }

        .hero-section {
            position: relative;
            isolation: isolate;
            overflow: hidden;
            padding: clamp(2rem, 4vw, 3.5rem) !important;
            background-image: linear-gradient(115deg, rgba(12, 29, 21, .91), rgba(12, 29, 21, .58)), url('/images/herofinal.jpg');
            background-position: center;
            background-size: cover;
            border-right: 0;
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
            pointer-events: none;
        }

        .hero-nav .text-success {
            color: var(--brand-lime) !important;
        }

        .hero-nav .fw-bold {
            letter-spacing: .075em;
        }

        .badge-official {
            color: #10251a;
            background: var(--brand-lime);
            font-size: .69rem;
            letter-spacing: .12em;
            font-weight: 800;
        }

        .hero-section h1 {
            font-size: clamp(2.4rem, 4.1vw, 4.1rem);
            line-height: 1.06;
            letter-spacing: -.045em;
        }

        .hero-section p {
            color: rgba(255, 255, 255, .78) !important;
            line-height: 1.75;
        }

        .hero-section .border-top {
            border-color: rgba(255, 255, 255, .19) !important;
        }

        .hero-section .text-success {
            color: var(--brand-lime) !important;
        }

        .form-section {
            position: relative;
            padding: clamp(1.25rem, 4vw, 3rem) !important;
            background: radial-gradient(ellipse at 100% 0%, rgba(22, 128, 74, .07), transparent 36%), #f4f7f4;
        }

        .login-card {
            max-width: 440px;
            padding: clamp(1.4rem, 3vw, 2.5rem) !important;
            border: 1px solid #e2eae2;
            border-radius: 20px;
            box-shadow: 0 22px 60px rgba(18, 47, 29, .11);
        }

        .login-card>.mb-3 a {
            color: #6c7a70 !important;
            transition: color .2s ease;
        }

        .login-card>.mb-3 a:hover {
            color: var(--brand-green) !important;
        }

        .brand-icon-box {
            width: 62px;
            height: 62px;
            background: linear-gradient(145deg, #eaf5ed, #dff0e3);
            border: 1px solid #d4e9d9;
            border-radius: 17px;
        }

        .login-card h2 {
            letter-spacing: -.025em;
        }

        .login-card .text-muted {
            color: #748178 !important;
        }

        .login-card .form-label {
            color: #394a3e !important;
        }

        .login-card .form-control,
        .login-card .input-group-text {
            min-height: 48px;
            border-color: #dce5dc;
            background-color: #fff !important;
        }

        .login-card .input-group-text {
            min-width: 46px;
            justify-content: center;
            color: #738177 !important;
            background: #f8faf8 !important;
        }

        .login-card .input-group-text:first-child {
            border-radius: 10px 0 0 10px;
        }

        .login-card .input-group .form-control {
            border-radius: 0 10px 10px 0;
        }

        .login-card .form-control {
            color: #1b2a21;
            box-shadow: none;
        }

        .login-card .form-control::placeholder {
            color: #a0aaa2;
        }

        .login-card .form-control:focus {
            position: relative;
            z-index: 3;
            border-color: #55a372;
            box-shadow: 0 0 0 3px rgba(22, 128, 74, .12);
        }

        .login-card .form-control.is-invalid {
            background-image: none;
        }

        .login-card .form-check-input {
            width: 1.05rem;
            height: 1.05rem;
            margin-top: .18rem;
            cursor: pointer;
        }

        .login-card .form-check-input:checked {
            background-color: var(--brand-green);
            border-color: var(--brand-green);
        }

        .login-card .form-check-label {
            cursor: pointer;
        }

        .login-card .text-success.text-decoration-none {
            font-weight: 650;
        }

        .btn-green {
            min-height: 49px;
            color: #10251a;
            background: var(--brand-lime);
            border: 0;
            border-radius: 10px;
            font-weight: 750;
            box-shadow: 0 7px 17px rgba(22, 128, 74, .13);
        }

        .btn-green:hover {
            color: #10251a;
            background: #c9f39f;
            transform: translateY(-1px);
            box-shadow: 0 10px 22px rgba(22, 128, 74, .19);
        }

        .login-card .alert {
            border-radius: 10px;
        }

        .login-card .alert-danger {
            color: #842029;
            background: #fff2f1;
            border-color: #f0cfcb;
        }

        .login-card .alert-success {
            color: #245c35;
            background: #edf7ee;
            border-color: #d1e8d4;
        }

        .login-card .text-center.mt-3 {
            padding-top: 1rem;
            border-top: 1px solid #edf1ed;
        }

        .login-card .text-center.mt-3 small {
            color: #77847b !important;
        }

        /* Motion-only entrance: preserves the existing split-screen design and form behavior. */
        @keyframes loginSlideInLeft {
            from {
                opacity: 0;
                transform: translate3d(-24px, 0, 0);
            }

            to {
                opacity: 1;
                transform: translate3d(0, 0, 0);
            }
        }

        @keyframes loginSlideInRight {
            from {
                opacity: 0;
                transform: translate3d(24px, 10px, 0) scale(.99);
            }

            to {
                opacity: 1;
                transform: translate3d(0, 0, 0) scale(1);
            }
        }

        @keyframes loginRainIn {
            from {
                opacity: 0;
                transform: translate3d(0, -10px, 0) scale(.99);
            }

            to {
                opacity: 1;
                transform: translate3d(0, 0, 0) scale(1);
            }
        }

        .hero-nav {
            animation: loginSlideInLeft .55s cubic-bezier(.2, .7, .25, 1) both;
        }

        .hero-section>.my-auto {
            animation: loginSlideInLeft .65s cubic-bezier(.2, .7, .25, 1) .12s both;
        }

        .hero-section>.w-100 {
            animation: loginSlideInLeft .55s cubic-bezier(.2, .7, .25, 1) .22s both;
        }

        .form-section>.login-card {
            animation: loginSlideInRight .7s cubic-bezier(.2, .7, .25, 1) .08s both;
        }

        .login-card>.mb-3,
        .login-card>.text-center,
        .login-card>form,
        .login-card>.text-center.mt-3 {
            animation: loginRainIn .5s cubic-bezier(.2, .7, .25, 1) both;
        }

        .login-card>.mb-3 {
            animation-delay: .22s;
        }

        .login-card>.text-center.d-lg-none {
            animation-delay: .28s;
        }

        .login-card>.text-center.mb-4 {
            animation-delay: .34s;
        }

        .login-card>form {
            animation-delay: .44s;
        }

        .login-card>.text-center.mt-3 {
            animation-delay: .56s;
        }

        @media (max-width: 991.98px) {
            .form-section {
                min-height: 100vh;
                min-height: 100svh;
            }

            .login-card {
                max-width: 460px;
            }
        }

        @media (max-width: 575.98px) {
            .form-section {
                align-items: flex-start !important;
                padding: 1.25rem !important;
            }

            .login-card {
                margin: auto 0;
                padding: 1.35rem !important;
                border-radius: 17px;
            }

            .login-card>.mb-3 {
                margin-bottom: 1.4rem !important;
            }

            .login-card .text-center.mb-4 {
                margin-bottom: 1.5rem !important;
            }
        }

        @media (prefers-reduced-motion: reduce) {

            *,
            *::before,
            *::after {
                animation-duration: .01ms !important;
                animation-iteration-count: 1 !important;
                transition-duration: .01ms !important;
            }

            .hero-nav,
            .hero-section>.my-auto,
            .hero-section>.w-100,
            .form-section>.login-card,
            .login-card>.mb-3,
            .login-card>.text-center,
            .login-card>form,
            .login-card>.text-center.mt-3 {
                animation: none !important;
                opacity: 1 !important;
                transform: none !important;
            }
        }

        /* This login screen has no fixed navbar, so cancel the shared layout offset. */
        html,
        body.admin-login-page {
            min-height: 100%;
            margin: 0 !important;
        }

        body.admin-login-page {
            min-height: 100vh;
            min-height: 100svh;
            padding: 0 !important;
        }

        body.admin-login-page > .container-fluid,
        body.admin-login-page .login-wrapper {
            min-height: 100vh;
            min-height: 100svh;
            margin-top: 0 !important;
        }
    </style>
</head>

<body class="admin-login-page">

    <div class="container-fluid p-0">
        <div class="row g-0 login-wrapper">

            <!-- LEFT HERO SECTION (ADMIN PORTAL ACCESS) -->
            <div class="col-lg-7 d-none d-lg-flex hero-section text-white p-4 p-xl-5 flex-column justify-content-between">

                <!-- Top Brand Line -->
                <div class="hero-nav d-flex align-items-center justify-content-between">
                    <div class="fw-bold fs-5 tracking-wide">
                        <a class="navbar-brand d-flex align-items-center me-4 text-white fw-bold text-decoration-none" href="{{ url('/') }}" aria-label="CivicPatrol home">
                            <span class="brand-mark rounded-3 me-2 d-inline-flex align-items-center justify-content-center" style="background-color: #a3e635; color: #0d2319; width: 38px; height: 38px;">
                                <i class="bi bi-shield-check fs-5"></i>
                            </span>
                            <span class="brand-word tracking-wide" style="font-size: 1.25rem;">
                                CIVIC<span style="color: #a3e635;">PATROL</span>
                            </span>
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
                        Manage civic reports, dispatch field repair teams, oversee asset maintenance, and analyze city-wide infrastructure performance in real-time.
                    </p>
                </div>

                <!-- Bottom Footer Tagline -->
                <div class="w-100 text-white-50 small text-start border-top border-secondary-subtle pt-3">
                    <i class="bi bi-shield-lock me-1 text-success"></i> Panabo City Central Administration & System Governance
                </div>
            </div>

            <!-- RIGHT FORM SECTION -->
            <div class="col-lg-5 form-section d-flex align-items-center justify-content-center p-4 p-sm-5">
                <div class="login-card p-4 p-sm-5">

                    <div class="mb-3">
                        <a href="{{ url('/portal') }}" class="text-decoration-none text-muted small d-inline-flex align-items-center gap-1 hover-green">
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
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                    @endif

                    <!-- Global Error Alert -->
                    @if ($errors->any())
                    <div class="alert alert-danger alert-dismissible fade show small mb-4" role="alert">
                        <i class="bi bi-exclamation-triangle-fill me-1"></i>
                        Invalid email address or password.
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                    @endif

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