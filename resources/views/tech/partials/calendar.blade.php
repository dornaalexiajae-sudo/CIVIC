{{--
    Technician job calendar (TechController::calendar). Work orders sit on their scheduled day
    (set when the City or barangay dispatches), or the dispatch day for older orders.
    Expects: $calendar = [month, prev, next, weeks, jobs]
--}}
@php
    $jobState = function ($wo) {
        if ($wo->status === 'completed' || $wo->review_status === 'approved') return ['is-done', 'Done'];
        if ($wo->review_status === 'submitted') return ['is-awaiting', 'Awaiting City check'];
        if ($wo->review_status === 'rejected') return ['is-redo', 'Redo'];
        if ($wo->blocked_at) return ['is-blocked', 'Blocked'];
        if ($wo->report?->priority === 'urgent') return ['is-urgent', 'Urgent'];
        return ['is-scheduled', 'Scheduled'];
    };
    // Finished or waiting on the City: nothing for the crew to do, so the chip is not a button.
    $isOpen = fn ($wo) => $wo->report && ! in_array($jobState($wo)[0], ['is-done', 'is-awaiting'], true);
    $month = $calendar['month'];
    $monthJobs = $calendar['jobs']->filter(fn ($rows, $date) => str_starts_with($date, $month->format('Y-m')));
@endphp

<section class="card shadow-sm border-0 mb-4 bg-white job-cal" id="schedule" aria-labelledby="schedule-title">
    <div class="card-header bg-white py-3 border-0 d-flex flex-wrap justify-content-between align-items-center gap-2">
        <h2 class="h6 fw-bold text-dark mb-0" id="schedule-title">
            <i class="bi bi-calendar3 text-theme-green me-1" aria-hidden="true"></i>Job calendar
            <span class="text-muted fw-normal">· {{ $month->format('F Y') }}</span>
        </h2>
        <div class="job-cal-nav d-flex gap-1">
            <a href="{{ route('tech.calendar', ['month' => $calendar['prev']]) }}" class="btn btn-sm btn-outline-secondary" aria-label="Previous month">
                <i class="bi bi-chevron-left" aria-hidden="true"></i>
            </a>
            @unless ($month->isSameMonth(now()))
            <a href="{{ route('tech.calendar') }}" class="btn btn-sm btn-outline-secondary fw-semibold px-3">Today</a>
            @endunless
            <a href="{{ route('tech.calendar', ['month' => $calendar['next']]) }}" class="btn btn-sm btn-outline-secondary" aria-label="Next month">
                <i class="bi bi-chevron-right" aria-hidden="true"></i>
            </a>
        </div>
    </div>

    <div class="card-body p-3 pt-0">
        <div class="job-cal-grid" role="grid" aria-label="Jobs in {{ $month->format('F Y') }}">
            @foreach (['Sun', 'Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat'] as $dow)
            <div class="job-cal-head" role="columnheader">{{ $dow }}</div>
            @endforeach

            @foreach ($calendar['weeks'] as $week)
                @foreach ($week as $day)
                    @php $dayJobs = $calendar['jobs']->get($day->toDateString(), collect()); @endphp
                    <div role="gridcell" @class([
                        'job-cal-day',
                        'is-outside' => ! $day->isSameMonth($month),
                        'is-today' => $day->isToday(),
                    ]) @if ($dayJobs->isNotEmpty()) aria-label="{{ $day->format('F j') }}: {{ $dayJobs->count() }} {{ Str::plural('job', $dayJobs->count()) }}" @endif>
                        <span class="job-cal-num">{{ $day->day }}</span>
                        @foreach ($dayJobs->take(3) as $wo)
                            @php [$cls, $label] = $jobState($wo); @endphp
                            @if ($isOpen($wo))
                            <button type="button" class="job-chip {{ $cls }}" title="{{ $wo->report->reference_code }} · {{ $label }}" {{ \App\Support\TechJob::modalAttributes($wo, 'quick') }}>
                                {{ $wo->report->category_label }}
                            </button>
                            @else
                            <span class="job-chip {{ $cls }}" title="{{ $wo->report?->reference_code }} · {{ $wo->report?->category_label }} · {{ $label }}">
                                {{ $wo->report?->category_label }}
                            </span>
                            @endif
                        @endforeach
                        @if ($dayJobs->count() > 3)
                            <span class="job-cal-more">+{{ $dayJobs->count() - 3 }} more</span>
                        @endif
                        @if ($dayJobs->isNotEmpty())
                            <span class="job-dots" aria-hidden="true">
                                @foreach ($dayJobs->take(4) as $wo)
                                    <span class="job-dot {{ $jobState($wo)[0] }}"></span>
                                @endforeach
                            </span>
                        @endif
                    </div>
                @endforeach
            @endforeach
        </div>

        <div class="job-cal-legend d-flex flex-wrap gap-2 mt-2">
            <span><span class="job-chip is-scheduled">&nbsp;</span>Scheduled</span>
            <span><span class="job-chip is-urgent">&nbsp;</span>Urgent / blocked</span>
            <span><span class="job-chip is-redo">&nbsp;</span>Redo</span>
            <span><span class="job-chip is-awaiting">&nbsp;</span>Awaiting City check</span>
            <span><span class="job-chip is-done">&nbsp;</span>Done</span>
        </div>

        {{-- Agenda: the readable list on phones --}}
        <div class="d-md-none mt-3">
            @forelse ($monthJobs as $date => $rows)
                @php $d = \Illuminate\Support\Carbon::parse($date); @endphp
                <div class="job-agenda-day">
                    <div class="small fw-bold {{ $d->isToday() ? 'text-success' : 'text-dark' }}">
                        {{ $d->isToday() ? 'Today' : $d->format('D, M j') }}
                    </div>
                    @foreach ($rows as $wo)
                        @php [$cls, $label] = $jobState($wo); @endphp
                        @php $open = $isOpen($wo); @endphp
                        <{{ $open ? 'button' : 'div' }} @class(['job-agenda-item', 'is-open' => $open]) @if ($open) type="button" {{ \App\Support\TechJob::modalAttributes($wo, 'quick') }} @endif>
                            <span class="job-chip {{ $cls }} mb-0 flex-shrink-0">{{ $label }}</span>
                            <span class="small text-truncate">
                                <strong>{{ $wo->report?->reference_code }}</strong> · {{ $wo->report?->category_label }}
                                @if ($wo->report?->barangay) · Brgy. {{ $wo->report->barangay }} @endif
                            </span>
                            @if ($open)<i class="bi bi-chevron-right ms-auto tp-chev" aria-hidden="true"></i>@endif
                        </{{ $open ? 'button' : 'div' }}>
                    @endforeach
                </div>
            @empty
                <p class="small text-muted mb-0">No jobs scheduled in {{ $month->format('F') }}.</p>
            @endforelse
        </div>
    </div>
</section>
