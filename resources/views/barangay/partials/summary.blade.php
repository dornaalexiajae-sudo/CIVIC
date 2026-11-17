{{-- Barangay portal header: this barangay's numbers and the next crew visits. Used by admin/reports.blade.php. --}}
<section class="row g-3 mb-4" aria-label="Barangay summary">
    <div class="col-12 col-xl-7">
        <div class="row g-3 h-100">
            <div class="col-6 col-md-4">
                <a href="{{ route('barangay.dashboard', ['status' => 'pending']) }}" class="text-decoration-none d-block h-100">
                    <div class="stat-card p-3 h-100">
                        <span class="text-uppercase text-muted fw-bold small">Needs your action</span>
                        <h3 @class(['fw-bold mb-0 mt-1', 'text-danger' => $summary['needsAction'] > 0, 'text-dark' => $summary['needsAction'] === 0])>{{ $summary['needsAction'] }}</h3>
                        <small class="text-muted">To verify or dispatch</small>
                    </div>
                </a>
            </div>
            <div class="col-6 col-md-4">
                <a href="{{ route('barangay.dashboard', ['status' => 'in_progress']) }}" class="text-decoration-none d-block h-100">
                    <div class="stat-card p-3 h-100">
                        <span class="text-uppercase text-muted fw-bold small">Crews working</span>
                        <h3 class="fw-bold mb-0 mt-1 text-dark">{{ $summary['inProgress'] }}</h3>
                        <small class="text-muted">Dispatched, not yet fixed</small>
                    </div>
                </a>
            </div>
            <div class="col-12 col-md-4">
                <div class="stat-card p-3 h-100">
                    <span class="text-uppercase text-muted fw-bold small">Fixed this month</span>
                    <h3 class="fw-bold mb-0 mt-1 text-fixed">{{ $summary['resolvedThisMonth'] }}</h3>
                    <small class="text-muted">{{ $summary['total'] }} {{ Str::plural('report', $summary['total']) }} all time</small>
                </div>
            </div>
        </div>
    </div>

    <div class="col-12 col-xl-5">
        <div class="stat-card p-3 h-100">
            <h2 class="h6 fw-bold text-dark mb-2"><i class="bi bi-calendar-week me-1" aria-hidden="true"></i>Upcoming crew visits</h2>
            @forelse ($upcoming as $visit)
                @php $when = $visit->scheduled_at ?? $visit->created_at; @endphp
                <div class="d-flex align-items-center gap-3 py-2 @unless ($loop->last) border-bottom @endunless">
                    <div class="text-center flex-shrink-0 brgy-visit-date" aria-hidden="true">
                        <span class="d-block small text-uppercase text-muted fw-bold lh-1">{{ $when->format('M') }}</span>
                        <span class="d-block fs-5 fw-bold lh-1 text-dark">{{ $when->format('j') }}</span>
                    </div>
                    <div class="min-w-0 flex-grow-1">
                        <div class="small fw-semibold text-dark text-truncate">
                            {{ $visit->report?->category_label }} · {{ $visit->unit }}
                        </div>
                        <div class="small text-muted text-truncate">
                            <span class="visually-hidden">{{ $when->format('F j') }} · </span>{{ $visit->report?->reference_code }}
                            @if ($visit->report?->location_details) · {{ $visit->report->location_details }} @endif
                        </div>
                    </div>
                    @if ($visit->blocked_at && $visit->review_status !== 'submitted')
                        <span class="badge st-blocked">Blocked</span>
                    @elseif ($visit->review_status === 'submitted')
                        <span class="badge bg-info-subtle text-info-emphasis border border-info-subtle">Proof sent</span>
                    @elseif ($when->isToday())
                        <span class="badge bg-success">Today</span>
                    @elseif ($when->isPast())
                        <span class="badge bg-warning-subtle text-warning-emphasis border border-warning-subtle">Overdue</span>
                    @endif
                </div>
            @empty
                <p class="small text-muted mb-0">No crew visits scheduled. Dispatch a verified report to book one.</p>
            @endforelse
        </div>
    </div>
</section>
