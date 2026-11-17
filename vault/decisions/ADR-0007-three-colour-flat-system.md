---
date: 2026-11-17
status: accepted
tags: [adr, design]
---

# ADR-0007: Three colours, one type pair, flat hard-edge surfaces

**Context.** After the interaction layer (ADR-0006) the user asked to fix the palette at 2–3 colours (no gradients,
one colour that highlights), the font, the interactive states and the surface style ("which morphism"). Options were
shown on the Design canvas (board 4) and chosen by the user on 2026-11-17.

**Decision (user-chosen, all four).**
- **Colour:** Asphalt `#111412` + Paper `#FFFFFF`, **Signal `#FFC414` as the only highlight**. No gradients.
  Green is retired as a brand colour (links, logo tile, focus ring, icons are ink or signal). The one green left is
  `--b-fixed` = the "Fixed" status. Status colours (`status.css`) are a separate fixed set and do not count.
  Neutral greys (`--b-paper-2`, `--b-line`, `--b-ink-2/3`) are tints of the two base colours.
- **Type:** Archivo (112% width) headings + Atkinson Hyperlegible text — unchanged from ADR-0004.
  Rejected: Atkinson Hyperlegible Next only; Archivo only (0/O, 1/I ambiguity in codes).
- **Surface style:** flat, hard edge (light neo-brutalism): solid fills, ink borders, 8/12px corners, one hard
  edge under the main button. No blur, no soft shadows. Rejected: glassmorphism, soft UI.
- **States:** the eight in ADR-0006 as built (rest, hover lift, press flat, focus ring, selected, busy, disabled, error).

**How it is applied.** `resources/css/brand.css`: `--b-green*` now alias ink / paper-2 so old uses follow;
legacy remap (`--brand-green`, `--green`, `--map-green`, `--cp-green`) points at ink; focus ring ink (signal on
asphalt); Bootstrap `.shadow*` utilities and card shadows off; modals/dropdowns/login card get a 2px ink border;
`backdrop-filter` off on navbar, `.cp-qf`, `.glass-card`, `.map-loading`. `staff.css` `--ov-green` → ink.

**Consequences.** Never use green for emphasis; use ink weight or signal. A link without colour needs an underline.
Hard-coded greens and soft shadows still sit in page `<style>` blocks (see known-issues) and should be removed
when those pages are touched.
