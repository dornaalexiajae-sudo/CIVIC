---
updated: 2026-11-17
last-commit: bee2fc5
tags: [now]
---

# NOW

**Focus:** Defense readiness — design system is settled ([[decisions/ADR-0006-interaction-layer]],
[[decisions/ADR-0007-three-colour-flat-system]]); Wave 3 (SMS, rejection reasons, real stats) is already built and tested; work is committed on `ui/interaction-layer-and-palette`; next is review and merge.

## Next up
- [ ] **Click "Create pull request"** for `ui/interaction-layer-and-palette` (pushed; prefilled form was opened, `gh` not installed). (needs user)
- [ ] **Review + commit branch `ui/page-styles-to-css`** (uncommitted): 9 page `<style>` blocks moved to `resources/css/pages/`. (needs user)
- [ ] **Drop `!important` overrides in `brand.css`** by editing `resources/css/pages/*.css` directly (now possible); re-run the
      computed-style diff (scratch script pattern in [[sessions/2026-11-17-page-styles-to-css]]) to prove no change.
- [ ] **Delete dead code:** `layouts/app.blade.php`, old `.skeleton`/`.map-loading`/`.drawer*`/theme-toggle in `components.css`.
- [ ] **Re-run `composer audit`** and update the 5 packages with advisories (see known-issues). (needs user: dependency change)
- [ ] Re-verify CDRRMO hotline (084) 822-1198 / 0930-238-5937 before defense. (needs user)

## Blockers / waiting on
- User approval to push / merge.
- Mobbin references are login-gated (403) — user to paste screenshots if wanted.

## Context the next session needs
- Agents run artisan with `export DB_CONNECTION=mysql DB_DATABASE=civicpatrol DB_USERNAME=root DB_PASSWORD= SESSION_DRIVER=file CACHE_STORE=file`.
- `pdo_sqlite` is not installed; don't use SQLite anywhere.
- No `public/hot`: run `npm run build` after CSS/JS edits or the browser shows stale assets.
- Interaction states live in `interactions.css`; don't add per-page hover transforms. New slow fetches use
  `window.cpWait(skeletonEl)` + `.ix-skel` blocks (pattern: `track.blade.php` lookup).
- Never put `view-transition-name: cp-topbar|cp-sidebar` on a second element per page (cancels the transition).
- Palette is three colours: never use green for emphasis (`--b-fixed` is status-only); links without colour need an underline.
- Demo logins: `AdminSeeder`, `TechnicianSeeder`, `BarangaySeeder` (barangay desks sign in on `/adminlogin`).
- Staff pages use the `.ov` grid; it must keep `grid-template-columns: minmax(0, 1fr)` or phones scroll sideways.
- Page CSS lives in `resources/css/pages/<page>.css`, loaded by `@vite` where the old `<style>` was (after app.css);
  new page CSS file = add it to `input` in `vite.config.js`. No inline `<style>` blocks remain in views.
- Big views: grep, then read ranges. Full test run takes ~80s.

Last session: [[sessions/2026-11-17-page-styles-to-css]]
