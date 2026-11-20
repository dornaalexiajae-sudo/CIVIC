<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Track a report — CivicPatrol Panabo</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    @vite(['resources/css/app.css', 'resources/js/app.js', 'resources/js/components.js'])

    @vite('resources/css/pages/track.css')
    <x-pwa-head />
    <x-orion-tag />
</head>

<body>
    <!-- NAVBAR -->
    <x-navbar />

    @php $labels = \App\Models\Report::STATUS_LABELS; @endphp

    {{-- The search is the page: headline and the code field share the green band. --}}
    <x-page-hero id="trackTitle">
        <x-slot:title>Where is my <span>repair</span>?</x-slot:title>
        <x-slot:lead>Track your report with the code you got after sending it. It starts with <strong>CP-</strong>.
            No account needed.</x-slot:lead>

        <form class="p-field has-btn" id="trackForm" action="{{ route('track.page') }}" method="GET" novalidate>
            <label for="trackCode" class="visually-hidden">Reference code</label>
            <span class="p-field-icon" aria-hidden="true"><i class="bi bi-ticket-perforated"></i></span>
            <input type="text" id="trackCode" name="code" class="p-field-input is-code"
                placeholder="CP-AB12CD34" maxlength="20" autocomplete="off" autocapitalize="characters"
                spellcheck="false" value="{{ strtoupper((string) request('code')) }}" required>
            <button type="submit" class="p-field-btn" id="trackBtn">
                <i class="bi bi-search" aria-hidden="true"></i><span>Track</span>
            </button>
        </form>

        <div id="trackMsg" class="track-msg d-none" role="status" aria-live="polite"></div>
    </x-page-hero>

    <main class="p-main tr-main">
        <div class="container">
            {{-- Skeleton in the shape of the ticket; shown by window.cpWait() only when the lookup is slow. --}}
            <div id="trackSkel" class="tr-ticket" data-skeleton hidden aria-hidden="true">
                <div class="tr-ticket-head">
                    <div class="ix-skel-stack">
                        <span class="ix-skel" style="width: 12rem; height: 1.8rem"></span>
                        <span class="ix-skel" style="width: 9rem"></span>
                    </div>
                    <span class="ix-skel" style="width: 9rem; height: 2rem; border-radius: 99px"></span>
                </div>
                <div class="tr-ticket-body">
                    <span class="ix-skel" style="width: 70%; height: 1.4rem"></span>
                    <span class="ix-skel mt-4" style="height: 10px"></span>
                    <div class="tr-split mt-4">
                        <div class="ix-skel-stack">
                            <span class="ix-skel" style="width: 60%; height: 1rem"></span>
                            <span class="ix-skel" style="width: 40%"></span>
                            <span class="ix-skel mt-2" style="width: 52%; height: 1rem"></span>
                        </div>
                        <span class="ix-skel" style="aspect-ratio: 16 / 9"></span>
                    </div>
                </div>
            </div>

            {{-- The result: a ticket for one report. --}}
            <article id="result" class="tr-ticket d-none" aria-live="polite" aria-labelledby="rCode">
                <header class="tr-ticket-head">
                    <div class="tr-ticket-id">
                        <h2 class="tr-code" id="rCode">—</h2>
                        <p class="tr-what"><span id="rCategory"></span><span class="tr-place"><i class="bi bi-geo-alt-fill" aria-hidden="true"></i><span id="rPlace"></span></span></p>
                    </div>
                    <span class="status-badge" id="rStatus">—</span>
                </header>

                <div class="tr-ticket-body">
                    <p class="tr-now" id="rNow"></p>

                    <ol class="tr-road" id="rSteps" aria-label="Progress">
                        <li data-step="pending"><span class="tr-dot"><i class="bi bi-camera-fill" aria-hidden="true"></i></span>{{ $labels['pending'] }}</li>
                        <li data-step="in_review"><span class="tr-dot"><i class="bi bi-building-check" aria-hidden="true"></i></span>{{ $labels['in_review'] }}</li>
                        <li data-step="in_progress"><span class="tr-dot"><i class="bi bi-cone-striped" aria-hidden="true"></i></span>{{ $labels['in_progress'] }}</li>
                        <li data-step="resolved"><span class="tr-dot"><i class="bi bi-patch-check-fill" aria-hidden="true"></i></span>{{ $labels['resolved'] }}</li>
                    </ol>

                    <div id="rReject" class="reject-box d-none">
                        <strong>Why it was not accepted:</strong> <span id="rRejectText"></span>
                        <a id="rMerged" class="reject-link d-none" href="#">
                            <i class="bi bi-arrow-right-circle" aria-hidden="true"></i>
                            <span>Track <span id="rMergedCode" class="text-nowrap"></span></span>
                        </a>
                    </div>

                    <dl class="tr-facts">
                        <div>
                            <dt>Sent</dt>
                            <dd id="rSubmitted">—</dd>
                        </div>
                        <div>
                            <dt>Last update</dt>
                            <dd id="rUpdated">—</dd>
                        </div>
                        <div id="rResolvedWrap" class="d-none">
                            <dt>Fixed on</dt>
                            <dd id="rResolved">—</dd>
                        </div>
                    </dl>

                    <div class="tr-split">
                        <section aria-labelledby="tlTitle">
                            <h3 id="tlTitle" class="tr-h3">What has happened</h3>
                            <ol class="timeline" id="rTimeline"></ol>
                        </section>
                        <section aria-labelledby="phTitle">
                            <h3 id="phTitle" class="tr-h3">Before and after</h3>
                            <div class="photos">
                                <figure>
                                    <div id="rBefore"></div>
                                    <figcaption>Before: sent with the report</figcaption>
                                </figure>
                                <figure>
                                    <div id="rAfter"></div>
                                    <figcaption>After: checked by the City</figcaption>
                                </figure>
                            </div>
                        </section>
                    </div>
                </div>
            </article>

            {{-- Before any lookup: what the tracker will show, then help. Hidden once a ticket is open. --}}
            <section class="tr-guide" id="trackGuide" aria-labelledby="guideTitle">
                <h2 id="guideTitle" class="p-h2">What your tracker will show</h2>
                {{-- A stretch of road: the report is the pin, driving stop to stop. Same icons as the live ticket. --}}
                @php
                    // One photo per stop, shown above the road while the pin is at that stop.
                    // Commons photos (credited below the road); swap in the City's own photos when there are some.
                    $stopPhotos = [
                        ['images/stages/received.jpg', 'A flooded road, the kind of photo residents send in.'],
                        ['images/cityhall.jpg', 'Panabo City Hall checks the report and picks a crew.'],
                        ['images/stages/crew.jpg', 'A road crew seals the crack.'],
                        ['images/stages/fixed.jpg', 'The highway is open again.'],
                    ];
                @endphp
                <div class="tr-lane" id="guideLane">
                    <figure class="tr-lane-view" aria-hidden="true">
                        @foreach ($stopPhotos as $i => [$src, $caption])
                            <img src="{{ asset($src) }}" alt="" data-caption="{{ $caption }}" loading="lazy" decoding="async"
                                @class(['is-shown' => $i === count($stopPhotos) - 1])>
                        @endforeach
                        <figcaption class="tr-lane-caption">{{ end($stopPhotos)[1] }}</figcaption>
                    </figure>
                    <span class="tr-lane-pin" aria-hidden="true"><i class="bi bi-geo-alt-fill"></i></span>
                    <ol class="tr-lane-stops">
                        <li><span class="tr-lane-disc" aria-hidden="true"><i class="bi bi-camera-fill"></i></span>
                            <div class="tr-lane-text"><h3>{{ $labels['pending'] }}</h3><p>We got your report. The City will check it soon.</p></div></li>
                        <li><span class="tr-lane-disc" aria-hidden="true"><i class="bi bi-building-check"></i></span>
                            <div class="tr-lane-text"><h3>{{ $labels['in_review'] }}</h3><p>The City confirmed the hazard and is planning the repair.</p></div></li>
                        <li><span class="tr-lane-disc" aria-hidden="true"><i class="bi bi-cone-striped"></i></span>
                            <div class="tr-lane-text"><h3>{{ $labels['in_progress'] }}</h3><p>A field crew has been sent to fix it.</p></div></li>
                        <li><span class="tr-lane-disc" aria-hidden="true"><i class="bi bi-patch-check-fill"></i></span>
                            <div class="tr-lane-text"><h3>{{ $labels['resolved'] }}</h3><p>The repair is done, and the City checked the photo.</p></div></li>
                    </ol>
                </div>
                <p class="tr-credit">Photos via Wikimedia Commons:
                    <a href="https://commons.wikimedia.org/wiki/File:Flooded_road_in_Anahao_Bag-o.jpg">flooded road</a> by Rektz, CC BY 4.0;
                    <a href="https://commons.wikimedia.org/wiki/File:0048Hot-mix_asphalt_concrete_manual_pouring-paving_26.jpg">road crew</a> by Judgefloro, CC0;
                    <a href="https://commons.wikimedia.org/wiki/File:Panabo_City_heading_to_Tagum_City.jpg">Panabo highway</a> by Choy4311, CC BY-SA 4.0.</p>
            </section>

            <div class="tr-help">
                <section class="tr-help-item">
                    <i class="bi bi-search-heart" aria-hidden="true"></i>
                    <div>
                        <h3>Lost your code?</h3>
                        <p>Reports sent from this phone are listed on the <a href="{{ route('reports.create') }}" class="s-link">report page</a>
                            under “Your recent reports”. Open reports are also on the <a href="{{ route('map.page') }}" class="s-link">hazard map</a>.</p>
                    </div>
                </section>
                <x-hotline />
            </div>
        </div>
    </main>

    <x-footer />

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <!-- Motion (motion.dev) vanilla build: exposes window.Motion -->
    <script src="https://cdn.jsdelivr.net/npm/motion@11.11.13/dist/motion.js"></script>
    <script>
        (function() {
            const API_BASE = @json(url('/home/track'));
            const ORDER = ['pending', 'in_review', 'in_progress', 'resolved'];
            const CODE_RE = /^CP-[A-Z0-9]{8}$/;

            const form = document.getElementById('trackForm');
            const input = document.getElementById('trackCode');
            const btn = document.getElementById('trackBtn');
            const msg = document.getElementById('trackMsg');
            const result = document.getElementById('result');
            const skel = document.getElementById('trackSkel');
            const $ = (id) => document.getElementById(id);
            const guide = document.getElementById('trackGuide');
            // One plain sentence for where the report is now.
            const NOW = {
                pending: 'We got your report. The City will check it soon.',
                in_review: 'The City confirmed the hazard and is planning the repair.',
                in_progress: 'A field crew has been sent. Their repair photo shows here once the City checks it.',
                awaiting: 'The crew sent a repair photo. The City is checking it now.',
                resolved: 'Fixed. The City checked the repair photo and closed this report.',
                rejected: 'The City could not accept this report. The reason is below.',
            };

            const fmt = (v) => {
                if (!v) return '—';
                const d = new Date(v);
                return isNaN(d) ? '—' : new Intl.DateTimeFormat('en-PH', {
                    timeZone: 'Asia/Manila',
                    month: 'short',
                    day: 'numeric',
                    year: 'numeric',
                    hour: 'numeric',
                    minute: '2-digit'
                }).format(d);
            };

            // "cp ab12cd34", "ab12cd34" and "CP-AB12CD34" all become CP-AB12CD34.
            const normalizeCode = (raw) => {
                let c = String(raw || '').toUpperCase().replace(/[^A-Z0-9]/g, '');
                if (c.length === 8) c = 'CP' + c;
                return c.length === 10 && c.startsWith('CP') ? 'CP-' + c.slice(2) : String(raw || '').trim()
                    .toUpperCase();
            };

            const say = (text, kind) => {
                msg.textContent = text;
                msg.className = kind === 'quiet' ? 'visually-hidden' : 'track-msg ' + (kind === 'error' ? 'is-error' : 'is-info');
                msg.classList.toggle('d-none', !text);
            };

            const photo = (box, url, emptyText, alt) => {
                box.textContent = '';
                if (url) {
                    const img = document.createElement('img');
                    img.src = url;
                    img.alt = alt;
                    img.loading = 'lazy';
                    img.addEventListener('error', () => photo(box, null, 'Photo unavailable', alt));
                    box.appendChild(img);
                } else {
                    const div = document.createElement('div');
                    div.className = 'no-photo';
                    div.textContent = emptyText;
                    box.appendChild(div);
                }
            };

            const render = (d) => {
                $('rCode').textContent = d.reference;
                $('rCategory').textContent = d.category || '';
                const place = (d.barangay || '').replace(/^(brgy\.?|barangay)\s*/i, '');
                $('rPlace').textContent = place ? 'Brgy. ' + place : '';
                $('rNow').textContent = d.status === 'in_progress' && d.after_state === 'awaiting_verification'
                    ? NOW.awaiting : (NOW[d.status] || '');
                $('rNow').className = 'tr-now st-now-' + d.status;
                const badge = $('rStatus');
                badge.textContent = d.status_label || d.status;
                badge.className = 'status-badge st-' + d.status;

                const reached = ORDER.indexOf(d.status);
                $('rSteps').classList.toggle('d-none', d.status === 'rejected');
                $('rSteps').querySelectorAll('li').forEach((li) => {
                    const at = ORDER.indexOf(li.dataset.step);
                    li.classList.toggle('is-done', at < reached || (at === reached && d.status === 'resolved'));
                    li.classList.toggle('is-current', at === reached && d.status !== 'resolved');
                });

                $('rReject').classList.toggle('d-none', !(d.status === 'rejected'));
                $('rRejectText').textContent = d.rejection_reason || 'No reason was given.';
                // Merged duplicate: one tap opens the original report's progress.
                $('rMerged').classList.toggle('d-none', !d.merged_into);
                if (d.merged_into) {
                    $('rMergedCode').textContent = d.merged_into;
                    $('rMerged').href = location.pathname + '?code=' + encodeURIComponent(d.merged_into);
                }

                $('rSubmitted').textContent = fmt(d.submitted);
                $('rUpdated').textContent = fmt(d.updated);
                $('rResolvedWrap').classList.toggle('d-none', !d.resolved);
                $('rResolved').textContent = fmt(d.resolved);

                const list = $('rTimeline');
                list.textContent = '';
                const rows = d.timeline || [];
                rows.forEach((u, i) => {
                    const li = document.createElement('li');
                    if (i === rows.length - 1) li.className = 'is-current';
                    const t = document.createElement('strong');
                    t.textContent = u.title || 'Update';
                    const time = document.createElement('time');
                    time.dateTime = u.created_at || '';
                    time.textContent = fmt(u.created_at);
                    li.append(t, time);
                    if (u.note) {
                        const p = document.createElement('p');
                        p.textContent = u.note;
                        li.appendChild(p);
                    }
                    list.appendChild(li);
                });

                photo($('rBefore'), d.before_photo_url, 'No photo', 'Photo sent with the report');
                const afterText = d.after_state === 'awaiting_verification' ?
                    'Repair photo sent. Waiting for the City to verify it.' :
                    (d.status === 'resolved' ? 'No after photo' : 'Shown here once the repair is verified');
                photo($('rAfter'), d.after_photo_url, afterText, 'Photo after the repair');

                result.classList.remove('d-none');
                guide.hidden = true;
                // Restart the short rise-in each time a result arrives (interactions.css .ix-loaded).
                result.classList.remove('ix-loaded');
                void result.offsetWidth;
                result.classList.add('ix-loaded');
                driveRoad();
            };

            // Road drive: the green lane fills stop by stop up to where the report is now, and each
            // stop's sign pops as the lane reaches it. Under reduced motion the road just shows.
            const driveRoad = () => {
                const M = window.Motion;
                if (!M || window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;
                const ease = [0.16, 1, 0.3, 1];
                const reached = [...$('rSteps').querySelectorAll('li.is-done, li.is-current')];
                reached.forEach((li, i) => {
                    const lane = i === 0 ? 0 : 0.15 + (i - 1) * 0.42;
                    if (i > 0) {
                        li.style.setProperty('--fill', '0');
                        M.animate(li, { '--fill': [0, 1] }, { duration: 0.42, delay: lane, ease: 'easeInOut' });
                    }
                    M.animate(li.querySelector('.tr-dot'),
                        { transform: ['scale(0.55)', 'scale(1)'] },
                        { type: 'spring', duration: 0.7, bounce: 0.5, delay: lane + (i > 0 ? 0.34 : 0.1) });
                    if (i === reached.length - 1) {
                        M.animate(li.querySelector('.tr-dot i'),
                            { transform: ['rotate(-25deg) scale(0.6)', 'rotate(0deg) scale(1)'] },
                            { type: 'spring', duration: 0.8, bounce: 0.55, delay: lane + 0.4 });
                    }
                });
            };

            const lookup = async (raw) => {
                const code = normalizeCode(raw);
                input.value = code;
                if (!CODE_RE.test(code)) {
                    result.classList.add('d-none');
                    say('Enter a code like CP-AB12CD34 (CP, a dash, then 8 letters or numbers).', 'error');
                    input.focus();
                    return;
                }
                history.replaceState(null, '', location.pathname + '?code=' + encodeURIComponent(code));
                btn.disabled = true;
                btn.setAttribute('aria-busy', 'true');
                result.classList.add('d-none');
                // Screen readers hear the lookup; sighted users get the skeleton when the wait is long enough to notice.
                say('Looking up ' + code + '…', 'quiet');
                const done = window.cpWait ? window.cpWait(skel) : () => Promise.resolve();
                try {
                    const res = await fetch(API_BASE + '/' + encodeURIComponent(code), {
                        headers: { 'Accept': 'application/json' },
                        credentials: 'same-origin'
                    });
                    if (res.status === 404) throw new Error('We could not find ' + code + '. Check the code and try again.');
                    if (res.status === 429) throw new Error('Too many lookups. Please wait a minute and try again.');
                    if (!res.ok) throw new Error('Something went wrong (HTTP ' + res.status + '). Please try again.');
                    const data = await res.json();
                    await done();
                    render(data);
                    say('', 'info');
                } catch (err) {
                    await done();
                    result.classList.add('d-none');
                    guide.hidden = false;
                    // fetch() itself failing (offline) gives a TypeError with a browser-worded message.
                    say(err instanceof TypeError ? 'No connection. Check your signal and try again.' : err.message, 'error');
                } finally {
                    btn.disabled = false;
                    btn.removeAttribute('aria-busy');
                }
            };

            form.addEventListener('submit', (e) => {
                e.preventDefault();
                lookup(input.value);
            });

            $('rMerged').addEventListener('click', (e) => {
                e.preventDefault();
                lookup($('rMergedCode').textContent);
            });

            // Guide road: once it scrolls into view the centre line paints itself, then the pin drives
            // Received → Fixed. Hover or tap a stop to send the pin there. Reduced motion: parked at Fixed.
            (() => {
                const lane = $('guideLane');
                const pin = lane.querySelector('.tr-lane-pin');
                const stops = [...lane.querySelectorAll('li')];
                const shots = [...lane.querySelectorAll('.tr-lane-view img')];
                const caption = lane.querySelector('.tr-lane-caption');
                const last = stops.length - 1;
                let at = last, timer = null;
                const place = () => {
                    const disc = stops[at].querySelector('.tr-lane-disc').getBoundingClientRect();
                    const box = lane.getBoundingClientRect();
                    if (!box.width) return;
                    const x = disc.left - box.left + disc.width / 2 - pin.offsetWidth / 2;
                    const y = disc.top - box.top - pin.offsetHeight + 8;
                    pin.style.transform = `translate(${x}px, ${y}px)`;
                };
                const setAt = (i) => {
                    at = i;
                    stops.forEach((li, n) => {
                        li.classList.toggle('is-done', n < at || (n === at && at === last));
                        li.classList.toggle('is-current', n === at && at !== last);
                    });
                    shots.forEach((img, n) => img.classList.toggle('is-shown', n === at));
                    caption.textContent = shots[at] ? shots[at].dataset.caption : '';
                    place();
                    pin.classList.remove('is-landing');
                    void pin.offsetWidth;
                    pin.classList.add('is-landing');
                };
                stops.forEach((li, i) => {
                    const go = () => { clearTimeout(timer); if (i !== at) setAt(i); };
                    li.addEventListener('pointerenter', go);
                    li.addEventListener('click', go);
                });
                new ResizeObserver(place).observe(lane);

                const calm = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
                if (calm || !('IntersectionObserver' in window)) { setAt(last); return; }
                lane.classList.add('is-unpainted', 'is-parked');
                setAt(0);
                requestAnimationFrame(() => lane.classList.remove('is-parked'));
                const io = new IntersectionObserver(([e]) => {
                    if (!e.isIntersecting) return;
                    io.disconnect();
                    lane.classList.remove('is-unpainted');
                    const drive = (i) => { timer = setTimeout(() => { setAt(i); if (i < last) drive(i + 1); }, i === 1 ? 900 : 750); };
                    drive(1);
                }, { threshold: 0.6 });
                io.observe(lane);
            })();

            // Opened as /track?code=…: look it up once the shared scripts (window.cpWait) are ready.
            if (input.value.trim()) {
                document.addEventListener('DOMContentLoaded', () => lookup(input.value));
            }
        })();
    </script>
</body>

</html>
