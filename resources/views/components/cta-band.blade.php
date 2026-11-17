{{-- The one green band per page: report / track actions and the emergency hotline. --}}
@props(['title' => 'Seen something broken on your street?'])
<section class="s-band" aria-labelledby="band-title">
    <div class="container">
        <div class="s-band-grid">
            <div>
                <h2 id="band-title" class="s-h2">{{ $title }}</h2>
                <p class="s-lead">Report it in a few minutes from your phone. Your name and number are never shown in public.</p>
                <div class="s-band-actions">
                    <a href="{{ url('/report') }}" class="s-btn s-btn-light s-btn-lg">
                        <i class="bi bi-geo-alt-fill" aria-hidden="true"></i>Report a hazard
                    </a>
                    <a href="{{ route('track.page') }}" class="s-btn s-btn-ghost-light s-btn-lg">Track a report</a>
                </div>
            </div>
            <div class="s-band-hotline">
                <strong>Someone in danger right now?</strong>
                <a href="tel:+63848221198">CDRRMO (084) 822-1198</a>
                <p>For a live wire, deep flood or blocked road, call first, then report it here.</p>
            </div>
        </div>
    </div>
</section>
