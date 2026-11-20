@extends('layouts.admin', ['active' => 'barangay-profile'])

@section('title', 'Barangay details')
@section('page-title', 'Barangay details')
@section('page-subtitle', 'Brgy. ' . $barangayName . ' · the contact details residents see beside your advisories.')

@section('content')
<div class="row g-4 mb-5">
    <section class="col-lg-7" aria-labelledby="bo-profile-title">
        <form method="POST" action="{{ route('barangay.profile.update') }}" class="stat-card p-4 h-100 bo-form" novalidate>
            @csrf
            @method('PUT')
            <h2 class="h6 fw-bold mb-3" id="bo-profile-title"><i class="bi bi-building me-1 text-success" aria-hidden="true"></i>Office details</h2>

            <div class="mb-3">
                <label for="captain_name" class="form-label small fw-bold">Punong Barangay <span class="fw-normal text-muted">(optional)</span></label>
                <input type="text" id="captain_name" name="captain_name" value="{{ old('captain_name', $profile->captain_name) }}" maxlength="120"
                    @class(['form-control', 'is-invalid' => $errors->has('captain_name')])>
                @error('captain_name') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <div class="row g-3 mb-3">
                <div class="col-md-6">
                    <label for="contact_phone" class="form-label small fw-bold">Office phone</label>
                    <input type="tel" id="contact_phone" name="contact_phone" value="{{ old('contact_phone', $profile->contact_phone) }}" inputmode="tel" maxlength="30"
                        placeholder="09171234567"
                        @class(['form-control', 'is-invalid' => $errors->has('contact_phone')])>
                    @error('contact_phone') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="col-md-6">
                    <label for="contact_email" class="form-label small fw-bold">Office email</label>
                    <input type="email" id="contact_email" name="contact_email" value="{{ old('contact_email', $profile->contact_email) }}" maxlength="190"
                        @class(['form-control', 'is-invalid' => $errors->has('contact_email')])>
                    @error('contact_email') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
            </div>
            <div class="mb-3">
                <label for="office_address" class="form-label small fw-bold">Barangay hall address</label>
                <input type="text" id="office_address" name="office_address" value="{{ old('office_address', $profile->office_address) }}" maxlength="255"
                    @class(['form-control', 'is-invalid' => $errors->has('office_address')])>
                @error('office_address') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <div class="mb-4">
                <label for="office_hours" class="form-label small fw-bold">Office hours</label>
                <input type="text" id="office_hours" name="office_hours" value="{{ old('office_hours', $profile->office_hours) }}" maxlength="120"
                    placeholder="Mon-Fri, 8:00 AM to 5:00 PM"
                    @class(['form-control', 'is-invalid' => $errors->has('office_hours')])>
                @error('office_hours') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <button type="submit" class="btn btn-brand btn-sm rounded-pill px-4 fw-semibold">Save details</button>
        </form>
    </section>

    <aside class="col-lg-5" aria-labelledby="bo-team-title">
        <div class="stat-card p-4 h-100">
            <h2 class="h6 fw-bold mb-3" id="bo-team-title"><i class="bi bi-people me-1 text-success" aria-hidden="true"></i>Officials on this barangay</h2>
            <ul class="list-unstyled mb-3">
                @foreach ($officials as $official)
                <li class="py-2 border-bottom">
                    <strong class="d-block small">{{ $official->name }}@if ($official->is(auth()->user())) <span class="ov-tag">You</span>@endif</strong>
                    <span class="small text-muted">{{ $official->email }}</span>
                </li>
                @endforeach
            </ul>
            <p class="small text-muted mb-2">{{ number_format($reportTotal) }} {{ Str::plural('report', $reportTotal) }} from this barangay, all time.</p>
            <p class="small text-muted mb-0">The City admin adds or removes officials. To change your own name, email or password, open <a href="{{ route('account.edit') }}">My account</a>.</p>
        </div>
    </aside>
</div>
@endsection
