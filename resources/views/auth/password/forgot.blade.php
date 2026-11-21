@extends('auth.password.layout')

@section('title', 'Forgot password')

@section('content')
    <div class="text-center mb-4">
        <div class="brand-icon-box mb-3">
            <i class="bi bi-envelope-at text-success fs-2"></i>
        </div>
        <h2 class="h4 fw-bold text-dark mb-1">Forgot your password?</h2>
        <p class="text-muted small mb-0">Enter your account email and we'll send you a reset link.</p>
    </div>

    @if (session('status'))
        <div class="alert alert-success small" role="status">
            <i class="bi bi-check-circle-fill me-1"></i> {{ session('status') }}
        </div>
    @endif

    @if ($errors->any())
        <div class="alert alert-danger small mb-4" role="alert">
            <i class="bi bi-exclamation-triangle-fill me-1"></i> {{ $errors->first() }}
        </div>
    @endif

    <form method="POST" action="{{ route('password.email') }}">
        @csrf

        <div class="mb-4">
            <label for="email" class="form-label small fw-semibold text-secondary">Email</label>
            <div class="input-group">
                <span class="input-group-text bg-light text-muted border-end-0"><i class="bi bi-envelope"></i></span>
                <input type="email" class="form-control border-start-0 @error('email') is-invalid @enderror"
                    id="email" name="email" value="{{ old('email') }}" placeholder="you@example.com"
                    autocomplete="email" required autofocus>
            </div>
        </div>

        <button type="submit" class="btn btn-green w-100 mb-3 shadow-sm">
            <i class="bi bi-send me-2"></i>Send reset link
        </button>
    </form>

    <p class="text-center small text-secondary mb-0">
        Remembered it? Sign in as
        <a href="{{ route('resident.login') }}" class="text-success fw-semibold">resident</a>,
        <a href="{{ route('techlogin') }}" class="text-success fw-semibold">technician</a> or
        <a href="{{ route('adminlogin') }}" class="text-success fw-semibold">staff</a>.
    </p>
@endsection
