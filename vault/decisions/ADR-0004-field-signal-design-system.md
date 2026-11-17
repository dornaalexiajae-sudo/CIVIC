---
date: 2026-11-13
status: accepted
tags: [adr, design]
---

# ADR-0004: "Field signal" design system

**Context.** The UI looked templated: Inter, lime-on-forest-green, all-caps wordmark, eyebrow pills, scroll fade-ins, a 5-second intro. The user compared three directions side by side (artifact "CivicPatrol Look & Feel") and chose one.

**Decision.**
- **Type:** Archivo (width 112%) for headings; Atkinson Hyperlegible for all text (made for low vision and glare, used outdoors).
- **Colour:** white + asphalt `#111412`; signal yellow `#FFC414` only for the one main action per screen (black text, 2px black border); green `#0F7A43` for the brand mark, links and "fixed". Status colours stay as in `status.css`.
- **Shape:** 8px corners on controls, 12px on panels, 2px control borders, no decorative shadows.
- **Wordmark:** "CivicPatrol" in mixed case, one colour, green tile mark.
- **Motion (restrained):** buttons lift/press, hero enters once, tracker bar fills, map pins fade in. Nothing animates on scroll. Intro screen removed.

**Where it lives.** `resources/css/brand.css` (fonts, tokens, Bootstrap bridge, legacy token remap via `html:root`), loaded by `app.css` and by `layouts/admin`. `site.css` builds public components on those tokens.

**Rejected.** A "City standard" (Public Sans, too plain for the defense); B "Barangay bright" (closest to the old look).

**Next (user-chosen):** duplicate check before sending, confirmation page with the code, opt-in SMS on status change.

**Update 2026-11-13:** anime.js 3.2.2 added (user request) via cdnjs with SRI, used only through `resources/js/motion.js` (headline word rise, count-up of live numbers, map pin drop, mosaic settle, road stop pop). Off under prefers-reduced-motion; content visible without it. Banned by the user: numbered step-card rows, pulsing "live" dots.
