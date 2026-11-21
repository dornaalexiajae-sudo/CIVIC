<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title') — CivicPatrol Panabo</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">

    @vite(['resources/css/app.css', 'resources/js/interactions.js'])
    {{-- Same split layout as the sign-in pages. --}}
    @vite('resources/css/pages/techlogin.css')
    <x-pwa-head />
</head>

<body class="tech-login-page">

    <div class="container-fluid p-0">
        <div class="row g-0 login-wrapper">

            <div class="col-lg-7 d-none d-lg-flex hero-section text-white p-4 p-xl-5 flex-column justify-content-between">
                <div class="hero-nav d-flex align-items-center justify-content-between">
                    <a href="{{ url('/') }}" class="cp-brand" aria-label="CivicPatrol home">
                        <span class="cp-brand-mark is-logo"><x-logo-mark /></span>
                        <span class="cp-brand-word">Civic<em>Patrol</em></span>
                    </a>
                </div>

                <div class="my-auto text-center px-4 py-5">
                    <h1 class="display-5 fw-bold text-white mb-3 lh-tight">Locked out? It happens.</h1>
                    <p class="text-white-50 mx-auto fs-6 mb-0" style="max-width: 580px;">
                        Use the email on your CivicPatrol account and we'll send you a link to choose a new password.
                    </p>
                </div>

                <div class="w-100 text-white-50 small text-start border-top border-secondary-subtle pt-3">
                    <i class="bi bi-shield-lock-fill me-1 text-success"></i> Works for residents, technicians, barangay officials and admins
                </div>
            </div>

            <div class="col-lg-5 form-section d-flex align-items-center justify-content-center p-4 p-sm-5">
                <div class="login-card p-4 p-sm-5">

                    <div class="text-center d-lg-none mb-3">
                        <span class="fw-bold fs-4 text-dark">Civic<span>Patrol</span></span>
                    </div>

                    @yield('content')

                </div>
            </div>

        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>
