---
tags: [issues]
---

# Known issues & debt

One line each. Strike through when fixed: `~~issue~~ — fixed YYYY-MM-DD`.

## Code
- ~~`app/Models/User.php` declares fillable twice: `#[Fillable([...])]` attribute and a `$fillable` property (role/is_active/phone/unit only in the property). Confirm which wins in Laravel 13 and keep one.~~ — gone (verified 2026-11-17)
- ~~`app/Models/WorkOrder.php` contains controller methods (`approveProof`, `rejectProof`, …) that reference `Request`/`changeStatus` — copied from `Admin/DashboardController`; they don't belong in the model.~~ — gone (verified 2026-11-17)
- ~~`app/Models/WorkOrder.php` casts `blocked_at` but `blocked_at` isn't in `$fillable` — check the blocker migration.~~ — gone (verified 2026-11-17)
- ~~`app/Models/demo.php` — lowercase class filename, purpose unclear.~~ — gone (verified 2026-11-17)
- ~~Duplicate location rules: `app/Rules/Insidepanabo.php` and `app/Rules/WithinPanabo.php`.~~ — gone (verified 2026-11-17)
- ~~`app/Http/Controllers/Locationcheckcontroller.php` filename casing ≠ `LocationCheckController` imported in routes — works on Windows, **breaks on Linux** (case-sensitive autoload).~~ — fixed 2026-11-17 (controller and route deleted)
- ~~`routes/web.php` imports `DemoTechOnly` but the file is `DemoTechonly.php` — same Linux casing risk.~~ — gone (verified 2026-11-17)
- ~~Stray nested dir `database/migrations/database/migrations/2026_10_13_093045_add_role_fields_to_users_table.php` — not picked up by migrator; probably leftover.~~ — gone (verified 2026-11-17)
- ~~`TechnicianSeeder` is not called from `DatabaseSeeder`.~~ — gone (verified 2026-11-17)
- ~~`Report::getStatusClassAttribute()` returns Bootstrap classes while new UI is Tailwind.~~ — gone (verified 2026-11-17)

## Frontend
- Bootstrap 5 loaded from CDN in two versions (5.3.0 and 5.3.8) alongside Tailwind 4.
- `chart.js` loaded from jsDelivr with no version pin.
- ~~Very large single-file views: `report` 2.3k lines, `track` 1.6k, `map` 1.6k, `home` 1.5k, `tech` 1.4k — inline CSS/JS likely; candidates for Blade components + Vite modules.~~ — CSS moved out 2026-11-17 (dc57f4c); inline JS remains

## Dependencies
- ~~`composer audit` (2026-11-12): 10 advisories / 5 packages — symfony/http-foundation (5, incl. high ReDoS CVE-2026-108082), symfony/http-kernel, symfony/routing, symfony/mime, league/commonmark (incl. high quadratic DoS).~~ — fixed 2026-11-17 (laravel/framework 13.42; `composer audit` clean)

## Backend (2026-11-17)
- Resident reports with no barangay ("Not sure / skip") reach only the City admin, never a barangay portal; auto-fill needs a barangay boundary file.
- `SendReportStatusSms` retry can double-send if the provider accepted but the response was lost (only with `SMS_QUEUE=true`).
- Design detector flags the 4px stripe `.s-band::after` (`resources/css/site.css`) as a side-tab accent.

## Tests
- ~~Only `ExampleTest` stubs~~ (stale as of 2026-11-17: 81 tests exist).
- ~~`UrgentTriageTest::test_citizen_stream_lists_urgent_reports_first...` fails: expects "Urgent open: 1" on admin performance; view renders "1 urgent" (seen 2026-11-17, pre-existing).~~ (fixed 2026-11-17: assertion now matches the view, "1 urgent")
- ~~Home loads both anime.js and Motion CDN scripts until `resources/js/motion.js` is migrated (ADR-0005, 2026-11-13).~~ (fixed 2026-11-17: `motion.js` migrated, anime.js tag removed)

## UI (2026-11-17)
- ~~`/track`: help column sits on a black strip — `brand.css` `html .sidebar` (meant for the staff sidebar) also hits `<aside class="sidebar">` in `track.blade.php`.~~ (fixed 2026-11-17: rule scoped to `#adminSidebar`)
- `resources/views/layouts/app.blade.php` is unused legacy (placeholder content, Bootstrap 5.3.8, broken stylesheet link).
Dead CSS in `components.css`: `.skeleton`, `.map-loading`, `.drawer*`, theme toggle (old lime/dark theme); superseded by `.ix-skel` / `.s-map-load`.
- Legacy per-page hover transforms/glows (`.btn-green`, `.submit-btn`, `.interactive-card` in `modern.css` and page `<style>` blocks) are overridden by `interactions.css`, not removed.
- ~~Off-palette leftovers hard-coded in page `<style>` blocks (ADR-0007): green icon tile + green field glow in `auth/adminlogin` / `auth/techlogin`, `.tp` green-tinted inks and the "Active job" pill in `staff.css`/`tech.blade.php`, faint green page backgrounds (`#f1f5f1`, `#f4f7f4`), `--cal-today` in `staff.css`, green scrollbar thumb in `modern.css`.~~ (fixed 2026-11-17: 657 literals rewritten to the palette; status greens kept)
- Brand overrides in `brand.css` lean on `!important` and `html` prefixes to beat page `<style>` blocks; they can go once those blocks move into `resources/css/`.
- Dev DB had no barangay accounts (seeded before `BarangaySeeder` existed); ran `db:seed --class=BarangaySeeder` on 2026-11-17. A fresh `migrate:fresh --seed` includes them.
- Code comments and docblocks still say "Citizen Stream", "Verification Queue", "New Incident"; the UI now says Reports, Check repairs, Log a report (2026-11-18).
- `.ov-table tr.is-blocked` red edge uses `box-shadow` on a `<tr>`, which some browsers don't paint (2026-11-18).
- Full PHPUnit run took ~287s on 2026-11-18 (was 75–120s); cause unknown, possibly the new tech tests or a loaded machine.
- Dead CSS after the 2026-11-18 redesign: `.s-progress`, `.s-marquee*`, `.s-assure*`, `.s-sms`, `.s-page-head-split` (About) in `site.css`; markup removed.
- `public/images/streetlight.jpg` (365×240) and `cloggeddrainage.jpg` (551×362) upscale and look blurry on the home hazard stage (2026-11-18).
- Leaflet fallback uses `document.write`; Chrome skips it only on 2G for cross-origin scripts (ADR-0009, 2026-11-18).
- About agency descriptions are general knowledge, not confirmed with the agencies (2026-11-18).
- Leftover CSS from markup replaced on 2026-11-18: old progress/emergency/hotline rules in `pages/report.css`; `.section-light`, `.section-dark-accent`, `.btn-green`, `.js-reveal` rules in `pages/map.css`.
- Staff pages (admin, tech) still use the pre-DESIGN.md look apart from the logo (2026-11-18).
- Shared test DB `civicpatrol_test` breaks when two sessions run tests at once; workaround `storage/app/phpunit.mp.xml` (2026-11-18).
- Resend check matches on IP; PH carrier CGNAT can make two strangers look like one resident (ADR-0011, 2026-11-18).
- Haversine distance is copied in `MapController` and `DuplicateReportFinder`; fold into one helper when either is touched (2026-11-18).
- Dev DB: `CP-EW4183AP` hand-flagged as duplicate of `CP-VLMKXQJA` for the demo; `migrate:fresh --seed` clears it (2026-11-18).
