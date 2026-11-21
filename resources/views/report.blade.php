<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Report a hazard — CivicPatrol Panabo</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <x-leaflet-css />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    @vite(['resources/css/app.css', 'resources/js/app.js', 'resources/js/components.js'])

    @vite('resources/css/pages/report.css')
    <x-basemap-script />
    <x-pwa-head />
    <x-orion-tag />
</head>

<body>
    <!-- NAVBAR -->
    <x-navbar />

    {{-- Task hero (DESIGN.md): headline, one lead, and where you are in the three steps. --}}
    <x-page-hero id="reportTitle">
        <x-slot:title>Tell the City what’s <span>broken</span></x-slot:title>
        <x-slot:lead>Pin where it is and add a photo. Your report helps the right crew find it and fix it.</x-slot:lead>
        <div class="progress-shell" aria-label="Report progress">
            <div class="progress-step active" aria-current="step"><span class="step-circle">1</span><span class="step-label">Details</span><span class="visually-hidden step-state"></span></div>
            <div class="progress-step"><span class="step-circle">2</span><span class="step-label">Contact</span><span class="visually-hidden step-state"></span></div>
            <div class="progress-step"><span class="step-circle">3</span><span class="step-label">Review</span><span class="visually-hidden step-state"></span></div>
        </div>
    </x-page-hero>

    <main class="page-wrap">
        <div class="container">
            <div class="success-message" id="successMessage" role="status" aria-live="polite" tabindex="-1">
                <strong><i class="bi bi-check-circle-fill me-1"></i> Report sent. Thank you!</strong>
                <span class="success-sub">Save this reference code. You need it to follow your report.</span>
                <div class="ref-row">
                    <code class="ref-code" id="referenceCode">—</code>
                    <button type="button" class="ref-copy" id="copyReference"><i class="bi bi-clipboard me-1"></i><span>Copy</span></button>
                </div>
                <div class="ref-actions">
                    <a href="{{ route('track.page') }}" id="trackLink" class="ref-track"><i class="bi bi-search me-1"></i> Track this report</a>
                    <span class="hint mb-0">It is also saved on this phone under "Your recent reports".</span>
                </div>
            </div>

            <div class="alert alert-danger d-none" id="errorMessage" role="alert"></div>

            <a class="emergency-strip d-md-none" href="tel:+63848221198">
                <i class="bi bi-telephone-fill" aria-hidden="true"></i>
                <span>Someone in danger right now? <strong>Call CDRRMO (084) 822-1198</strong></span>
            </a>

            <div class="layout">
                <section class="form-card" aria-labelledby="formTitle">
                    <div class="rain-transition" id="rainTransition" aria-hidden="true"></div>
                    <div class="form-intro">
                        <div>
                            <h2 id="formTitle">Submit a hazard report</h2>
                            <p>Tell us what happened and where to find it.</p>
                        </div>
                        <div class="required-note"><b>*</b> Required fields</div>
                    </div>

                    <form class="form-body" id="reportForm" action="{{ route('reports.store') }}" method="POST"
                        enctype="multipart/form-data" novalidate
                        data-bounds="{{ json_encode(config('panabo.bounds')) }}">
                        @csrf
                        {{-- Honeypot for bots (SpamGuard): people never see or fill it. --}}
                        <div style="position:absolute;left:-10000px;width:1px;height:1px;overflow:hidden" aria-hidden="true">
                            <label for="website">Leave this field empty</label>
                            <input type="text" id="website" name="website" tabindex="-1" autocomplete="off">
                        </div>
                        <div class="wizard-panel is-entering" data-wizard-panel="1">
                            <div class="urgent-block">
                                <label class="urgent-toggle" for="urgentFlag">
                                    <input class="urgent-input" type="checkbox" id="urgentFlag" name="urgent"
                                        value="1" aria-controls="urgentCallout">
                                    <span class="urgent-text"><strong>This could hurt someone soon</strong>
                                        <small>e.g. live wire, deep flood, blocked road</small></span>
                                </label>
                                <div class="urgent-callout" id="urgentCallout" role="status" hidden>
                                    <i class="bi bi-exclamation-triangle-fill" aria-hidden="true"></i>
                                    <span>If someone is in danger now, call CDRRMO (084) 822-1198. You can still
                                        send this report.
                                        <a class="urgent-call" href="tel:+63848221198"><i
                                                class="bi bi-telephone-fill" aria-hidden="true"></i> Call (084)
                                            822-1198</a></span>
                                </div>
                            </div>
                            <div class="form-section">
                                <div class="section-heading"><span class="section-number">1</span>
                                    <div>
                                        <h3>What needs attention?</h3>
                                        <p>Choose the category that best describes the issue.</p>
                                    </div>
                                </div>
                                <label for="hazardCategory" class="form-label">Hazard category <span
                                        class="req">*</span></label>
                                <select class="form-select" id="hazardCategory" name="category" required>
                                    <option value="" selected disabled>Select a hazard type</option>
                                    <option value="streetlight">Broken streetlight</option>
                                    <option value="drainage">Clogged or damaged drainage</option>
                                    <option value="road">Uneven or damaged road / pothole</option>
                                    <option value="tree">Fallen or hazardous tree</option>
                                    <option value="calamity">Storm, flood, or landslide damage</option>
                                    <option value="other">Other hazard or concern</option>
                                </select>
                                <div class="hint">For urgent emergencies, contact the city hotline rather than waiting
                                    for an online report.</div>
                            </div>

                            <div class="form-section">
                                <div class="section-heading"><span class="section-number">2</span>
                                    <div>
                                        <h3>Where is the issue?</h3>
                                        <p>Pinpoint the location so the right team can find it.</p>
                                    </div>
                                </div>
                                <div class="location-panel">
                                    <div class="location-actions">
                                        <div class="location-copy"><span class="location-icon"><i
                                                    class="bi bi-geo-alt-fill"></i></span><span><strong>Set the hazard
                                                    location</strong><small id="locationStatus">Tap the map or drag the
                                                    pin to set the exact spot.</small></span></div>
                                        <button class="btn-detect" type="button" id="detectLocation"><i
                                                class="bi bi-crosshair me-1"></i> Use my location</button>
                                    </div>
                                    {{-- A div, not a form: this sits inside #reportForm and forms cannot nest. --}}
                                    <div class="place-search" id="placeSearchForm" role="search">
                                        <label for="placeSearchInput" class="visually-hidden">Search a barangay, subdivision, or street in Panabo City</label>
                                        <input type="search" class="form-control" id="placeSearchInput" maxlength="100"
                                            autocomplete="off" enterkeyhint="search"
                                            placeholder="Search barangay, subdivision, or street">
                                        <button class="btn-detect" type="button" id="placeSearchBtn"><i
                                                class="bi bi-search me-1" aria-hidden="true"></i> Search</button>
                                    </div>
                                    <div id="pickerMap" class="picker-map" role="application"
                                        aria-label="Map of Panabo City. Tap the map or drag the pin to set the hazard location.">
                                    </div>
                                    <div class="coords-row"><span><i
                                                class="bi bi-pin-map me-1"></i>Coordinates</span><span
                                            class="coords-value" id="coordinates" data-orion-mask>7.3061, 125.6836</span></div>
                                </div>
                                <div class="nearby-hint" id="nearbyHint" hidden>
                                    <strong><i class="bi bi-info-circle-fill me-1"></i>Already reported nearby?</strong>
                                    <p>These open reports are close to your pin. If one is the same hazard, you can
                                        track it instead. If not, just continue.</p>
                                    <ul id="nearbyList"></ul>
                                </div>
                                <input type="hidden" name="latitude" id="latitude" value="7.3061">
                                <input type="hidden" name="longitude" id="longitude" value="125.6836">

                                <div class="row g-3 mt-1">
                                    <div class="col-12">
                                        <label for="barangay" class="form-label">Barangay <span
                                                class="text-danger" aria-hidden="true">*</span></label>
                                        <select class="form-select" id="barangay" name="barangay" required>
                                            <option value="" selected>Select your barangay</option>
                                            @foreach (collect(config('barangays'))->filter(fn($b) => is_string($b))->sort()->values() as $name)
                                                <option value="{{ $name }}">{{ $name }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="col-md-7">
                                        <label for="locationDetails" class="form-label">Location details <span
                                                class="text-muted fw-normal">(optional)</span></label>
                                        <input type="text" class="form-control" id="locationDetails"
                                            name="location_details" maxlength="255"
                                            placeholder="Street, barangay, purok, or nearby area">
                                        <div class="hint">Filled in from the map pin when we can. Edit it if it is not exact.</div>
                                    </div>
                                    <div class="col-md-5">
                                        <label for="landmark" class="form-label">Landmark <span
                                                class="text-muted fw-normal">(optional)</span></label>
                                        <input type="text" class="form-control" id="landmark" name="landmark"
                                            maxlength="150" placeholder="e.g., near Panabo Public Market">
                                    </div>
                                </div>

                                <div class="hint mt-2">Location is approximate until you grant permission to use GPS.
                                    Reports are only accepted inside Panabo City.</div>
                            </div>

                            <div class="form-section">
                                <div class="section-heading"><span class="section-number">3</span>
                                    <div>
                                        <h3>Add a description and photo</h3>
                                        <p>A few details and a clear photo help us assess the issue.</p>
                                    </div>
                                </div>
                                <div class="mb-3" id="assetField" hidden>
                                    <label for="assetTag" class="form-label">Pole ID / asset tag <span
                                            class="text-muted fw-normal">(optional)</span></label>
                                    <input type="text" class="form-control" id="assetTag" name="asset_tag"
                                        maxlength="30" placeholder="For example, P-402">
                                </div>
                                <div class="mb-3">
                                    <label for="description" class="form-label">Describe the issue <span
                                            class="req">*</span></label>
                                    <textarea class="form-control" id="description" name="description" rows="4" minlength="10" maxlength="1000"
                                        placeholder="What is damaged, when did you notice it, and is it creating an immediate danger?" required></textarea>

                                </div>
                                <div>
                                    <label for="proofPhoto" class="form-label">Photo evidence <span
                                            class="req">*</span> <span class="text-muted fw-normal">(up to
                                            {{ \App\Http\Requests\StoreReportRequest::MAX_EXTRA_PHOTOS + 1 }})</span></label>
                                    {{-- Camera: opens the phone camera and takes GPS at the same moment, so the pin,
                                         Barangay and Location details follow the spot where the photo was taken. --}}
                                    <button class="camera-btn" type="button" id="takePhotoBtn">
                                        <i class="bi bi-camera-fill" aria-hidden="true"></i>
                                        <span><strong>Take a photo</strong>
                                            <small>Uses your GPS to set the location</small></span>
                                    </button>
                                    <input class="upload-input" type="file" id="cameraPhoto" accept="image/*"
                                        capture="environment" tabindex="-1" aria-hidden="true">
                                    <label class="upload-zone" id="uploadZone" for="proofPhoto">
                                        <span class="upload-icon"><i class="bi bi-images"></i></span>
                                        <strong><span>Choose photos</span> or drag them here</strong>
                                        <small>JPG, PNG, or WEBP · Up to 10 MB each</small>
                                        <input class="upload-input" type="file" id="proofPhoto"
                                            accept="image/jpeg,image/png,image/webp" multiple>
                                    </label>
                                    <ul class="photo-preview" id="photoPreview" data-orion-mask
                                        aria-label="Selected photos" aria-live="polite"></ul>
                                    <small class="hint d-block mt-1" id="photoHint">The first photo is the main one
                                        staff see first.</small>
                                </div>
                            </div>

                            <div class="wizard-controls">
                                <span class="hint mb-0">Step 1 of 3 · Report details</span>
                                <button class="submit-btn" type="button" data-wizard-next>Continue <i
                                        class="bi bi-arrow-right ms-2"></i></button>
                            </div>
                        </div>

                        <div class="wizard-panel" data-wizard-panel="2" hidden>
                            <div class="form-section">
                                <div class="section-heading"><span class="section-number">4</span>
                                    <div>
                                        <h3>How can we reach you? <span class="text-muted fw-normal"
                                                style="font-size:.8rem">(Optional)</span></h3>
                                        @if (auth()->user()?->isResident())
                                            <p>Filled in from your account. This report will also appear on
                                                <a href="{{ route('resident.dashboard') }}">My reports</a>.</p>
                                        @else
                                            <p>Leave blank to report anonymously. We'll use these details only for report
                                                follow-up. <a href="{{ route('resident.login') }}">Sign in</a> to keep all your reports in one place.</p>
                                        @endif
                                    </div>
                                </div>
                                <div class="contact-grid">
                                    <div><label for="fullName" class="form-label">Full name <span
                                                class="text-muted fw-normal">(optional)</span></label><input
                                            class="form-control" type="text" id="fullName" name="full_name"
                                            maxlength="100" autocomplete="name" placeholder="Your name"
                                            value="{{ auth()->user()?->isResident() ? auth()->user()->name : '' }}"></div>
                                    <div><label for="phone" class="form-label">Mobile number <span
                                                class="text-muted fw-normal">(optional)</span></label><input
                                            class="form-control" type="tel" id="phone" name="phone"
                                            maxlength="20" inputmode="tel" autocomplete="tel"
                                            placeholder="+63 9XX XXX XXXX"
                                            value="{{ auth()->user()?->isResident() ? auth()->user()->phone : '' }}"></div>
                                </div>
                                <label class="sms-optin" for="smsUpdates">
                                    <input class="form-check-input" type="checkbox" id="smsUpdates" name="sms_updates"
                                        value="1">
                                    <span><strong>Text me when the status changes</strong>
                                        <small>One SMS each time your report moves (received, verified, crew working, fixed).
                                            Needs your mobile number.</small></span>
                                </label>
                                <div class="privacy-note"><i class="bi bi-shield-lock-fill"></i><span>Your contact
                                        information is used for report updates and is not shown publicly on the hazard
                                        map.</span></div>
                            </div>

                            <div class="wizard-controls">
                                <button class="wizard-back" type="button" data-wizard-back><i
                                        class="bi bi-arrow-left me-1"></i> Back</button>
                                <span class="hint mb-0">Step 2 of 3 · Your contact</span>
                                <button class="submit-btn" type="button" data-wizard-next>Review report <i
                                        class="bi bi-arrow-right ms-2"></i></button>
                            </div>
                        </div>

                        <div class="wizard-panel" data-wizard-panel="3" hidden>
                            <div class="section-heading"><span class="section-number"><i
                                        class="bi bi-check2"></i></span>
                                <div>
                                    <h3>Review your report</h3>
                                    <p>Check the information below before sending.</p>
                                </div>
                            </div>
                            <ul class="review-list" data-orion-mask>
                                <li><span>Hazard</span><strong id="reviewCategory">—</strong></li>
                                <li><span>Urgent</span><strong id="reviewUrgent">No</strong></li>
                                <li><span>Location</span><strong id="reviewCoordinates">—</strong></li>
                                <li><span>Barangay</span><strong id="reviewBarangay">—</strong></li>
                                <li><span>Location details</span><strong id="reviewLocationDetails">—</strong></li>
                                <li><span>Landmark</span><strong id="reviewLandmark">—</strong></li>
                                <li><span>Description</span><strong id="reviewDescription">—</strong></li>
                                <li><span>Photo</span><strong id="reviewPhoto">—</strong></li>
                                <li><span>Contact</span><strong id="reviewContact">—</strong></li>
                            </ul>
                            <div class="wizard-controls">
                                <button class="wizard-back" type="button" data-wizard-back><i
                                        class="bi bi-arrow-left me-1"></i> Back</button>
                                <span class="hint mb-0">Step 3 of 3 · Review &amp; send</span>
                                <button class="submit-btn" type="submit">Submit report <i
                                        class="bi bi-check2 ms-2"></i></button>
                            </div>
                        </div>
                    </form>

                    {{-- In-page camera for "Take a photo" (phone or laptop camera). Browsers that can't
                         open a camera stream fall back to the phone's own camera app (#cameraPhoto). --}}
                    <div class="modal fade" id="cameraModal" tabindex="-1" aria-labelledby="cameraTitle" aria-hidden="true">
                        <div class="modal-dialog modal-dialog-centered modal-fullscreen-sm-down">
                            <div class="modal-content cam-modal">
                                <div class="modal-header border-0 pb-0">
                                    <h2 class="modal-title fs-6 fw-bold" id="cameraTitle">Take a photo of the hazard</h2>
                                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"
                                        aria-label="Close camera"></button>
                                </div>
                                <div class="modal-body">
                                    <div class="cam-stage">
                                        <video id="camVideo" playsinline muted autoplay></video>
                                        <img id="camShot" alt="Photo you just took" hidden>
                                        <p class="cam-msg" id="camMsg" role="status" aria-live="polite">Opening the camera…</p>
                                    </div>
                                    <p class="cam-gps" id="camGps" aria-live="polite"><i class="bi bi-geo-alt" aria-hidden="true"></i>
                                        <span>Finding your location…</span></p>
                                </div>
                                <div class="modal-footer border-0 cam-controls">
                                    <div class="cam-live">
                                        <button type="button" class="cam-side" id="camSwitch" hidden
                                            aria-label="Switch camera"><i class="bi bi-arrow-repeat" aria-hidden="true"></i></button>
                                        <button type="button" class="cam-shutter" id="camShutter" disabled
                                            aria-label="Take photo"></button>
                                        <button type="button" class="cam-side" id="camUpload"
                                            aria-label="Choose a photo from your files instead"><i class="bi bi-images" aria-hidden="true"></i></button>
                                    </div>
                                    <div class="cam-review" hidden>
                                        <button type="button" class="btn btn-outline-light" id="camRetake">
                                            <i class="bi bi-arrow-counterclockwise me-1" aria-hidden="true"></i>Retake</button>
                                        <button type="button" class="btn btn-light fw-bold" id="camUse">
                                            <i class="bi bi-check2 me-1" aria-hidden="true"></i>Use photo</button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- Tap a selected photo to see it full size. --}}
                    <div class="modal fade" id="photoViewer" tabindex="-1" aria-labelledby="viewerTitle" aria-hidden="true">
                        <div class="modal-dialog modal-dialog-centered modal-lg modal-fullscreen-sm-down">
                            <div class="modal-content cam-modal">
                                <div class="modal-header border-0 pb-0">
                                    <h2 class="modal-title fs-6 fw-bold text-truncate" id="viewerTitle">Photo</h2>
                                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"
                                        aria-label="Close photo"></button>
                                </div>
                                <div class="modal-body">
                                    <div class="viewer-stage">
                                        <img id="viewerImg" alt="">
                                        <button type="button" class="viewer-nav is-prev" id="viewerPrev" aria-label="Previous photo"><i
                                                class="bi bi-chevron-left" aria-hidden="true"></i></button>
                                        <button type="button" class="viewer-nav is-next" id="viewerNext" aria-label="Next photo"><i
                                                class="bi bi-chevron-right" aria-hidden="true"></i></button>
                                    </div>
                                    <p class="viewer-meta" id="viewerMeta"></p>
                                </div>
                                <div class="modal-footer border-0">
                                    <button type="button" class="btn btn-outline-light" id="viewerRemove">
                                        <i class="bi bi-trash3 me-1" aria-hidden="true"></i>Remove</button>
                                    <button type="button" class="btn btn-light fw-bold" data-bs-dismiss="modal">Done</button>
                                </div>
                            </div>
                        </div>
                    </div>
                </section>

                <aside class="sidebar" aria-label="Reporting guidance">
                    <section class="side-card">
                        <span class="tip-icon"><i class="bi bi-lightbulb-fill"></i></span>
                        <h3>Tips for a useful report</h3>
                        <ul class="help-list">
                            <li><i class="bi bi-check-circle-fill"></i><span>Choose the closest matching hazard
                                    category.</span></li>
                            <li><i class="bi bi-check-circle-fill"></i><span>Include a nearby landmark or street name
                                    in your description.</span></li>
                            <li><i class="bi bi-check-circle-fill"></i><span>Take a clear photo from a safe
                                    distance.</span></li>
                        </ul>
                    </section>
                    <section class="side-card">
                        <h3>What happens next?</h3>
                        <p>Your report is reviewed by the appropriate city team. You can use your reference code to
                            follow updates after submission.</p>
                        <div class="mt-3"><a href="{{ route('track.page') }}" class="s-link">How report tracking works <i
                                    class="bi bi-arrow-right ms-1" aria-hidden="true"></i></a></div>
                    </section>

                    {{-- Reference codes sent from this device (localStorage only, nothing personal) --}}
                    <section class="side-card">
                        <h3><i class="bi bi-clock-history me-1"></i>Your recent reports</h3>
                        <p id="recentEmpty">Reports you send from this phone will be listed here so you can track
                            them later.</p>
                        <ul class="recent-list" id="recentList"></ul>
                    </section>

                    <x-hotline class="report-hotline" />
                </aside>
            </div>
        </div>

    </main>

    <x-footer />


    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <x-leaflet-js />
    <script>
        // ---------- Safe setup ----------
        const reportForm = document.getElementById('reportForm');

        const POST_URL = reportForm.action; // POST /reports (reports.store)
        const TRACK_URL = @json(route('track.page'));
        const NEARBY_URL = @json(route('map.nearby'));
        const PLACE_URL = @json(route('map.place'));
        const SEARCH_URL = @json(route('map.search-place')); // GET where a typed barangay / street is
        // Same limits, word lists and messages as the server rule (App\Rules\MeaningfulDescription).
        const DESC_RULES = @json(\App\Rules\MeaningfulDescription::clientConfig());

        // HTML escape helper (defined early so every function can use it)
        const escapeHtml = s => String(s).replace(/[&<>"']/g, c => ({
            '&': '&amp;',
            '<': '&lt;',
            '>': '&gt;',
            '"': '&quot;',
            "'": '&#39;'
        } [c]));

        let PANABO;
        try {
            PANABO = JSON.parse(reportForm.dataset.bounds);
            ['min_lat', 'max_lat', 'min_lng', 'max_lng'].forEach(k => {
                if (!Number.isFinite(Number(PANABO[k]))) throw new Error('bad bounds');
                PANABO[k] = Number(PANABO[k]);
            });
        } catch (e) {
            // Fallback so the page still works if the config is missing or malformed.
            PANABO = {
                min_lat: 7.220,
                max_lat: 7.452,
                min_lng: 125.546,
                max_lng: 125.740
            };
        }

        // Panabo City's real border ([lat, lng] points, config('panabo.boundary')). The server checks the same
        // polygon on submit (PanaboLocationChecker), so a pin outside it can never be sent.
        const PANABO_BOUNDARY = @json(config('panabo.boundary') ?? []);

        function inBoundary(lat, lng) {
            if (PANABO_BOUNDARY.length < 3) return true; // no polygon configured: the rectangle decides
            let inside = false;
            for (let i = 0, j = PANABO_BOUNDARY.length - 1; i < PANABO_BOUNDARY.length; j = i++) {
                const [latI, lngI] = PANABO_BOUNDARY[i], [latJ, lngJ] = PANABO_BOUNDARY[j];
                if ((latI > lat) !== (latJ > lat) && lng < (lngJ - lngI) * (lat - latI) / (latJ - latI) + lngI) inside = !inside;
            }
            return inside;
        }

        const inPanabo = (lat, lng) =>
            Number.isFinite(lat) && Number.isFinite(lng) &&
            lat >= PANABO.min_lat && lat <= PANABO.max_lat &&
            lng >= PANABO.min_lng && lng <= PANABO.max_lng &&
            inBoundary(lat, lng);

        const category = document.getElementById('hazardCategory');
        const assetField = document.getElementById('assetField');
        const assetTagInput = document.getElementById('assetTag');
        category.addEventListener('change', () => {
            // Re-rank the "already reported nearby?" list for the new hazard type.
            if (nearbyHint && !nearbyHint.hidden) {
                scheduleNearbyCheck(parseFloat(latInput.value), parseFloat(lngInput.value));
            }
            assetField.hidden = category.value !== 'streetlight';
            if (assetField.hidden) {
                assetTagInput.value = '';
                clearFieldError(assetTagInput);
            }
            clearFieldError(category);
        });

        // ---------- Validation rules ----------
        const ALLOWED_CATEGORIES = [...category.options].map(o => o.value).filter(Boolean);
        const ALLOWED_TYPES = ['image/jpeg', 'image/png', 'image/webp'];
        const MAX_PHOTO_BYTES = 10 * 1024 * 1024;
        const NAME_RE = /^[\p{L}][\p{L}\p{M}\s.'-]*$/u;
        const PH_MOBILE_RE = /^(?:\+639|639|09)\d{9}$/;
        const ASSET_RE = /^[A-Za-z0-9][A-Za-z0-9\-_/ ]{0,29}$/;
        const CONTROL_CHARS_RE = /[\u0000-\u0008\u000B\u000C\u000E-\u001F\u007F]/;

        function errorElFor(field) {
            const host = field.id === 'proofPhoto' ? document.getElementById('uploadZone') : field;
            let el = host.parentElement.querySelector(`.field-error[data-for="${field.id}"]`);
            if (!el) {
                el = document.createElement('div');
                el.className = 'field-error';
                el.dataset.for = field.id;
                el.setAttribute('role', 'alert');
                const anchor = field.id === 'proofPhoto' ? document.getElementById('photoPreview') : field;
                anchor.insertAdjacentElement('afterend', el);
            }
            return el;
        }

        function showFieldError(field, message) {
            const el = errorElFor(field);
            el.textContent = message;
            (field.id === 'proofPhoto' ? document.getElementById('uploadZone') : field).classList.add('is-invalid');
            field.setAttribute('aria-invalid', 'true');
        }

        function clearFieldError(field) {
            const el = field.parentElement.querySelector(`.field-error[data-for="${field.id}"]`) ||
                document.querySelector(`.field-error[data-for="${field.id}"]`);
            if (el) el.textContent = '';
            (field.id === 'proofPhoto' ? document.getElementById('uploadZone') : field).classList.remove('is-invalid');
            field.removeAttribute('aria-invalid');
        }

        // Each validator returns an error message, or '' when the value is valid.
        const validators = {
            hazardCategory(f) {
                if (!f.value) return 'Please select a hazard category.';
                if (!ALLOWED_CATEGORIES.includes(f.value)) return 'That hazard category is not valid.';
                return '';
            },
            latitude() {
                // The photo decides where the hazard is: a pin that is not where it was taken is moved there.
                const photoProblem = snapPinToPhoto();
                if (photoProblem) return photoProblem;
                const lat = parseFloat(latInput.value),
                    lng = parseFloat(lngInput.value);
                if (!Number.isFinite(lat) || !Number.isFinite(lng)) return 'Please set the hazard location on the map.';
                if (!inPanabo(lat, lng)) return 'The selected location is outside Panabo City.';
                return '';
            },
            barangay(f) {
                if (!f.value) return 'Please pick your barangay from the list.';
                if (![...f.options].some(o => o.value && o.value === f.value)) return 'That is not a barangay of Panabo City. Pick one from the list.';
                return '';
            },
            locationDetails(f) {
                const v = f.value.trim();
                if (v.length > 255) return 'Location details must be 255 characters or fewer.';
                if (CONTROL_CHARS_RE.test(v)) return 'Location details contain invalid characters.';
                // Client-side hint: warn about places outside Panabo
                const OUTSIDE = ['davao city', 'tagum', 'mati', 'digos', 'samal', 'igacos',
                    'bukidnon', 'cotabato', 'agusan', 'surigao', 'compostela', 'nabunturan',
                    'maco', 'mawab', 'lupon', 'banaybanay', 'san isidro', 'tarragona'
                ];
                const lower = v.toLowerCase();
                if (OUTSIDE.some(p => lower.includes(p)))
                    return 'That location seems to be outside Panabo City. Please report issues within Panabo City only.';
                return '';
            },
            landmark(f) {
                const v = f.value.trim();
                if (v.length > 150) return 'Landmark must be 150 characters or fewer.';
                if (CONTROL_CHARS_RE.test(v)) return 'Landmark contains invalid characters.';
                return '';
            },
            assetTag(f) {
                if (category.value !== 'streetlight') return '';
                const v = f.value.trim();
                if (!v) return '';
                if (!ASSET_RE.test(v)) return 'Use letters, numbers, dashes or slashes only (max 30 characters).';
                return '';
            },
            description(f) {
                const v = f.value.trim();
                if (!v) return 'Please describe the issue.';
                if (v.length < 10) return 'Please add a little more detail (at least 10 characters).';
                if (v.length > 1000) return 'Description must be 1000 characters or fewer.';
                if (CONTROL_CHARS_RE.test(v)) return 'Description contains invalid characters.';
                return descriptionProblem(v);
            },
            proofPhoto() {
                if (!photos.length) return 'Please take or attach a photo of the hazard.';
                const broken = photos.find(p => p.broken);
                if (broken) return `"${broken.file.name}" could not be read. Remove it or choose another photo.`;
                return '';
            },
            fullName(f) {
                const v = f.value.trim();
                if (!v) return '';
                if (v.length < 2) return 'Name is too short.';
                if (v.length > 100) return 'Name must be 100 characters or fewer.';
                if (!NAME_RE.test(v)) return 'Name can only contain letters, spaces, periods, apostrophes and dashes.';
                return '';
            },
            phone(f) {
                const v = f.value.trim();
                if (!v) return document.getElementById('smsUpdates')?.checked ?
                    'Add your mobile number so we can text you updates, or untick the box.' : '';
                const compact = v.replace(/[\s\-().]/g, '');
                if (!PH_MOBILE_RE.test(compact))
                    return 'Enter a valid PH mobile number, e.g. 09XX XXX XXXX or +63 9XX XXX XXXX.';
                return '';
            }
        };

        // Mirrors App\Rules\MeaningfulDescription::problem(): real words, no mashing, profanity, links or test posts.
        function descriptionProblem(text) {
            const R = DESC_RULES, M = R.messages;
            const t = text.replace(/\s+/gu, ' ').trim();
            const lower = t.toLowerCase();
            if (!t) return '';
            if (/(https?:\/\/|www\.)/i.test(t)) return M.link;
            if (R.blockedPhrases.some(p => lower.includes(p))) return M.rude;
            const all = lower.match(/\p{L}+/gu) || [];
            if (all.some(w => R.blockedWords.includes(w))) return M.rude;
            if (R.testPhrases.some(p => lower.includes(p))) return M.test;
            if (/(\p{L})\1{3,}/u.test(lower)) return M.stretched;
            const words = all.filter(w => [...w].length >= 2);
            if (words.length < R.minWords) return M.too_few_words;
            const letters = (t.match(/\p{L}/gu) || []).length;
            if (letters / Math.max(1, [...t.replace(/\s/gu, '')].length) < R.minLetterShare) return M.symbols;
            const isJunk = (w) => {
                if (R.placeholderWords.includes(w)) return true;
                const plain = w.normalize('NFD').replace(/[̀-ͯ]/g, '');
                if ([...plain].length >= 5 && !/[aeiouy]/.test(plain)) return true;
                return /[bcdfghjklmnpqrstvwxz]{6,}/.test(plain);
            };
            if (words.filter(isJunk).length / words.length > R.maxJunkShare) return M.gibberish;
            if (words.length >= 4 && new Set(words).size / words.length < R.minUniqueShare) return M.repeated;
            return '';
        }

        // Returns true if valid; shows an inline message if not.
        function validateField(field) {
            const custom = validators[field.id];
            if (custom) {
                const message = custom(field);
                if (message) {
                    showFieldError(field, message);
                    return false;
                }
            }
            if (!field.checkValidity()) {
                showFieldError(field, field.validationMessage || 'Please check this field.');
                return false;
            }
            clearFieldError(field);
            return true;
        }

        // ---------- Interactive location picker ----------
        const DEFAULT_POS = [7.3061, 125.6836];
        const latInput = document.getElementById('latitude');
        const lngInput = document.getElementById('longitude');
        const coordsText = document.getElementById('coordinates');
        const locationStatus = document.getElementById('locationStatus');

        const mapReady = typeof L !== 'undefined';
        let pickerMap, pin, lastValid = DEFAULT_POS;

        function placePin(lat, lng, message, quiet) {
            if (!inPanabo(lat, lng)) return; // never write an invalid coordinate
            lastValid = [lat, lng];
            pin.setLatLng(lastValid);
            latInput.value = lat.toFixed(5);
            lngInput.value = lng.toFixed(5);
            coordsText.textContent = `${lat.toFixed(5)}, ${lng.toFixed(5)}`;
            clearFieldError(latInput);
            if (message) locationStatus.textContent = message;
            if (!quiet) {
                scheduleNearbyCheck(lat, lng);
                schedulePlaceLookup(lat, lng);
            }
        }

        // ---------- Autofill Barangay + Location details from the pin ----------
        // Fills only fields the resident has not typed into themselves, so a manual choice is never overwritten.
        const barangayField = document.getElementById('barangay');
        const detailsField = document.getElementById('locationDetails');
        const landmarkField = document.getElementById('landmark');
        let placeTimer, placeRequest = 0;

        [barangayField, detailsField, landmarkField].forEach(field => {
            const mark = () => { field.dataset.userSet = field.value.trim() ? '1' : ''; };
            field.addEventListener('input', mark);
            field.addEventListener('change', mark);
        });

        function schedulePlaceLookup(lat, lng) {
            clearTimeout(placeTimer);
            placeTimer = setTimeout(() => lookupPlace(lat, lng), 600); // waits for the pin to settle (drag, double tap)
        }

        async function lookupPlace(lat, lng) {
            const mine = ++placeRequest;
            try {
                const res = await fetch(PLACE_URL + '?latitude=' + lat.toFixed(6) + '&longitude=' + lng.toFixed(6), {
                    headers: { 'Accept': 'application/json' },
                    credentials: 'same-origin'
                });
                if (!res.ok || mine !== placeRequest) return;
                const place = await res.json();
                if (mine !== placeRequest) return;

                const filled = [];
                if (place.barangay && !barangayField.dataset.userSet &&
                    [...barangayField.options].some(o => o.value === place.barangay)) {
                    barangayField.value = place.barangay;
                    filled.push('Brgy. ' + place.barangay);
                }
                if (place.details && !detailsField.dataset.userSet) {
                    detailsField.value = place.details;
                    clearFieldError(detailsField);
                    filled.push(place.details);
                }
                if (place.landmark && !landmarkField.dataset.userSet) {
                    landmarkField.value = place.landmark;
                    filled.push('near ' + place.landmark);
                }
                if (filled.length) {
                    locationStatus.textContent = 'Location set: ' + filled.join(' · ') + '. Change it below if it is not right.';
                }
            } catch (e) {
                // Lookup is a convenience: on any failure the resident fills the fields in by hand.
            }
        }

        function resetPicker() {
            pinSource = 'default';
            hideNearby();
            clearTimeout(placeTimer);
            placeRequest++;
            delete barangayField.dataset.userSet;
            delete detailsField.dataset.userSet;
            delete landmarkField.dataset.userSet;
            if (mapReady) {
                placePin(DEFAULT_POS[0], DEFAULT_POS[1], 'Tap the map or drag the pin to set the exact spot.', true);
                pickerMap.setView(DEFAULT_POS, 15);
            } else {
                latInput.value = '';
                lngInput.value = '';
                coordsText.textContent = 'Not set';
            }
        }

        if (mapReady) {
            const cityBounds = L.latLngBounds([PANABO.min_lat, PANABO.min_lng], [PANABO.max_lat, PANABO.max_lng]);
            pickerMap = L.map('pickerMap', {
                center: DEFAULT_POS,
                zoom: 15,
                minZoom: 12,
                maxBounds: cityBounds.pad(0.08),
                maxBoundsViscosity: 1.0
            });
            const tiles = L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', {
                attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors',
                maxZoom: 19
            }).addTo(pickerMap);
            // Satellite helps residents pin the exact spot (a canal, a pole, a corner).
            if (window.cpBasemap) window.cpBasemap(pickerMap, tiles);
            let tileErrorShown = false;
            tiles.on('tileerror', () => {
                if (tileErrorShown) return;
                tileErrorShown = true;
                locationStatus.textContent =
                    'Some map tiles failed to load. You can still tap the map or use your location.';
            });

            pin = L.marker(DEFAULT_POS, {
                draggable: true,
                icon: L.divIcon({
                    className: 'picker-pin',
                    html: '<i class="bi bi-geo-alt-fill"></i>',
                    iconSize: [36, 40],
                    iconAnchor: [18, 38]
                })
            }).addTo(pickerMap);

            // Show where the city ends; it flashes red when someone taps outside it.
            const cityOutline = PANABO_BOUNDARY.length >= 3 ? L.polygon(PANABO_BOUNDARY, {
                color: '#0b5134', weight: 2.5, dashArray: '6 6', fill: false, interactive: false
            }).addTo(pickerMap) : null;
            let outlineTimer;
            function flashOutline() {
                if (!cityOutline) return;
                clearTimeout(outlineTimer);
                cityOutline.setStyle({ color: '#b42318', weight: 4, dashArray: null });
                outlineTimer = setTimeout(() => cityOutline.setStyle({ color: '#0b5134', weight: 2.5, dashArray: '6 6' }), 1600);
            }

            pickerMap.on('click', (e) => {
                if (!inPanabo(e.latlng.lat, e.latlng.lng)) {
                    locationStatus.textContent =
                        'That spot is outside Panabo City (dashed line). Reports are only accepted inside the city.';
                    flashOutline();
                    return;
                }
                placePin(e.latlng.lat, e.latlng.lng, 'Location set. Drag the pin to adjust it.');
                pinSource = 'map';
            });

            pin.on('dragend', () => {
                const p = pin.getLatLng();
                if (!inPanabo(p.lat, p.lng)) {
                    pin.setLatLng(lastValid);
                    locationStatus.textContent =
                        'That spot is outside Panabo City, so the pin went back to the last valid spot.';
                    flashOutline();
                    return;
                }
                placePin(p.lat, p.lng, 'Location set. Drag the pin to adjust it.');
                pinSource = 'map';
            });

            // Make sure tiles render correctly once layout/CSS/fonts have settled.
            window.addEventListener('load', () => setTimeout(() => pickerMap.invalidateSize(), 150));
            setTimeout(() => pickerMap.invalidateSize(), 300);
        } else {
            // Map library failed to load: keep the page working, and require GPS instead.
            const noop = () => {};
            pickerMap = {
                on: noop,
                setView: noop,
                invalidateSize: noop
            };
            pin = {
                on: noop,
                setLatLng: noop,
                getLatLng: () => ({
                    lat: DEFAULT_POS[0],
                    lng: DEFAULT_POS[1]
                })
            };
            latInput.value = '';
            lngInput.value = '';
            coordsText.textContent = 'Not set';
            locationStatus.textContent = 'The map could not be loaded. Use "Use my location" or refresh the page.';
        }

        // ---------- Search a barangay / subdivision / street: move the pin there and pick its barangay ----------
        const placeSearchInput = document.getElementById('placeSearchInput');
        const placeSearchBtn = document.getElementById('placeSearchBtn');
        let placeSearchRequest = 0;

        // Enter searches the place; it must not submit the report form.
        placeSearchInput.addEventListener('keydown', (e) => {
            if (e.key !== 'Enter') return;
            e.preventDefault();
            runPlaceSearch();
        });
        placeSearchBtn.addEventListener('click', runPlaceSearch);

        async function runPlaceSearch() {
            const typed = placeSearchInput.value.trim();
            if (typed.length < 2) {
                locationStatus.textContent = 'Type at least 2 letters of a barangay, subdivision, or street.';
                placeSearchInput.focus();
                return;
            }
            if (!mapReady) {
                locationStatus.textContent = 'The map could not be loaded, so search is not available. Use "Use my location" or refresh.';
                return;
            }

            const mine = ++placeSearchRequest;
            placeSearchBtn.disabled = true;
            placeSearchBtn.setAttribute('aria-busy', 'true');
            locationStatus.textContent = 'Searching Panabo City…';

            let place = null;
            let failed = false;
            try {
                const res = await fetch(SEARCH_URL + '?q=' + encodeURIComponent(typed), {
                    headers: { 'Accept': 'application/json' },
                    credentials: 'same-origin'
                });
                if (res.ok) place = (await res.json()).place || null;
                else failed = true;
            } catch (err) {
                failed = true;
            }

            if (mine !== placeSearchRequest) return;
            placeSearchBtn.disabled = false;
            placeSearchBtn.removeAttribute('aria-busy');

            const lat = place ? Number(place.latitude) : NaN;
            const lng = place ? Number(place.longitude) : NaN;
            if (!place || !inPanabo(lat, lng)) {
                locationStatus.textContent = failed
                    ? 'Search is not available right now. Tap the map to set the spot instead.'
                    : 'We could not find "' + typed + '" inside Panabo City. Try a barangay, subdivision, or street name, or tap the map.';
                return;
            }

            // Cancel any pending pin lookup so it cannot overwrite what the search found.
            clearTimeout(placeTimer);
            placeRequest++;
            placePin(lat, lng, null, true);
            pinSource = 'map';
            scheduleNearbyCheck(lat, lng);

            // A barangay or long street has a real area: show all of it. A single spot gets a close zoom.
            const box = Array.isArray(place.bounds) ? L.latLngBounds(place.bounds) : null;
            const isArea = !!(box && box.isValid() && pickerMap.distance(box.getSouthWest(), box.getNorthEast()) > 600);
            if (isArea) {
                pickerMap.fitBounds(box, { padding: [30, 30], maxZoom: 17, animate: false });
            } else {
                pickerMap.setView([lat, lng], 17, { animate: false });
            }

            // Searching is a deliberate choice, so it replaces an earlier autofilled barangay.
            const parts = [];
            if (place.barangay && [...barangayField.options].some(o => o.value === place.barangay)) {
                barangayField.value = place.barangay;
                barangayField.dataset.userSet = '';
                parts.push('Brgy. ' + place.barangay);
            }
            // A street or spot names its street; a whole barangay is too wide for a street name to be right.
            if (!isArea && place.details && !detailsField.dataset.userSet) {
                detailsField.value = place.details;
                clearFieldError(detailsField);
                parts.push(place.details);
            }
            locationStatus.textContent = 'Found ' + String(place.label || typed).split(',')[0] +
                (parts.length ? ' · ' + parts.join(' · ') : ' · pick the barangay below') +
                '. Drag the pin to adjust it.';
        }

        const locationButton = document.getElementById('detectLocation');
        locationButton.addEventListener('click', () => {
            if (!navigator.geolocation) {
                locationStatus.textContent =
                    'GPS is not available in this browser. Tap the map to set the location.';
                return;
            }
            // Browsers only share GPS on https:// pages (or localhost), so say that instead of "denied".
            if (window.isSecureContext === false) {
                locationStatus.textContent =
                    'Your browser blocks GPS on this link because it is not https://. Open the secure link, or tap the map to set the location.';
                return;
            }
            locationButton.disabled = true;
            locationButton.innerHTML =
                '<span class="spinner-border spinner-border-sm me-1" aria-hidden="true"></span> Finding location…';
            const onPosition = (position) => {
                const {
                    latitude,
                    longitude
                } = position.coords;
                locationButton.disabled = false;
                if (!Number.isFinite(latitude) || !Number.isFinite(longitude)) {
                    locationStatus.textContent =
                        'Your device returned an invalid location. Tap the map to set the spot instead.';
                    locationButton.innerHTML = '<i class="bi bi-crosshair me-1"></i> Try again';
                    return;
                }
                if (!inPanabo(latitude, longitude)) {
                    locationStatus.textContent =
                        'Your location is outside Panabo City, so it was not added. Tap the map to set the spot instead.';
                    locationButton.innerHTML = '<i class="bi bi-crosshair me-1"></i> Try again';
                    return;
                }
                placePin(latitude, longitude, 'Current location added. Drag the pin if it is not exact.');
                pickerMap.setView([latitude, longitude], 17);
                pinSource = 'map';
                locationButton.innerHTML = '<i class="bi bi-check2 me-1"></i> Location added';
            };
            const onFailure = (err, retried) => {
                // High-accuracy GPS often times out indoors or on a laptop; retry once with Wi-Fi/network location.
                if (!retried && err && err.code !== 1) {
                    navigator.geolocation.getCurrentPosition(onPosition, (e) => onFailure(e, true), {
                        enableHighAccuracy: false,
                        timeout: 15000,
                        maximumAge: 300000
                    });
                    return;
                }
                const reasons = {
                    1: 'Location permission was denied. Allow it in your browser settings or tap the map.',
                    2: 'Your position could not be determined. Tap the map to set the location.',
                    3: 'Finding your location timed out. Try again or tap the map.'
                };
                locationStatus.textContent = reasons[err && err.code] ||
                    'Could not access GPS. Check browser permissions or tap the map to set the location.';
                locationButton.disabled = false;
                locationButton.innerHTML = '<i class="bi bi-crosshair me-1"></i> Try again';
            };
            navigator.geolocation.getCurrentPosition(onPosition, (err) => onFailure(err, false), {
                enableHighAccuracy: true,
                timeout: 10000,
                maximumAge: 60000
            });
        });

        // ---------- Photo handling ----------
        // The resident can add up to MAX_PHOTOS photos. `photos` is the source of truth; the file
        // inputs are only pickers and are cleared after each pick. The first photo is sent as
        // "photo" (the main one), the rest as "photos[]" (see StoreReportRequest).
        const MAX_PHOTOS = {{ \App\Http\Requests\StoreReportRequest::MAX_EXTRA_PHOTOS + 1 }};
        const fileInput = document.getElementById('proofPhoto');
        const cameraInput = document.getElementById('cameraPhoto');
        const takePhotoBtn = document.getElementById('takePhotoBtn');
        const zone = document.getElementById('uploadZone');
        const preview = document.getElementById('photoPreview');
        // Each item: id, file (File), url (preview object URL), broken (could not decode), gps ({lat, lng} or null).
        let photos = [];
        let photoSeq = 0;

        const formatSize = (bytes) => bytes >= 1024 * 1024 ?
            `${(bytes / 1024 / 1024).toFixed(1)} MB` : `${Math.max(1, Math.round(bytes / 1024))} KB`;

        function renderPhotos() {
            preview.innerHTML = '';
            photos.forEach((p, index) => {
                const li = document.createElement('li');
                li.className = 'photo-tile' + (p.broken ? ' is-broken' : '');

                const img = document.createElement('img');
                img.className = 'photo-thumb';
                img.alt = `Photo ${index + 1}: ${p.file.name}`;
                img.decoding = 'async';
                // A corrupted or fake image fails to decode; mark it so it can't be sent.
                img.onerror = () => {
                    if (p.broken) return;
                    p.broken = true;
                    li.classList.add('is-broken');
                    showFieldError(fileInput, `"${p.file.name}" could not be read. Remove it or choose another photo.`);
                };
                img.src = p.url;

                // Tap the thumbnail to see the photo full size.
                const view = document.createElement('button');
                view.type = 'button';
                view.className = 'photo-view';
                view.setAttribute('aria-label', `View photo ${index + 1} full size`);
                view.addEventListener('click', () => openViewer(p.id));
                view.append(img);

                const meta = document.createElement('div');
                meta.className = 'photo-meta';
                const name = document.createElement('strong');
                name.textContent = p.file.name;
                const info = document.createElement('small');
                info.textContent = (index === 0 ? 'Main photo · ' : '') + formatSize(p.file.size) +
                    (p.gps ? ' · has location' : '');
                meta.append(name, info);

                const remove = document.createElement('button');
                remove.type = 'button';
                remove.className = 'remove-photo';
                remove.setAttribute('aria-label', `Remove photo ${index + 1}, ${p.file.name}`);
                remove.innerHTML = '<i class="bi bi-trash3" aria-hidden="true"></i><span>Remove</span>';
                remove.addEventListener('click', () => removePhoto(p.id));

                li.append(view, meta, remove);
                preview.appendChild(li);
            });
            preview.classList.toggle('visible', photos.length > 0);
            const full = photos.length >= MAX_PHOTOS;
            zone.classList.toggle('is-full', full);
            fileInput.disabled = full;
            takePhotoBtn.disabled = full;
            document.getElementById('photoHint').textContent = full ?
                `That's the most photos (${MAX_PHOTOS}). Remove one to add another.` :
                (photos.length ? `${photos.length} of ${MAX_PHOTOS} photos. The first one is the main photo.` :
                    'The first photo is the main one staff see first.');
        }

        // ---------- Full-size photo viewer ----------
        const viewerEl = document.getElementById('photoViewer');
        const viewerImg = document.getElementById('viewerImg');
        let viewerId = null;

        function showInViewer(id) {
            const index = photos.findIndex(x => x.id === id);
            if (index < 0) return;
            const p = photos[index];
            viewerId = id;
            viewerImg.src = p.url;
            viewerImg.alt = `Photo ${index + 1} of ${photos.length}: ${p.file.name}`;
            document.getElementById('viewerTitle').textContent = p.file.name;
            document.getElementById('viewerMeta').textContent =
                `Photo ${index + 1} of ${photos.length}` + (index === 0 ? ' · Main photo' : '') +
                ' · ' + formatSize(p.file.size) + (p.gps ? ' · has location' : '');
            const many = photos.length > 1;
            document.getElementById('viewerPrev').hidden = !many;
            document.getElementById('viewerNext').hidden = !many;
        }

        function openViewer(id) {
            if (typeof bootstrap === 'undefined') {
                const p = photos.find(x => x.id === id);
                if (p) window.open(p.url, '_blank', 'noopener');
                return;
            }
            showInViewer(id);
            bootstrap.Modal.getOrCreateInstance(viewerEl).show();
        }

        const stepViewer = (step) => {
            const index = photos.findIndex(x => x.id === viewerId);
            if (index < 0 || photos.length < 2) return;
            showInViewer(photos[(index + step + photos.length) % photos.length].id);
        };

        document.getElementById('viewerPrev').addEventListener('click', () => stepViewer(-1));
        document.getElementById('viewerNext').addEventListener('click', () => stepViewer(1));
        viewerEl.addEventListener('keydown', (e) => {
            if (e.key === 'ArrowLeft') stepViewer(-1);
            if (e.key === 'ArrowRight') stepViewer(1);
        });
        // Swipe left/right on phones.
        let swipeX = null;
        viewerImg.addEventListener('touchstart', (e) => { swipeX = e.touches[0].clientX; }, { passive: true });
        viewerImg.addEventListener('touchend', (e) => {
            if (swipeX === null) return;
            const dx = e.changedTouches[0].clientX - swipeX;
            swipeX = null;
            if (Math.abs(dx) > 50) stepViewer(dx < 0 ? 1 : -1);
        });
        document.getElementById('viewerRemove').addEventListener('click', () => {
            const id = viewerId;
            bootstrap.Modal.getOrCreateInstance(viewerEl).hide();
            removePhoto(id);
        });
        viewerEl.addEventListener('hidden.bs.modal', () => {
            viewerImg.removeAttribute('src');
            viewerId = null;
        });

        function removePhoto(id) {
            const p = photos.find(x => x.id === id);
            if (p) URL.revokeObjectURL(p.url);
            photos = photos.filter(x => x.id !== id);
            renderPhotos();
            if (!photos.some(x => x.broken)) clearFieldError(fileInput);
        }

        const clearPhoto = () => {
            photos.forEach(p => URL.revokeObjectURL(p.url));
            photos = [];
            fileInput.value = '';
            cameraInput.value = '';
            renderPhotos();
        };

        /** Checks and adds files; returns the photos that were added. */
        function addPhotos(fileList) {
            const added = [];
            const problems = [];
            [...(fileList || [])].forEach(file => {
                if (photos.length >= MAX_PHOTOS) {
                    problems.push(`You can add up to ${MAX_PHOTOS} photos.`);
                } else if (!ALLOWED_TYPES.includes(file.type)) {
                    problems.push(`"${file.name}" must be a JPG, PNG, or WEBP image.`);
                } else if (file.size === 0) {
                    problems.push(`"${file.name}" is empty.`);
                } else if (file.size > MAX_PHOTO_BYTES) {
                    problems.push(`"${file.name}" is over 10 MB.`);
                } else {
                    const p = { id: ++photoSeq, file, url: URL.createObjectURL(file), broken: false, gps: null };
                    photos.push(p);
                    added.push(p);
                }
            });
            fileInput.value = '';
            cameraInput.value = '';
            renderPhotos();
            if (problems.length) {
                showFieldError(fileInput, [...new Set(problems)].join(' '));
            } else if (added.length) {
                clearFieldError(fileInput);
            }
            return added;
        }

        // ---------- GPS stored inside a JPEG (EXIF) ----------
        // Many phone cameras save where a photo was taken. Read it before upload (the server and
        // the upload compressor both strip it, so it never leaves the phone inside the file).
        async function readPhotoGps(file) {
            try {
                if (file.type !== 'image/jpeg') return null;
                const view = new DataView(await file.slice(0, 256 * 1024).arrayBuffer());
                if (view.getUint16(0) !== 0xFFD8) return null;
                let offset = 2;
                while (offset + 4 <= view.byteLength) {
                    const marker = view.getUint16(offset);
                    if ((marker & 0xFF00) !== 0xFF00) return null;
                    const size = view.getUint16(offset + 2);
                    if (marker === 0xFFE1) {
                        // A photo can carry several APP1 blocks (EXIF, XMP...): keep looking until one has GPS.
                        const gps = parseExifGps(view, offset + 4);
                        if (gps) return gps;
                    }
                    if (marker === 0xFFDA) return null; // image data starts: no EXIF
                    offset += 2 + size;
                }
            } catch (e) {
                // Unreadable or unusual EXIF: just carry on without a location.
            }
            return null;
        }

        function parseExifGps(view, start) {
            if (view.getUint32(start) !== 0x45786966) return null; // "Exif"
            const tiff = start + 6;
            const little = view.getUint16(tiff) === 0x4949;
            const u16 = (o) => view.getUint16(o, little);
            const u32 = (o) => view.getUint32(o, little);
            const ifd0 = tiff + u32(tiff + 4);
            let gpsIfd = null;
            for (let i = 0, n = u16(ifd0); i < n; i++) {
                const entry = ifd0 + 2 + i * 12;
                if (u16(entry) === 0x8825) {
                    gpsIfd = tiff + u32(entry + 8);
                    break;
                }
            }
            if (gpsIfd === null) return null;
            const tags = {};
            for (let i = 0, n = u16(gpsIfd); i < n; i++) {
                const entry = gpsIfd + 2 + i * 12;
                const tag = u16(entry);
                if (tag === 1 || tag === 3) {
                    tags[tag] = String.fromCharCode(view.getUint8(entry + 8)); // N/S, E/W
                } else if ((tag === 2 || tag === 4) && u16(entry + 2) === 5 && u32(entry + 4) === 3) {
                    const at = tiff + u32(entry + 8);
                    const part = (k) => u32(at + k * 8) / (u32(at + k * 8 + 4) || 1);
                    tags[tag] = part(0) + part(1) / 60 + part(2) / 3600; // degrees, minutes, seconds
                }
            }
            if (tags[2] == null || tags[4] == null) return null;
            const lat = tags[2] * (tags[1] === 'S' ? -1 : 1);
            const lng = tags[4] * (tags[3] === 'W' ? -1 : 1);
            return Number.isFinite(lat) && Number.isFinite(lng) && !(lat === 0 && lng === 0) ? { lat, lng } : null;
        }

        // Where the pin came from: a photo or the camera may move it only when the resident has
        // not placed it by hand ('map'), except "Take a photo", which always uses where it was taken.
        let pinSource = 'default';

        /** Moves the pin to a photo's location and fills Barangay + Location details from it. */
        function usePhotoLocation(lat, lng, message) {
            if (!inPanabo(lat, lng)) {
                locationStatus.textContent =
                    'This photo was taken outside Panabo City, so its location was not used. Set the spot on the map.';
                return false;
            }
            // The resident asked for this spot: let the lookup fill the fields again.
            delete barangayField.dataset.userSet;
            delete detailsField.dataset.userSet;
            delete landmarkField.dataset.userSet;
            placePin(lat, lng, message);
            pickerMap.setView([lat, lng], 17);
            pinSource = 'photo';
            return true;
        }

        // Pin and photo farther apart than this (metres): the photo's location wins. Same value as the server's.
        const PHOTO_TOLERANCE_M = @json((int) config('reports.photo_location.tolerance_m'));

        /** Where the first photo that knows it was taken, or null. */
        function photoGps() {
            const withGps = photos.find(p => p.gps);
            return withGps ? withGps.gps : null;
        }

        /**
         * Checks the pin against where the photo was taken. A pin that is farther than the tolerance is
         * disregarded: it is moved to the photo's location. Returns an error message when the photo was
         * taken outside Panabo City (the report cannot be filed from it), otherwise ''.
         */
        function snapPinToPhoto() {
            const gps = photoGps();
            const lat = parseFloat(latInput.value),
                lng = parseFloat(lngInput.value);
            if (!gps || !mapReady || !Number.isFinite(lat) || !Number.isFinite(lng)) return '';
            if (L.latLng(lat, lng).distanceTo(L.latLng(gps.lat, gps.lng)) <= PHOTO_TOLERANCE_M) return '';
            if (!inPanabo(gps.lat, gps.lng)) return 'This photo was taken outside Panabo City. Take the photo at the hazard.';
            usePhotoLocation(gps.lat, gps.lng,
                'Your pin was not where the photo was taken, so we moved it to the photo’s location.');
            return '';
        }

        async function applyGpsFromFiles(added) {
            if (!added.length) return;
            locationStatus.textContent = 'Finding where the photo was taken…';
            for (const p of added) {
                p.gps = await readPhotoGps(p.file);
            }
            renderPhotos();
            // Where a photo was taken is the exact spot of the hazard, so it sets the pin.
            const withGps = added.find(p => p.gps);
            if (withGps) {
                usePhotoLocation(withGps.gps.lat, withGps.gps.lng,
                    'Location taken from your photo. Drag the pin if it is not exact.');
            } else if (pinSource === 'map') {
                locationStatus.textContent = 'This photo has no saved location, so the pin stays where you put it.';
            } else {
                locationStatus.textContent = 'This photo has no saved location (phone galleries often remove it). ' +
                    'Use “Take a photo” or “Use my location”, or tap the map to set the spot.';
            }
        }

        fileInput.addEventListener('change', () => applyGpsFromFiles(addPhotos(fileInput.files)));

        // ---------- "Take a photo": camera + GPS at the moment the photo is taken ----------
        // GPS starts when the camera opens, so the fix is where the resident is standing.
        let cameraFix = null; // {lat, lng, at}
        let cameraWatch = null;

        const stopCameraGps = () => {
            if (cameraWatch !== null && navigator.geolocation) navigator.geolocation.clearWatch(cameraWatch);
            cameraWatch = null;
        };

        const startCameraGps = () => {
            stopCameraGps();
            cameraFix = null;
            if (!navigator.geolocation) return;
            cameraWatch = navigator.geolocation.watchPosition((pos) => {
                cameraFix = { lat: pos.coords.latitude, lng: pos.coords.longitude, at: Date.now() };
                const metres = Math.round(pos.coords.accuracy || 0);
                if (typeof setCamGps === 'function') {
                    setCamGps(inPanabo(cameraFix.lat, cameraFix.lng) ?
                        `Location found${metres ? ` (within about ${metres} m)` : ''}` :
                        'You seem to be outside Panabo City. You can set the spot on the map after.', true);
                }
            }, (err) => {
                if (typeof setCamGps === 'function') {
                    setCamGps(err && err.code === 1 ?
                        'Location is blocked. You can set the spot on the map after.' :
                        'Still looking for your location…', false);
                }
            }, { enableHighAccuracy: true, maximumAge: 0, timeout: 30000 });
            setTimeout(stopCameraGps, 120000); // never keep GPS on longer than two minutes
        };

        /** Waits briefly for a fresh GPS fix (the camera may have closed before the first one). */
        const waitForFix = (ms) => new Promise((resolve) => {
            if (cameraFix && Date.now() - cameraFix.at < 120000) return resolve(cameraFix);
            if (!navigator.geolocation) return resolve(null);
            navigator.geolocation.getCurrentPosition(
                (pos) => resolve({ lat: pos.coords.latitude, lng: pos.coords.longitude, at: Date.now() }),
                () => resolve(cameraFix),
                { enableHighAccuracy: true, maximumAge: 30000, timeout: ms }
            );
        });

        // ---------- In-page camera (getUserMedia): works on phones and on laptops with a webcam ----------
        // Needs https or localhost. Without it, "Take a photo" falls back to the phone's camera app.
        const camModalEl = document.getElementById('cameraModal');
        // Modals must sit directly in <body>: inside the animated form section they end up under
        // the backdrop and the fixed navbar.
        [camModalEl, viewerEl].forEach(el => document.body.appendChild(el));
        const camVideo = document.getElementById('camVideo');
        const camShot = document.getElementById('camShot');
        const camMsg = document.getElementById('camMsg');
        const camGps = document.getElementById('camGps');
        const camShutter = document.getElementById('camShutter');
        const camSwitch = document.getElementById('camSwitch');
        const camLive = camModalEl.querySelector('.cam-live');
        const camReview = camModalEl.querySelector('.cam-review');
        const canStream = !!(navigator.mediaDevices && navigator.mediaDevices.getUserMedia) &&
            window.isSecureContext && typeof bootstrap !== 'undefined';
        let camStream = null;
        let camFacing = 'environment';
        let camBlob = null;
        let camShotUrl = null;
        let camUsed = false;

        function setCamGps(text, found) {
            camGps.classList.toggle('is-found', !!found);
            camGps.querySelector('span').textContent = text;
        }

        function stopStream() {
            if (camStream) camStream.getTracks().forEach(track => track.stop());
            camStream = null;
            camVideo.srcObject = null;
        }

        function showLive() {
            if (camShotUrl) URL.revokeObjectURL(camShotUrl);
            camShotUrl = null;
            camBlob = null;
            camShot.hidden = true;
            camVideo.hidden = false;
            camLive.hidden = false;
            camReview.hidden = true;
        }

        async function startStream() {
            stopStream();
            showLive();
            camShutter.disabled = true;
            camMsg.hidden = false;
            camMsg.textContent = 'Opening the camera…';
            try {
                camStream = await navigator.mediaDevices.getUserMedia({
                    video: { facingMode: { ideal: camFacing }, width: { ideal: 1920 }, height: { ideal: 1080 } },
                    audio: false
                });
                if (!camModalEl.classList.contains('show')) return stopStream(); // closed while opening
                camVideo.srcObject = camStream;
                camVideo.classList.toggle('is-mirrored', camFacing === 'user');
                await camVideo.play().catch(() => {});
                camMsg.hidden = true;
                camShutter.disabled = false;
                camShutter.focus();
                const devices = await navigator.mediaDevices.enumerateDevices().catch(() => []);
                camSwitch.hidden = devices.filter(d => d.kind === 'videoinput').length < 2;
            } catch (err) {
                const name = err && err.name;
                camMsg.textContent = name === 'NotAllowedError' ?
                    'Camera access is blocked. Allow the camera in your browser settings, or choose a photo from your files.' :
                    (name === 'NotFoundError' || name === 'OverconstrainedError') ?
                    'No camera was found on this device. Choose a photo from your files instead.' :
                    'The camera could not be opened. Another app may be using it. Choose a photo from your files instead.';
            }
        }

        camShutter.addEventListener('click', () => {
            const w = camVideo.videoWidth;
            const h = camVideo.videoHeight;
            if (!w || !h) return;
            const canvas = document.createElement('canvas');
            canvas.width = w;
            canvas.height = h;
            canvas.getContext('2d').drawImage(camVideo, 0, 0, w, h);
            canvas.toBlob((blob) => {
                if (!blob) return;
                camBlob = blob;
                camShotUrl = URL.createObjectURL(blob);
                camShot.src = camShotUrl;
                camShot.hidden = false;
                camVideo.hidden = true;
                camLive.hidden = true;
                camReview.hidden = false;
                document.getElementById('camUse').focus();
            }, 'image/jpeg', 0.9);
        });

        document.getElementById('camRetake').addEventListener('click', () => {
            showLive();
            camShutter.focus();
        });

        document.getElementById('camUse').addEventListener('click', () => {
            if (!camBlob) return;
            const stamp = new Date().toISOString().slice(0, 19).replace(/[T:]/g, '-');
            const file = new File([camBlob], `hazard-photo-${stamp}.jpg`, { type: 'image/jpeg' });
            camUsed = true;
            bootstrap.Modal.getOrCreateInstance(camModalEl).hide();
            useCameraFiles([file]);
        });

        camSwitch.addEventListener('click', () => {
            camFacing = camFacing === 'environment' ? 'user' : 'environment';
            startStream();
        });

        document.getElementById('camUpload').addEventListener('click', () => {
            fileInput.click(); // still inside the tap, so the browser allows the file picker
            bootstrap.Modal.getOrCreateInstance(camModalEl).hide();
        });

        camModalEl.addEventListener('shown.bs.modal', startStream);
        camModalEl.addEventListener('hidden.bs.modal', () => {
            stopStream();
            showLive();
            if (!camUsed) stopCameraGps();
            takePhotoBtn.focus();
        });

        takePhotoBtn.addEventListener('click', () => {
            if (photos.length >= MAX_PHOTOS) return;
            startCameraGps();
            if (!canStream) {
                cameraInput.click(); // phone camera app (or the file picker on old browsers)
                return;
            }
            camUsed = false;
            setCamGps('Finding your location…', false);
            bootstrap.Modal.getOrCreateInstance(camModalEl).show();
        });

        cameraInput.addEventListener('change', () => useCameraFiles(cameraInput.files));

        // A photo from the camera: add it, then set the pin where it was taken.
        async function useCameraFiles(files) {
            const added = addPhotos(files);
            if (!added.length) {
                stopCameraGps();
                return;
            }
            const photo = added[0];
            locationStatus.textContent = 'Finding where you took the photo…';
            // The photo's own GPS is the most exact; otherwise use the phone's GPS from the camera moment.
            photo.gps = await readPhotoGps(photo.file);
            const fix = photo.gps || await waitForFix(10000);
            stopCameraGps();
            if (!photo.gps && fix) photo.gps = { lat: fix.lat, lng: fix.lng };
            renderPhotos();

            if (!fix || !Number.isFinite(fix.lat) || !Number.isFinite(fix.lng)) {
                locationStatus.textContent =
                    'We could not get your GPS location. Allow location access, or tap the map to set the spot.';
                return;
            }
            usePhotoLocation(fix.lat, fix.lng, 'Location set from where you took the photo. Drag the pin if it is not exact.');
        }

        ['dragenter', 'dragover'].forEach(eventName => zone.addEventListener(eventName, event => {
            event.preventDefault();
            zone.classList.add('dragover');
        }));
        ['dragleave', 'drop'].forEach(eventName => zone.addEventListener(eventName, event => {
            event.preventDefault();
            zone.classList.remove('dragover');
        }));
        zone.addEventListener('drop', event => {
            const files = event.dataTransfer && event.dataTransfer.files;
            if (!files || !files.length) return;
            applyGpsFromFiles(addPhotos(files));
        });

        // ---------- Live validation: clear errors as the user fixes them ----------
        ['hazardCategory', 'locationDetails', 'landmark', 'assetTag', 'description', 'fullName', 'phone'].forEach(id => {
            const el = document.getElementById(id);
            el.addEventListener('blur', () => validateField(el));
            el.addEventListener('input', () => {
                if (el.classList.contains('is-invalid')) validateField(el);
            });
        });

        // "Text me when the status changes" needs a mobile number: ask for it as soon as the box is ticked.
        const smsBox = document.getElementById('smsUpdates');
        const phoneField = document.getElementById('phone');
        smsBox.addEventListener('change', () => {
            if (smsBox.checked && !phoneField.value.trim()) {
                phoneField.focus();
                showFieldError(phoneField, 'Add your mobile number so we can text you updates, or untick the box.');
                return;
            }
            validateField(phoneField);
        });

        // Three-step wizard: validate each panel, animate transitions, then show a review.
        const wizardPanels = [...reportForm.querySelectorAll('[data-wizard-panel]')];
        const progressSteps = [...document.querySelectorAll('.progress-step')];
        let currentStep = 1;

        function updateProgress(step) {
            progressSteps.forEach((item, index) => {
                const number = index + 1;
                item.classList.toggle('active', number === step);
                item.classList.toggle('done', number < step);
                const circle = item.querySelector('.step-circle');
                circle.innerHTML = number < step ? '<i class="bi bi-check2"></i>' : String(number);
                if (number === step) {
                    item.setAttribute('aria-current', 'step');
                } else {
                    item.removeAttribute('aria-current');
                }
                const state = item.querySelector('.step-state');
                if (state) state.textContent = number < step ? ' (completed)' : '';
            });
        }

        const rainTransition = document.getElementById('rainTransition');
        const prefersReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)');
        let transitionInProgress = false;

        function renderStep(step) {
            const panel = wizardPanels.find(item => Number(item.dataset.wizardPanel) === step);
            if (!panel) return;
            wizardPanels.forEach(item => {
                item.hidden = item !== panel;
                item.classList.remove('is-entering');
            });
            currentStep = step;
            updateProgress(step);
            requestAnimationFrame(() => panel.classList.add('is-entering'));
            if (step === 1) setTimeout(() => pickerMap.invalidateSize(), 60);
            if (step === 3) updateReview();
        }

        function transitionTo(step) {
            if (step === currentStep || transitionInProgress) return;
            if (prefersReducedMotion.matches) {
                renderStep(step);
                return;
            }

            transitionInProgress = true;
            rainTransition.replaceChildren();
            for (let i = 0; i < 42; i++) {
                const drop = document.createElement('span');
                drop.className = 'rain-drop';
                drop.style.setProperty('--drop-x', `${Math.random() * 100}%`);
                drop.style.setProperty('--drop-height', `${16 + Math.random() * 22}px`);
                drop.style.setProperty('--drop-delay', `${Math.random() * 0.55}s`);
                drop.style.setProperty('--drop-duration', `${1.15 + Math.random() * 0.45}s`);
                rainTransition.appendChild(drop);
            }
            rainTransition.classList.remove('is-raining');
            void rainTransition.offsetWidth;
            rainTransition.classList.add('is-raining');

            window.setTimeout(() => renderStep(step), 800);
            window.setTimeout(() => {
                rainTransition.classList.remove('is-raining');
                rainTransition.replaceChildren();
                transitionInProgress = false;
            }, 2100);
        }

        // Validates every field in a given step. Focuses the first invalid one.
        function validateStep(step) {
            const panel = wizardPanels.find(item => Number(item.dataset.wizardPanel) === step);
            if (!panel) return true;
            const fields = [...panel.querySelectorAll('input, select, textarea')]
                .filter(f => f.type !== 'hidden' || f.id === 'latitude')
                .filter(f => !f.closest('[hidden]') || f === panel);
            let firstInvalid = null;
            fields.forEach(field => {
                if (!validateField(field) && !firstInvalid) firstInvalid = field;
            });
            if (firstInvalid) {
                const target = firstInvalid.type === 'hidden' ? document.getElementById('pickerMap') : firstInvalid;
                if (firstInvalid.type === 'hidden') {
                    locationStatus.textContent = validators.latitude();
                }
                target.scrollIntoView({
                    behavior: 'smooth',
                    block: 'center'
                });
                if (target.focus && firstInvalid.type !== 'file') target.focus({
                    preventScroll: true
                });
                return false;
            }
            return true;
        }

        function validateCurrentStep() {
            return validateStep(currentStep);
        }

        // Urgent flag: show the hotline callout while checked; the box itself is sent as `urgent=1` via FormData.
        const urgentFlag = document.getElementById('urgentFlag');
        const urgentCallout = document.getElementById('urgentCallout');
        const syncUrgent = () => { urgentCallout.hidden = !urgentFlag.checked; };
        urgentFlag.addEventListener('change', syncUrgent);
        reportForm.addEventListener('reset', () => setTimeout(syncUrgent, 0));

        function updateReview() {
            const selectedCategory = category.options[category.selectedIndex];
            document.getElementById('reviewCategory').textContent = selectedCategory?.text || '—';
            document.getElementById('reviewUrgent').textContent = urgentFlag.checked ?
                'Yes, could hurt someone soon' : 'No';
            document.getElementById('reviewCoordinates').textContent = document.getElementById('coordinates').textContent;
            document.getElementById('reviewLocationDetails').textContent = document.getElementById('locationDetails').value
                .trim() || '—';
            document.getElementById('reviewLandmark').textContent = document.getElementById('landmark').value.trim() || '—';
            document.getElementById('reviewDescription').textContent = document.getElementById('description').value
                .trim() || '—';
            document.getElementById('reviewPhoto').textContent = photos.length ?
                (photos.length === 1 ? photos[0].file.name : `${photos.length} photos`) : '—';
            document.getElementById('reviewBarangay').textContent = document.getElementById('barangay').value || '—';
            const name = document.getElementById('fullName').value.trim();
            const phone = document.getElementById('phone').value.trim();
            document.getElementById('reviewContact').textContent = ([name, phone].filter(Boolean).join(' · ') || 'Anonymous') +
                (phone && document.getElementById('smsUpdates').checked ? ' · Text updates on' : '');
        }

        reportForm.querySelectorAll('[data-wizard-next]').forEach(button => {
            button.addEventListener('click', () => {
                if (!validateCurrentStep()) return;
                transitionTo(Math.min(currentStep + 1, wizardPanels.length));
                document.querySelector('.form-card').scrollIntoView({
                    behavior: 'smooth',
                    block: 'start'
                });
            });
        });
        reportForm.querySelectorAll('[data-wizard-back]').forEach(button => {
            button.addEventListener('click', () => {
                transitionTo(Math.max(currentStep - 1, 1));
                document.querySelector('.form-card').scrollIntoView({
                    behavior: 'smooth',
                    block: 'start'
                });
            });
        });

        // ---------- Your recent reports (reference codes kept on this device only) ----------
        const RECENT_KEY = 'cp_recent_reports';
        const recentList = document.getElementById('recentList');
        const recentEmpty = document.getElementById('recentEmpty');

        function readRecent() {
            try {
                const rows = JSON.parse(localStorage.getItem(RECENT_KEY) || '[]');
                return Array.isArray(rows) ? rows.filter(r => r && /^CP-[A-Z0-9]{8}$/.test(r.ref)) : [];
            } catch (e) {
                return [];
            }
        }

        function renderRecent() {
            const rows = readRecent();
            recentList.innerHTML = rows.map(r => {
                const when = r.at ? new Date(r.at).toLocaleDateString('en-PH', {
                    month: 'short',
                    day: 'numeric',
                    year: 'numeric'
                }) : '';
                return `<li><a href="${TRACK_URL}?code=${encodeURIComponent(r.ref)}">
                    <strong>${escapeHtml(r.ref)}</strong>
                    <span>${escapeHtml(r.label || 'Report')}${when ? ' · ' + escapeHtml(when) : ''}</span></a></li>`;
            }).join('');
            recentEmpty.hidden = rows.length > 0;
        }

        function rememberReport(ref, label) {
            try {
                const rows = readRecent().filter(r => r.ref !== ref);
                rows.unshift({
                    ref,
                    label,
                    at: new Date().toISOString()
                });
                localStorage.setItem(RECENT_KEY, JSON.stringify(rows.slice(0, 10)));
            } catch (e) {
                /* private mode or storage blocked: the success box still shows the code */
            }
            renderRecent();
        }

        renderRecent();

        document.getElementById('copyReference').addEventListener('click', async (e) => {
            const btn = e.currentTarget;
            const code = document.getElementById('referenceCode').textContent.trim();
            let ok = false;
            try {
                await navigator.clipboard.writeText(code);
                ok = true;
            } catch (err) {
                const range = document.createRange();
                range.selectNodeContents(document.getElementById('referenceCode'));
                const sel = window.getSelection();
                sel.removeAllRanges();
                sel.addRange(range);
                try {
                    ok = document.execCommand('copy');
                } catch (err2) {}
            }
            btn.querySelector('span').textContent = ok ? 'Copied' : 'Select and copy';
            setTimeout(() => {
                btn.querySelector('span').textContent = 'Copy';
            }, 2000);
        });

        // ---------- "Already reported nearby?" hint (open reports within 150 m of the pin) ----------
        const nearbyHint = document.getElementById('nearbyHint');
        const nearbyList = document.getElementById('nearbyList');
        let nearbyTimer = null;
        let nearbyRequest = 0;

        function hideNearby() {
            clearTimeout(nearbyTimer);
            nearbyRequest++;
            nearbyHint.hidden = true;
            nearbyList.innerHTML = '';
        }

        function scheduleNearbyCheck(lat, lng) {
            clearTimeout(nearbyTimer);
            nearbyTimer = setTimeout(() => checkNearby(lat, lng), 500);
        }

        async function checkNearby(lat, lng) {
            const mine = ++nearbyRequest;
            try {
                const res = await fetch(NEARBY_URL + '?latitude=' + lat.toFixed(6) + '&longitude=' + lng.toFixed(6), {
                    headers: {
                        'Accept': 'application/json'
                    },
                    credentials: 'same-origin'
                });
                if (!res.ok || mine !== nearbyRequest) return;
                const picked = category.value;
                const STATUS_KEYS = ['pending', 'in_review', 'in_progress', 'resolved', 'rejected'];
                // Same hazard type first (most likely the same problem), then by distance.
                const rows = ((await res.json()).data || [])
                    .map(r => ({ ...r, same: !!picked && r.category === picked }))
                    .sort((a, b) => (b.same - a.same) || (a.distance_m - b.distance_m))
                    .slice(0, 3);
                if (mine !== nearbyRequest) return;
                nearbyList.innerHTML = rows.map(r => {
                    const st = STATUS_KEYS.includes(r.status) ? r.status : 'pending';
                    return `<li><a href="${TRACK_URL}?code=${encodeURIComponent(r.reference_code)}" target="_blank" rel="noopener">
                    <span>${escapeHtml(r.category_label || 'Report')}${r.same ? ' <em class="nearby-same">Same type</em>' : ''}</span>
                    <small><span class="st-tag st-${st}">${escapeHtml(r.status_label || '')}</span> about ${Number(r.distance_m) || 0} m away · Track it</small></a></li>`;
                }).join('');
                nearbyHint.hidden = rows.length === 0;
            } catch (e) {
                /* optional hint: ignore network errors */
            }
        }

        // ---------- Arriving from "Start from where I am now" on the home page (/report?locate=1) ----------
        if (new URLSearchParams(window.location.search).get('locate') === '1') {
            document.getElementById('detectLocation')?.click();
        }

        // ---------- Arriving from the phone's Share menu (/report?shared=1, see public/sw.js) ----------
        (async function() {
            const params = new URLSearchParams(window.location.search);
            if (params.get('shared') !== '1') return;
            params.delete('shared');
            history.replaceState(null, '', window.location.pathname + (params.toString() ? `?${params}` : ''));

            let response = null;
            try {
                const cache = await caches.open('cp-share');
                response = await cache.match('/shared-photo');
                await cache.delete('/shared-photo');
            } catch (e) {
                response = null;
            }
            if (!response) {
                showFieldError(fileInput, 'We couldn\'t get the shared photo. Please choose it again.');
                return;
            }

            const blob = await response.blob();
            const name = decodeURIComponent(response.headers.get('X-File-Name') || 'shared-photo');
            const file = new File([blob], name, { type: blob.type });
            applyGpsFromFiles(addPhotos([file]));
        })();

        // ---------- Arriving from a hazard photo on the home page (/report?category=road) ----------
        (function() {
            const preset = new URLSearchParams(window.location.search).get('category');
            if (preset && [...category.options].some(o => o.value === preset)) {
                category.value = preset;
                category.dispatchEvent(new Event('change'));
            }
        })();

        // ---------- Photo compression before upload ----------
        const MAX_EDGE = 1600;

        async function compressPhoto(file) {
            try {
                if (!file || !ALLOWED_TYPES.includes(file.type) || !window.HTMLCanvasElement) return file;
                let source;
                let objectUrl = null;
                if ('createImageBitmap' in window) {
                    try {
                        source = await createImageBitmap(file, {
                            imageOrientation: 'from-image'
                        });
                    } catch (e) {
                        source = await createImageBitmap(file);
                    }
                } else {
                    objectUrl = URL.createObjectURL(file);
                    source = await new Promise((resolve, reject) => {
                        const img = new Image();
                        img.onload = () => resolve(img);
                        img.onerror = reject;
                        img.src = objectUrl;
                    });
                }
                const w = source.width || source.naturalWidth;
                const h = source.height || source.naturalHeight;
                const scale = Math.min(1, MAX_EDGE / Math.max(w, h));
                const canvas = document.createElement('canvas');
                canvas.width = Math.max(1, Math.round(w * scale));
                canvas.height = Math.max(1, Math.round(h * scale));
                const ctx = canvas.getContext('2d');
                ctx.fillStyle = '#fff'; // flatten PNG transparency
                ctx.fillRect(0, 0, canvas.width, canvas.height);
                ctx.drawImage(source, 0, 0, canvas.width, canvas.height);
                if (source.close) source.close();
                if (objectUrl) URL.revokeObjectURL(objectUrl);
                const blob = await new Promise(resolve => canvas.toBlob(resolve, 'image/jpeg', 0.8));
                if (!blob || blob.size === 0 || blob.size >= file.size) return file;
                const name = (file.name || 'photo').replace(/\.[^.]+$/, '') + '.jpg';
                return new File([blob], name, {
                    type: 'image/jpeg'
                });
            } catch (e) {
                return file;
            }
        }

        // POST with upload progress (fetch cannot report upload progress).
        function sendForm(url, formData, onProgress) {
            return new Promise((resolve, reject) => {
                const xhr = new XMLHttpRequest();
                xhr.open('POST', url);
                xhr.setRequestHeader('Accept', 'application/json');
                xhr.setRequestHeader('X-Requested-With', 'XMLHttpRequest');
                xhr.timeout = 90000; // slow 3G with a photo
                xhr.upload.onprogress = (e) => {
                    if (e.lengthComputable) onProgress(e.loaded / e.total);
                };
                xhr.onload = () => {
                    let data = {};
                    try {
                        data = JSON.parse(xhr.responseText || '{}');
                    } catch (e) {}
                    resolve({
                        status: xhr.status,
                        ok: xhr.status >= 200 && xhr.status < 300,
                        data
                    });
                };
                xhr.onerror = () => reject(new Error('network'));
                xhr.ontimeout = () => {
                    const err = new Error('timeout');
                    err.name = 'AbortError';
                    reject(err);
                };
                xhr.send(formData);
            });
        }

        // ---------- Submit ----------
        const successBox = document.getElementById('successMessage');
        const errorBox = document.getElementById('errorMessage');

        function showErrors(messages) {
            const list = (messages && messages.length ? messages : ['Something went wrong. Please try again.']);
            errorBox.innerHTML = '<ul class="mb-0 ps-3">' +
                list.map(m => `<li>${escapeHtml(m)}</li>`).join('') + '</ul>';
            errorBox.classList.remove('d-none');
            errorBox.scrollIntoView({
                behavior: 'smooth',
                block: 'center'
            });
        }

        // Maps server-side (422) field errors onto the matching inputs where possible.
        const SERVER_FIELD_MAP = {
            category: 'hazardCategory',
            latitude: 'latitude',
            longitude: 'latitude',
            barangay: 'barangay',
            location_details: 'locationDetails',
            landmark: 'landmark',
            asset_tag: 'assetTag',
            description: 'description',
            photo: 'proofPhoto',
            full_name: 'fullName',
            phone: 'phone'
        };

        function applyServerErrors(errors) {
            Object.entries(errors || {}).forEach(([key, msgs]) => {
                const id = SERVER_FIELD_MAP[key] || (key.startsWith('photos') ? 'proofPhoto' : null);
                const el = id && document.getElementById(id);
                if (el && el.type !== 'hidden') showFieldError(el, [].concat(msgs)[0]);
            });
        }

        let isSubmitting = false;

        reportForm.addEventListener('submit', async event => {
            event.preventDefault();
            if (isSubmitting) return;

            // Re-validate every step so nothing invalid slips through (e.g. edited hidden fields).
            for (let step = 1; step <= wizardPanels.length; step++) {
                const panel = wizardPanels.find(item => Number(item.dataset.wizardPanel) === step);
                const wasHidden = panel.hidden;
                if (wasHidden) panel.hidden = false;
                const ok = validateStep(step);
                if (wasHidden) panel.hidden = true;
                if (!ok) {
                    if (step !== currentStep) renderStep(step);
                    showErrors(['Please fix the highlighted fields before submitting.']);
                    return;
                }
            }

            if (!navigator.onLine) {
                showErrors(['You appear to be offline. Check your connection and try again.']);
                return;
            }

            const submitBtn = reportForm.querySelector('button[type="submit"]');
            const originalLabel = submitBtn.innerHTML;
            isSubmitting = true;
            submitBtn.disabled = true;
            submitBtn.innerHTML =
                '<span class="spinner-border spinner-border-sm me-2" aria-hidden="true"></span> Sending…';
            errorBox.classList.add('d-none');

            try {
                const formData = new FormData(reportForm);
                // Send trimmed text values.
                ['location_details', 'landmark', 'asset_tag', 'description', 'full_name', 'phone'].forEach(
                    k => {
                        const v = formData.get(k);
                        if (typeof v === 'string') formData.set(k, v.trim());
                    });
                if (category.value !== 'streetlight') formData.delete('asset_tag');
                // Where the photo was taken: the server checks it against the pin and keeps the photo's location.
                const takenAt = photoGps();
                if (takenAt) {
                    formData.set('photo_latitude', takenAt.lat.toFixed(6));
                    formData.set('photo_longitude', takenAt.lng.toFixed(6));
                }

                // Shrink big phone photos before upload (falls back to the original on any error).
                // The first is the main "photo"; the rest go as "photos[]".
                formData.delete('photo');
                formData.delete('photos[]');
                for (let i = 0; i < photos.length; i++) {
                    submitBtn.innerHTML =
                        '<span class="spinner-border spinner-border-sm me-2" aria-hidden="true"></span> Preparing photo' +
                        (photos.length > 1 ? ` ${i + 1} of ${photos.length}` : '') + '…';
                    const photo = await compressPhoto(photos[i].file);
                    formData.append(i === 0 ? 'photo' : 'photos[]', photo, photo.name);
                }

                const response = await sendForm(POST_URL, formData, (fraction) => {
                    const pct = Math.round(fraction * 100);
                    submitBtn.innerHTML =
                        '<span class="spinner-border spinner-border-sm me-2" aria-hidden="true"></span> Sending… ' +
                        pct + '%';
                });
                const data = response.data;

                if (response.status === 422) {
                    applyServerErrors(data.errors);
                    showErrors(Object.values(data.errors || {}).flat());
                    return;
                }
                if (response.status === 409 && data.reference) {
                    // Already reported by this resident: send them to the ticket they have.
                    showErrors([data.message]);
                    const trackHref = data.track_url || (TRACK_URL + '?code=' + encodeURIComponent(data.reference));
                    errorBox.insertAdjacentHTML('beforeend',
                        `<a class="btn btn-dark mt-2 d-inline-flex align-items-center" style="min-height:44px" href="${escapeHtml(trackHref)}">` +
                        `<i class="bi bi-search me-1" aria-hidden="true"></i>Track ${escapeHtml(data.reference)}</a>`);
                    return;
                }
                if (response.status === 419) {
                    showErrors(['Your session expired. Please refresh the page and try again.']);
                    return;
                }
                if (response.status === 413) {
                    showErrors(['The photo is too large to upload. Please choose a smaller image.']);
                    return;
                }
                if (response.status === 429) {
                    showErrors([data.message || 'You have sent several reports recently. Please wait a while and try again.']);
                    return;
                }
                if (!response.ok) {
                    showErrors([data.message || 'Something went wrong. Please try again.']);
                    return;
                }
                if (!data.reference) {
                    showErrors([
                        'Your report was received but no reference code was returned. Please contact the city office.'
                    ]);
                    return;
                }

                const categoryLabel = category.options[category.selectedIndex]?.text || '';
                document.getElementById('referenceCode').textContent = data.reference;
                document.getElementById('trackLink').href = TRACK_URL + '?code=' + encodeURIComponent(data.reference);
                rememberReport(data.reference, categoryLabel);
                // Confirmation page: big code, copy, what happens next (bookmarkable).
                if (data.confirm_url) {
                    window.location.assign(data.confirm_url);
                    return;
                }
                successBox.classList.add('show');
                reportForm.reset();
                clearPhoto();
                reportForm.querySelectorAll('.field-error').forEach(el => el.textContent = '');
                reportForm.querySelectorAll('.is-invalid').forEach(el => el.classList.remove('is-invalid'));
                assetField.hidden = true;
                locationButton.disabled = false;
                locationButton.innerHTML = '<i class="bi bi-crosshair me-1"></i> Use my location';
                resetPicker();
                renderStep(1);
                successBox.scrollIntoView({
                    behavior: 'smooth',
                    block: 'center'
                });
                successBox.focus({
                    preventScroll: true
                });
            } catch (err) {
                if (err && err.name === 'AbortError') {
                    showErrors(['The request took too long. Check your connection and try again.']);
                } else {
                    showErrors(['Network error. Check your connection and try again.']);
                }
            } finally {
                isSubmitting = false;
                submitBtn.disabled = false;
                submitBtn.innerHTML = originalLabel;
            }
        });
    </script>
</body>

</html>
