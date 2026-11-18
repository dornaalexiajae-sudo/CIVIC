---
date: 2026-11-18
tags: [session]
commits: [e2c810f, 1e87c51, c6f862d, 3bfb925]
---

# Design system, Report + Map on it, new logo

**Goal:** Public pages felt out of sync (About stylish, rest not). Unify them on one written-down system.

## Changed
- `DESIGN.md` (new, repo root) — the system: Green + Signal Yellow + Asphalt, "Street Signage", Archivo + Atkinson,
  one motion moment per page, two page shells (photo hero / task hero), components, logo.
- `components/page-hero.blade.php`, `components/hotline.blade.php` (new) — `.p-hero`, `.p-field`, `.p-main`, `.p-h2`,
  `.p-hotline` in `site.css`; `.p-hero.is-compact` for Map. Track (pixel-identical) and FAQ moved onto them.
- `report.blade.php` — task hero with the 3-step indicator as a road; steps scroll to `.form-card`; `<x-hotline>`.
- `map.blade.php` — compact task hero holding search + status pills + barangay; green wash body; system chips;
  legacy section-reveal script removed.
- `components/logo-mark.blade.php` (new) + `public/images/logo-mark.svg`, `public/favicon.svg|ico`, `public/icons/*`
  — logo B "Pin on the road" everywhere the shield was; `public/sw.js` VERSION v2.
- Claude Design: system https://claude.ai/artifact/Gy5qPEdSyhBebxH7xd3ssG, logo canvas
  https://claude.ai/artifact/XcmUNsY931RGJecxzfebPw.

## Decisions
- User chose palette/feel/motion in this session; recorded in [[decisions/ADR-0010-street-signage-design-system]].
- Logo B chosen ("your call"); A shield and C diamond rejected (C unreadable at 16px).

## Open threads
- Staff side (admin, tech) still on the older look except the logo.
- Leftover CSS from replaced markup (Track/FAQ/Report/Map/About) not yet removed.

## Gotchas learned
- Artifact publish refuses files in the scratchpad (Read rule); stage them in git-ignored `storage/app/<folder>`.
- `playwright-cli` can't load `file://` pages; serve a temp file from `public/` and delete it.
- A parallel session edits `report.blade.php`, tech files and controllers: stage only own paths, check `git diff --numstat`.
- Shared `civicpatrol_test` collides with other sessions: use `civicpatrol_test_mp` via `storage/app/phpunit.mp.xml`.

← [[NOW]]
