@extends('layouts.admin', ['active' => 'reports'])

@section('title', 'Citizen Stream')
@section('page-title', 'Incoming Citizen Hazard Stream')
@section('page-subtitle', 'Review field work proofs, dispatch crews, and clear incident reports.')

@section('header-actions')
    <button type="button" class="btn btn-outline-secondary btn-sm rounded-pill px-3 fw-semibold" onclick="location.reload()">
        <i class="bi bi-arrow-clockwise me-1"></i> Refresh
    </button>
    <button type="button" class="btn btn-brand btn-sm rounded-pill px-3 fw-semibold" data-bs-toggle="modal" data-bs-target="#newIncidentModal">
        <i class="bi bi-plus-lg me-1"></i> New Incident
    </button>
@endsection

@section('content')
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
                <tbody class="small">
                    {{-- Loop over $incidents from the controller instead of hardcoding rows --}}
                    @forelse($incidents ?? [] as $incident)
                    <tr>
                        <td class="fw-bold">{{ $incident->reference }}</td>
                        <td><span class="badge bg-light text-dark border">{{ $incident->category }}</span></td>
                        <td>{{ $incident->location }}</td>
                        <td>
                            @if($incident->assigned_unit)
                                <i class="bi bi-person-badge me-1 text-success"></i> {{ $incident->assigned_unit }}
                            @else
                                <span class="text-muted">Unassigned</span>
                            @endif
                        </td>
                        <td>
                            <span class="badge {{ $incident->status === 'In Progress' ? 'bg-success bg-opacity-10 text-success border border-success border-opacity-25' : 'bg-light text-dark border' }}">
                                {{ $incident->status }}
                            </span>
                        </td>
                        <td class="text-end">
                            <button class="btn btn-sm btn-brand rounded-pill px-3"
                                onclick="openDispatchModal('{{ $incident->reference }}', '{{ $incident->category }}', '{{ $incident->location }}', '{{ $incident->assigned_unit }}')">
                                Dispatch
                            </button>
                        </td>
                    </tr>
                    @empty
                    {{-- Static fallback rows so the page still looks right with no data wired up yet --}}
                    <tr>
                        <td class="fw-bold">#CVC-2026-901</td>
                        <td><span class="badge bg-light text-dark border">Streetlight</span></td>
                        <td>Brgy. Poblacion (Market Zone)</td>
                        <td><i class="bi bi-person-badge me-1 text-success"></i> Electrical Crew A</td>
                        <td><span class="badge bg-success bg-opacity-10 text-success border border-success border-opacity-25">In Progress</span></td>
                        <td class="text-end">
                            <button class="btn btn-sm btn-brand rounded-pill px-3" onclick="openDispatchModal('#CP-2026-901', 'Streetlight', 'Brgy. Poblacion (Market Zone)', 'Electrical Crew A')">
                                Dispatch
                            </button>
                        </td>
                    </tr>
                    <tr>
                        <td class="fw-bold">#CVC-2026-904</td>
                        <td><span class="badge bg-light text-dark border">Drainage / Flood</span></td>
                        <td>Brgy. San Francisco (Highway)</td>
                        <td><span class="text-muted">Unassigned</span></td>
                        <td><span class="badge bg-light text-dark border">Pending</span></td>
                        <td class="text-end">
                            <button class="btn btn-sm btn-brand rounded-pill px-3" onclick="openDispatchModal('#CP-2026-904', 'Drainage / Flood', 'Brgy. San Francisco (Highway)', '')">
                                Dispatch
                            </button>
                        </td>
                    </tr>
                    <tr>
                        <td class="fw-bold">#CVC-2026-908</td>
                        <td><span class="badge bg-light text-dark border">Fallen Trees</span></td>
                        <td>Brgy. Gredu (Zone 3)</td>
                        <td><i class="bi bi-person-badge me-1 text-success"></i> Forestry Response Unit</td>
                        <td><span class="badge bg-success bg-opacity-10 text-success border border-success border-opacity-25">In Progress</span></td>
                        <td class="text-end">
                            <button class="btn btn-sm btn-brand rounded-pill px-3" onclick="openDispatchModal('#CP-2026-908', 'Fallen Trees', 'Brgy. Gredu (Zone 3)', 'Forestry Response Unit')">
                                Dispatch
                            </button>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</section>
@endsection

@section('modals')
<div class="modal fade" id="dispatchModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow">
            <div class="modal-header border-0 pb-0">
                <div>
                    <span class="badge bg-dark text-white" id="dispatchTicketId">#CP-2026-000</span>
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
                    <select class="form-select fw-semibold" id="technicianSelect"></select>
                </div>
                <div class="mb-3">
                    <label for="dispatchNotes" class="form-label small text-muted fw-bold mb-1">Dispatch Instructions</label>
                    <textarea class="form-control" id="dispatchNotes" rows="3" placeholder="Add specific details or field notes..."></textarea>
                </div>
                <div class="d-flex justify-content-end gap-2 pt-2">
                    <button type="button" class="btn btn-secondary btn-sm rounded-pill px-3" data-bs-dismiss="modal">Close</button>
                    <button type="button" class="btn btn-brand btn-sm rounded-pill px-4" data-bs-dismiss="modal">Dispatch</button>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    const technicianMapping = {
        'Streetlight': ['Electrical Crew A (Available)', 'Electrical Unit 02 (On Call)'],
        'Drainage / Flood': ['Public Works Crew 2 (Available)', 'Drainage Maintenance Alpha (Available)'],
        'Road Damage': ['Road Repair Crew 1 (Available)', 'Asphalt Operations Unit (Available)'],
        'Fallen Trees': ['Forestry Response Unit (Available)', 'Parks Emergency Unit (Available)']
    };

    const defaultTechnicians = ['General Rapid Response Unit (Available)', 'Field Support Unit 1 (Available)'];

    function openDispatchModal(id, category, location, currentAssigned) {
        document.getElementById('dispatchTicketId').innerText = id;
        document.getElementById('dispatchCategory').value = category;
        document.getElementById('dispatchLocation').value = location;

        const selectEl = document.getElementById('technicianSelect');
        selectEl.innerHTML = '';

        const availableTechs = technicianMapping[category] || defaultTechnicians;
        availableTechs.forEach(tech => {
            const option = document.createElement('option');
            option.value = tech;
            option.text = tech;
            if (currentAssigned && tech.includes(currentAssigned)) option.selected = true;
            selectEl.appendChild(option);
        });

        const dispatchModal = new bootstrap.Modal(document.getElementById('dispatchModal'));
        dispatchModal.show();
    }
</script>
@endsection