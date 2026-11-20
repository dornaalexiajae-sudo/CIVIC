/*
 * CivicPatrol motion layer. Uses Motion (motion.dev) from the CDN build, global `window.Motion`,
 * loaded by the page before this module runs (ADR-0005; migrated from anime.js 2026-11-17).
 *
 * Rules: content is visible without this file; nothing on screen at load is hidden first;
 * everything stops under prefers-reduced-motion. Moments:
 *   1. Hero headline rises in word by word.             [data-split]
 *   2. Live counts count up when real data arrives.     window.cpCount(node, n)
 *   3. Map pins drop in, one after another.             'cp:pins' event
 *   4. Road stops pop as the ticket arrives.            'cp:stop' event
 */
const M = window.Motion;
const reduce = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
const enabled = Boolean(M && typeof M.animate === 'function') && !reduce;
const EASE_OUT = [0.16, 1, 0.3, 1];

/** Plain number setter, used when motion is off. */
const setNumber = (node, n) => {
    node.textContent = Number(n).toLocaleString('en-PH');
};

window.cpCount = (node, n) => {
    if (!enabled || node.dataset.counted) {
        setNumber(node, n);
        return;
    }
    node.dataset.counted = '1';
    M.animate(0, Number(n), {
        duration: 1.4,
        ease: EASE_OUT,
        onUpdate: (value) => setNumber(node, Math.round(value)),
        onComplete: () => setNumber(node, n),
    });
};

if (enabled) {
    document.addEventListener('DOMContentLoaded', splitHeadline);
    document.addEventListener('cp:pins', (event) => dropPins(event.detail));
    document.addEventListener('cp:stop', (event) => popStop(event.detail));
}

/* 1. Headline: each word rises out of its own mask. Screen readers keep the original text. */
function splitHeadline() {
    document.querySelectorAll('[data-split]').forEach((heading) => {
        const text = heading.textContent.trim().replace(/\s+/g, ' ');
        heading.setAttribute('aria-label', text);
        // Words inside a .s-mark span keep their road-paint stroke after the split.
        const parts = [];
        heading.childNodes.forEach((node) => {
            const mark = node.nodeType === 1 && node.classList.contains('s-mark');
            node.textContent.trim().split(/\s+/).filter(Boolean).forEach((word) => {
                parts.push(`<span class="m-word${mark ? ' is-mark' : ''}" aria-hidden="true"><span class="m-word-in">${word}</span></span>`);
            });
        });
        heading.innerHTML = parts.join(' ');
        heading.classList.add('is-split');
        M.animate(
            heading.querySelectorAll('.m-word-in'),
            { transform: ['translateY(105%) rotate(4deg)', 'translateY(0%) rotate(0deg)'] },
            { duration: 0.9, delay: M.stagger(0.07, { startDelay: 0.12 }), ease: EASE_OUT },
        );
    });
}

/* 3. Pins: drop from above and settle with a small spring, staggered across the city. */
function dropPins(container) {
    if (!container) return;
    const pins = container.querySelectorAll('.leaflet-marker-pane .m-pin');
    if (!pins.length) return;
    M.animate(pins, { opacity: [0, 1] }, { duration: 0.25, delay: M.stagger(0.035), ease: 'easeOut' });
    M.animate(
        pins,
        { transform: ['translateY(-28px)', 'translateY(0px)'] },
        { type: 'spring', duration: 0.7, bounce: 0.45, delay: M.stagger(0.035) },
    );
}

/* 4. Road: the stop the ticket reaches pops its icon and status word. */
function popStop(stop) {
    if (!stop) return;
    const icon = stop.querySelector('.s-stop-pin i');
    const tag = stop.querySelector('.s-stop-shows strong');
    if (icon) {
        M.animate(
            icon,
            { transform: ['scale(0.4) rotate(-25deg)', 'scale(1) rotate(0deg)'] },
            { type: 'spring', duration: 0.8, bounce: 0.5 },
        );
    }
    if (tag) {
        M.animate(
            tag,
            { opacity: [0.3, 1], transform: ['translateY(8px)', 'translateY(0px)'] },
            { duration: 0.5, ease: 'easeOut' },
        );
    }
}
