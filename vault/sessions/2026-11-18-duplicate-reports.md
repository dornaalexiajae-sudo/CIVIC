---
date: 2026-11-18
tags: [session]
commits: [6f17e67, 8bf5304]
---

# Duplicate reports and date groups

**Goal:** Stop the same hazard creating new tickets; make the admin report list easier to scan.

## Changed
- `app/Services/DuplicateReportFinder.php` (new): `findFromSameReporter()` (same IP or phone tail, same category, ≤50 m, open, ≤24 h) and `findPossibleOriginal()` (open, same category, ≤150 m `MapController::NEARBY_RADIUS_M`, never another duplicate).
- `ReportController::store()`: resend → 409 `{message, reference, track_url, duplicate}`; other resident → saved with `duplicate_of_id`.
- `resources/views/report.blade.php`: 409 shows message + "Track CP-…" button (44px).
- Migration `2026_11_18_135316_add_duplicate_of_id_to_reports_table` (nullable FK, nullOnDelete). `Report::duplicateOf()`, `duplicates()`, `isPossibleDuplicate()`, `streamGroupLabel()`.
- `ReportWorkflow::mergeDuplicate()` (reuses `reject()`, reason names the original) / `dismissDuplicate()`.
- Routes `admin.reports.merge|not-duplicate` and `barangay.reports.merge|not-duplicate` (barangay uses `ensureInBarangay`).
- `admin/reports.blade.php`: Urgent / Today / Yesterday / Last 7 days / Older group rows; "Possible duplicate of" note; "Reported by N residents"; merge panel in review modal. Styles in `staff.css` (`.ov-group-row`, `.ov-dup-*`).
- Tests: `SubmitReportTest` (+5), `ReportStreamGroupsTest`, `DuplicateReportsTest` (9); `UrgentTriageTest` second post now from another IP.

## Decisions
- [[decisions/ADR-0011-duplicate-report-policy]]: block same-reporter resends, flag other residents, merge = reject with pointer.
- Day groups use Asia/Manila (app timezone is UTC).

## Open threads
- Merged resident's SMS doesn't follow the original (one phone per report).
- Dev DB: `CP-EW4183AP` flagged as duplicate of `CP-VLMKXQJA` for the demo.

## Gotchas learned
- Factory `created_at` given a Manila Carbon is stored as wall-clock, not converted; pass `->utc()` in tests.
- Default `playwright-cli` session is shared with other agents; admin login field placeholder is `name@panabocity.gov.ph`.
- The submit button already locked during send; double-submit was never the cause.

← [[NOW]]
