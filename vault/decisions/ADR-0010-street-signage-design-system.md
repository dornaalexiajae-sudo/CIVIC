---
date: 2026-11-18
status: accepted
tags: [adr]
---

# ADR-0010: "Street Signage" design system, written in DESIGN.md

## Context
Public pages were redesigned one at a time and drifted: five hero styles, five headline scales, five emergency-number
designs, duplicated CSS per page. The user asked for one system and chose its parts.

## Decision
- **Palette (user's choice):** Panabo Green #0b5134 (base), Signal Yellow #ffc414 (the one highlight), Asphalt #111412.
  Yellow marks one action per screen; never two yellow buttons side by side.
- **Feel (user's choice):** "Street Signage": bold, plain, legible in sunlight; decoration only from street marks.
- **Motion (user's choice):** one purposeful moment per page, plus 140–250ms feedback; off under reduced motion.
- **Type:** Archivo 800 at 112% width for headlines, Atkinson Hyperlegible for reading. No eyebrow labels.
- **Shells:** photo hero for Home/About; `<x-page-hero>` task hero for Track, FAQ, Report, Map (`is-compact` for Map).
- **Logo:** B "Pin on the road" (`<x-logo-mark>`, `public/images/logo-mark.svg`).
- `DESIGN.md` in the repo is the source of truth; the Claude Design system artifact mirrors it.

## Alternatives rejected
- Green + Yellow only (no asphalt brand role), Green + safety orange (clashes with the yellow "Crew working" status).
- "Calm City Hall" and "Field Crew Kit" feels; minimal and expressive motion levels.
- Logo A (shield with road) and C (CP diamond, unreadable at 16px).

## Consequences
- New public pages start from `<x-page-hero>`, `.p-*` classes and `<x-hotline>`, not page-specific copies.
- Changing a token means editing `brand.css` and `DESIGN.md`, then the Claude Design system.
