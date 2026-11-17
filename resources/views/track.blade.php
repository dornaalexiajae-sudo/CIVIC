<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#10251d">
    <title>Track a report — CivicPatrol Panabo</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    @vite(['resources/css/app.css', 'resources/js/app.js', 'resources/js/components.js'])

    <style>
        :root {
            --ease-out: cubic-bezier(.2, .7, .25, 1);
            --ease-spring: cubic-bezier(.16, 1, .3, 1);
            --rv-dur: .68s;
            --rv-item-dur: .52s;
        }

        html {
            scrollbar-gutter: stable
        }

        ::-webkit-scrollbar {
            width: 10px
        }

        ::-webkit-scrollbar-track {
            background: #111412
        }

        ::-webkit-scrollbar-thumb {
            background: #111412;
            border-radius: 5px
        }

        ::-webkit-scrollbar-thumb:hover {
            background: #111412
        }

        * {
            scrollbar-width: thin;
            scrollbar-color: #111412 #111412
        }

        a,
        button,
        [role="button"] {
            -webkit-tap-highlight-color: transparent
        }

        a:focus-visible,
        button:focus-visible,
        input:focus-visible,
        select:focus-visible,
        textarea:focus-visible,
        [tabindex]:focus-visible {
            outline: 3px solid rgba(17, 20, 18, .42);
            outline-offset: 2px;
        }

        /* ---------- single reveal system (all pages, all hooks) ---------- */
        .js-reveal .reveal,
        .js-reveal .faq-reveal,
        .js-reveal .section-reveal {
            opacity: 0;
            transform: translate3d(var(--faq-x, var(--section-x, 0)), 24px, 0) scale(.99);
            transition: opacity var(--rv-dur) var(--ease-out),
                transform calc(var(--rv-dur) + .1s) var(--ease-out);
            will-change: opacity, transform;
        }

        .js-reveal .reveal.reveal-from-left {
            transform: translate3d(-34px, 16px, 0)
        }

        .js-reveal .reveal.reveal-from-right {
            transform: translate3d(34px, 16px, 0)
        }

        .js-reveal .reveal.active,
        .js-reveal .faq-reveal.is-visible,
        .js-reveal .section-reveal.is-visible {
            opacity: 1;
            transform: translate3d(0, 0, 0) scale(1);
        }

        .js-reveal .cascade-item,
        .js-reveal .rainfall-item {
            opacity: 0;
            transform: translate3d(var(--rain-x, var(--cascade-x, 0)), -18px, 0) scale(.985);
            transform-origin: center;
            transition: opacity var(--rv-item-dur) var(--ease-out),
                transform calc(var(--rv-item-dur) + .12s) var(--ease-spring);
            transition-delay: var(--rain-delay, var(--cascade-delay, 0ms));
        }

        .js-reveal .reveal.active .cascade-item,
        .js-reveal .faq-reveal.is-visible .rainfall-item,
        .js-reveal .section-reveal.is-visible .cascade-item {
            opacity: 1;
            transform: translate3d(0, 0, 0) scale(1);
        }

        /* ---------- shared footer hardening (replaces per-page override blocks) ---------- */
        body>footer,
        body>.site-footer,
        body>.footer {
            flex-shrink: 0;
            width: 100%;
            background: #111412 !important;
            background-image: none !important;
            color: rgba(255, 255, 255, .68);
        }

        body>footer .footer-link,
        body>.site-footer .footer-link {
            color: rgba(255, 255, 255, .64);
            text-decoration: none;
            transition: color .2s ease;
        }

        body>footer .footer-link:hover {
            color: #ffc414
        }

        body>footer .col-lg-2 .footer-link {
            text-decoration: none !important
        }

        /* ---------- reduced motion: single guard for every page ---------- */
        @media (prefers-reduced-motion:reduce) {
            html {
                scroll-behavior: auto
            }

            *,
            *::before,
            *::after {
                animation-duration: .01ms !important;
                animation-iteration-count: 1 !important;
                transition-duration: .01ms !important;
                transition-delay: 0ms !important;
            }

            .js-reveal .reveal,
            .js-reveal .faq-reveal,
            .js-reveal .section-reveal,
            .js-reveal .cascade-item,
            .js-reveal .rainfall-item {
                opacity: 1 !important;
                transform: none !important
            }
        }

        /* ---------- pages that opt into the navbar offset variable ---------- */
        @media (max-width:767.98px) {
            body {
                padding-top: var(--nav-h-mobile, 66px)
            }
        }

        /* ---------- page-specific ---------- */
        :root {
            --ink: #111412;
            --muted: #708078;
            --forest: #111412;
            --forest-deep: #111412;
            --green: #111412;
            --lime: #ffc414;
            --canvas: #f5f6f4;
            --line: #e5e7e3;
            --shadow: 0 18px 55px rgba(17, 20, 18, .08)
        }

        body {
            display: flex;
            min-height: 100vh;
            flex-direction: column;
            margin: 0;
            padding-top: var(--nav-h, 76px);
            color: var(--ink);
            background: var(--canvas);
            font-family: Inter, ui-sans-serif, system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif
        }

        main {
            flex: 1 0 auto
        }

        a {
            text-decoration: none
        }

        .hero {
            position: relative;
            overflow: hidden;
            padding: 46px 0 38px;
            color: #fff;
            background: radial-gradient(ellipse at 83% 5%, rgba(255, 196, 20, .16), transparent 31%), linear-gradient(125deg, #111412 0%, #111412 100%)
        }

        .hero::after {
            position: absolute;
            right: -58px;
            bottom: -168px;
            width: 360px;
            height: 360px;
            border: 1px solid rgba(255, 255, 255, .09);
            border-radius: 50%;
            box-shadow: 0 0 0 38px rgba(255, 255, 255, .025), 0 0 0 78px rgba(255, 255, 255, .02);
            content: "";
            pointer-events: none
        }

        .eyebrow {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            margin-bottom: 13px;
            color: var(--lime);
            font-size: .75rem;
            font-weight: 750;
            letter-spacing: .13em;
            text-transform: uppercase
        }

        .eyebrow-dot {
            width: 7px;
            height: 7px;
            border-radius: 50%;
            background: var(--lime);
            box-shadow: 0 0 0 4px rgba(255, 196, 20, .13)
        }

        .hero h1 {
            max-width: 650px;
            margin: 0;
            font-size: clamp(1.8rem, 4vw, 2.65rem);
            font-weight: 780;
            letter-spacing: -.04em;
            line-height: 1.12
        }

        .hero p {
            max-width: 590px;
            margin: 12px 0 0;
            color: rgba(255, 255, 255, .69);
            font-size: .99rem;
            line-height: 1.65
        }

        .page-wrap {
            position: relative;
            z-index: 1;
            margin-top: -1px;
            padding: 28px 0 70px
        }

        .layout {
            display: grid;
            grid-template-columns: minmax(0, 1fr) 300px;
            align-items: start;
            gap: 22px
        }

        .track-card,
        .side-card {
            background: #fff;
            border: 1px solid var(--line);
            border-radius: 18px;
            box-shadow: var(--shadow)
        }

        .track-card {
            padding: 26px 28px
        }

        .track-card h2 {
            margin: 0 0 4px;
            font-size: 1.15rem;
            font-weight: 780;
            letter-spacing: -.02em
        }

        .track-card .lead-note {
            margin: 0 0 18px;
            color: var(--muted);
            font-size: .86rem
        }

        .track-form {
            display: flex;
            gap: 10px
        }

        .track-form .form-control {
            min-height: 52px;
            color: var(--ink);
            border-color: #d5d8d3;
            border-radius: 12px;
            font-size: 1.05rem;
            font-weight: 650;
            letter-spacing: .06em;
            text-transform: uppercase
        }

        .track-form .form-control::placeholder {
            color: #a1aca4;
            font-weight: 500;
            letter-spacing: .04em
        }

        .track-form .form-control:focus {
            border-color: #7e8878;
            box-shadow: 0 0 0 3px rgba(17, 20, 18, .12)
        }

        .track-btn {
            min-height: 52px;
            padding: 0 1.4rem;
            color: #fff;
            background: var(--green);
            border: 0;
            border-radius: 12px;
            font-weight: 760;
            white-space: nowrap
        }

        .track-btn:hover {
            background: #111412
        }

        .track-btn:disabled {
            opacity: .7
        }

        .track-msg {
            margin: 14px 0 0;
            padding: 13px 15px;
            border-radius: 12px;
            font-size: .86rem
        }

        .track-msg.is-error {
            color: #8a1f1f;
            background: #fdeeee;
            border: 1px solid #f3cccc
        }

        .track-msg.is-info {
            color: #52574e;
            background: #f3f4f2;
            border: 1px solid var(--line)
        }

        .result {
            margin-top: 24px;
            padding-top: 22px;
            border-top: 1px solid var(--line)
        }

        .result-head {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 10px
        }

        .result-code {
            margin: 0;
            font-size: 1.3rem;
            font-weight: 800;
            letter-spacing: .04em
        }

        .status-badge {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            padding: 7px 13px;
            border-radius: 999px;
            font-size: .85rem;
            font-weight: 760
        }

        .status-badge::before {
            width: 8px;
            height: 8px;
            border-radius: 50%;
            background: currentColor;
            content: ""
        }

        /* Status colours (.st-*) come from resources/css/status.css. */

        .steps {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 6px;
            margin: 20px 0 6px;
            padding: 0;
            list-style: none
        }

        .steps li {
            color: #8a978e;
            font-size: .74rem;
            font-weight: 650;
            line-height: 1.3
        }

        .steps li::before {
            display: block;
            height: 6px;
            margin-bottom: 7px;
            border-radius: 99px;
            background: #e6e8e5;
            content: ""
        }

        .steps li.is-done {
            color: var(--ink)
        }

        .steps li.is-done::before {
            background: var(--green)
        }

        .facts {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
            gap: 10px;
            margin: 18px 0 0
        }

        .facts div {
            padding: 12px 14px;
            background: #f7f7f7;
            border: 1px solid var(--line);
            border-radius: 12px
        }

        .facts dt {
            color: var(--muted);
            font-size: .7rem;
            font-weight: 700;
            letter-spacing: .06em;
            text-transform: uppercase
        }

        .facts dd {
            margin: 3px 0 0;
            font-size: .9rem;
            font-weight: 650
        }

        .reject-box {
            margin-top: 16px;
            padding: 13px 15px;
            color: #4b5563;
            background: #f4f5f6;
            border-left: 4px solid #9aa3ad;
            border-radius: 10px;
            font-size: .88rem
        }

        .result h3 {
            margin: 24px 0 12px;
            color: var(--muted);
            font-size: .74rem;
            font-weight: 760;
            letter-spacing: .1em;
            text-transform: uppercase
        }

        .timeline {
            position: relative;
            margin: 0;
            padding: 0 0 0 24px;
            list-style: none
        }

        .timeline::before {
            position: absolute;
            top: 6px;
            bottom: 6px;
            left: 7px;
            width: 2px;
            background: #dde0db;
            content: ""
        }

        .timeline li {
            position: relative;
            padding-bottom: 16px
        }

        .timeline li::before {
            position: absolute;
            top: 4px;
            left: -22px;
            width: 14px;
            height: 14px;
            border: 3px solid var(--green);
            border-radius: 50%;
            background: #fff;
            content: ""
        }

        .timeline li.is-current::before {
            background: var(--green);
            box-shadow: 0 0 0 4px rgba(17, 20, 18, .15)
        }

        .timeline strong {
            display: block;
            font-size: .92rem
        }

        .timeline time {
            display: block;
            color: var(--muted);
            font-size: .76rem
        }

        .timeline p {
            margin: 4px 0 0;
            color: #52574e;
            font-size: .84rem;
            line-height: 1.5
        }

        .photos {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 12px
        }

        .photos figure {
            margin: 0
        }

        .photos img,
        .photos .no-photo {
            display: block;
            width: 100%;
            aspect-ratio: 4 / 3;
            object-fit: cover;
            border: 1px solid var(--line);
            border-radius: 12px;
            background: #f0f1f0
        }

        .photos .no-photo {
            display: grid;
            place-items: center;
            padding: 12px;
            color: var(--muted);
            font-size: .78rem;
            text-align: center
        }

        .photos figcaption {
            margin-top: 6px;
            color: var(--muted);
            font-size: .74rem;
            font-weight: 650
        }

        .copy-btn {
            min-height: 44px;
            padding: 0 14px;
            color: var(--green);
            background: #fff;
            border: 1px solid #d7dad5;
            border-radius: 10px;
            font-size: .82rem;
            font-weight: 700
        }

        .sidebar {
            display: grid;
            gap: 15px
        }

        .side-card {
            padding: 19px;
            box-shadow: 0 10px 28px rgba(17, 20, 18, .045)
        }

        .side-card h3 {
            margin: 0 0 12px;
            font-size: .91rem;
            font-weight: 760
        }

        .side-card p {
            margin: 0;
            color: var(--muted);
            font-size: .78rem;
            line-height: 1.6
        }

        .legend-list {
            display: grid;
            gap: 10px;
            margin: 0;
            padding: 0;
            list-style: none
        }

        .legend-list li {
            color: #5f6f64;
            font-size: .77rem;
            line-height: 1.45
        }

        .legend-list .status-badge {
            padding: 3px 9px;
            font-size: .72rem
        }

        .emergency-card {
            color: #fff;
            background: var(--forest);
            border-color: var(--forest)
        }

        .emergency-card h3 {
            color: #fff
        }

        .emergency-card p {
            color: rgba(255, 255, 255, .72)
        }

        .hotline {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-top: 14px;
            padding: 11px 12px;
            color: #fff;
            background: rgba(255, 255, 255, .09);
            border: 1px solid rgba(255, 255, 255, .12);
            border-radius: 10px
        }

        .hotline:hover {
            color: #fff;
            background: rgba(255, 255, 255, .14)
        }

        .hotline i {
            color: var(--lime)
        }

        .hotline strong {
            font-size: .87rem
        }

        .hotline small {
            display: block;
            color: rgba(255, 255, 255, .65);
            font-size: .67rem
        }

        @media (max-width:991.98px) {
            .layout {
                grid-template-columns: 1fr
            }
        }

        @media (max-width:575.98px) {
            .hero {
                padding: 34px 0 30px
            }

            .track-card {
                padding: 20px 17px
            }

            .track-form {
                flex-direction: column
            }

            .steps li {
                font-size: .66rem
            }

            .photos {
                grid-template-columns: 1fr
            }
        }
    </style>
</head>

<body>
    <!-- NAVBAR -->
    <x-navbar />

    <section class="s-page-head" data-enter>
        <div class="container">
            <div>
                <nav class="s-crumb" aria-label="Breadcrumb"><a href="{{ url('/') }}">Home</a><span aria-hidden="true">/</span><span aria-current="page">Track a report</span></nav>
                <h1 class="s-h1">Track your report</h1>
                <p class="s-lead">Enter the reference code you got after sending your report. It starts with <strong>CP-</strong>.</p>
            </div>
        </div>
    </section>

    <main class="page-wrap">
        <div class="container">
            <div class="layout">
                <section class="track-card" aria-labelledby="trackTitle">
                    <h2 id="trackTitle">Find a report</h2>
                    <p class="lead-note">No account needed. Anyone with the code can see its public progress.</p>

                    <form class="track-form" id="trackForm" action="{{ route('track.page') }}" method="GET"
                        novalidate>
                        <label for="trackCode" class="visually-hidden">Reference code</label>
                        <input type="text" id="trackCode" name="code" class="form-control"
                            placeholder="CP-AB12CD34" maxlength="20" autocomplete="off" autocapitalize="characters"
                            spellcheck="false" value="{{ strtoupper((string) request('code')) }}" required>
                        <button type="submit" class="track-btn" id="trackBtn">
                            <i class="bi bi-search me-1"></i> Track
                        </button>
                    </form>

                    <div id="trackMsg" class="track-msg d-none" role="status" aria-live="polite"></div>

                    {{-- Skeleton in the shape of the result below; shown by window.cpWait() only when the lookup is slow. --}}
                    <div id="trackSkel" class="result" data-skeleton hidden aria-hidden="true">
                        <div class="result-head">
                            <div class="ix-skel-stack">
                                <span class="ix-skel" style="width: 11rem; height: 1.6rem"></span>
                                <span class="ix-skel" style="width: 8rem"></span>
                            </div>
                            <span class="ix-skel" style="width: 9rem; height: 2rem; border-radius: 99px"></span>
                        </div>
                        <div class="steps">
                            <span class="ix-skel" style="height: 6px"></span>
                            <span class="ix-skel" style="height: 6px"></span>
                            <span class="ix-skel" style="height: 6px"></span>
                            <span class="ix-skel" style="height: 6px"></span>
                        </div>
                        <div class="ix-skel-stack mt-4">
                            <span class="ix-skel" style="width: 60%; height: 1rem"></span>
                            <span class="ix-skel" style="width: 40%"></span>
                            <span class="ix-skel mt-2" style="width: 52%; height: 1rem"></span>
                            <span class="ix-skel" style="width: 40%"></span>
                        </div>
                        <div class="photos mt-4">
                            <span class="ix-skel" style="aspect-ratio: 4 / 3"></span>
                            <span class="ix-skel" style="aspect-ratio: 4 / 3"></span>
                        </div>
                    </div>

                    <div id="result" class="result d-none" aria-live="polite">
                        <div class="result-head">
                            <div>
                                <p class="result-code" id="rCode">—</p>
                                <span class="text-muted small" id="rCategory"></span>
                            </div>
                            <span class="status-badge" id="rStatus">—</span>
                        </div>

                        <ol class="steps" id="rSteps" aria-label="Progress">
                            <li data-step="pending">Received</li>
                            <li data-step="in_review">Verified by City</li>
                            <li data-step="in_progress">Crew working on it</li>
                            <li data-step="resolved">Fixed</li>
                        </ol>

                        <div id="rReject" class="reject-box d-none">
                            <strong>Why it was not accepted:</strong> <span id="rRejectText"></span>
                        </div>

                        <dl class="facts">
                            <div>
                                <dt>Submitted</dt>
                                <dd id="rSubmitted">—</dd>
                            </div>
                            <div>
                                <dt>Last update</dt>
                                <dd id="rUpdated">—</dd>
                            </div>
                            <div id="rResolvedWrap" class="d-none">
                                <dt>Fixed on</dt>
                                <dd id="rResolved">—</dd>
                            </div>
                        </dl>

                        <h3>Timeline</h3>
                        <ol class="timeline" id="rTimeline"></ol>

                        <h3>Photos</h3>
                        <div class="photos">
                            <figure>
                                <div id="rBefore"></div>
                                <figcaption>Before · photo sent with the report</figcaption>
                            </figure>
                            <figure>
                                <div id="rAfter"></div>
                                <figcaption>After · verified repair photo</figcaption>
                            </figure>
                        </div>
                    </div>
                </section>

                <aside class="sidebar" aria-label="Tracking help">
                    <section class="side-card">
                        <h3>What the statuses mean</h3>
                        <ul class="legend-list">
                            <li><span class="status-badge st-pending">Received</span><br>We got your report. The City will check it soon.</li>
                            <li><span class="status-badge st-in_review">Verified by City</span><br>The City confirmed the hazard and is planning the repair.</li>
                            <li><span class="status-badge st-in_progress">Crew working on it</span><br>A field crew has been sent.</li>
                            <li><span class="status-badge st-resolved">Fixed</span><br>The repair is done and checked.</li>
                        </ul>
                    </section>
                    <section class="side-card">
                        <h3>Lost your code?</h3>
                        <p>Reports sent from this phone are listed on the report page under "Your recent reports". You can also find open reports on the <a href="{{ route('map.page') }}" style="color:var(--green)" class="fw-bold">hazard map</a>.</p>
                    </section>
                    <section class="side-card emergency-card">
                        <h3><i class="bi bi-telephone-outbound me-1"></i> Immediate danger?</h3>
                        <p>For urgent hazards or emergencies, call the city response hotline directly.</p>
                        <a class="hotline" href="tel:+63848221198"><i class="bi bi-telephone-fill"></i><span><strong>(084) 822-1198</strong><small>CDRRMO Hotline (landline)</small></span></a>
                        <a class="hotline" href="tel:+639302385937"><i class="bi bi-phone-fill"></i><span><strong>0930-238-5937</strong><small>CDRRMO Hotline (mobile)</small></span></a>
                    </section>
                </aside>
            </div>
        </div>
    </main>

    <x-footer />

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        (function() {
            const API_BASE = @json(url('/home/track'));
            const ORDER = ['pending', 'in_review', 'in_progress', 'resolved'];
            const CODE_RE = /^CP-[A-Z0-9]{8}$/;

            const form = document.getElementById('trackForm');
            const input = document.getElementById('trackCode');
            const btn = document.getElementById('trackBtn');
            const msg = document.getElementById('trackMsg');
            const result = document.getElementById('result');
            const skel = document.getElementById('trackSkel');
            const $ = (id) => document.getElementById(id);

            const fmt = (v) => {
                if (!v) return '—';
                const d = new Date(v);
                return isNaN(d) ? '—' : new Intl.DateTimeFormat('en-PH', {
                    timeZone: 'Asia/Manila',
                    month: 'short',
                    day: 'numeric',
                    year: 'numeric',
                    hour: 'numeric',
                    minute: '2-digit'
                }).format(d);
            };

            // "cp ab12cd34", "ab12cd34" and "CP-AB12CD34" all become CP-AB12CD34.
            const normalizeCode = (raw) => {
                let c = String(raw || '').toUpperCase().replace(/[^A-Z0-9]/g, '');
                if (c.length === 8) c = 'CP' + c;
                return c.length === 10 && c.startsWith('CP') ? 'CP-' + c.slice(2) : String(raw || '').trim()
                    .toUpperCase();
            };

            const say = (text, kind) => {
                msg.textContent = text;
                msg.className = kind === 'quiet' ? 'visually-hidden' : 'track-msg ' + (kind === 'error' ? 'is-error' : 'is-info');
                msg.classList.toggle('d-none', !text);
            };

            const photo = (box, url, emptyText, alt) => {
                box.textContent = '';
                if (url) {
                    const img = document.createElement('img');
                    img.src = url;
                    img.alt = alt;
                    img.loading = 'lazy';
                    img.addEventListener('error', () => photo(box, null, 'Photo unavailable', alt));
                    box.appendChild(img);
                } else {
                    const div = document.createElement('div');
                    div.className = 'no-photo';
                    div.textContent = emptyText;
                    box.appendChild(div);
                }
            };

            const render = (d) => {
                $('rCode').textContent = d.reference;
                $('rCategory').textContent = d.category || '';
                const badge = $('rStatus');
                badge.textContent = d.status_label || d.status;
                badge.className = 'status-badge st-' + d.status;

                const reached = ORDER.indexOf(d.status);
                $('rSteps').classList.toggle('d-none', d.status === 'rejected');
                $('rSteps').querySelectorAll('li').forEach((li) => {
                    li.classList.toggle('is-done', ORDER.indexOf(li.dataset.step) <= reached);
                });

                $('rReject').classList.toggle('d-none', !(d.status === 'rejected'));
                $('rRejectText').textContent = d.rejection_reason || 'No reason was given.';

                $('rSubmitted').textContent = fmt(d.submitted);
                $('rUpdated').textContent = fmt(d.updated);
                $('rResolvedWrap').classList.toggle('d-none', !d.resolved);
                $('rResolved').textContent = fmt(d.resolved);

                const list = $('rTimeline');
                list.textContent = '';
                const rows = d.timeline || [];
                rows.forEach((u, i) => {
                    const li = document.createElement('li');
                    if (i === rows.length - 1) li.className = 'is-current';
                    const t = document.createElement('strong');
                    t.textContent = u.title || 'Update';
                    const time = document.createElement('time');
                    time.dateTime = u.created_at || '';
                    time.textContent = fmt(u.created_at);
                    li.append(t, time);
                    if (u.note) {
                        const p = document.createElement('p');
                        p.textContent = u.note;
                        li.appendChild(p);
                    }
                    list.appendChild(li);
                });

                photo($('rBefore'), d.before_photo_url, 'No photo', 'Photo sent with the report');
                const afterText = d.after_state === 'awaiting_verification' ?
                    'Repair photo sent. Waiting for the City to verify it.' :
                    (d.status === 'resolved' ? 'No after photo' : 'Shown here once the repair is verified');
                photo($('rAfter'), d.after_photo_url, afterText, 'Photo after the repair');

                result.classList.remove('d-none');
                // Restart the short rise-in each time a result arrives (interactions.css .ix-loaded).
                result.classList.remove('ix-loaded');
                void result.offsetWidth;
                result.classList.add('ix-loaded');
            };

            const lookup = async (raw) => {
                const code = normalizeCode(raw);
                input.value = code;
                if (!CODE_RE.test(code)) {
                    result.classList.add('d-none');
                    say('Enter a code like CP-AB12CD34 (CP, a dash, then 8 letters or numbers).', 'error');
                    input.focus();
                    return;
                }
                history.replaceState(null, '', location.pathname + '?code=' + encodeURIComponent(code));
                btn.disabled = true;
                btn.setAttribute('aria-busy', 'true');
                result.classList.add('d-none');
                // Screen readers hear the lookup; sighted users get the skeleton when the wait is long enough to notice.
                say('Looking up ' + code + '…', 'quiet');
                const done = window.cpWait ? window.cpWait(skel) : () => Promise.resolve();
                try {
                    const res = await fetch(API_BASE + '/' + encodeURIComponent(code), {
                        headers: { 'Accept': 'application/json' },
                        credentials: 'same-origin'
                    });
                    if (res.status === 404) throw new Error('We could not find ' + code + '. Check the code and try again.');
                    if (res.status === 429) throw new Error('Too many lookups. Please wait a minute and try again.');
                    if (!res.ok) throw new Error('Something went wrong (HTTP ' + res.status + '). Please try again.');
                    const data = await res.json();
                    await done();
                    render(data);
                    say('', 'info');
                } catch (err) {
                    await done();
                    result.classList.add('d-none');
                    // fetch() itself failing (offline) gives a TypeError with a browser-worded message.
                    say(err instanceof TypeError ? 'No connection. Check your signal and try again.' : err.message, 'error');
                } finally {
                    btn.disabled = false;
                    btn.removeAttribute('aria-busy');
                }
            };

            form.addEventListener('submit', (e) => {
                e.preventDefault();
                lookup(input.value);
            });

            // Opened as /track?code=…: look it up once the shared scripts (window.cpWait) are ready.
            if (input.value.trim()) {
                document.addEventListener('DOMContentLoaded', () => lookup(input.value));
            }
        })();
    </script>
</body>

</html>
