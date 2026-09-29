@extends('layouts.admin', ['active' => 'technicians'])

@section('title', 'Technicians')
@section('page-title', 'Technician & Crew Management')
@section('page-subtitle', 'View field crews and register new technician accounts for dispatch.')

@section('header-actions')
    <button type="button" class="btn btn-outline-secondary btn-sm rounded-pill px-3 fw-semibold" onclick="location.reload()">
        <i class="bi bi-arrow-clockwise me-1"></i> Refresh
    </button>
    <button type="button" class="btn btn-brand btn-sm rounded-pill px-3 fw-semibold" data-bs-toggle="modal" data-bs-target="#addTechnicianModal">
        <i class="bi bi-person-plus-fill me-1"></i> Add Technician
    </button>
@endsection

@section('content')
<div id="techAddSuccess" class="alert alert-success alert-dismissible fade show d-none small" role="alert">
    <i class="bi bi-check-circle-fill me-1" aria-hidden="true"></i> Technician account created — a temporary password was generated for the Field Portal (demo).
    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
</div>

<section id="technicians" class="mb-5">
    <h6 class="fw-bold text-muted text-uppercase small mb-3">Crew Overview</h6>

    <div class="row g-3 mb-4">
        <div class="col-6 col-xl-3">
            <div class="stat-card p-3">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <span class="text-uppercase text-muted fw-bold small">Total Crews</span>
                        <h3 class="fw-bold mb-0 mt-1 text-dark" id="statTotal">6</h3>
                    </div>
                    <div class="icon-box bg-light text-dark"><i class="bi bi-people-fill fs-5"></i></div>
                </div>
            </div>
        </div>
        <div class="col-6 col-xl-3">
            <div class="stat-card p-3">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <span class="text-uppercase text-muted fw-bold small">Available</span>
                        <h3 class="fw-bold mb-0 mt-1 text-success" id="statAvailable">3</h3>
                    </div>
                    <div class="icon-box bg-success bg-opacity-10 text-success"><i class="bi bi-check-circle fs-5"></i></div>
                </div>
            </div>
        </div>
        <div class="col-6 col-xl-3">
            <div class="stat-card p-3">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <span class="text-uppercase text-muted fw-bold small">On Job</span>
                        <h3 class="fw-bold mb-0 mt-1 text-dark" id="statOnJob">2</h3>
                    </div>
                    <div class="icon-box bg-light text-dark"><i class="bi bi-wrench-adjustable fs-5"></i></div>
                </div>
            </div>
        </div>
        <div class="col-6 col-xl-3">
            <div class="stat-card p-3">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <span class="text-uppercase text-muted fw-bold small">On Leave</span>
                        <h3 class="fw-bold mb-0 mt-1 text-dark" id="statOnLeave">1</h3>
                    </div>
                    <div class="icon-box bg-light text-dark"><i class="bi bi-person-dash fs-5"></i></div>
                </div>
            </div>
        </div>
    </div>

    <div class="stat-card p-3">
        <div class="table-responsive">
            <table class="table align-middle table-hover mb-0">
                <thead class="table-light small text-uppercase">
                    <tr>
                        <th>Technician ID</th>
                        <th>Name / Crew</th>
                        <th>Specialty</th>
                        <th>Assigned Zone</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody class="small" id="techTableBody">
                    <tr>
                        <td class="fw-bold">TECH-2026-402</td>
                        <td>Bucket Truck Unit 03</td>
                        <td><span class="badge bg-light text-dark border">Streetlight</span></td>
                        <td>Brgy. Poblacion &amp; Brgy. San Francisco</td>
                        <td><span class="badge bg-warning text-dark">On Job</span></td>
                    </tr>
                    <tr>
                        <td class="fw-bold">TECH-2026-401</td>
                        <td>J. Ramos</td>
                        <td><span class="badge bg-light text-dark border">Streetlight</span></td>
                        <td>Brgy. Poblacion</td>
                        <td><span class="badge bg-warning text-dark">On Job</span></td>
                    </tr>
                    <tr>
                        <td class="fw-bold">TECH-2026-403</td>
                        <td>M. Santos</td>
                        <td><span class="badge bg-light text-dark border">Drainage / Flood</span></td>
                        <td>Brgy. San Francisco</td>
                        <td><span class="badge bg-success">Available</span></td>
                    </tr>
                    <tr>
                        <td class="fw-bold">TECH-2026-404</td>
                        <td>Public Works Crew 2</td>
                        <td><span class="badge bg-light text-dark border">Road Damage</span></td>
                        <td>Brgy. Gredu</td>
                        <td><span class="badge bg-success">Available</span></td>
                    </tr>
                    <tr>
                        <td class="fw-bold">TECH-2026-405</td>
                        <td>Forestry Response Unit</td>
                        <td><span class="badge bg-light text-dark border">Fallen Trees</span></td>
                        <td>Brgy. New Pandan</td>
                        <td><span class="badge bg-secondary">On Leave</span></td>
                    </tr>
                    <tr>
                        <td class="fw-bold">TECH-2026-406</td>
                        <td>Drainage Maintenance Alpha</td>
                        <td><span class="badge bg-light text-dark border">Drainage / Flood</span></td>
                        <td>Brgy. Sto. Niño</td>
                        <td><span class="badge bg-success">Available</span></td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</section>
@endsection

@section('modals')
<div class="modal fade" id="addTechnicianModal" tabindex="-1" aria-labelledby="addTechnicianTitle" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content border-0 shadow">
            <form method="POST" action="#" id="addTechnicianForm">
                @csrf

                <div class="modal-header border-0 pb-0">
                    <div>
                        <span class="badge bg-dark">New Account</span>
                        <h6 class="modal-title fw-bold text-dark mt-1" id="addTechnicianTitle">Register Technician</h6>
                        <small class="text-muted">Creates a Field Portal login for a new repair crew member.</small>
                    </div>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>

                <div class="modal-body p-4">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label for="techName" class="form-label small text-muted fw-bold mb-1">Full Name / Crew Name</label>
                            <input type="text" class="form-control" id="techName" placeholder="e.g. A. Reyes or Electrical Crew B" required>
                        </div>

                        <div class="col-md-6">
                            <label for="techId" class="form-label small text-muted fw-bold mb-1">Technician ID</label>
                            <input type="text" class="form-control bg-light" id="techId" readonly>
                        </div>

                        <div class="col-md-4">
                            <label for="techSpecialty" class="form-label small text-muted fw-bold mb-1">Specialty</label>
                            <select class="form-select" id="techSpecialty" required>
                                <option value="" disabled selected>Select specialty…</option>
                                <option value="Streetlight">Streetlight</option>
                                <option value="Drainage / Flood">Drainage / Flood</option>
                                <option value="Road Damage">Road Damage</option>
                                <option value="Fallen Trees">Fallen Trees</option>
                                <option value="General Response">General Response</option>
                            </select>
                        </div>

                        <div class="col-md-4">
                            <label for="techZone" class="form-label small text-muted fw-bold mb-1">Assigned Zone</label>
                            <select class="form-select" id="techZone" required>
                                <option value="" disabled selected>Select zone…</option>
                                @foreach (['Brgy. Poblacion', 'Brgy. San Francisco', 'Brgy. New Pandan', 'Brgy. Gredu', 'Brgy. Sto. Niño', 'Brgy. J.P. Laurel', 'Brgy. Kasilak'] as $brgy)
                                    <option value="{{ $brgy }}">{{ $brgy }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-md-4">
                            <label for="techStatus" class="form-label small text-muted fw-bold mb-1">Initial Status</label>
                            <select class="form-select" id="techStatus">
                                <option value="Available" selected>Available</option>
                                <option value="On Job">On Job</option>
                                <option value="On Leave">On Leave</option>
                            </select>
                        </div>

                        <div class="col-md-6">
                            <label for="techPassword" class="form-label small text-muted fw-bold mb-1">Temporary Password</label>
                            <input type="text" class="form-control bg-light" id="techPassword" readonly>
                            <small class="text-muted" style="font-size:.72rem">Technician must change this on first login.</small>
                        </div>
                    </div>
                </div>

                <div class="modal-footer border-0 pt-0">
                    <button type="button" class="btn btn-secondary btn-sm rounded-pill px-3" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-brand btn-sm rounded-pill px-4">
                        <i class="bi bi-person-plus-fill me-1" aria-hidden="true"></i> Create Account
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        var form = document.getElementById('addTechnicianForm');
        var idInput = document.getElementById('techId');
        var pwdInput = document.getElementById('techPassword');
        var modalEl = document.getElementById('addTechnicianModal');
        var nextNum = 407; // continues after TECH-2026-406

        // Pre-fill the ID and generate a temporary password whenever the modal opens
        modalEl.addEventListener('shown.bs.modal', function () {
            idInput.value = 'TECH-2026-' + nextNum;

            // Generate a demo temporary password (8 chars, no ambiguous characters)
            var chars = 'abcdefghjkmnpqrstuvwxyz23456789';
            var pwd = '';
            for (var i = 0; i < 8; i++) {
                pwd += chars.charAt(Math.floor(Math.random() * chars.length));
            }
            pwdInput.value = pwd;
        });

        form.addEventListener('submit', function (e) {
            e.preventDefault(); // demo: never hit the server

            var name = document.getElementById('techName').value.trim();
            var spec = document.getElementById('techSpecialty').value;
            var zone = document.getElementById('techZone').value;
            var status = document.getElementById('techStatus').value;
            var id = idInput.value;

            var badgeClass = status === 'Available' ? 'bg-success'
                           : status === 'On Job' ? 'bg-warning text-dark'
                           : 'bg-secondary';

            // Build the new row and put it at the top of the table
            var tr = document.createElement('tr');
            tr.innerHTML =
                '<td class="fw-bold">' + id + '</td>' +
                '<td>' + name + '</td>' +
                '<td><span class="badge bg-light text-dark border">' + spec + '</span></td>' +
                '<td>' + zone + '</td>' +
                '<td><span class="badge ' + badgeClass + '">' + status + '</span></td>';
            document.getElementById('techTableBody').prepend(tr);

            // Update the counters
            document.getElementById('statTotal').textContent =
                parseInt(document.getElementById('statTotal').textContent) + 1;
            var statId = status === 'Available' ? 'statAvailable'
                       : status === 'On Job' ? 'statOnJob'
                       : 'statOnLeave';
            document.getElementById(statId).textContent =
                parseInt(document.getElementById(statId).textContent) + 1;

            nextNum++;

            // Close modal, reset form, show success banner
            bootstrap.Modal.getInstance(modalEl).hide();
            form.reset();
            var ok = document.getElementById('techAddSuccess');
            ok.classList.remove('d-none');
            ok.scrollIntoView({ behavior: 'smooth', block: 'center' });
        });
    });
</script>
@endsection