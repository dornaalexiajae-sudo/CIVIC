---
date: 2026-11-17
status: accepted
tags: [adr, design, motion]
---

# ADR-0006: One interaction layer (press, hover, busy, skeletons, page transitions)

**Context.** 377 hover/transition rules lived in 16 files, so the same button behaved differently per page. Track
and map showed only text while loading. The "doors" page transition was a script that held every link for 300ms
before the browser could start loading. The user asked (2026-11-17) for animated states on everything clickable,
skeleton loaders on slow pages and smooth page changes. Proposal shown first as a Design canvas
("CivicPatrol Motion & UX Proposal").

**Decision.**
- `resources/css/interactions.css` owns interaction states; imported last by `app.css` and loaded by `layouts/admin`.
  `resources/js/interactions.js` (navbar, admin layout, tech, staff logins) holds busy buttons + `window.cpWait()`.
- Budget: press 120ms, hover 160ms, reveal 220ms, nothing over 300ms. Only transform/scale/translate, opacity, colour.
  Hover only under `(hover: hover) and (pointer: fine)`. Movement off under reduced motion.
- Main action = "plate": hard 3px edge, lifts 2px on hover, presses flat. **This amends ADR-0004's "no decorative
  shadows"**: the hard edge is an affordance, soft shadows stay banned.
- Presses on other controls use the `scale`/`translate` properties so they add to legacy per-page `transform`s.
- Skeletons (`.ix-skel`): show after 200ms, stay ≥ 400ms (`cpWait`); page-load skeletons fade in after 250ms
  (`.ix-skel-late`). Only where a real client-side wait exists (track lookup, map list, map details modal).
- Page changes: native cross-document view transitions (`@view-transition { navigation: auto }`), navbar and
  `#adminSidebar` named so they hold still, new page opens from the centre (the doors, kept). The old doors script
  in `components/navbar` now runs only where `CSSViewTransitionRule` is missing (Firefox).
- CSS first, Motion (ADR-0005) only for dynamic/JS-driven animation.

**Sources.** Vercel Web Interface Guidelines (loading delay/min time, label stays on busy buttons, no `transition: all`),
NN/g "Skeleton Screens 101" (thresholds), Chrome cross-document view transitions docs, GOV.UK double-submit guard.

**Consequences.** New pressable components get states for free if they are `button`/`.btn`/`[role=button]`; do not add
per-page hover transforms. A second element with `view-transition-name: cp-topbar|cp-sidebar` on one page would
cancel the transition.
