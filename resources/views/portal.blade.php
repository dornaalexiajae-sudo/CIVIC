<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign in — CivicPatrol Panabo</title>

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

    @php $labels = \App\Models\Report::STATUS_LABELS; @endphp
    <main class="s-portal-wrap s-streets">
        <div class="container s-portal-main">
            <section aria-labelledby="portal-title">
                <header class="s-portal-head">
                    <h1 id="portal-title" class="s-h1">Sign in</h1>
                    <p class="s-lead mb-0">Three accounts, three jobs. Pick the one that matches you.</p>
                </header>

                <div class="s-portals">
                    {{-- Office side: a preview of the report queue they will work through. --}}
                    <article class="s-portal" aria-labelledby="portal-admin">
                        <div class="s-portal-preview is-office" aria-hidden="true">
                            <div class="s-pv-window">
                                <div class="s-pv-bar"><strong>Incoming reports</strong><span>3 new today</span></div>
                                <div class="s-pv-row is-focus">
                                    <span class="s-pv-ico"><i class="bi bi-cone-striped"></i></span>
                                    <span class="s-pv-text"><strong>Pothole</strong><small>Brgy. Gredu (Poblacion)</small></span>
                                    <span class="s-pv-act">Send crew</span>
                                </div>
                                <div class="s-pv-row">
                                    <span class="s-pv-ico"><i class="bi bi-lightbulb"></i></span>
                                    <span class="s-pv-text"><strong>Streetlight out</strong><small>Brgy. Cagangohan</small></span>
                                    <span class="st-tag st-in_review">{{ $labels['in_review'] }}</span>
                                </div>
                                <div class="s-pv-row">
                                    <span class="s-pv-ico"><i class="bi bi-camera"></i></span>
                                    <span class="s-pv-text"><strong>Proof photo in</strong><small>Brgy. Kasilak</small></span>
                                    <span class="s-pv-act is-ghost">Check</span>
                                </div>
                            </div>
                        </div>

                        <div class="s-portal-body">
                            <h2 id="portal-admin" class="s-portal-title">City &amp; barangay staff</h2>
                            <p class="s-portal-desc">You decide what gets fixed. City Hall dispatch, department staff and
                                barangay desks all sign in here.</p>
                            <ul class="s-portal-tasks">
                                <li><strong>Verify</strong> each report residents send in</li>
                                <li><strong>Dispatch</strong> the right crew: electrical, drainage, roads or forestry</li>
                                <li><strong>Approve</strong> the proof photo before a report says Fixed</li>
                                <li><strong>Watch</strong> response times and barangay trends</li>
                            </ul>
                            <a href="{{ url('/adminlogin') }}" class="s-btn s-btn-primary w-100">
                                Sign in as City or barangay staff <i class="bi bi-arrow-right" aria-hidden="true"></i>
                            </a>
                            {{-- Same footer line on every card so the three buttons line up. --}}
                            <p class="s-portal-alt">No account? The City admin sets one up.</p>
                        </div>
                    </article>

                    {{-- Field side: a preview of a crew's job on a phone. --}}
                    <article class="s-portal" aria-labelledby="portal-tech">
                        <div class="s-portal-preview is-field" aria-hidden="true">
                            <div class="s-pv-job">
                                <div class="s-pv-map">
                                    <span class="s-pv-pin"><i class="bi bi-geo-alt-fill"></i></span>
                                </div>
                                <div class="s-pv-job-body">
                                    <small>Your next job</small>
                                    <strong>Fallen tree, Brgy. Kiotoy</strong>
                                    <div class="s-pv-btns">
                                        <span><i class="bi bi-sign-turn-right"></i>Directions</span>
                                        <span class="is-main"><i class="bi bi-camera-fill"></i>After photo</span>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="s-portal-body">
                            <h2 id="portal-tech" class="s-portal-title">Field repair crews</h2>
                            <p class="s-portal-desc">You fix it on site. Your phone shows today’s jobs, where they are and
                                what proof to send.</p>
                            <ul class="s-portal-tasks">
                                <li><strong>See</strong> the jobs assigned to your crew</li>
                                <li><strong>Navigate</strong> to the pin with Google Maps or Waze</li>
                                <li><strong>Flag</strong> a blocker when a job can’t be finished</li>
                                <li><strong>Upload</strong> the after-repair photo from the site</li>
                            </ul>
                            <a href="{{ url('/techlogin') }}" class="s-btn s-btn-primary w-100">
                                Sign in as a crew member <i class="bi bi-arrow-right" aria-hidden="true"></i>
                            </a>
                            <p class="s-portal-alt">No login? Ask your supervisor.</p>
                        </div>
                    </article>
                    {{-- Resident side: a preview of the My reports list. --}}
                    <article class="s-portal" aria-labelledby="portal-resident">
                        <div class="s-portal-preview is-resident" aria-hidden="true">
                            <div class="s-pv-window">
                                <div class="s-pv-bar"><strong>My reports</strong><span>3 sent</span></div>
                                <div class="s-pv-row">
                                    <span class="s-pv-ico"><i class="bi bi-droplet"></i></span>
                                    <span class="s-pv-text"><strong>Clogged drain</strong><small>Brgy. San Francisco</small></span>
                                    <span class="st-tag st-in_progress">{{ $labels['in_progress'] }}</span>
                                </div>
                                <div class="s-pv-row">
                                    <span class="s-pv-ico"><i class="bi bi-cone-striped"></i></span>
                                    <span class="s-pv-text"><strong>Pothole</strong><small>Brgy. New Visayas</small></span>
                                    <span class="st-tag st-resolved">{{ $labels['resolved'] }}</span>
                                </div>
                                <div class="s-pv-row">
                                    <span class="s-pv-ico"><i class="bi bi-lightbulb"></i></span>
                                    <span class="s-pv-text"><strong>Streetlight out</strong><small>Brgy. Gredu (Poblacion)</small></span>
                                    <span class="st-tag st-pending">{{ $labels['pending'] }}</span>
                                </div>
                            </div>
                        </div>

                        <div class="s-portal-body">
                            <h2 id="portal-resident" class="s-portal-title">Residents</h2>
                            <p class="s-portal-desc">You spot it, you send it. An account is optional, but it keeps every
                                report you send in one place.</p>
                            <ul class="s-portal-tasks">
                                <li><strong>Report</strong> a hazard with your details filled in</li>
                                <li><strong>See</strong> every report you sent on one page</li>
                                <li><strong>Follow</strong> each one from Received to Fixed</li>
                                <li><strong>Keep</strong> your reference codes without writing them down</li>
                            </ul>
                            <a href="{{ route('resident.login') }}" class="s-btn s-btn-primary w-100">
                                Sign in as a resident <i class="bi bi-arrow-right" aria-hidden="true"></i>
                            </a>
                            <p class="s-portal-alt">New here? <a href="{{ route('resident.register') }}" class="s-link">Create an account</a></p>
                        </div>
                    </article>
                </div>

                <p class="s-portal-aside">
                    No account needed to
                    <a href="{{ route('reports.create') }}" class="s-link">report a hazard</a> or
                    <a href="{{ route('track.page') }}" class="s-link">track a report</a>.
                </p>
            </section>
        </div>
    </main>

    <!-- FOOTER -->
    <x-footer />

    <!-- Bootstrap JS: required for the navbar hamburger (collapse) and the Login dropdown -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

</body>

</html>