---
date: 2026-11-13
tags: [session, ui, redesign]
---

# Landing + public pages redesign

**What:** Replaced the template-looking home and about with an official-city-service design, then applied the same shared header, footer and buttons to faq, track, report, map, portal and both staff logins. New shared layer `resources/css/site.css` (imported last by app.css); components `how-it-works`, `cta-band`, rewritten `footer`. Home 1,349 → 474 lines, about 759 → 120 (all inline `<style>` and scroll-reveal scripts gone).

**Why:** User found the old look generic ("eyebrow" pills, darkened hero photo, uppercase numbered cards, side-stripe cards, half-empty map row, title-case CTAs).

**References studied (web-fetch, patterns only):**
- fixmystreet.com: location-first report action, 4-step "how to report" whose last step says where it goes, live counts + recent reports with photos.
- gov.uk/report-pothole: one input with a worked example as placeholder; no decoration.
- portal.311.nyc.gov: report / look up / pay as equal top actions; track-by-reference as prominent as reporting.
- oneservice.gov.sg: official-site/scam strip near top.
- davaocity.gov.ph, quezoncity.gov.ph: hotline in header (Davao) vs buried in footer (QC: avoid); news/portal clutter above the action (avoid).
- seeclickfix.com 403; gov.ph placeholder; officialgazette 403.

**Decisions (user-confirmed):** "Live SLA Countdown" claim → "Track by reference code" (no SLA exists in app). Fake "What residents say" quotes parked in `components/resident-reviews.blade.php` (not included); home shows real live counts from `home.map` JSON instead. Photo-verified claim kept (only resolve path is `approveProof`, proof photo required).

**Also removed (unbacked/placeholder):** portal "SLA analytics" + "Quick PIN access", helpdesk `(084) XXX-XXXX`, unverified `support@panabocity.gov.ph` (FAQ button now calls CDRRMO), dead `#` social/privacy links in footer.

**Files:** css/site.css, css/app.css, views/home, about, faq, track (header), report (header), map (title), portal, auth/adminlogin + techlogin (hero copy), components/navbar (label), footer, cta-band, how-it-works, resident-reviews; public/images/cityhall.jpg (101 KB re-encode of herofinal.jpg).

**Verified:** playwright 390 + 1280 on 9 public pages: h1=1, no console errors, no overflow (logins: 2px at 390, source not found). Tests 49/49. Impeccable detector: only Inter "overused-font" left (kept: no new fonts allowed).

**Open threads:** report/track/map bodies still carry large inline `<style>` blocks; login 2px overflow; admin table column widths; real social/privacy URLs needed from the City.
