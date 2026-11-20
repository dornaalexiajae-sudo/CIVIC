@php $editing = $advisory->exists; @endphp
@extends('layouts.admin', ['active' => 'barangay-advisories'])

@section('title', $editing ? 'Edit advisory' : 'New advisory')
@section('page-title', $editing ? 'Edit advisory' : 'New advisory')
@section('page-subtitle', 'Posted for Brgy. ' . $barangayName . '. Residents see it on the public Advisories page.')

@section('header-actions')
<a href="{{ route('barangay.advisories.index') }}" class="btn btn-outline-secondary btn-sm rounded-pill px-3 fw-semibold">
    <i class="bi bi-arrow-left me-1" aria-hidden="true"></i> All advisories
</a>
@endsection

@section('content')
@php
    $expiresOn = old('expires_on', $advisory->expires_at?->setTimezone('Asia/Manila')->toDateString());
    $published = old('is_published', $advisory->is_published ? '1' : '0');
@endphp
<form method="POST" action="{{ $editing ? route('barangay.advisories.update', $advisory) : route('barangay.advisories.store') }}"
    class="stat-card p-4 bo-form" novalidate>
    @csrf
    @if ($editing) @method('PUT') @endif

    <div class="mb-3">
        <label for="title" class="form-label small fw-bold">Title</label>
        <input type="text" id="title" name="title" value="{{ old('title', $advisory->title) }}" maxlength="120" required
            placeholder="e.g. Water interruption on Sunday, 8 AM to 2 PM"
            @class(['form-control', 'is-invalid' => $errors->has('title')])>
        @error('title') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="mb-3">
        <label for="body" class="form-label small fw-bold">What residents need to know</label>
        <textarea id="body" name="body" rows="5" maxlength="1500" required
            placeholder="Say what, where and when. Keep it short and plain."
            @class(['form-control', 'is-invalid' => $errors->has('body')])>{{ old('body', $advisory->body) }}</textarea>
        @error('body') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="row g-3 mb-3">
        <div class="col-md-6">
            <label for="severity" class="form-label small fw-bold">How important is it?</label>
            <select id="severity" name="severity" @class(['form-select', 'is-invalid' => $errors->has('severity')])>
                @foreach (\App\Models\BarangayAdvisory::SEVERITIES as $key => $label)
                <option value="{{ $key }}" @selected(old('severity', $advisory->severity) === $key)>{{ $label }}</option>
                @endforeach
            </select>
            <div class="form-text">Urgent notices are listed first.</div>
            @error('severity') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>
        <div class="col-md-6">
            <label for="expires_on" class="form-label small fw-bold">Last day to show <span class="fw-normal text-muted">(optional)</span></label>
            <input type="date" id="expires_on" name="expires_on" value="{{ $expiresOn }}" min="{{ now('Asia/Manila')->toDateString() }}"
                @class(['form-control', 'is-invalid' => $errors->has('expires_on')])>
            <div class="form-text">It disappears after this day. Leave empty to keep it until you take it down.</div>
            @error('expires_on') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>
    </div>

    <div class="form-check mb-4">
        <input type="hidden" name="is_published" value="0">
        <input class="form-check-input" type="checkbox" id="is_published" name="is_published" value="1" @checked($published == '1')>
        <label class="form-check-label" for="is_published">Post it now. Untick to save as a draft.</label>
    </div>

    <div class="d-flex gap-2">
        <button type="submit" class="btn btn-brand btn-sm rounded-pill px-4 fw-semibold">{{ $editing ? 'Save changes' : 'Save advisory' }}</button>
        <a href="{{ route('barangay.advisories.index') }}" class="btn btn-outline-secondary btn-sm rounded-pill px-3">Cancel</a>
    </div>
</form>
@endsection
