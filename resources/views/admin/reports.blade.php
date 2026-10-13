@extends('layouts.admin', ['active' => 'reports'])

@section('title', 'Citizen Stream')
@section('page-title', 'Incoming Citizen Hazard Stream')
@section('page-subtitle', 'Review citizen reports, verify them, and dispatch crews.')

@section('header-actions')
<a href="{{ route('admin.reports') }}" class="btn btn-outline-secondary btn-sm rounded-pill px-3 fw-semibold">
    <i class="bi bi-arrow-clockwise me-1"></i> Refresh
</a>
<button type="button" class="btn btn-brand btn-sm rounded-pill px-3 fw-semibold" data-bs-toggle="modal" data-bs-target="#newIncidentModal">
    <i class="bi bi-plus-lg me-1"></i> New Incident
</button>
@endsection

@section('content')

@if ($errors->any())
<div class="alert alert-danger alert-dismissible fade show small" role="alert">
    <i class="bi bi-exclamation-triangle-fill me-1" aria-hidden="true"></i>
    {{ $errors->first() }}
    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
</div>
@endif

<section id="reports" class="mb-5">
    <div class="stat-card p-3">
        <div class="table-responsive">
            <table class="table align-middle table-hover mb-0">
                <thead class="table-light small text-uppercase">
                    <tr>
                        <th>Incident ID</th>
                        <th>Category Field</th>
                        <th>Location</th>
                        <th>Assigned Unit</th>
                        <th>Status</th>
                        <th class="text-end">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($reports as $report)
                    <tr>
                        <td class="fw-bold">#{{ $report->reference_code }}</td>
                        <td><span class="badge bg-light text-dark border">{{ $report->category_label }}</span></td>
                        <td>{{ $report->location_label }}</td>
                        <td>
                            @if ($report->assigned_unit)
                            <i class="bi bi-person-badge text-success me-1"></i>{{ $report->assigned_unit }}
                            @else
                            <span class="text-muted">Unassigned</span>
                            @endif
                        </td>
                        <td><span class="badge {{ $report->status_class }}">{{ $report->status_label }}</span></td>
                        <td class="text-end">
                            @if ($report->status === 'pending')
                            <button type="button" class="btn btn-outline-secondary btn-sm rounded-pill px-3"
                                data-bs-toggle="modal" data-bs-target="#review-{{ $report->id }}">
                                Review
                            </button>
                            @elseif ($report->status === 'verified')
                            <button type="button" class="btn btn-success btn-sm rounded-pill px-3 dispatch-btn"
                                data-id="{{ $report->id }}"
                                data-ref="{{ $report->reference_code }}"
                                data-category="{{ $report->category }}"
                                data-category-label="{{ $report->category_label }}"
                                data-location="{{ $report->location_label }}"
                                data-bs-toggle="modal" data-bs-target="#dispatchModal">
                                Dispatch
                            </button>
                            @elseif ($report->status === 'rejected' && $report->admin_notes)
                            <span class="small text-muted" title="{{ $report->admin_notes }}">
                                <i class="bi bi-info-circle"></i> Reason
                            </span>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="text-center text-muted py-5">No reports yet.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-3">
            {{ $reports->links('pagination::bootstrap-5') }}
        </div>
    </div>
</section>
@endsection

@section('modals')

{{-- ============ Review modals (one per pending report) ============ --}}
@foreach ($reports->where('status', 'pending') as $report)
<div class="modal fade" id="review-{{ $report->id }}" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content border-0 shadow">
            <div class="modal-header">
                <div>
                    <span class="badge bg-dark text-white">#{{ $report->reference_code }}</span>
                    <h6 class="modal-title fw-bold text-dark mt-1">{{ $report->category_label }}</h6>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <div class="modal-body row g-3">
                <div class="col-md-5">
                    <a href="{{ asset('storage/' . $report->photo_path) }}" target="_blank" rel="noopener">
                        <img src="{{ asset('storage/' . $report->photo_path) }}"
                            class="img-fluid rounded border" alt="Citizen report photo"
                            onerror="this.replaceWith(Object.assign(document.createElement('div'),{className:'text-muted small p-4 text-center border rounded',textContent:'Photo not available'}))">
                    </a>
                </div>
                <div class="col-md-7">
                    <div class="small text-muted mb-2">
                        {{ $report->location_label }} · {{ $report->created_at->diffForHumans() }}
                    </div>
                    <p class="mb-2">{{ $report->description }}</p>

                    @if ($report->landmark)
                    <div class="small"><strong>Landmark:</strong> {{ $report->landmark }}</div>
                    @endif
                    @if ($report->asset_tag)
                    <div class="small"><strong>Pole / Asset ID:</strong> {{ $report->asset_tag }}</div>
                    @endif

                    <div class="small mb-2">
                        <strong>Reporter:</strong>
                        {{ $report->reporter_name ?? 'Anonymous' }}
                        @if ($report->reporter_phone) · {{ $report->reporter_phone }} @endif
                    </div>

                    <a class="small" target="_blank" rel="noopener"
                        href="https://www.google.com/maps?q={{ $report->latitude }},{{ $report->longitude }}">
                        <i class="bi bi-geo-alt"></i> View pin on map
                    </a>
                </div>
            </div>

            <div class="modal-footer d-flex justify-content-between align-items-start">
                <form method="POST" action="{{ route('admin.reports.reject', $report) }}" class="d-flex gap-2 flex-grow-1 me-3">
                    @csrf
                    <input type="text" name="note" class="form-control form-control-sm"
                        placeholder="Reason for rejecting" maxlength="500" required>
                    <button type="submit" class="btn btn-outline-danger btn-sm text-nowrap">Reject</button>
                </form>
                <form method="POST" action="{{ route('admin.reports.verify', $report) }}">
                    @csrf
                    <button type="submit" class="btn btn-success btn-sm px-3">
                        <i class="bi bi-check-circle me-1"></i> Verify as valid
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
@endforeach

{{-- ============ Dispatch modal (single, filled by JS) ============ --}}
<div class="modal fade" id="dispatchModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <form method="POST" id="dispatchForm" action="#" class="modal-content border-0 shadow"
            data-url-template="{{ route('admin.reports.dispatch', ['report' => '__ID__']) }}"
            data-units="{{ json_encode($units) }}">
            @csrf
            <div class="modal-header border-0 pb-0">
                <div>
                    <span class="badge bg-dark text-white" id="dispatchTicketId">#</span>
                    <h6 class="modal-title fw-bold text-dark mt-1">Dispatch Technician</h6>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-4">
                <div class="mb-3">
                    <label class="form-label small text-muted fw-bold mb-1">Issue Category Field</label>
                    <input type="text" class="form-control bg-light" id="dispatchCategory" readonly>
                </div>
                <div class="mb-3">
                    <label class="form-label small text-muted fw-bold mb-1">Incident Location</label>
                    <input type="text" class="form-control bg-light" id="dispatchLocation" readonly>
                </div>
                <div class="mb-3">
                    <label for="technicianSelect" class="form-label small text-muted fw-bold mb-1">Available Technician Teams</label>
                    <select class="form-select fw-semibold" id="technicianSelect" name="assigned_unit" required></select>
                </div>
                <div class="mb-3">
                    <label for="dispatchNotes" class="form-label small text-muted fw-bold mb-1">Dispatch Instructions</label>
                    <textarea class="form-control" id="dispatchNotes" name="note" rows="3" maxlength="500"
                        placeholder="Add specific details or field notes..."></textarea>
                </div>
                <div class="d-flex justify-content-end gap-2 pt-2">
                    <button type="button" class="btn btn-secondary btn-sm rounded-pill px-3" data-bs-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-brand btn-sm rounded-pill px-4">Dispatch</button>
                </div>
            </div>
        </form>
    </div>
</div>
@endsection

@section('scripts')
<script>
    const dispatchForm = document.getElementById('dispatchForm');
    const allUnits = JSON.parse(dispatchForm.dataset.units);
    const dispatchUrlTemplate = dispatchForm.dataset.urlTemplate;

    // Suggested crews per category key (names must exist in Report::UNITS)
    const suggestedUnits = {
        streetlight: ['Electrical Crew A', 'Electrical Crew B'],
        drainage: ['Drainage & Flood Unit'],
        road: ['Road Repair Team'],
        tree: ['Forestry Response Unit'],
        calamity: ['Drainage & Flood Unit', 'Forestry Response Unit'],
        other: [],
    };

    function fillUnitSelect(categoryKey) {
        const select = document.getElementById('technicianSelect');
        select.innerHTML = '';

        const suggested = (suggestedUnits[categoryKey] || []).filter(u => allUnits.includes(u));
        const others = allUnits.filter(u => !suggested.includes(u));

        const addOption = (parent, unit) => {
            const opt = document.createElement('option');
            opt.value = unit;
            opt.textContent = unit;
            parent.appendChild(opt);
        };

        if (suggested.length) {
            const group = document.createElement('optgroup');
            group.label = 'Recommended for this issue';
            suggested.forEach(u => addOption(group, u));
            select.appendChild(group);
        }

        if (others.length) {
            const group = document.createElement('optgroup');
            group.label = suggested.length ? 'Other units' : 'All units';
            others.forEach(u => addOption(group, u));
            select.appendChild(group);
        }
    }

    document.querySelectorAll('.dispatch-btn').forEach(btn => {
        btn.addEventListener('click', () => {
            document.getElementById('dispatchForm').action = dispatchUrlTemplate.replace('__ID__', btn.dataset.id);
            document.getElementById('dispatchTicketId').textContent = '#' + btn.dataset.ref;
            document.getElementById('dispatchCategory').value = btn.dataset.categoryLabel;
            document.getElementById('dispatchLocation').value = btn.dataset.location;
            document.getElementById('dispatchNotes').value = '';
            fillUnitSelect(btn.dataset.category);
        });
    });
</script>
@endsection