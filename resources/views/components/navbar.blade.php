<nav class="navbar navbar-expand-lg navbar-dark fixed-top topbar" aria-label="Main">
    <div class="container">
        <a class="navbar-brand d-inline-flex align-items-center gap-2 fw-bold fs-4" href="{{ url('/') }}" aria-label="CivicPatrol home">
            <span class="brand-mark is-logo d-inline-flex align-items-center justify-content-center"><x-logo-mark /></span>
            <span class="brand-word">Civic<span>Patrol</span></span>
        </a>


        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav"
            aria-controls="mainNav" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="mainNav">
            {{-- Links sit right after the logo (one group, not a floating island). Home is an explicit
                 link as well as the logo; FAQs lives in the footer. Same short labels at every width. --}}
            <ul class="navbar-nav topbar-links ms-lg-4 me-auto">
                <li class="nav-item">
                    <a class="nav-link {{ request()->is('/') ? 'active' : '' }}"
                        href="{{ url('/') }}" @if(request()->is('/')) aria-current="page" @endif>Home</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->is('map') ? 'active' : '' }}"
                        href="{{ url('/map') }}" @if(request()->is('map')) aria-current="page" @endif>Map</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->is('track*') ? 'active' : '' }}"
                        href="{{ route('track.page') }}" @if(request()->is('track*')) aria-current="page" @endif>Track a report</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->is('about') ? 'active' : '' }}"
                        href="{{ url('/about') }}" @if(request()->is('about')) aria-current="page" @endif>About</a>
                </li>
            </ul>

            {{-- One boxed button (Report a hazard, last = most seen); every sign-in goes through the one
                 "Sign in" link to /portal. Hick's law + Von Restorff. --}}
            @php($isResident = (bool) auth()->user()?->isResident())
            <div class="topbar-actions d-flex flex-wrap flex-lg-nowrap align-items-center gap-2 py-3 py-lg-0">
                {{-- Install lives in the mobile menu and the footer; on desktop it would be an unlabeled
                     stray icon. Shown only when the browser can install (or on iPhone Safari, with steps). --}}
                <div class="install-wrap js-install position-relative d-lg-none" id="installWrap" hidden>
                    <button class="nav-portal-btn nav-ghost-btn d-flex align-items-center js-install-btn" type="button" id="installAppBtn"
                        aria-controls="installHint" aria-expanded="false">
                        <i class="bi bi-phone me-1" aria-hidden="true"></i>
                        <span>Install app</span>
                    </button>
                    <div class="install-hint js-install-hint shadow-lg" id="installHint" role="status" hidden>
                        <p class="fw-bold mb-1">Add CivicPatrol to your home screen</p>
                        <p class="mb-0">Tap <i class="bi bi-box-arrow-up" aria-label="Share"></i> Share, then <strong>Add to Home Screen</strong>.</p>
                    </div>
                </div>

                {{-- One sign-in button: the portal page lets residents, City staff and crews pick their way in.
                     A signed-in resident goes straight to their reports instead. --}}
                @if ($isResident)
                    <a class="nav-portal-btn nav-ghost-btn d-flex align-items-center {{ request()->is('my-reports*') ? 'active' : '' }}"
                        href="{{ route('resident.dashboard') }}"
                        @if(request()->is('my-reports*')) aria-current="page" @endif>
                        <i class="bi bi-person-circle me-1" aria-hidden="true"></i>
                        <span>My reports</span>
                    </a>
                @else
                    <a class="nav-portal-btn nav-ghost-btn d-flex align-items-center {{ request()->is('portal') ? 'active' : '' }}"
                        href="{{ url('/portal') }}"
                        @if(request()->is('portal')) aria-current="page" @endif>
                        <i class="bi bi-person-circle me-1" aria-hidden="true"></i>
                        <span>Sign in</span>
                    </a>
                @endif

                <a class="btn-brand ms-lg-1" href="{{ url('/report') }}">
                    <i class="bi bi-geo-alt-fill" aria-hidden="true"></i> Report a hazard
                </a>
            </div>
        </div>
    </div>
</nav>

{{-- Installed app only (html.is-app, set by <x-pwa-head />): bottom tabs replace the menu and footer. --}}
@vite('resources/css/app-shell.css')
<nav class="app-tabbar" aria-label="App">
    <a class="app-tab {{ request()->is('report*') ? 'is-active' : '' }}" href="{{ url('/report') }}"
        @if(request()->is('report*')) aria-current="page" @endif>
        <i class="bi bi-geo-alt-fill" aria-hidden="true"></i><span>Report</span>
    </a>
    <a class="app-tab {{ request()->is('track*') ? 'is-active' : '' }}" href="{{ route('track.page') }}"
        @if(request()->is('track*')) aria-current="page" @endif>
        <i class="bi bi-search" aria-hidden="true"></i><span>Track</span>
    </a>
    <a class="app-tab {{ request()->is('map') ? 'is-active' : '' }}" href="{{ url('/map') }}"
        @if(request()->is('map')) aria-current="page" @endif>
        <i class="bi bi-map" aria-hidden="true"></i><span>Map</span>
    </a>
    <a class="app-tab {{ request()->is('my-reports*', 'portal') ? 'is-active' : '' }}"
        href="{{ $isResident ? route('resident.dashboard') : url('/portal') }}"
        @if(request()->is('my-reports*', 'portal')) aria-current="page" @endif>
        <i class="bi bi-person-circle" aria-hidden="true"></i><span>{{ $isResident ? 'My reports' : 'Sign in' }}</span>
    </a>
</nav>

{{-- Busy buttons, skeleton timing (window.cpWait) and touch press: every public page has the navbar. --}}
@vite('resources/js/interactions.js')

{{-- "Install app": uses the prompt held by <x-pwa-head />; iPhone Safari has no prompt, so it shows steps. --}}
<script>
    // Runs on DOMContentLoaded so it also finds the footer's Install link, which comes later in the page.
    document.addEventListener('DOMContentLoaded', function () {
        var wraps = Array.prototype.slice.call(document.querySelectorAll('.js-install'));
        if (!wraps.length) return;

        var isStandalone = window.matchMedia('(display-mode: standalone)').matches || navigator.standalone === true;
        var isIosSafari = /iphone|ipad|ipod/i.test(navigator.userAgent) && !/crios|fxios|edgios/i.test(navigator.userAgent);
        if (isStandalone) return;

        function setAll(hidden) { wraps.forEach(function (w) { w.hidden = hidden; }); }
        if (window.__cpInstallPrompt || isIosSafari) setAll(false);
        document.addEventListener('cp:installable', function () { setAll(false); });
        window.addEventListener('appinstalled', function () { setAll(true); });

        wraps.forEach(function (wrap) {
            var btn = wrap.querySelector('.js-install-btn');
            var hint = wrap.querySelector('.js-install-hint');
            if (!btn) return;

            btn.addEventListener('click', function () {
                var prompt = window.__cpInstallPrompt;
                if (prompt) {
                    prompt.prompt();
                    prompt.userChoice.finally(function () {
                        window.__cpInstallPrompt = null;
                        setAll(true);
                    });
                    return;
                }
                if (!hint) return;
                var open = hint.hidden;
                hint.hidden = !open;
                btn.setAttribute('aria-expanded', String(open));
            });

            if (hint) {
                document.addEventListener('click', function (event) {
                    if (!hint.hidden && !wrap.contains(event.target)) {
                        hint.hidden = true;
                        btn.setAttribute('aria-expanded', 'false');
                    }
                });
            }
        });
    });
</script>

<x-install-banner />

{{-- Shared behavior: scrolled-state shadow and close the mobile menu after navigation. --}}
<script>
    (function() {
        if (window.__civicTopbarInit) return;
        window.__civicTopbarInit = true;

        var nav = document.querySelector('.navbar.topbar');
        if (nav) {
            var onScroll = function() {
                nav.classList.toggle('is-scrolled', window.scrollY > 8);
            };
            onScroll();
            window.addEventListener('scroll', onScroll, {
                passive: true
            });
        }

        // Doors between pages: the entrance doors close on the way out and open on the way in.
        // Same-site links only; never with reduced motion, a modifier key, a new tab or a download.
        // Browsers with cross-document view transitions open the doors themselves while the next
        // page loads (resources/css/interactions.css), so this script is only the fallback.
        var nativeDoors = 'CSSViewTransitionRule' in window;
        if (!nativeDoors && !window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
            var doors = document.createElement('div');
            doors.className = 's-doors';
            doors.setAttribute('aria-hidden', 'true');
            var arriving = false;
            try {
                var stamp = Number(sessionStorage.getItem('cpDoors'));
                sessionStorage.removeItem('cpDoors');
                arriving = stamp > 0 && Date.now() - stamp < 4000;
            } catch (e) {}
            if (arriving && !document.getElementById('cpIntro')) doors.classList.add('is-closed');
            document.body.appendChild(doors);
            if (doors.classList.contains('is-closed')) {
                setTimeout(function() { doors.classList.remove('is-closed'); }, 80);
            }

            document.addEventListener('click', function(event) {
                if (event.defaultPrevented || event.button !== 0) return;
                if (event.metaKey || event.ctrlKey || event.shiftKey || event.altKey) return;
                var a = event.target.closest('a[href]');
                if (!a || a.hasAttribute('download') || a.dataset.bsToggle) return;
                if (a.target && a.target !== '_self') return;
                var url;
                try { url = new URL(a.href, window.location.href); } catch (e) { return; }
                if (url.origin !== window.location.origin) return;
                if (url.pathname === window.location.pathname && url.search === window.location.search) return;
                event.preventDefault();
                try { sessionStorage.setItem('cpDoors', String(Date.now())); } catch (e) {}
                doors.classList.add('is-closed');
                setTimeout(function() { window.location.href = a.href; }, 300);
            });

            // Coming back with the browser's Back button restores the page as it was: make sure it is open.
            window.addEventListener('pageshow', function(event) {
                if (event.persisted) doors.classList.remove('is-closed');
            });
        }

        document.addEventListener('click', function(event) {
            var link = event.target.closest('#mainNav a');
            if (!link || window.innerWidth >= 992) return;
            var collapseEl = document.getElementById('mainNav');
            if (collapseEl && collapseEl.classList.contains('show') && window.bootstrap) {
                window.bootstrap.Collapse.getOrCreateInstance(collapseEl).hide();
            }
        });
    })();
</script>