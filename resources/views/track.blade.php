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

    <section class="s-page-head" data-enter>
        <div class="container">
            <div>
                <nav class="s-crumb" aria-label="Breadcrumb"><a href="{{ url('/') }}">Home</a><span aria-hidden="true">/</span><span aria-current="page">Track a report</span></nav>
                <h1 class="s-h1">Track your report</h1>
                <p class="s-lead">Enter the reference code you got after sending your report. It starts with <strong>CP-</strong>.</p>
            </div>
        </div>
    </section>

    <main class="page-wrap">
        <div class="container">
            <div class="layout">
                {{-- Main column: the search, then the status guide in the space under it, so the page fits one screen. --}}
                <div class="track-main">
                <section class="track-card" aria-labelledby="trackTitle">
                    <h2 id="trackTitle">Find a report</h2>
                    <p class="lead-note">No account needed. Anyone with the code can see its public progress.</p>

                    <form class="track-form" id="trackForm" action="{{ route('track.page') }}" method="GET"
                        novalidate>
                        <label for="trackCode" class="visually-hidden">Reference code</label>
                        <input type="text" id="trackCode" name="code" class="form-control"
                            placeholder="CP-AB12CD34" maxlength="20" autocomplete="off" autocapitalize="characters"
                            spellcheck="false" value="{{ strtoupper((string) request('code')) }}" required>
                        <button type="submit" class="track-btn" id="trackBtn">
                            <i class="bi bi-search me-1"></i> Track
                        </button>
                    </form>

                    <div id="trackMsg" class="track-msg d-none" role="status" aria-live="polite"></div>

                    {{-- Skeleton in the shape of the result below; shown by window.cpWait() only when the lookup is slow. --}}
                    <div id="trackSkel" class="result" data-skeleton hidden aria-hidden="true">
                        <div class="result-head">
                            <div class="ix-skel-stack">
                                <span class="ix-skel" style="width: 11rem; height: 1.6rem"></span>
                                <span class="ix-skel" style="width: 8rem"></span>
                            </div>
                            <span class="ix-skel" style="width: 9rem; height: 2rem; border-radius: 99px"></span>
                        </div>
                        <div class="steps">
                            <span class="ix-skel" style="height: 6px"></span>
                            <span class="ix-skel" style="height: 6px"></span>
                            <span class="ix-skel" style="height: 6px"></span>
                            <span class="ix-skel" style="height: 6px"></span>
                        </div>
                        <div class="ix-skel-stack mt-4">
                            <span class="ix-skel" style="width: 60%; height: 1rem"></span>
                            <span class="ix-skel" style="width: 40%"></span>
                            <span class="ix-skel mt-2" style="width: 52%; height: 1rem"></span>
                            <span class="ix-skel" style="width: 40%"></span>
                        </div>
                        <div class="photos mt-4">
                            <span class="ix-skel" style="aspect-ratio: 4 / 3"></span>
                            <span class="ix-skel" style="aspect-ratio: 4 / 3"></span>
                        </div>
                    </div>

                    <div id="result" class="result d-none" aria-live="polite">
                        <div class="result-head">
                            <div>
                                <p class="result-code" id="rCode">—</p>
                                <span class="text-muted small" id="rCategory"></span>
                            </div>
                            <span class="status-badge" id="rStatus">—</span>
                        </div>

                        <ol class="steps" id="rSteps" aria-label="Progress">
                            <li data-step="pending">Received</li>
                            <li data-step="in_review">Verified by City</li>
                            <li data-step="in_progress">Crew working on it</li>
                            <li data-step="resolved">Fixed</li>
                        </ol>

                        <div id="rReject" class="reject-box d-none">
                            <strong>Why it was not accepted:</strong> <span id="rRejectText"></span>
                        </div>

                        <dl class="facts">
                            <div>
                                <dt>Submitted</dt>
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

                        <h3>Timeline</h3>
                        <ol class="timeline" id="rTimeline"></ol>

                        <h3>Photos</h3>
                        <div class="photos">
                            <figure>
                                <div id="rBefore"></div>
                                <figcaption>Before · photo sent with the report</figcaption>
                            </figure>
                            <figure>
                                <div id="rAfter"></div>
                                <figcaption>After · verified repair photo</figcaption>
                            </figure>
                        </div>
                    </div>
                </section>

                    <section class="side-card legend-card" aria-labelledby="legendTitle">
                        <h3 id="legendTitle">What the statuses mean</h3>
                        <ul class="legend-list">
                            <li><span class="status-badge st-pending">Received</span><br>We got your report. The City will check it soon.</li>
                            <li><span class="status-badge st-in_review">Verified by City</span><br>The City confirmed the hazard and is planning the repair.</li>
                            <li><span class="status-badge st-in_progress">Crew working on it</span><br>A field crew has been sent.</li>
                            <li><span class="status-badge st-resolved">Fixed</span><br>The repair is done and checked.</li>
                        </ul>
                    </section>
                </div>

                <aside class="sidebar" aria-label="Tracking help">
                    <section class="side-card">
                        <h3>Lost your code?</h3>
                        <p>Reports sent from this phone are listed on the report page under "Your recent reports". You can also find open reports on the <a href="{{ route('map.page') }}" style="color:var(--green)" class="fw-bold">hazard map</a>.</p>
                    </section>
                    <section class="side-card emergency-card">
                        <h3><i class="bi bi-telephone-outbound me-1"></i> Immediate danger?</h3>
                        <p>For urgent hazards or emergencies, call the city response hotline directly.</p>
                        <a class="hotline" href="tel:+63848221198"><i class="bi bi-telephone-fill"></i><span><strong>(084) 822-1198</strong><small>CDRRMO Hotline (landline)</small></span></a>
                        <a class="hotline" href="tel:+639302385937"><i class="bi bi-phone-fill"></i><span><strong>0930-238-5937</strong><small>CDRRMO Hotline (mobile)</small></span></a>
                    </section>
                </aside>
            </div>
        </div>
    </main>

    <x-footer />

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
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
                const badge = $('rStatus');
                badge.textContent = d.status_label || d.status;
                badge.className = 'status-badge st-' + d.status;

                const reached = ORDER.indexOf(d.status);
                $('rSteps').classList.toggle('d-none', d.status === 'rejected');
                $('rSteps').querySelectorAll('li').forEach((li) => {
                    li.classList.toggle('is-done', ORDER.indexOf(li.dataset.step) <= reached);
                });

                $('rReject').classList.toggle('d-none', !(d.status === 'rejected'));
                $('rRejectText').textContent = d.rejection_reason || 'No reason was given.';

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
                // Restart the short rise-in each time a result arrives (interactions.css .ix-loaded).
                result.classList.remove('ix-loaded');
                void result.offsetWidth;
                result.classList.add('ix-loaded');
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

            // Opened as /track?code=…: look it up once the shared scripts (window.cpWait) are ready.
            if (input.value.trim()) {
                document.addEventListener('DOMContentLoaded', () => lookup(input.value));
            }
        })();
    </script>
</body>

</html>
