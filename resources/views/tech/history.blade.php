@extends('layouts.admin')

@section('title', 'History')
@section('page-title', 'History')
@section('page-subtitle', 'Jobs your crew has sent for checking or closed.')

@section('content')
<div class="tp tp-main">
    <section class="tp-panel mt-0" aria-label="Finished jobs">
        @if ($jobs->isEmpty())
        <p class="tp-meta mb-0">Nothing here yet. Jobs you finish will show up here.</p>
        @else
        <ul class="tp-list">
            @foreach ($jobs as $wo)
            @php
                $closed = $wo->review_status === \App\Enums\ReviewStatus::Approved->value || $wo->status === \App\Enums\WorkOrderStatus::Completed->value;
                $when = $wo->completed_at ?? $wo->proof_submitted_at ?? $wo->updated_at;
            @endphp
            <li>
                <div class="tp-row">
                    <div class="tp-row-main">
                        <span class="tp-row-title">
                            {{ $wo->report?->category_label }}
                            @if ($wo->report?->asset_tag)<span class="tp-asset">{{ $wo->report->asset_tag }}</span>@endif
                        </span>
                        <span class="tp-meta">{{ $wo->report?->reference_code }} · {{ $wo->report ? \App\Support\TechJob::place($wo->report) : '' }}</span>
                    </div>
                    <div class="tp-hist-side">
                        <span @class(['tp-tag', 'is-ok' => $closed])>{{ $closed ? 'Closed' : 'Awaiting admin' }}</span>
                        <span class="tp-meta">{{ $when?->format('M j, Y') }}</span>
                    </div>
                </div>
            </li>
            @endforeach
        </ul>
        @if ($jobs->hasPages())
        <nav class="tp-pager" aria-label="History pages">
            @if ($jobs->previousPageUrl())<a class="btn btn-outline-dark" href="{{ $jobs->previousPageUrl() }}"><i class="bi bi-arrow-left me-1" aria-hidden="true"></i>Newer</a>@endif
            <span class="tp-meta">Page {{ $jobs->currentPage() }} of {{ $jobs->lastPage() }}</span>
            @if ($jobs->nextPageUrl())<a class="btn btn-outline-dark" href="{{ $jobs->nextPageUrl() }}">Older<i class="bi bi-arrow-right ms-1" aria-hidden="true"></i></a>@endif
        </nav>
        @endif
        @endif
    </section>
</div>
@endsection
