/*
 * CivicPatrol service worker.
 *
 * - Pages (HTML) are always fetched from the network so CSRF tokens, statuses and staff
 *   data are never stale or left on a shared phone. Offline, they fall back to /offline.html.
 * - Hashed Vite assets, local images and icons: cache-first.
 * - CDN libraries and fonts: stale-while-revalidate.
 * - Map tiles: cache-first with a size cap, so areas already viewed still render on weak signal.
 * - Only GET is handled. POSTs, JSON endpoints and uploaded photos go straight to the network.
 *
 * Bump VERSION when this file's caching rules change; old caches are deleted on activate.
 */
const VERSION = 'v3'; // v3 (2026-11-19): green theme on offline page
const SHELL = `cp-shell-${VERSION}`;
const ASSETS = `cp-assets-${VERSION}`;
const CDN = `cp-cdn-${VERSION}`;
const TILES = `cp-tiles-${VERSION}`;
const MAX_TILES = 400;
const OFFLINE_URL = '/offline.html';

const PRECACHE = [
    OFFLINE_URL,
    '/icons/icon-192.png',
    '/icons/icon-512.png',
];

const CDN_HOSTS = [
    'cdn.jsdelivr.net',
    'unpkg.com',
    'cdnjs.cloudflare.com',
    'fonts.googleapis.com',
    'fonts.gstatic.com',
];

const TILE_HOSTS = [
    'tile.openstreetmap.org',
    'a.tile.openstreetmap.org',
    'b.tile.openstreetmap.org',
    'c.tile.openstreetmap.org',
    'server.arcgisonline.com',
];

self.addEventListener('install', (event) => {
    event.waitUntil(
        caches.open(SHELL).then((cache) => cache.addAll(PRECACHE)).then(() => self.skipWaiting())
    );
});

self.addEventListener('activate', (event) => {
    const keep = [SHELL, ASSETS, CDN, TILES];
    event.waitUntil(
        caches.keys()
            .then((keys) => Promise.all(keys.filter((k) => k.startsWith('cp-') && !keep.includes(k)).map((k) => caches.delete(k))))
            .then(() => self.clients.claim())
    );
});

self.addEventListener('fetch', (event) => {
    const request = event.request;
    if (request.method !== 'GET') {
        return;
    }

    const url = new URL(request.url);

    if (request.mode === 'navigate') {
        event.respondWith(fetch(request).catch(() => caches.match(OFFLINE_URL)));
        return;
    }

    if (url.origin === self.location.origin) {
        if (url.pathname.startsWith('/build/') || url.pathname.startsWith('/icons/') || url.pathname.startsWith('/images/')) {
            event.respondWith(cacheFirst(request, ASSETS));
        }
        return;
    }

    if (TILE_HOSTS.includes(url.hostname)) {
        event.respondWith(cacheFirst(request, TILES, MAX_TILES));
        return;
    }

    if (CDN_HOSTS.includes(url.hostname)) {
        event.respondWith(staleWhileRevalidate(request, CDN));
    }
});

async function cacheFirst(request, cacheName, maxEntries) {
    const cache = await caches.open(cacheName);
    const cached = await cache.match(request);
    if (cached) {
        return cached;
    }
    const response = await fetch(request);
    if (response.ok || response.type === 'opaque') {
        await cache.put(request, response.clone());
        if (maxEntries) {
            trim(cache, maxEntries);
        }
    }
    return response;
}

async function staleWhileRevalidate(request, cacheName) {
    const cache = await caches.open(cacheName);
    const cached = await cache.match(request);
    const network = fetch(request)
        .then((response) => {
            if (response.ok || response.type === 'opaque') {
                cache.put(request, response.clone());
            }
            return response;
        })
        .catch(() => cached);
    return cached || network;
}

async function trim(cache, maxEntries) {
    const keys = await cache.keys();
    const excess = keys.length - maxEntries;
    for (let i = 0; i < excess; i++) {
        await cache.delete(keys[i]);
    }
}
