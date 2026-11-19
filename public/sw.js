/*
 * CivicPatrol service worker.
 *
 * - Pages (HTML) are always fetched from the network so CSRF tokens, statuses and staff
 *   data are never stale or left on a shared phone. Offline, they fall back to /offline.html.
 * - Hashed Vite assets, local images and icons: cache-first.
 * - CDN libraries and fonts: stale-while-revalidate.
 * - Map tiles: cache-first with a size cap, so areas already viewed still render on weak signal.
 * - Only GET is handled, plus one POST: a photo shared to the installed app from the phone's
 *   Share menu (manifest share_target -> /report/share). It is kept in the SHARE cache and the
 *   report page picks it up; it never reaches Laravel. All other POSTs, JSON endpoints and
 *   uploaded photos go straight to the network.
 *
 * Bump VERSION when this file's caching rules change; old caches are deleted on activate.
 */
const VERSION = 'v4'; // v4 (2026-11-19): share a photo to the app
const SHELL = `cp-shell-${VERSION}`;
const ASSETS = `cp-assets-${VERSION}`;
const CDN = `cp-cdn-${VERSION}`;
const TILES = `cp-tiles-${VERSION}`;
const SHARE = 'cp-share'; // read by report.blade.php; not versioned so a share survives an update
const SHARED_PHOTO_KEY = '/shared-photo';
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
    const keep = [SHELL, ASSETS, CDN, TILES, SHARE];
    event.waitUntil(
        caches.keys()
            .then((keys) => Promise.all(keys.filter((k) => k.startsWith('cp-') && !keep.includes(k)).map((k) => caches.delete(k))))
            .then(() => self.clients.claim())
    );
});

self.addEventListener('fetch', (event) => {
    const request = event.request;
    const url = new URL(request.url);

    if (request.method === 'POST' && url.origin === self.location.origin && url.pathname === '/report/share') {
        event.respondWith(receiveSharedPhoto(request));
        return;
    }

    if (request.method !== 'GET') {
        return;
    }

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

/**
 * A photo shared from the phone's gallery or camera: keep the first image on the phone and open
 * the report form, which attaches it (/report?shared=1). Without a usable image the form still
 * opens and asks the resident to choose the photo again.
 */
async function receiveSharedPhoto(request) {
    try {
        const formData = await request.formData();
        const photo = formData.getAll('photo').find((file) => file instanceof File && file.size > 0);
        const cache = await caches.open(SHARE);
        await cache.delete(SHARED_PHOTO_KEY);
        if (photo) {
            await cache.put(SHARED_PHOTO_KEY, new Response(photo, {
                headers: {
                    'Content-Type': photo.type || 'application/octet-stream',
                    'X-File-Name': encodeURIComponent(photo.name || 'shared-photo'),
                },
            }));
        }
    } catch (error) {
        // Fall through: the form shows "choose the photo again" when nothing was kept.
    }
    return Response.redirect('/report?shared=1', 303);
}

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
