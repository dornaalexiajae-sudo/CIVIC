---
updated: 2026-11-17
last-commit: ab4be5e
tags: [now]
---

# NOW

**Focus:** Defense readiness — backend audit items 1–8 are fixed, tested and pushed on `ui/page-styles-to-css`;
next is getting the two UI branches reviewed/merged, then the staff report-history feature.

## Next up
- [ ] **Open PRs** (no `gh` here): `ui/interaction-layer-and-palette` → `main`, then
      https://github.com/mikkei-chester/CIVIC/pull/new/ui/page-styles-to-css (stacked on it, 4 commits). (needs user)
- [x] **Staff report history** — built 2026-11-18 (uncommitted): `admin/report-history.blade.php`,
      `GET admin|barangay/reports/{report}`, reference code in the stream links to it; `ReportHistoryTest`.
- [ ] **Drop `!important` overrides in `brand.css`** by editing `resources/css/pages/*.css` directly; prove no change
      with the computed-style diff from [[sessions/2026-11-17-page-styles-to-css]].
- [ ] **Delete dead code:** `layouts/app.blade.php` (unused), `.skeleton`/`.map-loading`/`.drawer*`/theme toggle in `components.css`.
- [ ] Add `SMS_QUEUE=false` to `.env.example`. (needs user — agent can't read that file)
- [ ] Ensure the scheduler runs in deployment (`reports:prune-personal-data` daily; About promises 30-day erase). (needs user)
- [ ] Re-verify CDRRMO hotline (084) 822-1198 / 0930-238-5937 before defense. (needs user)
- [ ] Later: overdue-report alerts, duplicate merging, "still broken?" reopen, per-technician assignment (see [[backlog]]).

## Blockers / waiting on
- User to click "Create pull request" (`gh` not installed).
- Barangay boundary GeoJSON from user, if barangay should auto-fill from GPS.

## Context the next session needs
- Run tests plainly: `php artisan test --compact` (phpunit.xml forces `civicpatrol_test`). Never export
  `DB_DATABASE=civicpatrol` for tests. For other artisan commands the dev DB is the default connection.
- Parallel CIVIC sessions share `civicpatrol_test`; concurrent runs drop each other's tables ("migrations doesn't
  exist"). Workaround: create `civicpatrol_test_<id>`, copy `phpunit.xml` with that name, `vendor/bin/phpunit -c`, then drop both.
- `pdo_sqlite` is not installed; stats queries use MySQL functions (`DATE()`, `TIMESTAMPDIFF`).
- Status values: use `App\Enums\*->value` in PHP; columns stay strings ([[decisions/ADR-0008-status-enums-uncast-and-opt-in-sms-queue]]).
  Workflow checks go through `Report::can*()` / `WorkOrder::isBlocked()`; queries through model scopes.
- `work_orders.status` can now be `cancelled` (reassigned blocked job); every crew/stat query excludes it.
- SMS: default sends after response; `SMS_QUEUE=true` needs `php artisan queue:work`.
- No `public/hot`: run `npm run build` after CSS/JS edits.
- Page CSS lives in `resources/css/pages/<page>.css`, loaded by `@vite` where the old `<style>` was; new file → add to `vite.config.js` `input`.
- Interaction states live in `interactions.css`; slow fetches use `window.cpWait(skeletonEl)` + `.ix-skel`.
- Never put `view-transition-name: cp-topbar|cp-sidebar` on a second element per page.
- Palette is three colours; green is status-only; uncoloured links need an underline.
- Flat pass (2026-11-18, [[sessions/2026-11-18-flat-pass]]): radii are `--b-radius` 4px / `--b-radius-lg` 6px only; no soft
  shadows or decorative gradients. Status = fill, not hue (`status.css`: Received paper+ink edge, Verified ink,
  Crew working signal, Fixed green); use `--st-*-pin` + `--st-*-on`, and give paper/yellow fills an ink edge.
- Staff pages use the `.ov` grid with `minmax(0, 1fr)` or phones scroll sideways.
- Demo logins: `AdminSeeder` (admin@panabocity.gov.ph), `TechnicianSeeder`, `BarangaySeeder` (barangay desks use `/adminlogin`).
- `playwright-cli`: other CIVIC sessions share the default browser — use `-s=<name>`.
- Big views: grep, then read ranges. Full test run ~75s.

Last session: [[sessions/2026-11-17-backend-audit]]
