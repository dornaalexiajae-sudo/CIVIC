---
date: 2026-11-12
tags: [audit, functionality, ux-flow]
scope: end-to-end flows for residents, admins, technicians
---

# Functionality Audit — 2026-11-12

Related: [[2026-11-12-backend-database-audit]] · [[2026-11-12-ui-ux-audit]]

**Bottom line:** each piece of the lifecycle exists, but **the pieces are not connected**. A resident can file a report and get a reference code, but cannot track it. It never shows up on the map, and no admin or technician ever sees it. For a civic tool the core promise is "you reported it, we'll show you it got fixed", so this is the first thing to fix.

**How this was checked:** I traced which store each page reads and writes, and clicked through `/report`, `/map`, the admin portal (demo login) and the technician portal (demo login) in a browser at 390px and 1280px. `/` could not render because there's no working DB (backend B3).

## How data flows today (the core problem)

| Step | Page | Writes/reads | Store |
|---|---|---|---|
| Submit | `/report` | POST `/demo/reports` | session `civic_demo_reports` |
| Track | `/` tracker | GET `/home/track/{ref}` | **MySQL** `reports` |
| Map | `/map` | GET `/map/data` | session `demo_reports` |
| Admin queue | `/admin/reports` | DemoDashboardController | session `demo_admin_reports` |
| Tech jobs | `/tech` | TechController | session `demo_tech_jobs` |

There are five separate stores. Data from one never reaches another, and session data exists only in one browser.

## P0: breaks the promise to residents

| # | Finding | Evidence | Fix |
|---|---|---|---|
| F1 | **A resident can't track their own report.** The form saves to the session, but the tracker queries the DB, so the code they were just given returns "not found". | `report.blade.php:1300`, `home.blade.php:992,1342`, table above | ADR-0002: one DB path for submit, track, map, admin and tech. |
| F2 | **After submitting, the resident lands on a blank report form.** The success link goes to `/track?code=…`, but `track.blade.php` is a near-copy of `report.blade.php` (same title, same form) with no tracking logic. The real tracker is a section on `/` that reads `?code=`. | `report.blade.php:2281`, `track.blade.php:8,1204`, `home.blade.php:1442` | Make `/track` a real tracker page (status timeline, photos, rejection reason) or redirect to `/?code=…#tracking-section`. |
| F3 | **Reference codes are inconsistent and guessable.** The demo uses sequential `CVC-2026-001…`, so anyone can step through other people's tickets. The DB controller uses `CVC-yymmdd-XXXXX` and the model uses `CP-XXXXXXXX`. Route `/track/{ref}` only accepts `CVC-dddd-ddd` and points at a method that doesn't exist. Home placeholder text says "CVC-2026-003". | `routes/web.php:182,323`, `ReportController.php:102`, `Report.php:52` | Use one format with a random part (e.g. `CP-` plus 8 characters, as in the model) and accept it on every route and in every placeholder. |
| F4 | **Anyone can change a report's status.** The public map popup has a "next status" button (POST `/map/demo/reports/{id}/status`), and `/demo/advance/{ref}` does the same over GET. Even as a demo, this undermines trust in the "transparent" map. | `map.blade.php:1556-1565`, `routes/web.php:239,282` | Remove these from public pages. Only admins and technicians should change status. |
| F5 | **There's no single status lifecycle.** Docs and `Report::STATUSES` say `pending → in_review → in_progress → resolved / rejected`. The demo admin uses `pending → verified → dispatched → resolved`, and a rejected proof sends the report back to `verified`. The real admin uses `verified`, which isn't in `STATUSES`. The map uses "Pending review / Under review / In progress". Residents, admins and technicians see different words for the same state. | `Report.php:20`, `DemoDashboardController.php:134,163,213`, `Admin/DashboardController.php:48` | Write the state machine down once (ADR). Include who can make each move and what the resident sees for each state. Enforce it in one place, the model or a service. |

## P1: care for users

| # | Finding | Why it matters | Suggested fix |
|---|---|---|---|
| F6 | **Residents are never notified.** `SmsService` is complete but never called. The form asks for a phone number that is never used. | People report and then hear nothing, so trust erodes. Collecting a number you never use is also hard to justify under RA 10173. | Queued SMS on "received", "crew dispatched", "resolved" and "rejected (with reason)". Otherwise stop asking for the phone number. |
| F7 | **Dashboards show made-up numbers.** Performance shows 342 / 28 / 14 / 4.2h when no data is passed. Every Trends chart is hard-coded and includes a "Manmade" category that doesn't exist. | LGU staff will make decisions from fake numbers. | Real queries, or a visible "Sample data" banner until they exist. Show an empty state when the count is 0. |
| F8 | **Technician blockers go nowhere.** A tech can mark a job as blocked (no materials, unsafe, wrong location…), but **no admin screen or controller shows blocked jobs**. | Blocked repairs stay stuck with nobody aware of it. | A "Blocked" filter or queue in admin, with reassign or escalate actions. |
| F9 | **Emergencies are not separated from routine reports.** "Storm, flood, or landslide damage" goes into the same queue as a dim streetlight. There's no urgency field (the `categories.default_priority` column is unused). On mobile, the hotline card is at the very bottom of the report page. | Someone reporting a downed live wire needs the phone number first, not a 3-step form. | Ask "Is anyone in danger right now?" first, and if yes, show the hotline prominently. Add priority to triage. **Also confirm `(084) 628-1234` is the real CDRRMO number; it looks like a placeholder.** |
| F10 | **No duplicate handling.** Ten people reporting the same pothole create ten tickets. A nearby-reports endpoint exists (`/map/demo/summary` with a distance calculation) but the report form doesn't use it. | It floods the admin queue and makes the counts misleading. | On step 1 of the form, show "Already reported nearby? Follow it instead". Let admins merge duplicates. |
| F11 | **Rejected residents aren't told why.** There is a `rejection_reason` column, but the tracker response doesn't include it. | A silent rejection reads as being ignored. | Return a resident-friendly reason (pick from a list plus a note). |
| F12 | **Slow-network uploads.** Phones send up to 10 MB originals, and resizing happens only on the server (and the real path doesn't even do that, see backend B4). Over 3G outdoors this can take minutes or time out. | AGENTS.md says it must work on slow 3G. | Compress in the browser (canvas, about 1600px, JPEG 0.8) before upload. Show upload progress. |
| F13 | **Admin "New Incident" form discards input.** The real controller validates and then throws the data away. The demo stores a placeholder photo. | Staff think a phone-in report was logged when it wasn't. | Decide how a phone-in report gets a location (map pin in the modal), then save it as a normal report with source `admin`. |
| F14 | **Dispatch has no acceptance step or timing.** Work goes to a unit (`technician_id` null). There's no "accepted / on site" step, `scheduled_at` is never set, and there's no SLA clock, even though the footer promises "SLA response times". | You can't measure response time or tell residents an ETA. | Add an "accepted" timestamp and an SLA per category. This feeds the real "avg response time" stat. |

## P2: polish

- The public nav button says "Login", which suggests residents need an account. Rename it "Staff login".
- The footer's "Monitor … SLA response times … from the public dashboard" links to the *staff* portal. There is no public dashboard.
- The footer's Privacy Policy, Terms and LGU Governance links are `href="#"`. A privacy notice is needed, because the form collects name, phone and location.
- The admin and tech login pages show demo passwords and a "reset demo" link. Fine for a defense, but must go before real use.
- The FAQ search box has no label and (as far as I could tell) no behaviour.

## Suggested work packages

1. **WP-F1 Connect the lifecycle** (F1, F3, F4, F5): needs backend WP-B1 to WP-B4 done first. Write the status ADR first.
2. **WP-F2 Resident tracker and notifications** (F2, F6, F11): real `/track` page and queued SMS.
3. **WP-F3 Safety and triage** (F9, F10, F14): emergency first, duplicates, priority and SLA.
4. **WP-F4 Honest dashboards** (F7, F8, F13): real numbers, blocked queue, phone-in reports.
5. **WP-F5 Slow-network submit** (F12).
