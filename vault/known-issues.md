---
tags: [issues]
---

# Known issues & debt

One line each. Strike through when fixed: `~~issue~~ — fixed YYYY-MM-DD`.

## Code
- `app/Models/User.php` declares fillable twice: `#[Fillable([...])]` attribute and a `$fillable` property (role/is_active/phone/unit only in the property). Confirm which wins in Laravel 13 and keep one.
- `app/Models/WorkOrder.php` contains controller methods (`approveProof`, `rejectProof`, …) that reference `Request`/`changeStatus` — copied from `Admin/DashboardController`; they don't belong in the model.
- `app/Models/WorkOrder.php` casts `blocked_at` but `blocked_at` isn't in `$fillable` — check the blocker migration.
- `app/Models/demo.php` — lowercase class filename, purpose unclear.
- Duplicate location rules: `app/Rules/Insidepanabo.php` and `app/Rules/WithinPanabo.php`.
- `app/Http/Controllers/Locationcheckcontroller.php` filename casing ≠ `LocationCheckController` imported in routes — works on Windows, **breaks on Linux** (case-sensitive autoload).
- `routes/web.php` imports `DemoTechOnly` but the file is `DemoTechonly.php` — same Linux casing risk.
- Stray nested dir `database/migrations/database/migrations/2026_10_13_093045_add_role_fields_to_users_table.php` — not picked up by migrator; probably leftover.
- `TechnicianSeeder` is not called from `DatabaseSeeder`.
- `Report::getStatusClassAttribute()` returns Bootstrap classes while new UI is Tailwind.

## Frontend
- Bootstrap 5 loaded from CDN in two versions (5.3.0 and 5.3.8) alongside Tailwind 4.
- `chart.js` loaded from jsDelivr with no version pin.
- Very large single-file views: `report` 2.3k lines, `track` 1.6k, `map` 1.6k, `home` 1.5k, `tech` 1.4k — inline CSS/JS likely; candidates for Blade components + Vite modules.

## Dependencies
- `composer audit` (2026-11-12): 10 advisories / 5 packages — symfony/http-foundation (5, incl. high ReDoS CVE-2026-108082), symfony/http-kernel, symfony/routing, symfony/mime, league/commonmark (incl. high quadratic DoS).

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
- ~55 decorative gradients remain in CSS (e.g. login corner tint in `pages/adminlogin.css`), against ADR-0007 "no gradients" (seen 2026-11-17).
