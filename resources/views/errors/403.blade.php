@php
    $isTech = request()->is('tech*');
    $isResident = request()->is('my-reports*');
    $portal = $isTech ? 'technician' : ($isResident ? 'resident' : 'admin');
    $loginUrl = $isTech ? route('techlogin') : ($isResident ? route('resident.login') : route('adminlogin'));
    $user = auth()->user();
@endphp
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>No access — CivicPatrol Panabo</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
</head>
<body class="bg-light d-flex align-items-center min-vh-100">
    <main class="container" style="max-width: 460px;">
        <div class="card border-0 shadow-sm">
            <div class="card-body p-4 text-center">
                <i class="bi bi-shield-lock fs-1 text-secondary" aria-hidden="true"></i>
                <h1 class="h4 mt-2">This page is for {{ $portal }} accounts</h1>
                <p class="text-secondary mb-4">
                    @if ($user)
                        You are signed in as a different type of account ({{ $user->role }}).
                        Sign in with a {{ $portal }} account to open this page.
                    @else
                        Please sign in with a {{ $portal }} account to open this page.
                    @endif
                </p>
                <a href="{{ $loginUrl }}" class="btn btn-primary w-100 py-2 mb-2">
                    Sign in as {{ $portal }}
                </a>
                <a href="{{ route('home') }}" class="btn btn-outline-secondary w-100 py-2">
                    Back to home
                </a>
            </div>
        </div>
    </main>
</body>
</html>
