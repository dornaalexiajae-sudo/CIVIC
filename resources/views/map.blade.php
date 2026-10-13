@php
    // Read straight from config/barangays.php so this view works whatever the controller passes in.
    $barangayList = array_values(array_filter((array) config('barangays', []), 'is_string'));
    sort($barangayList);

    // Quick Filter chips are built from the real report categories (same keys as the database).
    $chipMeta = [
        'streetlight' => ['Streetlights', 'bi-lightbulb'],
        'drainage'    => ['Drainage',     'bi-water'],
        'road'        => ['Roads',        'bi-cone-striped'],
        'tree'        => ['Trees',        'bi-tree'],
        'calamity'    => ['Calamity',     'bi-cloud-lightning-rain'],
        'other'       => ['Other',        'bi-three-dots'],
    ];

    // Backend values shared with the script below.
    $statusLabels = [
        'pending'     => 'Pending review',
        'in_review'   => 'Under review',
        'in_progress' => 'In progress',
        'resolved'    => 'Resolved',
        'rejected'    => 'Rejected',
    ];
    $panaboBounds = (array) config('panabo.bounds', []);   // min_lat, max_lat, min_lng, max_lng
    $dataUrl = \Illuminate\Support\Facades\Route::has('map.data') ? route('map.data') : url('/map/data');
@endphp
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title> HAZARD & REPAIR MAP |  CivicPatrol Panabo City Hazard & Repair Tracker</title>

    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">

    <!-- App CSS (Vite) -->
@vite(['resources/css/app.css', 'resources/js/app.js', 'resources/js/components.js'])

    <!-- Leaflet CSS -->
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY=" crossorigin="" />

    {{-- Brand colors live once in styles.css (imported by app.css).
         --map-green* below is map-specific (markers/highlights), so it stays local. --}}
    <style>
/* Map-only rules. Shared rules (body, scrollbar, buttons, forms, navbar, footer, reveal) live in styles.css */
:root{--map-green:#16804a;--map-green-dark:#11663a;--map-green-glow:rgba(22,128,74,.17);--map-transition:all .25s cubic-bezier(.2,.7,.25,1)}
.section-light{background:#fff}
.section-gray{background:#f2f6f2}
.section-dark-accent{background:linear-gradient(145deg,#14271e 0%,#19372a 58%,#183e2b 100%);border-top:2px solid var(--map-green);border-bottom:2px solid var(--map-green)}
.section-light,.section-gray,.section-dark-accent{transition:background-color .25s ease}
.section-light>.container>.interactive-card{padding:1.25rem!important}
.section-light h4{letter-spacing:-.025em}
.section-light p{line-height:1.5}
.form-check-input{width:1.05rem;height:1.05rem;margin-top:.2rem}
.form-check-label{cursor:pointer}
.btn-green{min-height:43px;border-radius:9px;font-weight:700;background:var(--map-green);color:#fff;border:1px solid var(--map-green);transition:var(--map-transition)}
.btn-green:hover{background:var(--map-green-dark);border-color:var(--map-green-dark);color:#fff;box-shadow:0 4px 12px var(--map-green-glow)}
.section-dark-accent.py-5{padding-top:clamp(1.3rem,3vw,2.2rem)!important;padding-bottom:clamp(1.3rem,3vw,2.2rem)!important}
.map-wrapper{position:relative;border:5px solid rgba(255,255,255,.94);border-radius:18px;background:#e7eee7;box-shadow:0 24px 54px rgba(0,0,0,.22)!important;overflow:hidden;transition:var(--map-transition)}
.map-wrapper:hover #leaflet-map{border-color:var(--map-green)}
#leaflet-map{height:clamp(440px,68vh,680px);width:100%;border-radius:13px;background:#e5ece5;z-index:1;transition:var(--map-transition)}
.leaflet-container{font:inherit}
.leaflet-control-zoom a{color:#173d2a!important;background:#fff!important;border-color:#e0e8e0!important}
.leaflet-control-zoom a:hover{color:#fff!important;background:var(--map-green)!important}
.leaflet-control-attribution{font-size:10px}
.leaflet-popup-content-wrapper{background:#fff;border-radius:13px;padding:0;overflow:hidden;border:1px solid rgba(0,0,0,.1);box-shadow:0 10px 25px -5px rgba(0,0,0,.3)}
.leaflet-popup-content{margin:0!important;width:320px!important;max-width:calc(100vw - 90px)}
.leaflet-popup-content .card{border-radius:12px;overflow:hidden}
.leaflet-popup-content .card-header{border-radius:0!important}
.leaflet-popup-tip{background:#fff}
.leaflet-popup-close-button{z-index:2}
.custom-pin{display:flex;align-items:center;justify-content:center;filter:drop-shadow(0 3px 5px rgba(12,31,19,.2));transition:var(--map-transition)}
.custom-pin:hover{transform:translateY(-2px) scale(1.08)}
.section-gray.py-5{padding-top:clamp(2.6rem,5vw,4rem)!important;padding-bottom:clamp(2.6rem,5vw,4rem)!important}
.section-gray .card{padding:1.25rem!important}
.section-gray h5{letter-spacing:-.02em}
.section-gray .list-group-item{border-color:#edf1ed}
.section-gray .list-group-item:last-child{border-bottom:0}
.section-gray .list-group-item h6{color:#223329}
.section-gray .badge{white-space:nowrap}
/* Barangay filter + report list */
.report-list{max-height:320px;overflow-y:auto}
.report-item{cursor:pointer;transition:background-color .15s ease}
.report-item:hover,.report-item:focus-visible{background:#f2f6f2;outline:none}
.map-status{min-height:1.4em}
.btn-reset{border:0;background:none;color:var(--map-green-dark);font-weight:600;padding:0;text-decoration:underline}
/* Quick Filters overlay on the map */
.cp-qf{position:absolute;top:14px;left:14px;z-index:1000;width:min(300px,calc(100% - 28px));padding:14px 16px 16px;border-radius:16px;background:rgba(48,64,55,.86);backdrop-filter:blur(10px);-webkit-backdrop-filter:blur(10px);border:1px solid rgba(255,255,255,.14);box-shadow:0 12px 30px rgba(0,0,0,.28);color:#fff}
.cp-qf-head{font-weight:800;font-size:1rem;display:flex;align-items:center;gap:.5rem}
.cp-qf-head i{color:#a3e635}
.cp-qf-count{margin:.25rem 0 .75rem;font-size:.85rem;color:rgba(255,255,255,.72)}
.cp-qf-chips{display:flex;flex-wrap:wrap;gap:.45rem}
.cp-qf-chip{display:inline-flex;align-items:center;gap:.4rem;padding:.38rem .8rem;border-radius:999px;border:1px solid rgba(255,255,255,.18);background:rgba(255,255,255,.08);color:#fff;font-size:.8rem;font-weight:700;line-height:1.2;cursor:pointer;transition:background-color .15s ease,color .15s ease,border-color .15s ease}
.cp-qf-chip:hover{background:rgba(255,255,255,.18)}
.cp-qf-chip:focus-visible{outline:2px solid #a3e635;outline-offset:2px}
.cp-qf-chip.is-active{background:#a3e635;border-color:#a3e635;color:#14271e}
.cp-qf-chip.is-empty:not(.is-active){opacity:.5}
.cp-qf-n{font-weight:600;font-size:.72rem;opacity:.75}
@media (max-width:575.98px){
 .cp-qf{top:10px;left:10px;width:calc(100% - 20px);padding:10px 12px 12px}
 .cp-qf-count{margin-bottom:.5rem}
 .cp-qf-chips{flex-wrap:nowrap;overflow-x:auto;padding-bottom:2px}
 .cp-qf-chip{flex:0 0 auto}
}
@media (max-width:767.98px){
 .section-light>.container>.interactive-card{padding:1rem!important}
 .section-dark-accent.py-5{padding:1rem 0!important}
 #leaflet-map{height:clamp(410px,64vh,570px);border-radius:11px}
 .map-wrapper{border-width:4px;border-radius:15px}
}
@media (max-width:575.98px){
 .section-light .row.g-3{row-gap:.75rem!important}
 .section-light .form-check-inline{margin-right:.55rem}
 .section-light .form-check-label{font-size:.83rem}
 #leaflet-map{height:clamp(390px,59vh,500px)}
 .leaflet-popup-content{width:260px!important;max-width:calc(100vw - 88px)}
 .section-gray .list-group-item{gap:.6rem}
 .section-gray .list-group-item h6{font-size:.9rem}
 .section-gray .list-group-item span.text-muted{font-size:.77rem}
}
</style>
</head>
<body class="d-flex flex-column min-vh-100">

    <!-- NAVBAR -->
    <x-navbar />
    <main class="flex-grow-1">

        <!-- SECTION 1: FILTER BAR (WHITE SECTION) -->
        <section class="section-light py-4 shadow-sm">
            <div class="container">
                <div class="card interactive-card shadow-sm border-0 p-3 bg-white">
                    <div class="row g-3 align-items-center">
                        <div class="col-md-4">
                            <h4 class="fw-bold text-dark mb-1">Panabo City Live Map</h4>
                            <p class="text-muted small mb-0">Visual transparency across active & resolved public assets.</p>
                        </div>
                        <div class="col-md-8">
                            <form id="searchForm" class="row g-2 align-items-center" action="#" method="GET">
                                <div class="col-sm-8">
                                    <input type="text" id="searchInput" class="form-control" placeholder="Search street, landmark, or barangay (e.g. Cacao)..." autocomplete="off">
                                </div>
                                <div class="col-sm-4">
                                    <button type="submit" class="btn btn-green w-100 fw-semibold">
                                        <i class="bi bi-search me-1"></i> Search
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>

                    <hr class="my-3 text-secondary opacity-25">

                    <div class="row g-3 align-items-center">
                        <div class="col-lg-6 d-flex flex-wrap align-items-center gap-3">
                            <span class="fw-bold text-dark small">Filter Status:</span>
                            <div class="form-check form-check-inline mb-0">
                                <input class="form-check-input" type="radio" name="statusFilter" id="showAll" value="all" checked>
                                <label class="form-check-label fw-semibold text-dark" for="showAll">Show All (<span data-count="all">0</span>)</label>
                            </div>
                            <div class="form-check form-check-inline mb-0">
                                <input class="form-check-input" type="radio" name="statusFilter" id="showUnrepaired" value="unrepaired">
                                <label class="form-check-label fw-bold text-warning" for="showUnrepaired">
                                    <i class="bi bi-geo-alt-fill me-1"></i>Unrepaired (<span data-count="unrepaired">0</span>)
                                </label>
                            </div>
                            <div class="form-check form-check-inline mb-0">
                                <input class="form-check-input" type="radio" name="statusFilter" id="showSolved" value="solved">
                                <label class="form-check-label fw-bold text-success" for="showSolved">
                                    <i class="bi bi-patch-check-fill me-1"></i>Solved (<span data-count="solved">0</span>)
                                </label>
                            </div>
                        </div>
                        <div class="col-lg-3 d-flex align-items-center gap-2">
                            <label for="barangayFilter" class="fw-bold text-dark small text-nowrap mb-0">Barangay:</label>
                            <select id="barangayFilter" class="form-select form-select-sm border-secondary-subtle">
                                <option value="">All Barangays</option>
                                @foreach ($barangayList as $name)
                                    <option value="{{ $name }}" @selected(request('barangay') === $name)>{{ $name }}</option>
                                @endforeach
                                <option value="__none__" @selected(request('barangay') === '__none__')>Barangay not specified</option>
                            </select>
                        </div>
                        <div class="col-lg-3 d-flex align-items-center gap-2">
                            <label for="categoryFilter" class="fw-bold text-dark small text-nowrap mb-0">Category:</label>
                            <select id="categoryFilter" class="form-select form-select-sm border-secondary-subtle">
                                <option value="">All Categories</option>
                                @foreach (\App\Models\Report::CATEGORIES as $key => $label)
                                    <option value="{{ $key }}" @selected(request('category') === $key)>{{ $label }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- SECTION 2: MAP VIEWPORT (DARK ACCENT SECTION TRANSITION) -->
        <section class="section-dark-accent py-5">
            <div class="container">
                <div class="map-wrapper shadow-lg">
                    <!-- LEAFLET MAP CONTAINER -->
                    <div id="leaflet-map"></div>
                    <div id="quickFilters" class="cp-qf" role="group" aria-label="Quick filters by hazard category">
                        <div class="cp-qf-head"><i class="bi bi-funnel-fill"></i> Quick Filters</div>
                        <p id="qfCount" class="cp-qf-count" aria-live="polite">Loading reports...</p>
                        <div class="cp-qf-chips">
                            <button type="button" class="cp-qf-chip is-active" data-cat="" aria-pressed="true">
                                <i class="bi bi-grid-fill"></i> All <span class="cp-qf-n"></span>
                            </button>
                            @foreach (\App\Models\Report::CATEGORIES as $key => $label)
                                <button type="button" class="cp-qf-chip" data-cat="{{ $key }}" aria-pressed="false" title="{{ $label }}">
                                    <i class="bi {{ $chipMeta[$key][1] ?? 'bi-three-dots' }}"></i> {{ $chipMeta[$key][0] ?? $label }} <span class="cp-qf-n"></span>
                                </button>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- SECTION 3: MAP LEGEND & MATCHING REPORTS (GRAY SECTION TRANSITION) -->
        <section class="section-gray py-5">
            <div class="container">
                <div class="row g-4">
                    <div class="col-md-5">
                        <div class="card interactive-card shadow-sm border-0 h-100 bg-white p-3">
                            <h5 class="fw-bold text-dark mb-3"><i class="bi bi-info-circle text-success me-2"></i>Map Legend</h5>
                            <ul class="list-group list-group-flush small">
                                <li class="list-group-item d-flex align-items-center px-2 py-2">
                                    <i class="bi bi-geo-alt-fill text-danger fs-5 me-3"></i>
                                    <div><strong>Red Pin:</strong> New report, waiting for staff review</div>
                                </li>
                                <li class="list-group-item d-flex align-items-center px-2 py-2">
                                    <i class="bi bi-geo-alt-fill text-warning fs-5 me-3"></i>
                                    <div><strong>Amber Pin:</strong> Reported and under review</div>
                                </li>
                                <li class="list-group-item d-flex align-items-center px-2 py-2">
                                    <i class="bi bi-geo-alt-fill text-info fs-5 me-3"></i>
                                    <div><strong>Blue Pin:</strong> Repair in progress</div>
                                </li>
                                <li class="list-group-item d-flex align-items-center px-2 py-2">
                                    <i class="bi bi-patch-check-fill text-success fs-5 me-3"></i>
                                    <div><strong>Green Check:</strong> Resolved</div>
                                </li>
                            </ul>
                        </div>
                    </div>

                    <div class="col-md-7">
                        <div class="card interactive-card shadow-sm border-0 h-100 bg-white p-3">
                            <div class="d-flex justify-content-between align-items-start mb-3 gap-2">
                                <h5 class="fw-bold text-dark mb-0"><i class="bi bi-list-ul text-success me-2"></i>Reports on the Map</h5>
                                <button type="button" id="resetFilters" class="btn-reset small d-none">Clear filters</button>
                            </div>
                            <p id="mapStatus" class="text-muted small map-status mb-1" aria-live="polite">Loading reports...</p>
                            <p id="lastUpdated" class="text-muted small mb-2"></p>
                            <div id="reportList" class="list-group list-group-flush small report-list"></div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

    </main>

    <!-- FOOTER -->
    <x-footer />

    <!-- Bootstrap 5 JS Bundle -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    <!-- Leaflet JS -->
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo=" crossorigin=""></script>

    <!-- Section reveal: inward movement with a staggered rainfall cascade -->
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            const sections = [...document.querySelectorAll("main > section")];
            const reduceMotion = window.matchMedia("(prefers-reduced-motion: reduce)").matches;
            if (reduceMotion || !("IntersectionObserver" in window)) return;

            sections.forEach((section, sectionIndex) => {
                section.classList.add("section-reveal");
                section.style.setProperty("--section-x", sectionIndex % 2 === 0 ? "-38px" : "38px");

                const items = [...section.querySelectorAll(
                    ":scope > .container > .interactive-card, " +
                    ":scope > .container > .map-wrapper, " +
                    ":scope > .container > .row > [class*='col-']"
                )];
                const midpoint = (items.length - 1) / 2;
                items.forEach((item, itemIndex) => {
                    item.classList.add("cascade-item");
                    item.style.setProperty("--cascade-delay", `${Math.min(itemIndex, 6) * 105}ms`);
                    item.style.setProperty("--cascade-x", itemIndex < midpoint ? "-14px" : "14px");
                });
            });

            document.documentElement.classList.add("js-reveal");
            const observer = new IntersectionObserver((entries, currentObserver) => {
                entries.forEach((entry) => {
                    if (entry.isIntersecting) {
                        entry.target.classList.add("is-visible");
                        currentObserver.unobserve(entry.target);
                    }
                });
            }, { threshold: 0.12, rootMargin: "0px 0px -35px 0px" });

            sections.forEach((section) => observer.observe(section));
        });
    </script>

    <!-- Map: live data from /map/data, filtered in the browser -->
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            const DATA_URL = @json($dataUrl);
            const CATEGORY_LABELS = @json(\App\Models\Report::CATEGORIES);
            const STATUS_LABELS = @json($statusLabels);
            const POLL_MS = 60000; // new reports appear on the map without reloading the page
            const NO_BARANGAY = 'Barangay not specified';
            const panaboCityCoords = [7.3072, 125.6841];
            // Panabo City limits come from config/panabo.php (the same box the report form and server check use).
            const CFG = @json($panaboBounds);
            const CITY_BOUNDS = L.latLngBounds(
                [CFG.min_lat ?? 7.18, CFG.min_lng ?? 125.52],
                [CFG.max_lat ?? 7.42, CFG.max_lng ?? 125.80]
            );
            const PANABO_BOUNDS = CITY_BOUNDS.pad(0.08); // a little margin so edge pins are not clipped

            // ---------- Map setup ----------
            const map = L.map('leaflet-map', {
                center: panaboCityCoords,
                zoom: 14,
                minZoom: 11,
                maxBounds: PANABO_BOUNDS,
                maxBoundsViscosity: 1.0,
                zoomControl: false
            });
            L.control.zoom({ position: 'bottomright' }).addTo(map);

            // OpenStreetMap tiles: free, no API key. (CARTO's old raster URL now asks for a key.)
            const tileLayer = L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', {
                attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors',
                maxZoom: 19
            }).addTo(map);
            tileLayer.on('load', () => { if (window.cpMapLoaded) window.cpMapLoaded(); });

            // Do not let people zoom out past the city view.
            const lockZoom = () => {
                map.invalidateSize();
                map.setMinZoom(Math.max(9, Math.min(map.getBoundsZoom(PANABO_BOUNDS), 14)));
            };
            setTimeout(lockZoom, 200);
            if ('ResizeObserver' in window) {
                new ResizeObserver(lockZoom).observe(document.getElementById('leaflet-map'));
            } else {
                let t;
                window.addEventListener('resize', () => { clearTimeout(t); t = setTimeout(lockZoom, 120); });
            }

            const markerLayer = L.layerGroup().addTo(map);

            // ---------- Helpers ----------
            // Report text is typed by the public, so everything shown is escaped.
            const esc = (v) => String(v ?? '').replace(/[&<>"']/g, (c) => (
                { '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c]
            ));

            const fmtDate = (v) => {
                if (!v) return '';
                const d = new Date(v);
                return isNaN(d) ? '' : d.toLocaleDateString('en-PH', { year: 'numeric', month: 'short', day: 'numeric' });
            };

            const group = (status) => status === 'resolved' ? 'solved' : 'unrepaired';

            // If your /map/data uses different field names, change them here only.
            const normalize = (r, i) => ({
                id: r.id ?? i,
                category: r.category ?? 'other',
                status: r.status ?? 'in_review',
                barangay: (r.barangay || '').trim(),
                lat: parseFloat(r.latitude ?? r.lat),
                lng: parseFloat(r.longitude ?? r.lng),
                details: r.location_details ?? '',
                landmark: r.landmark ?? '',
                createdAt: r.created_at ?? r.reported_at ?? null,
                resolvedAt: r.resolved_at ?? null
            });

            const iconFor = (status) => {
                const html = status === 'resolved'
                    ? '<i class="bi bi-patch-check-fill text-success fs-1"></i>'
                    : status === 'in_progress'
                        ? '<i class="bi bi-geo-alt-fill text-info fs-1"></i>'
                        : status === 'pending'
                            ? '<i class="bi bi-geo-alt-fill text-danger fs-1"></i>'
                            : '<i class="bi bi-geo-alt-fill text-warning fs-1"></i>';
                return L.divIcon({ className: 'custom-pin', html, iconSize: [36, 36], iconAnchor: [18, 36], popupAnchor: [0, -36] });
            };

            const popupFor = (r) => {
                const catLabel = CATEGORY_LABELS[r.category] || 'Other';
                const badge = r.status === 'resolved' ? 'bg-success' : (r.status === 'in_progress' ? 'bg-info text-dark' : (r.status === 'pending' ? 'bg-danger' : 'bg-warning text-dark'));
                const place = [r.details, r.landmark ? 'Near ' + r.landmark : ''].filter(Boolean).map(esc).join('<br>');
                const reported = fmtDate(r.createdAt);
                const resolved = fmtDate(r.resolvedAt);
                return `
                <div class="card border-0">
                    <div class="card-header bg-dark text-white d-flex justify-content-between align-items-center py-2 border-bottom border-success">
                        <span class="fw-bold small"><i class="bi bi-geo-alt me-1 text-success"></i>${esc(r.barangay || NO_BARANGAY)}</span>
                        <span class="badge ${badge}">${esc(STATUS_LABELS[r.status] || r.status)}</span>
                    </div>
                    <div class="card-body p-2 text-dark">
                        <p class="small mb-1"><strong>Category:</strong> ${esc(catLabel)}</p>
                        ${place ? `<p class="small mb-1"><strong>Location:</strong><br>${place}</p>` : ''}
                        ${reported ? `<p class="small mb-1 text-muted"><strong>Reported:</strong> ${esc(reported)}</p>` : ''}
                        ${resolved ? `<p class="small mb-1 text-muted"><strong>Resolved:</strong> ${esc(resolved)}</p>` : ''}
                        <button type="button" class="btn btn-sm btn-success w-100 fw-bold mt-1" style="font-size:.72rem"
                                onclick="window.cpOpenDrawer && window.cpOpenDrawer()">View Full Details</button>
                    </div>
                </div>`;
            };

            // ---------- State ----------
            const els = {
                barangay: document.getElementById('barangayFilter'),
                category: document.getElementById('categoryFilter'),
                search: document.getElementById('searchInput'),
                form: document.getElementById('searchForm'),
                list: document.getElementById('reportList'),
                status: document.getElementById('mapStatus'),
                reset: document.getElementById('resetFilters'),
                qf: document.getElementById('quickFilters'),
                qfCount: document.getElementById('qfCount'),
                updated: document.getElementById('lastUpdated'),
                radios: document.querySelectorAll('input[name="statusFilter"]')
            };
            let all = [];
            const markers = new Map();

            const barangayPhrase = () => !els.barangay.value ? 'citywide'
                : (els.barangay.value === '__none__' ? 'with no barangay set' : 'in ' + els.barangay.value);

            const currentStatus = () => (document.querySelector('input[name="statusFilter"]:checked') || {}).value || 'all';

            const matches = (r, ignoreStatus, ignoreCategory) => {
                if (els.barangay.value) {
                    if (els.barangay.value === '__none__' ? r.barangay : r.barangay !== els.barangay.value) return false;
                }
                if (!ignoreCategory && els.category.value && r.category !== els.category.value) return false;
                if (!ignoreStatus) {
                    const s = currentStatus();
                    if (s !== 'all' && group(r.status) !== s) return false;
                }
                const q = els.search.value.trim().toLowerCase();
                if (q) {
                    const hay = [r.barangay, r.details, r.landmark, CATEGORY_LABELS[r.category]].join(' ').toLowerCase();
                    if (!hay.includes(q)) return false;
                }
                return true;
            };

            // ---------- URL sync (shareable filters) ----------
            const writeUrl = () => {
                const p = new URLSearchParams();
                if (els.barangay.value) p.set('barangay', els.barangay.value);
                if (els.category.value) p.set('category', els.category.value);
                if (currentStatus() !== 'all') p.set('status', currentStatus());
                if (els.search.value.trim()) p.set('q', els.search.value.trim());
                const qs = p.toString();
                history.replaceState(null, '', location.pathname + (qs ? '?' + qs : ''));
            };

            const readUrl = () => {
                const p = new URLSearchParams(location.search);
                if (p.get('category') && [...els.category.options].some(o => o.value === p.get('category'))) els.category.value = p.get('category');
                if (p.get('barangay') && [...els.barangay.options].some(o => o.value === p.get('barangay'))) els.barangay.value = p.get('barangay');
                const s = p.get('status');
                if (s === 'unrepaired') document.getElementById('showUnrepaired').checked = true;
                if (s === 'solved') document.getElementById('showSolved').checked = true;
                if (p.get('q')) els.search.value = p.get('q');
            };

            // ---------- Render ----------
            let firstRender = true;

            const render = (fit) => {
                fit = fit !== false;
                markerLayer.clearLayers();
                markers.clear();

                // Counts reflect the other filters, so the numbers show what each status option would give.
                const base = all.filter(r => matches(r, true));
                document.querySelector('[data-count="all"]').textContent = base.length;
                document.querySelector('[data-count="unrepaired"]').textContent = base.filter(r => group(r.status) === 'unrepaired').length;
                document.querySelector('[data-count="solved"]').textContent = base.filter(r => group(r.status) === 'solved').length;

                const shown = all.filter(r => matches(r, false));
                const bounds = [];

                // Quick Filter chips: counts come from the database rows, ignoring only the category filter.
                const catBase = all.filter(r => matches(r, false, true));
                els.qf.querySelectorAll('.cp-qf-chip').forEach((chip) => {
                    const cat = chip.dataset.cat;
                    const n = cat ? catBase.filter(r => r.category === cat).length : catBase.length;
                    const active = els.category.value === cat;
                    chip.querySelector('.cp-qf-n').textContent = n;
                    chip.classList.toggle('is-active', active);
                    chip.classList.toggle('is-empty', n === 0 && cat !== '');
                    chip.setAttribute('aria-pressed', active ? 'true' : 'false');
                });
                els.qfCount.textContent = `Showing ${shown.length} report${shown.length === 1 ? '' : 's'} ` + barangayPhrase();

                shown.forEach((r) => {
                    if (!isFinite(r.lat) || !isFinite(r.lng)) return;
                    const m = L.marker([r.lat, r.lng], { icon: iconFor(r.status) }).bindPopup(popupFor(r));
                    m.addTo(markerLayer);
                    markers.set(r.id, m);
                    bounds.push([r.lat, r.lng]);
                });

                if (fit) {
                    if (bounds.length) {
                        map.fitBounds(bounds, { padding: [40, 40], maxZoom: 16 });
                    } else if (!firstRender) {
                        map.setView(panaboCityCoords, 14);
                    }
                }
                firstRender = false;

                // List
                els.list.innerHTML = '';
                shown.slice(0, 50).forEach((r) => {
                    const row = document.createElement('div');
                    row.className = 'list-group-item report-item px-2 py-2 d-flex justify-content-between align-items-center';
                    row.tabIndex = 0;
                    row.setAttribute('role', 'button');
                    const badge = r.status === 'resolved' ? 'bg-success-subtle text-success border border-success'
                        : (r.status === 'in_progress' ? 'bg-info-subtle text-info-emphasis border border-info' : (r.status === 'pending' ? 'bg-danger-subtle text-danger-emphasis border border-danger' : 'bg-warning-subtle text-warning-emphasis border border-warning'));
                    row.innerHTML = `
                        <div>
                            <h6 class="mb-0 fw-bold">${esc(CATEGORY_LABELS[r.category] || 'Other')}</h6>
                            <span class="text-muted">${esc(r.barangay || NO_BARANGAY)}${r.landmark ? ' &bull; Near ' + esc(r.landmark) : ''}</span>
                        </div>
                        <span class="badge ${badge}">${esc(STATUS_LABELS[r.status] || r.status)}</span>`;
                    const go = () => {
                        const m = markers.get(r.id);
                        if (!m) return;
                        map.setView(m.getLatLng(), 17);
                        m.openPopup();
                        document.getElementById('leaflet-map').scrollIntoView({ behavior: 'smooth', block: 'center' });
                    };
                    row.addEventListener('click', go);
                    row.addEventListener('keydown', (e) => { if (e.key === 'Enter' || e.key === ' ') { e.preventDefault(); go(); } });
                    els.list.appendChild(row);
                });

                els.status.textContent = shown.length
                    ? `Showing ${shown.length} report${shown.length === 1 ? '' : 's'} ${barangayPhrase()}.` + (shown.length > 50 ? ' The list shows the first 50; the map shows all.' : '')
                    : 'No reports match these filters. Try another barangay or clear the filters.';

                const filtered = els.barangay.value || els.category.value || els.search.value.trim() || currentStatus() !== 'all';
                els.reset.classList.toggle('d-none', !filtered);
                writeUrl();
            };

            // ---------- Events ----------
            L.DomEvent.disableClickPropagation(els.qf);
            L.DomEvent.disableScrollPropagation(els.qf);
            els.qf.querySelectorAll('.cp-qf-chip').forEach((chip) => {
                chip.addEventListener('click', () => { els.category.value = chip.dataset.cat; render(); });
            });
            els.barangay.addEventListener('change', render);
            els.category.addEventListener('change', render);
            els.radios.forEach(r => r.addEventListener('change', render));
            els.search.addEventListener('input', render);
            els.form.addEventListener('submit', (e) => { e.preventDefault(); render(); });
            els.reset.addEventListener('click', () => {
                els.barangay.value = '';
                els.category.value = '';
                els.search.value = '';
                document.getElementById('showAll').checked = true;
                render();
            });

            // ---------- Load from the backend (and refresh) ----------
            let lastSignature = null;

            const loadReports = (isFirst) => fetch(DATA_URL, { headers: { 'Accept': 'application/json' }, cache: 'no-store' })
                .then((res) => { if (!res.ok) throw new Error('HTTP ' + res.status); return res.json(); })
                .then((json) => {
                    const rows = Array.isArray(json) ? json : (json.data || json.reports || json.features || []);
                    // Only reports with usable coordinates inside Panabo City are shown, so the map, list and counts agree.
                    const next = rows.map(normalize).filter(r =>
                        isFinite(r.lat) && isFinite(r.lng) && CITY_BOUNDS.contains([r.lat, r.lng]));
                    const signature = next.map(r => r.id + ':' + r.status + ':' + r.barangay).join('|');
                    const stamp = (json.meta && json.meta.generated_at) ? new Date(json.meta.generated_at) : new Date();
                    els.updated.textContent = 'Updated ' + (isNaN(stamp) ? '' : stamp.toLocaleTimeString('en-PH', { hour: 'numeric', minute: '2-digit' }));
                    if (signature === lastSignature) return; // nothing changed, keep the open popup
                    lastSignature = signature;
                    all = next;
                    render(isFirst || firstRender);
                })
                .catch((err) => {
                    console.error('Map data failed to load', err);
                    if (isFirst) {
                        els.qfCount.textContent = 'Reports could not be loaded.';
                        els.status.textContent = 'The map data could not be loaded (' + err.message + '). Open /map/data in the browser to see the error.';
                    }
                });

            readUrl();
            loadReports(true);
            setInterval(() => { if (document.visibilityState === 'visible') loadReports(false); }, POLL_MS);
            document.addEventListener('visibilitychange', () => { if (document.visibilityState === 'visible') loadReports(false); });
        });
    </script>

    <!-- SLIDE-OVER DETAIL DRAWER -->
    <x-detail-drawer />
</body>

</html>