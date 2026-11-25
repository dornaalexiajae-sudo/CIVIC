# AGENTS.md — CivicPatrol

Shared rules for every coding agent (Claude Code, Codex, Cursor, subagents). Claude-specific
workflow lives in `CLAUDE.md`. Session memory lives in `vault/` (see `vault/NOW.md`).

## What this project is

**CivicPatrol** — a civic hazard reporting and repair-tracking system for **Panabo City,
Davao del Norte, Philippines**. Residents report hazards on a map; LGU staff triage and
dispatch; field technicians fix and upload proof; admins verify and close.

Lifecycle (source of truth: `app/Models/Report.php`, `app/Models/WorkOrder.php`):

```
Resident report ──► pending ──► in_review ──► in_progress ──► resolved
   (photo, GPS,                     │            │ WorkOrder: tech assigned,
    barangay)                       ▼            │ proof photo → review_status
                                rejected         └─ submitted → approved | rejected
```

- Reference codes: `CP-XXXXXXXX`, generated only by the `Report` model.
- Roles: **resident** (no account, tracks by reference), **admin**, **technician**.
- Locations must fall inside Panabo (`app/Rules/InsidePanabo.php`,
  `app/Services/PanaboLocationChecker.php`, `config/panabo.php`, `config/barangays.php`).
- SMS notifications via `app/Services/SmsService.php` (PH numbers, `639XXXXXXXXX`).

### One data path (MySQL via Eloquent)

The session-array demo layer was removed (ADR-0002, 2026-11-12). Everything is DB-backed:

| Area | Where |
|---|---|
| Resident | `ReportController`, `HomeController` (tracker JSON), `MapController`, `ReportDetailController` |
| Admin (`auth` + `role:admin`) | `Admin/DashboardController`, `Auth/AdminLoginController`, Form Requests in `app/Http/Requests/Admin` |
| Technician (`auth` + `role:technician`) | `TechController`, `Auth/TechLoginController` |

Demo data comes from `DemoSeeder`: `php artisan migrate:fresh --seed` resets it.
Every status change writes a `ReportUpdate` with resident fields (`title`, `note`, `status`)
and audit fields (`user_id`, `old_status`, `new_status`).

## Stack (do not add to it without asking)

- PHP 8.5, Laravel 13, MySQL (dev DB `civicpatrol`, test DB `civicpatrol_test`), Blade views. No Livewire, no Inertia, no React/Vue.
- Vite 8 + **Bootstrap 5 + Bootstrap Icons** (CDN). Tailwind is installed but not used (ADR-0003).
- Leaflet 1.9.4 (maps), Chart.js (admin charts), Motion 11.11.13 (motion.dev, global `window.Motion`; `resources/js/motion.js`) via CDN.
- Tests: PHPUnit 12. Formatting: Laravel Pint.

## Hard rules

1. **Grounded only.** Never invent routes, columns, config keys or statuses — grep for them.
   If something does not exist, say so instead of assuming.
2. **Smallest correct change.** Do not refactor, rename, or reformat code outside the task.
   Do not run `pint` on whole files you are not otherwise changing.
3. **Migrations are append-only.** Never edit a migration that may have run; add a new one.
4. **Validation lives in Form Requests** (`app/Http/Requests`) for new endpoints. Every
   public POST keeps a `throttle` middleware.
5. **Residents are anonymous.** Never expose `reporter_phone`, `reporter_name` or
   `submitted_ip` in public JSON/map/track responses.
6. **Uploads go through `App\Support\PhotoStore`** — never write file paths by hand.
7. **Secrets:** never read, print or commit `.env`. Use `.env.example` for new keys.
8. **Geo:** coordinates are `latitude`/`longitude` floats; reject anything outside Panabo.
9. **Commit/push only when asked.** Branch first if on `main`.

## UI rules

- UI uses **Bootstrap 5** components/utilities plus shared tokens in `resources/css/` (ADR-0003). Do not
  add Tailwind. Prefer moving page `<style>` rules into `resources/css/` when you touch them.
- Mobile-first: residents report from phones outdoors. Tap targets ≥ 44px, readable in
  sunlight (strong contrast), works on slow 3G, no layout shift on photo upload.
- Copy is plain English, short, friendly; Filipino-English audience. Status labels must
  match `Report::STATUSES`.
- Accessibility: labelled inputs, visible focus, `prefers-reduced-motion` respected.
- External design references (bklit, Watermelon UI, etc.) are React — **port the pattern
  into Blade + Bootstrap**, never add React.

## Token-efficiency protocol (read this twice)

The prompt cache is cheap; re-reading files is not. Follow these every time:

1. **Search before read.** `grep`/Glob for the symbol, then read only the line range you
   need (`offset`/`limit`). Several views exceed 1,400 lines (`report.blade.php` 2.3k,
   `track`, `map`, `home`, `tech`) — never read them whole.
2. **Never re-read what is already in context** — including a file you just edited.
   Trust the edit result.
3. **Don't open** `vendor/`, `node_modules/`, `public/build/`, `storage/`, `composer.lock`,
   `package-lock.json`. For framework questions use Laravel Boost's docs search tool
   instead of browsing `vendor/`.
4. **Batch independent calls** in one turn (parallel reads/greps).
5. **Start from `vault/NOW.md`**, not from a repo-wide survey. Read other vault notes only
   when NOW.md links to them for the task at hand.
6. **Subagents only when asked** or when a search would sweep many files and you only
   need the conclusion. Give them exact paths and a precise question; they start cold.
7. **Keep answers short.** Report what changed and what's next; no restating the diff.
8. **Write it down once.** Anything the next session needs goes in the vault (via `/wrap`),
   not re-discovered next time.

## Commands

```sh
composer install && npm install       # deps
php artisan migrate:fresh --seed      # MySQL DB + admin, technicians, demo reports
npm run start                         # clears public/hot, builds assets, artisan serve (works on phones)
npm run start:live                    # artisan serve + vite dev server (computer only; writes public/hot)
php artisan test                      # PHPUnit
vendor/bin/pint --dirty               # format only changed PHP files
php artisan optimize:clear            # after route/config edits
playwright-cli open http://127.0.0.1:8000   # visual check
```
