{{-- Technician top bar: shared by the jobs page and layouts.tech. --}}
<nav class="navbar navbar-dark bg-theme-black fixed-top border-bottom border-dark-subtle py-2">
    <div class="container-fluid px-3">
        <a class="cp-brand" href="{{ url('/') }}" aria-label="CivicPatrol home">
            <span class="cp-brand-mark"><i class="bi bi-shield-check"></i></span>
            <span class="cp-brand-word">Civic<em>Patrol</em></span>
        </a>

        <div class="d-flex align-items-center gap-2">
            <span class="text-white-50 small fw-semibold d-none d-sm-inline">{{ auth()->user()->unit ?? auth()->user()->name }}</span>
            <a href="{{ route('tech.dashboard') }}#schedule" class="btn btn-sm btn-outline-light py-0 px-2" title="Job calendar" aria-label="Job calendar">
                <i class="bi bi-calendar3"></i>
            </a>
            <a href="{{ route('account.edit') }}" class="btn btn-sm btn-outline-light py-0 px-2" title="My account" aria-label="My account">
                <i class="bi bi-person-circle"></i>
            </a>
            <form method="POST" action="{{ route('tech.logout') }}" class="d-inline">
                @csrf
                <button type="submit" class="btn btn-sm btn-outline-light ms-1 py-0 px-2" title="Logout" aria-label="Logout">
                    <i class="bi bi-box-arrow-right"></i>
                </button>
            </form>
        </div>
    </div>
</nav>
