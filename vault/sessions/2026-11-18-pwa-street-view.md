---
date: 2026-11-18
tags: [session]
commits: [dc57f4c, 9c22533]
---

# PWA shell, Street View links, report-history follow-ups

**Goal:** Add a no-key Street View link to maps and make the site an installable PWA; then polish the
staff report-history page (built by a parallel session, f229c01).

## Changed
- `public/manifest.webmanifest`, `public/icons/*` (GD-drawn shield-check, yellow on ink), `public/offline.html`
- `public/sw.js` — navigations network-only → `/offline.html`; `/build`, `/icons`, `/images` cache-first;
  CDN stale-while-revalidate; OSM/Esri tiles cache-first capped at 400; GET only
- `components/pwa-head.blade.php` — manifest/icons/SW registration; included in every `<head>` (11 pages + 2 layouts)
- `components/street-view-link.blade.php` — `map_action=pano&viewpoint=lat,lng` link
- Street View in: map + home popups, admin review modal, tech job panel + modal (`mqStreetViewLink`), report-history summary
- `staff.css` `.tp-actions` → `2fr repeat(3,1fr)`; on phones last button spans full width
- `admin/report-history.blade.php` — blocked job shows `badge st-blocked` (was "Assigned"); Location row
- `tests/Feature/ReportHistoryTest.php` — blocked badge + Street View assertions
- All of the above landed via other sessions' commits (dc57f4c, 9c22533), not separate branches.

## Decisions
- Street View = link-out (option A): no API key, billing or new dependency. Embed only if staff ask.
- Hand-written SW instead of `vite-plugin-pwa` (no new dependency). HTML never cached (CSRF + shared phones).

## Open threads
- Offline report queueing (IndexedDB + resend) — deferred until after defense; see [[backlog]].
- PWA install needs HTTPS in production. (needs user)

## Gotchas learned
- Several CIVIC sessions edit the same files and commit each other's work; check `git status` before committing.
- Concurrent `php artisan test` runs wipe `civicpatrol_test`; check for a running phpunit process first.
- Playwright may report `ERR_ABORTED` once on SW-handled redirects; retry before blaming `sw.js`.

← [[NOW]]
