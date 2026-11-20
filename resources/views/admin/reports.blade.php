@extends('layouts.admin', ['active' => 'reports'])

@php
    // Shared by the City admin stream and the barangay portal (Barangay\DashboardController).
    $portal ??= 'admin';
    $isBarangay = $portal === 'barangay';
    $listRoute = $isBarangay ? 'barangay.reports' : 'admin.reports';
    // Barangay-only narrowing (search word and hazard category); the City admin page passes neither.
    $search ??= null;
    $category ??= null;
    $narrow = fn (?string $status) => array_filter(['status' => $status, 'q' => $search, 'category' => $category]);
    $actionRoute = fn (string $action, $report) => route(($isBarangay ? 'barangay' : 'admin') . '.reports.' . $action, $report);
@endphp

@section('title', 'Reports')
@section('page-title', $isBarangay ? 'Reports · Brgy. ' . $barangayName : 'Reports from residents')
@section('page-subtitle', $isBarangay
    ? 'Reports from your barangay. Verify them, then send a field crew. Escalate to the City LGU what is beyond your equipment or budget.'
    : 'Check new reports, confirm they are real, and send a crew.')

@section('header-actions')
@if ($isBarangay)
<a href="{{ route('barangay.reports.export', $narrow($filter)) }}" class="btn btn-outline-secondary btn-sm rounded-pill px-3 fw-semibold">
    <i class="bi bi-download me-1" aria-hidden="true"></i> Export CSV
</a>
@endif
<a href="{{ route($listRoute, $narrow($filter)) }}" class="btn btn-outline-secondary btn-sm rounded-pill px-3 fw-semibold">
    <i class="bi bi-arrow-clockwise me-1"></i> Refresh
</a>
@unless ($isBarangay)
<button type="button" class="btn btn-brand btn-sm rounded-pill px-3 fw-semibold" data-bs-toggle="modal" data-bs-target="#newIncidentModal">
    <i class="bi bi-plus-lg me-1"></i> Log a report
</button>
@endunless
@endsection

@php
    $tabs = [
        null => ['All', $counts->sum()],
        'urgent' => ['Urgent', $urgentCount],
        'pending' => ['Pending review', $counts['pending'] ?? 0],
        'in_review' => ['Verified', $counts['in_review'] ?? 0],
        'in_progress' => ['In progress', $counts['in_progress'] ?? 0],
        'blocked' => ['Blocked', $blockedCount],
        'overdue' => ['Overdue', $overdueCount],
        'forwarded' => [$isBarangay ? 'Forwarded to you' : 'Forwarded', $forwardedCount ?? 0],
        'escalated' => [$isBarangay ? 'With the City' : 'Escalated', $escalatedCount ?? 0],
        'resolved' => ['Resolved', $counts['resolved'] ?? 0],
        'rejected' => ['Rejected', $counts['rejected'] ?? 0],
    ];
@endphp

@section('content')

@if ($errors->hasAny(['rejection_reason', 'assigned_unit', 'note', 'scheduled_for', 'escalation_reason', 'escalation_note']))
<div class="alert alert-danger alert-dismissible fade show small" role="alert">
    <i class="bi bi-exclamation-triangle-fill me-1" aria-hidden="true"></i>
    {{ $errors->first('rejection_reason') ?: ($errors->first('assigned_unit') ?: ($errors->first('note') ?: ($errors->first('scheduled_for') ?: ($errors->first('escalation_reason') ?: $errors->first('escalation_note'))))) }}
    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
</div>
@endif

<div class="ov">
@if ($blockedCount > 0 && $filter !== 'blocked')
<div class="ov-alert" role="status">
    <span><i class="bi bi-exclamation-octagon-fill me-1" aria-hidden="true"></i>
        <strong>{{ $blockedCount }} {{ Str::plural('job', $blockedCount) }} blocked</strong> — a crew can't finish and needs your help.</span>
    <a href="{{ route($listRoute, ['status' => 'blocked']) }}" class="btn btn-sm ov-btn ov-btn-danger">Show blocked</a>
</div>
@endif

@if (! $isBarangay && ($escalatedCount ?? 0) > 0 && $filter !== 'escalated')
<div class="ov-alert" role="status">
    <span><i class="bi bi-arrow-up-circle-fill me-1" aria-hidden="true"></i>
        <strong>{{ $escalatedCount }} {{ Str::plural('report', $escalatedCount) }} escalated by barangays</strong> — beyond their equipment or budget, waiting for a City crew.</span>
    <a href="{{ route($listRoute, ['status' => 'escalated']) }}" class="btn btn-sm ov-btn ov-btn-danger">Show escalated</a>
</div>
@endif

@if ($isBarangay)
{{-- Barangay queue tools: find a report by code, street, landmark or pole ID, or narrow to one hazard type. --}}
<form method="GET" action="{{ route($listRoute) }}" class="bo-toolbar" role="search" aria-label="Search your barangay's reports">
    @if ($filter)<input type="hidden" name="status" value="{{ $filter }}">@endif
    <label for="bo-search" class="visually-hidden">Search reports</label>
    <input type="search" id="bo-search" name="q" value="{{ $search }}" class="form-control bo-search" maxlength="80"
        placeholder="Search code, street, landmark or pole ID">
    <label for="bo-category" class="visually-hidden">Hazard type</label>
    <select id="bo-category" name="category" class="form-select ov-select" onchange="this.form.requestSubmit()">
        <option value="">All hazard types</option>
        @foreach ($categories as $key => $label)
        <option value="{{ $key }}" @selected($category === $key)>{{ $label }}</option>
        @endforeach
    </select>
    <button type="submit" class="btn btn-sm ov-btn ov-btn-primary">Search</button>
    @if ($search || $category)
    <a href="{{ route($listRoute, array_filter(['status' => $filter])) }}" class="ov-link">Clear</a>
    @endif
</form>
@endif

<nav class="ov-tabs" aria-label="Filter reports by status">
    @foreach ($tabs as $key => [$label, $count])
        @php $isActive = ($filter ?? '') === ($key ?? ''); @endphp
        <a href="{{ route($listRoute, $narrow($key)) }}"
            @class(['ov-tab', 'is-alert' => in_array($key, ['blocked', 'urgent', 'overdue'], true) && $count])
            @if ($isActive) aria-current="page" @endif>
            {{ $label }} <span class="ov-tab-n">{{ $count }}</span>
        </a>
    @endforeach
</nav>

<section id="reports" class="ov-card ov-panel">
    <div class="table-responsive">
        <table class="ov-table table-stack">
            <thead>
                <tr>
                    <th>Report</th>
                    <th>Crew</th>
                    <th>Status</th>
                    <th class="text-end">Action</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($reports as $report)
                @php
                    $wo = $report->latestWorkOrder;
                    $isBlocked = $wo?->isBlocked() ?? false;
                    $group = $report->streamGroupLabel();
                @endphp
                @if ($loop->first || $group !== $previousGroup)
                <tr class="ov-group-row">
                    <th colspan="4" scope="rowgroup">{{ $group }}</th>
                </tr>
                @endif
                @php($previousGroup = $group)
                <tr @class(['is-blocked' => $isBlocked])>
                    <td data-label="Report">
                        <span class="ov-cell-title">
                            {{ $report->category_label }}
                            @if ($report->priority === 'urgent')
                            <span class="ov-urgent" title="Marked urgent: handle first">Urgent</span>
                            @endif
                            @if ($report->source === 'admin')
                            <span class="ov-tag" title="Logged by City staff">Staff</span>
                            @endif
                            @if ($report->is_ai_generated)
                            <span class="ov-tag-line is-danger" title="The AI photo check thinks this photo may be AI-made"><i class="bi bi-robot" aria-hidden="true"></i>AI photo?</span>
                            @endif
                        </span>
                        <span class="ov-cell-meta">
                            <a href="{{ $actionRoute('show', $report) }}" class="ov-code ov-code-link"
                                title="Who did what on this report">{{ $report->reference_code }}<span class="visually-hidden"> history</span></a>
                            · {{ $report->location_label }} · {{ $report->created_at->diffForHumans(short: true) }}
                        </span>
                        @if ($overdueReason = $report->overdueReason())
                        <span class="ov-note"><i class="bi bi-hourglass-split me-1" aria-hidden="true"></i>Overdue: {{ $overdueReason }}</span>
                        @endif
                        @if ($report->isPossibleDuplicate() && $report->duplicateOf)
                        <span class="ov-dup-note"><i class="bi bi-files me-1" aria-hidden="true"></i>Possible duplicate of
                            @if ($isBarangay)
                            <span class="ov-code">{{ $report->duplicateOf->reference_code }}</span>
                            @else
                            <a href="{{ $actionRoute('show', $report->duplicateOf) }}" class="ov-code ov-code-link">{{ $report->duplicateOf->reference_code }}</a>
                            @endif
                        </span>
                        @endif
                        @if ($report->duplicates_count > 0)
                        <span class="ov-dup-note"><i class="bi bi-people me-1" aria-hidden="true"></i>Reported by {{ $report->duplicates_count + 1 }} residents</span>
                        @endif
                        @if ($report->isEscalated())
                        <span class="ov-dup-note is-escalated" title="Escalated {{ $report->escalated_at->setTimezone('Asia/Manila')->format('M j, g:i A') }}">
                            <i class="bi bi-arrow-up-circle me-1" aria-hidden="true"></i>{{ $isBarangay ? 'Escalated to the City LGU' : 'Escalated by Brgy. '.$report->barangay }}
                            · {{ $report->escalated_at->diffForHumans(short: true) }}
                        </span>
                        <span class="ov-note text-dark">{{ $report->escalation_reason_label }}@if ($report->escalation_note) — {{ $report->escalation_note }}@endif</span>
                        @endif
                        @if ($report->isForwarded())
                        <span class="ov-dup-note" title="Forwarded {{ $report->forwarded_at->setTimezone('Asia/Manila')->format('M j, g:i A') }}@if ($report->forward_note): {{ $report->forward_note }}@endif">
                            <i class="bi bi-send-check me-1" aria-hidden="true"></i>{{ $isBarangay ? 'Forwarded to you by the City' : 'Forwarded to Brgy. '.$report->barangay }}
                            · {{ $report->forwarded_at->diffForHumans(short: true) }}
                        </span>
                        @if ($isBarangay && $report->forward_note)
                        <span class="ov-note text-dark">City note: {{ $report->forward_note }}</span>
                        @endif
                        @endif
                    </td>
                    <td data-label="Crew">
                        @if ($report->assigned_unit)
                        {{ $report->assigned_unit }}
                        @else
                        <span class="ov-muted">Unassigned</span>
                        @endif
                    </td>
                    <td data-label="Status">
                        <span class="d-inline-flex flex-wrap gap-1">
                            @include('admin.partials.status-badge', ['status' => $report->status])
                            @if ($isBlocked)
                            <span class="badge st-blocked"><i class="bi bi-exclamation-octagon-fill me-1" aria-hidden="true"></i>Blocked</span>
                            @elseif ($wo && $report->status === 'in_progress' && $wo->review_status === 'submitted')
                            <span class="ov-tag-line"><i class="bi bi-image" aria-hidden="true"></i>Proof to check</span>
                            @elseif ($wo && $report->status === 'in_progress' && $wo->review_status === 'rejected')
                            <span class="ov-tag-line is-dashed"><i class="bi bi-arrow-repeat" aria-hidden="true"></i>Redo sent</span>
                            @endif
                        </span>
                        @if ($isBlocked)
                        <span class="ov-note">{{ $blockReasons[$wo->blocked_reason] ?? 'Blocked' }}@if ($wo->blocked_note) — {{ $wo->blocked_note }}@endif</span>
                        @endif
                    </td>
                    {{-- City admin can always send a crew; a barangay until it escalates the report to the City.
                         Inline @php() on purpose: a block form here would pair with the @php() above it. --}}
                    @php($canSendCrew = ! $isBarangay || ! $report->isEscalated())
                    <td class="text-end">
                        <div class="ov-actions justify-content-end">
                        @if ($report->status === 'pending')
                        <button type="button" class="btn btn-sm ov-btn"
                            data-bs-toggle="modal" data-bs-target="#review-{{ $report->id }}">
                            Review
                        </button>
                        @elseif ($report->status === 'in_review')
                            <button type="button" class="btn btn-sm ov-btn"
                                data-bs-toggle="modal" data-bs-target="#review-{{ $report->id }}">
                                Details
                            </button>
                            @if ($canSendCrew)
                            <button type="button" class="btn btn-sm ov-btn ov-btn-primary dispatch-btn"
                                data-id="{{ $report->id }}"
                                data-ref="{{ $report->reference_code }}"
                                data-category="{{ $report->category }}"
                                data-category-label="{{ $report->category_label }}"
                                data-location="{{ $report->location_label }}"
                                data-urgent="{{ $report->priority === 'urgent' ? '1' : '0' }}"
                                data-suggest-url="{{ $actionRoute('dispatch-suggestion', $report) }}"
                                data-bs-toggle="modal" data-bs-target="#dispatchModal">
                                Dispatch
                            </button>
                            @else
                            <span class="small ov-muted text-nowrap" title="You escalated this report. The City will send the crew.">
                                <i class="bi bi-building me-1" aria-hidden="true"></i>City will send a crew
                            </span>
                            @endif
                        @elseif ($report->status === 'in_progress' && $wo && $wo->review_status === 'submitted')
                        @if ($isBarangay)
                        <span class="small ov-muted">City is checking the repair</span>
                        @else
                        <a href="{{ route('admin.verification') }}" class="btn btn-sm ov-btn">Check proof</a>
                        @endif
                        @elseif ($report->status === 'in_progress' && $isBlocked && ! $canSendCrew)
                        <span class="small ov-muted text-nowrap"><i class="bi bi-building me-1" aria-hidden="true"></i>City will reassign</span>
                        @elseif ($report->status === 'in_progress' && $isBlocked)
                        <button type="button" class="btn btn-sm ov-btn ov-btn-primary dispatch-btn"
                            data-mode="reassign"
                            data-url="{{ $actionRoute('reassign', $report) }}"
                            data-ref="{{ $report->reference_code }}"
                            data-category="{{ $report->category }}"
                            data-category-label="{{ $report->category_label }}"
                            data-location="{{ $report->location_label }}"
                            data-urgent="{{ $report->priority === 'urgent' ? '1' : '0' }}"
                            data-suggest-url="{{ $actionRoute('dispatch-suggestion', $report) }}"
                            data-bs-toggle="modal" data-bs-target="#dispatchModal">
                            Reassign
                        </button>
                        @elseif ($report->status === 'in_progress' && $wo && ! $isBlocked)
                        <span class="small ov-muted text-nowrap">
                            <i class="bi bi-calendar-event me-1" aria-hidden="true"></i>Visit {{ ($wo->scheduled_at ?? $wo->created_at)->format('M j') }}
                        </span>
                        @elseif ($report->status === 'rejected' && $report->rejection_reason)
                        <span class="small ov-muted d-inline-block text-truncate" style="max-width: 220px;" title="{{ $report->rejection_reason }}">
                            {{ $report->rejection_reason }}
                        </span>
                        @endif
                        @if ($isBarangay && $report->canBeEscalated())
                        <button type="button" class="btn btn-sm ov-btn escalate-btn"
                            data-url="{{ route('barangay.reports.escalate', $report) }}"
                            data-ref="{{ $report->reference_code }}"
                            data-bs-toggle="modal" data-bs-target="#escalateModal">
                            <i class="bi bi-arrow-up-circle me-1" aria-hidden="true"></i>Escalate to City LGU
                        </button>
                        @endif
                        @if (! $isBarangay && $report->canBeForwarded())
                        <button type="button" class="btn btn-sm ov-btn forward-btn"
                            data-url="{{ route('admin.reports.forward', $report) }}"
                            data-ref="{{ $report->reference_code }}"
                            data-barangay="{{ $report->barangay }}"
                            data-bs-toggle="modal" data-bs-target="#forwardModal">
                            <i class="bi bi-send me-1" aria-hidden="true"></i>Forward
                        </button>
                        @endif
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="4" class="text-center ov-muted py-5">{{ $search || $category ? 'No reports match your search.' : 'No reports here yet.' }}</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="ov-pager">
        {{ $reports->links('pagination::bootstrap-5') }}
    </div>
</section>
</div>
@endsection

@section('modals')

{{-- ============ Review modals (pending: verify or reject; verified: reject) ============ --}}
@foreach ($reports->whereIn('status', ['pending', 'in_review']) as $report)
<div class="modal fade" id="review-{{ $report->id }}" tabindex="-1" aria-labelledby="review-title-{{ $report->id }}" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content border-0 shadow">
            <div class="modal-header">
                <div>
                    <span class="badge bg-dark text-white">{{ $report->reference_code }}</span>
                    @include('admin.partials.status-badge', ['status' => $report->status])
                    <h6 class="modal-title fw-bold text-dark mt-1" id="review-title-{{ $report->id }}">{{ $report->category_label }}</h6>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <div class="modal-body">
                <div class="row g-3">
                    <div class="col-md-5">
                        @if ($report->photo_url)
                        <a href="{{ $report->photo_url }}" target="_blank" rel="noopener">
                            <img src="{{ $report->photo_url }}" class="img-fluid rounded border" alt="Resident photo of the hazard" loading="lazy">
                        </a>
                        @else
                        <div class="text-muted small p-4 text-center border rounded">No photo attached</div>
                        @endif
                        @include('admin.partials.extra-photos', ['report' => $report])
                        <div class="mt-2">@include('admin.partials.photo-check', ['report' => $report])</div>
                    </div>
                    <div class="col-md-7">
                        <div class="small text-muted mb-2">
                            {{ $report->location_label }} · {{ $report->created_at->format('M j, Y g:i A') }}
                        </div>
                        <p class="mb-2">{{ $report->description }}</p>

                        @if ($report->landmark)
                        <div class="small"><strong>Landmark:</strong> {{ $report->landmark }}</div>
                        @endif
                        @if ($report->asset_tag)
                        <div class="small"><strong>Pole / Asset ID:</strong> {{ $report->asset_tag }}</div>
                        @endif

                        <div class="small mb-2">
                            <strong>Reporter:</strong>
                            <span data-orion-mask>{{ $report->reporter_name ?? ($report->source === 'admin' ? 'Logged by City staff' : 'Anonymous') }}
                            @if ($report->reporter_phone) · {{ $report->reporter_phone }} @endif</span>
                        </div>

                        <a class="small" target="_blank" rel="noopener"
                            href="https://www.google.com/maps?q={{ $report->latitude }},{{ $report->longitude }}">
                            <i class="bi bi-geo-alt" aria-hidden="true"></i> View pin on Google Maps
                        </a>
                        <span class="small text-muted mx-1" aria-hidden="true">·</span>
                        <x-street-view-link class="small" :lat="$report->latitude" :lng="$report->longitude">
                            <i class="bi bi-person-walking" aria-hidden="true"></i> See it in Street View
                        </x-street-view-link>
                    </div>
                </div>
            </div>

            @if ($report->isPossibleDuplicate() && $report->duplicateOf)
            <div class="ov-dup-panel">
                <p class="mb-2">
                    <i class="bi bi-files me-1" aria-hidden="true"></i>
                    <strong>Looks like {{ $report->duplicateOf->reference_code }}</strong>: same hazard type, reported nearby by another resident.
                    Merging closes this report and tells the resident to track {{ $report->duplicateOf->reference_code }}.
                </p>
                <div class="d-flex flex-wrap gap-2">
                    <form method="POST" action="{{ $actionRoute('merge', $report) }}">
                        @csrf
                        <button type="submit" class="btn btn-dark btn-sm">Merge into {{ $report->duplicateOf->reference_code }}</button>
                    </form>
                    <form method="POST" action="{{ $actionRoute('not-duplicate', $report) }}">
                        @csrf
                        <button type="submit" class="btn btn-outline-secondary btn-sm">Not a duplicate</button>
                    </form>
                </div>
            </div>
            @endif

            <div class="modal-footer d-flex flex-column flex-md-row justify-content-between align-items-stretch gap-2">
                <form method="POST" action="{{ $actionRoute('reject', $report) }}" class="d-flex gap-2 flex-grow-1">
                    @csrf
                    <label class="visually-hidden" for="reject-reason-{{ $report->id }}">Reason for rejecting</label>
                    <input type="text" id="reject-reason-{{ $report->id }}" name="rejection_reason" class="form-control form-control-sm"
                        placeholder="Reason for rejecting (resident sees this)" minlength="3" maxlength="255" required
                        data-readable-rules='@json(\App\Http\Requests\Admin\RejectReportRequest::reasonRule()->clientConfig())'>
                    <button type="submit" class="btn btn-outline-danger btn-sm text-nowrap">Reject</button>
                </form>
                @if ($report->status === 'pending')
                <form method="POST" action="{{ $actionRoute('verify', $report) }}" class="d-flex">
                    @csrf
                    <button type="submit" class="btn btn-success btn-sm px-3 w-100 text-nowrap">
                        <i class="bi bi-check-circle me-1" aria-hidden="true"></i> Verify as valid
                    </button>
                </form>
                @endif
            </div>
        </div>
    </div>
</div>
@endforeach

@unless ($isBarangay)
{{-- ============ Forward modal (City admin; single, filled by JS) ============ --}}
<div class="modal fade" id="forwardModal" tabindex="-1" aria-labelledby="forwardModalTitle" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <form method="POST" id="forwardForm" action="#" class="modal-content border-0 shadow">
            @csrf
            <div class="modal-header border-0 pb-0">
                <div>
                    <span class="badge bg-dark text-white" id="forwardTicketId">#</span>
                    <h6 class="modal-title fw-bold text-dark mt-1" id="forwardModalTitle">Forward to the barangay</h6>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-4">
                <p class="small mb-3">
                    <strong id="forwardBarangay">Brgy.</strong> will see this report marked as referred by the City, with your note.
                    The resident's tracker will show "Referred to your barangay".
                </p>
                <label for="forwardNote" class="form-label small text-muted fw-bold mb-1">Note for the barangay <span class="fw-normal">(optional, staff only)</span></label>
                <textarea class="form-control" id="forwardNote" name="forward_note" rows="3" maxlength="500"
                    placeholder="e.g. Please check the drainage on site before sending a crew."></textarea>
                <div class="d-flex justify-content-end gap-2 pt-3">
                    <button type="button" class="btn btn-secondary btn-sm rounded-pill px-3" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-brand btn-sm rounded-pill px-4"><i class="bi bi-send me-1" aria-hidden="true"></i>Forward</button>
                </div>
            </div>
        </form>
    </div>
</div>
@endunless

@if ($isBarangay)
{{-- ============ Escalate modal (barangay; single, filled by JS) ============ --}}
<div class="modal fade" id="escalateModal" tabindex="-1" aria-labelledby="escalateModalTitle" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <form method="POST" id="escalateForm" action="#" class="modal-content border-0 shadow">
            @csrf
            <div class="modal-header border-0 pb-0">
                <div>
                    <span class="badge bg-dark text-white" id="escalateTicketId">#</span>
                    <h6 class="modal-title fw-bold text-dark mt-1" id="escalateModalTitle">Escalate to the City LGU</h6>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-4">
                <p class="small mb-3">
                    Use this when the fix is beyond your barangay's equipment or budget. The City will send a crew, and you will no longer be able to dispatch this report.
                </p>
                <div class="mb-3">
                    <label for="escalateReason" class="form-label small text-muted fw-bold mb-1">Why does it need the City?</label>
                    <select class="form-select fw-semibold" id="escalateReason" name="escalation_reason" required>
                        <option value="" disabled selected>Choose a reason</option>
                        @foreach (\App\Models\Report::ESCALATION_REASONS as $key => $label)
                        <option value="{{ $key }}">{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
                <label for="escalateNote" class="form-label small text-muted fw-bold mb-1">Note for the City <span class="fw-normal">(staff only; required for "Other")</span></label>
                <textarea class="form-control" id="escalateNote" name="escalation_note" rows="3" maxlength="500"
                    placeholder="e.g. Needs a backhoe to clear the canal. Our truck cannot reach it."></textarea>
                <div class="d-flex justify-content-end gap-2 pt-3">
                    <button type="button" class="btn btn-secondary btn-sm rounded-pill px-3" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-brand btn-sm rounded-pill px-4"><i class="bi bi-arrow-up-circle me-1" aria-hidden="true"></i>Escalate</button>
                </div>
            </div>
        </form>
    </div>
</div>
@endif

{{-- ============ Dispatch modal (single, filled by JS) ============ --}}
<div class="modal fade" id="dispatchModal" tabindex="-1" aria-labelledby="dispatchModalTitle" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <form method="POST" id="dispatchForm" action="#" class="modal-content border-0 shadow"
            data-url-template="{{ $actionRoute('dispatch', ['report' => '__ID__']) }}"
            data-units="{{ json_encode($units) }}">
            @csrf
            <div class="modal-header border-0 pb-0">
                <div>
                    <span class="badge bg-dark text-white" id="dispatchTicketId">#</span>
                    <h6 class="modal-title fw-bold text-dark mt-1" id="dispatchModalTitle">Dispatch a crew</h6>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-4">
                <div class="mb-3">
                    <label for="dispatchCategory" class="form-label small text-muted fw-bold mb-1">Issue category</label>
                    <input type="text" class="form-control bg-light" id="dispatchCategory" readonly>
                </div>
                <div class="mb-3">
                    <label for="dispatchLocation" class="form-label small text-muted fw-bold mb-1">Location</label>
                    <input type="text" class="form-control bg-light" id="dispatchLocation" readonly>
                </div>
                <div class="mb-3">
                    <label for="technicianSelect" class="form-label small text-muted fw-bold mb-1">Crew / unit</label>
                    <select class="form-select fw-semibold" id="technicianSelect" name="assigned_unit" required></select>
                </div>
                <div class="mb-3">
                    <div class="d-flex align-items-center justify-content-between gap-2 mb-1">
                        <label for="dispatchDate" class="form-label small text-muted fw-bold mb-0">Crew visit date</label>
                        <span class="badge text-bg-danger" id="dispatchUrgent" hidden><i class="bi bi-exclamation-triangle-fill me-1" aria-hidden="true"></i>Urgent</span>
                    </div>
                    <input type="date" class="form-control" id="dispatchDate" name="scheduled_for"
                        value="{{ now()->toDateString() }}" min="{{ now()->toDateString() }}" max="{{ now()->addDays(\App\Services\DispatchScheduler::MAX_DAYS_AHEAD)->toDateString() }}"
                        aria-describedby="dispatchSuggestion" required>
                    {{-- Filled from GET .../dispatch-suggestion (App\Services\DispatchScheduler). --}}
                    <div class="dispatch-suggestion small mt-2" id="dispatchSuggestion" role="status" aria-live="polite" hidden>
                        <div class="d-flex align-items-start gap-2">
                            <i class="bi bi-calendar-check mt-1" aria-hidden="true"></i>
                            <div class="flex-grow-1">
                                <div><strong>Suggested: <span id="dispatchSuggestedLabel"></span></strong></div>
                                <div class="text-muted" id="dispatchSuggestedReason"></div>
                                <button type="button" class="btn btn-link btn-sm p-0 mt-1" id="dispatchUseSuggested" hidden>Use the suggested date</button>
                            </div>
                        </div>
                    </div>
                    <div class="form-text">Shows on the crew's job calendar.</div>
                </div>
                <div class="mb-3">
                    <label for="dispatchNotes" class="form-label small text-muted fw-bold mb-1">Instructions for the crew <span class="fw-normal">(staff only)</span></label>
                    <textarea class="form-control" id="dispatchNotes" name="note" rows="3" maxlength="500" data-readable-rules='@json(\App\Http\Requests\Admin\DispatchReportRequest::noteRule()->clientConfig())'
                        placeholder="Add specific details or field notes..."></textarea>
                </div>
                <div class="d-flex justify-content-end gap-2 pt-2">
                    <button type="button" class="btn btn-secondary btn-sm rounded-pill px-3" data-bs-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-brand btn-sm rounded-pill px-4" id="dispatchSubmit">Dispatch</button>
                </div>
            </div>
        </form>
    </div>
</div>
@endsection

@section('scripts')
<script>
    const dispatchForm = document.getElementById('dispatchForm');
    const allUnits = JSON.parse(dispatchForm.dataset.units);
    const dispatchUrlTemplate = dispatchForm.dataset.urlTemplate;

    // Suggested crews per category key (names must exist in Report::UNITS)
    const suggestedUnits = {
        streetlight: ['Electrical Crew A', 'Electrical Crew B'],
        drainage: ['Drainage & Flood Unit'],
        road: ['Road Repair Team'],
        tree: ['Forestry Response Unit'],
        calamity: ['Drainage & Flood Unit', 'Forestry Response Unit'],
        other: [],
    };

    function fillUnitSelect(categoryKey) {
        const select = document.getElementById('technicianSelect');
        select.innerHTML = '';

        const suggested = (suggestedUnits[categoryKey] || []).filter(u => allUnits.includes(u));
        const others = allUnits.filter(u => !suggested.includes(u));

        const addOption = (parent, unit) => {
            const opt = document.createElement('option');
            opt.value = unit;
            opt.textContent = unit;
            parent.appendChild(opt);
        };

        if (suggested.length) {
            const group = document.createElement('optgroup');
            group.label = 'Recommended for this issue';
            suggested.forEach(u => addOption(group, u));
            select.appendChild(group);
        }

        if (others.length) {
            const group = document.createElement('optgroup');
            group.label = suggested.length ? 'Other units' : 'All units';
            others.forEach(u => addOption(group, u));
            select.appendChild(group);
        }
    }

    // Forward modal (City admin only): point the form at the clicked report.
    document.querySelectorAll('.forward-btn').forEach(btn => {
        btn.addEventListener('click', () => {
            document.getElementById('forwardForm').action = btn.dataset.url;
            document.getElementById('forwardTicketId').textContent = btn.dataset.ref;
            document.getElementById('forwardBarangay').textContent = 'Brgy. ' + btn.dataset.barangay;
            document.getElementById('forwardNote').value = '';
        });
    });

    // Escalate modal (barangay only): point the form at the clicked report.
    document.querySelectorAll('.escalate-btn').forEach(btn => {
        btn.addEventListener('click', () => {
            document.getElementById('escalateForm').action = btn.dataset.url;
            document.getElementById('escalateTicketId').textContent = btn.dataset.ref;
            document.getElementById('escalateReason').value = '';
            document.getElementById('escalateNote').value = '';
        });
    });

    document.querySelectorAll('.dispatch-btn').forEach(btn => {
        btn.addEventListener('click', () => {
            // Same modal for a first dispatch and for reassigning a job a crew flagged as blocked.
            const reassign = btn.dataset.mode === 'reassign';
            dispatchForm.action = reassign ? btn.dataset.url : dispatchUrlTemplate.replace('__ID__', btn.dataset.id);
            document.getElementById('dispatchModalTitle').textContent = reassign ? 'Reassign blocked job' : 'Dispatch a crew';
            document.getElementById('dispatchSubmit').textContent = reassign ? 'Reassign' : 'Dispatch';
            document.getElementById('dispatchTicketId').textContent = btn.dataset.ref;
            document.getElementById('dispatchCategory').value = btn.dataset.categoryLabel;
            document.getElementById('dispatchLocation').value = btn.dataset.location;
            document.getElementById('dispatchNotes').value = '';
            dispatchDate.value = dispatchDate.min;
            delete dispatchDate.dataset.userSet;
            suggestUrl = btn.dataset.suggestUrl || null;
            document.getElementById('dispatchUrgent').hidden = btn.dataset.urgent !== '1';
            fillUnitSelect(btn.dataset.category);
            loadSuggestion();
        });
    });

    // Rejection reason and crew instructions: real words only (resources/js/readable-text.js).

    // ---------- Suggested visit date (urgent -> today; normal -> the crew's first open day) ----------
    const dispatchDate = document.getElementById('dispatchDate');
    const unitSelect = document.getElementById('technicianSelect');
    const suggestionBox = document.getElementById('dispatchSuggestion');
    const useSuggestedBtn = document.getElementById('dispatchUseSuggested');
    let suggestUrl = null;
    let suggestedDate = null;
    let suggestionRequest = 0;

    const syncUseSuggested = () => {
        useSuggestedBtn.hidden = !suggestedDate || dispatchDate.value === suggestedDate;
    };

    async function loadSuggestion() {
        const mine = ++suggestionRequest;
        suggestedDate = null;
        syncUseSuggested();
        if (!suggestUrl || !unitSelect.value) {
            suggestionBox.hidden = true;
            return;
        }
        try {
            const res = await fetch(suggestUrl + '?unit=' + encodeURIComponent(unitSelect.value), {
                headers: { 'Accept': 'application/json' },
                credentials: 'same-origin'
            });
            if (!res.ok || mine !== suggestionRequest) return;
            const s = await res.json();
            if (mine !== suggestionRequest) return;
            suggestedDate = s.date;
            document.getElementById('dispatchSuggestedLabel').textContent = s.label;
            document.getElementById('dispatchSuggestedReason').textContent = s.reason;
            suggestionBox.classList.toggle('is-urgent', !!s.urgent);
            suggestionBox.hidden = false;
            // Fill the calendar automatically unless staff already picked a day themselves.
            if (!dispatchDate.dataset.userSet) dispatchDate.value = s.date;
            syncUseSuggested();
        } catch (e) {
            // No suggestion (offline, server error): staff pick the day themselves as before.
            if (mine === suggestionRequest) suggestionBox.hidden = true;
        }
    }

    unitSelect.addEventListener('change', loadSuggestion);
    dispatchDate.addEventListener('input', () => {
        dispatchDate.dataset.userSet = '1';
        syncUseSuggested();
    });
    useSuggestedBtn.addEventListener('click', () => {
        if (!suggestedDate) return;
        dispatchDate.value = suggestedDate;
        delete dispatchDate.dataset.userSet;
        syncUseSuggested();
        dispatchDate.focus();
    });
</script>
@endsection
