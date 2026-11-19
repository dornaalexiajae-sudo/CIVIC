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
            <ul class="navbar-nav mx-auto gap-lg-0 gap-xxl-3">
                <li class="nav-item">
                    <a class="nav-link {{ request()->is('home') || request()->is('/') ? 'active' : '' }}"
                        href="{{ url('/home') }}" @if(request()->is('home') || request()->is('/')) aria-current="page" @endif>Home</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->is('about') ? 'active' : '' }}"
                        href="{{ url('/about') }}" @if(request()->is('about')) aria-current="page" @endif>About</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->is('map') ? 'active' : '' }}"
                        href="{{ url('/map') }}" @if(request()->is('map')) aria-current="page" @endif><span class="d-lg-none d-xl-inline">Hazard &amp; Repair </span>Map</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->is('track*') ? 'active' : '' }}"
                        href="{{ route('track.page') }}" @if(request()->is('track*')) aria-current="page" @endif>Track<span class="d-lg-none d-xl-inline"> a report</span></a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->is('faq') ? 'active' : '' }}"
                        href="{{ url('/faq') }}" @if(request()->is('faq')) aria-current="page" @endif>FAQs</a>
                </li>
            </ul>

            <div class="topbar-actions d-flex flex-wrap flex-lg-nowrap align-items-center gap-3 py-3 py-lg-0">
                <a class="btn-brand" href="{{ url('/report') }}">
                    <i class="bi bi-geo-alt-fill" aria-hidden="true"></i> Report a hazard
                </a>

                {{-- Resident account: optional; reporting works without it. --}}
                @if (auth()->user()?->isResident())
                    <a class="nav-portal-btn d-flex align-items-center text-decoration-none {{ request()->is('my-reports*') ? 'active' : '' }}"
                        href="{{ route('resident.dashboard') }}" title="My reports"
                        @if(request()->is('my-reports*')) aria-current="page" @endif>
                        <i class="bi bi-person-circle me-1" aria-hidden="true"></i>
                        <span>My reports</span>
                    </a>
                @elseif (! auth()->check())
                    <a class="nav-portal-btn d-flex align-items-center text-decoration-none" href="{{ route('resident.login') }}"
                        title="Sign in to see all your reports">
                        <i class="bi bi-person-circle me-1" aria-hidden="true"></i>
                        <span>Sign in</span>
                    </a>
                @endif

                {{-- Shown only when the browser can install the app (or on iPhone Safari, with steps). --}}
                <div class="install-wrap position-relative" id="installWrap" hidden>
                    <button class="nav-portal-btn d-flex align-items-center" type="button" id="installAppBtn"
                        aria-controls="installHint" aria-expanded="false" aria-label="Install app" title="Install app">
                        <i class="bi bi-phone" aria-hidden="true"></i>
                        <span class="ms-1 d-lg-none d-xxl-inline">Install app</span>
                    </button>
                    <div class="install-hint shadow-lg" id="installHint" role="status" hidden>
                        <p class="fw-bold mb-1">Add CivicPatrol to your home screen</p>
                        <p class="mb-0">Tap <i class="bi bi-box-arrow-up" aria-label="Share"></i> Share, then <strong>Add to Home Screen</strong>.</p>
                    </div>
                </div>

                <div class="dropdown ms-lg-2">
                    <button class="nav-portal-btn dropdown-toggle d-flex align-items-center"
                        type="button"
                        id="adminTechDropdown"
                        data-bs-toggle="dropdown"
                        data-bs-auto-close="true"
                        aria-expanded="false"
                        aria-haspopup="true"
                        title="Sign-in for City, barangay and crew staff">
                        <i class="bi bi-shield-lock me-1" aria-hidden="true"></i>
                        <span>Staff login</span>
                    </button>

                    <ul class="dropdown-menu dropdown-menu-end portal-menu shadow-lg mt-2"
                        aria-labelledby="adminTechDropdown">
                        <li class="portal-menu-heading">Sign in as</li>
                        <li>
                            <a class="dropdown-item portal-menu-item {{ request()->is('adminlogin') ? 'active' : '' }}"
                                href="{{ url('/adminlogin') }}"
                                @if(request()->is('adminlogin')) aria-current="page" @endif>
                                <span class="portal-menu-icon" aria-hidden="true"><i class="bi bi-building"></i></span>
                                <span class="portal-menu-copy">
                                    <span class="portal-menu-title">City or barangay staff</span>
                                    <small class="portal-menu-description">Verify reports, send crews, approve fixes</small>
                                </span>
                                <i class="bi bi-arrow-up-right portal-menu-arrow" aria-hidden="true"></i>
                            </a>
                        </li>
                        <li>
                            <a class="dropdown-item portal-menu-item {{ request()->is('techlogin') ? 'active' : '' }}"
                                href="{{ url('/techlogin') }}"
                                @if(request()->is('techlogin')) aria-current="page" @endif>
                                <span class="portal-menu-icon" aria-hidden="true"><i class="bi bi-tools"></i></span>
                                <span class="portal-menu-copy">
                                    <span class="portal-menu-title">Field repair crew</span>
                                    <small class="portal-menu-description">Your jobs, directions and proof photos</small>
                                </span>
                                <i class="bi bi-arrow-up-right portal-menu-arrow" aria-hidden="true"></i>
                            </a>
                        </li>
                        <li>
                            <a class="portal-menu-footer d-block text-decoration-underline" href="{{ url('/portal') }}">Not sure which? Compare them</a>
                        </li>
                    </ul>
                </div>
               
            </div>
        </div>
    </div>
</nav>

{{-- Busy buttons, skeleton timing (window.cpWait) and touch press: every public page has the navbar. --}}
@vite('resources/js/interactions.js')

{{-- "Install app": uses the prompt held by <x-pwa-head />; iPhone Safari has no prompt, so it shows steps. --}}
<script>
    (function () {
        var wrap = document.getElementById('installWrap');
        var btn = document.getElementById('installAppBtn');
        var hint = document.getElementById('installHint');
        if (!wrap || !btn) return;

        var isStandalone = window.matchMedia('(display-mode: standalone)').matches || navigator.standalone === true;
        var isIosSafari = /iphone|ipad|ipod/i.test(navigator.userAgent) && !/crios|fxios|edgios/i.test(navigator.userAgent);
        if (isStandalone) return;

        function show() { wrap.hidden = false; }
        if (window.__cpInstallPrompt || isIosSafari) show();
        document.addEventListener('cp:installable', show);

        btn.addEventListener('click', function () {
            var prompt = window.__cpInstallPrompt;
            if (prompt) {
                prompt.prompt();
                prompt.userChoice.finally(function () {
                    window.__cpInstallPrompt = null;
                    wrap.hidden = true;
                });
                return;
            }
            var open = hint.hidden;
            hint.hidden = !open;
            btn.setAttribute('aria-expanded', String(open));
        });

        document.addEventListener('click', function (event) {
            if (!hint.hidden && !wrap.contains(event.target)) {
                hint.hidden = true;
                btn.setAttribute('aria-expanded', 'false');
            }
        });

        window.addEventListener('appinstalled', function () { wrap.hidden = true; });
    })();
</script>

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