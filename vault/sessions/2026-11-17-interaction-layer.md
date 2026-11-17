---
date: 2026-11-17
tags: [session]
commits: []
---

# Interaction layer, skeletons, page transitions

**Goal:** Animated states on everything clickable, skeletons on slow pages, smooth page changes; proposal first
(Design canvas), then a before/after artifact.

## Changed
- `resources/css/interactions.css` (new) — press/hover/busy states, "plate" main button, lane-paint nav underline,
  row signal bar, `.ix-skel` skeletons, cross-document view transitions. Imported last in `app.css`; in `vite.config.js`.
- `resources/js/interactions.js` (new) — busy buttons + double-submit guard, `window.cpWait()`, iOS touch press.
  Loaded by `components/navbar`, `layouts/admin`, `tech`, `auth/adminlogin`, `auth/techlogin`.
- `resources/views/track.blade.php` — result skeleton, busy button, single error path, `?code=` lookup on DOMContentLoaded.
- `resources/views/map.blade.php` — skeleton rows in `#reportList`, `#dmSkel` in the details modal.
- `resources/views/components/navbar.blade.php` — doors script only when `CSSViewTransitionRule` is missing.
- `resources/views/layouts/admin.blade.php` — inline `<style>` moved to `resources/css/staff.css` ("Staff layout shell").
- `resources/css/brand.css` — button lift/press removed (now in interactions.css).
- `components.css`, `modern.css`, `tech.blade.php`, `map.blade.php` — 7 `transition: all` replaced with named properties.
- Round 2: `brand.css` (three-colour tokens, flat rules, `#adminSidebar` scoping), `site.css`, `staff.css` (`--ov-green` → ink),
  `resources/js/motion.js` (anime.js → Motion), `home`/`about` script tags, `tests/Feature/UrgentTriageTest.php`, `AGENTS.md` stack line.
- Round 3: palette rewrite across 16 CSS/Blade files (status greens kept via `.text-fixed`), Bootstrap primary → ink,
  `.ov` grid column bound (phone overflow on staff pages), flat `.stat-card`, sidebar entrance removed, barangay checked.

## Decisions
- [[decisions/ADR-0006-interaction-layer]] (amends ADR-0004: hard-edge plate allowed; soft shadows still banned).
- [[decisions/ADR-0007-three-colour-flat-system]] — user chose Asphalt/Paper/Signal, Archivo + Atkinson, flat hard edge, states as built.

## Open threads
- All 20 pages checked at 390px (no sideways scroll) and 1280px. Artifacts: proposal 1Sab1tdHX9uaA7skfwBGHu, comparison F1eyLCT6khTB9N8Se2J9iZ.

## Gotchas learned
- Artifact publish needs the long path `C:\Users\my pc\...`, not the `MYPC~1` short form.
- `php artisan test`: 81/81 pass after aligning the stale `UrgentTriageTest` assertion.
- Demo logins come from `AdminSeeder` / `TechnicianSeeder`; tech login field is `name="login"`.

← [[NOW]]
