@extends('auth.password.layout')

@section('title', 'Choose a new password')

@section('content')
    <div class="text-center mb-4">
        <div class="brand-icon-box mb-3">
            <i class="bi bi-key text-success fs-2"></i>
        </div>
        <h2 class="h4 fw-bold text-dark mb-1">Choose a new password</h2>
        <p class="text-muted small mb-0">At least 8 characters, with letters and numbers.</p>
    </div>

    @if ($errors->any())
        <div class="alert alert-danger small mb-4" role="alert">
            <i class="bi bi-exclamation-triangle-fill me-1"></i> {{ $errors->first() }}
            @if ($errors->has('email'))
                <a href="{{ route('password.request') }}" class="alert-link">Request a new link</a>
            @endif
        </div>
    @endif

    <form method="POST" action="{{ route('password.update') }}">
        @csrf
        <input type="hidden" name="token" value="{{ $token }}">

        <div class="mb-3">
            <label for="email" class="form-label small fw-semibold text-secondary">Email</label>
            <div class="input-group">
                <span class="input-group-text bg-light text-muted border-end-0"><i class="bi bi-envelope"></i></span>
                <input type="email" class="form-control border-start-0 @error('email') is-invalid @enderror"
                    id="email" name="email" value="{{ old('email', $email) }}" autocomplete="email" required>
            </div>
        </div>

        <div class="mb-3">
            <label for="password" class="form-label small fw-semibold text-secondary">New password</label>
            <div class="input-group">
                <span class="input-group-text bg-light text-muted border-end-0"><i class="bi bi-key"></i></span>
                <input type="password" class="form-control border-start-0 @error('password') is-invalid @enderror"
                    id="password" name="password" autocomplete="new-password" required autofocus>
            </div>
        </div>

        <div class="mb-4">
            <label for="password_confirmation" class="form-label small fw-semibold text-secondary">Confirm new password</label>
            <div class="input-group">
                <span class="input-group-text bg-light text-muted border-end-0"><i class="bi bi-key-fill"></i></span>
                <input type="password" class="form-control border-start-0" id="password_confirmation"
                    name="password_confirmation" autocomplete="new-password" required>
            </div>
        </div>

        <button type="submit" class="btn btn-green w-100 shadow-sm">
            <i class="bi bi-check2-circle me-2"></i>Change password
        </button>
    </form>
@endsection
