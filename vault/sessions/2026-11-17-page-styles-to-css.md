---
date: 2026-11-17
tags: [session]
commits: []
---

# Page <style> blocks moved into resources/css

**Goal:** Follow the AGENTS UI rule: no page CSS inline in Blade views.

## Changed
- `resources/css/pages/` (new): adminlogin, techlogin, faq, map, portal, report, tech, track, intro (5.2k lines).
- 9 views (`auth/adminlogin`, `auth/techlogin`, `faq`, `map`, `portal`, `report`, `tech`, `track`, `components/intro`):
  each `<style>` block replaced by `@vite(...)` in the same spot, so cascade order is unchanged.
- `vite.config.js` — the 9 files added to `input`.

## How it was verified
- Captured computed styles (≈50 props + ::before/::after) of every element on the 9 affected pages at 1280 and 390px,
  before and after; two baselines matched exactly (no noise).
- Result: 0 differences except one equivalent value on both logins (`radial-gradient(at 100% 0%)` minified to `0`).
- 81/81 tests pass. Branch `ui/page-styles-to-css` (off the PR branch), not committed.

## Open threads
- `brand.css` `!important` overrides still needed; can now be folded into the page files.
- ADR-0007 bans gradients; ~55 decorative gradients remain (e.g. login corner tint). Not touched here.

## Gotchas learned
- `@vite` in a component (`intro`) emits a `<link>` inside `<body>`; harmless, but shifts element-order diffs.

← [[NOW]]
