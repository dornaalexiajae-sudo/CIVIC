@extends('layouts.admin', ['active' => 'accounts'])

@section('title', 'Staff accounts')
@section('page-title', 'Staff accounts')
@section('page-subtitle', 'City admins, barangay officials and field technicians who can sign in.')

@section('header-actions')
<a href="{{ route('admin.accounts.create') }}" class="btn btn-brand btn-sm rounded-pill px-3 fw-semibold">
    <i class="bi bi-person-plus me-1" aria-hidden="true"></i> New account
</a>
@endsection

@php
    $tabs = [null => ['All', $counts->sum()]];
    foreach (\App\Models\User::ROLES as $key => $label) {
        $tabs[$key] = [$label . 's', $counts[$key] ?? 0];
    }
@endphp

@section('content')
<div class="ov">
<nav class="ov-tabs" aria-label="Filter accounts by role">
    @foreach ($tabs as $key => [$label, $count])
        @php $isActive = ($role ?? '') === ($key ?? ''); @endphp
        <a href="{{ route('admin.accounts.index', array_filter(['role' => $key])) }}" class="ov-tab"
            @if ($isActive) aria-current="page" @endif>
            {{ $label }} <span class="ov-tab-n">{{ $count }}</span>
        </a>
    @endforeach
</nav>

<section class="ov-card ov-panel">
    <div class="table-responsive">
        <table class="ov-table table-stack">
            <thead>
                <tr>
                    <th>Name</th>
                    <th>Role</th>
                    <th>Assigned to</th>
                    <th>Phone</th>
                    <th>Status</th>
                    <th class="text-end">Action</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($accounts as $account)
                <tr @class(['ov-muted' => ! $account->is_active])>
                    <td data-label="Name">
                        <div class="ov-person">
                            <span @class(['ov-avatar', 'is-off' => ! $account->is_active]) aria-hidden="true">
                                {{ Str::upper(Str::substr($account->name, 0, 1)) }}
                            </span>
                            <span class="min-w-0">
                                <span class="ov-cell-title text-truncate">
                                    {{ $account->name }}
                                    @if ($account->is(auth()->user()))
                                    <span class="ov-tag">You</span>
                                    @endif
                                </span>
                                <span class="ov-cell-meta text-truncate">{{ $account->email }}</span>
                            </span>
                        </div>
                    </td>
                    <td data-label="Role">{{ $account->role_label }}</td>
                    <td data-label="Assigned to">
                        @if ($account->role === 'technician')
                            {{ $account->unit ?? '—' }}
                        @elseif ($account->role === 'barangay')
                            {{ $account->barangay ? 'Brgy. ' . $account->barangay : '—' }}
                        @else
                            Whole city
                        @endif
                    </td>
                    <td data-label="Phone" data-orion-mask>{{ $account->phone ?: '—' }}</td>
                    <td data-label="Status">
                        @if ($account->is_active)
                        <span class="badge st-resolved">Active</span>
                        @else
                        <span class="badge st-rejected">Deactivated</span>
                        @endif
                    </td>
                    <td class="text-end">
                        <div class="ov-actions">
                            <a href="{{ route('admin.accounts.edit', $account) }}" class="btn btn-sm ov-btn">Edit</a>
                            @unless ($account->is(auth()->user()))
                            <form method="POST" action="{{ route('admin.accounts.toggle', $account) }}">
                                @csrf
                                @if ($account->is_active)
                                <button type="submit" class="btn btn-sm ov-btn ov-btn-danger"
                                    onclick="return confirm('Deactivate {{ e($account->name) }}? They will no longer be able to sign in.')">Deactivate</button>
                                @else
                                <button type="submit" class="btn btn-sm ov-btn">Reactivate</button>
                                @endif
                            </form>
                            @endunless
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="text-center ov-muted py-5">No accounts yet.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="ov-pager">
        {{ $accounts->links('pagination::bootstrap-5') }}
    </div>
</section>
</div>
@endsection
