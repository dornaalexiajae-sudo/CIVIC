---
date: 2026-11-18
tags: [session]
commits: []
---

# Tech job card: visit day, priority, instructions

**Goal:** The crew's My jobs card showed what/where but not when or what the admin asked. `WorkOrder.scheduled_at`
and `remarks` (set at dispatch in `ReportWorkflow`) were never shown to the crew.

## Changed
- `app/Support/TechJob.php` — `visitDay()` → `{label, tone}`: Today / Tomorrow / "Fri, Nov 20" / "Overdue · was Nov 16" / "No day set";
  `modalAttributes()` adds `data-visit`, `data-visit-tone`, `data-remarks`.
- `app/Http/Controllers/TechController.php` — `board()` eager-loads `assigner:id,name`; queue sort puts jobs set for a
  later day after ones due now (overdue/today/no date), inside the existing redo → urgent grouping.
- `resources/views/tech.blade.php` — active card `.tp-facts` (Visit, Priority, Sent by) + `.tp-instructions`; queue rows get a "Visit:" line.
- `resources/views/tech/partials/ticket-modal(.blade|-script.blade).php` — pop-up shows visit fact + instructions.
- `resources/css/staff.css` — `.tp-facts`, `.tp-fact.is-{today,late,none}`, `.tp-instructions`, `.tp-meta.tp-day`.
- `tests/Feature/TechJobDetailsTest.php` — card details, visit-day labels, due-today-before-later ordering.

## Decisions
- Visit day only re-orders inside a group; redo and urgent still win. No ADR (small, reversible).
- Pop-up omits "Sent by" so calendar/overview don't need the `assigner` relation loaded.

## Open threads
- Not committed: auto-mode blocked `git commit`; user to commit or allow. 7 paths listed in NOW.md.
- 30/30 tech-related tests pass; full suite not run this session.

## Gotchas learned
- Tech login field is `login`, not `email`; password `Patrol#Tech2026`.

← [[NOW]]
