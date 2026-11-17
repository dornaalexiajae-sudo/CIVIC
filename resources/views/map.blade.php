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
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css"
        integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY=" crossorigin="" />

    {{-- Brand colors live once in styles.css (imported by app.css).
         --map-green* below is map-specific (markers/highlights), so it stays local. --}}
    <style>
        /* Map-only rules. Shared rules (body, scrollbar, buttons, forms, navbar, footer, reveal) live in styles.css */
        :root {
            --map-green: #111412;
            --map-green-dark: #111412;
            --map-green-glow: rgba(17, 20, 18, .17);
            --map-transition: background-color .25s ease, border-color .25s ease, color .25s ease, box-shadow .25s ease, transform .25s cubic-bezier(.2, .7, .25, 1)
        }

        .section-light {
            background: #fff
        }

        .section-gray {
            background: #f4f5f3
        }

        .section-dark-accent {
            background: linear-gradient(145deg, #111412 0%, #111412 58%, #111412 100%);
            border-top: 2px solid var(--map-green);
            border-bottom: 2px solid var(--map-green)
        }

        .section-light,
        .section-gray,
        .section-dark-accent {
            transition: background-color .25s ease
        }

        .section-light>.container>.interactive-card {
            padding: 1.25rem !important
        }

        .section-light h4,
        .section-light h1.h4 {
            letter-spacing: -.025em
        }

        .section-light p {
            line-height: 1.5
        }

        .form-check-input {
            width: 1.05rem;
            height: 1.05rem;
            margin-top: .2rem
        }

        .form-check-label {
            cursor: pointer
        }

        .btn-green {
            min-height: 43px;
            border-radius: 9px;
            font-weight: 700;
            background: var(--map-green);
            color: #fff;
            border: 1px solid var(--map-green);
            transition: var(--map-transition)
        }

        .btn-green:hover {
            background: var(--map-green-dark);
            border-color: var(--map-green-dark);
            color: #fff;
            box-shadow: 0 4px 12px var(--map-green-glow)
        }

        .section-dark-accent.py-5 {
            padding-top: clamp(1.3rem, 3vw, 2.2rem) !important;
            padding-bottom: clamp(1.3rem, 3vw, 2.2rem) !important
        }

        .map-wrapper {
            position: relative;
            border: 5px solid rgba(255, 255, 255, .94);
            border-radius: 18px;
            background: #eaece9;
            box-shadow: 0 24px 54px rgba(0, 0, 0, .22) !important;
            overflow: hidden;
            transition: box-shadow .25s ease
        }

        .map-wrapper:hover #leaflet-map {
            border-color: var(--map-green)
        }

        #leaflet-map {
            height: clamp(440px, 68vh, 680px);
            width: 100%;
            border-radius: 13px;
            background: #e5ece5;
            z-index: 1;

        }

        /* Popup buttons: no lift on hover, so they don't slide out from under the cursor */
        .leaflet-popup-content .btn {
            transition: background-color .2s ease, color .2s ease, border-color .2s ease;
        }

        .leaflet-popup-content .btn:hover,
        .leaflet-popup-content .btn:focus-visible {
            transform: none !important;
            box-shadow: none !important;
        }

        /* Stop the reveal animation from keeping the map on a moving layer once it has appeared */
        .js-reveal .section-reveal.is-visible,
        .js-reveal .section-reveal.is-visible .cascade-item {
            will-change: auto !important;
        }

        .js-reveal .section-reveal.is-visible .map-wrapper.cascade-item {
            transform: none;
        }

        .leaflet-container {
            font: inherit
        }

        .leaflet-control-zoom a {
            color: #173d2a !important;
            background: #fff !important;
            border-color: #e0e8e0 !important
        }

        .leaflet-control-zoom a:hover {
            color: #fff !important;
            background: var(--map-green) !important
        }

        /* Touch: 44px tap targets for zoom buttons and quick-filter chips (audit U13). */
        @media (pointer: coarse) {
            .leaflet-touch .leaflet-control-zoom a {
                width: 44px;
                height: 44px;
                line-height: 44px;
                font-size: 22px
            }

            .cp-qf-chip {
                min-height: 44px;
                padding-top: .5rem;
                padding-bottom: .5rem
            }
        }

        /* Bootstrap's .text-warning (#ffc107) is ~1.6:1 on white; amber-700 is ~5:1. */
        .text-unrepaired {
            color: #b45309
        }

        .leaflet-control-attribution {
            font-size: 10px
        }

        .leaflet-popup-content-wrapper {
            background: #fff;
            border-radius: 13px;
            padding: 0;
            overflow: hidden;
            border: 1px solid rgba(0, 0, 0, .1);
            box-shadow: 0 10px 25px -5px rgba(0, 0, 0, .3)
        }

        .leaflet-popup-content {
            margin: 0 !important;
            width: 320px !important;
            max-width: calc(100vw - 90px)
        }

        .leaflet-popup-content .card {
            border-radius: 12px;
            overflow: hidden
        }

        .leaflet-popup-content .card-header {
            border-radius: 0 !important
        }

        .leaflet-popup-tip {
            background: #fff
        }

        .leaflet-popup-close-button {
            z-index: 2
        }

        /* Leaflet positions pins with transform, so never transition or transform the pin itself */
        .custom-pin {
            display: flex;
            align-items: center;
            justify-content: center;
            filter: drop-shadow(0 3px 5px rgba(12, 31, 19, .2));
        }

        .custom-pin i {
            display: block;
            transform-origin: 50% 100%;
            transition: transform .2s ease;
        }

        .custom-pin:hover i {
            transform: translateY(-2px) scale(1.08);
        }

        /* "This is Panabo City" badge (top right of the map) */
        .cp-city-badge {
            display: flex;
            align-items: center;
            gap: .4rem;
            padding: .4rem .85rem;
            border-radius: 999px;
            background: #fff;
            color: #111412;
            border: 2px solid var(--map-green);
            box-shadow: 0 6px 16px rgba(0, 0, 0, .22);
            font-size: .8rem;
            font-weight: 800;
            line-height: 1.2;
            white-space: nowrap
        }

        .cp-city-badge i {
            color: var(--map-green)
        }

        @media (max-width:575.98px) {
            .cp-city-badge {
                font-size: .7rem;
                padding: .3rem .65rem
            }
        }

        .section-gray.py-5 {
            padding-top: clamp(2.6rem, 5vw, 4rem) !important;
            padding-bottom: clamp(2.6rem, 5vw, 4rem) !important
        }

        .section-gray .card {
            padding: 1.25rem !important
        }

        .section-gray h5 {
            letter-spacing: -.02em
        }

        .section-gray .list-group-item {
            border-color: #eff0ee
        }

        .section-gray .list-group-item:last-child {
            border-bottom: 0
        }

        .section-gray .list-group-item h6 {
            color: #111412
        }

        .section-gray .badge {
            white-space: nowrap
        }

        /* Barangay filter + report list */
        .report-list {
            max-height: 320px;
            overflow-y: auto
        }

        .report-item {
            cursor: pointer;
            transition: background-color .15s ease
        }

        .report-item:hover,
        .report-item:focus-visible {
            background: #f4f5f3;
            outline: none
        }

        .map-status {
            min-height: 1.4em
        }

        .btn-reset {
            border: 0;
            background: none;
            color: var(--map-green-dark);
            font-weight: 600;
            padding: 0;
            text-decoration: underline
        }

        /* Search box clear button */
        .cp-search-clear {
            position: absolute;
            top: 50%;
            right: 10px;
            transform: translateY(-50%);
            border: 0;
            background: none;
            color: #708078;
            padding: 4px 6px;
            line-height: 1;
            border-radius: 6px
        }

        .cp-search-clear:hover {
            color: #111412;
            background: #f0f1f0
        }

        /* Before / after photos in the details modal */
        .dm-photo {
            width: 100%;
            aspect-ratio: 4 / 3;
            object-fit: cover;
            background: #f0f1f0
        }

        .dm-timeline {
            position: relative;
            padding-left: 1.25rem;
        }

        .dm-timeline::before {
            content: "";
            position: absolute;
            left: .35rem;
            top: .35rem;
            bottom: .35rem;
            width: 2px;
            background: #d9dbd7;
        }

        .dm-tl-item {
            position: relative;
            padding-bottom: .75rem;
        }

        .dm-tl-item::before {
            content: "";
            position: absolute;
            left: -1.15rem;
            top: .3rem;
            width: .7rem;
            height: .7rem;
            border-radius: 50%;
            background: #fff;
            border: 2px solid #111412;
        }

        .dm-tl-item.is-current::before {
            background: #111412;
        }

        /* Quick Filters overlay on the map */
        .cp-qf {
            position: absolute;
            top: 14px;
            left: 14px;
            z-index: 1000;
            width: min(300px, calc(100% - 28px));
            padding: 14px 16px 16px;
            border-radius: 16px;
            background: rgba(28, 33, 30, .86);
            backdrop-filter: blur(10px);
            -webkit-backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, .14);
            box-shadow: 0 12px 30px rgba(0, 0, 0, .28);
            color: #fff
        }

        .cp-qf-head {
            font-weight: 800;
            font-size: 1rem;
            display: flex;
            align-items: center;
            gap: .5rem
        }

        .cp-qf-head i {
            color: #ffc414
        }

        .cp-qf-count {
            margin: .25rem 0 .75rem;
            font-size: .85rem;
            color: rgba(255, 255, 255, .72)
        }

        .cp-qf-chips {
            display: flex;
            flex-wrap: wrap;
            gap: .45rem
        }

        .cp-qf-chip {
            display: inline-flex;
            align-items: center;
            gap: .4rem;
            padding: .38rem .8rem;
            border-radius: 999px;
            border: 1px solid rgba(255, 255, 255, .18);
            background: rgba(255, 255, 255, .08);
            color: #fff;
            font-size: .8rem;
            font-weight: 700;
            line-height: 1.2;
            cursor: pointer;
            transition: background-color .15s ease, color .15s ease, border-color .15s ease
        }

        .cp-qf-chip:hover {
            background: rgba(255, 255, 255, .18)
        }

        .cp-qf-chip:focus-visible {
            outline: 2px solid #ffc414;
            outline-offset: 2px
        }

        .cp-qf-chip.is-active {
            background: #ffc414;
            border-color: #ffc414;
            color: #111412
        }

        .cp-qf-chip.is-empty:not(.is-active) {
            opacity: .5
        }

        .cp-qf-n {
            font-weight: 600;
            font-size: .72rem;
            opacity: .75
        }

        .cp-more-filters {
            min-height: 44px;
            font-weight: 600
        }

        @media (max-width:575.98px) {
            /* Phones: only the chip row sits on the map, so most of the map stays visible. */
            .cp-qf {
                top: 8px;
                left: 8px;
                width: calc(100% - 16px);
                padding: 6px;
                border-radius: 14px
            }

            .cp-qf-head,
            .cp-city-badge {
                display: none
            }

            .cp-qf-count {
                position: absolute;
                width: 1px;
                height: 1px;
                overflow: hidden;
                clip: rect(0 0 0 0);
                white-space: nowrap
            }

            .cp-qf-chips {
                flex-wrap: nowrap;
                overflow-x: auto;
                padding-bottom: 2px
            }

            .cp-qf-chip {
                flex: 0 0 auto
            }
        }

        @media (max-width:767.98px) {
            .section-light>.container>.interactive-card {
                padding: 1rem !important
            }

            .section-dark-accent.py-5 {
                padding: 1rem 0 !important
            }

            #leaflet-map {
                height: clamp(410px, 64vh, 570px);
                border-radius: 11px
            }

            .map-wrapper {
                border-width: 4px;
                border-radius: 15px
            }
        }

        @media (max-width:575.98px) {
            .section-light .row.g-3 {
                row-gap: .75rem !important
            }

            .section-light .form-check-inline {
                margin-right: .55rem
            }

            .section-light .form-check-label {
                font-size: .83rem
            }

            #leaflet-map {
                height: clamp(390px, 59vh, 500px)
            }

            .leaflet-popup-content {
                width: 260px !important;
                max-width: calc(100vw - 88px)
            }

            .section-gray .list-group-item {
                gap: .6rem
            }

            .section-gray .list-group-item h6 {
                font-size: .9rem
            }

            .section-gray .list-group-item span.text-muted {
                font-size: .77rem
            }
        }

        .picker-pin {
            display: flex;
            align-items: center;
            justify-content: center;
            filter: drop-shadow(0 3px 5px rgba(12, 31, 19, .3))
        }

        .picker-pin i {
            font-size: 2.4rem;
            color: #dc3545;
            line-height: 1
        }

        /* Calm mode: sections and cards fade in but no longer slide sideways */
        .js-reveal .section-reveal,
        .js-reveal .section-reveal .cascade-item {
            transform: none !important;
            transition: opacity .4s ease !important;
        }

        /* When the details modal opens, Bootstrap hides the page scrollbar and its slot turns
           into a bright empty strip on the right. Paint that slot the same dark green as the scrollbar track. */
        html:has(body.modal-open) {
            background-color: #111412;
        }

        body.modal-open {
            padding-right: 0 !important;
        }
    </style>
    <x-basemap-script />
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
                            <h1 class="h4 fw-bold text-dark mb-1">Hazard and repair map</h1>
                            <p class="text-muted small mb-0">Every reported hazard in Panabo City, from first report to confirmed fix.</p>
                        </div>
                        <div class="col-md-8">
                            <form id="searchForm" class="row g-2 align-items-center" action="#" method="GET"
                                role="search">
                                <div class="col-8">
                                    <div class="position-relative">
                                        <input type="text" id="searchInput" class="form-control pe-5"
                                            placeholder="Search street, landmark, or barangay (e.g. Cacao)..."
                                            autocomplete="off" maxlength="100" aria-label="Search reports">
                                        <button type="button" id="clearSearch" class="cp-search-clear d-none"
                                            aria-label="Clear search"><i class="bi bi-x-lg"></i></button>
                                    </div>
                                </div>
                                <div class="col-4">
                                    <button type="submit" class="btn btn-green w-100 fw-semibold">
                                        <i class="bi bi-search me-1"></i> Search
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>

                    <!-- Phones: status/barangay/category fold away so the map is reachable; always open from md up. -->
                    <button class="btn btn-outline-secondary w-100 mt-3 d-md-none cp-more-filters" type="button"
                        data-bs-toggle="collapse" data-bs-target="#mapMoreFilters" aria-expanded="false"
                        aria-controls="mapMoreFilters">
                        <i class="bi bi-sliders me-1"></i> More filters
                    </button>

                    <div class="collapse d-md-block" id="mapMoreFilters">
                    <hr class="my-3 text-secondary opacity-25">

                    <div class="row g-3 align-items-center">
                        <div class="col-lg-6 d-flex flex-wrap align-items-center gap-3">
                            <span class="fw-bold text-dark small">Filter Status:</span>
                            <div class="form-check form-check-inline mb-0">
                                <input class="form-check-input" type="radio" name="statusFilter" id="showAll"
                                    value="all" checked>
                                <label class="form-check-label fw-semibold text-dark" for="showAll">Show All (<span
                                        data-count="all">0</span>)</label>
                            </div>
                            <div class="form-check form-check-inline mb-0">
                                <input class="form-check-input" type="radio" name="statusFilter" id="showUnrepaired"
                                    value="unrepaired">
                                <label class="form-check-label fw-bold text-unrepaired" for="showUnrepaired">
                                    <i class="bi bi-geo-alt-fill me-1"></i>Unrepaired (<span
                                        data-count="unrepaired">0</span>)
                                </label>
                            </div>
                            <div class="form-check form-check-inline mb-0">
                                <input class="form-check-input" type="radio" name="statusFilter" id="showSolved"
                                    value="solved">
                                <label class="form-check-label fw-bold text-fixed" for="showSolved">
                                    <i class="bi bi-patch-check-fill me-1"></i>Solved (<span
                                        data-count="solved">0</span>)
                                </label>
                            </div>
                        </div>
                        <div class="col-lg-3 d-flex align-items-center gap-2">
                            <label for="barangayFilter"
                                class="fw-bold text-dark small text-nowrap mb-0">Barangay:</label>
                            <select id="barangayFilter" class="form-select form-select-sm border-secondary-subtle">
                                <option value="">All Barangays</option>
                                @foreach ($barangayList as $name)
                                    <option value="{{ $name }}" @selected(request('barangay') === $name)>{{ $name }}
                                    </option>
                                @endforeach
                                <option value="__none__" @selected(request('barangay') === '__none__')>Barangay not specified</option>
                            </select>
                        </div>
                        <div class="col-lg-3 d-flex align-items-center gap-2">
                            <label for="categoryFilter"
                                class="fw-bold text-dark small text-nowrap mb-0">Category:</label>
                            <select id="categoryFilter" class="form-select form-select-sm border-secondary-subtle">
                                <option value="">All Categories</option>
                                @foreach ($categoryLabels as $key => $label)
                                    <option value="{{ $key }}" @selected(request('category') === $key)>{{ $label }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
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
                    <div id="quickFilters" class="cp-qf" role="group"
                        aria-label="Quick filters by hazard category">
                        <div class="cp-qf-head"><i class="bi bi-funnel-fill"></i> Quick Filters</div>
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
                </div>
            </div>
        </section>

        <!-- SECTION 3: MAP LEGEND & MATCHING REPORTS (GRAY SECTION TRANSITION) -->
        <section class="section-gray py-5">
            <div class="container">
                <div class="row g-4">
                    <div class="col-md-5">
                        <div class="card interactive-card shadow-sm border-0 h-100 bg-white p-3">
                            <h5 class="fw-bold text-dark mb-3"><i class="bi bi-info-circle text-success me-2"></i>Map
                                Legend</h5>
                            <ul class="list-group list-group-flush small">
                                <li class="list-group-item d-flex align-items-center px-2 py-2">
                                    <i class="bi bi-geo-alt-fill text-danger fs-5 me-3"></i>
                                    <div><strong>Red pin:</strong> Received (waiting for City review)</div>
                                </li>
                                <li class="list-group-item d-flex align-items-center px-2 py-2">
                                    <i class="bi bi-geo-alt-fill text-warning fs-5 me-3"></i>
                                    <div><strong>Amber pin:</strong> Verified by City</div>
                                </li>
                                <li class="list-group-item d-flex align-items-center px-2 py-2">
                                    <i class="bi bi-geo-alt-fill text-info fs-5 me-3"></i>
                                    <div><strong>Blue pin:</strong> Crew working on it</div>
                                </li>
                                <li class="list-group-item d-flex align-items-center px-2 py-2">
                                    <i class="bi bi-patch-check-fill text-fixed fs-5 me-3"></i>
                                    <div><strong>Green check:</strong> Fixed</div>
                                </li>
                                <li class="list-group-item d-flex align-items-center px-2 py-2">
                                    <i class="bi bi-bounding-box text-fixed fs-5 me-3"></i>
                                    <div><strong>Green dashed outline:</strong> Panabo City area</div>
                                </li>
                            </ul>
                        </div>
                    </div>

                    <div class="col-md-7">
                        <div class="card interactive-card shadow-sm border-0 h-100 bg-white p-3">
                            <div class="d-flex justify-content-between align-items-start mb-3 gap-2">
                                <h5 class="fw-bold text-dark mb-0"><i
                                        class="bi bi-list-ul text-success me-2"></i>Reports on the Map</h5>
                                <button type="button" id="resetFilters" class="btn-reset small d-none">Clear
                                    filters</button>
                            </div>
                            <p id="mapStatus" class="text-muted small map-status mb-1" aria-live="polite">Loading
                                reports...</p>
                            <p id="lastUpdated" class="text-muted small mb-2"></p>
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
                        </div>
                    </div>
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
                        <dd class="col-sm-9 mb-0"><a id="dmTrack" class="fw-semibold text-success" href="#">-</a></dd>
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
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"
        integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo=" crossorigin=""></script>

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
            }, {
                threshold: 0.12,
                rootMargin: "0px 0px -35px 0px"
            });

            sections.forEach((section) => observer.observe(section));
        });
    </script>

    <!-- Map: public report pins from GET /map/data -->
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            // If the Leaflet library did not load, say so instead of failing silently.
            if (typeof L === 'undefined') {
                document.getElementById('mapStatus').textContent =
                    'The map library could not be loaded. Check your internet connection and refresh the page.';
                document.getElementById('qfCount').textContent = 'Map unavailable.';
                return;
            }

            const DATA_URL = @json($dataUrl); // GET public pins
            const DETAIL_URL = @json($detailUrl); // GET one report (replace :id)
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
                color: '#16804a',
                weight: 3,
                dashArray: '8 6',
                fillColor: '#16804a',
                fillOpacity: 0.06,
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

            const group = (status) => status === 'resolved' ? 'solved' : 'unrepaired';

            // Lowercase, strip accents (Niño -> nino) and turn punctuation into spaces (J.P. -> j p).
            const normText = (s) => String(s ?? '')
                .normalize('NFD').replace(/[\u0300-\u036f]/g, '')
                .toLowerCase()
                .replace(/[^a-z0-9]+/g, ' ')
                .trim();

            const normalize = (r, i) => {
                const category = r.category ?? 'other';
                const row = {
                    reference: r.reference_code ?? '',
                    id: r.id ?? i,
                    category: category,
                    status: r.status ?? 'in_review',
                    barangay: (r.barangay || '').trim(),
                    lat: parseFloat(r.latitude ?? r.lat),
                    lng: parseFloat(r.longitude ?? r.lng),
                    details: r.location_details ?? '',
                    landmark: r.landmark ?? '',
                    createdAt: r.created_at ?? r.reported_at ?? null,
                    resolvedAt: r.resolved_at ?? null
                };
                // Searchable text, built once per report. "hayCompact" lets "jplaurel" match "J.P. Laurel".
                row.hay = normText([row.barangay, row.details, row.landmark, CATEGORY_LABELS[row.category],
                    STATUS_LABELS[row.status]
                ].join(' '));
                row.hayCompact = row.hay.replace(/ /g, '');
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

            const popupFor = (r) => {
                const catLabel = CATEGORY_LABELS[r.category] || 'Other';
                const badge = statusTag(r.status);
                const place = [r.details, r.landmark ? 'Near ' + r.landmark : ''].filter(Boolean).map(esc).join(
                    '<br>');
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
                        <button type="button" class="btn btn-sm btn-outline-success w-100 fw-bold mt-1" style="font-size:.72rem"
                            onclick="window.cpOpenDetails(${Number(r.id)})"><i class="bi bi-images me-1"></i>View details and timeline</button>
                    </div>
                </div>`;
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
                qfCount: document.getElementById('qfCount'),
                updated: document.getElementById('lastUpdated'),
                radios: document.querySelectorAll('input[name="statusFilter"]')
            };
            let all = [];
            let activeTokens = [];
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

            const matches = (r, ignoreStatus, ignoreCategory) => {
                if (els.barangay.value) {
                    if (els.barangay.value === '__none__' ? r.barangay : r.barangay !== els.barangay.value)
                        return false;
                }
                if (!ignoreCategory && els.category.value && r.category !== els.category.value) return false;
                if (!ignoreStatus) {
                    const s = currentStatus();
                    if (s !== 'all' && group(r.status) !== s) return false;
                }
                if (activeTokens.length && !activeTokens.every(t => r.hay.includes(t) || r.hayCompact.includes(
                        t))) return false;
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
                activeTokens = normText(els.search.value).split(' ').filter(Boolean).slice(0, 8);
                toggleClear();
                markerLayer.clearLayers();
                markers.clear();

                // Counts reflect the other filters, so the numbers show what each status option would give.
                const base = all.filter(r => matches(r, true));
                document.querySelector('[data-count="all"]').textContent = base.length;
                document.querySelector('[data-count="unrepaired"]').textContent = base.filter(r => group(r
                    .status) === 'unrepaired').length;
                document.querySelector('[data-count="solved"]').textContent = base.filter(r => group(r
                    .status) === 'solved').length;

                const shown = all.filter(r => matches(r, false));
                const bounds = [];

                // Quick Filter chips: counts come from the report rows, ignoring only the category filter.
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
                els.qfCount.textContent = `Showing ${shown.length} report${shown.length === 1 ? '' : 's'} ` +
                    barangayPhrase();

                shown.forEach((r) => {
                    if (!isFinite(r.lat) || !isFinite(r.lng)) return;
                    const m = L.marker([r.lat, r.lng], {
                        icon: iconFor(r.status)
                    }).bindPopup(popupFor(r));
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
                shown.slice(0, 50).forEach((r) => {
                    const row = document.createElement('div');
                    row.className =
                        'list-group-item report-item px-2 py-2 d-flex justify-content-between align-items-center';
                    row.tabIndex = 0;
                    row.setAttribute('role', 'button');
                    const badge = statusTag(r.status);
                    row.innerHTML = `
                        <div>
                            <h6 class="mb-0 fw-bold">${esc(CATEGORY_LABELS[r.category] || 'Other')}</h6>
                            <span class="text-muted">${esc(r.barangay || NO_BARANGAY)}${r.landmark ? ' &bull; Near ' + esc(r.landmark) : ''}</span>
                        </div>
                        <span class="badge ${badge}">${esc(STATUS_LABELS[r.status] || r.status)}</span>`;
                    const go = () => {
                        const m = markers.get(r.id);
                        if (!m) return;
                        map.setView(m.getLatLng(), 17, { animate: false });
                        m.openPopup();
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
                    els.list.appendChild(row);
                });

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
                    render();
                });
            });
            els.barangay.addEventListener('change', () => render());
            els.category.addEventListener('change', () => render());
            els.radios.forEach(r => r.addEventListener('change', () => render()));

            let searchTimer;
            els.search.addEventListener('input', () => {
                cleanSearchInput();
                toggleClear();
                clearTimeout(searchTimer);
                // Update the list and pins while typing, without moving the map.
                searchTimer = setTimeout(() => render(false), 200);
            });
            els.search.addEventListener('keydown', (e) => {
                if (e.key === 'Escape' && els.search.value) {
                    els.search.value = '';
                    render(true);
                }
            });
            els.clear.addEventListener('click', () => {
                els.search.value = '';
                render(true);
                els.search.focus();
            });
            els.form.addEventListener('submit', (e) => {
                e.preventDefault();
                clearTimeout(searchTimer);
                cleanSearchInput();
                render(true); // the Search button zooms the map to the matches
                if (!els.search.value.trim()) return;
                document.getElementById('leaflet-map').scrollIntoView({
                    behavior: 'smooth',
                    block: 'center'
                });
                const found = [...markers.values()];
                if (found.length === 1) setTimeout(() => found[0].openPopup(), 400);
            });
            els.reset.addEventListener('click', () => {
                els.barangay.value = '';
                els.category.value = '';
                els.search.value = '';
                document.getElementById('showAll').checked = true;
                render();
            });

            // ---------- Load reports: GET /map/data ----------
            let lastSignature = null;

            const loadReports = (isFirst) => fetch(DATA_URL, {
                    headers: {
                        'Accept': 'application/json'
                    },
                    cache: 'no-store',
                    credentials: 'same-origin'
                })
                .then((res) => {
                    if (!res.ok) throw new Error('HTTP ' + res.status);
                    return res.json();
                })
                .then((json) => {
                    const rows = Array.isArray(json) ? json : (json.data || json.reports || json.features ||
                []);
                    // Only reports with usable coordinates inside Panabo City are shown, so the map, list and counts agree.
                    const next = rows.map(normalize).filter(r =>
                        isFinite(r.lat) && isFinite(r.lng) && CITY_BOUNDS.contains([r.lat, r.lng]));
                    const signature = next.map(r => r.id + ':' + r.status + ':' + r.barangay).join('|');
                    const stamp = (json.meta && json.meta.generated_at) ? new Date(json.meta.generated_at) :
                        new Date();
                    els.updated.textContent = 'Updated ' + (isNaN(stamp) ? '' : stamp.toLocaleTimeString(
                        'en-PH', {
                            hour: 'numeric',
                            minute: '2-digit'
                        }));
                    if (signature === lastSignature) return; // nothing changed, keep the open popup
                    lastSignature = signature;
                    all = next;
                    render(isFirst || firstRender);
                })
                .catch((err) => {
                    console.error('Map data failed to load', err);
                    if (isFirst) {
                        els.list.innerHTML = '';
                        els.qfCount.textContent = 'Reports could not be loaded.';
                        els.status.textContent = 'The map data could not be loaded (' + err.message +
                            '). Open /map/data in the browser to see the error.';
                    }
                });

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

            window.cpOpenDetails = (id) => {
                const r = all.find(x => Number(x.id) === Number(id));
                if (!r || !detailsModalEl || typeof bootstrap === 'undefined') return;
                const q = (sel) => detailsModalEl.querySelector(sel);
                const mine = ++detailRequest;

                // Fill what the map already knows, then load photos + timeline.
                q('#dmTitle').textContent = (CATEGORY_LABELS[r.category] || 'Other') + ' - ' + (r.barangay ||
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

                fetch(DETAIL_URL.replace(':id', Number(id)), {
                        headers: { 'Accept': 'application/json' },
                        credentials: 'same-origin'
                    })
                    .then((res) => {
                        if (!res.ok) throw new Error(res.status === 404 ? 'This report is no longer public.' :
                            'Could not load details (HTTP ' + res.status + ').');
                        return res.json();
                    })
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
                if (document.visibilityState === 'visible') loadReports(false);
            }, POLL_MS);
            document.addEventListener('visibilitychange', () => {
                if (document.visibilityState === 'visible') loadReports(false);
            });
        });
    </script>

</body>

</html>