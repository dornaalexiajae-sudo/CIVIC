<nav class="navbar navbar-expand-lg navbar-dark fixed-top topbar">
    <div class="container">
        <a class="navbar-brand d-inline-flex align-items-center gap-2 fw-bold fs-4" href="{{ url('/') }}" aria-label="CivicPatrol home">
            <span class="brand-mark d-inline-flex align-items-center justify-content-center"><i class="bi bi-shield-check"></i></span>
            <span class="brand-word">CIVIC<span>PATROL</span></span>
        </a>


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

            <div class="topbar-actions d-flex align-items-center gap-3 py-3 py-lg-0">
                <a class="btn-brand" href="{{ url('/report') }}">
                    <i class="bi bi-plus-circle" aria-hidden="true"></i> Report an issue
                </a>

                <div class="dropdown ms-lg-2">
                    <button class="nav-portal-btn dropdown-toggle d-flex align-items-center"
                        type="button"
                        id="adminTechDropdown"
                        data-bs-toggle="dropdown"
                        data-bs-auto-close="true"
                        aria-expanded="false"
                        aria-haspopup="true"
                        title="Portal access for authorized admins and technicians">
                        <i class="bi bi-shield-lock me-1" aria-hidden="true"></i>
                        <span>Login</span>
                    </button>

                    <ul class="dropdown-menu dropdown-menu-end portal-menu shadow-lg mt-2"
                        aria-labelledby="adminTechDropdown">
                        <li class="portal-menu-heading">Authorized staff portals</li>
                        <li>
                            <a class="dropdown-item portal-menu-item {{ request()->is('adminlogin') ? 'active' : '' }}"
                                href="{{ url('/adminlogin') }}"
                                @if(request()->is('adminlogin')) aria-current="page" @endif>
                                <span class="portal-menu-icon" aria-hidden="true"><i class="bi bi-building"></i></span>
                                <span class="portal-menu-copy">
                                    <span class="portal-menu-title">Login as Admin</span>
                                    <small class="portal-menu-description">Municipal dispatch and management</small>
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
                                    <span class="portal-menu-title">Login as Technician</span>
                                    <small class="portal-menu-description">Field work orders and inspections</small>
                                </span>
                                <i class="bi bi-arrow-up-right portal-menu-arrow" aria-hidden="true"></i>
                            </a>
                        </li>
                        <li>
                            <div class="portal-menu-footer"><i class="bi bi-lock-fill me-1" aria-hidden="true"></i>For authorized staff only</div>
                        </li>
                    </ul>
                </div>
               
            </div>
        </div>
    </div>
</nav>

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