/* CivicPatrol UI components — vanilla JS, no dependencies.
   Load after Bootstrap on every page that uses the components. */
(function () {
    'use strict';

    /* ---------- 1. Theme toggle ---------- */
   function initTheme() {
    var root = document.documentElement;
    var btn = document.getElementById('themeToggle');

    // Resolve saved theme, else follow OS preference
    var saved = null;
    try { saved = localStorage.getItem('cp-theme'); } catch (e) { }
    if (!saved) {
        saved = window.matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'light';
    }

    function apply(theme) {
        root.setAttribute('data-theme', theme);
        var light = theme === 'light';
        try { localStorage.setItem('cp-theme', theme); } catch (e) { }
        if (!btn) return;
        btn.setAttribute('aria-pressed', String(light));
        btn.setAttribute('aria-label', light ? 'Switch to dark mode' : 'Switch to light mode');
        var icon = btn.querySelector('.tt-icon i');
        var label = btn.querySelector('.tt-label');
        if (icon) icon.className = light ? 'bi bi-sun-fill' : 'bi bi-moon-fill';
        if (label) label.textContent = light ? 'Light' : 'Dark';
    }

    apply(saved);   // ← APPLY THE THEME ON PAGE LOAD (this was missing)

    if (btn) {      // ← ATTACH THE CLICK HANDLER (this was missing)
        btn.addEventListener('click', function () {
            apply(root.getAttribute('data-theme') === 'light' ? 'dark' : 'light');
        });
    }
}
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

    /* ---------- 4. Slide-over drawer ---------- */
    var lastFocus = null;
    function cpOpenDrawer() {
        var drawer = document.getElementById('cpDrawer');
        var backdrop = document.getElementById('cpDrawerBackdrop');
        if (!drawer) return;
        lastFocus = document.activeElement;
        drawer.classList.add('open');
        if (backdrop) backdrop.classList.add('open');
        drawer.setAttribute('aria-hidden', 'false');
        document.body.style.overflow = 'hidden';
        var closeBtn = drawer.querySelector('.drawer-close');
        if (closeBtn) closeBtn.focus();
    }
    function cpCloseDrawer() {
        var drawer = document.getElementById('cpDrawer');
        var backdrop = document.getElementById('cpDrawerBackdrop');
        if (!drawer) return;
        drawer.classList.remove('open');
        if (backdrop) backdrop.classList.remove('open');
        drawer.setAttribute('aria-hidden', 'true');
        document.body.style.overflow = '';
        if (lastFocus) lastFocus.focus();
    }
    window.cpOpenDrawer = cpOpenDrawer;
    window.cpCloseDrawer = cpCloseDrawer;

    function initDrawer() {
        var drawer = document.getElementById('cpDrawer');
        if (!drawer) return;
        var backdrop = document.getElementById('cpDrawerBackdrop');
        var closeBtn = drawer.querySelector('.drawer-close');
        if (closeBtn) closeBtn.addEventListener('click', cpCloseDrawer);
        if (backdrop) backdrop.addEventListener('click', cpCloseDrawer);
        document.addEventListener('keydown', function (e) {
            if (e.key === 'Escape' && drawer.classList.contains('open')) cpCloseDrawer();
        });
        // Any element with [data-cp-open-drawer] opens the drawer (ticket cards, map pins)
        document.querySelectorAll('[data-cp-open-drawer]').forEach(function (el) {
            el.addEventListener('click', cpOpenDrawer);
            el.addEventListener('keydown', function (e) {
                if (e.key === 'Enter' || e.key === ' ') { e.preventDefault(); cpOpenDrawer(); }
            });
        });
    }

    document.addEventListener('DOMContentLoaded', function () {
        initTheme();
        initGlassPills();
        initDrawer();
    });
})();