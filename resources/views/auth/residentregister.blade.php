<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create an account — CivicPatrol Panabo</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">

    @vite(['resources/css/app.css', 'resources/js/interactions.js'])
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
                        Help fix your street
                    </h1>
                    <p class="text-white-50 mx-auto fs-6 mb-0" style="max-width: 580px;">
                        With a free account your name and number are filled in for you, and every report you send
                        shows up on your own dashboard with its latest status.
                    </p>
                </div>

                <div class="w-100 text-white-50 small text-start border-top border-secondary-subtle pt-3">
                    <i class="bi bi-shield-lock-fill me-1 text-success"></i> Your contact details are never shown on the public map.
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

                    <div class="text-center mb-4">
                        <div class="brand-icon-box mb-3">
                            <i class="bi bi-person-plus-fill text-success fs-2"></i>
                        </div>
                        <h2 class="h4 fw-bold text-dark mb-1">Create your account</h2>
                        <p class="text-muted small mb-0">It takes less than a minute.</p>
                    </div>

                    @if ($errors->any())
                    <div class="alert alert-danger small mb-4" role="alert">
                        <i class="bi bi-exclamation-triangle-fill me-1"></i>
                        {{ $errors->first() }}
                    </div>
                    @endif

                    <form method="POST" action="{{ route('resident.register') }}" novalidate>
                        @csrf

                        <div class="mb-3">
                            <label for="name" class="form-label small fw-semibold text-secondary">Full name</label>
                            <input type="text" class="form-control @error('name') is-invalid @enderror"
                                id="name" name="name" value="{{ old('name') }}" maxlength="100"
                                autocomplete="name" placeholder="Juan Dela Cruz" required autofocus>
                            @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <div class="mb-3">
                            <label for="email" class="form-label small fw-semibold text-secondary">Email</label>
                            <input type="email" class="form-control @error('email') is-invalid @enderror"
                                id="email" name="email" value="{{ old('email') }}" maxlength="255"
                                autocomplete="email" placeholder="you@example.com" required>
                            @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <div class="mb-3">
                            <label for="phone" class="form-label small fw-semibold text-secondary">
                                Mobile number <span class="text-muted fw-normal">(optional, for SMS updates)</span>
                            </label>
                            <input type="tel" class="form-control @error('phone') is-invalid @enderror"
                                id="phone" name="phone" value="{{ old('phone') }}" maxlength="20"
                                inputmode="tel" autocomplete="tel" placeholder="+63 9XX XXX XXXX">
                            @error('phone')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <div class="mb-3">
                            <label for="password" class="form-label small fw-semibold text-secondary">Password</label>
                            <input type="password" class="form-control @error('password') is-invalid @enderror"
                                id="password" name="password" autocomplete="new-password" required>
                            <div class="form-text small">At least 8 characters, with letters and numbers.</div>
                            @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <div class="mb-4">
                            <label for="password_confirmation" class="form-label small fw-semibold text-secondary">Confirm password</label>
                            <input type="password" class="form-control" id="password_confirmation"
                                name="password_confirmation" autocomplete="new-password" required>
                        </div>

                        <button type="submit" class="btn btn-green w-100 mb-3 shadow-sm">
                            <i class="bi bi-person-check me-2"></i>Create account
                        </button>
                    </form>

                    <p class="text-center small text-secondary mb-0">
                        Already have an account? <a href="{{ route('resident.login') }}" class="text-success fw-semibold">Sign in</a>
                    </p>

                </div>
            </div>

        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>
