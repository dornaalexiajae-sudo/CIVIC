---
date: 2026-11-13
status: accepted
tags: [adr]
---

# ADR-0005 — Motion (motion.dev) for animation and component motion

**Context:** Animation was anime.js 3.2.2 (`resources/js/motion.js`, home/about). The user asked
explicitly to use Motion "for the animations and components". The stack forbids React, so Framer
Motion's React API is out.

**Decision:** Use Motion's vanilla build from CDN —
`https://cdn.jsdelivr.net/npm/motion@11.11.13/dist/motion.js` (global `window.Motion`: `animate`,
`inView`, `stagger`, springs). Always guard `prefers-reduced-motion` and keep content visible without JS.
First use: home hazard index (`resources/views/home.blade.php`).

**Consequences:** anime.js and Motion coexist until `resources/js/motion.js` is migrated (pending user
approval); after migration, drop the anime.js CDN tag. New motion work must not add anime.js code.

**Update 2026-11-17:** `resources/js/motion.js` migrated to Motion (user gave open permission that day); the anime.js CDN tags are removed from `home` and `about`. anime.js is no longer in the project.
