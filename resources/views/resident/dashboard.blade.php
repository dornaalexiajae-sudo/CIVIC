<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My reports — CivicPatrol Panabo</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    @vite(['resources/css/app.css', 'resources/js/app.js', 'resources/js/components.js'])

    @vite('resources/css/pages/resident.css')
    <x-pwa-head />
    <x-orion-tag />
</head>

<body>
    <x-navbar />

    @php
        $icons = [
            'streetlight' => 'bi-lightbulb',
            'drainage' => 'bi-water',
            'road' => 'bi-cone-striped',
            'tree' => 'bi-tree',
            'calamity' => 'bi-cloud-lightning-rain',
            'other' => 'bi-exclamation-triangle',
        ];
        $tabs = [
            'all' => 'All',
            'open' => 'In progress',
            'fixed' => 'Fixed',
            'rejected' => 'Not accepted',
        ];
    @endphp

    <x-page-hero id="residentTitle">
        <x-slot:title>Hello, <span>{{ \Illuminate\Support\Str::of($user->name)->before(' ') }}</span></x-slot:title>
        <x-slot:lead>Every report you send while signed in shows up here with its latest status.</x-slot:lead>
        <div class="rd-hero-actions">
            <a href="{{ route('reports.create') }}" class="btn-brand">
                <i class="bi bi-geo-alt-fill" aria-hidden="true"></i> Report a hazard
            </a>
            <form method="POST" action="{{ route('resident.logout') }}" class="d-inline">
                @csrf
                <button type="submit" class="rd-signout"><i class="bi bi-box-arrow-right me-1" aria-hidden="true"></i> Sign out</button>
            </form>
        </div>
    </x-page-hero>

    <main class="p-main rd-main">
        <div class="container">

            @if (session('status'))
                <div class="alert alert-success small" role="status">{{ session('status') }}</div>
            @endif

            {{-- Summary --}}
            <section class="rd-stats" aria-label="Summary of your reports">
                <div class="rd-stat"><span class="rd-stat-num">{{ $stats['all'] }}</span><span class="rd-stat-label">Reports sent</span></div>
                <div class="rd-stat"><span class="rd-stat-num">{{ $stats['open'] }}</span><span class="rd-stat-label">Being handled</span></div>
                <div class="rd-stat is-good"><span class="rd-stat-num">{{ $stats['fixed'] }}</span><span class="rd-stat-label">Fixed</span></div>
                <div class="rd-stat"><span class="rd-stat-num">{{ $stats['rejected'] }}</span><span class="rd-stat-label">Not accepted</span></div>
            </section>

            <section class="rd-card" aria-labelledby="rdListTitle">
                <div class="rd-card-head">
                    <h2 id="rdListTitle" class="rd-card-title">My reports</h2>
                    <nav class="rd-tabs" aria-label="Filter reports">
                        @foreach ($tabs as $key => $label)
                            <a href="{{ route('resident.dashboard', $key === 'all' ? [] : ['filter' => $key]) }}"
                                class="rd-tab {{ $filter === $key ? 'is-active' : '' }}"
                                @if ($filter === $key) aria-current="page" @endif>
                                {{ $label }} <span class="rd-tab-count">{{ $stats[$key] }}</span>
                            </a>
                        @endforeach
                    </nav>
                </div>

                @forelse ($reports as $report)
                    <article class="rd-row">
                        <span class="rd-ico" aria-hidden="true"><i class="bi {{ $icons[$report->category] ?? 'bi-exclamation-triangle' }}"></i></span>
                        <div class="rd-row-body">
                            <div class="rd-row-top">
                                <strong class="rd-row-title">{{ $report->category_label }}</strong>
                                <span class="st-tag st-{{ $report->status }}">{{ $labels[$report->status] ?? $report->public_status_label }}</span>
                                @if ($report->priority === 'urgent')
                                    <span class="rd-urgent"><i class="bi bi-lightning-charge-fill" aria-hidden="true"></i> Urgent</span>
                                @endif
                            </div>
                            <p class="rd-row-desc">{{ \Illuminate\Support\Str::limit($report->description, 140) }}</p>
                            <p class="rd-row-meta">
                                <span><i class="bi bi-geo-alt" aria-hidden="true"></i> {{ $report->location_label }}</span>
                                <span><i class="bi bi-calendar3" aria-hidden="true"></i>
                                    <time datetime="{{ $report->created_at->toIso8601String() }}">{{ $report->created_at->format('M j, Y · g:i A') }}</time></span>
                                <span><i class="bi bi-ticket-perforated" aria-hidden="true"></i> <code>{{ $report->reference_code }}</code></span>
                            </p>
                            @if ($report->status === 'rejected' && $report->rejection_reason)
                                <p class="rd-row-reason"><strong>Reason:</strong> {{ $report->rejection_reason }}</p>
                            @endif
                        </div>
                        <a href="{{ route('track.page', ['code' => $report->reference_code]) }}" class="rd-row-link">
                            Track <i class="bi bi-arrow-right" aria-hidden="true"></i>
                        </a>
                    </article>
                @empty
                    <div class="rd-empty">
                        <i class="bi bi-inbox" aria-hidden="true"></i>
                        @if ($filter === 'all')
                            <p class="mb-1 fw-semibold">You haven't sent any reports yet.</p>
                            <p class="text-muted small mb-3">Spotted a broken streetlight, pothole or clogged drain? Let the City know.</p>
                            <a href="{{ route('reports.create') }}" class="btn btn-green btn-sm">Send your first report</a>
                        @else
                            <p class="mb-0 text-muted">No reports in this list.</p>
                        @endif
                    </div>
                @endforelse

                @if ($reports->hasPages())
                    <div class="rd-pager">{{ $reports->links('pagination::bootstrap-5') }}</div>
                @endif
            </section>

            <section class="rd-card rd-profile" aria-labelledby="rdProfileTitle">
                <div class="rd-card-head mb-0">
                    <h2 id="rdProfileTitle" class="rd-card-title">My details</h2>
                    <a href="{{ route('resident.account') }}" class="rd-row-link">
                        <i class="bi bi-pencil me-1" aria-hidden="true"></i>Edit details or password
                    </a>
                </div>
                <dl class="rd-profile-list">
                    <div><dt>Name</dt><dd>{{ $user->name }}</dd></div>
                    <div><dt>Email</dt><dd>{{ $user->email }}</dd></div>
                    <div><dt>Mobile</dt><dd>{{ $user->phone ?: 'Not set' }}</dd></div>
                </dl>
                <p class="small text-muted mb-0">These are filled in automatically when you send a report. They are never shown on the public map.</p>
            </section>
        </div>
    </main>

    <x-footer />
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>
