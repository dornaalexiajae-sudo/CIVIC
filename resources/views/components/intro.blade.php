{{--
    CivicPatrol entrance doors.
    Save as:  resources/views/components/intro.blade.php
    Use:      put <x-intro /> right after the opening <body> tag of any page.
    Plays on every page load of any page that includes it.
--}}

<style>
    #cpIntro {
        position: fixed;
        inset: 0;
        z-index: 3000;
        overflow: hidden;
        cursor: pointer;
        font-family: inherit;
        -webkit-tap-highlight-color: transparent;
        /* Failsafe: hides the intro after 7s even if the JavaScript fails */
        animation: cpFailsafe .01s linear 7s forwards
    }

    @keyframes cpFailsafe {
        to {
            opacity: 0;
            visibility: hidden;
            pointer-events: none
        }
    }

    #cpIntro.cp-done {
        display: none
    }

    /* ---- the two doors ---- */
    .cp-door {
        position: absolute;
        top: 0;
        bottom: 0;
        width: 50.2%;
        background:
            linear-gradient(rgba(163, 230, 53, .045) 1px, transparent 1px) 0 0 / 46px 46px,
            linear-gradient(90deg, rgba(163, 230, 53, .045) 1px, transparent 1px) 0 0 / 46px 46px,
            linear-gradient(145deg, #0f1f17 0%, #16301f 55%, #14392a 100%);
        transition: transform 1.5s cubic-bezier(.65, 0, .35, 1);
        will-change: transform
    }

    .cp-door-l {
        left: 0;
        border-right: 2px solid #a3e635;
        box-shadow: 10px 0 40px rgba(0, 0, 0, .35)
    }

    .cp-door-r {
        right: 0;
        border-left: 2px solid #a3e635;
        box-shadow: -10px 0 40px rgba(0, 0, 0, .35)
    }

    #cpIntro.cp-open .cp-door-l {
        transform: translateX(-102%)
    }

    #cpIntro.cp-open .cp-door-r {
        transform: translateX(102%)
    }

    /* ---- radar rings behind the logo ---- */
    .cp-radar {
        position: absolute;
        left: 50%;
        top: 50%;
        width: 0;
        height: 0;
        pointer-events: none;
        transition: opacity .9s ease
    }

    #cpIntro.cp-leaving .cp-radar {
        opacity: 0
    }

    .cp-radar span {
        position: absolute;
        left: 0;
        top: 0;
        width: 120px;
        height: 120px;
        margin: -60px 0 0 -60px;
        border-radius: 50%;
        border: 2px solid rgba(163, 230, 53, .55);
        opacity: 0;
        animation: cpRing 2.6s ease-out infinite
    }

    .cp-radar span:nth-child(2) {
        animation-delay: .85s
    }

    .cp-radar span:nth-child(3) {
        animation-delay: 1.7s
    }

    @keyframes cpRing {
        0% {
            transform: scale(.4);
            opacity: .9
        }

        100% {
            transform: scale(4.2);
            opacity: 0
        }
    }

    /* ---- centre content (sits above both doors) ---- */
    .cp-center {
        position: absolute;
        inset: 0;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        text-align: center;
        color: #fff;
        padding: 1.5rem;
        opacity: 1;
        transform: scale(1);
        transition: opacity 1.1s cubic-bezier(.4, 0, .2, 1), transform 1.3s cubic-bezier(.4, 0, .2, 1)
    }

    /* the logo, text and bar all fade away together, smoothly */
    #cpIntro.cp-leaving .cp-center {
        opacity: 0;
        transform: scale(1.08)
    }

    .cp-logo {
        position: relative;
        width: 104px;
        height: 104px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        background: radial-gradient(circle at 30% 25%, #1f8a52, #11663a);
        border: 3px solid #a3e635;
        box-shadow: 0 0 0 8px rgba(163, 230, 53, .12), 0 18px 44px rgba(0, 0, 0, .45);
        transform: translate(var(--tx, 0), var(--ty, 0));
        transition: transform .15s ease-out;
        animation: cpDrop .9s cubic-bezier(.2, 1.4, .4, 1) both
    }

    .cp-logo i {
        font-size: 3rem;
        line-height: 1;
        color: #fff;
        animation: cpBob 2.2s ease-in-out 1s infinite
    }

    @keyframes cpDrop {
        0% {
            opacity: 0;
            transform: translateY(-70px) scale(.5)
        }

        100% {
            opacity: 1
        }
    }

    @keyframes cpBob {

        0%,
        100% {
            transform: translateY(0)
        }

        50% {
            transform: translateY(-4px)
        }
    }

    .cp-title {
        margin: 1.4rem 0 .2rem;
        font-size: clamp(1.9rem, 5vw, 3rem);
        font-weight: 800;
        letter-spacing: -.02em;
        animation: cpUp .7s ease .45s both
    }

    .cp-title b {
        color: #a3e635
    }

    .cp-sub {
        margin: 0;
        font-size: clamp(.85rem, 2vw, 1.05rem);
        color: rgba(255, 255, 255, .72);
        animation: cpUp .7s ease .65s both
    }

    @keyframes cpUp {
        0% {
            opacity: 0;
            transform: translateY(16px)
        }

        100% {
            opacity: 1;
            transform: none
        }
    }

    /* ---- progress bar + status ---- */
    .cp-bar {
        width: min(260px, 70vw);
        height: 5px;
        margin-top: 1.7rem;
        border-radius: 99px;
        background: rgba(255, 255, 255, .15);
        overflow: hidden;
        animation: cpUp .6s ease .85s both
    }

    .cp-bar i {
        display: block;
        height: 100%;
        width: 100%;
        border-radius: inherit;
        background: linear-gradient(90deg, #16804a, #a3e635);
        transform: scaleX(0);
        transform-origin: left;
        animation: cpFill 1.6s cubic-bezier(.4, 0, .2, 1) .9s forwards
    }

    @keyframes cpFill {
        to {
            transform: scaleX(1)
        }
    }

    .cp-status {
        margin: .7rem 0 0;
        font-size: .78rem;
        letter-spacing: .06em;
        text-transform: uppercase;
        color: rgba(255, 255, 255, .55);
        animation: cpUp .6s ease .95s both
    }

    .cp-enter {
        margin-top: 1.4rem;
        padding: .6rem 1.6rem;
        border-radius: 999px;
        border: 2px solid #a3e635;
        background: transparent;
        color: #a3e635;
        font-weight: 700;
        font-size: .9rem;
        opacity: 0;
        transform: translateY(8px);
        transition: opacity .4s ease, transform .4s ease, background-color .2s ease, color .2s ease
    }

    .cp-enter.show {
        opacity: 1;
        transform: none
    }

    .cp-enter:hover,
    .cp-enter:focus-visible {
        background: #a3e635;
        color: #14271e;
        outline: none
    }

    .cp-skip {
        position: absolute;
        right: 18px;
        bottom: 16px;
        z-index: 2;
        border: 0;
        background: none;
        color: rgba(255, 255, 255, .6);
        font-size: .8rem;
        padding: .4rem .6rem;
        border-radius: 8px;
        transition: opacity .4s ease
    }

    .cp-skip:hover,
    .cp-skip:focus-visible {
        color: #fff;
        background: rgba(255, 255, 255, .1);
        outline: none
    }

    #cpIntro.cp-leaving .cp-skip {
        opacity: 0
    }

    /* ---- reduced motion: keep it short and simple ---- */
    @media (prefers-reduced-motion: reduce) {

        .cp-door,
        .cp-center {
            transition-duration: .01s
        }

        .cp-radar span,
        .cp-logo,
        .cp-logo i,
        .cp-title,
        .cp-sub,
        .cp-bar,
        .cp-status {
            animation: none !important;
            opacity: 1
        }

        .cp-bar i {
            animation: none;
            transform: scaleX(1)
        }
    }
</style>

<div id="cpIntro" role="dialog" aria-modal="true" aria-label="Welcome to CivicPatrol">
    <div class="cp-door cp-door-l"></div>
    <div class="cp-door cp-door-r"></div>

    <div class="cp-radar" aria-hidden="true"><span></span><span></span><span></span></div>

    <div class="cp-center">
        <div class="cp-logo" id="cpLogo"><i class="bi bi-geo-alt-fill"></i></div>
        <h1 class="cp-title">Civic<b>Patrol</b></h1>
        <p class="cp-sub">Panabo City Hazard &amp; Repair Tracker</p>
        <div class="cp-bar" aria-hidden="true"><i></i></div>
        <p class="cp-status" id="cpStatus" aria-live="polite">Preparing the map...</p>
        <button type="button" class="cp-enter" id="cpEnter">Enter</button>
    </div>

    <button type="button" class="cp-skip" id="cpSkip">Skip intro</button>
</div>

<script>
    (function() {
        var intro = document.getElementById('cpIntro');
        if (!intro) return;

        // Failsafe: never leave the page covered or scroll-locked
        setTimeout(function() {
            document.body.style.overflow = '';
            if (intro && intro.parentNode) intro.remove();
        }, 7000);

        var reduce = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
        var logo = document.getElementById('cpLogo');
        var status = document.getElementById('cpStatus');
        var enter = document.getElementById('cpEnter');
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
            }, reduce ? 0 : 450);

            // Step 3: remove the intro after the doors finish
            later(function() {
                intro.classList.add('cp-done');
                intro.remove();
            }, reduce ? 50 : 2200);
        };

        // Status text changes while the bar fills.
        later(function() {
            status.textContent = 'Loading reports...';
        }, 1100);
        later(function() {
            status.textContent = 'Ready';
            enter.classList.add('show');
        }, 2400);

        // Opens by itself after the animation. Click, Enter, Space or Escape skips the wait.
        later(open, reduce ? 300 : 3000);

        intro.addEventListener('click', open);
        enter.addEventListener('click', function(e) {
            e.stopPropagation();
            open();
        });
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

        enter.focus({
            preventScroll: true
        });
    })();
</script>