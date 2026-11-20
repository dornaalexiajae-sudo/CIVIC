<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin') — CivicPatrol Panabo</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <link rel="stylesheet" href="{{ asset('css/civic-shared.css') }}">
    {{-- Layout rules (top bar, off-canvas sidebar, stacked tables) live in staff.css under "Staff layout shell". --}}
    @vite(['resources/css/brand.css', 'resources/css/status.css', 'resources/css/staff.css', 'resources/css/interactions.css', 'resources/js/interactions.js', 'resources/js/readable-text.js'])

    @yield('head')
    <x-pwa-head />
    <x-orion-tag />
</head>
<body class="admin-body">

    <div class="admin-topbar d-lg-none">
        <a href="{{ auth()->user()?->homeRoute() ?? url('/') }}" class="cp-brand cp-brand-sm" aria-label="CivicPatrol staff home">
            <span class="cp-brand-mark is-logo"><x-logo-mark /></span>
            <span class="cp-brand-word">Civic<em>Patrol</em></span>
        </a>
        <button class="btn btn-outline-light btn-sm" type="button" data-bs-toggle="offcanvas" data-bs-target="#adminSidebar"
            aria-controls="adminSidebar" aria-label="Open menu">
            <i class="bi bi-list fs-5" aria-hidden="true"></i>
        </button>
    </div>

    <x-sidebar />

    <div class="main-wrapper">
        @hasSection('page-title')
        <header class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h1 class="h4 fw-bold text-dark mb-0">@yield('page-title')</h1>
                <p class="text-muted small mb-0">@yield('page-subtitle')</p>
            </div>
            <div class="d-flex align-items-center gap-2 flex-wrap">
                @yield('header-actions')
            </div>
        </header>
        @endif

        {{-- Pages that show their own messages (the technician jobs page) set the own-flash section. --}}
        @unless (View::hasSection('own-flash'))
        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show small" role="alert">
                <i class="bi bi-check-circle-fill me-1" aria-hidden="true"></i> {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        @if ($errors->hasAny(['report', 'proof', 'review_note', 'account']))
            <div class="alert alert-danger alert-dismissible fade show small" role="alert">
                <i class="bi bi-exclamation-triangle-fill me-1" aria-hidden="true"></i> {{ $errors->first('report') ?: ($errors->first('proof') ?: ($errors->first('review_note') ?: $errors->first('account'))) }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        @endunless

        @yield('content')
    </div>

    @yield('modals')

    @if (auth()->user()?->isAdmin())
    <x-new-incident-modal />
    @endif

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    @yield('scripts')
</body>
</html>
