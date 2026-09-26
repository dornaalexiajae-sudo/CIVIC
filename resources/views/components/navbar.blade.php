
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark fixed-top topbar" style="background-color: #0d2319;">
    <div class="container">
        {{-- Brand Logo / Name --}}
        <a class="navbar-brand d-flex align-items-center me-4 text-white fw-bold text-decoration-none" href="{{ url('/') }}" aria-label="CivicPatrol home">
            <span class="brand-mark rounded-3 me-2 d-inline-flex align-items-center justify-content-center" style="background-color: #a3e635; color: #0d2319; width: 38px; height: 38px;">
                <i class="bi bi-shield-check fs-5"></i>
            </span>
            <span class="brand-word tracking-wide" style="font-size: 1.25rem;">
                CIVIC<span style="color: #a3e635;">PATROL</span>
            </span>
        </a>

        {{-- Mobile Toggle Button --}}
        <button class="navbar-toggler border-0 shadow-none" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav" aria-controls="mainNav" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>

        {{-- Nav Links & Action Buttons --}}
        <div class="collapse navbar-collapse" id="mainNav">
            {{-- Center Navigation Items --}}
            <ul class="navbar-nav mx-auto gap-lg-3">
                <li class="nav-item">
                    <a class="nav-link fw-semibold {{ request()->is('home') || request()->is('/') ? 'active text-white' : 'text-white-50' }}" href="{{ url('/home') }}">
                        Home
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link fw-semibold {{ request()->is('about') ? 'active text-white' : 'text-white-50' }}" href="{{ url('/about') }}">
                        About
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link fw-semibold {{ request()->is('map') ? 'active text-white' : 'text-white-50' }}" href="{{ url('/map') }}">
                        Hazard &amp; Repair Map
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link fw-semibold {{ request()->is('faq') ? 'active text-white' : 'text-white-50' }}" href="{{ url('/faq') }}">
                        FAQs
                    </a>
                </li>
            </ul>

            {{-- Right Buttons (Report an Issue + Login) --}}
            <div class="d-flex align-items-center gap-3 py-3 py-lg-0">
                <a class="btn rounded-4 fw-bold px-3 py-2 d-inline-flex align-items-center text-dark text-decoration-none" style="background-color: #a3e635; font-size: 0.95rem;" href="{{ url('/report') }}">
                    <i class="bi bi-plus-circle me-2"></i> Report an issue
                </a>
                <a class="nav-link text-white d-inline-flex align-items-center fw-semibold ms-2 px-3 py-2 nav-portal-btn" href="{{ url('/portal') }}" title="Portal access for Admins & Technicians only">
                    <i class="bi bi-shield-lock me-1"></i> Admin / Tech Login
                </a>
            </div>
        </div>
    </div>
</nav>
</body>
</html>

