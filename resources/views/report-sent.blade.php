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
                    <div class="s-sent-panel">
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
    <script>
        (function() {
            var btn = document.getElementById('copyCode');
            var code = document.getElementById('referenceCode');
            if (!btn || !code) return;
            btn.addEventListener('click', function() {
                var label = btn.querySelector('span');
                var done = function(ok) {
                    label.textContent = ok ? 'Copied' : 'Select and copy';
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
</body>

</html>
