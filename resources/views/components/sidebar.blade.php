@php
    $user = auth()->user();
    // [path pattern, route, icon, label] per staff role
    $links = match ($user?->role) {
        'barangay' => [
            ['barangay', 'barangay.dashboard', 'bi-speedometer2', 'Overview'],
            ['barangay/reports*', 'barangay.reports', 'bi-exclamation-triangle-fill', 'Reports'],
            ['barangay/map', 'barangay.map', 'bi-geo-alt-fill', 'Map'],
            ['barangay/advisories*', 'barangay.advisories.index', 'bi-megaphone-fill', 'Advisories'],
            ['barangay/profile', 'barangay.profile.edit', 'bi-building', 'Barangay details'],
        ],
        'technician' => [
            ['tech', 'tech.dashboard', 'bi-speedometer2', 'Overview'],
            ['tech/jobs', 'tech.jobs', 'bi-tools', 'My jobs'],
            ['tech/calendar', 'tech.calendar', 'bi-calendar3', 'Calendar'],
            ['tech/history', 'tech.history', 'bi-clock-history', 'History'],
        ],
        default => [
            ['admin/performance', 'admin.performance', 'bi-speedometer2', 'Overview'],
            ['admin/trends', 'admin.trends', 'bi-graph-up-arrow', 'Trends'],
            ['admin/reports', 'admin.reports', 'bi-exclamation-triangle-fill', 'Reports'],
            ['admin/verification', 'admin.verification', 'bi-patch-check-fill', 'Check repairs'],
            ['admin/technicians', 'admin.technicians', 'bi-people-fill', 'Crews'],
            ['admin/accounts*', 'admin.accounts.index', 'bi-person-gear', 'Staff accounts'],
        ],
    };
    $links[] = ['account', 'account.edit', 'bi-person-circle', 'My account'];
    $logoutRoute = match ($user?->role) {
        'barangay' => 'barangay.logout',
        'technician' => 'tech.logout',
        default => 'admin.logout',
    };
@endphp
<aside class="sidebar p-3 d-flex flex-column offcanvas-lg offcanvas-start" id="adminSidebar" tabindex="-1" aria-label="Staff navigation">
    <div class="d-flex align-items-center justify-content-between mb-4 px-2">
        <a href="{{ url('/') }}" class="cp-brand cp-brand-sm" aria-label="CivicPatrol home">
            <span class="cp-brand-mark is-logo"><x-logo-mark /></span>
            <span class="cp-brand-word">Civic<em>Patrol</em></span>
        </a>
        <button type="button" class="btn-close btn-close-white d-lg-none" data-bs-dismiss="offcanvas" data-bs-target="#adminSidebar" aria-label="Close menu"></button>
    </div>

    <ul class="nav nav-pills flex-column mb-auto">
        @foreach ($links as [$path, $route, $icon, $label])
            <li class="nav-item">
                <a class="nav-link {{ request()->is($path) ? 'active' : '' }}" href="{{ route($route) }}"
                    @if (request()->is($path)) aria-current="page" @endif>
                    <i class="bi {{ $icon }} me-2" aria-hidden="true"></i> {{ $label }}
                </a>
            </li>
        @endforeach
    </ul>

    <div class="border-top border-secondary border-opacity-25 pt-3 mt-auto">
        <div class="d-flex align-items-center text-white px-2 mb-2">
            <i class="bi bi-person-circle fs-4 me-2 text-secondary" aria-hidden="true"></i>
            <div class="lh-1 text-truncate">
                <strong class="d-block small text-truncate">{{ $user?->name }}</strong>
                <small class="text-secondary text-truncate d-block" style="font-size: 0.75rem;">{{ $user?->email }}</small>
                @if ($user?->isBarangayOfficial() || $user?->unit)
                <small class="text-secondary text-truncate d-block mt-1" style="font-size: 0.75rem;">
                    {{ $user->isBarangayOfficial() ? 'Brgy. ' . $user->barangay : $user->unit }}
                </small>
                @endif
            </div>
        </div>
        <form method="POST" action="{{ route($logoutRoute) }}">
            @csrf
            <button type="submit" class="btn btn-outline-success btn-sm w-100 mt-2 fw-semibold">
                <i class="bi bi-box-arrow-right me-1" aria-hidden="true"></i> Log out
            </button>
        </form>
    </div>
</aside>
