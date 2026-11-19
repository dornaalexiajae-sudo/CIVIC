{{--
    CivicPatrol entrance doors.
    Save as:  resources/views/components/intro.blade.php
    Use:      put <x-intro /> right after the opening <body> tag of any page.
    Plays on every page load of any page that includes it.
--}}

@vite('resources/css/pages/intro.css')

<div id="cpIntro" role="dialog" aria-modal="true" aria-label="Welcome to CivicPatrol">
    <div class="cp-door cp-door-l"></div>
    <div class="cp-door cp-door-r"></div>

    <div class="cp-radar" aria-hidden="true"><span></span><span></span><span></span></div>

    <div class="cp-center">
        <div class="cp-logo" id="cpLogo"><i class="bi bi-geo-alt-fill"></i></div>
        <p class="cp-title">Civic<b>Patrol</b></p>
        <p class="cp-sub">Panabo City Hazard &amp; Repair Tracker</p>
        <div class="cp-bar" aria-hidden="true"><i></i></div>
        <p class="cp-status" id="cpStatus" aria-live="polite">Preparing the map...</p>
    </div>

    <button type="button" class="cp-skip" id="cpSkip">Skip intro</button>
</div>

<script>
    (function() {
        var intro = document.getElementById('cpIntro');
        if (!intro) return;

        // Play once per browser session: repeat visits (and slow 3G) go straight to the page.
        try {
            if (sessionStorage.getItem('cpIntroSeen')) {
                intro.remove();
                return;
            }
            sessionStorage.setItem('cpIntroSeen', '1');
        } catch (e) {}

        // Failsafe: never leave the page covered or scroll-locked
        setTimeout(function() {
            document.body.style.overflow = '';
            if (intro && intro.parentNode) intro.remove();
        }, 7000);

        var reduce = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
        var logo = document.getElementById('cpLogo');
        var status = document.getElementById('cpStatus');
        var skip = document.getElementById('cpSkip');
        var opened = false;
        var timers = [];

        var later = function(fn, ms) {
            timers.push(setTimeout(fn, ms));
        };

        document.body.style.overflow = 'hidden';

        var open = function() {
            if (opened) return;
            opened = true;
            timers.forEach(clearTimeout);

            // Step 1: logo, text and rings fade out smoothly
            intro.classList.add('cp-leaving');

            // Step 2: the doors start parting while the logo is still fading
            later(function() {
                intro.classList.add('cp-open');
                document.body.style.overflow = '';
            }, reduce ? 0 : 200);

            // Step 3: remove the intro after the doors finish
            later(function() {
                intro.classList.add('cp-done');
                intro.remove();
            }, reduce ? 50 : 1200);
        };

        // Status text changes while the bar fills.
        later(function() {
            status.textContent = 'Ready';
        }, 800);

        // Opens by itself after the animation. Click, Enter, Space or Escape skips the wait.
        later(open, reduce ? 300 : 1000);

        intro.addEventListener('click', open);
        skip.addEventListener('click', function(e) {
            e.stopPropagation();
            open();
        });
        document.addEventListener('keydown', function onKey(e) {
            if (e.key === 'Escape' || e.key === 'Enter' || e.key === ' ') {
                open();
                document.removeEventListener('keydown', onKey);
            }
        });

        // Interactive touch: the logo drifts slightly toward the pointer.
        if (!reduce) {
            intro.addEventListener('pointermove', function(e) {
                var x = (e.clientX / window.innerWidth - .5) * 26;
                var y = (e.clientY / window.innerHeight - .5) * 26;
                logo.style.setProperty('--tx', x + 'px');
                logo.style.setProperty('--ty', y + 'px');
            });
        }

        skip.focus({
            preventScroll: true
        });
    })();
</script>