---
date: 2026-11-18
tags: [session]
commits: [e006c6f, 66b0566, ce7e9e1, d4f3ff2, c1b06b6, b181cb1, c235bbe]
---

# Public pages redesign (Home, About, Track, FAQ, portal) + map load fix

**Goal:** User found the site confusing and plain; fix first-load bugs and make every public page explain itself.

## Changed
- `components/how-it-works.blade.php` — road: who acts at each stop, "Tracker shows" tag, green fill to current stop, one small drawn screen per stop in a fixed 248px frame (`.s-scene*` in `site.css`).
- `home.blade.php` + `pages/home.css` (new) — green hero, track box as white card, looping phone demo (pin → photo → code); explainer moved under hero; hazard wipe waits for `img.decode()`.
- `about.blade.php` + `pages/about.css` (new) — night hero (`hero.jpg`) with example pins mapped to the photo's cover crop; promises as tabs; agency card pile (drag) with click-to-open details panel.
- `track.blade.php` + `pages/track.css` (rewritten) — search hero, report "ticket", one-line `rNow` sentence, four-stop road. `HomeController::track` JSON adds `barangay` (test asserts it).
- `faq.blade.php` + `pages/faq.css` (rewritten) — working search, topic filters, 17 `<details>` answers grounded in code.
- `portal.blade.php` — drawn previews per role, bold-verb tasks; navbar gains "Track a report"; staff menu names roles + links `/portal`.
- `components/leaflet-css|leaflet-js.blade.php` (new) — Leaflet from jsDelivr → unpkg → cdnjs ([[decisions/ADR-0009-leaflet-cdn-fallback]]).
- `public/images/streets.svg` (new) — street-map linework used behind sections.
- Removed: navbar scroll progress line, dashed line above footer (now a hairline).

## Decisions
- No eyebrow/kicker labels above headings (impeccable craft floor); one primary button per hero.
- Example content in drawn UI is marked "Example pins" / aria-hidden; no invented agency phone numbers.

## Open threads
- Agency descriptions and CDRRMO numbers need user confirmation before defense.
- `streetlight.jpg` (365px) and `cloggeddrainage.jpg` (551px) are blurry when shown ~600px wide.
- Full test suite not run this session (only `TrackReportTest`, `ExampleTest`).

## Gotchas learned
- The "needs a second hover/refresh" bugs were loading races (lazy images, unpkg failing), not animation code.
- Blade `@json([...nested arrays...])` inside an attribute fails to parse; build the array in `@php` and `json_encode` it.
- Motion `animate(el, {transform})` overwrites a CSS anchoring transform; anchor with margins instead.
- Artifact publish refuses local PNGs (Read rule); inline them as data URIs.
- `playwright-cli route` blocks by URL glob; cached responses can make a block look like it failed — use a fresh session.

← [[NOW]]
