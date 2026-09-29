<aside class="sidebar p-3 d-flex flex-column">
    <div class="d-flex align-items-center mb-4 px-2">
        <a href="{{ url('/') }}" class="cp-brand cp-brand-sm" aria-label="CivicPatrol home">
            <span class="cp-brand-mark"><i class="bi bi-shield-check"></i></span>
            <span class="cp-brand-word">CIVIC<em>PATROL</em></span>
        </a>
    </div>

    <ul class="nav nav-pills flex-column mb-auto">
        <li class="nav-item">
            <a class="nav-link {{ request()->is('admin/performance') ? 'active' : '' }}"
                href="{{ url('/admin/performance') }}"
                @if(request()->is('admin/performance')) aria-current="page" @endif>
                <i class="bi bi-speedometer2 me-2" aria-hidden="true"></i> Performance
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link {{ request()->is('admin/trends') ? 'active' : '' }}"
                href="{{ url('/admin/trends') }}"
                @if(request()->is('admin/trends')) aria-current="page" @endif>
                <i class="bi bi-graph-up-arrow me-2" aria-hidden="true"></i> Trends &amp; Barangays
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link {{ request()->is('admin/reports') ? 'active' : '' }}"
                href="{{ url('/admin/reports') }}"
                @if(request()->is('admin/reports')) aria-current="page" @endif>
                <i class="bi bi-exclamation-triangle-fill me-2" aria-hidden="true"></i> Citizen Stream
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link {{ request()->is('admin/verification') ? 'active' : '' }}"
                href="{{ url('/admin/verification') }}"
                @if(request()->is('admin/verification')) aria-current="page" @endif>
                <i class="bi bi-patch-check-fill me-2" aria-hidden="true"></i> Verification Queue
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link {{ request()->is('admin/technicians') ? 'active' : '' }}"
                href="{{ url('/admin/technicians') }}"
                @if(request()->is('admin/technicians')) aria-current="page" @endif>
                <i class="bi bi-people-fill me-2" aria-hidden="true"></i> Technicians
            </a>
        </li>
    </ul>

    <div class="border-top border-secondary border-opacity-25 pt-3 mt-auto">
        <div class="d-flex align-items-center text-white px-2 mb-2">
            <i class="bi bi-person-circle fs-4 me-2 text-secondary" aria-hidden="true"></i>
            <div class="lh-1">
                <strong class="d-block small">{{ auth()->user()->name ?? 'Control Center Admin' }}</strong>
                <small class="text-secondary" style="font-size: 0.75rem;">{{ auth()->user()->email ?? 'admin@civicpatrol.gov' }}</small>
            </div>
        </div>
        {{--
            No 'logout' route exists yet (no auth scaffolding installed),
            so this sends the admin back to the login screen. Swap for a
            POST form to a real logout route once session-based auth is added.
        --}}
        <a href="{{ url('/adminlogin') }}" class="btn btn-outline-success btn-sm w-100 mt-2 fw-semibold">
            <i class="bi bi-box-arrow-right me-1" aria-hidden="true"></i> Log Out
        </a>
    </div>
</aside>