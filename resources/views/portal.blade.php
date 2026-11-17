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

    <main class="container s-portal-main">

        <section aria-labelledby="portal-title">
            <header class="s-portal-head">
                <h1 id="portal-title" class="s-h1">Staff sign-in</h1>
                <p class="s-lead mb-0">Pick your portal. For City Hall staff and field repair crews.</p>
            </header>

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

            <p class="s-portal-aside s-muted">
                Not staff? Residents don’t need an account to
                <a href="{{ route('reports.create') }}" class="s-link">report a hazard</a> or
                <a href="{{ route('track.page') }}" class="s-link">track a report</a>.
            </p>
        </section>

    </main>

    <!-- FOOTER -->
    <x-footer />

    <!-- Bootstrap JS: required for the navbar hamburger (collapse) and the Login dropdown -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

</body>

</html>