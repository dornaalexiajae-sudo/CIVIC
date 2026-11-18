{{-- Usage: <x-new-incident-modal />  (already included in layouts/admin.blade.php)
     Open it from any button with:
     data-bs-toggle="modal" data-bs-target="#newIncidentModal"
     Errors use the "incident" error bag (StoreIncidentRequest). --}}
@php
    $incidentErrors = $errors->getBag('incident');
    $panaboCenter = [7.3075, 125.6840];
@endphp
<div class="modal fade" id="newIncidentModal" tabindex="-1" aria-labelledby="newIncidentTitle" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable modal-lg">
        <div class="modal-content border-0 shadow">
            <form method="POST" action="{{ route('admin.incidents.store') }}" enctype="multipart/form-data" class="d-flex flex-column h-100 overflow-hidden">
                @csrf

                <div class="modal-header border-0 pb-0">
                    <div>
                        <span class="badge bg-dark">Logged by staff</span>
                        <h6 class="modal-title fw-bold text-dark mt-1" id="newIncidentTitle">Log a report</h6>
                        <small class="text-muted">For reports received by phone, walk-in, or spotted in the field. It is saved as verified, ready to dispatch.</small>
                    </div>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>

                <div class="modal-body p-4 overflow-auto">
                    @if ($incidentErrors->any())
                        <div class="alert alert-danger small py-2" role="alert">
                            <ul class="mb-0 ps-3">
                                @foreach ($incidentErrors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <div class="row g-3">
                        <div class="col-md-6">
                            <label for="incCategory" class="form-label small text-muted fw-bold mb-1">Issue category</label>
                            <select class="form-select" id="incCategory" name="category" required>
                                <option value="" disabled @selected(! old('category'))>Select category…</option>
                                @foreach (\App\Models\Report::CATEGORIES as $key => $label)
                                    <option value="{{ $key }}" @selected(old('category') === $key)>{{ $label }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-md-6">
                            <label for="incBarangay" class="form-label small text-muted fw-bold mb-1">Barangay</label>
                            <select class="form-select" id="incBarangay" name="barangay" required>
                                <option value="" disabled @selected(! old('barangay'))>Select barangay…</option>
                                @foreach (config('barangays') as $brgy)
                                    <option value="{{ $brgy }}" @selected(old('barangay') === $brgy)>{{ $brgy }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-md-8">
                            <label for="incLocation" class="form-label small text-muted fw-bold mb-1">Street / landmark <span class="fw-normal">(optional)</span></label>
                            <input type="text" class="form-control" id="incLocation" name="location_details" maxlength="255"
                                value="{{ old('location_details') }}" placeholder="e.g. Market Zone, near the highway junction">
                        </div>

                        <div class="col-md-4">
                            <label for="incPriority" class="form-label small text-muted fw-bold mb-1">Priority</label>
                            <select class="form-select" id="incPriority" name="priority">
                                @foreach (['normal' => 'Normal', 'high' => 'High', 'urgent' => 'Urgent'] as $value => $label)
                                    <option value="{{ $value }}" @selected(old('priority', 'normal') === $value)>{{ $label }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-12">
                            <span class="form-label small text-muted fw-bold mb-1 d-block" id="incMapLabel">Location pin — tap the map where the hazard is</span>
                            <div id="incMap" class="rounded border" style="height: 220px; background: #eef2ee;" role="application" aria-labelledby="incMapLabel"></div>
                            <div class="row g-2 mt-1">
                                <div class="col-6">
                                    <label for="incLat" class="form-label small text-muted mb-1">Latitude</label>
                                    <input type="number" step="any" class="form-control form-control-sm" id="incLat" name="latitude"
                                        value="{{ old('latitude') }}" placeholder="7.3075" required>
                                </div>
                                <div class="col-6">
                                    <label for="incLng" class="form-label small text-muted mb-1">Longitude</label>
                                    <input type="number" step="any" class="form-control form-control-sm" id="incLng" name="longitude"
                                        value="{{ old('longitude') }}" placeholder="125.6840" required>
                                </div>
                            </div>
                        </div>

                        <div class="col-12">
                            <label for="incDescription" class="form-label small text-muted fw-bold mb-1">Description</label>
                            <textarea class="form-control" id="incDescription" name="description" rows="3" minlength="10" maxlength="1000"
                                placeholder="What was reported? Include any safety concerns." required>{{ old('description') }}</textarea>
                        </div>

                        <div class="col-12">
                            <label for="incPhoto" class="form-label small text-muted fw-bold mb-1">Photo <span class="fw-normal">(optional)</span></label>
                            <input type="file" class="form-control" id="incPhoto" name="photo" accept="image/jpeg,image/png,image/webp">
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

<script>
    document.addEventListener('DOMContentLoaded', function () {
        var modalEl = document.getElementById('newIncidentModal');
        if (!modalEl) { return; }
        var latInput = document.getElementById('incLat');
        var lngInput = document.getElementById('incLng');
        var center = @json($panaboCenter);
        var map = null, marker = null;

        // Leaflet is only downloaded the first time the modal opens.
        function loadLeaflet(done) {
            if (window.L) { done(); return; }
            var css = document.createElement('link');
            css.rel = 'stylesheet';
            css.href = 'https://cdn.jsdelivr.net/npm/leaflet@1.9.4/dist/leaflet.css';
            document.head.appendChild(css);
            var js = document.createElement('script');
            js.src = 'https://cdn.jsdelivr.net/npm/leaflet@1.9.4/dist/leaflet.js';
            js.onload = done;
            document.head.appendChild(js);
        }

        function placeMarker(lat, lng, pan) {
            if (!map) { return; }
            if (!marker) {
                marker = L.marker([lat, lng], { draggable: true }).addTo(map);
                marker.on('dragend', function () {
                    var p = marker.getLatLng();
                    latInput.value = p.lat.toFixed(6);
                    lngInput.value = p.lng.toFixed(6);
                });
            } else {
                marker.setLatLng([lat, lng]);
            }
            if (pan) { map.panTo([lat, lng]); }
        }

        function syncFromInputs() {
            var lat = parseFloat(latInput.value), lng = parseFloat(lngInput.value);
            if (!isNaN(lat) && !isNaN(lng)) { placeMarker(lat, lng, true); }
        }

        modalEl.addEventListener('shown.bs.modal', function () {
            loadLeaflet(function () {
                if (!map) {
                    map = L.map('incMap').setView(center, 13);
                    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                        maxZoom: 19,
                        attribution: '&copy; OpenStreetMap contributors'
                    }).addTo(map);
                    map.on('click', function (e) {
                        latInput.value = e.latlng.lat.toFixed(6);
                        lngInput.value = e.latlng.lng.toFixed(6);
                        placeMarker(e.latlng.lat, e.latlng.lng, false);
                    });
                    syncFromInputs();
                }
                map.invalidateSize();
            });
        });

        latInput.addEventListener('change', syncFromInputs);
        lngInput.addEventListener('change', syncFromInputs);

        @if ($incidentErrors->any())
            new bootstrap.Modal(modalEl).show();
        @endif
    });
</script>
