{{-- Usage: <x-new-incident-modal />  (already included in layouts/admin.blade.php)
     Open it from any button with:
     data-bs-toggle="modal" data-bs-target="#newIncidentModal" --}}
<div class="modal fade" id="newIncidentModal" tabindex="-1" aria-labelledby="newIncidentTitle" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content border-0 shadow">
            <form method="POST" action="{{ url('/admin/incidents') }}" enctype="multipart/form-data">
                @csrf

                <div class="modal-header border-0 pb-0">
                    <div>
                        <span class="badge bg-dark">Manual Entry</span>
                        <h6 class="modal-title fw-bold text-dark mt-1" id="newIncidentTitle">Log New Incident</h6>
                        <small class="text-muted">For reports received by phone, walk-in, or spotted in the field.</small>
                    </div>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>

                <div class="modal-body p-4">
                    @if ($errors->any())
                        <div class="alert alert-danger small py-2">
                            <ul class="mb-0 ps-3">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <div class="row g-3">
                        <div class="col-md-6">
                            <label for="incCategory" class="form-label small text-muted fw-bold mb-1">Issue Category</label>
                            <select class="form-select" id="incCategory" name="category" required>
                                <option value="" disabled selected>Select category…</option>
                                <option value="Streetlight">Streetlight</option>
                                <option value="Drainage / Flood">Drainage / Flood</option>
                                <option value="Road Damage">Road Damage</option>
                                <option value="Fallen Trees">Fallen Trees</option>
                                <option value="Manmade">Manmade</option>
                                <option value="Other">Other Hazard</option>
                            </select>
                        </div>

                        <div class="col-md-6">
                            <label for="incBarangay" class="form-label small text-muted fw-bold mb-1">Barangay</label>
                            <select class="form-select" id="incBarangay" name="barangay" required>
                                <option value="" disabled selected>Select barangay…</option>
                                @foreach (['New Pandan', 'Gredu', 'San Francisco', 'Poblacion', 'J.P. Laurel', 'Kasilak'] as $brgy)
                                    <option value="{{ $brgy }}">{{ $brgy }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-md-8">
                            <label for="incLocation" class="form-label small text-muted fw-bold mb-1">Street / Landmark</label>
                            <input type="text" class="form-control" id="incLocation" name="location"
                                placeholder="e.g. Market Zone, near the highway junction" required>
                        </div>

                        <div class="col-md-4">
                            <label for="incPriority" class="form-label small text-muted fw-bold mb-1">Priority</label>
                            <select class="form-select" id="incPriority" name="priority">
                                <option value="normal" selected>Normal</option>
                                <option value="high">High</option>
                                <option value="urgent">Urgent</option>
                            </select>
                        </div>

                        <div class="col-12">
                            <label for="incDescription" class="form-label small text-muted fw-bold mb-1">Description</label>
                            <textarea class="form-control" id="incDescription" name="description" rows="3"
                                placeholder="What was reported? Include any safety concerns." required></textarea>
                        </div>

                        <div class="col-12">
                            <label for="incPhoto" class="form-label small text-muted fw-bold mb-1">Photo (optional)</label>
                            <input type="file" class="form-control" id="incPhoto" name="photo" accept="image/*">
                        </div>
                    </div>
                </div>

                <div class="modal-footer border-0 pt-0">
                    <button type="button" class="btn btn-secondary btn-sm rounded-pill px-3" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-brand btn-sm rounded-pill px-4">
                        <i class="bi bi-plus-lg me-1" aria-hidden="true"></i> Create Incident
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- Re-open the modal automatically if validation failed, so errors are visible. --}}
@if ($errors->any())
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            new bootstrap.Modal(document.getElementById('newIncidentModal')).show();
        });
    </script>
@endif