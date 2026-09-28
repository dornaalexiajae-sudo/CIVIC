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


    {{-- Brand colors now live once in styles.css (imported by app.css).
         This page previously redeclared them locally with different
         values (#198754 green instead of the site's #16804a, etc.) —
         that's why Map looked like it belonged to a different palette
         than Home/FAQ/Report. --cp-green* below is map-specific
         (used only for map markers/highlights), so it stays local. --}}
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
.photo-box{height:100px;background:#f1f5f9;border:2px dashed #cbd5e1;display:flex;align-items:center;justify-content:center;border-radius:.375rem;transition:var(--map-transition)}
.photo-box:hover{border-color:var(--map-green);background:rgba(16,185,129,.05)}
.section-gray.py-5{padding-top:clamp(2.6rem,5vw,4rem)!important;padding-bottom:clamp(2.6rem,5vw,4rem)!important}
.section-gray .card{padding:1.25rem!important}
.section-gray h5{letter-spacing:-.02em}
.section-gray .list-group-item{border-color:#edf1ed}
.section-gray .list-group-item:last-child{border-bottom:0}
.section-gray .list-group-item h6{color:#223329}
.section-gray .badge{white-space:nowrap}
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
 .section-light .col-lg-5.d-flex{align-items:flex-start!important;flex-direction:column}
 .section-light .col-lg-5.d-flex .form-select{width:100%}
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
                            <form class="row g-2 align-items-center" action="#" method="GET" onsubmit="event.preventDefault();">
                                <div class="col-sm-8">
                                    <input type="text" id="searchInput" class="form-control" placeholder="Search Barangay / Pole ID (e.g. Brgy. New Pandan or P-402)...">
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
                        <div class="col-lg-7 d-flex flex-wrap align-items-center gap-3">
                            <span class="fw-bold text-dark small">Filter Status:</span>
                            <div class="form-check form-check-inline mb-0">
                                <input class="form-check-input" type="radio" name="statusFilter" id="showAll" checked>
                                <label class="form-check-label fw-semibold text-dark" for="showAll">Show All (23)</label>
                            </div>
                            <div class="form-check form-check-inline mb-0">
                                <input class="form-check-input" type="radio" name="statusFilter" id="showUnrepaired">
                                <label class="form-check-label fw-bold text-warning" for="showUnrepaired">
                                    <i class="bi bi-geo-alt-fill me-1"></i>Unrepaired / Pending (15)
                                </label>
                            </div>
                            <div class="form-check form-check-inline mb-0">
                                <input class="form-check-input" type="radio" name="statusFilter" id="showSolved">
                                <label class="form-check-label fw-bold text-success" for="showSolved">
                                    <i class="bi bi-patch-check-fill me-1"></i>Solved (8)
                                </label>
                            </div>
                        </div>
                        <div class="col-lg-5 d-flex align-items-center gap-2 justify-content-lg-end">
                            <span class="fw-bold text-dark small text-nowrap">Hazard Category:</span>
                            <select class="form-select form-select-sm border-secondary-subtle">
                                <option selected>All Categories</option>
                                <option value="streetlights">Broken Streetlights</option>
                                <option value="drainage">Clogged/Damaged Drainage</option>
                                <option value="roads">Uneven/Damaged Roads</option>
                                <option value="trees">Fallen/Hazardous Trees</option>
                                <option value="calamity">Calamity Debris/Floods</option>
                                <option value="other">Other Hazards & Concerns</option>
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
                    <x-map-glass-overlay />
                </div>
            </div>
        </section>

        <!-- SECTION 3: MAP LEGEND & RECENT ACTIVITY (GRAY SECTION TRANSITION) -->
        <section class="section-gray py-5">
            <div class="container">
                <div class="row g-4">
                    <div class="col-md-5">
                        <div class="card interactive-card shadow-sm border-0 h-100 bg-white p-3">
                            <h5 class="fw-bold text-dark mb-3"><i class="bi bi-info-circle text-success me-2"></i>Map Legend</h5>
                            <ul class="list-group list-group-flush small">
                                <li class="list-group-item d-flex align-items-center px-2 py-2">
                                    <i class="bi bi-geo-alt-fill text-warning fs-5 me-3"></i>
                                    <div>
                                        <strong>Amber Pin:</strong> Reported / Unrepaired Hazard
                                    </div>
                                </li>
                                <li class="list-group-item d-flex align-items-center px-2 py-2">
                                    <i class="bi bi-patch-check-fill text-success fs-5 me-3"></i>
                                    <div>
                                        <strong>Green Pin:</strong> Repaired with Proof-of-Repair Photo
                                    </div>
                                </li>
                                <li class="list-group-item d-flex align-items-center px-2 py-2">
                                    <i class="bi bi-clock-history text-info fs-5 me-3"></i>
                                    <div>
                                        <strong>Clock Icon:</strong> SLA Countdown Active (In Progress)
                                    </div>
                                </li>
                            </ul>
                        </div>
                    </div>

                    <div class="col-md-7">
                        <div class="card interactive-card shadow-sm border-0 h-100 bg-white p-3">
                            <h5 class="fw-bold text-dark mb-3"><i class="bi bi-activity text-success me-2"></i>Recently Resolved Nearby</h5>
                            <div class="list-group list-group-flush small">
                                <div class="list-group-item px-2 py-2 d-flex justify-content-between align-items-center">
                                    <div>
                                        <h6 class="mb-0 fw-bold">Pole #P-402 LED Replacement</h6>
                                        <span class="text-muted">Brgy. New Pandan • Tech Team Alpha</span>
                                    </div>
                                    <span class="badge bg-success-subtle text-success border border-success">Solved</span>
                                </div>
                                <div class="list-group-item px-2 py-2 d-flex justify-content-between align-items-center">
                                    <div>
                                        <h6 class="mb-0 fw-bold">Canal Debris Clearing</h6>
                                        <span class="text-muted">Brgy. San Francisco • CENRO Crew</span>
                                    </div>
                                    <span class="badge bg-success-subtle text-success border border-success">Solved</span>
                                </div>
                                <div class="list-group-item px-2 py-2 d-flex justify-content-between align-items-center">
                                    <div>
                                        <h6 class="mb-0 fw-bold">Tree Branch Trimming</h6>
                                        <span class="text-muted">Brgy. Sto. Niño • CDRRMO Dispatch</span>
                                    </div>
                                    <span class="badge bg-success-subtle text-success border border-success">Solved</span>
                                </div>
                            </div>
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

    <!-- Leaflet Map Initialization Script -->
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            // Panabo City Coordinates: [Latitude, Longitude]
            const panaboCityCoords = [7.3072, 125.6841];

            // Initialize Leaflet Map
            const map = L.map('leaflet-map', {
                center: panaboCityCoords,
                zoom: 14,
                zoomControl: true
            });

            // CartoDB Tile Layer (Clean vector style matching palette)
            const tileLayer = L.tileLayer('https://{s}.basemaps.cartocdn.com/rastertiles/voyager/{z}/{x}/{y}{r}.png', {
                attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors &copy; <a href="https://carto.com/attributions">CARTO</a>',
                subdomains: 'abcd',
                maxZoom: 19
            }).addTo(map);
            tileLayer.on('load', () => window.cpMapLoaded());

            // Ensure tile sizing updates correctly after layout and viewport changes
            setTimeout(() => {
                map.invalidateSize();
            }, 200);
            if ('ResizeObserver' in window) {
                const mapResizeObserver = new ResizeObserver(() => map.invalidateSize());
                mapResizeObserver.observe(document.getElementById('leaflet-map'));
            } else {
                let mapResizeTimer;
                window.addEventListener('resize', () => {
                    window.clearTimeout(mapResizeTimer);
                    mapResizeTimer = window.setTimeout(() => map.invalidateSize(), 120);
                });
            }

            // Custom Leaflet Icons using Bootstrap Icons
            const solvedIcon = L.divIcon({
                className: 'custom-pin',
                html: `<i class="bi bi-patch-check-fill text-success fs-1"></i>`,
                iconSize: [36, 36],
                iconAnchor: [18, 36],
                popupAnchor: [0, -36]
            });

            const unrepairedIcon1 = L.divIcon({
                className: 'custom-pin',
                html: `<div class="text-center"><i class="bi bi-geo-alt-fill text-warning fs-1"></i><span class="badge bg-dark text-white d-block small" style="font-size: 0.65rem;">Clogged Drain</span></div>`,
                iconSize: [80, 50],
                iconAnchor: [40, 36],
                popupAnchor: [0, -36]
            });

            const unrepairedIcon2 = L.divIcon({
                className: 'custom-pin',
                html: `<div class="text-center"><i class="bi bi-geo-alt-fill text-warning fs-1"></i><span class="badge bg-dark text-white d-block small" style="font-size: 0.65rem;">Tree Hazard</span></div>`,
                iconSize: [80, 50],
                iconAnchor: [40, 36],
                popupAnchor: [0, -36]
            });

            // Popup HTML Template for Solved Item
            const solvedPopupContent = `
                <div class="card border-0">
                    <div class="card-header bg-dark text-white d-flex justify-content-between align-items-center py-2 border-bottom border-success">
                        <span class="fw-bold small"><i class="bi bi-ticket-perforated me-1 text-success"></i>#CVC-2026-089</span>
                        <span class="badge bg-success">SOLVED & VERIFIED</span>
                    </div>
                    <div class="card-body p-2 text-dark">
                        <p class="small mb-1"><strong>Location:</strong> Pole #P-402, Brgy. New Pandan</p>
                        <p class="small mb-2"><strong>Category:</strong> Broken Streetlight</p>

                        <div class="row g-1 mb-2 text-center">
                            <div class="col-6">
                                <span class="d-block text-muted text-uppercase fw-bold" style="font-size: 0.65rem;">Report Photo</span>
                                <div class="photo-box text-secondary">
                                    <div class="p-1">
                                        <i class="bi bi-camera me-1"></i>
                                        <small class="d-block" style="font-size: 0.6rem;">Broken LED</small>
                                    </div>
                                </div>
                            </div>
                            <div class="col-6">
                                <span class="d-block text-success text-uppercase fw-bold" style="font-size: 0.65rem;">Proof of Repair</span>
                                <div class="photo-box text-success bg-success-subtle border-success">
                                    <div class="p-1">
                                        <i class="bi bi-check-circle me-1"></i>
                                        <small class="d-block" style="font-size: 0.6rem;">New LED Module</small>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="bg-light p-2 rounded border small">
                            <p class="mb-0 text-muted" style="font-size: 0.7rem;"><strong>Repaired By:</strong> Tech Team Alpha</p>
                            <p class="mb-1 text-muted" style="font-size: 0.7rem;"><strong>Date:</strong> Sept 11, 2026</p>
                            <button onclick="window.cpOpenDrawer()" class="btn btn-sm btn-success w-100 fw-bold" style="font-size:.72rem">View Full Details</button>
                        </div>
                    </div>
                </div>
            `;

            // Adding Pins to Leaflet Map
            L.marker([7.3120, 125.6810], {
                    icon: unrepairedIcon1
                })
                .addTo(map)
                .bindPopup('<b>Brgy. San Francisco</b><br>Clogged Drainage reported.<br><button onclick="window.cpOpenDrawer()" class="btn btn-sm btn-success mt-2">View Details</button>');

            L.marker([7.3020, 125.6890], {
                    icon: unrepairedIcon2
                })
                .addTo(map)
                .bindPopup('<b>Brgy. Sto. Niño</b><br>Hazardous tree branch trimming needed.<br><button onclick="window.cpOpenDrawer()" class="btn btn-sm btn-success mt-2">View Details</button>');

            const solvedPin = L.marker([7.3072, 125.6841], {
                    icon: solvedIcon
                })
                .addTo(map)
                .bindPopup(solvedPopupContent);
                

            // Open the solved pin popup automatically on page load
            solvedPin.openPopup();
        });
    </script>

    <!-- SLIDE-OVER DETAIL DRAWER -->
    <x-detail-drawer />
</body>

</html>