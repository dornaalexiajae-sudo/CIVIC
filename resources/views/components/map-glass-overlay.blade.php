{{-- Place INSIDE .map-wrapper in map.blade.php (after #leaflet-map) --}}

{{-- Map tile loading state: removed via window.cpMapLoaded() on Leaflet tilelayer 'load' --}}
<div class="map-loading" id="mapLoading" aria-hidden="true">
    <div class="spinner"></div>
    <span class="fw-semibold">Fetching live GIS data…</span>
    <small>Panabo City OpenStreetMap tiles</small>
</div>

{{-- Glass quick-filter card --}}
<div class="glass-card">
    <h6 class="mb-1"><i class="bi bi-funnel-fill me-1" style="color:var(--accent)"></i>Quick Filters</h6>
    <small class="d-block mb-2">Showing <strong>23</strong> reports citywide</small>
    <button type="button" class="glass-pill active" data-filter="all"><i class="bi bi-grid-fill"></i>All</button>
    <button type="button" class="glass-pill" data-filter="potholes"><i class="bi bi-cone-striped"></i>Potholes</button>
    <button type="button" class="glass-pill" data-filter="streetlights"><i class="bi bi-lightbulb"></i>Streetlights</button>
    <button type="button" class="glass-pill" data-filter="flooding"><i class="bi bi-water"></i>Flooding</button>
    <button type="button" class="glass-pill" data-filter="trees"><i class="bi bi-tree"></i>Trees</button>
    <button type="button" class="glass-pill" data-filter="debris"><i class="bi bi-trash"></i>Debris</button>
</div>