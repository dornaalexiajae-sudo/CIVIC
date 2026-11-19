---
date: 2026-11-12
tags: [audit, backend, database]
scope: app/, routes/, database/, config/, bootstrap/, test setup
---

# Backend & Database Audit — 2026-11-12

Related: [[2026-11-12-functionality-audit]] · [[2026-11-12-ui-ux-audit]] · [[decisions/ADR-0002-retire-session-demo-layer]]

**Bottom line:** the Eloquent ("real") path does not work on a fresh install. Migrations, models and controllers disagree about the schema. On top of that, the admin and technician portals run only on session arrays. Fix the schema first (Phase 0), then carry out ADR-0002.

**How this was checked:** I read the code, migrated a throwaway database (blocked, because `pdo_sqlite` is missing), ran the app locally with process-only env overrides, and ran `php artisan test`.

## P0: blocks a working install

| # | Finding | Where | Fix |
|---|---|---|---|
| B1 | **The `reports` table is missing seven columns the code writes.** Commit `71a895a` replaced the full create migration with a minimal one. `location_details`, `landmark`, `asset_tag`, `photo_path`, `reporter_name`, `reporter_phone` and `submitted_ip` are no longer created anywhere, so a fresh `migrate` produces a table that `ReportController::store` cannot insert into. | `database/migrations/2026_10_11_000000_create_reports_table.php` (compare `git show 71a895a^:database/migrations/2026_10_13_052904_create_reports_table.php`) | Add a **new** migration that adds each column behind a `hasColumn` guard, so it is safe on the existing MySQL DB too. Never edit the old one. |
| B2 | **`report_updates` has two incompatible shapes.** `2026_10_12_222207` creates `user_id, old_status, new_status NOT NULL, note`. `2026_10_13_055932` would create `title, note, status`, but skips because the table already exists. `Report::booted()` writes `title/status`, so on a fresh DB every report creation fails. `Admin/DashboardController` writes `old_status/new_status`. | `app/Models/Report.php:56`, `Admin/DashboardController.php:89,247` | Decide on one shape (suggest `title, note, status, old_status, user_id`) and add a migration that brings the table to it. Update both writers. |
| B3 | **The environment can't run the app or the tests.** The local `.env` points the `sqlite` driver at `my_app_db`, a file that doesn't exist. PHP has only `pdo_mysql` (no `pdo_sqlite`). Sessions use the `database` driver (`config/session.php:21`), so **every page hangs 20–60 s and then returns 500**. `phpunit.xml` uses SQLite `:memory:`, so `php artisan test` fails with "could not find driver". MySQL is listening on 3306, but there's no `my_app_db` database. | `.env` (not read), `phpunit.xml:26`, `D:\php-8.5.9…\php.ini` | **Decision needed: MySQL or SQLite.** AGENTS.md says SQLite. For SQLite: enable `extension=pdo_sqlite` and `sqlite3` in php.ini and set `DB_DATABASE=database/database.sqlite`. Either way, tests need `pdo_sqlite`. |
| B4 | **`ReportController::store` bypasses everything the project built.** It validates inline, so `StoreReportRequest` is unused (hard rule 4). It inserts with `DB::table` (no model events, so no "Report received" timeline row). It stores the photo with `->store()` instead of `PhotoStore::save()` (hard rule 6), which means **EXIF GPS and device data stay in a public photo** and nothing is resized. It also generates its own reference format (`CVC-yymmdd-XXXXX`), while the model generates `CP-XXXXXXXX`. | `app/Http/Controllers/ReportController.php:24-79` | Use `StoreReportRequest`, `Report::create()` and `PhotoStore::save($file, 'reports')`, and keep one reference generator (in the model). |
| B5 | **Code references things that don't exist** (fatal or SQL errors when reached): `Report::UNITS` (DashboardController:39,74; TechnicianSeeder:15), column `admin_notes` (DashboardController:61), `ReportController::track` (route `reports.track`, web.php:321), the `title` and `address` columns (MapReportController:15). `WorkOrder` holds controller methods that use an un-imported `Request` and an undefined `$this->changeStatus`. | as listed | Add `Report::UNITS` (move it from `DemoDashboardController::UNITS`). Remove or fix the others. |
| B6 | **There is no real authentication anywhere.** Admin and technician logins are closures that check plaintext passwords hard-coded in `routes/web.php:378,446`. Error messages print the demo password. `EnsureUserHasRole` and the DB login controllers exist but aren't routed. `AdminSeeder` uses the password `change-me-now`. | `routes/web.php:365-548` | ADR-0002 phases 2–3. Must be done before any public deployment. |

## P1: correctness & hygiene

| # | Finding | Where |
|---|---|---|
| B7 | Filename and class casing differ, which **breaks autoload on Linux**: `Locationcheckcontroller.php` (class `LocationCheckController`), `DemoTechonly.php` (`DemoTechOnly`), `Rules/Insidepanabo.php` (`InsidePanabo`). | `app/Http/…`, `app/Rules/` |
| B8 | `app/Models/demo.php` is a **routes file inside Models**. It's not loaded, and it duplicates the `demo.reports.*` route names. Delete it. | `app/Models/demo.php` |
| B9 | Seeding is incomplete: `TechnicianSeeder` isn't called and would fatal (B5). There's a stray `database/migrations/database/migrations/…`. No factories exist except `UserFactory`, so the demo can't be rebuilt from the DB. | `database/` |
| B10 | `users.role` is created as an `enum('admin','technician','citizen')` and later "converted" to a string with default `'user'`, but **only on MySQL** (`2026_11_06_045021`). On SQLite the enum CHECK constraint stays. `User` declares fillable twice (the `#[Fillable]` attribute and the `$fillable` property). | migrations, `app/Models/User.php:13,33` |
| B11 | **Orphan tables:** `categories` (seeded Pothole/Flooding/Sidewalk, which match none of `Report::CATEGORIES` slugs), `barangays` (empty; `config/barangays.php` is used instead), `report_photos` (unused). `reports.category` is a free string with no FK. | migrations, `CategorySeeder` |
| B12 | `reports.verified_by` has no FK. There are no indexes for dashboard queries (`status, created_at`; `assigned_unit, status`). `work_orders.assigned_by` is required but the demo dispatch has no user. | migrations |
| B13 | **Uploads are half-built:** `ReportAfterPhotoController::store` saves a file but never saves its path (orphan files). `ReportDetailController` works out the after-photo state, then returns `null` and an empty timeline. It also builds URLs with `asset('storage/…')` instead of `PhotoStore::url`. `public/storage` symlink is missing (`php artisan storage:link`), so every photo URL 404s. | `ReportAfterPhotoController.php`, `ReportDetailController.php:51-70` |
| B14 | **State changes over GET with no CSRF:** `/demo/advance/{ref}` and `/demo/reset`. Public POST `/map/demo/reports/{id}/status` changes status without auth. | `routes/web.php:239,265,282` |
| B15 | **External calls run synchronously in the request:** Nominatim reverse-geocode on every submit (4 s timeout, fails open, UA says "student project", no contact email, which Nominatim's usage policy requires). Future SMS sends would block too. Use a queued job or cache. | `ReportController.php:81-100` |
| B16 | The `report-submissions` limiter allows 5 per hour **per IP**. PH mobile carriers use carrier-grade NAT, so a whole barangay can share one IP and legitimate residents would be locked out. Consider ~20 per hour per IP plus a per-phone or per-device limit. | `AppServiceProvider.php:19` |
| B17 | `composer audit`: 10 advisories in 5 packages (symfony/*, league/commonmark, including two high). | see [[known-issues]] |
| B18 | **Tests:** only the example stubs exist, and they can't run here (B3). Not one test covers submit, track, dispatch, proof or verify. | `tests/` |

## P2: worth planning

- **Data Privacy Act (RA 10173):** `submitted_ip`, `reporter_name` and `reporter_phone` have no retention or purge rule. Add a scheduled prune (e.g. clear the IP after 90 days and the contact details once resolved plus 30 days).
- Two duplicate location rules (`InsidePanabo` and `WithinPanabo`) plus inline bounds checks in three controllers. Keep one rule and use it everywhere. `config/panabo.php` `outside_places` (3 names) **overrides** the 38-name default list in `WithinPanabo`.
- The bounding box `7.20–7.42 / 125.55–125.80` also covers parts of Carmen, Sto. Tomas and Davao Gulf water. Replace it with the official boundary polygon (`config/panabo.php` `boundary` is already stubbed). Already in [[backlog]].
- `SmsService` is complete but never called. Wire it through a queued notification ([[2026-11-12-functionality-audit]] F5).
- `public/build` was produced by `npm run build` during this audit (gitignored). `node_modules` is now installed.

## Suggested work packages

1. **WP-B1 Schema repair** (B1, B2, B12, B10): two to three additive migrations plus a `DemoSeeder` and factories. Test: `migrate:fresh --seed` succeeds on both drivers.
2. **WP-B2 Environment** (B3, B13 storage link): pick a DB, fix `.env`, enable `pdo_sqlite`, get `php artisan test` green.
3. **WP-B3 Report write path** (B4, B5, B13): Form Request, model, PhotoStore and one reference format, with a feature test.
4. **WP-B4 Real auth and portals** (B6, B14): ADR-0002 phases 2–4.
5. **WP-B5 Hygiene** (B7, B8, B9, B11, B17, P2 list).
