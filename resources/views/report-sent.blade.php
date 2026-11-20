<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="robots" content="noindex">
    <title>Report sent — CivicPatrol Panabo</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <x-pwa-head />
    <x-orion-tag />
</head>

<body class="d-flex flex-column min-vh-100">

    <x-navbar />

    <main id="main">
        <section class="s-section s-section-alt">
            <div class="container">
                <div class="s-sent" data-enter>
                    <div class="s-sent-panel" data-ticket>
                        <span class="s-sent-icon" aria-hidden="true"><i class="bi bi-check-lg"></i></span>
                        <h1 class="s-h1">Report sent</h1>
                        <p class="s-sent-sub">Your {{ \Illuminate\Support\Str::lower($categoryLabel) }} report is in. Keep this
                            reference code to follow it.</p>

                        <p class="s-sent-label" id="codeLabel">Your reference code</p>
                        <div class="s-sent-code-row">
                            <strong class="s-sent-code" id="referenceCode" aria-labelledby="codeLabel">{{ $reference }}</strong>
                            <button type="button" class="s-btn s-btn-secondary" id="copyCode">
                                <i class="bi bi-clipboard" aria-hidden="true"></i><span>Copy code</span>
                            </button>
                        </div>
                        <p class="s-sent-status">Status now: <span class="st-tag st-pending">{{ $statusLabel }}</span></p>
                    </div>

                    <div class="s-sent-next">
                        <h2 class="s-h2">What happens next</h2>
                        <ol class="s-sent-steps">
                            <li><strong>The City checks your report.</strong> Staff confirm the hazard and send it to the
                                right crew.</li>
                            <li><strong>A crew fixes it.</strong> They upload an after-repair photo from the site.</li>
                            <li><strong>The City confirms the fix.</strong> Your report shows "Fixed" once the photo is
                                checked.</li>
                        </ol>
                        <p class="s-body">If you asked for text updates, we’ll send one each time the status changes. You
                            can also check any time with your code.</p>

                        <div class="s-hero-actions mt-4">
                            <a href="{{ route('track.page', ['code' => $reference]) }}" class="s-btn s-btn-primary s-btn-lg">
                                <i class="bi bi-search" aria-hidden="true"></i>Track this report
                            </a>
                            @if ($ownReport ?? false)
                                <a href="{{ route('resident.dashboard') }}" class="s-btn s-btn-secondary s-btn-lg">
                                    <i class="bi bi-list-check" aria-hidden="true"></i>View in My reports
                                </a>
                            @endif
                            <a href="{{ url('/report') }}" class="s-btn s-btn-secondary s-btn-lg">Report another hazard</a>
                        </div>

                        <p class="s-hotline">
                            <i class="bi bi-telephone-fill" aria-hidden="true"></i>
                            <span>Someone in danger right now? Call CDRRMO
                                <a href="tel:+63848221198">(084) 822-1198</a></span>
                        </p>
                    </div>
                </div>
            </div>
        </section>
    </main>

    <x-footer />

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <!-- Motion (motion.dev) vanilla build: exposes window.Motion -->
    <script src="https://cdn.jsdelivr.net/npm/motion@11.11.13/dist/motion.js"></script>
    <script>
        (function() {
            var btn = document.getElementById('copyCode');
            var code = document.getElementById('referenceCode');
            if (!btn || !code) return;
            btn.addEventListener('click', function() {
                var label = btn.querySelector('span');
                var done = function(ok) {
                    label.textContent = ok ? 'Copied' : 'Select and copy';
                    if (ok && window.cpStamp) window.cpStamp();
                    setTimeout(function() { label.textContent = 'Copy code'; }, 2000);
                };
                var select = function() {
                    var range = document.createRange();
                    range.selectNodeContents(code);
                    var sel = window.getSelection();
                    sel.removeAllRanges();
                    sel.addRange(range);
                    try { done(document.execCommand('copy')); } catch (e) { done(false); }
                };
                if (navigator.clipboard && navigator.clipboard.writeText) {
                    navigator.clipboard.writeText(code.textContent.trim()).then(function() { done(true); }, select);
                } else {
                    select();
                }
            });
        })();
    </script>

    <!-- Ticket: the panel feeds up like a printed ticket, the code prints left to right, then the
         status stamps on. Same moment the Home phone acts out. Skipped under reduced motion; the
         page is complete without it. -->
    <script>
        (function() {
            var M = window.Motion;
            var ticket = document.querySelector('[data-ticket]');
            if (!M || !ticket || window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;
            var ease = [0.16, 1, 0.3, 1];
            var code = document.getElementById('referenceCode');
            var icon = ticket.querySelector('.s-sent-icon');
            var tag = ticket.querySelector('.s-sent-status .st-tag');
            var finalCode = code.textContent.trim();
            var pool = 'ABCDEFGHJKLMNPQRSTUVWXYZ23456789';

            // Screen readers get the real code from the start; only the visible letters shuffle.
            code.setAttribute('aria-label', finalCode);
            M.animate(ticket, { clipPath: ['inset(0 0 100% 0)', 'inset(0 0 0% 0)'], transform: ['translateY(-24px)', 'translateY(0px)'] },
                { duration: 0.7, ease: ease });
            M.animate(icon, { transform: ['scale(0.4) rotate(-30deg)', 'scale(1) rotate(0deg)'] },
                { type: 'spring', duration: 0.8, bounce: 0.5, delay: 0.35 });

            setTimeout(function() {
                var started = performance.now();
                var tick = function(now) {
                    var shown = Math.floor((now - started) / 700 * finalCode.length);
                    code.textContent = finalCode.split('').map(function(ch, i) {
                        return i < shown || i < 3 ? ch : pool[Math.floor(Math.random() * pool.length)];
                    }).join('');
                    if (shown < finalCode.length) requestAnimationFrame(tick);
                    else code.textContent = finalCode;
                };
                requestAnimationFrame(tick);
            }, 450);

            if (tag) {
                M.animate(tag, { opacity: [0, 1], transform: ['scale(1.5) rotate(-8deg)', 'scale(1) rotate(0deg)'] },
                    { duration: 0.4, delay: 1.3, ease: ease });
            }

            // Copy: the code presses down like a rubber stamp.
            window.cpStamp = function() {
                M.animate(code, { transform: ['scale(1)', 'scale(0.93)', 'scale(1)'] }, { duration: 0.35, ease: ease });
            };
        })();
    </script>
</body>

</html>
