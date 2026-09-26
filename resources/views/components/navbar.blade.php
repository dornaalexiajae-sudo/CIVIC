{{-- All navbar CSS now lives in resources/css/styles.css (imported by
     app.css). Keeping it there instead of here means every page shares
     one cached stylesheet for the navbar instead of each page getting
     its own copy re-parsed on every navigation. --}}
<nav class="navbar navbar-expand-lg navbar-dark fixed-top topbar">
    <div class="container">
        {{-- Brand --}}
        <a class="navbar-brand d-flex align-items-center text-decoration-none" href="{{ url('/') }}" aria-label="CivicPatrol home">
            <span class="brand-mark me-2 d-inline-flex align-items-center justify-content-center">
                <i class="bi bi-shield-check fs-5"></i>
            </span>
            <span class="brand-word">CIVIC<span>PATROL</span></span>
        </a>

        {{-- Mobile toggle --}}
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav"
                aria-controls="mainNav" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="mainNav">
            <ul class="navbar-nav mx-auto gap-lg-3">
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
                       href="{{ url('/map') }}" @if(request()->is('map')) aria-current="page" @endif>Hazard &amp; Repair Map</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->is('faq') ? 'active' : '' }}"
                       href="{{ url('/faq') }}" @if(request()->is('faq')) aria-current="page" @endif>FAQs</a>
                </li>
            </ul>

            <div class="d-flex align-items-center gap-3 py-3 py-lg-0">
                <a class="btn-brand" href="{{ url('/report') }}">
                    <i class="bi bi-plus-circle"></i> Report an issue
                </a>
                <a class="nav-portal-btn ms-lg-2" href="{{ url('/portal') }}" title="Portal access for Admins & Technicians only">
                    <i class="bi bi-shield-lock"></i> Admin / Tech Login
                </a>
            </div>
        </div>
    </div>
</nav>

{{-- Behavior only (no CSS): scrolled-state shadow + auto-close the mobile
     menu after tapping a link. Runs once even if included multiple times. --}}
<script>
(function () {
    if (window.__civicTopbarInit) return;
    window.__civicTopbarInit = true;

    var nav = document.querySelector('.navbar.topbar');
    if (nav) {
        var onScroll = function () { nav.classList.toggle('is-scrolled', window.scrollY > 8); };
        onScroll();
        window.addEventListener('scroll', onScroll, { passive: true });
    }

    document.addEventListener('click', function (e) {
        var link = e.target.closest('#mainNav a');
        if (!link || window.innerWidth >= 992) return;
        var collapseEl = document.getElementById('mainNav');
        if (collapseEl && collapseEl.classList.contains('show') && window.bootstrap) {
            bootstrap.Collapse.getOrCreateInstance(collapseEl).hide();
        }
    });
})();
</script>