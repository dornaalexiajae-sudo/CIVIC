---
date: 2026-11-18
status: accepted
tags: [adr]
---

# ADR-0011 — Duplicate report policy

## Context
Residents could send the same hazard repeatedly and each send opened a new ticket. A second
report from a *different* resident is useful signal (confirms the hazard), so it should not be blocked.

## Decision
1. **Same resident resend → refuse (409).** Match: same `submitted_ip` OR same phone (last 10 digits),
   same category, within 50 m, open, created in the last 24 h. Response carries the existing reference;
   the form links to Track. No row, no photo saved.
2. **Other resident, same spot → save and flag.** `duplicate_of_id` points to the nearest open original
   (same category, ≤150 m, never another duplicate).
3. **Merge = reject** with a resident-visible reason naming the original's code. No new status; the link
   is kept so the original shows "Reported by N residents". "Not a duplicate" clears the link.

## Consequences
- PH carriers put many phones behind one IP (CGNAT): two strangers on one carrier can be treated as the same
  resident. Accepted; they are pointed to the existing ticket rather than shown an error.
- Merged residents don't get SMS for the original (one phone per report).
- `Report::STATUSES` unchanged; public JSON never exposes `duplicate_of_id`.

Code: `app/Services/DuplicateReportFinder.php`, `ReportController::store()`, `ReportWorkflow::mergeDuplicate()`.
