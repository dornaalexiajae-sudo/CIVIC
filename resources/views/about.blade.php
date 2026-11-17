<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About — CivicPatrol Panabo</title>
    <meta name="description" content="How CivicPatrol works: Panabo City residents report street hazards, the City sends a crew, and every fix is photo-verified before the report is closed.">

    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">

    <!-- App CSS (Vite) -->
    <!-- Motion (motion.dev) vanilla build: exposes window.Motion; deferred, runs before the Vite modules -->
    <script defer src="https://cdn.jsdelivr.net/npm/motion@11.11.13/dist/motion.js"></script>
    @vite(['resources/css/app.css', 'resources/js/app.js', 'resources/js/components.js', 'resources/js/motion.js'])

</head>

<body class="d-flex flex-column min-vh-100">

    <x-navbar />

    <main id="main">

        <section class="s-page-head" data-enter aria-labelledby="about-title">
            <div class="container">
                <div>
                    <nav class="s-crumb" aria-label="Breadcrumb"><a href="{{ url('/') }}">Home</a><span aria-hidden="true">/</span><span aria-current="page">About</span></nav>
                    <h1 id="about-title" class="s-h1" data-split>About CivicPatrol</h1>
                    <p class="s-lead">CivicPatrol is how Panabo City residents report street hazards and follow each
                        repair, from the first photo to the City’s confirmation.</p>
                </div>
            </div>
        </section>

        <section class="s-section" aria-labelledby="mission-title">
            <div class="container">
                <div class="s-split">
                    <div>
                        <h2 id="mission-title" class="s-h2">One place between residents and repair crews</h2>
                        <p class="s-body">
                            CivicPatrol connects residents with the City’s field crews. Every report carries an exact
                            location, a photo and its own reference code, so the right crew can find the hazard and you
                            can see what happens next.
                        </p>
                        <p class="s-body mb-0">
                            City staff use that to send the right crew. The crew uploads proof when the job is done, and
                            the City checks it before the report is closed. Everyone can see the progress on the public
                            map.
                        </p>
                    </div>
                    <figure class="s-split-media">
                        <img src="/images/panabo.jpg" width="572" height="349" loading="lazy"
                            alt="Aerial view of Panabo City streets and rooftops">
                    </figure>
                </div>
            </div>
        </section>

        <x-how-it-works :alt="true" />

        <section class="s-section" aria-labelledby="promise-title">
            <div class="container">
                <div class="s-section-head">
                    <h2 id="promise-title" class="s-h2">What you can count on</h2>
                </div>
                <ul class="s-promises">
                    <li>
                        <span class="s-promise-icon" aria-hidden="true"><i class="bi bi-camera"></i></span>
                        <h3 class="s-h3">Photo-verified repairs</h3>
                        <p>A report is only marked fixed after an admin checks the crew’s after-repair photo.</p>
                    </li>
                    <li>
                        <span class="s-promise-icon" aria-hidden="true"><i class="bi bi-upc-scan"></i></span>
                        <h3 class="s-h3">Track by reference code</h3>
                        <p>Every report gets a CP- code. Check its status and full timeline any time, no account needed.</p>
                    </li>
                    <li>
                        <span class="s-promise-icon" aria-hidden="true"><i class="bi bi-map"></i></span>
                        <h3 class="s-h3">An open hazard map</h3>
                        <p>Anyone can see open and fixed reports across every barangay on the
                            <a href="{{ url('/map') }}" class="s-link">public map</a>.</p>
                    </li>
                </ul>
            </div>
        </section>

        <section class="s-section s-section-alt" aria-labelledby="partners-title">
            <div class="container">
                <div class="s-section-head">
                    <h2 id="partners-title" class="s-h2">Response and coordination agencies</h2>
                    <p class="s-lead">Agencies that may coordinate on hazard reports and public-safety response.</p>
                </div>
                <div class="s-marquee" data-marquee>
                    <div class="s-marquee-track">
                    <ul class="s-marquee-set">
                        <li class="s-agency"><img src="{{ asset('images/partners/lgu-panabo.png') }}" alt="" width="64" height="64" loading="lazy">Panabo LGU</li>
                        <li class="s-agency"><img src="{{ asset('images/partners/city-engineering.png') }}" alt="" width="64" height="64" loading="lazy">City Engineering</li>
                        <li class="s-agency"><img src="{{ asset('images/partners/cenro.png') }}" alt="" width="64" height="64" loading="lazy">CENRO</li>
                        <li class="s-agency"><img src="{{ asset('images/partners/cdrrmo.png') }}" alt="" width="64" height="64" loading="lazy">CDRRMO</li>
                        <li class="s-agency"><img src="{{ asset('images/partners/dpwh.png') }}" alt="" width="64" height="64" loading="lazy">DPWH</li>
                        <li class="s-agency"><img src="{{ asset('images/partners/pnp.png') }}" alt="" width="64" height="64" loading="lazy">Panabo PNP</li>
                    </ul>
                    <ul class="s-marquee-set" aria-hidden="true">
                        <li class="s-agency"><img src="{{ asset('images/partners/lgu-panabo.png') }}" alt="" width="64" height="64" loading="lazy">Panabo LGU</li>
                        <li class="s-agency"><img src="{{ asset('images/partners/city-engineering.png') }}" alt="" width="64" height="64" loading="lazy">City Engineering</li>
                        <li class="s-agency"><img src="{{ asset('images/partners/cenro.png') }}" alt="" width="64" height="64" loading="lazy">CENRO</li>
                        <li class="s-agency"><img src="{{ asset('images/partners/cdrrmo.png') }}" alt="" width="64" height="64" loading="lazy">CDRRMO</li>
                        <li class="s-agency"><img src="{{ asset('images/partners/dpwh.png') }}" alt="" width="64" height="64" loading="lazy">DPWH</li>
                        <li class="s-agency"><img src="{{ asset('images/partners/pnp.png') }}" alt="" width="64" height="64" loading="lazy">Panabo PNP</li>
                    </ul>
                    </div>
                </div>
                <button type="button" class="s-btn s-btn-secondary mt-3 s-marquee-toggle" data-marquee-toggle aria-pressed="false">
                    <i class="bi bi-pause-fill" aria-hidden="true"></i><span>Pause logos</span>
                </button>
            </div>
        </section>

        <x-cta-band />

    </main>

    <x-footer />

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        (function() {
            var box = document.querySelector('[data-marquee]');
            var btn = document.querySelector('[data-marquee-toggle]');
            if (!box || !btn) return;
            if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) { btn.hidden = true; return; }
            btn.addEventListener('click', function() {
                var paused = box.classList.toggle('is-paused');
                btn.setAttribute('aria-pressed', paused ? 'true' : 'false');
                btn.querySelector('span').textContent = paused ? 'Play logos' : 'Pause logos';
                btn.querySelector('i').className = paused ? 'bi bi-play-fill' : 'bi bi-pause-fill';
            });
        })();
    </script>
</body>

</html>
