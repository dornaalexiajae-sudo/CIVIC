@extends('layouts.admin', ['active' => 'barangay-advisories'])

@section('title', 'Advisories')
@section('page-title', 'Advisories · Brgy. ' . $barangayName)
@section('page-subtitle', 'Notices residents see on the public Advisories page: water cuts, road closures, clean-up drives.')

@section('header-actions')
<a href="{{ route('advisories', ['barangay' => $barangayName]) }}" class="btn btn-outline-secondary btn-sm rounded-pill px-3 fw-semibold" target="_blank" rel="noopener">
    <i class="bi bi-box-arrow-up-right me-1" aria-hidden="true"></i> See what residents see
</a>
<a href="{{ route('barangay.advisories.create') }}" class="btn btn-brand btn-sm rounded-pill px-3 fw-semibold">
    <i class="bi bi-plus-lg me-1" aria-hidden="true"></i> New advisory
</a>
@endsection

@section('content')
@php $severityClass = ['urgent' => 'is-urgent', 'warning' => 'is-warning', 'info' => '']; @endphp
<div class="ov">
<section class="ov-card ov-panel">
    <div class="table-responsive">
        <table class="ov-table table-stack">
            <thead>
                <tr>
                    <th>Advisory</th>
                    <th>Type</th>
                    <th>Status</th>
                    <th>Ends</th>
                    <th class="text-end">Action</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($advisories as $advisory)
                <tr @class(['ov-muted' => ! $advisory->isLive()])>
                    <td data-label="Advisory">
                        <span class="ov-cell-title">{{ $advisory->title }}</span>
                        <span class="ov-cell-meta">{{ Str::limit($advisory->body, 90) }}</span>
                        <span class="ov-cell-meta">Posted {{ $advisory->created_at->setTimezone('Asia/Manila')->format('M j, Y') }}@if ($advisory->author) by {{ $advisory->author->name }}@endif</span>
                    </td>
                    <td data-label="Type"><span @class(['bo-sev', $severityClass[$advisory->severity] ?? ''])>{{ $advisory->severity_label }}</span></td>
                    <td data-label="Status">
                        @if (! $advisory->is_published)
                            <span class="ov-tag-line is-dashed"><i class="bi bi-pencil" aria-hidden="true"></i>Draft</span>
                        @elseif ($advisory->expires_at && $advisory->expires_at->isPast())
                            <span class="ov-tag-line"><i class="bi bi-clock-history" aria-hidden="true"></i>Expired</span>
                        @else
                            <span class="ov-tag-line"><i class="bi bi-broadcast" aria-hidden="true"></i>Live</span>
                        @endif
                    </td>
                    <td data-label="Ends">{{ $advisory->expires_at ? $advisory->expires_at->setTimezone('Asia/Manila')->format('M j, Y') : 'No end date' }}</td>
                    <td class="text-end">
                        <div class="ov-actions">
                            <a href="{{ route('barangay.advisories.edit', $advisory) }}" class="btn btn-sm ov-btn">Edit</a>
                            <form method="POST" action="{{ route('barangay.advisories.toggle', $advisory) }}">
                                @csrf
                                <button type="submit" class="btn btn-sm ov-btn">{{ $advisory->is_published ? 'Take down' : 'Post' }}</button>
                            </form>
                            <form method="POST" action="{{ route('barangay.advisories.destroy', $advisory) }}"
                                onsubmit="return confirm('Delete this advisory? This cannot be undone.');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm ov-btn ov-btn-danger">Delete</button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="text-center ov-muted py-5">No advisories yet. Post one when residents need to know something.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="ov-pager">
        {{ $advisories->links('pagination::bootstrap-5') }}
    </div>
</section>
</div>
@endsection
