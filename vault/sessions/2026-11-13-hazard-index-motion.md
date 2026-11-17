---
date: 2026-11-13
tags: [session]
commits: []
---

# Hazard index redesign + Motion

**Goal:** Replace the home "What you can report" photo bento (user: "still slop") and adopt Motion for animation.

## Changed
- `resources/views/home.blade.php` — `.s-mosaic` tiles → `.s-hazards` index: ruled list of the 6
  `Report::CATEGORIES` rows (link `/report?category=<key>`) + desktop photo stage. Loads
  `motion@11.11.13` (jsdelivr) and an inline script: clip-path wipe + scale on hover/focus, spring
  x-shift on the active row name, one `inView` entrance (rows y-stagger, stage inset reveal).
  Reduced motion → instant swap.
- `resources/css/site.css` — mosaic block replaced by "Hazard index" block. ≥992px: list + stage;
  below: 64px thumbnail per row, stage hidden.
- Verified with playwright-cli at 1280 and 390 (no horizontal scroll); impeccable detector clean.

## Decisions
- Direction picked by user: "Index + photo stage" over "Signboard rows".
- Motion (motion.dev vanilla) is the animation library going forward → [[decisions/ADR-0005-motion-for-animation]].

## Open threads
- Migrate `resources/js/motion.js` (anime.js, home/about) to Motion — offered, not approved yet.
- Mobbin (`mobbin.com/discover/sites/latest`) returns 403 to fetch; needs user screenshots.

## Gotchas learned
- No `public/hot` → the site serves `public/build`; CSS edits don't show until `npm run build`.
- Old mosaic hover-reveal text overflowed the tile top ("Fallen tree") — gone with the redesign.

← [[NOW]]
