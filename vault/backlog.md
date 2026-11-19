---
tags: [backlog]
---

# Backlog

Ideas and later work. Move into [[NOW]] "Next up" when they become the focus.

- Replace the coarse bounding box in `config/panabo.php` with the official city boundary polygon.
- Consolidate on Tailwind; remove Bootstrap CDN once no view depends on it.
- Split mega-views into Blade components; move inline JS into `resources/js/` modules.
- Feature tests: submit report → track → dispatch → proof → verify.
- Real SMS provider wiring + delivery logging (`config/services.php` `sms`).
- Offline-tolerant report form (queue submission when signal is weak).
- Admin trends: use `dataviz` guidance for chart colours/legibility.
- Cloudflare in front of production (Turnstile on the public report form, WAF rate limits).
- Migrate all anime.js motion (`resources/js/motion.js`) to Motion; reuse the hazard-index spring/ease values.
- Overdue alerts: daily command flagging reports stuck in pending / in_review / blocked > N days; "Overdue" tab in the Citizen Stream.
- ~~Duplicate merging: staff link a new report to a nearby open one (150 m check exists) so both residents follow one repair.~~ — done 2026-11-18 (8bf5304, [[decisions/ADR-0011-duplicate-report-policy]])
- Merged duplicates: text every resident on the original (needs a report↔phone table; one phone per report today).
- Track page: when a report was merged, show a button to the original instead of only the rejection text.
- "Still broken?" on resolved reports in the tracker → reopens for City review.
- Per-technician assignment (today jobs go to a unit; `technician_id` is set only on proof submit).
- CSV export of Trends data for City Hall.
- Auto-fill barangay from GPS once a Panabo barangay GeoJSON is available.
- Cast `reports.status` / `work_orders.*status` to the enums after the defense (ADR-0008).
- Real before/after repair photo pair for the road's "City confirms it" screen (replace the drawn "After").
- FAQ: highlight the matched words in search results.
- Track: reuse the home "before/after" drag slider on the ticket's photos.
- Wordmark: make every "CivicPatrol" wordmark follow DESIGN.md (Civic + Patrol in yellow/green) via one component.
