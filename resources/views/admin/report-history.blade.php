@extends('layouts.admin', ['active' => 'reports'])

@php
    // Shared by the City admin (Admin\DashboardController) and the barangay portal (Barangay\DashboardController).
    $portal ??= 'admin';
    $listRoute = $portal === 'barangay' ? 'barangay.reports' : 'admin.reports';

    $workOrderLabels = [
        'assigned' => 'Assigned',
        'in_progress' => 'In progress',
        'completed' => 'Completed',
        'cancelled' => 'Cancelled (reassigned)',
    ];
    $reviewLabels = [
        'submitted' => 'Proof waiting for City check',
        'approved' => 'Proof approved',
        'rejected' => 'Proof sent back to the crew',
    ];
    $roles = \App\Models\User::ROLES;
@endphp

@section('title', $report->reference_code . ' history')
@section('page-title', $report->category_label)
@section('page-subtitle', $report->reference_code . ' · ' . $report->location_label)

@section('header-actions')
<a href="{{ route($listRoute) }}" class="btn btn-outline-secondary btn-sm rounded-pill px-3 fw-semibold">
    <i class="bi bi-arrow-left me-1" aria-hidden="true"></i> All reports
</a>
@endsection

@section('content')
<div class="ov">

<section class="ov-card ov-panel rh-summary" aria-label="Report summary">
    @if ($report->photo_url)
    <a href="{{ $report->photo_url }}" target="_blank" rel="noopener" class="rh-photo">
        <img src="{{ $report->photo_url }}" alt="Resident photo of the hazard" loading="lazy">
    </a>
    @endif
    <div class="rh-facts">
        @include('admin.partials.extra-photos', ['report' => $report])
        <div class="d-flex flex-wrap gap-1 align-items-center">
            @include('admin.partials.status-badge', ['status' => $report->status])
            @if ($report->priority === 'urgent')
            <span class="ov-urgent">Urgent</span>
            @endif
            @if ($report->source === 'admin')
            <span class="ov-tag ms-0">Logged by City staff</span>
            @endif
        </div>
        @if ($overdueReason = $report->overdueReason())
        <span class="ov-note"><i class="bi bi-hourglass-split me-1" aria-hidden="true"></i>Overdue: {{ $overdueReason }}</span>
        @endif
        <p class="rh-desc">{{ $report->description }}</p>
        <dl class="rh-meta">
            <div><dt>Reported</dt><dd>{{ $report->created_at->format('M j, Y g:i A') }}</dd></div>
            <div><dt>Crew</dt><dd>{{ $report->assigned_unit ?? 'Not dispatched yet' }}</dd></div>
            <div>
                <dt>Barangay</dt>
                <dd>
                    @if ($report->isEscalated())
                        Escalated to the City LGU {{ $report->escalated_at->setTimezone('Asia/Manila')->format('M j, g:i A') }}
                        <span class="d-block small ov-muted">{{ $report->escalation_reason_label }}@if ($report->escalation_note) — {{ $report->escalation_note }}@endif</span>
                    @elseif ($report->isForwarded())
                        Forwarded to Brgy. {{ $report->barangay }} {{ $report->forwarded_at->setTimezone('Asia/Manila')->format('M j, g:i A') }}
                        @if ($report->forward_note)<span class="d-block small ov-muted">Note: {{ $report->forward_note }}</span>@endif
                    @elseif ($report->barangay)
                        Brgy. {{ $report->barangay }} · not forwarded
                    @else
                        No barangay given
                    @endif
                </dd>
            </div>
            <div><dt>Photo check</dt><dd>@include('admin.partials.photo-check', ['report' => $report])</dd></div>
            <div>
                <dt>Location</dt>
                <dd>
                    <a href="https://www.google.com/maps?q={{ $report->latitude }},{{ $report->longitude }}" target="_blank" rel="noopener">Map pin</a>
                    <span class="ov-muted" aria-hidden="true">·</span>
                    <x-street-view-link :lat="$report->latitude" :lng="$report->longitude" />
                </dd>
            </div>
            @if ($report->resolved_at)
            <div><dt>Resolved</dt><dd>{{ $report->resolved_at->format('M j, Y g:i A') }}</dd></div>
            @endif
            @if ($report->status === 'rejected' && $report->rejection_reason)
            <div><dt>Rejected because</dt><dd>{{ $report->rejection_reason }}</dd></div>
            @endif
        </dl>
    </div>
</section>

<div class="rh-grid">
    <section class="ov-card ov-panel" aria-labelledby="rh-activity-title">
        <div class="ov-panel-head">
            <h2 class="ov-panel-title" id="rh-activity-title">Activity</h2>
            <span class="small ov-muted">{{ $report->updates->count() }} {{ Str::plural('entry', $report->updates->count()) }}, oldest first</span>
        </div>

        <ol class="rh-log">
            @foreach ($report->updates as $update)
            @php
                $changed = $update->old_status && $update->new_status && $update->old_status !== $update->new_status;
                $pin = $update->new_status ?? $update->status ?? $report->status;
            @endphp
            <li class="rh-entry" style="--pin: var(--st-{{ $pin }}-pin, var(--ov-ink-3))">
                <div class="rh-entry-head">
                    <strong>{{ $update->title ?? 'Status updated' }}</strong>
                    <time datetime="{{ $update->created_at->toIso8601String() }}" title="{{ $update->created_at->diffForHumans() }}">
                        {{ $update->created_at->format('M j, g:i A') }}
                    </time>
                </div>

                <div class="rh-actor">
                    @if ($update->user)
                    <i class="bi bi-person-badge" aria-hidden="true"></i>
                    {{ $update->user->name }}
                    <span class="ov-muted">· {{ $roles[$update->user->role] ?? ucfirst((string) $update->user->role) }}</span>
                    @else
                    <i class="bi bi-gear" aria-hidden="true"></i>
                    <span class="ov-muted">Automatic</span>
                    @endif
                </div>

                @if ($changed)
                <div class="rh-change">
                    @include('admin.partials.status-badge', ['status' => $update->old_status])
                    <i class="bi bi-arrow-right" aria-label="changed to"></i>
                    @include('admin.partials.status-badge', ['status' => $update->new_status])
                </div>
                @endif

                @if ($update->note)
                <p class="rh-note">{{ $update->note }}</p>
                @endif
                <span class="rh-public"><i class="bi bi-eye" aria-hidden="true"></i> Shown to the resident</span>
            </li>
            @endforeach
        </ol>
    </section>

    <section class="ov-card ov-panel" aria-labelledby="rh-jobs-title">
        <div class="ov-panel-head">
            <h2 class="ov-panel-title" id="rh-jobs-title">Crew jobs</h2>
            <span class="small ov-muted">Staff only</span>
        </div>

        @forelse ($report->workOrders as $workOrder)
        <article @class(['rh-job', 'is-cancelled' => $workOrder->status === 'cancelled'])>
            <div class="rh-entry-head">
                <strong>{{ $workOrder->unit }}</strong>
                @if ($workOrder->isBlocked())
                <span class="badge st-blocked"><i class="bi bi-exclamation-octagon-fill me-1" aria-hidden="true"></i>Blocked</span>
                @else
                <span class="ov-tag ms-0">{{ $workOrderLabels[$workOrder->status] ?? ucfirst((string) $workOrder->status) }}</span>
                @endif
            </div>
            <dl class="rh-meta">
                <div><dt>Dispatched</dt><dd>{{ $workOrder->created_at->format('M j, g:i A') }}@if ($workOrder->assigner) by {{ $workOrder->assigner->name }}@endif</dd></div>
                @if ($workOrder->scheduled_at)
                <div><dt>Visit</dt><dd>{{ $workOrder->scheduled_at->format('M j, Y') }}</dd></div>
                @endif
                @if ($workOrder->technician)
                <div><dt>Technician</dt><dd>{{ $workOrder->technician->name }}</dd></div>
                @endif
                @if ($workOrder->remarks)
                <div><dt>Instructions</dt><dd>{{ $workOrder->remarks }}</dd></div>
                @endif
            </dl>

            @if ($workOrder->blocked_at)
            <div class="rh-flag">
                <i class="bi bi-exclamation-octagon" aria-hidden="true"></i>
                <div>
                    <strong>Blocked {{ $workOrder->blocked_at->format('M j, g:i A') }}:</strong>
                    {{ $blockReasons[$workOrder->blocked_reason] ?? $workOrder->blocked_reason }}
                    @if ($workOrder->blocked_note) — {{ $workOrder->blocked_note }}@endif
                </div>
            </div>
            @endif

            @if ($workOrder->proof_submitted_at)
            <div class="rh-proof">
                @if ($workOrder->proof_photo_url)
                <a href="{{ $workOrder->proof_photo_url }}" target="_blank" rel="noopener">
                    <img src="{{ $workOrder->proof_photo_url }}" alt="Crew's after-repair photo" loading="lazy">
                </a>
                @endif
                <div>
                    <strong>Proof sent {{ $workOrder->proof_submitted_at->format('M j, g:i A') }}</strong>
                    @if ($workOrder->field_log)
                    <p class="rh-note">{{ $workOrder->field_log }}</p>
                    @endif
                    @if (isset($reviewLabels[$workOrder->review_status]))
                    <span class="small">{{ $reviewLabels[$workOrder->review_status] }}@if ($workOrder->review_note): {{ $workOrder->review_note }}@endif</span>
                    @endif
                </div>
            </div>
            @endif
        </article>
        @empty
        <p class="ov-muted mb-0">No crew has been dispatched yet.</p>
        @endforelse
    </section>
</div>

@if ($portal === 'barangay')
{{-- Barangay staff notes: for the barangay's own follow-up. Residents never see them. --}}
<section class="ov-card ov-panel" aria-labelledby="bo-notes-title">
    <div class="ov-panel-head">
        <h2 class="ov-panel-title" id="bo-notes-title">Barangay notes</h2>
        <span class="small ov-muted"><i class="bi bi-eye-slash me-1" aria-hidden="true"></i>Staff only, never shown to residents</span>
    </div>

    <form method="POST" action="{{ route('barangay.reports.notes.store', $report) }}" class="bo-note-form">
        @csrf
        <label for="bo-note-body" class="visually-hidden">Add a note</label>
        <textarea id="bo-note-body" name="body" rows="2" maxlength="500" required
            @class(['form-control', 'is-invalid' => $errors->has('body')])
            placeholder="e.g. Spoke with the purok leader; pole belongs to the electric coop.">{{ old('body') }}</textarea>
        @error('body') <div class="invalid-feedback d-block">{{ $message }}</div> @enderror
        <button type="submit" class="btn btn-sm ov-btn ov-btn-primary align-self-start">Save note</button>
    </form>

    @forelse ($report->notes as $note)
    <div class="bo-note">
        <p class="mb-1">{{ $note->body }}</p>
        <span class="small ov-muted">{{ $note->author?->name ?? 'Former staff' }} · {{ $note->created_at->format('M j, g:i A') }}</span>
    </div>
    @empty
    <p class="ov-muted mb-0">No notes yet.</p>
    @endforelse
</section>
@endif

</div>
@endsection
