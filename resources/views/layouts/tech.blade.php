{{-- Technician shell: the same top bar and footer as the jobs page, for the crew's other pages (e.g. My account). --}}
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Technician') — CivicPatrol Panabo</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    @vite(['resources/css/app.css', 'resources/css/staff.css', 'resources/css/pages/tech.css'])

    @yield('head')
    <x-pwa-head />
</head>
<body class="tech-page tp d-flex flex-column min-vh-100">

    @include('tech.partials.navbar')

    <main class="container-fluid px-3 mb-5 tp-main">
        @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show small mt-3" role="status">
            <i class="bi bi-check-circle-fill me-1" aria-hidden="true"></i> {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
        @endif

        <header class="tp-head tp-page-head">
            <a href="{{ route('tech.dashboard') }}" class="tp-back"><i class="bi bi-arrow-left" aria-hidden="true"></i>Your jobs</a>
            <h1 class="tp-title">@yield('page-title')</h1>
            <p class="tp-sub">@yield('page-subtitle')</p>
        </header>

        @yield('content')
    </main>

    @include('tech.partials.footer')

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    @yield('scripts')
</body>
</html>
