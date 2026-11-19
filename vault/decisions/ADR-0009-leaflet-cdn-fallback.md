---
date: 2026-11-18
status: accepted
tags: [adr]
---

# ADR-0009: Load Leaflet from jsDelivr with unpkg and cdnjs fallbacks

## Context
Maps (`/map`, home live map, report picker) loaded Leaflet only from unpkg. On a first visit unpkg
sometimes failed, leaving a blank map and skeleton rows until a refresh. Residents use slow mobile data.

## Decision
`<x-leaflet-css />` and `<x-leaflet-js />` load Leaflet 1.9.4 from jsDelivr first (already used for
Bootstrap and Motion), then unpkg, then cdnjs. All three serve byte-identical files, so the same SRI
hash is kept. The JS fallbacks use `window.L || document.write(...)` so they stay parser-blocking and
every page's inline map code can keep assuming `L` exists. If all fail, `/map` says so, clears its
skeletons and shows "Try again".

## Alternatives rejected
- **Self-host via npm/Vite:** most robust, but adds a dependency (needs approval per AGENTS.md).
- **Async loader + promise:** would need every map page's init code restructured.

## Consequences
- `document.write` is skipped by Chrome only on 2G for cross-origin scripts; acceptable given three sources.
- New map pages must use the two components, not a raw `<script src>`.
