{{-- Phone-only install prompt. Included once by <x-navbar />. Uses the prompt held by <x-pwa-head />;
     iPhone Safari has no prompt, so it shows the Share steps. Dismissal is remembered for 7 days. --}}
<aside class="cp-install" id="cpInstall" role="region" aria-label="Install CivicPatrol" hidden>
    <img class="cp-install-mark" src="{{ asset('images/logo-mark.svg') }}" alt="" width="40" height="40">
    <div class="cp-install-text">
        <p class="cp-install-title">Install CivicPatrol</p>
        <p class="cp-install-sub" id="cpInstallSub">Report faster and track repairs from your home screen.</p>
    </div>
    <button type="button" class="cp-install-go" id="cpInstallGo">Install</button>
    <button type="button" class="cp-install-x" id="cpInstallX" aria-label="Not now">
        <i class="bi bi-x-lg" aria-hidden="true"></i>
    </button>
</aside>

<script>
    (function () {
        var el = document.getElementById('cpInstall');
        if (!el) return;

        var KEY = 'cp-install-dismissed';
        var HIDE_DAYS = 7;
        var SHOW_AFTER_MS = 3000;

        var standalone = window.matchMedia('(display-mode: standalone)').matches || navigator.standalone === true;
        var ios = /iphone|ipad|ipod/i.test(navigator.userAgent) && !/crios|fxios|edgios/i.test(navigator.userAgent);
        var phone = window.matchMedia('(max-width: 991.98px)');

        function dismissedRecently() {
            try {
                var at = Number(localStorage.getItem(KEY));
                return at > 0 && Date.now() - at < HIDE_DAYS * 86400000;
            } catch (e) { return false; }
        }
        function remember() {
            try { localStorage.setItem(KEY, String(Date.now())); } catch (e) {}
        }
        if (standalone || dismissedRecently()) return;

        var go = document.getElementById('cpInstallGo');
        var close = document.getElementById('cpInstallX');
        var sub = document.getElementById('cpInstallSub');
        var showingSteps = false;

        /** Pages pad themselves by this much so the banner never covers content or the phone report bar. */
        function setSpace() {
            document.documentElement.style.setProperty('--cp-install-h', el.hidden ? '0px' : el.offsetHeight + 'px');
        }
        function show() {
            if (!el.hidden || !phone.matches) return;
            if (ios) go.textContent = 'How to';
            el.hidden = false;
            setSpace();
            requestAnimationFrame(function () { el.classList.add('is-on'); });
        }
        function hide() {
            el.classList.remove('is-on');
            el.hidden = true;
            setSpace();
        }

        var ready = false;
        function maybeShow() {
            if (ready && (window.__cpInstallPrompt || ios)) show();
        }
        setTimeout(function () { ready = true; maybeShow(); }, SHOW_AFTER_MS);
        document.addEventListener('cp:installable', maybeShow);
        window.addEventListener('appinstalled', hide);
        window.addEventListener('resize', setSpace);

        go.addEventListener('click', function () {
            var prompt = window.__cpInstallPrompt;
            if (prompt) {
                prompt.prompt();
                prompt.userChoice.then(function (choice) {
                    if (choice.outcome !== 'accepted') remember();
                }).finally(function () {
                    window.__cpInstallPrompt = null;
                    hide();
                });
                return;
            }
            if (ios && !showingSteps) {
                showingSteps = true;
                sub.textContent = 'Tap Share, then Add to Home Screen.';
                go.textContent = 'Got it';
                setSpace();
                return;
            }
            remember();
            hide();
        });

        close.addEventListener('click', function () {
            remember();
            hide();
        });
    })();
</script>
