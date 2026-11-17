---
date: 2026-11-12
status: accepted
tags: [adr, stack]
---

# ADR-0003: MySQL, Bootstrap, and DB-backed data for the defense

## Context
The 2026-11-12 audits ([[audits/2026-11-12-backend-database-audit]]) found AGENTS.md saying
SQLite + Tailwind, while the code and PHP install use MySQL (only `pdo_mysql` is loaded) and every
view is Bootstrap 5 (Tailwind's Vite plugin is configured but never imported). The project is
heading to a capstone defense, where the full lifecycle must be demonstrable with real data.

## Decision
1. **Database: MySQL.** Local dev DB `civicpatrol`, test DB `civicpatrol_test` (root, no password,
   127.0.0.1:3306). Tests run against MySQL, not SQLite.
2. **UI framework: Bootstrap 5** (+ Bootstrap Icons). Tailwind is not used for new UI. Shared
   styles move from inline `<style>` blocks into `resources/css/` over time.
3. **Defense data: wired, not session.** Execute [[decisions/ADR-0002-retire-session-demo-layer]]:
   seeded DB data (`DemoSeeder`) drives resident, map, admin and technician screens.
   `php artisan migrate:fresh --seed` = demo-ready.
4. **Hotline:** Panabo CDRRMO (084) 822-1198 / 0930-238-5937; City Engineer's Office (084) 822-2234
   — from the City's official List of Offices PDF
   (panabocity.gov.ph/wp-content/uploads/2026/07/7-LIST-OFFICES.pdf). Re-check before defense.

## Consequences
- AGENTS.md "Stack" and "UI rules" are updated to match.
- `.env` must set `DB_CONNECTION=mysql`, `DB_DATABASE=civicpatrol` (user edits `.env`; agents use
  process env overrides).
