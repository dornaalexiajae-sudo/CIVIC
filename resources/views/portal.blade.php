<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Staff portal — CivicPatrol Panabo</title>

    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">

    <!-- App CSS (Vite) -->
    @vite(['resources/css/app.css'])

    @vite('resources/css/pages/portal.css')
    <x-pwa-head />
    <x-orion-tag />
</head>

<body class="portal-page bg-light d-flex flex-column min-vh-100">
    <!-- NAVBAR -->
    <x-navbar />

    <section class="s-page-head" data-enter>
        <div class="container">
            <div>
                <nav class="s-crumb" aria-label="Breadcrumb"><a href="{{ url('/') }}">Home</a><span aria-hidden="true">/</span><span aria-current="page">Staff portal</span></nav>
                <h1 class="s-h1">Staff and field crew sign-in</h1>
                <p class="s-lead">Choose your portal to sign in. Residents do not need an account to report or track a hazard.</p>
            </div>
        </div>
    </section>

    <main class="container my-5">

        <div class="s-portal-note mb-4">
            <div>
                <strong class="d-block">Reporting a hazard as a resident?</strong>
                <span class="s-muted">You don’t need an account to report or track a hazard.</span>
            </div>
            <a href="{{ url('/report') }}" class="s-btn s-btn-primary">
                <i class="bi bi-geo-alt-fill" aria-hidden="true"></i>Report a hazard
            </a>
        </div>

        <section aria-labelledby="portal-choose">
            <h2 id="portal-choose" class="s-h2 mb-1">Choose your portal</h2>
            <p class="s-body mb-4">For CivicPatrol administrators and field technicians only.</p>

            <div class="s-portals">
                <article class="s-portal">
                    <span class="s-promise-icon" aria-hidden="true"><i class="bi bi-building"></i></span>
                    <h3 class="s-h3">City administrators</h3>
                    <p class="s-muted">For dispatch officers and department staff at City Hall.</p>
                    <ul>
                        <li>Review and verify residents’ reports</li>
                        <li>Dispatch the right repair crew</li>
                        <li>Check proof photos and close fixed reports</li>
                        <li>See performance and barangay trends</li>
                    </ul>
                    <a href="{{ url('/adminlogin') }}" class="s-btn s-btn-primary w-100">
                        Sign in as admin <i class="bi bi-arrow-right" aria-hidden="true"></i>
                    </a>
                </article>

                <article class="s-portal">
                    <span class="s-promise-icon" aria-hidden="true"><i class="bi bi-tools"></i></span>
                    <h3 class="s-h3">Field technicians</h3>
                    <p class="s-muted">For repair crews working on site.</p>
                    <ul>
                        <li>See the jobs assigned to your crew</li>
                        <li>Get directions with Google Maps or Waze</li>
                        <li>Report a blocker when a job can’t be finished</li>
                        <li>Upload the after-repair photo from the site</li>
                    </ul>
                    <a href="{{ url('/techlogin') }}" class="s-btn s-btn-primary w-100">
                        Sign in as technician <i class="bi bi-arrow-right" aria-hidden="true"></i>
                    </a>
                </article>
            </div>
        </section>

    </main>

    <!-- FOOTER -->
    <x-footer />

    <!-- Bootstrap JS: required for the navbar hamburger (collapse) and the Login dropdown -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

</body>

</html>