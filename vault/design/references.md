---
tags: [design, references]
---

# UI reference library

Our stack is **Blade + Bootstrap 5** (ADR-0003; Tailwind is installed but not used). Most libraries below are React/shadcn —
use them for **patterns, spacing, motion and data-viz ideas**, then rebuild in Blade + Bootstrap.
Never add React to the project.

## Component & pattern sources

| Source | URL | Use it for | Access |
|---|---|---|---|
| bklit UI | https://ui.bklit.com · https://github.com/bklit/bklit-ui | Admin charts (line/area/ring/radar), legends, tooltips → port to Chart.js | Open source (MIT); read repo source directly |
| Watermelon UI | search "Watermelon UI" (Product Hunt / 21st.dev listings) | Buttons, forms, dialogs, dashboard sections | Open; components also on 21st.dev |
| 21st.dev | https://21st.dev | Individual component source incl. bklit & Watermelon | Open, fetchable |
| Designeer | https://designeer.xyz | Directory: inspiration, components, sections, design engineers | Open, fetchable |

## Inspiration galleries

| Source | URL | Use it for | Access |
|---|---|---|---|
| Mobbin | https://mobbin.com | Real mobile flows: onboarding, forms, maps, status tracking | **Login required** — user shares screenshots, or use `playwright-cli` with their session |
| Dribbble | https://dribbble.com | Visual direction, civic/gov dashboards | Blocks most bots — prefer user screenshots |
| Refero | https://refero.design | Searchable real-product UI by pattern | Partly gated |
| Land-book | https://land-book.com | Landing pages (About / home hero) | Open |
| Godly | https://godly.website | High-craft web, motion ideas | Open |
| Page Flows | https://pageflows.com | Recorded user flows | Gated |
| GOV.UK Design System | https://design-system.service.gov.uk | **Most relevant pattern library**: public-service forms, error messages, status, accessibility | Open, fetchable |
| U.S. Web Design System | https://designsystem.digital.gov | Government UI components, accessibility | Open, fetchable |

## How to pull a reference (cheaply)

1. Decide the exact pattern first ("status timeline for a ticket", "photo upload with preview").
2. Fetch **one** page with the web-fetch agent and ask for the specific pattern, not the page.
3. Visual check: `playwright-cli` screenshot of the reference next to ours.
4. Record what you took (1–2 lines + URL) in the session log — not here, unless it's a new source.

## Relevant themes for CivicPatrol
- Public-service clarity over flash: GOV.UK / USWDS patterns for forms and errors.
- Map-first reporting (Leaflet): bottom-sheet on mobile, clear "you are here" pin.
- Status tracking: timeline with dates, before/after photos.
- Admin: dense but scannable tables, queue counts, charts with direct labels.
