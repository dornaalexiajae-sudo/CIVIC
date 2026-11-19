---
date: 2026-11-12
status: accepted
tags: [adr, architecture]
---

# ADR-0002: Retire the session-based demo layer — migrate first, then delete

## Context
Two data paths exist. As of 2026-11-12:
- **DB-backed:** resident side only — `/`, `/report`, `/reports` (POST), `/track/{ref}` (`HomeController`, `ReportController`).
- **Session-only:** `/map` (`DemoMapController`), the entire admin portal (`DemoDashboardController`, `DemoAdminOnly`), the entire technician portal (`TechController` reads `demo_tech*` session keys, `DemoTechOnly`), and both logins (closures in `routes/web.php`).
- The real `Admin/DashboardController` exists but is not routed.

Session stores are isolated from each other (`civic_demo_reports`, `demo_reports`, `demo_admin_reports`, `demo_admin_proofs`, `demo_tech_jobs`), so a resident report never reaches the admin queue and dispatch never reaches a technician. Session data is also per-browser, so multi-device demos are impossible.

## Decision
Replace the demo layer with seeded DB data, in phases, then delete it. Do **not** delete first —
that would leave admin and technicians with no working UI.

1. `DemoSeeder`: port the sample tickets / technicians / work orders from the session seeds into factories + seeder. `migrate:fresh --seed` = demo-ready.
2. Admin: real auth (`EnsureUserHasRole:admin`), route the portal to `Admin/DashboardController`; port any features that exist only in `DemoDashboardController`.
3. Technician: `TechController` reads `WorkOrder` for the logged-in technician (`EnsureUserHasRole:technician`).
4. Map: `/map` uses `MapReportController`.
5. Delete `DemoMapController`, `DemoDashboardController`, `DemoAdminOnly`, `DemoTechonly`, `app/Models/demo.php`, and the session closures/`/demo/*` routes in `routes/web.php`.

Each phase gets a feature test and a `playwright-cli` check before moving on.

## Consequences
- One source of truth; the full lifecycle is demonstrable across devices.
- Demo reset becomes `php artisan migrate:fresh --seed` instead of `/demo/reset`.
- Views that read session-array shapes (`$job['unit']`, etc.) must switch to model attributes — expect view edits in `admin/*`, `tech.blade.php`, `map.blade.php`.
