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
    <!-- Motion (motion.dev) vanilla build: exposes window.Motion before the page scripts and Vite modules -->
    <script src="https://cdn.jsdelivr.net/npm/motion@11.11.13/dist/motion.js"></script>
    @vite(['resources/css/app.css', 'resources/js/app.js', 'resources/js/components.js', 'resources/js/motion.js'])
    @vite('resources/css/pages/about.css')

    <x-pwa-head />
    <x-orion-tag />
</head>

<body class="d-flex flex-column min-vh-100">

    <x-navbar />

    <main id="main">

        @php
            $labels = \App\Models\Report::STATUS_LABELS;
            $cycle = array_map(fn ($status) => [$status, $labels[$status]], ['pending', 'in_review', 'in_progress', 'resolved']);
        @endphp
        {{-- Hero: Panabo at night with example reports pinned on its streets. One pin's status steps
             through the whole lifecycle, so the page's promise is visible before any text is read. --}}
        <section class="ab-hero" aria-labelledby="about-title" data-ab-hero>
            <img class="ab-hero-img" src="/images/hero.jpg" width="1280" height="719" fetchpriority="high"
                alt="Panabo City at night, seen from above">
            <div class="ab-hero-pins" aria-hidden="true">
                <div class="ab-pin" style="--x: 57%; --y: 72%">
                    <span class="ab-pin-head"><i class="bi bi-cone-striped"></i></span>
                    <span class="ab-chip"><strong>Pothole</strong><span class="st-tag st-pending" data-ab-cycle
                        data-labels="{{ json_encode($cycle) }}">{{ $labels['pending'] }}</span></span>
                </div>
                <div class="ab-pin" style="--x: 74%; --y: 44%">
                    <span class="ab-pin-head"><i class="bi bi-lightbulb"></i></span>
                    <span class="ab-chip"><strong>Streetlight out</strong><span class="st-tag st-in_progress">{{ $labels['in_progress'] }}</span></span>
                </div>
                <div class="ab-pin is-done" style="--x: 81%; --y: 82%">
                    <span class="ab-pin-head"><i class="bi bi-check-lg"></i></span>
                    <span class="ab-chip"><strong>Clogged canal</strong><span class="st-tag st-resolved">{{ $labels['resolved'] }}</span></span>
                </div>
            </div>
            <div class="container ab-hero-copy">
                <h1 id="about-title" class="s-h1" data-split>One place between residents and <span class="s-mark">repair crews</span></h1>
                <p class="ab-hero-lead">Every report carries an exact location, a photo and its own reference code, so the
                    right crew finds the hazard and you can see what happens next.</p>
                <div class="ab-hero-actions">
                    <a href="{{ url('/report') }}" class="s-btn s-btn-primary s-btn-lg">
                        <i class="bi bi-geo-alt-fill" aria-hidden="true"></i>Report a hazard
                    </a>
                    <a href="{{ url('/map') }}" class="s-btn s-btn-ghost-light s-btn-lg">See the live map</a>
                </div>
            </div>
            <p class="ab-hero-note" aria-hidden="true">Example pins</p>
        </section>

        <x-how-it-works :alt="true" />

        {{-- What you can count on: three promises as tabs, three short points each, so the reader
             sees one group at a time. Without JavaScript every panel shows, one after another. --}}
        <section class="s-section ab-promise" aria-labelledby="promise-title">
            <div class="container">
                <div class="s-section-head">
                    <h2 id="promise-title" class="s-h2">What you can count on</h2>
                    <p class="s-lead">Three promises behind every report. Pick one to see how it works.</p>
                </div>

                <div class="ab-tabs" data-ab-tabs>
                    <div class="ab-tablist" role="tablist" aria-label="Promises">
                        <button type="button" class="ab-tab" role="tab" id="tab-route" aria-controls="panel-route" aria-selected="true">
                            <i class="bi bi-signpost-split" aria-hidden="true"></i>
                            <span><strong>It reaches the right people</strong><small>Sorted the moment you send it</small></span>
                        </button>
                        <button type="button" class="ab-tab" role="tab" id="tab-see" aria-controls="panel-see" aria-selected="false" tabindex="-1">
                            <i class="bi bi-eye" aria-hidden="true"></i>
                            <span><strong>You see every step</strong><small>No calling the City to follow up</small></span>
                        </button>
                        <button type="button" class="ab-tab" role="tab" id="tab-private" aria-controls="panel-private" aria-selected="false" tabindex="-1">
                            <i class="bi bi-shield-lock" aria-hidden="true"></i>
                            <span><strong>Your details stay yours</strong><small>Report without giving up privacy</small></span>
                        </button>
                    </div>

                    <div class="ab-panels">
                        <div class="ab-panel" role="tabpanel" id="panel-route" aria-labelledby="tab-route">
                            <ul class="ab-points">
                                <li><span class="ab-key">Barangay first</span><p>Your barangay officials see your report right away, confirm it and send a City crew.</p></li>
                                <li><span class="ab-key">Urgent goes up</span><p>Storm, flood, landslide or anything marked urgent jumps to the top of every list.</p></li>
                                <li><span class="ab-key">150 m</span><p>When you pin the spot, you see open reports nearby, so the same hazard isn’t filed twice.</p></li>
                            </ul>
                        </div>
                        <div class="ab-panel" role="tabpanel" id="panel-see" aria-labelledby="tab-see">
                            <ul class="ab-points">
                                <li><span class="ab-key">Photo-checked</span><p>A report only says Fixed after staff approve the crew’s after-repair photo.</p></li>
                                <li><span class="ab-key">Text updates</span><p>Tick one box and get a text at every step. No app, no account.</p>
                                    <p class="ab-sms">CivicPatrol: CP-AB12CD34 is now ‘{{ $labels['in_progress'] }}’.</p></li>
                                <li><span class="ab-key">Delays shown</span><p>If a crew can’t finish, your timeline says why and when it’s rescheduled.</p></li>
                            </ul>
                        </div>
                        <div class="ab-panel" role="tabpanel" id="panel-private" aria-labelledby="tab-private">
                            <ul class="ab-points">
                                <li><span class="ab-key">Name optional</span><p>Your name and number never appear on the tracker or the <a href="{{ url('/map') }}" class="s-link">public map</a>.</p></li>
                                <li><span class="ab-key">No hidden data</span><p>GPS and camera details are stripped from every photo you send.</p></li>
                                <li><span class="ab-key">30 days</span><p>Your name and number are erased 30 days after the report is closed.</p></li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        {{-- Agencies as a scattered pile of ID cards: pick one up and move it. Phones get a plain grid. --}}
        <section class="s-section s-section-alt ab-agencies" aria-labelledby="partners-title">
            <div class="container">
                <div class="s-section-head">
                    <h2 id="partners-title" class="s-h2">Who may respond</h2>
                    <p class="s-lead">Agencies that may coordinate on hazard reports and public safety.<span class="ab-drag-hint"> Drag the cards
                        around.</span></p>
                </div>
                <ul class="ab-pile" data-ab-pile>
                    @foreach ([
                        ['lgu-panabo.png', 'Panabo LGU', 'City government'],
                        ['city-engineering.png', 'City Engineering', 'City roads, drainage and lights'],
                        ['cenro.png', 'CENRO', 'Trees and the environment'],
                        ['cdrrmo.png', 'CDRRMO', 'Disasters and emergencies'],
                        ['dpwh.png', 'DPWH', 'National roads and bridges'],
                        ['pnp.png', 'Panabo PNP', 'Traffic and public safety'],
                    ] as [$logo, $name, $role])
                        <li class="ab-card" tabindex="0" aria-label="{{ $name }}: {{ $role }}">
                            <img src="{{ asset('images/partners/' . $logo) }}" alt="" width="72" height="72" loading="lazy" draggable="false">
                            <strong>{{ $name }}</strong>
                            <span>{{ $role }}</span>
                        </li>
                    @endforeach
                </ul>
            </div>
        </section>

        <x-cta-band />

    </main>

    <x-footer />

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        (function() {
            var M = window.Motion;
            var reduce = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
            var ease = [0.16, 1, 0.3, 1];

            // Hero: pins drop onto the streets, then one report steps through every status.
            var hero = document.querySelector('[data-ab-hero]');
            if (hero && !reduce) {
                var pins = hero.querySelectorAll('.ab-pin');
                if (M) {
                    M.animate(pins, { opacity: [0, 1], transform: ['translateY(-18px)', 'translateY(0)'] },
                        { delay: M.stagger(0.18, { startDelay: 0.5 }), duration: 0.7, ease: ease });
                }
                var tag = hero.querySelector('[data-ab-cycle]');
                if (tag) {
                    var steps = JSON.parse(tag.dataset.labels);
                    var at = 0;
                    setInterval(function() {
                        if (document.hidden) return;
                        at = (at + 1) % steps.length;
                        tag.className = 'st-tag st-' + steps[at][0];
                        tag.textContent = steps[at][1];
                        tag.closest('.ab-pin').classList.toggle('is-done', steps[at][0] === 'resolved');
                        if (M) M.animate(tag, { transform: ['scale(.86)', 'scale(1)'] }, { duration: 0.4, ease: ease });
                    }, 2600);
                }
            }

            // Promises: accessible tabs (arrow keys move between them).
            var tabsRoot = document.querySelector('[data-ab-tabs]');
            if (tabsRoot) {
                var tabs = [].slice.call(tabsRoot.querySelectorAll('[role="tab"]'));
                var panels = tabs.map(function(t) { return document.getElementById(t.getAttribute('aria-controls')); });
                tabsRoot.classList.add('is-ready');
                function select(i, focus) {
                    tabs.forEach(function(t, n) {
                        var on = n === i;
                        t.setAttribute('aria-selected', on ? 'true' : 'false');
                        t.tabIndex = on ? 0 : -1;
                        panels[n].hidden = !on;
                    });
                    if (focus) tabs[i].focus();
                    if (M && !reduce) {
                        M.animate(panels[i].querySelectorAll('li'), { opacity: [0.2, 1], transform: ['translateY(10px)', 'translateY(0)'] },
                            { delay: M.stagger(0.06), duration: 0.45, ease: ease });
                    }
                }
                tabs.forEach(function(t, i) {
                    t.addEventListener('click', function() { select(i, false); });
                    t.addEventListener('keydown', function(e) {
                        var n = { ArrowRight: 1, ArrowDown: 1, ArrowLeft: -1, ArrowUp: -1 }[e.key];
                        if (e.key === 'Home') n = -i;
                        if (e.key === 'End') n = tabs.length - 1 - i;
                        if (n === undefined) return;
                        e.preventDefault();
                        select((i + n + tabs.length) % tabs.length, true);
                    });
                });
                panels.forEach(function(p, n) { p.hidden = n !== 0; });
            }

            // Agencies: scatter the cards, then let people pick one up and move it.
            var pile = document.querySelector('[data-ab-pile]');
            var wide = window.matchMedia('(min-width: 768px)');
            if (pile && wide.matches) {
                var cards = [].slice.call(pile.querySelectorAll('.ab-card'));
                var top = cards.length;
                pile.classList.add('is-scattered');
                function scatter() {
                    var W = pile.clientWidth, H = pile.clientHeight;
                    var cols = 3, cellW = W / cols, cellH = H / 2;
                    cards.forEach(function(c, i) {
                        var cw = c.offsetWidth, ch = c.offsetHeight;
                        var col = i % cols, row = Math.floor(i / cols);
                        var x = col * cellW + Math.random() * Math.max(0, cellW - cw);
                        var y = row * cellH + Math.random() * Math.max(0, cellH - ch);
                        c.style.left = Math.round(x) + 'px';
                        c.style.top = Math.round(y) + 'px';
                        c.style.setProperty('--r', (Math.random() * 14 - 7).toFixed(1) + 'deg');
                    });
                }
                scatter();
                window.addEventListener('resize', function() { if (wide.matches) scatter(); });

                function clamp(v, lo, hi) { return Math.max(lo, Math.min(hi, v)); }
                function moveTo(c, x, y) {
                    c.style.left = clamp(x, 0, pile.clientWidth - c.offsetWidth) + 'px';
                    c.style.top = clamp(y, 0, pile.clientHeight - c.offsetHeight) + 'px';
                }
                cards.forEach(function(c) {
                    c.addEventListener('pointerdown', function(e) {
                        if (e.button !== 0) return;
                        c.setPointerCapture(e.pointerId);
                        c.style.zIndex = ++top;
                        c.classList.add('is-held');
                        var sx = e.clientX - c.offsetLeft, sy = e.clientY - c.offsetTop;
                        function move(ev) { moveTo(c, ev.clientX - sx, ev.clientY - sy); }
                        function up() {
                            c.classList.remove('is-held');
                            c.removeEventListener('pointermove', move);
                            c.removeEventListener('pointerup', up);
                            c.removeEventListener('pointercancel', up);
                        }
                        c.addEventListener('pointermove', move);
                        c.addEventListener('pointerup', up);
                        c.addEventListener('pointercancel', up);
                    });
                    // Keyboard: arrow keys nudge the focused card.
                    c.addEventListener('keydown', function(e) {
                        var d = { ArrowLeft: [-20, 0], ArrowRight: [20, 0], ArrowUp: [0, -20], ArrowDown: [0, 20] }[e.key];
                        if (!d) return;
                        e.preventDefault();
                        c.style.zIndex = ++top;
                        moveTo(c, c.offsetLeft + d[0], c.offsetTop + d[1]);
                    });
                });
            }
        })();
    </script>
</body>

</html>
