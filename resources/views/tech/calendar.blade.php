@extends('layouts.admin')

@section('title', 'Calendar')
@section('page-title', 'Calendar')
@section('page-subtitle', 'Your crew\'s jobs on the day they are scheduled. Tap an open job to work on it.')

@section('head')
    @vite('resources/css/pages/tech.css')
@endsection

@section('content')
<div class="tp tp-main">
    @include('tech.partials.calendar')
</div>
@endsection

@section('modals')
    @include('tech.partials.ticket-modal')
@endsection

@section('scripts')
    @include('tech.partials.ticket-modal-script')
@endsection
