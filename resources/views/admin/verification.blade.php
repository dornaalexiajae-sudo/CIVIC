@extends('layouts.admin', ['active' => 'verification'])

@section('title', 'Check repairs')
@section('page-title', 'Check finished repairs')
@section('page-subtitle', 'Look at the after-repair photo from each crew, then close the report or send the job back.')

@section('header-actions')
<a href="{{ route('admin.verification') }}" class="btn btn-outline-secondary btn-sm rounded-pill px-3 fw-semibold">
    <i class="bi bi-arrow-clockwise me-1"></i> Refresh
</a>
@endsection

@section('content')
<section id="verification" class="ov">
    <p class="ov-muted mb-0">
        <strong class="text-dark">{{ $pendingReviews }} {{ Str::plural('proof', $pendingReviews) }} waiting.</strong>
        Compare the before and after photos, then approve to resolve the report or send it back to the crew.
    </p>

    @if ($verificationQueue->isEmpty())
    <div class="ov-card ov-panel text-center py-5">
        <p class="ov-muted mb-0"><i class="bi bi-check2-circle me-1" aria-hidden="true"></i>No proofs waiting for review.</p>
    </div>
    @else
    <div class="ov-proofs">
        @foreach ($verificationQueue as $item)
        @php
            $report = $item->report;
            $afterUrl = \App\Support\PhotoStore::url($item->proof_photo_path);
            $beforeUrl = $report->photo_url;
            $title = $report->category_label . ($report->asset_tag ? ' (Pole ' . $report->asset_tag . ')' : '');
            $submitted = $item->proof_submitted_at;
        @endphp
        <article class="ov-card ov-panel">
            <header>
                <h2 class="ov-panel-title">{{ $title }}</h2>
                <span class="ov-cell-meta">
                    <span class="ov-code">{{ $report->reference_code }}</span> · {{ $report->location_label }}
                </span>
            </header>

            <div class="ov-proof-photos">
                @foreach ([['Before · resident photo', $beforeUrl], ['After · crew proof', $afterUrl]] as [$caption, $url])
                <figure>
                    @if ($url)
                    <button type="button" class="ov-proof-photo js-inspect"
                        data-reference="{{ $report->reference_code }}"
                        data-title="{{ $caption }}"
                        data-photo="{{ $url }}"
                        data-note="{{ $item->field_log }}"
                        aria-label="Inspect {{ Str::lower($caption) }}">
                        <img src="{{ $url }}" alt="" loading="lazy">
                    </button>
                    @else
                    <div class="ov-proof-empty">No photo</div>
                    @endif
                    <figcaption>{{ $caption }}</figcaption>
                </figure>
                @endforeach
            </div>

            <div>
                <span class="ov-quote-label">Crew's field log</span>
                <blockquote class="ov-quote">{{ $item->field_log }}</blockquote>
                <span class="ov-cell-meta mt-2">
                    {{ $item->unit }}@if ($item->technician) · {{ $item->technician->name }}@endif
                    @if ($submitted)
                    · {{ $submitted->isToday() ? 'Today, ' . $submitted->format('g:i A') : $submitted->format('M j, g:i A') }}
                    @endif
                </span>
            </div>

            <div class="ov-proof-foot">
                <form method="POST" action="{{ route('admin.proofs.approve', $item) }}">
                    @csrf
                    <button type="submit" class="btn ov-btn ov-btn-primary">
                        <i class="bi bi-check-circle-fill" aria-hidden="true"></i> Approve &amp; close
                    </button>
                </form>
                <form method="POST" action="{{ route('admin.proofs.reject', $item) }}" class="js-reject-form">
                    @csrf
                    <input type="hidden" name="review_note" value="">
                    <button type="submit" class="btn ov-btn ov-btn-danger">Send back</button>
                </form>
            </div>
        </article>
        @endforeach
    </div>
    @endif
</section>
@endsection

@section('modals')
<div class="modal fade" id="photoModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow">
            <div class="modal-header border-0 pb-0">
                <div>
                    <span class="badge bg-dark" id="modalIncidentId">#CP-2026-000</span>
                    <h6 class="modal-title fw-bold text-dark mt-1" id="modalIncidentTitle">Proof Photo Inspection</h6>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-3">
                <img id="modalImage" class="img-fluid rounded mb-3 border" style="max-height: 380px; width: 100%; object-fit: cover;" alt="Field Proof Photo">
                <div class="bg-light p-3 rounded border">
                    <p class="small text-dark mb-0" id="modalFieldNote">No additional notes.</p>
                </div>
            </div>
            <div class="modal-footer border-0 pt-0">
                <button type="button" class="btn btn-outline-secondary btn-sm rounded-pill px-4" data-bs-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {

        // Photo inspection modal: reads values from data-* attributes on the thumbnail
        var modalEl = document.getElementById('photoModal');
        var photoModal = new bootstrap.Modal(modalEl);

        function openPhotoModal(thumb) {
            document.getElementById('modalIncidentId').textContent = thumb.dataset.reference;
            document.getElementById('modalIncidentTitle').textContent = thumb.dataset.title;
            document.getElementById('modalImage').src = thumb.dataset.photo;
            document.getElementById('modalFieldNote').textContent = '"' + thumb.dataset.note + '"';
            photoModal.show();
        }

        document.querySelectorAll('.js-inspect').forEach(function (thumb) {
            thumb.addEventListener('click', function () {
                openPhotoModal(thumb);
            });
        });

        // Reject: ask for a reason, then submit it with the form
        document.querySelectorAll('.js-reject-form').forEach(function (form) {
            form.addEventListener('submit', function (event) {
                var note = window.prompt('What should the crew fix? (shown to the technician)');
                if (note === null || note.trim() === '') {
                    event.preventDefault();
                    return;
                }
                form.querySelector('input[name="review_note"]').value = note.trim();
            });
        });
    });
</script>
@endsection