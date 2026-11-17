---
updated: 2026-11-18
last-commit: 9c22533
tags: [now]
---

# NOW

**Focus:** Defense readiness: report history, overdue flags, PWA and Street View are committed on
`ui/page-styles-to-css`; next is getting the UI branches reviewed/merged and clearing CSS debt.

## Next up
- [ ] **Open PRs** (no `gh` here): `ui/interaction-layer-and-palette` → `main`, then
      https://github.com/mikkei-chester/CIVIC/pull/new/ui/page-styles-to-css (stacked on it). (needs user)
- [ ] **Drop `!important` overrides in `brand.css`** by editing `resources/css/pages/*.css` directly; prove no change
      with the computed-style diff from [[sessions/2026-11-17-page-styles-to-css]]. Check no other session is mid-CSS-sweep first.
- [ ] **Delete dead code:** `layouts/app.blade.php` (unused), `.skeleton`/`.map-loading`/`.drawer*`/theme toggle in `components.css`.
- [ ] Add `SMS_QUEUE=false` to `.env.example`. (needs user — agent can't read that file)
- [ ] Ensure the scheduler runs in deployment (`reports:prune-personal-data` daily; About promises 30-day erase). (needs user)
- [ ] Serve production over HTTPS so phones can install the PWA. (needs user)
- [ ] Re-verify CDRRMO hotline (084) 822-1198 / 0930-238-5937 before defense. (needs user)
- [ ] Later: offline report queueing (IndexedDB), duplicate merging, "still broken?" reopen, per-technician assignment (see [[backlog]]).

## Blockers / waiting on
- User to click "Create pull request" (`gh` not installed).
- Barangay boundary GeoJSON from user, if barangay should auto-fill from GPS.

## Context the next session needs
- Several CIVIC sessions run at once and commit each other's files. `git status` + `git diff` before committing;
  uncommitted view edits in the tree right now (sidebar, admin pages, tech) belong to another session.
- Tests: `php artisan test --compact` (phpunit.xml forces `civicpatrol_test`). Never export `DB_DATABASE=civicpatrol`.
- Parallel sessions share `civicpatrol_test`; concurrent runs drop each other's tables ("migrations doesn't exist").
  Check for a running phpunit process first, or use a private `civicpatrol_test_<id>` + copied `phpunit.xml`.
- `pdo_sqlite` is not installed; stats queries use MySQL functions (`DATE()`, `TIMESTAMPDIFF`).
- Status values: use `App\Enums\*->value` in PHP; columns stay strings ([[decisions/ADR-0008-status-enums-uncast-and-opt-in-sms-queue]]).
  Workflow checks go through `Report::can*()` / `WorkOrder::isBlocked()`; queries through model scopes.
- `work_orders.status` can be `cancelled` (reassigned blocked job); every crew/stat query excludes it.
- SMS: default sends after response; `SMS_QUEUE=true` needs `php artisan queue:work`.
- PWA: `public/sw.js` never caches HTML (CSRF, shared phones). Bump `VERSION` in it when caching rules change.
  Every `<head>` includes `<x-pwa-head />`; new standalone pages must too.
- Street View: use `<x-street-view-link :lat :lng />` (no API key); JS popups build the same `map_action=pano` URL.
- No `public/hot`: run `npm run build` after CSS/JS edits.
- Page CSS lives in `resources/css/pages/<page>.css`; new file → add to `vite.config.js` `input`.
- Interaction states live in `interactions.css`; slow fetches use `window.cpWait(skeletonEl)` + `.ix-skel`.
- Never put `view-transition-name: cp-topbar|cp-sidebar` on a second element per page.
- Palette is three colours; green is status-only; uncoloured links need an underline.
- Flat pass ([[sessions/2026-11-18-flat-pass]]): radii `--b-radius` 4px / `--b-radius-lg` 6px only; no soft shadows or
  decorative gradients. Status = fill (`status.css`); use `--st-*-pin` + `--st-*-on`; paper/yellow fills get an ink edge.
- Staff pages use the `.ov` grid with `minmax(0, 1fr)` or phones scroll sideways.
- Demo logins: `AdminSeeder` (admin@panabocity.gov.ph / admin123), `TechnicianSeeder` (field `login`),
  `BarangaySeeder` (barangay desks use `/adminlogin`).
- `playwright-cli`: other CIVIC sessions share the default browser — use `-s=<name>`.
- Big views: grep, then read ranges. Full test run ~75–120s.

Last session: [[sessions/2026-11-18-pwa-street-view]]
