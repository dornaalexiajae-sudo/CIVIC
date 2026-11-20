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
                <div class="ab-pin" style="--x: 59%; --y: 75%">
                    <span class="ab-pin-head"><i class="bi bi-cone-striped"></i></span>
                    <span class="ab-chip"><strong>Pothole on the highway</strong><span class="st-tag st-pending" data-ab-cycle
                        data-labels="{{ json_encode($cycle) }}">{{ $labels['pending'] }}</span></span>
                </div>
                <div class="ab-pin is-left" style="--x: 90%; --y: 68%">
                    <span class="ab-pin-head"><i class="bi bi-lightbulb"></i></span>
                    <span class="ab-chip"><strong>Streetlight out on a side street</strong><span class="st-tag st-in_progress">{{ $labels['in_progress'] }}</span></span>
                </div>
                <div class="ab-pin is-done" style="--x: 70%; --y: 57%">
                    <span class="ab-pin-head"><i class="bi bi-check-lg"></i></span>
                    <span class="ab-chip"><strong>Clogged roadside drain</strong><span class="st-tag st-resolved">{{ $labels['resolved'] }}</span></span>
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
                    <a href="{{ url('/map') }}" class="ab-hero-link">See reports on the live map <i class="bi bi-arrow-right" aria-hidden="true"></i></a>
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

        {{-- Agencies as a scattered pile of ID cards: drag to move, click (or Enter) to read what the
             agency does in the panel beside the pile. Phones get a grid with the panel underneath. --}}
        @php
            $cats = \App\Models\Report::CATEGORIES;
            $agencies = [
                ['key' => 'lgu', 'logo' => 'lgu-panabo.png', 'name' => 'Panabo LGU', 'role' => 'City government',
                    'full' => 'City Government of Panabo',
                    'about' => 'Runs CivicPatrol. City Hall staff read each report, confirm it and send it to the right office or crew.',
                    'helps' => array_keys($cats), 'tel' => null],
                ['key' => 'engineering', 'logo' => 'city-engineering.png', 'name' => 'City Engineering', 'role' => 'City roads, drainage and lights',
                    'full' => 'City Engineering Office',
                    'about' => 'Builds and repairs city roads, drainage and other public works. Its crews handle many road and drainage repairs.',
                    'helps' => ['road', 'drainage', 'streetlight'], 'tel' => ['(084) 822-2234', '+63848222234']],
                ['key' => 'cenro', 'logo' => 'cenro.png', 'name' => 'CENRO', 'role' => 'Trees and the environment',
                    'full' => 'City Environment and Natural Resources Office',
                    'about' => 'Looks after the city’s trees, green spaces and environment. Called in for fallen or dangerous trees.',
                    'helps' => ['tree'], 'tel' => null],
                ['key' => 'cdrrmo', 'logo' => 'cdrrmo.png', 'name' => 'CDRRMO', 'role' => 'Disasters and emergencies',
                    'full' => 'City Disaster Risk Reduction and Management Office',
                    'about' => 'Leads rescue and response during floods, storms and landslides, and answers the city’s emergency hotline.',
                    'helps' => ['calamity'], 'tel' => ['(084) 822-1198', '+63848221198']],
                ['key' => 'dpwh', 'logo' => 'dpwh.png', 'name' => 'DPWH', 'role' => 'National roads and bridges',
                    'full' => 'Department of Public Works and Highways',
                    'about' => 'The national agency for national highways, bridges and flood control. Damage on a national road may be passed to them.',
                    'helps' => ['road', 'drainage'], 'tel' => null],
                ['key' => 'pnp', 'logo' => 'pnp.png', 'name' => 'Panabo PNP', 'role' => 'Traffic and public safety',
                    'full' => 'Panabo City Police Station',
                    'about' => 'Keeps people safe and manages traffic. Officers may secure a dangerous spot, like a blocked road, until it is cleared.',
                    'helps' => ['other', 'calamity'], 'tel' => null],
            ];
        @endphp
        <section class="s-section s-section-alt ab-agencies" aria-labelledby="partners-title">
            <div class="container">
                <div class="s-section-head">
                    <h2 id="partners-title" class="s-h2">Who may respond</h2>
                    <p class="s-lead">Agencies that may coordinate on hazard reports and public safety. Tap a card to see
                        what they do.<span class="ab-drag-hint"> You can drag them around too.</span></p>
                </div>
                <div class="ab-agency-wrap">
                    <ul class="ab-pile" data-ab-pile>
                        @foreach ($agencies as $agency)
                            <li class="ab-card" tabindex="0" role="button" aria-controls="agency-panel" aria-pressed="false"
                                data-agency="{{ $agency['key'] }}">
                                <img src="{{ asset('images/partners/' . $agency['logo']) }}" alt="" width="72" height="72" loading="lazy" draggable="false">
                                <strong>{{ $agency['name'] }}</strong>
                                <span>{{ $agency['role'] }}</span>
                            </li>
                        @endforeach
                    </ul>

                    <aside class="ab-dossier" id="agency-panel" aria-live="polite" data-ab-dossier>
                        <div class="ab-dossier-empty" data-agency-detail="none">
                            <i class="bi bi-hand-index" aria-hidden="true"></i>
                            <p>Pick a card to see what that agency does and which hazards it may help with.</p>
                        </div>
                        @foreach ($agencies as $agency)
                            <div class="ab-dossier-body" data-agency-detail="{{ $agency['key'] }}" hidden>
                                <img src="{{ asset('images/partners/' . $agency['logo']) }}" alt="" width="64" height="64" loading="lazy">
                                <h3>{{ $agency['full'] }}</h3>
                                <p>{{ $agency['about'] }}</p>
                                <h4>May help with</h4>
                                <ul class="ab-helps">
                                    @foreach ($agency['helps'] as $cat)
                                        <li>{{ $cats[$cat] }}</li>
                                    @endforeach
                                </ul>
                                @if ($agency['tel'])
                                    <a class="ab-dossier-tel" href="tel:{{ $agency['tel'][1] }}"><i class="bi bi-telephone-fill" aria-hidden="true"></i>{{ $agency['tel'][0] }}</a>
                                @endif
                                <a class="s-link ab-dossier-cta" href="{{ url('/report') }}">Report a hazard</a>
                            </div>
                        @endforeach
                    </aside>
                </div>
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

            // Hero: the pin layer matches the photo's cover crop (object-position 60% 50%) on wide
            // screens, so each pin stays on its street whatever the window size.
            var hero = document.querySelector('[data-ab-hero]');
            if (hero) {
                var layer = hero.querySelector('.ab-hero-pins');
                var wideHero = window.matchMedia('(min-width: 992px)');
                var fitPins = function() {
                    if (!wideHero.matches) { layer.removeAttribute('style'); return; }
                    var W = hero.clientWidth, H = hero.clientHeight;
                    var s = Math.max(W / 1280, H / 719), w = 1280 * s, h = 719 * s;
                    var top = (H - h) * 0.5;
                    layer.style.cssText = 'left:' + (W - w) * 0.6 + 'px;top:' + top + 'px;width:' + w + 'px;height:' + h + 'px;right:auto;bottom:auto';
                    // A pin the crop pushes off the band would be cut in half: leave it out.
                    layer.querySelectorAll('.ab-pin').forEach(function(pin) {
                        var y = top + parseFloat(pin.style.getPropertyValue('--y')) / 100 * h;
                        pin.style.visibility = (y < 40 || y > H - 48) ? 'hidden' : '';
                    });
                };
                fitPins();
                window.addEventListener('resize', fitPins);
            }

            // Hero: pins drop onto the streets, then one report steps through every status.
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

            // Agencies: a click (not a drag) or Enter/Space shows that agency in the panel.
            var pile = document.querySelector('[data-ab-pile]');
            var dossier = document.querySelector('[data-ab-dossier]');
            if (pile && dossier) {
                var allCards = [].slice.call(pile.querySelectorAll('.ab-card'));
                var details = [].slice.call(dossier.querySelectorAll('[data-agency-detail]'));
                function openAgency(card) {
                    var key = card.dataset.agency;
                    allCards.forEach(function(c) {
                        c.setAttribute('aria-pressed', c === card ? 'true' : 'false');
                        c.classList.toggle('is-open', c === card);
                    });
                    details.forEach(function(d) { d.hidden = d.dataset.agencyDetail !== key; });
                    var shown = dossier.querySelector('[data-agency-detail="' + key + '"]');
                    if (M && !reduce) {
                        M.animate(shown, { opacity: [0.2, 1], transform: ['translateY(10px)', 'translateY(0)'] }, { duration: 0.4, ease: ease });
                    }
                    // Phones: the panel sits under the grid, so bring it into view.
                    if (!window.matchMedia('(min-width: 992px)').matches) {
                        dossier.scrollIntoView({ behavior: reduce ? 'auto' : 'smooth', block: 'nearest' });
                    }
                }
                allCards.forEach(function(c) {
                    c.addEventListener('click', function() {
                        if (c.dataset.dragged === '1') { c.dataset.dragged = ''; return; }
                        openAgency(c);
                    });
                    c.addEventListener('keydown', function(e) {
                        if (e.key === 'Enter' || e.key === ' ') { e.preventDefault(); openAgency(c); }
                    });
                });
            }

            // Agencies: scatter the cards, then let people pick one up and move it.
            // Only on laptops with a mouse: on tablets and touch screens dragging adds nothing, so the cards stay a plain grid.
            var wide = window.matchMedia('(min-width: 992px) and (hover: hover) and (pointer: fine)');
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
                        var ox = e.clientX, oy = e.clientY;
                        c.dataset.dragged = '';
                        function move(ev) {
                            if (Math.abs(ev.clientX - ox) + Math.abs(ev.clientY - oy) > 5) c.dataset.dragged = '1';
                            moveTo(c, ev.clientX - sx, ev.clientY - sy);
                        }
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
