@extends('layouts.admin', ['active' => 'account'])

@section('title', 'My account')
@section('page-title', 'My account')
@section('page-subtitle', $user->role_label . ($user->isBarangayOfficial() ? ' · Brgy. ' . $user->barangay : ($user->unit ? ' · ' . $user->unit : '')))

@section('content')
<div class="row g-4 mb-5" style="max-width: 980px;">
    <section class="col-lg-6" aria-labelledby="profile-title">
        <form method="POST" action="{{ route('account.update') }}" class="stat-card p-4 h-100" novalidate>
            @csrf
            @method('PUT')
            <h2 class="h6 fw-bold mb-3" id="profile-title"><i class="bi bi-person-vcard me-1 text-success" aria-hidden="true"></i>Your details</h2>

            <div class="mb-3">
                <label for="name" class="form-label small fw-bold">Full name</label>
                <input type="text" id="name" name="name" value="{{ old('name', $user->name) }}" maxlength="255" required autocomplete="name"
                    @class(['form-control', 'is-invalid' => $errors->has('name')])>
                @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <div class="mb-3">
                <label for="email" class="form-label small fw-bold">Email (used to sign in)</label>
                <input type="email" id="email" name="email" value="{{ old('email', $user->email) }}" maxlength="255" required autocomplete="email"
                    @class(['form-control', 'is-invalid' => $errors->has('email')])>
                @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <div class="mb-3">
                <label for="phone" class="form-label small fw-bold">Mobile number <span class="fw-normal text-muted">(optional)</span></label>
                <input type="tel" id="phone" name="phone" value="{{ old('phone', $user->phone) }}" inputmode="tel" placeholder="09171234567" autocomplete="tel"
                    @class(['form-control', 'is-invalid' => $errors->has('phone')])>
                @error('phone') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <p class="small text-muted mb-3">
                Your role and {{ $user->isBarangayOfficial() ? 'barangay' : 'crew' }} are set by the City admin.
            </p>
            <button type="submit" class="btn btn-brand rounded-pill px-4 fw-semibold">Save details</button>
        </form>
    </section>

    <section class="col-lg-6" aria-labelledby="password-title">
        <form method="POST" action="{{ route('account.password') }}" class="stat-card p-4 h-100" novalidate>
            @csrf
            @method('PUT')
            <h2 class="h6 fw-bold mb-3" id="password-title"><i class="bi bi-key me-1 text-success" aria-hidden="true"></i>Change password</h2>

            <div class="mb-3">
                <label for="current_password" class="form-label small fw-bold">Current password</label>
                <input type="password" id="current_password" name="current_password" required autocomplete="current-password"
                    @class(['form-control', 'is-invalid' => $errors->has('current_password')])>
                @error('current_password') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <div class="mb-3">
                <label for="password" class="form-label small fw-bold">New password</label>
                <input type="password" id="password" name="password" minlength="8" required autocomplete="new-password"
                    @class(['form-control', 'is-invalid' => $errors->has('password')])>
                <div class="form-text">At least 8 characters.</div>
                @error('password') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <div class="mb-3">
                <label for="password_confirmation" class="form-label small fw-bold">Type it again</label>
                <input type="password" id="password_confirmation" name="password_confirmation" minlength="8" required autocomplete="new-password" class="form-control">
            </div>
            <button type="submit" class="btn btn-outline-success rounded-pill px-4 fw-semibold">Change password</button>
        </form>
    </section>

    @if ($user->isTechnician())
    <div class="col-12">
        <a href="{{ route('tech.dashboard') }}" class="btn btn-outline-secondary rounded-pill px-4">
            <i class="bi bi-arrow-left me-1" aria-hidden="true"></i> Back to my jobs
        </a>
    </div>
    @endif
</div>
@endsection
