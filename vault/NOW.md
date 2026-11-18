---
updated: 2026-11-18
last-commit: c235bbe
tags: [now]
---

# NOW

**Focus:** Defense readiness: every public page (Home, About, Map, Track, FAQ, portal) is redesigned and
committed on `ui/page-styles-to-css`; next is a full test run, cleanup, and getting the UI branches merged.

## Next up
- [ ] **Run the full suite in the background** (`php artisan test --compact`, ~5 min). Only `TrackReportTest`
      and `ExampleTest` ran after this session's changes. Check no other phpunit is running first.
- [ ] **Delete dead code:** `.s-progress` and `.s-marquee*` / `.s-assure*` / `.s-sms` rules in `resources/css/site.css`
      (their markup is gone), `layouts/app.blade.php`, `.skeleton`/`.map-loading`/`.drawer*`/theme toggle in `components.css`.
- [ ] **Check the report form and tech pages at 390px and 1280px** with `playwright-cli -s=<name>`:
      `/report` (untouched this session), `/tech`, `/tech/jobs`, `/tech/calendar`, `/tech/history`.
- [ ] **Confirm agency wording** in `resources/views/about.blade.php` (`$agencies`) and re-verify CDRRMO
      (084) 822-1198 / 0930-238-5937. (needs user)
- [ ] **Sharper photos:** replace `public/images/streetlight.jpg` (365px) and `cloggeddrainage.jpg` (551px) with ≥1200px;
      a real before/after repair pair could replace the drawn "After" in the road scene. (needs user)
- [ ] **Open PRs** (no `gh` here): `ui/interaction-layer-and-palette` → `main`, then `ui/page-styles-to-css`. (needs user)
- [ ] Ensure the scheduler runs in deployment (`reports:prune-personal-data` daily; About and FAQ promise the 30-day erase). (needs user)
- [ ] Serve production over HTTPS so phones can install the PWA. (needs user)
- [ ] Drop `!important` overrides in `brand.css` by editing `resources/css/pages/*.css` directly.
- [ ] `.env.example` has +6 uncommitted lines (likely `SMS_QUEUE=false`); agent can't read it. (needs user)

## Blockers / waiting on
- User to open PRs (`gh` not installed) and supply photos / confirm agency text.
- Barangay boundary GeoJSON from user, if barangay should auto-fill from GPS.

## Context the next session needs
- Several CIVIC sessions run at once and commit each other's files. `git status` + `git diff` before committing.
- Leaflet must come from `<x-leaflet-css />` / `<x-leaflet-js />` ([[decisions/ADR-0009-leaflet-cdn-fallback]]).
- Public-page pattern now: green hero (`--b-green-deep`) with faint `public/images/streets.svg` linework, no eyebrow
  labels above headings, one primary button per hero. Page CSS lives in `resources/css/pages/{home,about,track,faq}.css`.
- Drawn faux UI (`.s-pv-*` in `site.css`) is shared by the portal previews and the road's per-stop screens.
- About hero pins use image-percent coords; JS maps the pin layer to the photo's cover crop (object-position 60% 50%).
- Track JSON (`HomeController::track`) now includes `barangay`; never add reporter name/phone/IP.
- FAQ answers are hand-written from code facts (StoreReportRequest, NEARBY_RADIUS_M, PrunePersonalData). Change the code, change the answer.
- Tests: `php artisan test --compact` (phpunit.xml forces `civicpatrol_test`). Never export `DB_DATABASE=civicpatrol`.
  Parallel sessions share `civicpatrol_test`; use a private copy if another run is active.
- Any shell command naming `.env.example` is denied — keep it out of `git diff`/`git add` path lists.
- Status values: `App\Enums\*->value` in PHP; labels from `Report::STATUS_LABELS` ([[decisions/ADR-0008-status-enums-uncast-and-opt-in-sms-queue]]).
- No `public/hot`: run `npm run build` after CSS/JS edits. New page CSS needs a `vite.config.js` `input` entry.
- `playwright-cli`: other sessions share the default browser — use `-s=<name>`.
- Demo logins: `AdminSeeder` (admin@panabocity.gov.ph / admin123), `TechnicianSeeder`, `BarangaySeeder` (`/adminlogin`).

Last session: [[sessions/2026-11-18-public-pages-redesign]]
