@php
    // Read straight from config/barangays.php so this view works whatever the controller passes in.
    $barangayList = array_values(array_filter((array) config('barangays', []), 'is_string'));
    sort($barangayList);

    // DEMO: fallback list in case config/barangays.php is empty.
    if (empty($barangayList)) {
        $barangayList = [
            'Cacao',
            'Gredu',
            'J.P. Laurel',
            'Little Panay',
            'New Pandan',
            'San Francisco',
            'Southern Davao',
        ];
        sort($barangayList);
    }

    // Short names for filters and pins (same keys as Report::CATEGORIES).
    $categoryLabels = [
        'streetlight' => 'Streetlight',
        'drainage' => 'Drainage',
        'road' => 'Road',
        'tree' => 'Tree',
        'calamity' => 'Calamity',
        'other' => 'Other',
    ];

    // Quick Filter chips are built from the real report categories (same keys as the database).
    $chipMeta = [
        'streetlight' => ['Streetlights', 'bi-lightbulb'],
        'drainage' => ['Drainage', 'bi-water'],
        'road' => ['Roads', 'bi-cone-striped'],
        'tree' => ['Trees', 'bi-tree'],
        'calamity' => ['Calamity', 'bi-cloud-lightning-rain'],
        'other' => ['Other', 'bi-three-dots'],
    ];

    // Backend values shared with the script below.
    $statusLabels = \App\Models\Report::STATUS_LABELS; // resident wording: Received, Verified by City, ...
    $panaboBounds = (array) config('panabo.bounds', []); // min_lat, max_lat, min_lng, max_lng
    $panaboBoundary = config('panabo.boundary'); // optional list of [lat, lng] points tracing the city border (or null)

    $dataUrl = route('map.data'); // GET /map/data (public pins)
    $detailUrl = url('/map/reports/:id'); // GET /map/reports/{id} (photos + public timeline)
@endphp
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Hazard &amp; repair map — CivicPatrol Panabo</title>

    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">

    <!-- App CSS (Vite) -->
    @vite(['resources/css/app.css', 'resources/js/app.js', 'resources/js/components.js'])

    <!-- Leaflet CSS -->
    <x-leaflet-css />

    {{-- Brand colors live once in styles.css (imported by app.css).
         --map-green* below is map-specific (markers/highlights), so it stays local. --}}
    @vite('resources/css/pages/map.css')
    <x-basemap-script />
    <x-pwa-head />
    <x-orion-tag />
</head>

<body class="d-flex flex-column min-vh-100">


    <!-- NAVBAR -->
    <x-navbar />
    <main class="flex-grow-1">

        {{-- Compact task hero (DESIGN.md): headline, the place search, then status and barangay filters.
             Every id/name the map script reads is unchanged (searchForm, searchInput, clearSearch,
             statusFilter radios, barangayFilter, categoryFilter, mapMoreFilters). --}}
        <x-page-hero id="mapTitle" class="is-compact">
            <x-slot:title>Hazard and repair <span>map</span></x-slot:title>

            <div class="mp-head">
                <p class="p-hero-lead mb-0">Every reported hazard in Panabo City, from first report to confirmed fix.</p>
                <form id="searchForm" class="p-field has-btn" action="#" method="GET" role="search">
                    <span class="p-field-icon" aria-hidden="true"><i class="bi bi-geo-alt"></i></span>
                    <div class="mp-search">
                        <input type="text" id="searchInput" class="p-field-input"
                            placeholder="Street, landmark or barangay (e.g. Cacao)"
                            autocomplete="off" maxlength="100" aria-label="Search reports">
                        <button type="button" id="clearSearch" class="cp-search-clear d-none"
                            aria-label="Clear search"><i class="bi bi-x-lg"></i></button>
                    </div>
                    <button type="submit" class="p-field-btn"><i class="bi bi-search" aria-hidden="true"></i><span>Search</span></button>
                </form>
            </div>

            <!-- Phones: status/barangay fold away so the map is reachable; always open from md up. -->
            <button class="mp-more d-md-none" type="button" data-bs-toggle="collapse" data-bs-target="#mapMoreFilters"
                aria-expanded="false" aria-controls="mapMoreFilters">
                <i class="bi bi-sliders" aria-hidden="true"></i> More filters
            </button>

            <div class="collapse d-md-block" id="mapMoreFilters">
                <div class="mp-filters">
                    <fieldset class="mp-status">
                        <legend>Status</legend>
                        <input type="radio" name="statusFilter" id="showAll" value="all" checked>
                        <label for="showAll">All <span data-count="all">0</span></label>
                        <input type="radio" name="statusFilter" id="showUnrepaired" value="unrepaired">
                        <label for="showUnrepaired"><i class="bi bi-geo-alt-fill" aria-hidden="true"></i>Not fixed yet
                            <span data-count="unrepaired">0</span></label>
                        <input type="radio" name="statusFilter" id="showSolved" value="solved">
                        <label for="showSolved"><i class="bi bi-patch-check-fill" aria-hidden="true"></i>Fixed
                            <span data-count="solved">0</span></label>
                    </fieldset>
                    <div class="mp-barangay">
                        <label for="barangayFilter">Barangay</label>
                        <select id="barangayFilter" class="form-select">
                            <option value="">All barangays</option>
                            @foreach ($barangayList as $name)
                                <option value="{{ $name }}" @selected(request('barangay') === $name)>{{ $name }}
                                </option>
                            @endforeach
                            <option value="__none__" @selected(request('barangay') === '__none__')>Barangay not specified</option>
                        </select>
                    </div>
                    {{-- Hazard type is chosen with the chips on the map (#quickFilters); this select only holds the value the filter code and the URL read. --}}
                    <div class="d-none">
                        <label for="categoryFilter">Category:</label>
                        <select id="categoryFilter">
                            <option value="">All hazard types</option>
                            @foreach ($categoryLabels as $key => $label)
                                <option value="{{ $key }}" @selected(request('category') === $key)>{{ $label }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>
            </div>
        </x-page-hero>

        <!-- MAP + REPORTS SIDEBAR -->
        <section class="p-main mp-main">
            <div class="container">
                <div class="cp-workspace">
                    <div class="map-wrapper">
                        <div id="quickFilters" class="cp-qf" role="group"
                            aria-label="Quick filters by hazard category">
                            <p id="qfCount" class="cp-qf-count" aria-live="polite">Loading reports...</p>
                            <div class="cp-qf-chips">
                                <button type="button" class="cp-qf-chip is-active" data-cat="" aria-pressed="true">
                                    <i class="bi bi-grid-fill"></i> All <span class="cp-qf-n"></span>
                                </button>
                                @foreach ($categoryLabels as $key => $label)
                                    <button type="button" class="cp-qf-chip" data-cat="{{ $key }}"
                                        aria-pressed="false" title="{{ $label }}">
                                        <i class="bi {{ $chipMeta[$key][1] ?? 'bi-three-dots' }}"></i>
                                        {{ $chipMeta[$key][0] ?? $label }} <span class="cp-qf-n"></span>
                                    </button>
                                @endforeach
                            </div>
                        </div>
                        <!-- LEAFLET MAP CONTAINER -->
                        <div id="leaflet-map"></div>
                        {{-- Legend bar under the map: never on top of it. --}}
                        <ul class="cp-legend" aria-label="Map legend">
                            <li><i class="bi bi-geo-alt-fill st-pin-pending"></i> Received</li>
                            <li><i class="bi bi-geo-alt-fill st-pin-in_review"></i> Verified by City</li>
                            <li><i class="bi bi-geo-alt-fill st-pin-in_progress"></i> Crew working on it</li>
                            <li><i class="bi bi-patch-check-fill st-pin-resolved"></i> Fixed</li>
                            <li><span class="cp-legend-line" aria-hidden="true"></span> Panabo City boundary</li>
                        </ul>
                    </div>

                    <aside class="cp-side" aria-label="Reports on the map">
                    <div class="d-flex justify-content-between align-items-start mb-3 gap-2">
                        <h2 class="cp-side-title p-h2"><i class="bi bi-list-ul" aria-hidden="true"></i>Reports on the map</h2>
                        <button type="button" id="resetFilters" class="btn-reset small d-none">Clear
                            filters</button>
                    </div>
                    <p id="mapStatus" class="text-muted small map-status mb-1" aria-live="polite">Loading
                        reports...</p>
                    <p id="lastUpdated" class="text-muted small mb-2"></p>
                    <div id="groupBy" class="cp-group" role="group" aria-label="Group the report list">
                        <span class="cp-group-label" aria-hidden="true">Group by</span>
                        <button type="button" class="cp-group-btn is-active" data-group="date" aria-pressed="true">Date</button>
                        <button type="button" class="cp-group-btn" data-group="category" aria-pressed="false">Category</button>
                        <button type="button" class="cp-group-btn" data-group="none" aria-pressed="false">None</button>
                    </div>
                    {{-- Skeleton rows until the first /map/data answer; the list script replaces them. --}}
                    <div id="reportList" class="list-group list-group-flush small report-list">
                        @for ($i = 0; $i < 5; $i++)
                            <div class="ix-skel-row ix-skel-late" aria-hidden="true">
                                <div class="ix-skel-stack">
                                    <span class="ix-skel" style="width: {{ 38 + ($i % 3) * 9 }}%; height: 1rem"></span>
                                    <span class="ix-skel" style="width: {{ 55 - ($i % 2) * 12 }}%"></span>
                                </div>
                                <span class="ix-skel" style="width: 5.5rem; height: 1.4rem"></span>
                            </div>
                        @endfor
                    </div>
                    </aside>
                </div>
            </div>
        </section>

    </main>

    <!-- FOOTER -->
    <x-footer />

    <!-- Report details modal (before / after photos) -->
    <div class="modal fade" id="detailsModal" tabindex="-1" aria-labelledby="dmTitle" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
            <div class="modal-content border-0 shadow">
                <div class="modal-header bg-dark text-white">
                    <div>
                        <h5 class="modal-title fw-bold" id="dmTitle">Report details</h5>
                        <span id="dmStatus" class="badge bg-success mt-1">Resolved</span>
                    </div>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"
                        aria-label="Close"></button>
                </div>

                <div class="modal-body">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <p class="fw-bold small text-danger text-uppercase mb-1">
                                <i class="bi bi-exclamation-triangle-fill me-1"></i>Before
                            </p>
                            <img id="dmBefore" class="dm-photo img-fluid rounded border"
                                alt="Photo before the repair">
                        </div>
                        <div class="col-md-6">
                            <p class="fw-bold small text-fixed text-uppercase mb-1">
                                <i class="bi bi-patch-check-fill me-1"></i>After
                            </p>
                            <img id="dmAfter" class="dm-photo img-fluid rounded border d-none"
                                alt="Photo after the repair">
                            <div id="dmAfterNone"
                                class="d-none d-flex align-items-center justify-content-center text-center text-muted small border rounded bg-light p-3"
                                style="min-height: 220px;">
                                <span id="dmAfterText">The after photo will appear here once the repair is finished and approved.</span>
                            </div>
                        </div>
                    </div>

                    <hr>

                    <dl class="row small mb-0">
                        <dt class="col-sm-3">Location</dt>
                        <dd class="col-sm-9" id="dmLocation">-</dd>
                        <dt class="col-sm-3">Reported</dt>
                        <dd class="col-sm-9" id="dmReported">-</dd>
                        <dt class="col-sm-3">Resolved</dt>
                        <dd class="col-sm-9" id="dmResolved">-</dd>
                        <dt class="col-sm-3">Repair crew</dt>
                        <dd class="col-sm-9" id="dmCrew">-</dd>
                        <dt class="col-sm-3">Tracking code</dt>
                        <dd class="col-sm-9" id="dmTrackWrap"><a id="dmTrack" class="fw-semibold text-success" href="#">-</a></dd>
                        <dt class="col-sm-3">Street View</dt>
                        <dd class="col-sm-9 mb-0"><a id="dmStreet" class="fw-semibold text-success" target="_blank" rel="noopener"
                                href="#"><i class="bi bi-person-walking me-1"></i>See it in Street View</a></dd>
                    </dl>

                    <hr>

                    <h6 class="fw-bold small text-uppercase text-muted mb-2">Public timeline</h6>
                    <p id="dmLoading" class="small text-muted mb-2" aria-live="polite">Loading details...</p>
                    <div id="dmSkel" class="ix-skel-stack" data-skeleton hidden aria-hidden="true">
                        <span class="ix-skel" style="width: 45%; height: 1rem"></span>
                        <span class="ix-skel" style="width: 70%"></span>
                        <span class="ix-skel mt-2" style="width: 38%; height: 1rem"></span>
                        <span class="ix-skel" style="width: 62%"></span>
                    </div>
                    <ol id="dmTimeline" class="dm-timeline list-unstyled small mb-0"></ol>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-green px-4" data-bs-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Bootstrap 5 JS Bundle -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    <!-- Leaflet JS -->
    <x-leaflet-js />

    <!-- Map: public report pins from GET /map/data -->
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            // If the Leaflet library did not load, say so instead of failing silently.
            if (typeof L === 'undefined') {
                document.getElementById('mapStatus').textContent =
                    'The map could not load. Check your connection, then tap Try again.';
                const retry = document.createElement('button');
                retry.type = 'button';
                retry.className = 's-btn s-btn-secondary mt-2';
                retry.textContent = 'Try again';
                retry.addEventListener('click', () => location.reload());
                document.getElementById('mapStatus').after(retry);
                document.querySelectorAll('.ix-skel-row').forEach((row) => row.remove());
                document.getElementById('qfCount').textContent = 'Map unavailable.';
                return;
            }

            const DATA_URL = @json($dataUrl); // GET public pins
            const DETAIL_URL = @json($detailUrl); // GET one report (replace :id)
            const PLACE_URL = @json(route('map.search-place')); // GET where a typed place is
            const TRACK_URL = @json(route('track.page'));
            const CATEGORY_LABELS = @json($categoryLabels);
            const STATUS_LABELS = @json($statusLabels);
            // Shown if an image file is missing or the name is wrong.
            const NO_IMAGE = 'data:image/svg+xml;utf8,' + encodeURIComponent(
                '<svg xmlns="http://www.w3.org/2000/svg" width="640" height="480">' +
                '<rect width="100%" height="100%" fill="#eef3ee"/>' +
                '<text x="50%" y="50%" fill="#708078" font-family="Arial" font-size="22" ' +
                'text-anchor="middle" dominant-baseline="middle">Photo not available</text></svg>');
            const POLL_MS = 60000; // new reports appear on the map without reloading the page
            const NO_BARANGAY = 'Barangay not specified';
            const panaboCityCoords = [7.3072, 125.6841];
            // Panabo City limits come from config/panabo.php (the same box the report form and server check use).
            const CFG = @json($panaboBounds);
            const CUSTOM_BORDER =
                @json($panaboBoundary); // optional: [[lat, lng], ...] from config/panabo.php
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
            L.control.zoom({
                position: 'bottomright'
            }).addTo(map);

            // Desktop: the map panel + reports sidebar fill one screen under the navbar, and the
            // map is never taller than it is wide. Phones fall back to the CSS height.
            const mapEl = document.getElementById('leaflet-map');
            const fitMapToScreen = () => {
                let fit = '';
                if (window.innerWidth >= 992) {
                    const nav = document.querySelector('.navbar');
                    const panel = mapEl.parentElement.getBoundingClientRect();
                    const chrome = panel.height - mapEl.getBoundingClientRect().height;
                    const room = window.innerHeight - (nav ? nav.offsetHeight : 0) - 32 - chrome;
                    fit = Math.round(Math.max(420, Math.min(room, mapEl.clientWidth))) + 'px';
                }
                if (mapEl.style.getPropertyValue('--map-fit') !== fit) {
                    fit ? mapEl.style.setProperty('--map-fit', fit) : mapEl.style.removeProperty('--map-fit');
                    map.invalidateSize();
                }
            };
            fitMapToScreen();
            let fitTimer;
            window.addEventListener('resize', () => { clearTimeout(fitTimer); fitTimer = setTimeout(fitMapToScreen, 150); });

            // OpenStreetMap tiles: free, no API key. (CARTO's old raster URL now asks for a key.)
            const tileLayer = L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', {
                maxZoom: 19,
                attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a>'
            }).addTo(map);
            tileLayer.on('load', () => {
                if (window.cpMapLoaded) window.cpMapLoaded();
            });
            // Bottom-left: the quick-filter chips cover the top edge on phones.
            if (window.cpBasemap) window.cpBasemap(map, tileLayer, 'bottomleft');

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
                window.addEventListener('resize', () => {
                    clearTimeout(t);
                    t = setTimeout(lockZoom, 120);
                });
            }

            const markerLayer = L.layerGroup().addTo(map);

            // ---------- Panabo City indicator ----------
            // 1) A badge that always stays on the map.
            const cityBadge = L.control({
                position: 'topright'
            });
            cityBadge.onAdd = () => {
                const d = L.DomUtil.create('div', 'cp-city-badge');
                d.innerHTML = '<i class="bi bi-geo-alt-fill"></i> Panabo City, Davao del Norte';
                return d;
            };
            cityBadge.addTo(map);

            // 2) A dashed green outline. It uses config/panabo.php 'boundary' if you filled it in,
            //    otherwise the same rectangle the report form uses. It never blocks clicks on pins.
            const cityStyle = {
                color: '#111412',
                weight: 3,
                dashArray: '8 6',
                fillColor: '#111412',
                fillOpacity: 0.03,
                interactive: false
            };
            let cityShape = (Array.isArray(CUSTOM_BORDER) && CUSTOM_BORDER.length > 2) ?
                L.polygon(CUSTOM_BORDER, cityStyle) :
                L.rectangle(CITY_BOUNDS, cityStyle);
            cityShape.addTo(map);

            // 3) If you did not give a border, try to swap the rectangle for the real city border from
            //    OpenStreetMap. If that fails (offline, blocked), the rectangle simply stays.
            if (!(Array.isArray(CUSTOM_BORDER) && CUSTOM_BORDER.length > 2)) {
                fetch('https://nominatim.openstreetmap.org/search?format=jsonv2&polygon_geojson=1&limit=1&q=' +
                        encodeURIComponent('Panabo, Davao del Norte, Philippines'), {
                            headers: {
                                'Accept': 'application/json'
                            }
                        })
                    .then((res) => res.ok ? res.json() : [])
                    .then((rows) => {
                        const g = rows && rows[0] && rows[0].geojson;
                        if (g && (g.type === 'Polygon' || g.type === 'MultiPolygon')) {
                            map.removeLayer(cityShape);
                            cityShape = L.geoJSON(g, {
                                style: cityStyle,
                                interactive: false
                            }).addTo(map);
                        }
                    })
                    .catch(() => {});
            }

            // ---------- Helpers ----------
            // Report text is typed by the public, so everything shown is escaped.
            const esc = (v) => String(v ?? '').replace(/[&<>"']/g, (c) => ({
                '&': '&amp;',
                '<': '&lt;',
                '>': '&gt;',
                '"': '&quot;',
                "'": '&#39;'
            } [c]));

            const fmtDate = (v) => {
                if (!v) return '';
                const d = new Date(v);
                return isNaN(d) ? '' : d.toLocaleDateString('en-PH', {
                    year: 'numeric',
                    month: 'short',
                    day: 'numeric'
                });
            };

            const normalize = (r, i) => {
                const category = r.category ?? 'other';
                const row = {
                    reference: r.reference_code ?? '',
                    id: r.id ?? i,
                    category: category,
                    // "Other" reports carry the reporter's own short title; the rest use the shared names.
                    title: category === 'other' && r.category_label ? r.category_label : (CATEGORY_LABELS[category] || 'Other'),
                    status: r.status ?? 'in_review',
                    barangay: (r.barangay || '').trim(),
                    lat: parseFloat(r.latitude ?? r.lat),
                    lng: parseFloat(r.longitude ?? r.lng),
                    details: r.location_details ?? '',
                    landmark: r.landmark ?? '',
                    createdAt: r.created_at ?? r.reported_at ?? null,
                    resolvedAt: r.resolved_at ?? null
                };
                return row;
            };

            // Colours live in resources/css/status.css (same on every screen).
            const STATUS_KEYS = ['pending', 'in_review', 'in_progress', 'resolved', 'rejected'];
            const statusTag = (status) => 'st-tag st-' + (STATUS_KEYS.includes(status) ? status : 'in_review');

            const iconFor = (status) => {
                const icon = status === 'resolved' ? 'bi-patch-check-fill' : 'bi-geo-alt-fill';
                const html = `<i class="bi ${icon} st-pin-${STATUS_KEYS.includes(status) ? status : 'in_review'} fs-1"></i>`;
                return L.divIcon({
                    className: 'custom-pin',
                    html,
                    iconSize: [36, 36],
                    iconAnchor: [18, 36],
                    popupAnchor: [0, -36]
                });
            };

            // ---------- State ----------
            const els = {
                barangay: document.getElementById('barangayFilter'),
                category: document.getElementById('categoryFilter'),
                search: document.getElementById('searchInput'),
                clear: document.getElementById('clearSearch'),
                form: document.getElementById('searchForm'),
                list: document.getElementById('reportList'),
                status: document.getElementById('mapStatus'),
                reset: document.getElementById('resetFilters'),
                qf: document.getElementById('quickFilters'),
                group: document.getElementById('groupBy'),
                qfCount: document.getElementById('qfCount'),
                updated: document.getElementById('lastUpdated'),
                radios: document.querySelectorAll('input[name="statusFilter"]')
            };
            // `all` holds the reports the server returned for the current filters (GET /map/data does the
            // filtering, search and counting); `counts` holds meta.counts from the same response.
            let all = [];
            let counts = { status: {}, category: {}, barangay: {} };

            // How the sidebar list is grouped: 'date' (default), 'category' or 'none'. Remembered per browser.
            const GROUPS = ['date', 'category', 'none'];
            let groupBy = 'date';
            try {
                const saved = localStorage.getItem('cpMapGroup');
                if (GROUPS.includes(saved)) groupBy = saved;
            } catch (e) { /* storage blocked: keep the default */ }

            const manilaDay = (t) => new Date(t).toLocaleDateString('en-CA', { timeZone: 'Asia/Manila' });
            const dayNumber = (ymd) => {
                const [y, m, d] = ymd.split('-').map(Number);
                return Date.UTC(y, m - 1, d) / 864e5;
            };
            // Date group of a report, by calendar day in Panabo (Asia/Manila).
            const dateGroup = (iso) => {
                const t = Date.parse(iso || '');
                if (isNaN(t)) return { key: 'unknown', label: 'Date unknown' };
                const ago = dayNumber(manilaDay(Date.now())) - dayNumber(manilaDay(t));
                if (ago <= 0) return { key: 'today', label: 'Today' };
                if (ago === 1) return { key: 'yesterday', label: 'Yesterday' };
                if (ago < 7) return { key: 'week', label: 'Last 7 days' };
                if (ago < 30) return { key: 'month', label: 'Last 30 days' };
                const label = new Date(t).toLocaleDateString('en-US', { month: 'long', year: 'numeric', timeZone: 'Asia/Manila' });
                return { key: label, label };
            };
            const categoryGroup = (key) => {
                const k = CATEGORY_LABELS[key] ? key : 'other';
                return { key: k, label: CATEGORY_LABELS[k] || 'Other' };
            };
            const markers = new Map();

            const toggleClear = () => els.clear.classList.toggle('d-none', !els.search.value);

            // Drop control characters (e.g. from pasted text) and cap the length.
            const cleanSearchInput = () => {
                const cleaned = els.search.value.replace(/[\u0000-\u001F\u007F]/g, '').slice(0, 100);
                if (cleaned !== els.search.value) els.search.value = cleaned;
            };

            const barangayPhrase = () => !els.barangay.value ? 'citywide' :
                (els.barangay.value === '__none__' ? 'with no barangay set' : 'in ' + els.barangay.value);

            const currentStatus = () => (document.querySelector('input[name="statusFilter"]:checked') || {})
                .value || 'all';

            // ---------- Filters -> query string (same keys for GET /map/data and the shareable page URL) ----------
            const filterParams = () => {
                const p = new URLSearchParams();
                if (els.barangay.value) p.set('barangay', els.barangay.value);
                if (els.category.value) p.set('category', els.category.value);
                if (currentStatus() !== 'all') p.set('status', currentStatus());
                if (els.search.value.trim()) p.set('q', els.search.value.trim());
                return p;
            };

            const writeUrl = () => {
                const qs = filterParams().toString();
                history.replaceState(null, '', location.pathname + (qs ? '?' + qs : ''));
            };

            // Barangay dropdown: each option shows how many reports it would give (from the server).
            const barangayOptionLabels = new Map([...els.barangay.options].map(o => [o, o.textContent.trim()]));
            const updateBarangayCounts = () => {
                const byName = counts.barangay || {};
                let total = 0;
                Object.values(byName).forEach(n => { total += Number(n) || 0; });
                barangayOptionLabels.forEach((label, option) => {
                    const n = option.value ? Number(byName[option.value] || 0) : total;
                    option.textContent = `${label} (${n})`;
                });
            };

            const readUrl = () => {
                const p = new URLSearchParams(location.search);
                if (p.get('category') && [...els.category.options].some(o => o.value === p.get('category'))) els
                    .category.value = p.get('category');
                if (p.get('barangay') && [...els.barangay.options].some(o => o.value === p.get('barangay'))) els
                    .barangay.value = p.get('barangay');
                const s = p.get('status');
                if (s === 'unrepaired') document.getElementById('showUnrepaired').checked = true;
                if (s === 'solved') document.getElementById('showSolved').checked = true;
                if (p.get('q')) {
                    els.search.value = p.get('q');
                    cleanSearchInput();
                }
            };

            // ---------- Render ----------
            let firstRender = true;

            const render = (fit) => {
                fit = fit !== false;
                toggleClear();
                markerLayer.clearLayers();
                markers.clear();

                // Counts come from the server and ignore the status filter, so each option shows what it would give.
                const sc = counts.status || {};
                document.querySelector('[data-count="all"]').textContent = Number(sc.all || 0);
                document.querySelector('[data-count="unrepaired"]').textContent = Number(sc.unrepaired || 0);
                document.querySelector('[data-count="solved"]').textContent = Number(sc.solved || 0);
                updateBarangayCounts();

                const shown = all;
                const bounds = [];

                // Quick Filter chips: server counts that ignore only the category filter.
                const cc = counts.category || {};
                els.qf.querySelectorAll('.cp-qf-chip').forEach((chip) => {
                    const cat = chip.dataset.cat;
                    const n = Number((cat ? cc[cat] : cc.all) || 0);
                    const active = els.category.value === cat;
                    chip.querySelector('.cp-qf-n').textContent = n;
                    chip.classList.toggle('is-active', active);
                    chip.classList.toggle('is-empty', n === 0 && cat !== '');
                    chip.setAttribute('aria-pressed', active ? 'true' : 'false');
                });
                els.qfCount.textContent = `Showing ${shown.length} report${shown.length === 1 ? '' : 's'} ` +
                    barangayPhrase();

                shown.forEach((r) => {
                    if (!isFinite(r.lat) || !isFinite(r.lng)) return;
                    // A pin opens the details panel straight away (no popup + second click), and the
                    // photos/timeline start loading as soon as a pointer or finger reaches the pin.
                    const m = L.marker([r.lat, r.lng], {
                        icon: iconFor(r.status),
                        title: r.title + ' - ' + (r.barangay || NO_BARANGAY),
                        keyboard: true
                    });
                    m.on('mouseover', () => window.cpPrefetchDetails(r.id));
                    m.on('click', () => window.cpOpenDetails(r.id));
                    m.addTo(markerLayer);
                    markers.set(r.id, m);
                    bounds.push([r.lat, r.lng]);
                });

                if (fit) {
                    if (bounds.length) {
                        map.fitBounds(bounds, {
                            padding: [40, 40],
                            maxZoom: 16,
                            animate: false
                        });
                    } else if (!firstRender) {
                        map.setView(panaboCityCoords, 14, { animate: false });
                    }
                }
                firstRender = false;

                // List
                els.list.innerHTML = '';
                const buildRow = (r) => {
                    const row = document.createElement('div');
                    row.className =
                        'list-group-item report-item px-2 py-2 d-flex justify-content-between align-items-center';
                    row.tabIndex = 0;
                    row.setAttribute('role', 'button');
                    const badge = statusTag(r.status);
                    const reportedOn = fmtDate(r.createdAt);
                    const resolvedOn = r.status === 'resolved' ? fmtDate(r.resolvedAt) : '';
                    const dateLine = [
                        reportedOn ? 'Reported ' + reportedOn : '',
                        resolvedOn ? 'Resolved ' + resolvedOn : ''
                    ].filter(Boolean).join(' • ');
                    row.innerHTML = `
                        <div>
                            <h6 class="mb-0 fw-bold">${esc(r.title)}</h6>
                            <span class="text-muted">${esc(r.barangay || NO_BARANGAY)}${r.landmark ? ' &bull; Near ' + esc(r.landmark) : ''}</span>
                            ${dateLine ? `<span class="d-block text-muted small"><i class="bi bi-calendar-event me-1"></i>${esc(dateLine)}</span>` : ''}
                        </div>
                        <span class="badge ${badge}">${esc(STATUS_LABELS[r.status] || r.status)}</span>`;
                    const go = () => {
                        const m = markers.get(r.id);
                        if (!m) return;
                        map.setView(m.getLatLng(), 17, { animate: false });
                        window.cpOpenDetails(r.id);
                        document.getElementById('leaflet-map').scrollIntoView({
                            behavior: 'smooth',
                            block: 'center'
                        });
                    };
                    row.addEventListener('click', go);
                    row.addEventListener('keydown', (e) => {
                        if (e.key === 'Enter' || e.key === ' ') {
                            e.preventDefault();
                            go();
                        }
                    });
                    return row;
                };

                // The list shows the newest 50 (the server sends newest first); groups keep that order.
                const rows = shown.slice(0, 50);
                if (groupBy === 'none') {
                    rows.forEach((r) => els.list.appendChild(buildRow(r)));
                } else {
                    const groups = new Map();
                    rows.forEach((r) => {
                        const g = groupBy === 'category' ? categoryGroup(r.category) : dateGroup(r.createdAt);
                        if (!groups.has(g.key)) groups.set(g.key, { label: g.label, items: [] });
                        groups.get(g.key).items.push(r);
                    });
                    const ordered = [...groups.entries()];
                    if (groupBy === 'category') {
                        const order = Object.keys(CATEGORY_LABELS);
                        ordered.sort((a, b) => order.indexOf(a[0]) - order.indexOf(b[0]));
                    }
                    ordered.forEach(([, g]) => {
                        const head = document.createElement('h3');
                        head.className = 'report-group-head';
                        head.innerHTML = `<span>${esc(g.label)}</span><span class="report-group-n">${g.items.length}</span>`;
                        els.list.appendChild(head);
                        g.items.forEach((r) => els.list.appendChild(buildRow(r)));
                    });
                }

                // Status line (textContent only, so typed text can never inject HTML)
                const typed = els.search.value.trim();
                const dropdownsOn = els.barangay.value || els.category.value || currentStatus() !== 'all';
                if (shown.length) {
                    els.status.textContent =
                        `Showing ${shown.length} report${shown.length === 1 ? '' : 's'} ${barangayPhrase()}` +
                        (typed ? ` matching "${typed}"` : '') + '.' +
                        (shown.length > 50 ? ' The list shows the first 50; the map shows all.' : '');
                } else if (typed) {
                    els.status.textContent = `No reports match "${typed}".` +
                        (dropdownsOn ?
                            ' Your barangay, category and status filters are also applied. Try "Clear filters".' :
                            ' Try a different street, landmark or barangay.');
                } else {
                    els.status.textContent =
                        'No reports match these filters. Try another barangay or clear the filters.';
                }

                const filtered = els.barangay.value || els.category.value || typed || currentStatus() !== 'all';
                els.reset.classList.toggle('d-none', !filtered);
                writeUrl();
            };

            // ---------- Events ----------
            L.DomEvent.disableClickPropagation(els.qf);
            L.DomEvent.disableScrollPropagation(els.qf);
            els.qf.querySelectorAll('.cp-qf-chip').forEach((chip) => {
                chip.addEventListener('click', () => {
                    els.category.value = chip.dataset.cat;
                    // Show the choice right away; the counts and pins follow from the server.
                    els.qf.querySelectorAll('.cp-qf-chip').forEach((c) => {
                        const on = c === chip;
                        c.classList.toggle('is-active', on);
                        c.setAttribute('aria-pressed', on ? 'true' : 'false');
                    });
                    loadReports(true);
                });
            });
            els.group.querySelectorAll('.cp-group-btn').forEach((btn) => {
                const on = btn.dataset.group === groupBy;
                btn.classList.toggle('is-active', on);
                btn.setAttribute('aria-pressed', on ? 'true' : 'false');
                btn.addEventListener('click', () => {
                    groupBy = btn.dataset.group;
                    try { localStorage.setItem('cpMapGroup', groupBy); } catch (e) { /* not remembered */ }
                    els.group.querySelectorAll('.cp-group-btn').forEach((b) => {
                        b.classList.toggle('is-active', b === btn);
                        b.setAttribute('aria-pressed', b === btn ? 'true' : 'false');
                    });
                    render(false); // same reports, regrouped; the map does not move
                });
            });
            els.barangay.addEventListener('change', () => loadReports(true));
            els.category.addEventListener('change', () => loadReports(true));
            els.radios.forEach(r => r.addEventListener('change', () => loadReports(true)));

            let searchTimer;
            els.search.addEventListener('input', () => {
                cleanSearchInput();
                toggleClear();
                clearTimeout(searchTimer);
                // Ask the server while typing (after a short pause), without moving the map.
                searchTimer = setTimeout(() => loadReports(false), 300);
            });
            els.search.addEventListener('keydown', (e) => {
                if (e.key === 'Escape' && els.search.value) {
                    clearTimeout(searchTimer);
                    els.search.value = '';
                    clearPlace();
                    loadReports(true);
                }
            });
            els.clear.addEventListener('click', () => {
                clearTimeout(searchTimer);
                els.search.value = '';
                clearPlace();
                loadReports(true);
                els.search.focus();
            });

            // ---------- Search button: move the map to the place typed (GET /map/search-place?q=) ----------
            const placeLayer = L.layerGroup().addTo(map);
            const searchBtn = els.form.querySelector('button[type="submit"]');
            let placeRequest = 0;

            const clearPlace = () => placeLayer.clearLayers();

            // null when the place is not found or the lookup fails; the map then falls back to the report pins.
            const findPlace = (text) => text.length < 2 ? Promise.resolve(null) :
                fetch(PLACE_URL + '?q=' + encodeURIComponent(text), {
                    headers: { 'Accept': 'application/json' },
                    credentials: 'same-origin'
                })
                .then((res) => res.ok ? res.json() : null)
                .then((json) => (json && json.place) || null)
                .catch(() => null);

            const showPlace = (place) => {
                clearPlace();
                const at = [Number(place.latitude), Number(place.longitude)];
                const b = Array.isArray(place.bounds) ? L.latLngBounds(place.bounds) : null;
                // A barangay or long street has a real area: show all of it. A single point gets a close zoom.
                if (b && b.isValid() && map.distance(b.getSouthWest(), b.getNorthEast()) > 60) {
                    map.fitBounds(b, { padding: [40, 40], maxZoom: 17, animate: false });
                } else {
                    map.setView(at, 17, { animate: false });
                }
                L.circleMarker(at, {
                    radius: 9,
                    color: '#ffffff',
                    weight: 3,
                    fillColor: '#111412',
                    fillOpacity: 0.9,
                    interactive: false
                }).bindTooltip(String(place.label || '').split(',')[0], {
                    permanent: true,
                    direction: 'top',
                    offset: [0, -10]
                }).addTo(placeLayer);
            };

            els.form.addEventListener('submit', (e) => {
                e.preventDefault();
                clearTimeout(searchTimer);
                cleanSearchInput();
                const typed = els.search.value.trim();
                const mine = ++placeRequest;
                clearPlace();

                if (!typed) {
                    loadReports(true);
                    return;
                }

                searchBtn.disabled = true;
                searchBtn.setAttribute('aria-busy', 'true');

                // Load the matching reports and look up the place at the same time.
                Promise.all([loadReports(false), findPlace(typed)]).then(([, place]) => {
                    if (mine !== placeRequest || els.search.value.trim() !== typed) return; // a newer search won

                    const found = [...markers.values()];
                    if (place) {
                        showPlace(place);
                    } else if (found.length) {
                        map.fitBounds(found.map(m => m.getLatLng()), { padding: [40, 40], maxZoom: 16, animate: false });
                    } else {
                        els.status.textContent = `We could not find "${typed}" in Panabo City. ` +
                            'Try a barangay, street or landmark name.';
                        return;
                    }

                    document.getElementById('leaflet-map').scrollIntoView({
                        behavior: 'smooth',
                        block: 'center'
                    });
                    if (found.length === 1) {
                        const only = found[0];
                        const onlyId = [...markers].find(([, mk]) => mk === only)?.[0];
                        if (onlyId !== undefined) setTimeout(() => window.cpOpenDetails(onlyId), 400);
                    }
                }).finally(() => {
                    if (mine !== placeRequest) return;
                    searchBtn.disabled = false;
                    searchBtn.removeAttribute('aria-busy');
                });
            });
            els.reset.addEventListener('click', () => {
                clearTimeout(searchTimer);
                clearPlace();
                els.barangay.value = '';
                els.category.value = '';
                els.search.value = '';
                document.getElementById('showAll').checked = true;
                loadReports(true);
            });

            // ---------- Load reports: GET /map/data?barangay=&category=&status=&q= ----------
            // The server filters, searches and counts. Only the newest request may update the page,
            // so a slow answer for an old search can never overwrite a newer one.
            let lastSignature = null;
            let loadSeq = 0;
            let loadAbort = null;

            const loadReports = (fit, isPoll) => {
                const seq = ++loadSeq;
                if (loadAbort) loadAbort.abort();
                loadAbort = ('AbortController' in window) ? new AbortController() : null;
                const qs = filterParams().toString();
                if (!isPoll) els.list.setAttribute('aria-busy', 'true');

                return fetch(DATA_URL + (qs ? '?' + qs : ''), {
                        headers: {
                            'Accept': 'application/json'
                        },
                        cache: 'no-store',
                        credentials: 'same-origin',
                        signal: loadAbort ? loadAbort.signal : undefined
                    })
                    .then((res) => {
                        if (res.status === 422) throw new Error('One of the filters is not valid. Try "Clear filters".');
                        if (!res.ok) throw new Error('HTTP ' + res.status);
                        return res.json();
                    })
                    .then((json) => {
                        if (seq !== loadSeq) return false;
                        const rows = Array.isArray(json) ? json : (json.data || []);
                        // Only reports with usable coordinates inside Panabo City are shown, so the map, list and counts agree.
                        const next = rows.map(normalize).filter(r =>
                            isFinite(r.lat) && isFinite(r.lng) && CITY_BOUNDS.contains([r.lat, r.lng]));
                        const nextCounts = (json.meta && json.meta.counts) || { status: {}, category: {}, barangay: {} };
                        const signature = qs + '#' + JSON.stringify(nextCounts) + '#' +
                            next.map(r => r.id + ':' + r.status + ':' + r.barangay).join('|');
                        const stamp = (json.meta && json.meta.generated_at) ? new Date(json.meta.generated_at) :
                            new Date();
                        els.updated.textContent = 'Updated ' + (isNaN(stamp) ? '' : stamp.toLocaleTimeString(
                            'en-PH', {
                                hour: 'numeric',
                                minute: '2-digit'
                            }));
                        if (isPoll && signature === lastSignature) return true; // nothing changed, keep the open popup
                        lastSignature = signature;
                        all = next;
                        counts = nextCounts;
                        render(fit || firstRender);
                        return true;
                    })
                    .catch((err) => {
                        if (err.name === 'AbortError' || seq !== loadSeq) return false;
                        console.error('Map data failed to load', err);
                        if (firstRender) {
                            els.list.innerHTML = '';
                            els.qfCount.textContent = 'Reports could not be loaded.';
                            els.status.textContent = 'The map data could not be loaded (' + err.message + ').';
                        } else if (!isPoll) {
                            els.status.textContent = 'The map could not be updated (' + err.message +
                                '). Check your connection and try again.';
                        }
                        return false;
                    })
                    .finally(() => {
                        if (seq === loadSeq) els.list.removeAttribute('aria-busy');
                    });
            };

            // ---------- Details modal: GET /map/reports/{id} (photos + public timeline) ----------
            const detailsModalEl = document.getElementById('detailsModal');
            let detailRequest = 0;

            // Set an image source, and show a "Photo not available" picture if the file is missing.
            const setPhoto = (img, src) => {
                img.onerror = () => {
                    img.onerror = null;
                    img.src = NO_IMAGE;
                };
                img.src = src || NO_IMAGE;
            };

            const badgeClass = statusTag;

            // Detail responses are kept for 60 s so a pin that was hovered (or opened before) shows at once.
            const DETAIL_TTL_MS = 60000;
            const detailCache = new Map(); // id -> { at, promise }
            const fetchDetail = (id) => {
                const key = Number(id);
                const hit = detailCache.get(key);
                if (hit && Date.now() - hit.at < DETAIL_TTL_MS) return hit.promise;
                const promise = fetch(DETAIL_URL.replace(':id', key), {
                        headers: { 'Accept': 'application/json' },
                        credentials: 'same-origin'
                    })
                    .then((res) => {
                        if (!res.ok) throw new Error(res.status === 404 ? 'This report is no longer public.' :
                            'Could not load details (HTTP ' + res.status + ').');
                        return res.json();
                    });
                promise.catch(() => detailCache.delete(key));
                detailCache.set(key, { at: Date.now(), promise });
                return promise;
            };
            // Warm the cache and the browser's image cache before the panel opens.
            window.cpPrefetchDetails = (id) => {
                fetchDetail(id).then((d) => {
                    [d.photos && d.photos.before, d.photos && d.photos.after].filter(Boolean).forEach((src) => {
                        new Image().src = src;
                    });
                }).catch(() => {});
            };

            window.cpOpenDetails = (id) => {
                const r = all.find(x => Number(x.id) === Number(id));
                if (!r || !detailsModalEl || typeof bootstrap === 'undefined') return;
                const q = (sel) => detailsModalEl.querySelector(sel);
                const mine = ++detailRequest;

                // Fill what the map already knows, then load photos + timeline.
                q('#dmTitle').textContent = r.title + ' - ' + (r.barangay ||
                    NO_BARANGAY);
                const badge = q('#dmStatus');
                badge.textContent = STATUS_LABELS[r.status] || r.status;
                badge.className = 'badge mt-1 ' + badgeClass(r.status);
                q('#dmLocation').textContent = [r.details, r.landmark ? 'Near ' + r.landmark : ''].filter(Boolean)
                    .join(' - ') || 'Panabo City';
                q('#dmReported').textContent = fmtDate(r.createdAt) || '-';
                q('#dmResolved').textContent = r.status === 'resolved' ? (fmtDate(r.resolvedAt) || '-') : 'Not yet';
                q('#dmCrew').textContent = '-';
                const track = q('#dmTrack');
                track.textContent = r.reference || '-';
                track.href = r.reference ? TRACK_URL + '?code=' + encodeURIComponent(r.reference) : '#';
                q('#dmStreet').href = 'https://www.google.com/maps/@?api=1&map_action=pano&viewpoint=' +
                    Number(r.lat) + ',' + Number(r.lng);
                q('#dmBefore').removeAttribute('src');
                q('#dmAfter').classList.add('d-none');
                q('#dmAfterNone').classList.remove('d-none');
                q('#dmTimeline').innerHTML = '';
                const loading = q('#dmLoading');
                const skel = q('#dmSkel');
                // The words are for screen readers; everyone else sees the timeline skeleton.
                loading.textContent = 'Loading details...';
                loading.classList.remove('d-none');
                loading.classList.add('visually-hidden');
                skel.hidden = false;
                const settle = () => {
                    skel.hidden = true;
                    loading.classList.remove('visually-hidden');
                };

                bootstrap.Modal.getOrCreateInstance(detailsModalEl).show();

                fetchDetail(id)
                    .then((d) => {
                        if (mine !== detailRequest) return;
                        settle();
                        setPhoto(q('#dmBefore'), d.photos && d.photos.before);
                        const after = q('#dmAfter');
                        const none = q('#dmAfterNone');
                        if (d.photos && d.photos.after) {
                            setPhoto(after, d.photos.after);
                            after.classList.remove('d-none');
                            none.classList.add('d-none');
                        } else {
                            q('#dmAfterText').textContent = d.after_state === 'awaiting_verification' ?
                                'The crew sent a repair photo. It will appear here once the City verifies it.' :
                                'The after photo will appear here once the repair is finished and verified.';
                        }
                        q('#dmCrew').textContent = d.assigned_unit || 'Not yet assigned';

                        const list = q('#dmTimeline');
                        const rows = d.timeline || [];
                        list.innerHTML = '';
                        rows.forEach((u, i) => {
                            const li = document.createElement('li');
                            li.className = 'dm-tl-item' + (i === rows.length - 1 ? ' is-current' : '');
                            const title = document.createElement('div');
                            title.className = 'fw-semibold text-dark';
                            title.textContent = u.title || (STATUS_LABELS[u.status] || 'Update');
                            const meta = document.createElement('div');
                            meta.className = 'text-muted';
                            meta.textContent = fmtDate(u.created_at) + (u.note ? ' - ' + u.note : '');
                            li.append(title, meta);
                            list.appendChild(li);
                        });
                        loading.textContent = 'No updates yet.';
                        loading.classList.toggle('d-none', rows.length > 0);
                    })
                    .catch((err) => {
                        if (mine !== detailRequest) return;
                        settle();
                        setPhoto(q('#dmBefore'), null);
                        loading.textContent = err.message;
                    });
            };

            readUrl();
            loadReports(true);
            setInterval(() => {
                if (document.visibilityState === 'visible') loadReports(false, true);
            }, POLL_MS);
            document.addEventListener('visibilitychange', () => {
                if (document.visibilityState === 'visible') loadReports(false, true);
            });
        });
    </script>

</body>

</html>