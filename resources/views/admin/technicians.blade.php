@extends('layouts.admin', ['active' => 'technicians'])

@section('title', 'Technicians')
@section('page-title', 'Technician & Crew Management')

@section('content')
@php
    $blocked = $units->sum('blocked');
    $awaiting = $units->sum('awaiting');
    $open = $units->sum('open');
    $dash = fn (int $n) => $n > 0 ? $n : '–';
@endphp
<section id="technicians" class="ov pf">
    {{-- What needs a human first: crews that are stuck, then proofs to check, then the work in flight. --}}
    <section class="ov-card pf-band pf-band-3" aria-label="Crew workload">
        <a href="{{ route('admin.reports', ['status' => 'blocked']) }}" class="pf-fig pf-fig-link">
            <span class="pf-label">Blocked</span>
            <span @class(['pf-value', 'is-alert' => $blocked > 0])>{{ $blocked }}</span>
            <span class="pf-note">{{ $blocked > 0 ? 'Crews need help' : 'No crew is stuck' }}</span>
        </a>
        <a href="{{ route('admin.verification') }}" class="pf-fig pf-fig-link">
            <span class="pf-label">Awaiting review</span>
            <span class="pf-value">{{ $awaiting }}</span>
            <span class="pf-note">Proof photos to check</span>
        </a>
        <div class="pf-fig">
            <span class="pf-label">Open jobs</span>
            <span class="pf-value">{{ $open }}</span>
            <span class="pf-note">Dispatched, not done</span>
        </div>
    </section>

    <section class="ov-card pf-panel" aria-labelledby="crews-title">
        <header class="pf-head">
            <h2 id="crews-title" class="pf-title">Crews</h2>
            <span class="pf-sub">{{ $units->count() }} {{ Str::plural('crew', $units->count()) }} · {{ $activeTechnicians }} of {{ $technicianCount }} accounts active</span>
        </header>
        <div class="table-responsive">
            <table class="ov-table table-stack">
                <thead>
                    <tr>
                        <th>Crew</th>
                        <th>Status</th>
                        <th class="is-num">Open</th>
                        <th class="is-num">Blocked</th>
                        <th class="is-num">In review</th>
                        <th class="is-num">Done</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($units as $unit)
                    <tr>
                        <td data-label="Crew">
                            <span class="ov-cell-title">{{ $unit['name'] }}</span>
                            <span class="ov-cell-meta">
                                @forelse ($unit['members'] as $member)
                                    {{ $member->name }}@unless ($member->is_active) <span class="ov-tag">Inactive</span>@endunless{{ $loop->last ? '' : ',' }}
                                @empty
                                    No accounts yet
                                @endforelse
                            </span>
                        </td>
                        <td data-label="Status">
                            @if ($unit['blocked'])
                            <span class="badge st-blocked">Blocked job</span>
                            @elseif ($unit['open'])
                            <span class="badge st-in_review">On a job</span>
                            @else
                            <span class="badge st-resolved">Available</span>
                            @endif
                        </td>
                        <td data-label="Open" @class(['is-num', 'ov-muted' => ! $unit['open']])>{{ $dash($unit['open']) }}</td>
                        <td data-label="Blocked" @class(['is-num', 'text-danger fw-bold' => $unit['blocked'], 'ov-muted' => ! $unit['blocked']])>{{ $dash($unit['blocked']) }}</td>
                        <td data-label="In review" @class(['is-num', 'ov-muted' => ! $unit['awaiting']])>{{ $dash($unit['awaiting']) }}</td>
                        <td data-label="Done" @class(['is-num', 'ov-muted' => ! $unit['completed']])>{{ $dash($unit['completed']) }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </section>
</section>
@endsection
