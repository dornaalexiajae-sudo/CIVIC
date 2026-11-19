---
updated: 2026-11-18
last-commit: 8bf5304
tags: [now]
---

# NOW

**Focus:** Duplicate reports are handled ([[decisions/ADR-0011-duplicate-report-policy]]) and the admin list is grouped
by day; public pages follow `DESIGN.md` ([[decisions/ADR-0010-street-signage-design-system]]). Next: commit the tech
job-details work, delete leftover CSS, then move staff pages onto the system.

## Next up
- [x] Tech job-details work committed in `61b39d4` (visit day, priority, instructions on the crew job card) — [[sessions/2026-11-18-tech-job-details]].
- [x] Dead CSS deleted (463 lines, `1de4148`) and `layouts/app.blade.php` + `map-glass-overlay` removed (`0c3da05`).
      Proof: computed-style snapshot of 8 pages × 2 widths, 0 differences. Re-run: `sh storage/app/css-audit/run.sh <dir>`.
- [ ] **Staff side onto the system:** admin (`layouts/admin.blade.php`, `resources/css/staff.css`) and tech pages
      (`tech.blade.php`, `tech/*`). Operate mode: consistency, not decoration.
- [ ] Track page: for a merged report, link to the original (`track.blade.php`; reason text already names the code; `duplicate_of_id` is internal, expose only the original's reference).
- [ ] Tech overview "upcoming" and calendar could reuse `TechJob::visitDay()` (`tech/overview.blade.php`, `tech/calendar.blade.php`).
- [ ] **Confirm agency wording** in `about.blade.php` `$agencies`; re-verify CDRRMO (084) 822-1198 / 0930-238-5937. (needs user)
- [ ] **Sharper photos:** `public/images/streetlight.jpg`, `cloggeddrainage.jpg` ≥1200px. (needs user)
- [ ] **Open PRs** (no `gh`): `ui/interaction-layer-and-palette` → `main`, then `ui/page-styles-to-css`. (needs user)
- [ ] Ensure the scheduler runs in deployment (`reports:prune-personal-data`). (needs user)
- [ ] Serve production over HTTPS so phones can install the PWA. (needs user)
- [ ] `.env.example` has uncommitted lines (likely `SMS_QUEUE=false`); agent can't read it. (needs user)

## Blockers / waiting on
- User: commit of the tech work, PRs, photos, agency text, deployment scheduler.

## Context the next session needs
- **Read `DESIGN.md` before any UI work.** Public pages: `<x-page-hero>` (+ `.p-field`, `is-compact`), `.p-main`, `.p-h2`,
  `<x-hotline>`. One yellow button per screen; no eyebrow labels; street motifs only.
- Duplicates: resend from same IP/phone → 409 with existing code; other resident → `duplicate_of_id` flag; Merge = reject.
  Tests that post the same hazard twice must vary `REMOTE_ADDR` (see `UrgentTriageTest`).
- Admin list groups (`Report::streamGroupLabel()`) assume `urgentFirst()` ordering; days are Asia/Manila (app tz is UTC).
- Crew queue order (`TechController::board()`): redo → normal → blocked; within each, urgent → due now → later visit day → oldest.
- Logo: `<x-logo-mark />` and `public/images/logo-mark.svg`. Changing icons → bump `public/sw.js` VERSION.
- Claude Design mirrors: system https://claude.ai/artifact/Gy5qPEdSyhBebxH7xd3ssG (`storage/app/ds-export`),
  logo canvas https://claude.ai/artifact/XcmUNsY931RGJecxzfebPw (`storage/app/logo-canvas`).
- Tests: shared `civicpatrol_test` collides with other sessions. Private run: `php vendor/bin/phpunit -c storage/app/phpunit.mp.xml`
  (DB `civicpatrol_test_mp`). Never export `DB_DATABASE=civicpatrol`.
- Shared working tree: stage only your paths; split mixed files with `git diff -U0 f | sed -n …> p; git apply --cached --unidiff-zero p`.
- Leaflet only via `<x-leaflet-css />` / `<x-leaflet-js />` ([[decisions/ADR-0009-leaflet-cdn-fallback]]).
- Track JSON includes `barangay`; never add reporter name/phone/IP or `duplicate_of_id`.
- Any shell command naming `.env.example` is denied. No `public/hot`: `npm run build` after CSS/JS edits.
- `playwright-cli`: use `-s=<name>`. Admin login email field: placeholder `name@panabocity.gov.ph`; tech form field is `login`.
- Demo logins: `AdminSeeder` (admin@panabocity.gov.ph / admin123), `TechnicianSeeder` (`Patrol#Tech2026`, `/techlogin`), `BarangaySeeder`.

Last sessions: [[sessions/2026-11-18-duplicate-reports]] · [[sessions/2026-11-18-tech-job-details]] · [[sessions/2026-11-18-design-system-and-logo]]
