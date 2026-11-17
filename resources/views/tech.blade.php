<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Technician dashboard — CivicPatrol Panabo</title>

    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">

    <!-- App CSS (Vite) -->
    @vite(['resources/css/app.css', 'resources/css/staff.css', 'resources/js/interactions.js'])

    @vite('resources/css/pages/tech.css')
    <x-pwa-head />
    <x-orion-tag />
</head>

<body class="tech-page tp d-flex flex-column min-vh-100">

    @php
        $user = auth()->user();
        $urgency = fn ($report) => ucfirst($report->priority ?: 'normal');
        $blockReasons = \App\Models\WorkOrder::BLOCK_REASONS;
        // Barangay names may already carry a "Brgy." prefix; never print it twice.
        $brgy = fn (?string $name) => $name ? 'Brgy. ' . preg_replace('/^(brgy\.?|barangay)\s*/i', '', $name) : 'Unknown barangay';
        $place = fn ($report) => $brgy($report->barangay) . ($report->location_details ? ' (' . $report->location_details . ')' : '');
        $hazard = fn ($report) => $report->category_label . ($report->asset_tag ? ' (Pole ID: ' . $report->asset_tag . ')' : '');
        // Everything the ticket modal needs, carried on the button that opens it.
        $jobAttrs = fn ($wo, string $view) => new \Illuminate\View\ComponentAttributeBag([
            'data-bs-toggle' => 'modal',
            'data-bs-target' => '#ticketModal',
            'data-id' => $wo->id,
            'data-ticket' => $wo->report->reference_code,
            'data-hazard' => $hazard($wo->report),
            'data-location' => $place($wo->report),
            'data-coords' => $wo->report->latitude . ', ' . $wo->report->longitude,
            'data-description' => $wo->report->description,
            'data-photo' => $wo->report->photo_url,
            'data-urgency' => $urgency($wo->report),
            'data-view' => $view,
        ]);
    @endphp

    <!-- NAVBAR -->
    <nav class="navbar navbar-dark bg-theme-black fixed-top border-bottom border-dark-subtle py-2">
        <div class="container-fluid px-3">
            <a class="cp-brand" href="{{ url('/') }}" aria-label="CivicPatrol home">
                <span class="cp-brand-mark"><i class="bi bi-shield-check"></i></span>
                <span class="cp-brand-word">Civic<em>Patrol</em></span>
            </a>

            <div class="d-flex align-items-center gap-2">
                <span class="text-white-50 small fw-semibold d-none d-sm-inline">{{ $user->unit ?? $user->name }}</span>
                <a href="#schedule" class="btn btn-sm btn-outline-light py-0 px-2" title="Job calendar" aria-label="Job calendar">
                    <i class="bi bi-calendar3"></i>
                </a>
                <a href="{{ route('account.edit') }}" class="btn btn-sm btn-outline-light py-0 px-2" title="My account" aria-label="My account">
                    <i class="bi bi-person-circle"></i>
                </a>
                <form method="POST" action="{{ route('tech.logout') }}" class="d-inline">
                    @csrf
                    <button type="submit" class="btn btn-sm btn-outline-light ms-1 py-0 px-2" title="Logout" aria-label="Logout">
                        <i class="bi bi-box-arrow-right"></i>
                    </button>
                </form>
            </div>
        </div>
    </nav>

    <main class="container-fluid px-3 mb-5 tp-main">

        @if (session('success'))
        <div class="alert tp-success alert-dismissible fade show mt-3" role="status" data-celebrate>
            <svg class="tp-check" viewBox="0 0 48 48" width="40" height="40" aria-hidden="true">
                <circle class="tp-check-ring" cx="24" cy="24" r="21" pathLength="1"></circle>
                <path class="tp-check-tick" d="M14 25l7 7 13-15" pathLength="1"></path>
            </svg>
            <p class="tp-success-msg">{{ session('success') }}</p>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
        @endif

        @if ($errors->any())
        <div class="alert alert-danger alert-dismissible fade show small mt-3" role="alert">
            <i class="bi bi-exclamation-triangle-fill me-1" aria-hidden="true"></i> {{ $errors->first() }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
        @endif

        <!-- WHO AND WHERE, with the day's numbers beside it -->
        <div class="tp-top">
            <header class="tp-head">
                <h1 class="tp-title">Your jobs</h1>
                <p class="tp-sub">
                    <span id="tpGreet">Hello</span>, <strong>{{ $user->name }}</strong>
                    @if ($zone->isNotEmpty())<span class="tp-zone">Zone: {{ $zone->map($brgy)->implode(' & ') }}</span>@endif
                </p>
            </header>

            <!-- 1. DAY AT A GLANCE (assigned = to do + awaiting admin, so it is not shown separately) -->
            <section class="tp-band" aria-label="Today at a glance">
                <div class="tp-fig">
                    <span class="tp-value is-go" data-count="{{ $stats['in_progress'] }}">{{ $stats['in_progress'] }}</span>
                    <span class="tp-label">To do</span>
                </div>
                <div class="tp-fig">
                    <span class="tp-value" data-count="{{ $stats['pending'] }}">{{ $stats['pending'] }}</span>
                    <span class="tp-label">Awaiting admin</span>
                </div>
                <div class="tp-fig">
                    <span class="tp-value" data-count="{{ $stats['completed'] }}">{{ $stats['completed'] }}</span>
                    <span class="tp-label">Closed today</span>
                </div>
            </section>
        </div>

        <!-- 2. ACTIVE WORK ORDER -->
        @if ($active)
        @php
            $r = $active->report;
            $isBlocked = $active->blocked_at && $active->review_status !== 'rejected';
            $isRejected = $active->review_status === 'rejected';
        @endphp
        <section class="tp-panel tp-job" aria-labelledby="tp-job-title">
            @if ($isRejected)
            <div class="tp-flag is-redo" role="note">
                <span class="tp-chip is-redo"><i class="bi bi-arrow-repeat" aria-hidden="true"></i>Proof rejected · redo</span>
                @if ($active->review_note)<p class="tp-flag-note">{{ $active->review_note }}</p>@endif
            </div>
            @elseif ($isBlocked)
            <div class="tp-flag is-blocked" role="note">
                <span class="tp-chip is-blocked"><i class="bi bi-exclamation-triangle-fill" aria-hidden="true"></i>Escalated</span>
                <p class="tp-flag-note">{{ $blockReasons[$active->blocked_reason] ?? 'Blocked' }}@if ($active->blocked_note) — {{ $active->blocked_note }}@endif</p>
            </div>
            @endif

            <div class="tp-job-body">
                <div class="tp-job-info">
                    <p class="tp-meta">
                        @unless ($isRejected || $isBlocked)<span class="tp-chip is-active"><i class="bi bi-pin-map-fill" aria-hidden="true"></i>Active job</span>@endunless
                        <span>#{{ $r->reference_code }}@if ($r->dispatched_at) · Dispatched {{ $r->dispatched_at->diffForHumans() }}@endif</span>
                    </p>
                    <h2 id="tp-job-title" class="tp-job-title">
                        {{ $r->category_label }}@if ($r->asset_tag)<span class="tp-asset">{{ $r->asset_tag }}</span>@endif
                    </h2>
                    <p class="tp-where"><i class="bi bi-geo-alt-fill" aria-hidden="true"></i><span>{{ $place($r) }}@if ($r->landmark), {{ $r->landmark }}@endif</span></p>

                    <div class="tp-report">
                        @if ($r->photo_url)
                        <a href="{{ $r->photo_url }}" target="_blank" rel="noopener" class="tp-shot" aria-label="Open the resident's photo">
                            <img src="{{ $r->photo_url }}" alt="" width="88" height="88" loading="lazy" decoding="async">
                        </a>
                        @endif
                        <div>
                            <span class="tp-label">Resident said</span>
                            <p class="tp-quote">&ldquo;{{ $r->description }}&rdquo;</p>
                            @unless ($r->photo_url)<span class="tp-meta">No photo from the resident</span>@endunless
                        </div>
                    </div>
                </div>

                <div class="tp-actions">
                    <button type="button" class="btn btn-theme-green btn-lg tp-primary" {{ $jobAttrs($active, 'complete') }}>
                        <i class="bi bi-check-circle-fill me-2" aria-hidden="true"></i>Mark as complete
                    </button>
                    <a href="https://www.google.com/maps?q={{ $r->latitude }},{{ $r->longitude }}" target="_blank" rel="noopener"
                        class="btn btn-outline-dark tp-secondary" aria-label="Navigate with Google Maps" title="Lat {{ $r->latitude }}, Lng {{ $r->longitude }}">
                        <i class="bi bi-sign-turn-right-fill me-2" aria-hidden="true"></i>Navigate
                    </a>
                    <x-street-view-link class="btn btn-outline-dark tp-secondary" :lat="$r->latitude" :lng="$r->longitude"
                        aria-label="See the spot in Google Street View">
                        <i class="bi bi-person-walking me-2" aria-hidden="true"></i>Street View
                    </x-street-view-link>
                    <button type="button" class="btn tp-blocker" {{ $jobAttrs($active, 'blocked') }}>
                        <i class="bi bi-exclamation-triangle me-2" aria-hidden="true"></i>Can't finish? Report a blocker
                    </button>
                    <p class="tp-hint">An admin checks your proof photo, then closes the ticket.</p>
                </div>
            </div>
        </section>
        @else
        <section class="tp-panel tp-empty">
            <svg class="tp-check is-lg" viewBox="0 0 48 48" width="56" height="56" aria-hidden="true">
                <circle class="tp-check-ring" cx="24" cy="24" r="21" pathLength="1"></circle>
                <path class="tp-check-tick" d="M14 25l7 7 13-15" pathLength="1"></path>
            </svg>
            <div>
                <h2 class="tp-h2">All clear</h2>
                <p>No active jobs right now. New dispatches for your crew will appear here.</p>
            </div>
        </section>
        @endif

        <!-- 3. NEXT JOBS: each row opens the ticket -->
        @if ($queue->isNotEmpty())
        <section class="tp-panel" aria-labelledby="tp-queue-title">
            <header class="tp-panel-head">
                <h2 id="tp-queue-title" class="tp-h2">Next jobs</h2>
                <span class="tp-meta">{{ $queue->count() }} in your queue</span>
            </header>
            <ul class="tp-list">
                @foreach ($queue as $wo)
                @php $q = $wo->report; @endphp
                <li>
                    <button type="button" class="tp-row" {{ $jobAttrs($wo, 'quick') }}>
                        <span class="tp-row-main">
                            <span class="tp-row-title">
                                {{ $q->category_label }}@if ($q->asset_tag) <span class="tp-asset">{{ $q->asset_tag }}</span>@endif
                                @if ($wo->review_status === 'rejected')
                                <span class="tp-tag is-redo">Redo</span>
                                @elseif ($wo->blocked_at)
                                <span class="tp-tag is-blocked">Blocked</span>
                                @endif
                                @if ($q->priority === 'urgent')
                                <span class="tp-tag is-urgent">Urgent</span>
                                @elseif ($q->priority === 'high')
                                <span class="tp-tag is-high">High</span>
                                @endif
                            </span>
                            <span class="tp-meta">{{ $q->reference_code }} · {{ $brgy($q->barangay) }}</span>
                        </span>
                        <i class="bi bi-chevron-right tp-chev" aria-hidden="true"></i>
                    </button>
                </li>
                @endforeach
            </ul>
        </section>
        @endif

        <!-- 4. SUBMITTED TODAY: only when there is something to show -->
        @if ($recent->isNotEmpty())
        <section class="tp-panel" aria-labelledby="tp-recent-title">
            <header class="tp-panel-head">
                <h2 id="tp-recent-title" class="tp-h2">Submitted today</h2>
            </header>
            <ul class="tp-list">
                @foreach ($recent as $wo)
                <li class="tp-row is-static">
                    <span class="tp-row-main">
                        <span class="tp-row-title">{{ $wo->report->reference_code }}</span>
                        <span class="tp-meta">{{ $brgy($wo->report->barangay) }} · {{ $wo->proof_submitted_at->format('h:i A') }}</span>
                    </span>
                    @if ($wo->review_status === 'approved')
                    <span class="tp-tag is-ok">Verified &amp; closed</span>
                    @elseif ($wo->review_status === 'rejected')
                    <span class="tp-tag is-redo">Rejected · redo</span>
                    @else
                    <span class="tp-tag is-wait">Awaiting admin</span>
                    @endif
                </li>
                @endforeach
            </ul>
        </section>
        @endif

        <!-- 5. JOB CALENDAR -->
        @include('tech.partials.calendar')

    </main>

    @if ($active)
    <!-- Phones: when the job's buttons are still below the fold, the main action waits at the bottom -->
    <div class="tp-dock" id="tpDock" hidden aria-hidden="true">
        <button type="button" class="btn btn-theme-green btn-lg tp-dock-btn" id="tpDockBtn">
            <i class="bi bi-check-circle-fill me-2" aria-hidden="true"></i>Mark as complete
        </button>
    </div>
    @endif

    <!-- ================= ACTION MODAL: quick view / completion / escalation ================= -->
    <div class="modal fade" id="ticketModal" tabindex="-1" aria-label="Ticket actions" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable modal-lg">
            <div class="modal-content">
                <div class="modal-header border-0 pb-0">
                    <div class="d-flex align-items-center gap-2 flex-wrap">
                        <h6 class="fw-bold text-dark mb-0" id="mqTicketId">Ticket #</h6>
                        <span class="badge bg-secondary" id="mqUrgency">—</span>
                    </div>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body pt-3">

                    <!-- VIEW 1: TICKET QUICK VIEW -->
                    <div id="viewQuick">
                        <div class="bg-light p-3 rounded mb-3 border">
                            <div class="row g-2 mb-2">
                                <div class="col-md-6">
                                    <span class="d-block text-muted small fw-semibold">Hazard type</span>
                                    <strong class="text-dark" id="mqHazard">—</strong>
                                </div>
                                <div class="col-md-6">
                                    <span class="d-block text-muted small fw-semibold">Location</span>
                                    <strong class="text-dark" id="mqLocation">—</strong>
                                </div>
                            </div>
                            <div class="d-flex flex-column flex-sm-row justify-content-between align-items-sm-center gap-2 pt-2 border-top">
                                <span class="small text-muted"><i class="bi bi-crosshair me-1"></i><span id="mqCoords">Coordinates: —</span></span>
                                <a href="#" target="_blank" rel="noopener" class="btn btn-sm btn-outline-secondary fw-bold" id="mqMapsLink">
                                    <i class="bi bi-map-fill me-1"></i>Navigate with Google Maps / Waze
                                </a>
                                <a href="#" target="_blank" rel="noopener" class="btn btn-sm btn-outline-secondary fw-bold" id="mqStreetViewLink">
                                    <i class="bi bi-person-walking me-1" aria-hidden="true"></i>Street View
                                </a>
                            </div>
                        </div>

                        <div class="mb-2">
                            <span class="d-block small fw-bold text-muted mb-1">What the resident reported</span>
                            <blockquote class="resident-quote mb-2" id="mqDescription">—</blockquote>
                            <a href="#" target="_blank" rel="noopener" id="mqPhotoLink" class="btn btn-sm btn-link text-theme-green text-decoration-none p-0 fw-semibold">
                                <i class="bi bi-image me-1"></i>View Initial Reported Photo
                            </a>
                        </div>

                        <hr class="my-3 text-secondary opacity-25">

                        <h6 class="fw-bold text-dark mb-3"><i class="bi bi-wrench-adjustable text-theme-green me-1"></i>Field actions</h6>
                        <div class="d-grid d-sm-flex gap-2">
                            <button type="button" class="btn btn-theme-green btn-lg fw-bold py-3 flex-fill js-goto-view" data-view-target="complete">
                                <i class="bi bi-check-circle-fill me-2"></i>Mark as complete
                            </button>
                            <button type="button" class="btn btn-outline-danger btn-lg fw-bold py-3 flex-fill js-goto-view" data-view-target="blocked">
                                <i class="bi bi-exclamation-triangle-fill me-2"></i>Report blocker / escalate
                            </button>
                        </div>
                        <small class="text-muted d-block mt-2" style="font-size: 0.74rem;">
                            <i class="bi bi-shield-check me-1 text-theme-green"></i>Mark as complete submits your repair log with proof photo and sets the ticket to <strong>awaiting admin verification</strong>. Only an admin can verify and close the ticket.
                        </small>
                    </div>

                    <!-- VIEW 2: COMPLETION FORM -->
                    <div id="viewComplete" hidden>
                        <button type="button" class="btn btn-link btn-sm text-theme-green text-decoration-none p-0 mb-3 js-back-quick">
                            <i class="bi bi-arrow-left me-1"></i>Back to ticket details
                        </button>
                        <h6 class="fw-bold text-dark mb-1"><i class="bi bi-check-circle-fill text-theme-green me-1"></i>Mark as complete</h6>
                        <p class="small text-muted mb-3">Submitting sets this ticket to <strong>awaiting admin verification</strong>. An admin reviews your proof photo before closure.</p>

                        <form id="completeForm" action="#" method="POST" enctype="multipart/form-data"
                            data-url-template="{{ route('tech.proof', ['workOrder' => '__ID__']) }}">
                            @csrf

                            <div class="mb-3">
                                <label for="actionTaken" class="form-label small fw-bold text-dark">Action Taken / Material Used <span class="text-danger">*</span></label>
                                <textarea class="form-control" id="actionTaken" name="action_taken" rows="3" minlength="5" maxlength="1000" placeholder="Describe actions taken..." required></textarea>
                            </div>

                            <div class="mb-1">
                                <label class="form-label small fw-bold text-dark">Proof Completion Photo <span class="text-danger">*</span></label>
                                <div class="p-3 text-center upload-area">
                                    <div class="d-flex justify-content-center gap-2 mb-2">
                                        <label class="btn btn-sm btn-theme-green fw-bold mb-0" for="completePhotoInput">
                                            <i class="bi bi-camera-fill me-1"></i>Take after-repair photo
                                        </label>
                                        <label class="btn btn-sm btn-outline-secondary fw-semibold mb-0" for="completePhotoInput">
                                            <i class="bi bi-folder2-open me-1"></i>Choose File
                                        </label>
                                    </div>
                                    <span class="badge bg-success-subtle text-success border border-success p-2 small d-none" id="completePhotoBadge">
                                        <i class="bi bi-check-circle-fill me-1"></i><span id="completePhotoName"></span> (<span id="completePhotoSize"></span>)
                                    </span>
                                    <div>
                                        <button type="button" class="btn btn-link btn-sm text-danger p-0 small d-none" id="completePhotoRemove">
                                            <i class="bi bi-trash3 me-1"></i>Remove photo
                                        </button>
                                    </div>
                                    <input type="file" class="modal-file-input" id="completePhotoInput" name="proof_photo" accept="image/jpeg,image/png,image/webp" capture="environment" required>
                                </div>
                                <div class="small text-muted mt-1" style="font-size: 0.74rem;">JPG, PNG, or WEBP · Up to 10 MB · Required before admin verification.</div>
                            </div>
                        </form>
                    </div>

                    <!-- VIEW 3: BLOCKED / ESCALATION FORM -->
                    <div id="viewBlocked" hidden>
                        <button type="button" class="btn btn-link btn-sm text-theme-green text-decoration-none p-0 mb-3 js-back-quick">
                            <i class="bi bi-arrow-left me-1"></i>Back to ticket details
                        </button>
                        <h6 class="fw-bold text-dark mb-1"><i class="bi bi-exclamation-triangle-fill text-danger me-1"></i>Report Blocker / Escalate</h6>
                        <p class="small text-muted mb-3">The admin will see a Blocked flag on this ticket in their Reports list and can reassign, unblock, or escalate it.</p>

                        <form id="blockedForm" action="#" method="POST"
                            data-url-template="{{ route('tech.block', ['workOrder' => '__ID__']) }}">
                            @csrf

                            <div class="mb-3">
                                <label for="blockReason" class="form-label small fw-bold text-dark">Reason <span class="text-danger">*</span></label>
                                <select class="form-select" id="blockReason" name="block_reason" required>
                                    <option value="" selected disabled>Select a reason</option>
                                    @foreach ($blockReasons as $value => $label)
                                    <option value="{{ $value }}">{{ $label }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="mb-1">
                                <label for="blockNote" class="form-label small fw-bold text-dark">Details <span class="text-muted fw-normal">(optional)</span></label>
                                <textarea class="form-control" id="blockNote" name="block_note" rows="3" maxlength="500" placeholder="Add any details that help the admin act on this..."></textarea>
                            </div>
                        </form>
                    </div>

                </div>
                <div class="modal-footer border-0 pt-0">
                    <button type="button" class="btn btn-outline-secondary fw-semibold" data-bs-dismiss="modal" id="modalCancelBtn">Close</button>
                    <button type="submit" form="completeForm" class="btn btn-theme-green fw-bold px-4 modal-submit-btn" id="completeSubmitBtn" hidden>
                        <i class="bi bi-cloud-upload-fill me-2"></i>Submit for admin verification
                    </button>
                    <button type="submit" form="blockedForm" class="btn btn-danger fw-bold px-4 modal-submit-btn" id="blockedSubmitBtn" hidden>
                        <i class="bi bi-send-fill me-2"></i>Escalate ticket
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- FOOTER -->
    <footer class="bg-theme-black text-white-50 py-3 mt-auto border-top border-secondary border-opacity-25">
        <div class="container-fluid px-3 text-center text-md-start">
            <div class="row align-items-center">
                <div class="col-md-6 mb-2 mb-md-0">
                    <p class="mb-0 text-white fw-semibold small">CivicPatrol | Panabo City Public Asset Protection</p>
                    <small style="font-size: 0.75rem;">Emergency Contacts | Terms of Use | LGU Public Works Department</small>
                </div>
                <div class="col-md-6 text-md-end">
                    <small style="font-size: 0.75rem;">&copy; {{ date('Y') }} Panabo City LGU. All rights reserved.</small>
                </div>
            </div>
        </div>
    </footer>

    <!-- Bootstrap 5 JS (required for modals) -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        (function () {
            'use strict';

            /* ---------- modal views ---------- */
            const ticketModalEl = document.getElementById('ticketModal');
            const views = {
                quick: document.getElementById('viewQuick'),
                complete: document.getElementById('viewComplete'),
                blocked: document.getElementById('viewBlocked')
            };
            const cancelBtn = document.getElementById('modalCancelBtn');
            const completeSubmitBtn = document.getElementById('completeSubmitBtn');
            const blockedSubmitBtn = document.getElementById('blockedSubmitBtn');
            const completeForm = document.getElementById('completeForm');
            const blockedForm = document.getElementById('blockedForm');

            function showView(name) {
                Object.keys(views).forEach(function (key) {
                    views[key].hidden = key !== name;
                });
                completeSubmitBtn.hidden = name !== 'complete';
                blockedSubmitBtn.hidden = name !== 'blocked';
                cancelBtn.textContent = name === 'quick' ? 'Close' : 'Cancel';
            }

            function urgencyClass(level) {
                if (level === 'Urgent') return 'bg-danger';
                if (level === 'High') return 'bg-dark text-white';
                return 'bg-secondary';
            }

            // Each opener button carries its job data + the starting view.
            function fillTicketModal(button) {
                const id = button.dataset.id;
                completeForm.action = completeForm.dataset.urlTemplate.replace('__ID__', id);
                blockedForm.action = blockedForm.dataset.urlTemplate.replace('__ID__', id);

                document.getElementById('mqTicketId').textContent = 'Ticket #' + (button.dataset.ticket || '');
                document.getElementById('mqHazard').textContent = button.dataset.hazard || '—';
                document.getElementById('mqLocation').textContent = button.dataset.location || '—';

                const coords = (button.dataset.coords || '').split(',');
                document.getElementById('mqCoords').textContent = coords.length === 2
                    ? 'Coordinates: Lat ' + coords[0].trim() + ', Lng ' + coords[1].trim()
                    : 'Coordinates: —';
                document.getElementById('mqMapsLink').href =
                    'https://www.google.com/maps?q=' + encodeURIComponent((button.dataset.coords || '').replace(/\s/g, ''));
                const streetView = document.getElementById('mqStreetViewLink');
                streetView.hidden = coords.length !== 2;
                streetView.href = 'https://www.google.com/maps/@?api=1&map_action=pano&viewpoint=' +
                    encodeURIComponent((button.dataset.coords || '').replace(/\s/g, ''));

                document.getElementById('mqDescription').textContent = '“' + (button.dataset.description || '—') + '”';
                const photoLink = document.getElementById('mqPhotoLink');
                photoLink.href = button.dataset.photo || '#';
                photoLink.hidden = !button.dataset.photo;

                const urgency = document.getElementById('mqUrgency');
                urgency.textContent = button.dataset.urgency || '—';
                urgency.className = 'badge ' + urgencyClass(button.dataset.urgency);
            }

            document.querySelectorAll('[data-ticket][data-view]').forEach(function (button) {
                button.addEventListener('click', function () {
                    fillTicketModal(button);
                    showView(button.dataset.view);
                });
            });

            document.querySelectorAll('.js-goto-view').forEach(function (button) {
                button.addEventListener('click', function () {
                    showView(button.dataset.viewTarget);
                });
            });
            document.querySelectorAll('.js-back-quick').forEach(function (button) {
                button.addEventListener('click', function () {
                    showView('quick');
                });
            });

            /* ---------- proof photo picker ---------- */
            const completePhotoInput = document.getElementById('completePhotoInput');
            const completePhotoBadge = document.getElementById('completePhotoBadge');
            const completePhotoRemove = document.getElementById('completePhotoRemove');

            function showCompletePhoto(file) {
                if (!file) return;
                if (!['image/jpeg', 'image/png', 'image/webp'].includes(file.type) || file.size > 10 * 1024 * 1024) {
                    completePhotoInput.value = '';
                    alert('Choose a JPG, PNG, or WEBP image under 10 MB.');
                    return;
                }
                document.getElementById('completePhotoName').textContent = file.name;
                document.getElementById('completePhotoSize').textContent = (file.size / 1024 / 1024).toFixed(2) + ' MB';
                completePhotoBadge.classList.remove('d-none');
                completePhotoRemove.classList.remove('d-none');
            }
            completePhotoInput.addEventListener('change', function () {
                showCompletePhoto(completePhotoInput.files[0]);
            });
            completePhotoRemove.addEventListener('click', function () {
                completePhotoInput.value = '';
                completePhotoBadge.classList.add('d-none');
                completePhotoRemove.classList.add('d-none');
            });

            /* ---------- dirty-guard on modal close ---------- */
            function isDirty() {
                return document.getElementById('actionTaken').value.trim() !== ''
                    || completePhotoInput.files.length > 0
                    || document.getElementById('blockReason').value !== ''
                    || document.getElementById('blockNote').value.trim() !== '';
            }
            ticketModalEl.addEventListener('hide.bs.modal', function (event) {
                if (ticketModalEl.dataset.submitted === '1') return;
                if (isDirty() && !window.confirm('Discard unsaved changes?')) {
                    event.preventDefault();
                }
            });
            ticketModalEl.addEventListener('hidden.bs.modal', function () {
                if (ticketModalEl.dataset.submitted === '1') return;
                completeForm.reset();
                blockedForm.reset();
                completePhotoBadge.classList.add('d-none');
                completePhotoRemove.classList.add('d-none');
            });

            /* ---------- real submissions (posted to Laravel) ---------- */
            [[completeForm, completeSubmitBtn], [blockedForm, blockedSubmitBtn]].forEach(function (pair) {
                const form = pair[0];
                const button = pair[1];
                form.addEventListener('submit', function (event) {
                    if (!form.checkValidity()) {
                        event.preventDefault();
                        form.reportValidity();
                        return;
                    }
                    ticketModalEl.dataset.submitted = '1';   // skip the discard prompt
                    button.disabled = true;                  // prevent double submits
                    button.innerHTML = '<span class="spinner-border spinner-border-sm me-2" aria-hidden="true"></span>Sending…';
                });
            });
        })();
    </script>

    <!-- Motion + small touches. Everything here is optional: the page works the same without it. -->
    <script src="https://cdn.jsdelivr.net/npm/motion@11.11.13/dist/motion.js"></script>
    <script>
        (function () {
            var M = window.Motion;
            var calm = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
            var ease = [0.16, 1, 0.3, 1];
            var spring = [0.34, 1.56, 0.64, 1];
            var buzz = function (pattern) { try { if (navigator.vibrate) navigator.vibrate(pattern); } catch (e) {} };

            /* Greeting follows the crew's own clock, not the server's. */
            var greet = document.getElementById('tpGreet');
            if (greet) {
                var hour = new Date().getHours();
                greet.textContent = hour < 12 ? 'Good morning' : hour < 18 ? 'Good afternoon' : 'Good evening';
            }

            /* A short tap on the phone when the crew starts an action. */
            document.querySelectorAll('.tp-actions button, #tpDockBtn').forEach(function (b) {
                b.addEventListener('click', function () { buzz(12); });
            });

            /* The main action waits at the bottom of a phone while the buttons are still below the fold. */
            var dock = document.getElementById('tpDock');
            var actions = document.querySelector('.tp-actions');
            if (dock && actions && 'IntersectionObserver' in window) {
                document.getElementById('tpDockBtn').addEventListener('click', function () {
                    document.querySelector('.tp-primary').click();
                });
                var shown = false;
                new IntersectionObserver(function (entries) {
                    var e = entries[0];
                    var below = !e.isIntersecting && e.boundingClientRect.top > 0;
                    if (below === shown) return;
                    shown = below;
                    dock.hidden = !below;
                    dock.setAttribute('aria-hidden', String(!below));
                    if (below && M && !calm) M.animate(dock, { y: [28, 0], opacity: [0, 1] }, { duration: 0.5, ease: ease });
                }).observe(actions);
            }

            if (!M || calm) return;

            /* The check draws itself: ring first, then the tick. */
            function drawCheck(root, delay) {
                var ring = root.querySelector('.tp-check-ring');
                var tick = root.querySelector('.tp-check-tick');
                if (ring) M.animate(ring, { strokeDashoffset: [1, 0] }, { duration: 0.6, delay: delay, ease: ease });
                if (tick) M.animate(tick, { strokeDashoffset: [1, 0] }, { duration: 0.4, delay: delay + 0.45, ease: ease });
            }

            /* Job finished: a small burst around the check, once. Sized to the moment. */
            function burst(anchor) {
                var box = anchor.getBoundingClientRect();
                var cx = box.left + box.width / 2 + window.scrollX;
                var cy = box.top + box.height / 2 + window.scrollY;
                var colors = ['#ffc414', '#111412', '#0f7a43', '#ffffff'];
                for (var i = 0; i < 14; i++) {
                    var s = document.createElement('span');
                    s.className = 'tp-spark';
                    s.style.left = cx + 'px';
                    s.style.top = cy + 'px';
                    s.style.background = colors[i % colors.length];
                    document.body.appendChild(s);
                    var a = (i / 14) * Math.PI * 2 + Math.random() * 0.4;
                    var d = 40 + Math.random() * 36;
                    M.animate(s, { x: [0, Math.cos(a) * d], y: [0, Math.sin(a) * d], scale: [1, 0.3], opacity: [1, 0] },
                        { duration: 0.8 + Math.random() * 0.3, delay: 0.4, ease: ease });
                    (function (node) { setTimeout(function () { node.remove(); }, 1700); })(s);
                }
            }

            var win = document.querySelector('[data-celebrate]');
            if (win) {
                buzz([30, 60, 30]);
                M.animate(win, { y: [-10, 0] }, { duration: 0.5, ease: ease });
                drawCheck(win, 0.1);
                burst(win.querySelector('.tp-check'));
            }
            var clear = document.querySelector('.tp-empty .tp-check');
            if (clear) drawCheck(clear.parentElement, 0.5);

            /* The page settles in: frame first, then the job's parts one after another. */
            M.animate('.tp-top, .tp-panel:not(.tp-job)', { y: [10, 0] }, { delay: M.stagger(0.05), duration: 0.6, ease: ease });
            M.animate('.tp-job > *', { opacity: [0, 1], y: [8, 0] }, { delay: M.stagger(0.06, { startDelay: 0.2 }), duration: 0.55, ease: ease });
            M.animate('.tp-job-title', { filter: ['blur(6px)', 'blur(0px)'] }, { duration: 0.7, delay: 0.3, ease: ease });

            /* The status chip says its state once: redo turns, blocked shakes, active drops in. */
            var chip = document.querySelector('.tp-chip');
            var glyph = chip && chip.querySelector('i');
            if (glyph) {
                if (chip.classList.contains('is-redo')) M.animate(glyph, { rotate: [0, 360] }, { duration: 0.9, delay: 0.7, ease: ease });
                else if (chip.classList.contains('is-blocked')) M.animate(glyph, { x: [0, -3, 3, -2, 2, 0] }, { duration: 0.5, delay: 0.7 });
                else M.animate(glyph, { y: [-8, 0], opacity: [0, 1] }, { duration: 0.5, delay: 0.7, ease: spring });
            }

            /* The day's numbers count up. */
            document.querySelectorAll('[data-count]').forEach(function (el) {
                var to = Number(el.dataset.count);
                if (!to) return;
                M.animate(0, to, { duration: 0.8, ease: ease, onUpdate: function (v) { el.textContent = Math.round(v).toLocaleString(); } });
            });

            /* The calendar fills in when it scrolls into view, and today lands with a small pop. */
            var cal = document.querySelector('.job-cal');
            if (cal && M.inView) {
                M.inView(cal, function () {
                    M.animate(cal, { y: [10, 0] }, { duration: 0.6, ease: ease });
                    M.animate('.job-cal-day .job-chip, .job-cal-day .job-dots', { opacity: [0, 1], y: [4, 0] }, { delay: M.stagger(0.03, { startDelay: 0.15 }), duration: 0.4, ease: ease });
                    M.animate('.job-cal-day.is-today .job-cal-num', { scale: [0.6, 1] }, { duration: 0.5, delay: 0.3, ease: spring });
                }, { amount: 0.15 });
            }
        })();
    </script>
</body>

</html>

