/*
 * CivicPatrol interaction helpers (ADR-0006). No dependencies; the looks live in
 * resources/css/interactions.css. Loaded by components/navbar, layouts/admin,
 * tech and the two staff login pages.
 *
 *   1. Busy buttons     a form that is really being sent marks its button busy
 *                       and ignores a second press (no double reports).
 *   2. window.cpWait    shows a skeleton only when the wait is long enough to
 *                       notice, and never for a flash.
 *   3. Touch press      makes :active styles fire on iOS Safari.
 */

/* 1. Runs after the page's own submit handlers: if one of them took over the
      submit (fetch/XHR pages call preventDefault), this leaves the form alone. */
document.addEventListener('submit', (event) => {
    const form = event.target;
    if (!(form instanceof HTMLFormElement) || form.hasAttribute('data-no-busy')) return;
    if (event.defaultPrevented) return;
    if (form.dataset.ixSending) {
        event.preventDefault();
        return;
    }
    form.dataset.ixSending = '1';
    const button = event.submitter || form.querySelector('button[type="submit"], button:not([type])');
    if (button) button.setAttribute('aria-busy', 'true');

    // A form that does not leave the page (a download, a new tab, a slow network that gave up) must
    // not stay locked for good: free it after a while so the resident can try again.
    setTimeout(() => {
        delete form.dataset.ixSending;
        if (button) button.removeAttribute('aria-busy');
    }, 20000);
});

/* Coming back with the Back button restores the page as it was: free the form again. */
window.addEventListener('pageshow', (event) => {
    if (!event.persisted) return;
    document.querySelectorAll('form[data-ix-sending]').forEach((form) => delete form.dataset.ixSending);
    document.querySelectorAll('[aria-busy="true"]').forEach((node) => node.removeAttribute('aria-busy'));
});

/**
 * 2. Start waiting on something slow.
 *
 *    const done = window.cpWait(skeletonEl);
 *    const data = await load();
 *    await done();        // hides the skeleton, then show the data
 *
 * The skeleton appears only if the wait passes `delay` ms, and once shown it
 * stays at least `min` ms. Calling done() more than once is safe.
 */
window.cpWait = (skeleton, { delay = 200, min = 400 } = {}) => {
    let shownAt = 0;
    let finished = null;
    const timer = setTimeout(() => {
        skeleton.hidden = false;
        shownAt = performance.now();
    }, delay);

    return () => {
        if (finished) return finished;
        clearTimeout(timer);
        const left = shownAt ? Math.max(0, min - (performance.now() - shownAt)) : 0;
        finished = new Promise((resolve) => {
            setTimeout(() => {
                skeleton.hidden = true;
                resolve();
            }, left);
        });
        return finished;
    };
};

/* 3. iOS Safari only applies :active when a touch listener exists. */
document.addEventListener('touchstart', () => {}, { passive: true });
