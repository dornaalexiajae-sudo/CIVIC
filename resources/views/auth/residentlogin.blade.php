<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Resident sign-in — CivicPatrol Panabo</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">

    @vite(['resources/css/app.css', 'resources/js/interactions.js'])
    {{-- Same split layout as the crew sign-in page. --}}
    @vite('resources/css/pages/techlogin.css')
    <x-pwa-head />
</head>

<body class="tech-login-page">

    <div class="container-fluid p-0">
        <div class="row g-0 login-wrapper">

            <!-- LEFT HERO SECTION -->
            <div class="col-lg-7 d-none d-lg-flex hero-section text-white p-4 p-xl-5 flex-column justify-content-between">
                <div class="hero-nav d-flex align-items-center justify-content-between">
                    <div class="fw-bold fs-5 tracking-wide">
                        <a href="{{ url('/') }}" class="cp-brand" aria-label="CivicPatrol home">
                            <span class="cp-brand-mark is-logo"><x-logo-mark /></span>
                            <span class="cp-brand-word">Civic<em>Patrol</em></span>
                        </a>
                    </div>
                </div>

                <div class="my-auto text-center px-4 py-5">
                    <h1 class="display-5 fw-bold text-white mb-3 lh-tight">
                        Your reports, in one place
                    </h1>
                    <p class="text-white-50 mx-auto fs-6 mb-0" style="max-width: 580px;">
                        Sign in to report hazards faster and follow every report you've sent, from "Received" to "Fixed",
                        without keeping track of reference codes.
                    </p>
                </div>

                <div class="w-100 text-white-50 small text-start border-top border-secondary-subtle pt-3">
                    <i class="bi bi-people-fill me-1 text-success"></i> For residents of Panabo City
                </div>
            </div>

            <!-- RIGHT FORM SECTION -->
            <div class="col-lg-5 form-section d-flex align-items-center justify-content-center p-4 p-sm-5">
                <div class="login-card p-4 p-sm-5">

                    <div class="mb-3">
                        <a href="{{ url('/') }}" class="text-decoration-none text-muted small d-inline-flex align-items-center gap-1 hover-green">
                            <i class="bi bi-arrow-left"></i> Back to the public site
                        </a>
                    </div>

                    <div class="text-center d-lg-none mb-3">
                        <span class="fw-bold fs-4 text-dark">Civic<span>Patrol</span></span>
                    </div>

                    <div class="text-center mb-4">
                        <div class="brand-icon-box mb-3">
                            <i class="bi bi-person-circle text-success fs-2"></i>
                        </div>
                        <h2 class="h4 fw-bold text-dark mb-1">Resident sign-in</h2>
                        <p class="text-muted small mb-0">Sign in with the email you registered with.</p>
                    </div>

                    @if (session('status'))
                    <div class="alert alert-success alert-dismissible fade show small" role="alert">
                        {{ session('status') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                    @endif

                    @if ($errors->any())
                    <div class="alert alert-danger alert-dismissible fade show small mb-4" role="alert">
                        <i class="bi bi-exclamation-triangle-fill me-1"></i>
                        {{ $errors->first() }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                    @endif

                    <form method="POST" action="{{ route('resident.login') }}">
                        @csrf

                        <div class="mb-3">
                            <label for="login" class="form-label small fw-semibold text-secondary">Email</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light text-muted border-end-0">
                                    <i class="bi bi-envelope"></i>
                                </span>
                                <input type="email"
                                    class="form-control border-start-0 @error('login') is-invalid @enderror"
                                    id="login" name="login" value="{{ old('login') }}"
                                    placeholder="you@example.com" autocomplete="email" required autofocus>
                            </div>
                        </div>

                        <div class="mb-3">
                            <div class="d-flex justify-content-between align-items-center mb-1">
                                <label for="password" class="form-label small fw-semibold text-secondary mb-0">Password</label>
                                <a href="{{ route('password.request') }}" class="small text-success text-decoration-none">Forgot?</a>
                            </div>
                            <div class="input-group">
                                <span class="input-group-text bg-light text-muted border-end-0">
                                    <i class="bi bi-key"></i>
                                </span>
                                <input type="password"
                                    class="form-control border-start-0 @error('password') is-invalid @enderror"
                                    id="password" name="password" placeholder="••••••••"
                                    autocomplete="current-password" required>
                            </div>
                        </div>

                        <div class="form-check mb-4">
                            <input class="form-check-input" type="checkbox" name="remember" id="remember" {{ old('remember') ? 'checked' : '' }}>
                            <label class="form-check-label small text-secondary" for="remember">
                                Keep me signed in on this device
                            </label>
                        </div>

                        <button type="submit" class="btn btn-green w-100 mb-3 shadow-sm">
                            <i class="bi bi-box-arrow-in-right me-2"></i>Sign in
                        </button>
                    </form>

                    <p class="text-center small text-secondary mb-2">
                        New here? <a href="{{ route('resident.register') }}" class="text-success fw-semibold">Create an account</a>
                    </p>
                    <p class="text-center small text-muted mb-0">
                        No account needed to report.
                        <a href="{{ route('reports.create') }}" class="text-success">Report as a guest</a>
                    </p>

                </div>
            </div>

        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>
