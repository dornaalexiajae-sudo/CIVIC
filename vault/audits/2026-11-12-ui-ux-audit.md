---
date: 2026-11-12
tags: [audit, ui, ux, frontend]
scope: public pages, report wizard, map, admin dashboard, technician dashboard, CSS/JS architecture, motion
---

# UI/UX Audit — 2026-11-12

Related: [[2026-11-12-functionality-audit]] · [[2026-11-12-backend-database-audit]] · [[design/references]]

**How this was checked:** playwright-cli (Edge) at **390px and 1280px** on `/report`, `/track`, `/map`, `/about`, `/faq`, `/portal`, both logins, every admin page and `/tech`. I also ran automatic checks for horizontal scroll, tap targets under 44px, unlabelled inputs, missing alt text and h1 count. **`/` (home) was not reviewed** because it needs a working DB (backend B3). Do it after Phase 0.

**Bottom line:** the visual identity is consistent and works: deep green, lime accent, rounded cards and a clean 3-step report wizard. The technician screen gets the field basics right (big buttons, camera capture). The problems are a **broken shared JS file**, **a production build that crashes six pages**, **no shared layout or CSS system** (about 6,000 lines of per-page inline CSS), and **mobile layouts on the staff side**.

## What's working (keep it)

- The report wizard: clear steps, a "Use my location" button, a map pin with a coordinates readout, labelled fields, a friendly tips sidebar, and required markers.
- One brand palette used everywhere (`--brand-green #16804a`, `--brand-lime`), which looks credible for a government service.
- The technician card: one dominant action (Mark as complete), a clear secondary action (Report blocker), the admin's redo note highlighted, a Google Maps/Waze link, and `capture="environment"` on the proof upload.
- The map legend and the "Reports on the map" list with status badges.
- Every page has a `prefers-reduced-motion` block, and there's no horizontal scroll on the main flows at 390px.

## P0: broken right now

| # | Finding | Where | Fix |
|---|---|---|---|
| U1 | **The shared component script crashes on load.** A piece of `vite.config.js` (`laravel({ input: … })`) is pasted at the top of `components.js`. It throws `laravel is not defined`, so the glass filter pills and drawer open/close in that file never initialise. Affects /report, /track, /map, /about and /faq. | `resources/js/components.js:2-9` | Delete lines 2–9. |
| U2 | **A production build crashes six pages.** They call `@vite([..., 'resources/js/components.js'])`, but `vite.config.js` `input` doesn't list that file. After `npm run build`, /report, /track, /map, /about, /faq and /tech return 500 ("Unable to locate file in Vite manifest"). They only work with `npm run dev` running. | `vite.config.js:9` | Add `resources/js/components.js` to `input` (or import it from `app.js`). |

## P1: design system and architecture

| # | Finding | Detail |
|---|---|---|
| U3 | **There's no shared layout.** Each page is a standalone HTML document with its own `<head>`, CDN links, nav and footer. Inline CSS per page: report 1,233 lines, track 1,149, tech 820, admin login 600, home 590, tech login 563, map 490, about 485. `layouts/app.blade.php` exists, but no page extends it. | Create `layouts/public`, `layouts/staff` and `layouts/auth`. Move shared rules to `resources/css/`. Turn the wizard, map panel and status badge into Blade components. |
| U4 | **Tailwind is installed but switched off.** `@tailwindcss/vite` is configured, but `app.css` never does `@import "tailwindcss"`, so no utility exists. Meanwhile everything uses Bootstrap 5.3.0 from CDN (5.3.8 in `layouts/app`), and Chart.js is loaded unpinned. This contradicts AGENTS.md ("New UI uses Tailwind 4"). | **Decision needed:** either commit to Tailwind (add the import, define tokens with `@theme` from the current `--brand-*` variables, migrate block by block) or officially keep Bootstrap. Running both costs CSS weight on 3G. |
| U5 | **Status words and colours differ per screen.** Map: red = "Pending review", amber = "Under review", blue = "In progress", green = "Resolved". Admin: "Pending review" is amber, plus "Verified" (cyan) and "Dispatched" (blue). `Report::getStatusClassAttribute` returns Bootstrap classes that match neither. | Define one `<x-status-badge>` driven by `Report::STATUSES` (label, colour, icon), and use it on the map, tracker, admin and tech screens. Depends on functionality F5. |
| U6 | **Staff screens break on mobile.** At 390px the admin sidebar becomes a full-height block above the content with no collapse. The Citizen Stream table is cut off at the Location column, so **Status and Action are unreachable**. On `/tech`, the "Assigned work queue" and "Recent submissions" tables are also cut off. Technicians use phones in the field. | Admin: offcanvas or bottom nav below `lg`. Tables: switch to a stacked card list below `md` (the tech job card already shows the pattern). |
| U7 | **The emergency route is buried on mobile.** On `/report` at 390px, the "Immediate danger? Call the hotline" card is the last thing before the footer, about 3,000px down. | Put a compact hotline strip above the form on mobile. Also verify the number (functionality F9). |
| U8 | **Horizontal scroll at 390px** on `/about` (the partner `logo-slider-track` overflows) and `/faq`. | `overflow-x: clip` on the slider wrapper. |

## P2: polish and accessibility

| # | Finding | Where |
|---|---|---|
| U9 | Wizard step labels are cut off at 390px ("Report d…", "Your con…", "Review &…"). Show only the current step's label on mobile, or shorten them ("Details / Contact / Send"). | `/report` stepper |
| U10 | **The map has too many filter controls:** a search box, status radios, barangay and category selects, *and* a quick-filter pill panel. On mobile the pill panel covers about a third of the map. The amber "Unrepaired (4)" label fails contrast on white. The map page has **no `<h1>`**. | `/map` |
| U11 | The tech card shows "Brgy. Brgy. Gredu" (prefix added twice). The resident's description sits in a bordered box that looks like an editable input. Heavy ALL-CAPS headings make it harder to scan outdoors. | `tech.blade.php`, `TechController` seed |
| U12 | The admin sidebar always shows the fallback `admin@civicpatrol.gov` (the demo admin isn't an auth user). "Control Center Admin" is hard-coded. | `components/sidebar.blade.php:52` |
| U13 | Tap targets under 44px per page at 390px: map 30, report 21, track 17, faq 16, portal 16, about 14. These are mostly footer links, pill chips and the Leaflet zoom buttons. Bump the chips and zoom controls to 44px and give the footer links more line height. | auto-check |
| U14 | The FAQ search input has no label. | `faq.blade.php:130` |
| U15 | **Motion:** whole sections use `section-reveal` (hidden until scrolled into view). That's fine with JS, but the content stays invisible without JS, in print, and to some crawlers. Add a `no-js` fallback that shows it. Reduced-motion blocks exist everywhere (good). The 433-line `components/intro.blade.php` animation should be checked for skip and reduced-motion once home renders. | `modern.css`, `components/intro.blade.php` |
| U16 | Page titles mix styles: "HOME \| …", "HAZARD & REPAIR MAP \| …", "Report an Issue \| …". `/track` has the title "Report an Issue". Use `Page — CivicPatrol Panabo`. | all views |
| U17 | Admin performance: the "Incident categories overview" cards show made-up "Active" counts, and the donut chart has no centre total or numbers. Use the `dataviz` skill when the data is real. | `admin/performance.blade.php`, `trends.blade.php` |

## Not yet reviewed

- `/` (home), including the intro animation, live map, tracker result and "Recently solved". It needs a DB.
- Report wizard steps 2 and 3, plus validation and error states (needs a test photo upload run).
- Admin modals (Review, Dispatch, Reject reason, New Incident) and the verification queue at 390px.
- The full `ux-review` laws pass. Run it on the report flow after U1/U2 are fixed.

## Suggested work packages

1. **WP-U1 Unbreak** (U1, U2, U8, U14): about an hour. Do it first.
2. **WP-U2 Layout and tokens** (U3, U4 decision, U16): shared layouts and the CSS token file. Unlocks everything else.
3. **WP-U3 Status system** (U5): after functionality F5.
4. **WP-U4 Staff mobile** (U6, U11, U12): admin nav and responsive tables.
5. **WP-U5 Resident polish** (U7, U9, U10, U13, U15, U17): use the `impeccable` skill; screenshot at 390 and 1280.

Screenshots from this audit (temporary, scratchpad): `C:\Users\MYPC~1\AppData\Local\Temp\claude\962ffa60624afa3f\0ccede01-9205-4b2e-a988-725660e6aca6\scratchpad\shots\`
