@extends('layouts.admin', ['active' => 'verification'])

@section('title', 'Verification Queue')
@section('page-title', 'Photo Proof Verification Queue')
@section('page-subtitle', 'Review submitted field work photos to mark incidents as resolved.')

@section('header-actions')
<a href="{{ route('admin.verification') }}" class="btn btn-outline-secondary btn-sm rounded-pill px-3 fw-semibold">
    <i class="bi bi-arrow-clockwise me-1"></i> Refresh
</a>
@endsection

@section('content')
<section id="verification" class="mb-5">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <div>
            <h5 class="fw-bold text-dark mb-0 d-flex align-items-center gap-2">
                <i class="bi bi-camera-fill text-success"></i> Photo Proof Verification Queue
            </h5>
            <small class="text-muted">High Priority — Review submitted field work photos to mark incidents as resolved.</small>
        </div>
        <span class="badge bg-danger rounded-pill px-3 py-2 fw-semibold">
            <i class="bi bi-clock-history me-1"></i> {{ $pendingReviews ?? 0 }} Pending Reviews
        </span>
    </div>

    <div class="row g-3">
        @forelse ($verificationQueue ?? [] as $item)
        <div class="col-lg-6">
            <div class="verification-card p-3">

                <div class="d-flex justify-content-between align-items-start mb-2">
                    <div>
                        <div class="d-flex align-items-center gap-2 mb-1">
                            <span class="badge bg-dark">{{ $item->reference }}</span>
                            <span class="badge badge-green-subtle"><i class="bi bi-hourglass-split me-1"></i>Review Needed</span>
                        </div>
                        <h6 class="fw-bold text-dark mb-1">{{ $item->title }}</h6>
                        <small class="text-muted"><i class="bi bi-geo-alt-fill text-danger me-1"></i>{{ $item->location }}</small>
                    </div>
                </div>

                <hr class="my-2 border-secondary opacity-25">

                <div class="d-flex gap-3 align-items-center my-3">
                    <div class="thumb-container"
                         data-reference="{{ $item->reference }}"
                         data-title="{{ $item->title }}"
                         data-photo="{{ $item->photo_url }}"
                         data-note="{{ $item->field_note }}">
                        <img src="{{ $item->photo_url }}" alt="Proof Photo">
                        <div class="thumb-overlay">
                            <span class="small fw-semibold"><i class="bi bi-arrows-angle-expand me-1"></i>Inspect</span>
                        </div>
                    </div>

                    <div class="flex-grow-1">
                        <span class="d-block text-uppercase text-muted fw-bold mb-1" style="font-size: 0.725rem; letter-spacing: 0.5px;">Technician Field Log</span>
                        <div class="p-2 rounded bg-light border mb-2 text-dark" style="font-size: 0.875rem;">"{{ $item->field_note }}"</div>
                        <div class="d-flex align-items-center gap-2">
                            <span class="badge badge-dark-subtle"><i class="bi bi-person-badge text-success me-1"></i>{{ $item->technician }}</span>
                            <span class="badge badge-dark-subtle"><i class="bi bi-clock me-1"></i>{{ $item->submitted_at }}</span>
                        </div>
                    </div>
                </div>

                <div class="row g-2 pt-1">
                    <div class="col-9">
                        <form method="POST" action="{{ route('admin.proofs.approve', $item->id) }}">
                            @csrf
                            <button type="submit" class="btn btn-brand btn-sm w-100 py-2">
                                <i class="bi bi-check-circle-fill me-1"></i> Approve Photo &amp; Close Ticket
                            </button>
                        </form>
                    </div>
                    <div class="col-3">
                        <form method="POST" action="{{ route('admin.proofs.reject', $item->id) }}" class="js-reject-form">
                            @csrf
                            <input type="hidden" name="review_note" value="">
                            <button type="submit" class="btn btn-outline-danger btn-sm w-100 py-2">
                                <i class="bi bi-x-circle me-1"></i> Reject
                            </button>
                        </form>
                    </div>
                </div>

            </div>
        </div>
        @empty
        <div class="col-12">
            <div class="text-center text-muted py-5">
                <i class="bi bi-check2-circle fs-1 text-success d-block mb-2"></i>
                No proofs waiting for review.
            </div>
        </div>
        @endforelse
    </div>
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
                <img id="modalImage" src="" class="img-fluid rounded mb-3 border" style="max-height: 380px; width: 100%; object-fit: cover;" alt="Field Proof Photo">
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

        document.querySelectorAll('.thumb-container').forEach(function (thumb) {
            thumb.tabIndex = 0;
            thumb.setAttribute('role', 'button');
            thumb.setAttribute('aria-label', 'Inspect field proof photo');
            thumb.addEventListener('click', function () {
                openPhotoModal(thumb);
            });
            thumb.addEventListener('keydown', function (event) {
                if (event.key === 'Enter' || event.key === ' ') {
                    event.preventDefault();
                    openPhotoModal(thumb);
                }
            });
        });

        // Reject: ask for a reason, then submit it with the form
        document.querySelectorAll('.js-reject-form').forEach(function (form) {
            form.addEventListener('submit', function (event) {
                var note = window.prompt('Reason for rejection (shown to the technician):');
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