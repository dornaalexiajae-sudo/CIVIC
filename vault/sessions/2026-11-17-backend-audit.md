---
date: 2026-11-17
tags: [session]
commits: [dc57f4c, 9461636, c50bba9, ab4be5e]
---

# Backend audit and fixes (items 1–8), About guarantees, commits pushed

**Goal:** Audit the backend, then fix what it found; make About's "What you can count on" show real features.

## Changed
- `app/Http/Requests/StoreReportRequest.php` — barangay must be in `config/barangays.php` (blank still allowed).
- `app/Services/ReportWorkflow.php` — `reassign()` (cancel blocked WO, open new one, "Crew rescheduled"), `approveProof/rejectProof` moved in.
- Admin + Barangay `DashboardController`, `routes/web.php` — `POST …/reports/{report}/reassign`; Reassign button reuses the dispatch modal (`admin/reports.blade.php`).
- `app/Enums/*` (new), `app/Models/Report.php`, `WorkOrder.php` — enums, `can*()` rules, scopes; literals gone from `app/`.
- `app/Jobs/SendReportStatusSms.php`, `config/services.php` `sms.queue` — opt-in queue with retries.
- `Admin/DashboardController` performance/trends — SQL per-day counts + `AVG(TIMESTAMPDIFF)`; `tests/Feature/AdminStatsTest.php` pins numbers.
- Migration `2026_11_17_142745_…` — `work_orders (unit, status)` index (applied to dev DB).
- Deleted `Models/Barangay.php`, `Models/Category.php`, `LocationCheckController` + `/location/check` route (unreferenced).
- `composer.lock` — laravel/framework 13.31 → 13.42 (CVE-2026-128083); `composer audit` clean.
- `about.blade.php`, `site.css` — `.s-promises` cards → `.s-assure` grouped ledger (9 grounded guarantees, SMS sample).
- Tests: `WorkOrderReassignTest`, more in `SubmitReportTest`, `ReportSmsTest`. 96/96 pass.

## Decisions
- [[decisions/ADR-0008-status-enums-uncast-and-opt-in-sms-queue]].
- Barangay is not auto-filled from GPS: no boundary data in repo.

## Open threads
- PR for `ui/page-styles-to-css` not opened (`gh` missing); base `ui/interaction-layer-and-palette` also unmerged.
- `SMS_QUEUE=false` not added to `.env.example` (agent has no access to that file).
- 30-day contact erase only runs if the scheduler runs in deployment.

## Gotchas learned
- Don't `export DB_DATABASE=civicpatrol` before `php artisan test`; `phpunit.xml` forces `civicpatrol_test` — run it plain.
- `make:enum Enums/X` nests under `app/Enums/Enums/`; pass just `X`.
- Other CIVIC sessions share the default `playwright-cli` browser; use `-s=<name>` for an isolated one.
- Commit dc57f4c holds earlier sessions' uncommitted UI/PWA work, split from this session's by hunk.

← [[NOW]]
