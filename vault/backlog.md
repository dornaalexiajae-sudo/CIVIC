---
tags: [backlog]
---

# Backlog

Ideas and later work. Move into [[NOW]] "Next up" when they become the focus.

- Replace the coarse bounding box in `config/panabo.php` with the official city boundary polygon.
- Consolidate on Tailwind; remove Bootstrap CDN once no view depends on it.
- Split mega-views into Blade components; move inline JS into `resources/js/` modules.
- Feature tests: submit report → track → dispatch → proof → verify.
- Real SMS provider wiring + delivery logging (`config/services.php` `sms`).
- Offline-tolerant report form (queue submission when signal is weak).
- Admin trends: use `dataviz` guidance for chart colours/legibility.
- Cloudflare in front of production (Turnstile on the public report form, WAF rate limits).
- Migrate all anime.js motion (`resources/js/motion.js`) to Motion; reuse the hazard-index spring/ease values.
