{{-- Staff-facing status badge. Usage: @include('admin.partials.status-badge', ['status' => $report->status]) --}}
@php
    $staffLabels = [
        'pending' => 'Pending review',
        'in_review' => 'Verified',
        'in_progress' => 'In progress',
        'resolved' => 'Resolved',
        'rejected' => 'Rejected',
    ];
@endphp
<span class="badge st-{{ $status }}">{{ $staffLabels[$status] ?? ucfirst(str_replace('_', ' ', (string) $status)) }}</span>
