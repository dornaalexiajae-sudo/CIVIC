{{-- "What happens after you report": a sample report moves along a road through the four status
     stops as the reader scrolls (or taps a stop). The road fills green up to the current stop.
     Each stop says who acts and what the resident's tracker shows. Status words come from
     Report::STATUS_LABELS. --}}
@props(['alt' => false])
@php
    $labels = \App\Models\Report::STATUS_LABELS;
    $stops = [
        ['status' => 'pending', 'icon' => 'bi-camera-fill', 'who' => 'You', 'whoIcon' => 'bi-person-fill',
            'title' => 'You send a report',
            'text' => 'Pin the spot on the map, pick the hazard and add a photo. You get a CP- code right away.',
            'photo' => 'images/stages/received.jpg', 'caption' => 'A flooded road, the kind of photo residents send in.'],
        ['status' => 'in_review', 'icon' => 'bi-building-check', 'who' => 'Barangay & City', 'whoIcon' => 'bi-building',
            'title' => 'The City checks it',
            'text' => 'Your barangay or City staff confirm the hazard is real, then send the right crew: electrical, drainage, roads or forestry.',
            'photo' => 'images/cityhall.jpg', 'caption' => 'Panabo City Hall checks the report and picks a crew.'],
        ['status' => 'in_progress', 'icon' => 'bi-cone-striped', 'who' => 'Repair crew', 'whoIcon' => 'bi-tools',
            'title' => 'A crew fixes it',
            'text' => 'The crew goes to your pin, does the repair and uploads an after-repair photo.',
            'photo' => 'images/stages/crew.jpg', 'caption' => 'A road crew seals the crack.'],
        ['status' => 'resolved', 'icon' => 'bi-patch-check-fill', 'who' => 'City admin', 'whoIcon' => 'bi-shield-check',
            'title' => 'The City confirms it',
            'text' => 'An admin compares the before and after photos. Only then does your report say Fixed.',
            'photo' => 'images/stages/fixed.jpg', 'caption' => 'The highway is open again.'],
    ];
    // Commons photos, credited under the road; swap in the City's own photos when there are some.
@endphp
<section class="s-section {{ $alt ? 's-section-alt' : '' }} s-journey s-streets" aria-labelledby="how-title" data-journey>
    <div class="container">
        <div class="s-section-head">
                <h2 id="how-title" class="s-h2">What happens after you report</h2>
                <p class="s-lead">Four stops, from your photo to a checked repair. Type your CP- code in the tracker
                any time to see which stop your report is at.</p>
        </div>

        {{-- The photo window: what the current stop looks like on the street, with the screen
             the person at that stop is looking at inset on the right. --}}
        <div class="s-journey-view" aria-hidden="true">
            @foreach ($stops as $i => $stop)
                <img class="s-journey-shot {{ $i === 0 ? 'is-shown' : '' }}" src="{{ asset($stop['photo']) }}" alt=""
                    data-shot="{{ $stop['status'] }}" data-caption="{{ $stop['caption'] }}" loading="lazy" decoding="async">
            @endforeach
            <p class="s-journey-caption" data-journey-caption>{{ $stops[0]['caption'] }}</p>
            <figure class="s-scene" aria-hidden="true" data-journey-scene>
                <div class="s-scene-pane" data-scene="pending">
                    <div class="s-scene-phone">
                        <div class="s-scene-photo" style="background-image: url(/images/road.jpg)"></div>
                        <div class="s-scene-row"><i class="bi bi-geo-alt-fill"></i>Brgy. Gredu (Poblacion)</div>
                        <div class="s-scene-row"><i class="bi bi-cone-striped"></i>{{ \App\Models\Report::CATEGORIES['road'] }}</div>
                        <span class="s-scene-btn">Send report</span>
                    </div>
                    <figcaption>Your phone</figcaption>
                </div>
                <div class="s-scene-pane" data-scene="in_review" hidden>
                    <div class="s-pv-window">
                        <div class="s-pv-bar"><strong>Incoming reports</strong><span>New</span></div>
                        <div class="s-pv-row is-focus">
                            <span class="s-pv-ico"><i class="bi bi-cone-striped"></i></span>
                            <span class="s-pv-text"><strong>Pothole</strong><small>Brgy. Gredu (Poblacion)</small></span>
                            <span class="s-pv-act">Send crew</span>
                        </div>
                        <div class="s-pv-row">
                            <span class="s-pv-ico"><i class="bi bi-person-gear"></i></span>
                            <span class="s-pv-text"><strong>Roads crew</strong><small>Assigned</small></span>
                            <span class="st-tag st-in_review">{{ $labels['in_review'] }}</span>
                        </div>
                    </div>
                    <figcaption>City dashboard</figcaption>
                </div>
                <div class="s-scene-pane" data-scene="in_progress" hidden>
                    <div class="s-pv-job">
                        <div class="s-pv-map"><span class="s-pv-pin"><i class="bi bi-geo-alt-fill"></i></span></div>
                        <div class="s-pv-job-body">
                            <small>Your next job</small>
                            <strong>Pothole, Brgy. Gredu</strong>
                            <div class="s-pv-btns">
                                <span><i class="bi bi-sign-turn-right"></i>Directions</span>
                                <span class="is-main"><i class="bi bi-camera-fill"></i>After photo</span>
                            </div>
                        </div>
                    </div>
                    <figcaption>Crew’s phone</figcaption>
                </div>
                <div class="s-scene-pane" data-scene="resolved" hidden>
                    <div class="s-scene-proof">
                        <div class="s-scene-shot" style="background-image: url(/images/road.jpg)"><span>Before</span></div>
                        <div class="s-scene-shot is-after"><span>After</span></div>
                        <div class="s-scene-ok"><span class="st-tag st-resolved">{{ $labels['resolved'] }}</span>Admin approved the photo</div>
                    </div>
                    <figcaption>Your tracker</figcaption>
                </div>
            </figure>
        </div>

        <div class="s-road-wrap">
            <div class="s-road" aria-hidden="true" data-journey-road>
                <span class="s-road-fill"></span>
                <span class="s-road-line"></span>
            </div>

            <div class="s-ticket" aria-hidden="true" data-journey-ticket>
                <span class="s-ticket-kicker">Your report</span>
                <span class="s-ticket-code">CP-AB12CD34</span>
                <span class="s-ticket-status" data-status="pending" data-journey-tag>{{ $labels['pending'] }}</span>
            </div>

            <ol class="s-stops">
                @foreach ($stops as $i => $stop)
                    <li class="s-stop {{ $i === 0 ? 'is-active' : '' }}" data-status="{{ $stop['status'] }}"
                        data-label="{{ $labels[$stop['status']] }}">
                        <button type="button" class="s-stop-pin"
                            aria-label="Show stop {{ $i + 1 }}: {{ $stop['title'] }}">
                            <i class="bi {{ $stop['icon'] }}" aria-hidden="true"></i>
                        </button>
                        <div class="s-stop-body">
                            <span class="s-stop-who"><i class="bi {{ $stop['whoIcon'] }}" aria-hidden="true"></i>{{ $stop['who'] }}</span>
                            <h3 class="s-h3">{{ $stop['title'] }}</h3>
                            <p>{{ $stop['text'] }}</p>
                            <p class="s-stop-shows">Your tracker says <strong>{{ $labels[$stop['status']] }}</strong></p>
                        </div>
                    </li>
                @endforeach
            </ol>
        </div>
        <p class="s-journey-credit">Photos via Wikimedia Commons:
                    <a href="https://commons.wikimedia.org/wiki/File:Flooded_road_in_Anahao_Bag-o.jpg">flooded road</a> by Rektz, CC BY 4.0;
                    <a href="https://commons.wikimedia.org/wiki/File:0048Hot-mix_asphalt_concrete_manual_pouring-paving_26.jpg">road crew</a> by Judgefloro, CC0;
                    <a href="https://commons.wikimedia.org/wiki/File:Panabo_City_heading_to_Tagum_City.jpg">Panabo highway</a> by Choy4311, CC BY-SA 4.0.</p>
    </div>
</section>

@once
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            document.querySelectorAll('[data-journey]').forEach(function(section) {
                var wrap = section.querySelector('.s-road-wrap');
                var road = section.querySelector('[data-journey-road]');
                var stops = [].slice.call(section.querySelectorAll('.s-stop'));
                var ticket = section.querySelector('[data-journey-ticket]');
                var tag = section.querySelector('[data-journey-tag]');
                var phone = window.matchMedia('(max-width: 767.98px)');
                var stage = 0;
                var scrollStage = 0;
                var ticking = false;

                // Moves the ticket above the current stop and fills the road up to it.
                function place() {
                    var pin = stops[stage].querySelector('.s-stop-pin');
                    var w = wrap.getBoundingClientRect();
                    var r = road.getBoundingClientRect();
                    var p = pin.getBoundingClientRect();
                    ticket.style.setProperty('--x', (p.left + p.width / 2 - w.left) + 'px');
                    ticket.style.setProperty('--y', (p.top - w.top) + 'px');
                    road.style.setProperty('--fill', phone.matches
                        ? Math.max(0, p.top + p.height / 2 - r.top) + 'px'
                        : Math.max(0, p.left + p.width / 2 - r.left) + 'px');
                }

                var scene = section.querySelector('[data-journey-scene]');
                var sceneNow = 'pending';
                var caption = section.querySelector('[data-journey-caption]');

                // Swaps the small screen to the one for this stop.
                function showScene(status) {
                    if (!scene || status === sceneNow) return;
                    sceneNow = status;
                    scene.querySelectorAll('[data-scene]').forEach(function(pane) {
                        pane.hidden = pane.dataset.scene !== status;
                    });
                    var pane = scene.querySelector('[data-scene="' + status + '"]');
                    if (window.Motion && !window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
                        window.Motion.animate(pane, { opacity: [0.3, 1], transform: ['translateY(8px) scale(.98)', 'translateY(0) scale(1)'] },
                            { duration: 0.45, ease: [0.16, 1, 0.3, 1] });
                    }
                }

                function show(next) {
                    stage = next;
                    stops.forEach(function(s, i) {
                        s.classList.toggle('is-active', i === stage);
                        s.classList.toggle('is-done', i < stage);
                    });
                    var s = stops[stage];
                    tag.textContent = s.dataset.label;
                    tag.dataset.status = s.dataset.status;
                    section.querySelectorAll('[data-shot]').forEach(function(img) {
                        img.classList.toggle('is-shown', img.dataset.shot === s.dataset.status);
                        if (img.dataset.shot === s.dataset.status) caption.textContent = img.dataset.caption;
                    });
                    showScene(s.dataset.status);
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
                // Fonts change the layout after first paint; re-measure once they are in.
                if (document.fonts && document.fonts.ready) document.fonts.ready.then(place);

                show(0);
                fromScroll();
            });
        });
    </script>
@endonce
