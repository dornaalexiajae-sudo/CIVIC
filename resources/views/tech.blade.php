@extends('layouts.admin')

@section('title', 'My jobs')

{{-- This page shows its own success and error messages (the success one celebrates). --}}
@section('own-flash', '1')

@section('head')
    @vite('resources/css/pages/tech.css')
@endsection

@section('content')
@php
    $user = auth()->user();
    $brgy = fn (?string $name) => \App\Support\TechJob::barangay($name);
    $place = fn ($report) => \App\Support\TechJob::place($report);
    $urgency = fn ($report) => \App\Support\TechJob::urgency($report);
    $blockReasons = \App\Models\WorkOrder::BLOCK_REASONS;
    $jobAttrs = fn ($wo, string $view) => \App\Support\TechJob::modalAttributes($wo, $view);
    $visit = fn ($wo) => \App\Support\TechJob::visitDay($wo);
@endphp
<div class="tp tp-main">

    @if (session('success'))
    <div class="alert tp-success alert-dismissible fade show mt-3" role="status" data-celebrate>
        <svg class="tp-check" viewBox="0 0 48 48" width="40" height="40" aria-hidden="true">
            <circle class="tp-check-ring" cx="24" cy="24" r="21" pathLength="1"></circle>
            <path class="tp-check-tick" d="M14 25l7 7 13-15" pathLength="1"></path>
        </svg>
        <p class="tp-success-msg">{{ session('success') }}</p>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
    @endif

    @if ($errors->any())
    <div class="alert alert-danger alert-dismissible fade show small mt-3" role="alert">
        <i class="bi bi-exclamation-triangle-fill me-1" aria-hidden="true"></i> {{ $errors->first() }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
    @endif

    <!-- WHO AND WHERE, with the day's numbers beside it -->
    <div class="tp-top">
        <header class="tp-head">
            <h1 class="tp-title">Your jobs</h1>
            <p class="tp-sub">
                <span id="tpGreet">Hello</span>, <strong>{{ $user->name }}</strong>
                @if ($zone->isNotEmpty())<span class="tp-zone">Zone: {{ $zone->map($brgy)->implode(' & ') }}</span>@endif
            </p>
        </header>

        <!-- 1. DAY AT A GLANCE (assigned = to do + awaiting admin, so it is not shown separately) -->
        <section class="tp-band" aria-label="Today at a glance">
            <div class="tp-fig">
                <span class="tp-value is-go" data-count="{{ $stats['in_progress'] }}">{{ $stats['in_progress'] }}</span>
                <span class="tp-label">To do</span>
            </div>
            <div class="tp-fig">
                <span class="tp-value" data-count="{{ $stats['pending'] }}">{{ $stats['pending'] }}</span>
                <span class="tp-label">Awaiting admin</span>
            </div>
            <div class="tp-fig">
                <span class="tp-value" data-count="{{ $stats['completed'] }}">{{ $stats['completed'] }}</span>
                <span class="tp-label">Closed today</span>
            </div>
        </section>
    </div>

    <!-- 2. ACTIVE WORK ORDER -->
    @if ($active)
    @php
        $r = $active->report;
        $isBlocked = $active->blocked_at && $active->review_status !== 'rejected';
        $isRejected = $active->review_status === 'rejected';
    @endphp
    <section class="tp-panel tp-job" aria-labelledby="tp-job-title">
        @if ($isRejected)
        <div class="tp-flag is-redo" role="note">
            <span class="tp-chip is-redo"><i class="bi bi-arrow-repeat" aria-hidden="true"></i>Proof rejected · redo</span>
            @if ($active->review_note)<p class="tp-flag-note">{{ $active->review_note }}</p>@endif
        </div>
        @elseif ($isBlocked)
        <div class="tp-flag is-blocked" role="note">
            <span class="tp-chip is-blocked"><i class="bi bi-exclamation-triangle-fill" aria-hidden="true"></i>Escalated</span>
            <p class="tp-flag-note">
                @if ($active->blocked_reason === 'other' && $active->blocked_note)
                    {{ $active->blocked_note }}
                @else
                    {{ $blockReasons[$active->blocked_reason] ?? 'Blocked' }}@if ($active->blocked_note) — {{ $active->blocked_note }}@endif
                @endif
            </p>
        </div>
        @endif

        <div class="tp-job-body">
            <div class="tp-job-info">
                <p class="tp-meta">
                    @unless ($isRejected || $isBlocked)<span class="tp-chip is-active"><i class="bi bi-pin-map-fill" aria-hidden="true"></i>Active job</span>@endunless
                    <span>#{{ $r->reference_code }}@if ($r->dispatched_at) · Dispatched {{ $r->dispatched_at->diffForHumans() }}@endif</span>
                </p>
                <h2 id="tp-job-title" class="tp-job-title">
                    {{ $r->category_label }}@if ($r->asset_tag)<span class="tp-asset">{{ $r->asset_tag }}</span>@endif
                </h2>
                <p class="tp-where"><i class="bi bi-geo-alt-fill" aria-hidden="true"></i><span>{{ $place($r) }}@if ($r->landmark), {{ $r->landmark }}@endif</span></p>

                @php $day = $visit($active); @endphp
                <dl class="tp-facts">
                    <div class="tp-fact is-{{ $day['tone'] }}">
                        <dt>Visit</dt>
                        <dd><i class="bi bi-calendar-event" aria-hidden="true"></i>{{ $day['label'] }}</dd>
                    </div>
                    <div class="tp-fact @if ($r->priority === 'urgent') is-late @endif">
                        <dt>Priority</dt>
                        <dd><i class="bi bi-flag{{ $r->priority === 'urgent' ? '-fill' : '' }}" aria-hidden="true"></i>{{ \App\Support\TechJob::urgency($r) }}</dd>
                    </div>
                    @if ($active->assigner)
                    <div class="tp-fact">
                        <dt>Sent by</dt>
                        <dd><i class="bi bi-person" aria-hidden="true"></i>{{ $active->assigner->name }}</dd>
                    </div>
                    @endif
                </dl>

                @if ($active->remarks)
                <div class="tp-instructions">
                    <span class="tp-label"><i class="bi bi-clipboard-check me-1" aria-hidden="true"></i>Instructions</span>
                    <p>{{ $active->remarks }}</p>
                </div>
                @endif

                <div class="tp-report">
                    @if ($r->photo_url)
                    <a href="{{ $r->photo_url }}" target="_blank" rel="noopener" class="tp-shot" aria-label="Open the resident's photo">
                        <img src="{{ $r->photo_url }}" alt="" width="88" height="88" loading="lazy" decoding="async">
                    </a>
                    @endif
                    <div>
                        <span class="tp-label">Resident said</span>
                        <p class="tp-quote">&ldquo;{{ $r->description }}&rdquo;</p>
                        @unless ($r->photo_url)<span class="tp-meta">No photo from the resident</span>@endunless
                    </div>
                </div>
            </div>

            <div class="tp-actions">
                <button type="button" class="btn btn-theme-green btn-lg tp-primary" {{ $jobAttrs($active, 'complete') }}>
                    <i class="bi bi-check-circle-fill me-2" aria-hidden="true"></i>Mark as complete
                </button>
                <a href="https://www.google.com/maps?q={{ $r->latitude }},{{ $r->longitude }}" target="_blank" rel="noopener"
                    class="btn btn-outline-dark tp-secondary" aria-label="Navigate with Google Maps" title="Lat {{ $r->latitude }}, Lng {{ $r->longitude }}">
                    <i class="bi bi-sign-turn-right-fill me-2" aria-hidden="true"></i>Navigate
                </a>
                <x-street-view-link class="btn btn-outline-dark tp-secondary" :lat="$r->latitude" :lng="$r->longitude"
                    aria-label="See the spot in Google Street View">
                    <i class="bi bi-person-walking me-2" aria-hidden="true"></i>Street View
                </x-street-view-link>
                @if ($isBlocked)
                <p class="tp-hint">The admin has your blocker and will reassign, unblock or escalate it. You can still finish the job if the problem clears.</p>
                @else
                <button type="button" class="btn tp-blocker" {{ $jobAttrs($active, 'blocked') }}>
                    <i class="bi bi-exclamation-triangle me-2" aria-hidden="true"></i>Can't finish? Report a blocker
                </button>
                <p class="tp-hint">An admin checks your proof photo, then closes the ticket.</p>
                @endif
            </div>
        </div>
    </section>
    @else
    <section class="tp-panel tp-empty">
        <svg class="tp-check is-lg" viewBox="0 0 48 48" width="56" height="56" aria-hidden="true">
            <circle class="tp-check-ring" cx="24" cy="24" r="21" pathLength="1"></circle>
            <path class="tp-check-tick" d="M14 25l7 7 13-15" pathLength="1"></path>
        </svg>
        <div>
            <h2 class="tp-h2">All clear</h2>
            <p>No active jobs right now. New dispatches for your crew will appear here.</p>
        </div>
    </section>
    @endif

    <!-- 3. NEXT JOBS: each row opens the ticket -->
    @if ($queue->isNotEmpty())
    <section class="tp-panel" aria-labelledby="tp-queue-title">
        <header class="tp-panel-head">
            <h2 id="tp-queue-title" class="tp-h2">Next jobs</h2>
            <span class="tp-meta">{{ $queue->count() }} in your queue</span>
        </header>
        <ul class="tp-list">
            @foreach ($queue as $wo)
            @php $q = $wo->report; @endphp
            <li>
                <button type="button" class="tp-row" {{ $jobAttrs($wo, 'quick') }}>
                    <span class="tp-row-main">
                        <span class="tp-row-title">
                            {{ $q->category_label }}@if ($q->asset_tag) <span class="tp-asset">{{ $q->asset_tag }}</span>@endif
                            @if ($wo->review_status === 'rejected')
                            <span class="tp-tag is-redo">Redo</span>
                            @elseif ($wo->blocked_at)
                            <span class="tp-tag is-blocked">Blocked</span>
                            @endif
                            @if ($q->priority === 'urgent')
                            <span class="tp-tag is-urgent">Urgent</span>
                            @elseif ($q->priority === 'high')
                            <span class="tp-tag is-high">High</span>
                            @endif
                        </span>
                        @php $qDay = $visit($wo); @endphp
                        <span class="tp-meta">{{ $q->reference_code }} · {{ $brgy($q->barangay) }}</span>
                        <span class="tp-meta tp-day is-{{ $qDay['tone'] }}"><i class="bi bi-calendar-event" aria-hidden="true"></i>Visit: {{ $qDay['label'] }}</span>
                    </span>
                    <i class="bi bi-chevron-right tp-chev" aria-hidden="true"></i>
                </button>
            </li>
            @endforeach
        </ul>
    </section>
    @endif

    <!-- 4. SUBMITTED TODAY: only when there is something to show -->
    @if ($recent->isNotEmpty())
    <section class="tp-panel" aria-labelledby="tp-recent-title">
        <header class="tp-panel-head">
            <h2 id="tp-recent-title" class="tp-h2">Submitted today</h2>
        </header>
        <ul class="tp-list">
            @foreach ($recent as $wo)
            <li class="tp-row is-static">
                <span class="tp-row-main">
                    <span class="tp-row-title">{{ $wo->report->reference_code }}</span>
                    <span class="tp-meta">{{ $brgy($wo->report->barangay) }} · {{ $wo->proof_submitted_at->format('h:i A') }}</span>
                </span>
                @if ($wo->review_status === 'approved')
                <span class="tp-tag is-ok">Verified &amp; closed</span>
                @elseif ($wo->review_status === 'rejected')
                <span class="tp-tag is-redo">Rejected · redo</span>
                @else
                <span class="tp-tag is-wait">Awaiting admin</span>
                @endif
            </li>
            @endforeach
        </ul>
    </section>
    @endif
</div>

    @if ($active)
    <!-- Phones: when the job's buttons are still below the fold, the main action waits at the bottom -->
    <div class="tp-dock" id="tpDock" hidden aria-hidden="true">
        <button type="button" class="btn btn-theme-green btn-lg tp-dock-btn" id="tpDockBtn">
            <i class="bi bi-check-circle-fill me-2" aria-hidden="true"></i>Mark as complete
        </button>
    </div>
    @endif
@endsection

@section('modals')
    @include('tech.partials.ticket-modal')
@endsection

@section('scripts')
    @include('tech.partials.ticket-modal-script')

    <!-- Motion + small touches. Everything here is optional: the page works the same without it. -->
    <script src="https://cdn.jsdelivr.net/npm/motion@11.11.13/dist/motion.js"></script>
    <script>
        (function () {
            var M = window.Motion;
            var calm = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
            var ease = [0.16, 1, 0.3, 1];
            var spring = [0.34, 1.56, 0.64, 1];
            var buzz = function (pattern) { try { if (navigator.vibrate) navigator.vibrate(pattern); } catch (e) {} };

            /* Greeting follows the crew's own clock, not the server's. */
            var greet = document.getElementById('tpGreet');
            if (greet) {
                var hour = new Date().getHours();
                greet.textContent = hour < 12 ? 'Good morning' : hour < 18 ? 'Good afternoon' : 'Good evening';
            }

            /* A short tap on the phone when the crew starts an action. */
            document.querySelectorAll('.tp-actions button, #tpDockBtn').forEach(function (b) {
                b.addEventListener('click', function () { buzz(12); });
            });

            /* The main action waits at the bottom of a phone while the buttons are still below the fold. */
            var dock = document.getElementById('tpDock');
            var actions = document.querySelector('.tp-actions');
            if (dock && actions && 'IntersectionObserver' in window) {
                document.getElementById('tpDockBtn').addEventListener('click', function () {
                    document.querySelector('.tp-primary').click();
                });
                var shown = false;
                new IntersectionObserver(function (entries) {
                    var e = entries[0];
                    var below = !e.isIntersecting && e.boundingClientRect.top > 0;
                    if (below === shown) return;
                    shown = below;
                    dock.hidden = !below;
                    dock.setAttribute('aria-hidden', String(!below));
                    if (below && M && !calm) M.animate(dock, { y: [28, 0], opacity: [0, 1] }, { duration: 0.5, ease: ease });
                }).observe(actions);
            }

            if (!M || calm) return;

            /* The check draws itself: ring first, then the tick. */
            function drawCheck(root, delay) {
                var ring = root.querySelector('.tp-check-ring');
                var tick = root.querySelector('.tp-check-tick');
                if (ring) M.animate(ring, { strokeDashoffset: [1, 0] }, { duration: 0.6, delay: delay, ease: ease });
                if (tick) M.animate(tick, { strokeDashoffset: [1, 0] }, { duration: 0.4, delay: delay + 0.45, ease: ease });
            }

            /* Job finished: a small burst around the check, once. Sized to the moment. */
            function burst(anchor) {
                var box = anchor.getBoundingClientRect();
                var cx = box.left + box.width / 2 + window.scrollX;
                var cy = box.top + box.height / 2 + window.scrollY;
                var colors = ['#ffc414', '#111412', '#0f7a43', '#ffffff'];
                for (var i = 0; i < 14; i++) {
                    var s = document.createElement('span');
                    s.className = 'tp-spark';
                    s.style.left = cx + 'px';
                    s.style.top = cy + 'px';
                    s.style.background = colors[i % colors.length];
                    document.body.appendChild(s);
                    var a = (i / 14) * Math.PI * 2 + Math.random() * 0.4;
                    var d = 40 + Math.random() * 36;
                    M.animate(s, { x: [0, Math.cos(a) * d], y: [0, Math.sin(a) * d], scale: [1, 0.3], opacity: [1, 0] },
                        { duration: 0.8 + Math.random() * 0.3, delay: 0.4, ease: ease });
                    (function (node) { setTimeout(function () { node.remove(); }, 1700); })(s);
                }
            }

            var win = document.querySelector('[data-celebrate]');
            if (win) {
                buzz([30, 60, 30]);
                M.animate(win, { y: [-10, 0] }, { duration: 0.5, ease: ease });
                drawCheck(win, 0.1);
                burst(win.querySelector('.tp-check'));
            }
            var clear = document.querySelector('.tp-empty .tp-check');
            if (clear) drawCheck(clear.parentElement, 0.5);

            /* The page settles in: frame first, then the job's parts one after another. */
            M.animate('.tp-top, .tp-panel:not(.tp-job)', { y: [10, 0] }, { delay: M.stagger(0.05), duration: 0.6, ease: ease });
            M.animate('.tp-job > *', { opacity: [0, 1], y: [8, 0] }, { delay: M.stagger(0.06, { startDelay: 0.2 }), duration: 0.55, ease: ease });
            M.animate('.tp-job-title', { filter: ['blur(6px)', 'blur(0px)'] }, { duration: 0.7, delay: 0.3, ease: ease });

            /* The status chip says its state once: redo turns, blocked shakes, active drops in. */
            var chip = document.querySelector('.tp-chip');
            var glyph = chip && chip.querySelector('i');
            if (glyph) {
                if (chip.classList.contains('is-redo')) M.animate(glyph, { rotate: [0, 360] }, { duration: 0.9, delay: 0.7, ease: ease });
                else if (chip.classList.contains('is-blocked')) M.animate(glyph, { x: [0, -3, 3, -2, 2, 0] }, { duration: 0.5, delay: 0.7 });
                else M.animate(glyph, { y: [-8, 0], opacity: [0, 1] }, { duration: 0.5, delay: 0.7, ease: spring });
            }

            /* The day's numbers count up. */
            document.querySelectorAll('[data-count]').forEach(function (el) {
                var to = Number(el.dataset.count);
                if (!to) return;
                M.animate(0, to, { duration: 0.8, ease: ease, onUpdate: function (v) { el.textContent = Math.round(v).toLocaleString(); } });
            });

            /* The calendar fills in when it scrolls into view, and today lands with a small pop. */
            var cal = document.querySelector('.job-cal');
            if (cal && M.inView) {
                M.inView(cal, function () {
                    M.animate(cal, { y: [10, 0] }, { duration: 0.6, ease: ease });
                    M.animate('.job-cal-day .job-chip, .job-cal-day .job-dots', { opacity: [0, 1], y: [4, 0] }, { delay: M.stagger(0.03, { startDelay: 0.15 }), duration: 0.4, ease: ease });
                    M.animate('.job-cal-day.is-today .job-cal-num', { scale: [0.6, 1] }, { duration: 0.5, delay: 0.3, ease: spring });
                }, { amount: 0.15 });
            }
        })();
    </script>
@endsection
