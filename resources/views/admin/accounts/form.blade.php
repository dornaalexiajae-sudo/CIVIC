@extends('layouts.admin', ['active' => 'accounts'])

@php $isNew = ! $account->exists; @endphp

@section('title', $isNew ? 'New account' : 'Edit account')
@section('page-title', $isNew ? 'New staff account' : 'Edit ' . $account->name)
@section('page-subtitle', $isNew ? 'Give a City admin, barangay official or technician access to CivicPatrol.' : $account->email)

@section('header-actions')
<a href="{{ route('admin.accounts.index') }}" class="btn btn-outline-secondary btn-sm rounded-pill px-3 fw-semibold">
    <i class="bi bi-arrow-left me-1" aria-hidden="true"></i> All accounts
</a>
@endsection

@section('content')
<section class="mb-5" style="max-width: 720px;">
    <form method="POST" action="{{ $isNew ? route('admin.accounts.store') : route('admin.accounts.update', $account) }}" class="stat-card p-4" novalidate>
        @csrf
        @unless ($isNew) @method('PUT') @endunless

        <div class="row g-3">
            <div class="col-md-6">
                <label for="name" class="form-label small fw-bold">Full name</label>
                <input type="text" id="name" name="name" value="{{ old('name', $account->name) }}" maxlength="255" required
                    @class(['form-control', 'is-invalid' => $errors->has('name')]) autocomplete="name">
                @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <div class="col-md-6">
                <label for="email" class="form-label small fw-bold">Email (used to sign in)</label>
                <input type="email" id="email" name="email" value="{{ old('email', $account->email) }}" maxlength="255" required
                    @class(['form-control', 'is-invalid' => $errors->has('email')]) autocomplete="off">
                @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <div class="col-md-6">
                <label for="phone" class="form-label small fw-bold">Mobile number <span class="fw-normal text-muted">(optional)</span></label>
                <input type="tel" id="phone" name="phone" value="{{ old('phone', $account->phone) }}" inputmode="tel" placeholder="09171234567"
                    @class(['form-control', 'is-invalid' => $errors->has('phone')])>
                @error('phone') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <div class="col-md-6">
                <label for="role" class="form-label small fw-bold">Role</label>
                <select id="role" name="role" required @class(['form-select', 'is-invalid' => $errors->has('role')])>
                    @foreach ($roles as $value => $label)
                    <option value="{{ $value }}" @selected(old('role', $account->role) === $value)>{{ $label }}</option>
                    @endforeach
                </select>
                @error('role') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="col-md-6" data-role-field="technician">
                <label for="unit" class="form-label small fw-bold">Crew / unit</label>
                <select id="unit" name="unit" @class(['form-select', 'is-invalid' => $errors->has('unit')])>
                    <option value="">Choose a crew…</option>
                    @foreach ($units as $unit)
                    <option value="{{ $unit }}" @selected(old('unit', $account->unit) === $unit)>{{ $unit }}</option>
                    @endforeach
                </select>
                <div class="form-text">The technician sees jobs dispatched to this crew.</div>
                @error('unit') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="col-md-6" data-role-field="barangay">
                <label for="barangay" class="form-label small fw-bold">Barangay</label>
                <select id="barangay" name="barangay" @class(['form-select', 'is-invalid' => $errors->has('barangay')])>
                    <option value="">Choose a barangay…</option>
                    @foreach ($barangays as $barangay)
                    <option value="{{ $barangay }}" @selected(old('barangay', $account->barangay) === $barangay)>{{ $barangay }}</option>
                    @endforeach
                </select>
                <div class="form-text">The official only sees and handles reports from this barangay.</div>
                @error('barangay') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
        </div>

        <hr class="my-4">

        <h2 class="h6 fw-bold mb-1">{{ $isNew ? 'Password' : 'Reset password' }}</h2>
        <p class="small text-muted mb-3">
            {{ $isNew ? 'At least 8 characters. Hand it over in person; they can change it under My account.' : 'Leave blank to keep the current password.' }}
        </p>
        <div class="row g-3">
            <div class="col-md-6">
                <label for="password" class="form-label small fw-bold">{{ $isNew ? 'Password' : 'New password' }}</label>
                <input type="password" id="password" name="password" minlength="8" @if ($isNew) required @endif
                    @class(['form-control', 'is-invalid' => $errors->has('password')]) autocomplete="new-password">
                @error('password') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <div class="col-md-6">
                <label for="password_confirmation" class="form-label small fw-bold">Type it again</label>
                <input type="password" id="password_confirmation" name="password_confirmation" minlength="8" @if ($isNew) required @endif
                    class="form-control" autocomplete="new-password">
            </div>
        </div>

        <div class="d-flex justify-content-end gap-2 mt-4">
            <a href="{{ route('admin.accounts.index') }}" class="btn btn-outline-secondary rounded-pill px-4">Cancel</a>
            <button type="submit" class="btn btn-brand rounded-pill px-4 fw-semibold">{{ $isNew ? 'Create account' : 'Save changes' }}</button>
        </div>
    </form>
</section>
@endsection

@section('scripts')
<script>
    // Show only the field that matches the role: crew for technicians, barangay for officials.
    (function () {
        const role = document.getElementById('role');
        const sync = () => document.querySelectorAll('[data-role-field]').forEach(el => {
            const on = el.dataset.roleField === role.value;
            el.hidden = !on;
            el.querySelector('select').required = on;
        });
        role.addEventListener('change', sync);
        sync();
    })();
</script>
@endsection
