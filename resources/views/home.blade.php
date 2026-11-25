<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Report and track city hazards — CivicPatrol Panabo</title>
    <meta name="description"
        content="CivicPatrol is Panabo City's official hazard reporting and repair tracking portal. Report streetlights, drainage, road damage and more — then track fixes in real time.">
    <meta property="og:title" content="CivicPatrol - Panabo City Hazard & Repair Tracker">
    <meta property="og:description"
        content="Report city hazards. Track fixes in real time. Official municipal portal of Panabo City.">
    <meta property="og:type" content="website">
    {{-- <link rel="icon" href="/favicon.ico"> --}}

    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <!-- Leaflet (for the live map) -->
    <x-leaflet-css />

    <!-- App CSS (Vite) — must load AFTER Bootstrap so our navbar overrides win -->
    @vite(['resources/css/app.css', 'resources/js/app.js', 'resources/js/components.js', 'resources/js/motion.js'])
    @vite('resources/css/pages/home.css')
    <link rel="preload" as="image" href="/images/cityhall.jpg">
    <x-basemap-script />
    <x-pwa-head />
    <x-orion-tag />
</head>

<body class="d-flex flex-column min-vh-100">


    <x-intro />

    {{-- After the intro in the markup, so it is still the first Tab stop once the doors are gone. --}}
    <a href="#main" class="s-skip">Skip to main content</a>

    <x-navbar />

    <main id="main" tabindex="-1">

        {{-- HERO: report first, track by code beside it, hotline visible without scrolling. --}}
        <section class="s-hero hm-hero" data-enter aria-labelledby="hero-title">
            <div class="container">
                <div class="s-hero-grid">
                    <div class="s-hero-copy">
                        <h1 id="hero-title" class="s-h1" data-split>Report a <span class="s-mark">hazard</span> in Panabo City</h1>
                        <p class="s-lead">
                            Broken streetlight, pothole, clogged canal or fallen tree? Pin it on the map and add a photo.
                            You get a reference code to follow the repair until the City confirms it’s fixed. No account
                            needed.
                        </p>

                        <ul class="s-need" aria-label="What you need">
                            <li><i class="bi bi-geo-alt" aria-hidden="true"></i>The location</li>
                            <li><i class="bi bi-camera" aria-hidden="true"></i>A photo</li>
                            <li><i class="bi bi-person-x" aria-hidden="true"></i>No account</li>
                        </ul>

                        <div class="s-hero-actions">
                            <a href="{{ url('/report') }}" class="s-btn s-btn-primary s-btn-lg">
                                <i class="bi bi-geo-alt-fill" aria-hidden="true"></i>Report a hazard
                                <i class="bi bi-arrow-right s-btn-arrow" aria-hidden="true"></i>
                            </a>
                            {{-- /report?locate=1 presses the report form's own "Use my location" button. --}}
                            <a href="{{ url('/report') }}?locate=1" class="s-here">
                                <i class="bi bi-crosshair" aria-hidden="true"></i>Start from where I am now
                            </a>
                        </div>

                        <div id="tracking-section" class="s-track">
                            {{-- Without JavaScript this opens the full tracker page (/track?code=...) --}}
                            <form action="{{ route('track.page') }}" method="GET">
                                <label for="ticket_code">Already reported? Track it with your code</label>
                                <div class="s-track-row">
                                    <input type="text" id="ticket_code" name="code" class="s-input"
                                        placeholder="CP-AB12CD34" autocapitalize="characters" autocomplete="off"
                                        spellcheck="false" maxlength="20" required>
                                    <button type="submit" class="s-btn s-btn-dark">Track</button>
                                </div>
                            </form>

                            <div id="trackLoading" class="s-lane-load d-none" aria-hidden="true"></div>

                            <div id="trackEmpty" class="s-track-result d-none" role="status">
                                <strong class="d-block mb-1">No report found with that code</strong>
                                <p class="mb-0 small s-muted">Check the code on your confirmation (it starts with CP-),
                                    or <a href="{{ route('track.page') }}" class="s-link">open the full tracker</a>.</p>
                            </div>

                            <div id="trackResult" class="s-track-result d-none" aria-live="polite">
                                <div class="d-flex justify-content-between align-items-center gap-2 mb-1">
                                    <strong id="trackResultCode">—</strong>
                                    <span id="trackResultStatus" class="st-tag">—</span>
                                </div>
                                <p class="mb-1" id="trackResultTitle">—</p>
                                <p class="small s-muted mb-2" id="trackResultPlace">—</p>
                                <div class="s-track-bar" aria-hidden="true">
                                    <div id="trackResultBar"></div>
                                </div>
                                {{-- Fixed reports with both photos: drag (or use the arrow keys) between them. --}}
                                <div class="s-proof d-none" id="trackProof">
                                    <img id="trackProofAfter" src="" alt="The spot after the repair">
                                    <img id="trackProofBefore" class="s-proof-before" src="" alt="The hazard as it was reported">
                                    <span class="s-proof-line" aria-hidden="true"></span>
                                    <span class="s-proof-knob" aria-hidden="true"><i class="bi bi-arrows"></i></span>
                                    <span class="s-proof-tag is-l" aria-hidden="true">Reported</span>
                                    <span class="s-proof-tag is-r" aria-hidden="true">Fixed</span>
                                    <input type="range" id="trackProofRange" min="0" max="100" value="50"
                                        aria-label="Slide between the reported photo and the fixed photo">
                                </div>
                                <small class="s-muted d-block mt-2" id="trackResultDate">—</small>
                                <a href="{{ route('track.page') }}" id="trackResultLink"
                                    class="s-link d-inline-block mt-2">See the full timeline</a>
                            </div>
                        </div>

                        <p class="s-hotline">
                            <i class="bi bi-telephone-fill" aria-hidden="true"></i>
                            <span>Someone in danger right now? Call CDRRMO
                                <a href="tel:+63848221198">(084) 822-1198</a></span>
                        </p>
                    </div>

                    <figure class="s-hero-media">
                        <div class="s-hero-photo">
                            <img src="/images/cityhall.jpg" width="1024" height="683" fetchpriority="high"
                                alt="Panabo City Hall on a clear afternoon">
                        </div>
                        {{-- A report being made, on a loop: pin the spot, add a photo, press Send, the code ticket
                             prints. Drawn UI with example content; wide screens only. --}}
                        <div class="hm-phone" aria-hidden="true" data-hm-phone data-step="1">
                            <div class="hm-phone-screen">
                                <div class="hm-phone-top">
                                    <strong>New report</strong>
                                    <span class="hm-dots"><i></i><i></i><i></i><i></i></span>
                                </div>
                                <div class="hm-map"><span class="hm-map-pin"><i class="bi bi-geo-alt-fill"></i></span></div>
                                <div class="hm-field"><i class="bi bi-geo-alt"></i>Brgy. Gredu (Poblacion)</div>
                                {{-- Empty upload tile on step 1; the photo drops into it on step 2. --}}
                                <div class="hm-photo">
                                    <span class="hm-photo-empty"><i class="bi bi-camera"></i>Add a photo</span>
                                    <div class="hm-shot" style="background-image: url(/images/road.jpg)"><span><i class="bi bi-camera-fill"></i>Photo added</span></div>
                                </div>
                                <div class="hm-send" data-hm-send>Send report</div>
                                <div class="hm-sent">
                                    <i class="bi bi-check-circle-fill"></i>
                                    <small>Report sent</small>
                                    <strong data-hm-code>CP-AB12CD34</strong>
                                    <span class="st-tag st-pending">{{ \App\Models\Report::STATUS_LABELS['pending'] }}</span>
                                </div>
                            </div>
                            <p class="hm-phone-cap" data-hm-cap>Pin the spot</p>
                        </div>
                        @if ($latestFix = $solved->first())
                            {{-- Live: the newest repair the City has confirmed. --}}
                            <a href="{{ url('/map') }}" class="s-live-fix">
                                <span class="s-live-fix-text">
                                    <span class="s-live-fix-kicker">Latest confirmed fix</span>
                                    <strong>{{ $latestFix->category_label }}</strong>
                                    <span>{{ $latestFix->barangay ? 'Brgy. ' . preg_replace('/^(brgy\.?|barangay)\s*/i', '', $latestFix->barangay) : 'Panabo City' }}
                                        · {{ $latestFix->resolved_at->diffForHumans() }}</span>
                                </span>
                                <span class="st-tag st-resolved">{{ \App\Models\Report::STATUS_LABELS['resolved'] }}</span>
                            </a>
                        @endif
                    </figure>
                </div>
            </div>
        </section>

        {{-- PROOF: recent repairs, the resident's photo and the City-approved after photo of the same spot.
             The four-stop road lives on About; here the page shows the result instead. --}}
        @if ($fixes->isNotEmpty())
            @php $firstFix = $fixes->first(); @endphp
            <section class="s-section hm-fixes" aria-labelledby="fixes-title" data-fixes>
                <div class="container">
                    <div class="hm-fixes-grid">
                        <div class="hm-fixes-head">
                            <h2 id="fixes-title" class="s-h2">Fixed by the City</h2>
                            <p class="s-lead">Real reports from residents, closed only after the City checked the crew's
                                photo. Drag the handle to see each spot before and after.</p>
                        </div>

                            <ul class="hm-fix-list" aria-label="Recent repairs">
                                @foreach ($fixes as $fix)
                                    @php $r = $fix['report']; @endphp
                                    <li>
                                        <button type="button" class="hm-fix {{ $loop->first ? 'is-active' : '' }}"
                                            aria-pressed="{{ $loop->first ? 'true' : 'false' }}" aria-controls="fixProof"
                                            data-before="{{ $fix['before'] }}" data-after="{{ $fix['after'] }}"
                                            data-code="{{ $r->reference_code }}"
                                            data-label="{{ $r->category_label }}">
                                            <span class="hm-fix-text">
                                                <span class="hm-fix-name">{{ $r->category_label }}</span>
                                                <span class="hm-fix-meta">{{ \App\Support\TechJob::barangay($r->barangay) }}</span>
                                            </span>
                                            <span class="hm-fix-days">Fixed in {{ $fix['days'] }} {{ Str::plural('day', $fix['days']) }}</span>
                                        </button>
                                    </li>
                                @endforeach
                            </ul>

                        <figure class="hm-fixes-stage">
                            <div class="s-proof hm-proof" id="fixProof">
                                <img data-fix-after src="{{ $firstFix['after'] }}" alt="The spot after the City's repair" loading="lazy" decoding="async">
                                <img data-fix-before class="s-proof-before" src="{{ $firstFix['before'] }}" alt="The hazard as the resident reported it" loading="lazy" decoding="async">
                                <span class="s-proof-line" aria-hidden="true"></span>
                                <span class="s-proof-knob" aria-hidden="true"><i class="bi bi-arrows"></i></span>
                                <span class="s-proof-tag is-l" aria-hidden="true">Reported</span>
                                <span class="s-proof-tag is-r" aria-hidden="true">{{ \App\Models\Report::STATUS_LABELS['resolved'] }}</span>
                                <input type="range" min="0" max="100" value="50" data-fix-range
                                    aria-label="Slide between the reported photo and the fixed photo">
                            </div>
                            <figcaption class="hm-fixes-cap">
                                <span><strong data-fix-label>{{ $firstFix['report']->category_label }}</strong>
                                    · <span data-fix-code>{{ $firstFix['report']->reference_code }}</span></span>
                                <a class="s-link" data-fix-link href="{{ route('track.page', ['code' => $firstFix['report']->reference_code]) }}">See its timeline</a>
                            </figcaption>
                        </figure>
                    </div>
                </div>
            </section>
        @endif

        {{-- LIVE: real counts from the map feed, the map, and the latest confirmed fixes. --}}

        <section class="s-section s-section-alt" aria-labelledby="live-title">
            <div class="container">
                <div class="s-section-head-row">
                    <div class="s-section-head">
                        <h2 id="live-title" class="s-h2">Reports across Panabo right now</h2>
                        <p class="s-lead">Every pin is a resident’s report. Its colour shows how far the repair has got.</p>
                    </div>
                    <a href="{{ url('/map') }}" class="s-btn s-btn-secondary">Open the full map
                        <i class="bi bi-arrow-right" aria-hidden="true"></i></a>
                </div>

                {{-- Dateline (the Boston.gov "today" rule): the numbers below are today's, with the time they were read. --}}
                <p class="s-dateline">
                    <span>{{ now('Asia/Manila')->format('l, F j') }}</span>
                    <small data-live-updated></small>
                </p>

                <div class="s-live-grid">
                    {{-- Status board: live counts that double as the map legend and filter. --}}
                    <div class="s-board" data-board>
                        <div class="s-board-bar" aria-hidden="true">
                            <span data-live-bar="waiting" style="background:var(--st-pending-pin)"></span>
                            <span data-live-bar="working" style="background:var(--st-in_progress-pin)"></span>
                            <span data-live-bar="fixed" style="background:var(--st-resolved-pin)"></span>
                        </div>
                        <div class="s-stats" role="group" aria-label="Show one status on the map">
                            <button type="button" class="s-stat" data-live-filter="waiting" aria-pressed="false">
                                <span class="s-stat-label"><span class="s-dot" style="background:var(--st-pending-pin)"></span>Waiting for a crew</span>
                                <span class="s-stat-n" data-live-count="waiting">—</span>
                            </button>
                            <button type="button" class="s-stat" data-live-filter="working" aria-pressed="false">
                                <span class="s-stat-label"><span class="s-dot" style="background:var(--st-in_progress-pin)"></span>{{ \App\Models\Report::STATUS_LABELS['in_progress'] }}</span>
                                <span class="s-stat-n" data-live-count="working">—</span>
                            </button>
                            <button type="button" class="s-stat" data-live-filter="fixed" aria-pressed="false">
                                <span class="s-stat-label"><span class="s-dot" style="background:var(--st-resolved-pin)"></span>{{ \App\Models\Report::STATUS_LABELS['resolved'] }} and confirmed</span>
                                <span class="s-stat-n" data-live-count="fixed">—</span>
                            </button>
                        </div>
                        <p class="s-board-hint" data-board-hint aria-live="polite">Select a status to show only those pins.</p>
                    </div>

                    <div class="s-map-frame">
                        <div id="homeMap" role="region" aria-label="Map of reported hazards in Panabo City"></div>
                        <div class="s-map-load" data-map-load role="status">
                            <span class="s-lane-load" aria-hidden="true"></span>
                            <span data-map-load-text>Loading reports…</span>
                            <button type="button" class="s-btn s-btn-secondary d-none" data-map-retry>Try again</button>
                        </div>
                        <noscript>
                            <div class="map-fallback">
                                <h3 class="s-h3">The map needs JavaScript</h3>
                                <p class="s-muted mb-0">Turn on JavaScript to see the map, or open the
                                    <a href="{{ url('/map') }}" class="s-link">hazard map page</a>.</p>
                            </div>
                        </noscript>
                    </div>

                    <div class="s-panel {{ $solved->isEmpty() ? 'is-empty' : '' }}">
                        <div class="s-panel-head">
                            <h3 class="s-h3">Recently fixed</h3>
                        </div>
                        @if ($solved->isEmpty())
                            {{-- Empty state: fills the panel's height and says what happens next. --}}
                            <div class="s-panel-empty">
                                <span class="s-panel-empty-icon" aria-hidden="true"><i class="bi bi-cone-striped"></i></span>
                                <p class="s-panel-empty-title">No confirmed fixes yet</p>
                                <p class="s-panel-empty-text">When the City confirms a repair, it shows up here with the barangay and the date it was fixed.</p>
                                <a href="{{ url('/report') }}" class="s-btn s-btn-primary">
                                    <i class="bi bi-geo-alt-fill" aria-hidden="true"></i>Report a hazard</a>
                            </div>
                        @else
                            <ul class="s-fixed-list">
                                @foreach ($solved as $issue)
                                    <li>
                                        <span class="s-fixed-text">
                                            <span class="s-fixed-title">{{ $issue->category_label }}</span>
                                            <span class="s-fixed-meta">{{ $issue->barangay ? 'Brgy. ' . preg_replace('/^(brgy\.?|barangay)\s*/i', '', $issue->barangay) : 'Panabo City' }}</span>
                                        </span>
                                        <time class="s-fixed-date" datetime="{{ $issue->resolved_at->toDateString() }}"
                                            title="Fixed {{ $issue->resolved_at->format('M j, Y') }}">
                                            <i class="bi bi-check-lg" aria-hidden="true"></i>{{ $issue->resolved_at->format('M j') }}
                                        </time>
                                    </li>
                                @endforeach
                            </ul>
                        @endif
                        <div class="s-panel-foot">
                            <a href="{{ route('track.page') }}" class="s-link">Check your own report</a>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        {{-- WHAT YOU CAN REPORT: the six real categories (Report::CATEGORIES). --}}
        @php
            $categoryPhotos = [
                'streetlight' => ['streetlight.jpg', 'A streetlight on a city road at dusk', 'Lights that are out or flickering, damaged poles and exposed wiring.'],
                'drainage' => ['cloggeddrainage.jpg', 'A drainage canal clogged with debris', 'Clogged canals and culverts, broken covers and standing water.'],
                'road' => ['road.jpg', 'A damaged road surface with potholes', 'Potholes, cracked asphalt and missing manhole covers.'],
                'tree' => ['trees.jpg', 'A fallen tree lying across a road', 'Fallen trees and hanging branches blocking roads or sidewalks.'],
                'calamity' => ['flood.jpg', 'A residential street flooded after a typhoon', 'Landslide debris and storm damage that blocks the way.'],
                'other' => ['others.jpg', 'A public safety hazard on a street', 'Any other safety risk on streets and public property.'],
            ];
        @endphp
        <section class="s-section" aria-labelledby="cats-title">
            <div class="container">
                <div class="s-section-head">
                    <h2 id="cats-title" class="s-h2">What you can report</h2>
                    <p class="s-lead">Hazards on public streets and property. Pick the closest one when you report, and
                        the City sends it to the right crew.</p>
                </div>
                {{-- Hazard index: a ruled list beside one photo stage that wipes to the row being
                     hovered or focused. Each row opens the report form with that hazard chosen.
                     Phones drop the stage and show a thumbnail in each row instead. --}}
                @php $hazardOrder = ['road', 'streetlight', 'drainage', 'tree', 'calamity', 'other']; @endphp
                <div class="s-hazards" data-hazards>
                    <ul class="s-hazard-list">
                        @foreach ($hazardOrder as $key)
                            @php [$file, $alt, $line] = $categoryPhotos[$key]; @endphp
                            <li>
                                <a href="{{ url('/report') }}?category={{ $key }}"
                                   class="s-hazard {{ $loop->first ? 'is-active' : '' }}" data-hazard="{{ $key }}">
                                    <img class="s-hazard-thumb" src="/images/{{ $file }}" alt="" loading="lazy" decoding="async">
                                    <span class="s-hazard-text">
                                        <span class="s-hazard-name">{{ \App\Models\Report::CATEGORIES[$key] }}</span>
                                        <span class="s-hazard-line">{{ $line }}</span>
                                    </span>
                                    <span class="s-hazard-go" aria-hidden="true"><i class="bi bi-arrow-right"></i></span>
                                </a>
                            </li>
                        @endforeach
                    </ul>
                    <div class="s-hazard-stage">
                        @foreach ($hazardOrder as $key)
                            @php [$file, $alt] = $categoryPhotos[$key]; @endphp
                            <img src="/images/{{ $file }}" alt="" data-hazard-photo="{{ $key }}"
                                 class="{{ $loop->first ? 'is-active' : '' }}" loading="lazy" decoding="async">
                        @endforeach
                        {{-- Pointer shortcut only: the same link as the row beside it, so it stays out of the tab order. --}}
                        <a href="{{ url('/report') }}?category={{ $hazardOrder[0] }}" class="s-stage-cap" data-hazard-cap
                            tabindex="-1" aria-hidden="true">
                            <strong data-hazard-cap-name>{{ \App\Models\Report::CATEGORIES[$hazardOrder[0]] }}</strong>
                            <span>Report this <i class="bi bi-arrow-right"></i></span>
                        </a>
                    </div>
                </div>
            </div>
        </section>

        <x-cta-band />

    </main>

    <x-footer />

    {{-- Phones: the two main actions stay in thumb reach once the hero button has scrolled away. --}}
    <div class="s-bar" data-bar inert>
        <a href="{{ url('/report') }}" class="s-btn s-btn-light">
            <i class="bi bi-geo-alt-fill" aria-hidden="true"></i>Report a hazard
        </a>
        <a href="{{ route('track.page') }}" class="s-btn s-btn-ghost-light">Track</a>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <x-leaflet-js />

    <!-- Motion (motion.dev) vanilla build: exposes window.Motion -->
    <script src="https://cdn.jsdelivr.net/npm/motion@11.11.13/dist/motion.js"></script>

    <!-- Phone report bar: shown while neither the hero actions nor the closing band (same buttons) are on screen. -->
    <script>
        (function() {
            const bar = document.querySelector("[data-bar]");
            const watch = [document.querySelector(".s-hero-actions"), document.querySelector(".s-band"), document.querySelector(".s-footer")].filter(Boolean);
            if (!bar || !watch.length || !("IntersectionObserver" in window)) return;
            const seen = new Set();
            const io = new IntersectionObserver((entries) => {
                entries.forEach(e => e.isIntersecting ? seen.add(e.target) : seen.delete(e.target));
                const show = seen.size === 0;
                bar.classList.toggle("is-on", show);
                bar.inert = !show;
            });
            watch.forEach(n => io.observe(n));
        })();
    </script>

    <!-- Hero phone: pin the spot, add a photo, press Send, the code ticket prints; on a loop while on screen. -->
    <script>
        (function() {
            const phone = document.querySelector("[data-hm-phone]");
            if (!phone) return;
            const cap = phone.querySelector("[data-hm-cap]");
            const words = ["Pin the spot", "Add a photo", "Send it", "Get your code"];
            const hold = [2200, 1900, 1100, 3200]; // ms on each step
            const set = (n) => { phone.dataset.step = n; cap.textContent = words[n - 1]; };
            if (window.matchMedia("(prefers-reduced-motion: reduce)").matches) { set(4); return; }
            const M = window.Motion;
            const pin = phone.querySelector(".hm-map-pin");
            const send = phone.querySelector("[data-hm-send]");
            const code = phone.querySelector("[data-hm-code]");
            const sheet = phone.querySelector(".hm-sent");
            const tag = sheet.querySelector(".st-tag");
            const ease = [0.16, 1, 0.3, 1];
            const finalCode = code.textContent;
            const pool = "ABCDEFGHJKLMNPQRSTUVWXYZ23456789";

            // The code types itself in left to right, like a ticket printer.
            const printCode = () => {
                const started = performance.now();
                const tick = (now) => {
                    const done = Math.floor((now - started) / 520 * finalCode.length);
                    code.textContent = [...finalCode].map((ch, i) =>
                        i < done || i < 3 ? ch : pool[Math.floor(Math.random() * pool.length)]).join("");
                    if (done < finalCode.length) requestAnimationFrame(tick);
                    else code.textContent = finalCode;
                };
                requestAnimationFrame(tick);
            };

            const play = (n) => {
                set(n);
                if (!M) return;
                if (n === 1) {
                    M.animate(pin, { transform: ["translate(-50%, -190%)", "translate(-50%, -90%)"] },
                        { type: "spring", duration: 0.6, bounce: 0.35 });
                }
                if (n === 3) {
                    M.animate(send, { scale: [1, 0.94, 1] }, { duration: 0.32, delay: 0.25, ease });
                }
                if (n === 4) {
                    // The ticket feeds up out of the bottom edge (CSS), the code prints, then the status stamps on.
                    printCode();
                    M.animate(tag, { opacity: [0, 1], scale: [1.35, 1] }, { duration: 0.35, delay: 0.65, ease });
                }
            };

            let step = 1, visible = true;
            new IntersectionObserver((e) => { visible = e[0].isIntersecting; }).observe(phone);
            const next = () => {
                if (visible && !document.hidden) {
                    step = step % 4 + 1;
                    play(step);
                }
                setTimeout(next, hold[step - 1]);
            };
            setTimeout(next, hold[0]);
        })();
    </script>

    <!-- Headline: the yellow word flips through the hazards residents report, like a rotating road
         sign. Runs only after motion.js split the heading (so never under reduced motion); screen
         readers keep the heading's fixed label. -->
    <script>
        (function() {
            const M = window.Motion;
            if (!M) return;
            const words = ["hazard", "pothole", "fallen tree", "clogged canal", "dark street", "flood"];
            const ease = [0.16, 1, 0.3, 1];
            let i = 0, visible = true, busy = false;

            // The next word rises into the same cell while the old one leaves, so the line is never empty.
            const flip = async (box) => {
                busy = true;
                const old = box.querySelector(".m-word-in");
                const next = old.cloneNode();
                i = (i + 1) % words.length;
                next.textContent = words[i];
                box.appendChild(next);
                await Promise.all([
                    M.animate(old, { transform: ["translateY(0%)", "translateY(-105%)"] },
                        { duration: 0.5, ease: [0.7, 0, 0.3, 1] }).finished,
                    M.animate(next, { transform: ["translateY(105%) rotate(3deg)", "translateY(0%) rotate(0deg)"] },
                        { duration: 0.6, ease }).finished,
                ]);
                old.remove();
                busy = false;
            };

            window.addEventListener("load", () => setTimeout(() => {
                const box = document.querySelector(".hm-hero .is-split .m-word.is-mark");
                if (!box) return;
                new IntersectionObserver((e) => { visible = e[0].isIntersecting; }).observe(box);
                setInterval(() => { if (visible && !document.hidden && !busy) flip(box); }, 2600);
            }, 1200));
        })();
    </script>

    <!-- Fixed by the City: pick a repair, drag between the reported and fixed photos. -->
    <script>
        (function() {
            const root = document.querySelector("[data-fixes]");
            if (!root) return;
            const proof = root.querySelector(".hm-proof");
            const range = root.querySelector("[data-fix-range]");
            const before = root.querySelector("[data-fix-before]");
            const after = root.querySelector("[data-fix-after]");
            const label = root.querySelector("[data-fix-label]");
            const codeEl = root.querySelector("[data-fix-code]");
            const link = root.querySelector("[data-fix-link]");
            const buttons = [...root.querySelectorAll(".hm-fix")];
            const M = window.Motion;
            const quiet = window.matchMedia("(prefers-reduced-motion: reduce)").matches;
            const setPos = (v) => proof.style.setProperty("--pos", v + "%");
            let sweep = null;

            range.addEventListener("input", () => { if (sweep) sweep.stop(); setPos(range.value); });

            // Sweep from "reported" back to the middle once, so it is clear the photo can be dragged.
            const hint = () => {
                range.value = 50;
                if (!M || quiet) { setPos(50); return; }
                sweep = M.animate(94, 50, { duration: 1.1, ease: [0.77, 0, 0.175, 1], onUpdate: setPos });
            };

            buttons.forEach((btn) => btn.addEventListener("click", () => {
                if (btn.classList.contains("is-active")) return;
                buttons.forEach((b) => { b.classList.toggle("is-active", b === btn); b.setAttribute("aria-pressed", b === btn); });
                before.src = btn.dataset.before;
                after.src = btn.dataset.after;
                label.textContent = btn.dataset.label;
                codeEl.textContent = btn.dataset.code;
                link.href = link.href.split("?")[0] + "?code=" + encodeURIComponent(btn.dataset.code);
                hint();
            }));

            if (!("IntersectionObserver" in window)) return;
            const io = new IntersectionObserver((entries) => {
                if (!entries[0].isIntersecting) return;
                io.disconnect();
                hint();
            }, { threshold: 0.5 });
            io.observe(proof);
        })();
    </script>

    <!-- Hero and live board: the photograph opens from the seam and drifts on scroll; the latest-fix
         ticket lands after it; the fixed list settles in once when it scrolls into view. -->
    <script>
        (function() {
            const M = window.Motion;
            if (!M || window.matchMedia("(prefers-reduced-motion: reduce)").matches) return;
            const ease = [0.16, 1, 0.3, 1];
            const hero = document.querySelector(".s-hero");
            const media = hero && hero.querySelector(".s-hero-photo");
            const photo = media && media.querySelector("img");
            const ticket = hero && hero.querySelector(".s-live-fix");
            // The entrance doors cover the first visit for about a second: wait for them.
            const wait = document.getElementById("cpIntro") ? 1.25 : 0.1;

            if (media && photo) {
                // Hold the start pose through the delay so nothing flashes before it moves.
                media.style.clipPath = "inset(0 0 0 100%)";
                if (ticket) ticket.style.opacity = "0";
                M.animate(media, { clipPath: ["inset(0 0 0 100%)", "inset(0 0 0 0%)"] }, { duration: 1.1, delay: wait, ease });
                M.animate(photo, { scale: [1.14, 1] }, { duration: 1.6, delay: wait, ease }).then(() => {
                    // Scroll-linked drift: the photograph moves a little slower than the page.
                    M.scroll(M.animate(photo, { y: [0, 56] }, { ease: "linear" }),
                        { target: hero, offset: ["start start", "end start"] });
                });
                if (ticket) {
                    M.animate(ticket, { opacity: [0, 1], y: [18, 0], scale: [0.96, 1] },
                        { delay: wait + 0.55, type: "spring", duration: 0.6, bounce: 0.25 });
                }
            }

            const fixed = document.querySelectorAll(".s-fixed-list li");
            if (fixed.length) {
                M.inView(".s-fixed-list", () => {
                    M.animate(fixed, { opacity: [0, 1], x: [12, 0] }, { delay: M.stagger(0.06), duration: 0.5, ease });
                }, { amount: 0.25 });
            }
        })();
    </script>

    <!-- Hazard index: the photo stage follows the hovered/focused row (wipe via Motion). -->
    <script>
        (function() {
            const root = document.querySelector("[data-hazards]");
            if (!root) return;
            const M = window.Motion;
            const reduce = window.matchMedia("(prefers-reduced-motion: reduce)").matches;
            const ease = [0.16, 1, 0.3, 1];
            const spring = { type: "spring", stiffness: 420, damping: 32 };
            const photos = [...root.querySelectorAll("[data-hazard-photo]")];
            const rows = [...root.querySelectorAll("[data-hazard]")];
            const nameOf = r => r.querySelector(".s-hazard-name");
            let current = "road";
            let wipe = null;
            const cap = root.querySelector("[data-hazard-cap]");
            const capName = root.querySelector("[data-hazard-cap-name]");

            if (M && !reduce) M.animate(nameOf(rows[0]), { x: 8 }, spring);

            function show(key) {
                if (key === current) return;
                const prevRow = rows.find(r => r.dataset.hazard === current);
                const nextRow = rows.find(r => r.dataset.hazard === key);
                rows.forEach(r => r.classList.toggle("is-active", r === nextRow));

                if (wipe) wipe.complete();
                photos.forEach(p => {
                    const k = p.dataset.hazardPhoto;
                    p.classList.toggle("is-active", k === key);
                    p.style.zIndex = k === key ? 2 : (k === current ? 1 : 0);
                    p.style.clipPath = k === current ? "inset(0 0% 0 0)" : "inset(0 100% 0 0)";
                });
                const next = photos.find(p => p.dataset.hazardPhoto === key);

                if (M && !reduce) {
                    // Wait for the photo to be decoded, or the wipe plays over an empty frame
                    // and the swap only looks right on the second hover.
                    const target = key;
                    const run = () => {
                        if (current !== target) return;
                        wipe = M.animate(next, { clipPath: ["inset(0 100% 0 0)", "inset(0 0% 0 0)"] },
                            { duration: 0.6, ease });
                    };
                    (next.decode ? next.decode() : Promise.resolve()).then(run, run);
                    M.animate(nameOf(prevRow), { x: 0 }, spring);
                    M.animate(nameOf(nextRow), { x: 8 }, spring);
                } else {
                    next.style.clipPath = "inset(0 0% 0 0)";
                }
                if (cap) {
                    cap.href = nextRow.href;
                    capName.textContent = nameOf(nextRow).textContent;
                    if (M && !reduce) M.animate(cap, { opacity: [0, 1], y: [8, 0] }, { duration: 0.35, delay: 0.12, ease });
                }
                current = key;
            }

            rows.forEach(r => {
                r.addEventListener("pointerenter", () => show(r.dataset.hazard));
                r.addEventListener("focus", () => show(r.dataset.hazard));
            });

            // Desktop shows the stage: fetch every stage photo before the first hover, not on it.
            if (window.matchMedia("(min-width: 992px)").matches) {
                photos.forEach(p => { p.loading = "eager"; });
            }

            // Entrance: rows settle in and the stage opens once, when the section scrolls into view.
            if (M && !reduce) {
                M.inView(root, () => {
                    M.animate(rows, { y: [14, 0] }, { delay: M.stagger(0.05), duration: 0.6, ease });
                    M.animate(root.querySelector(".s-hazard-stage"),
                        { clipPath: ["inset(8% 8% 8% 8% round 16px)", "inset(0% 0% 0% 0% round 16px)"] },
                        { duration: 0.9, ease });
                }, { amount: 0.3 });
            }
        })();
    </script>

    <!-- Live map: public pins from GET /home/map-data -->
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            const el = document.getElementById("homeMap");
            if (!el || typeof L === "undefined") return;

            const REPORTS_URL = "{{ route('home.map') }}"; // GET -> public pins

            const CITY_HALL = [7.3079, 125.6845]; // Panabo City Hall
            const map = L.map(el, {
                scrollWheelZoom: false
            }).setView(CITY_HALL, 13);

            const streetTiles = L.tileLayer("https://tile.openstreetmap.org/{z}/{x}/{y}.png", {
                maxZoom: 19,
                attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a>'
            }).addTo(map);
            if (window.cpBasemap) window.cpBasemap(map, streetTiles);

            // City Hall is a landmark, not a report: an asphalt badge instead of the default blue pin.
            L.marker(CITY_HALL, {
                    title: "Panabo City Hall",
                    icon: L.divIcon({
                        className: "s-hall-pin",
                        html: '<i class="bi bi-building-fill" aria-hidden="true"></i>',
                        iconSize: [34, 34],
                        iconAnchor: [17, 17]
                    })
                }).addTo(map)
                .bindPopup("<b>Panabo City Hall</b><br>Reported hazards appear here.");

            // Same palette as resources/css/status.css (one colour per status on every screen).
            const statusColors = {
                pending: "var(--st-pending-pin)",
                in_review: "var(--st-in_review-pin)",
                in_progress: "var(--st-in_progress-pin)",
                resolved: "var(--st-resolved-pin)",
                rejected: "var(--st-rejected-pin)"
            };

            // The dot is 20px; the marker around it is 32px so it is easier to tap.
            const statusIcon = status => L.divIcon({
                className: "s-pin-hit",
                html: `<span class="m-pin" style="display:block;width:20px;height:20px;border-radius:50%;
                       background:${statusColors[status] || "#b4b9b3"};border:2px solid #111412"></span>`,
                iconSize: [32, 32],
                iconAnchor: [16, 16]
            });

            const escapeHtml = s => String(s ?? "").replace(/[&<>"']/g, c =>
                ({
                    "&": "&amp;",
                    "<": "&lt;",
                    ">": "&gt;",
                    '"': "&quot;",
                    "'": "&#39;"
                } [c]));

            const layer = L.layerGroup().addTo(map);
            const markersById = {};
            const targetId = new URLSearchParams(window.location.search).get("report");
            let deepLinked = false;
            let firstLoad = true;

            // Status board: each row filters the map to its own pins; pressing it again shows all.
            const GROUPS = { waiting: ['pending', 'in_review'], working: ['in_progress'], fixed: ['resolved'] };
            const board = document.querySelector('[data-board]');
            const hint = document.querySelector('[data-board-hint]');
            const HINT = hint ? hint.textContent : '';
            let allReports = [];
            let activeFilter = null;

            function renderPins() {
                layer.clearLayers();
                Object.keys(markersById).forEach(k => delete markersById[k]);
                const bounds = [];
                const wanted = activeFilter ? GROUPS[activeFilter] : null;

                allReports.forEach(r => {
                    if (wanted && !wanted.includes(r.status)) return;
                    const lat = parseFloat(r.latitude);
                    const lng = parseFloat(r.longitude);
                    if (isNaN(lat) || isNaN(lng)) return;

                    const latlng = [lat, lng];
                    bounds.push(latlng);

                    const marker = L.marker(latlng, {
                            icon: statusIcon(r.status),
                            title: (r.title || 'Reported hazard') + ': ' + (r.status_label || r.status)
                        })
                        .addTo(layer)
                        .bindPopup(`
                            <b>${escapeHtml(r.title)}</b><br>
                            <small>${escapeHtml(r.address)}</small><br>
                            <small>Status: ${escapeHtml(r.status_label || r.status)}</small><br>
                            <small>Code: ${escapeHtml(r.reference)}</small><br>
                            <a href="#tracking-section" class="cp-track-link" data-ref="${escapeHtml(r.reference)}">Track this ticket</a> ·
                            <a href="https://www.google.com/maps/@?api=1&map_action=pano&viewpoint=${lat},${lng}" target="_blank" rel="noopener">Street View</a>
                        `);
                    markersById[String(r.id)] = marker;
                    markersById[String(r.reference)] = marker;
                });
                return bounds;
            }

            if (board) {
                const rows = [...board.querySelectorAll('[data-live-filter]')];
                rows.forEach(row => row.addEventListener('click', () => {
                    activeFilter = activeFilter === row.dataset.liveFilter ? null : row.dataset.liveFilter;
                    rows.forEach(r => r.setAttribute('aria-pressed', r.dataset.liveFilter === activeFilter ? 'true' : 'false'));
                    board.classList.toggle('is-filtered', !!activeFilter);
                    board.querySelectorAll('[data-live-bar]').forEach(seg =>
                        seg.classList.toggle('is-on', seg.dataset.liveBar === activeFilter));
                    if (hint) {
                        hint.textContent = activeFilter
                            ? 'Showing only “' + row.querySelector('.s-stat-label').textContent.trim() + '”. Select it again to show all.'
                            : HINT;
                    }
                    const bounds = renderPins();
                    if (bounds.length) map.fitBounds(bounds, { padding: [40, 40], maxZoom: 15 });
                    document.dispatchEvent(new CustomEvent('cp:pins', { detail: el }));
                }));
            }

            const mapLoad = document.querySelector('[data-map-load]');
            const mapLoadText = document.querySelector('[data-map-load-text]');
            const mapRetry = document.querySelector('[data-map-retry]');
            if (mapRetry) mapRetry.addEventListener('click', () => {
                mapLoad.classList.remove('is-failed');
                mapRetry.classList.add('d-none');
                mapLoadText.textContent = 'Loading reports…';
                loadReports();
            });

            async function loadReports() {
                try {
                    const res = await fetch(REPORTS_URL, {
                        headers: {
                            "Accept": "application/json"
                        }
                    });
                    if (!res.ok) throw new Error("Request failed");
                    const reports = await res.json();

                    // Live counts above the map (rejected reports are not in this feed).
                    const countOf = (statuses) => reports.filter(r => statuses.includes(r.status)).length;
                    const setCount = (key, n) => {
                        const node = document.querySelector('[data-live-count="' + key + '"]');
                        if (!node) return;
                        window.cpCount ? window.cpCount(node, n) : (node.textContent = n.toLocaleString('en-PH'));
                    };
                    setCount('waiting', countOf(['pending', 'in_review']));
                    setCount('working', countOf(['in_progress']));
                    setCount('fixed', countOf(['resolved']));

                    // The bar above the counts shows the same three numbers as proportions.
                    document.querySelectorAll('[data-live-bar]').forEach(seg => {
                        seg.style.flexGrow = Math.max(countOf(GROUPS[seg.dataset.liveBar]), 0.001);
                    });
                    // No open or fixed reports: show one empty track, not three slivers.
                    if (board) board.classList.toggle('is-empty',
                        !countOf(['pending', 'in_review', 'in_progress', 'resolved']));
                    if (board) board.classList.add('is-loaded');
                    const stamp = document.querySelector('[data-live-updated]');
                    if (stamp) stamp.textContent = 'Updated ' + new Date().toLocaleTimeString('en-PH', { hour: 'numeric', minute: '2-digit' });

                    allReports = reports;
                    const bounds = renderPins();

                    // Deep link: ?report=CODE zooms to that report and opens its popup (only once)
                    if (targetId && !deepLinked && markersById[targetId]) {
                        deepLinked = true;
                        const m = markersById[targetId];
                        map.setView(m.getLatLng(), 17);
                        m.openPopup();
                    } else if (bounds.length && firstLoad && !deepLinked) {
                        map.fitBounds(bounds, {
                            padding: [30, 30],
                            maxZoom: 15
                        });
                    }
                    if (firstLoad) document.dispatchEvent(new CustomEvent('cp:pins', { detail: el }));
                    firstLoad = false;
                    if (mapLoad) mapLoad.classList.add('is-done');
                } catch (e) {
                    console.error("Could not load reports", e);
                    // Only the first load shows the message; a failed refresh keeps the pins already on the map.
                    if (firstLoad && mapLoad) {
                        mapLoad.classList.add('is-failed');
                        mapLoadText.textContent = 'The reports could not be loaded. Check your connection.';
                        mapRetry.classList.remove('d-none');
                    }
                }
            }

            loadReports();
            setInterval(loadReports, 60000);

            // "Track this ticket" link inside a map popup fills the tracker and searches
            document.addEventListener("click", function(e) {
                const link = e.target.closest(".cp-track-link");
                if (!link) return;
                e.preventDefault();
                const input = document.getElementById("ticket_code");
                const form = document.querySelector("#tracking-section form");
                input.value = link.dataset.ref;
                form.requestSubmit();
            });

            // Fix map tiles not rendering inside animated/hidden containers
            setTimeout(() => map.invalidateSize(), 300);
            setTimeout(() => map.invalidateSize(), 1200);
        });
    </script>

    <!-- TICKET TRACKER: quick lookup via GET /home/track/{reference}; full details on /track?code= -->
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            const form = document.querySelector('#tracking-section form');
            const empty = document.getElementById('trackEmpty');
            const result = document.getElementById('trackResult');
            if (!form || !empty || !result) return;

            const TRACK_API = @json(url('/home/track'));
            const TRACK_PAGE = form.action;
            // Labels come from the server (status_label); this only picks colours and progress.
            const STATUSES = {
                pending: {
                    badge: 'st-tag st-pending',
                    progress: 25
                },
                in_review: {
                    badge: 'st-tag st-in_review',
                    progress: 50
                },
                in_progress: {
                    badge: 'st-tag st-in_progress',
                    progress: 75
                },
                resolved: {
                    badge: 'st-tag st-resolved',
                    progress: 100
                },
                rejected: {
                    badge: 'st-tag st-rejected',
                    progress: 100
                }
            };

            // The answer settles in under the field instead of popping (a short rise; blur masks the swap).
            const reveal = (node) => {
                const M = window.Motion;
                if (!M || window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;
                M.animate(node,
                    { opacity: [0, 1], transform: ['translateY(-6px)', 'translateY(0px)'], filter: ['blur(4px)', 'blur(0px)'] },
                    { duration: 0.32, ease: [0.23, 1, 0.32, 1] });
            };

            const quiet = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

            // The reference code flickers through random characters, then settles on the real one.
            const decode = (node, text) => {
                if (quiet) { node.textContent = text; return; }
                const pool = 'ABCDEFGHJKLMNPQRSTUVWXYZ23456789';
                const started = performance.now();
                const tick = (now) => {
                    const done = Math.floor((now - started) / 360 * text.length);
                    node.textContent = [...text].map((ch, i) =>
                        i < done || ch === '-' ? ch : pool[Math.floor(Math.random() * pool.length)]).join('');
                    if (done < text.length) requestAnimationFrame(tick);
                    else node.textContent = text;
                };
                requestAnimationFrame(tick);
            };

            // Before/after proof: one image, split where the handle is (clip-path; a range input drives it,
            // so it works by drag, tap and arrow keys).
            const proof = document.getElementById('trackProof');
            const proofRange = document.getElementById('trackProofRange');
            const setProof = (v) => proof.style.setProperty('--pos', v + '%');
            proofRange.addEventListener('input', () => setProof(proofRange.value));
            const showProof = (before, after) => {
                if (!before || !after) { proof.classList.add('d-none'); return; }
                document.getElementById('trackProofBefore').src = before;
                document.getElementById('trackProofAfter').src = after;
                proofRange.value = 50;
                setProof(50);
                proof.classList.remove('d-none');
                // Sweep once from "reported" to the middle so it is clear the image can be dragged.
                const M = window.Motion;
                if (M && !quiet) M.animate(92, 50, { duration: 0.9, delay: 0.35, ease: [0.77, 0, 0.175, 1], onUpdate: setProof });
            };

            const showEmpty = () => {
                result.classList.add('d-none');
                empty.classList.remove('d-none');
                reveal(empty);
                empty.scrollIntoView({
                    behavior: 'smooth',
                    block: 'nearest'
                });
            };

            form.addEventListener('submit', async function(e) {
                e.preventDefault();
                const code = document.getElementById('ticket_code').value.trim().toUpperCase();
                if (!code) return;

                const btn = form.querySelector('button[type="submit"]');
                const label = btn.innerHTML;
                const loading = document.getElementById('trackLoading');
                btn.disabled = true;
                btn.textContent = 'Searching…';
                empty.classList.add('d-none');
                result.classList.add('d-none');
                loading.classList.remove('d-none');

                try {
                    const res = await fetch(TRACK_API + '/' + encodeURIComponent(code), {
                        headers: {
                            'Accept': 'application/json',
                            'X-Requested-With': 'XMLHttpRequest'
                        }
                    });
                    if (!res.ok) { loading.classList.add('d-none'); return showEmpty(); }

                    const r = await res.json();
                    if (!r || !r.status) { loading.classList.add('d-none'); return showEmpty(); }
                    loading.classList.add('d-none');

                    const s = STATUSES[r.status] || {
                        badge: 'st-tag st-rejected',
                        progress: 0
                    };
                    const fmt = d => new Date(d).toLocaleDateString('en-PH', {
                        year: 'numeric',
                        month: 'short',
                        day: 'numeric'
                    });
                    const date = r.resolved ?
                        'Reported ' + fmt(r.submitted) + ' · Fixed ' + fmt(r.resolved) :
                        'Reported ' + fmt(r.submitted);

                    empty.classList.add('d-none');
                    decode(document.getElementById('trackResultCode'), r.reference || code);
                    showProof(r.before_photo_url, r.after_photo_url);
                    document.getElementById('trackResultStatus').textContent = r.status_label || r.status;
                    document.getElementById('trackResultStatus').className = s.badge;
                    document.getElementById('trackResultTitle').textContent = r.category ||
                        'Reported hazard';
                    document.getElementById('trackResultPlace').textContent = 'Updated ' + fmt(r
                        .updated);
                    document.getElementById('trackResultDate').textContent = date;
                    const bar = document.getElementById('trackResultBar');
                    bar.style.transform = 'scaleX(0)';
                    requestAnimationFrame(() => requestAnimationFrame(() => {
                        bar.style.transform = 'scaleX(' + (s.progress / 100) + ')';
                    }));
                    document.getElementById('trackResultLink').href = TRACK_PAGE + '?code=' +
                        encodeURIComponent(r.reference || code);
                    result.classList.remove('d-none');
                    reveal(result);
                    result.scrollIntoView({
                        behavior: 'smooth',
                        block: 'nearest'
                    });
                } catch (err) {
                    showEmpty();
                } finally {
                    loading.classList.add('d-none');
                    btn.disabled = false;
                    btn.innerHTML = label;
                }
            });

            // Opened as /?code=CP-AB12CD34: fill and search automatically.
            // Delayed so it runs after the entrance doors have opened (the intro takes about a second).
            const presetCode = new URLSearchParams(window.location.search).get('code');
            if (presetCode) {
                document.getElementById('ticket_code').value = presetCode.trim();
                setTimeout(() => form.requestSubmit(), document.getElementById('cpIntro') ? 1600 : 0);
            }
        });
    </script>

</body>

</html>
