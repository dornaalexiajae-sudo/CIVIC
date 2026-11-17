{{-- "The road every report travels": a sample ticket moves along an asphalt road through the four
     status stops as the reader scrolls through the section, so they set the pace. Stops are buttons
     (tap to jump). Status words come from Report::STATUS_LABELS. --}}
@props(['alt' => false])
@php
    $labels = \App\Models\Report::STATUS_LABELS;
    $stops = [
        ['status' => 'pending', 'icon' => 'bi-camera-fill', 'title' => 'You report it',
            'text' => 'Pin the spot, pick the hazard and add a photo. Your CP- code arrives right away.'],
        ['status' => 'in_review', 'icon' => 'bi-building-check', 'title' => 'The City checks it',
            'text' => 'Staff confirm it and send the right crew: electrical, drainage, roads or forestry.'],
        ['status' => 'in_progress', 'icon' => 'bi-cone-striped', 'title' => 'A crew fixes it',
            'text' => 'The crew repairs it on site and uploads an after-repair photo.'],
        ['status' => 'resolved', 'icon' => 'bi-patch-check-fill', 'title' => 'The City confirms it',
            'text' => 'An admin checks that photo first, so “Fixed” always means checked.'],
    ];
@endphp
<section class="s-section {{ $alt ? 's-section-alt' : '' }} s-journey" aria-labelledby="how-title" data-journey>
    <div class="container">
        <div class="s-section-head-row">
            <div class="s-section-head">
                <h2 id="how-title" class="s-h2">The road every report travels</h2>
                <p class="s-lead">From your photo to a checked repair. Your reference code always shows which stop it
                    has reached.</p>
            </div>
        </div>

        <div class="s-road-wrap">
            <div class="s-road" aria-hidden="true"><span class="s-road-line"></span></div>

            <div class="s-ticket" aria-hidden="true" data-journey-ticket>
                <span class="s-ticket-code">CP-AB12CD34</span>
                <span class="st-tag st-pending" data-journey-tag>{{ $labels['pending'] }}</span>
            </div>

            <ol class="s-stops">
                @foreach ($stops as $i => $stop)
                    <li class="s-stop {{ $i === 0 ? 'is-active' : '' }}" data-status="{{ $stop['status'] }}"
                        data-label="{{ $labels[$stop['status']] }}">
                        <button type="button" class="s-stop-pin" style="--pin: var(--st-{{ $stop['status'] }}-pin); --pin-on: var(--st-{{ $stop['status'] }}-on)"
                            aria-label="{{ $stop['title'] }}: {{ $labels[$stop['status']] }}">
                            <i class="bi {{ $stop['icon'] }}" aria-hidden="true"></i>
                        </button>
                        <div class="s-stop-body">
                            <span class="st-tag st-{{ $stop['status'] }}">{{ $labels[$stop['status']] }}</span>
                            <h3 class="s-h3">{{ $stop['title'] }}</h3>
                            <p>{{ $stop['text'] }}</p>
                        </div>
                    </li>
                @endforeach
            </ol>
        </div>
    </div>
</section>

@once
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            document.querySelectorAll('[data-journey]').forEach(function(section) {
                var wrap = section.querySelector('.s-road-wrap');
                var stops = [].slice.call(section.querySelectorAll('.s-stop'));
                var ticket = section.querySelector('[data-journey-ticket]');
                var tag = section.querySelector('[data-journey-tag]');
                var phone = window.matchMedia('(max-width: 767.98px)');
                var stage = 0;
                var scrollStage = 0;
                var ticking = false;

                function place() {
                    var pin = stops[stage].querySelector('.s-stop-pin');
                    var w = wrap.getBoundingClientRect();
                    var p = pin.getBoundingClientRect();
                    ticket.style.setProperty('--x', (p.left + p.width / 2 - w.left) + 'px');
                    ticket.style.setProperty('--y', (p.top - w.top) + 'px');
                }

                function show(next) {
                    stage = next;
                    stops.forEach(function(s, i) {
                        s.classList.toggle('is-active', i === stage);
                        s.classList.toggle('is-done', i < stage);
                    });
                    var s = stops[stage];
                    tag.textContent = s.dataset.label;
                    tag.className = 'st-tag st-' + s.dataset.status;
                    place();
                    document.dispatchEvent(new CustomEvent('cp:stop', { detail: s }));
                }

                // Which stop the scroll position points at. Wide screens: the road crosses the middle of
                // the screen. Phones: the road runs down the page, so each stop takes over as it arrives.
                function fromScroll() {
                    ticking = false;
                    var vh = window.innerHeight;
                    var next = 0;
                    if (phone.matches) {
                        stops.forEach(function(s, i) {
                            if (s.querySelector('.s-stop-pin').getBoundingClientRect().top < vh * .6) next = i;
                        });
                    } else {
                        var top = wrap.getBoundingClientRect().top;
                        var p = (vh * .85 - top) / (vh * .55);
                        next = Math.max(0, Math.min(stops.length - 1, Math.floor(p * stops.length)));
                    }
                    // Only a real change of scroll stop moves the ticket, so a tapped stop stays put.
                    if (next !== scrollStage) {
                        scrollStage = next;
                        show(next);
                    }
                }

                stops.forEach(function(s, i) {
                    s.querySelector('.s-stop-pin').addEventListener('click', function() { show(i); });
                });
                window.addEventListener('scroll', function() {
                    if (!ticking) {
                        ticking = true;
                        requestAnimationFrame(fromScroll);
                    }
                }, { passive: true });
                window.addEventListener('resize', place);

                show(0);
                fromScroll();
            });
        });
    </script>
@endonce
