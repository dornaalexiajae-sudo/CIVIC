/* CivicPatrol UI components — vanilla JS, no dependencies.
   Load after Bootstrap on every page that uses the components. */
(function () {
    'use strict';

    /* ---------- 2. Glass filter pills ---------- */
    function initGlassPills() {
        document.querySelectorAll('.glass-pill').forEach(function (pill) {
            pill.addEventListener('click', function () {
                var group = pill.closest('.glass-card');
                (group ? group : document).querySelectorAll('.glass-pill')
                    .forEach(function (x) { x.classList.remove('active'); });
                pill.classList.add('active');
                // Hook: replace with real map filtering, e.g. window.cpFilterMap(pill.dataset.filter)
                if (typeof window.cpOnFilter === 'function') {
                    window.cpOnFilter(pill.dataset.filter || pill.textContent.trim());
                }
            });
        });
    }

    /* ---------- 3. Map tile loading state ---------- */
    /* Call cpMapLoaded() from Leaflet's tilelayer 'load' event, or
       cpMapLoading(container) to show it manually. */
    function cpMapLoaded() {
        var el = document.getElementById('mapLoading');
        if (el) el.classList.add('done');
    }
    window.cpMapLoaded = cpMapLoaded;

    document.addEventListener('DOMContentLoaded', function () {
        initGlassPills();
    });
})();