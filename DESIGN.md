---
name: CivicPatrol
description: Panabo City's hazard reporting and repair tracker, designed like the city's own street signage.
colors:
  panabo-green: "#0b5134"
  panabo-green-deep: "#0a3f29"
  panabo-green-hover: "#083d27"
  green-tint: "#e2efe6"
  green-wash: "#ecf4ee"
  signal-yellow: "#ffc414"
  signal-yellow-hover: "#ffb300"
  asphalt: "#111412"
  ink-2: "#3b403c"
  ink-3: "#5c625d"
  paper: "#ffffff"
  paper-2: "#f1f2ee"
  line: "#d9dcd5"
  fixed-green: "#0f7a43"
  danger: "#b42318"
typography:
  hero:
    fontFamily: "Archivo, Arial Narrow, system-ui, sans-serif"
    fontSize: "clamp(2.1rem, 1.3rem + 3vw, 3.6rem)"
    fontWeight: 800
    lineHeight: 1.02
    letterSpacing: "-0.03em"
  section:
    fontFamily: "Archivo, Arial Narrow, system-ui, sans-serif"
    fontSize: "clamp(1.3rem, 1.1rem + .8vw, 1.7rem)"
    fontWeight: 800
    lineHeight: 1.15
    letterSpacing: "-0.02em"
  title:
    fontFamily: "Archivo, Arial Narrow, system-ui, sans-serif"
    fontSize: "1.125rem"
    fontWeight: 700
    lineHeight: 1.3
  body:
    fontFamily: "Atkinson Hyperlegible, system-ui, sans-serif"
    fontSize: "1rem"
    fontWeight: 400
    lineHeight: 1.6
  lead:
    fontFamily: "Atkinson Hyperlegible, system-ui, sans-serif"
    fontSize: "1.05rem"
    fontWeight: 400
    lineHeight: 1.55
  label:
    fontFamily: "Atkinson Hyperlegible, system-ui, sans-serif"
    fontSize: "0.78rem"
    fontWeight: 700
    letterSpacing: "0.06em"
rounded:
  sm: "4px"
  md: "6px"
  pill: "999px"
spacing:
  tap: "44px"
  gutter: "16px"
  section: "clamp(3.5rem, 7vw, 6rem)"
components:
  button-primary:
    backgroundColor: "{colors.signal-yellow}"
    textColor: "{colors.asphalt}"
    rounded: "{rounded.sm}"
    padding: ".7rem 1.35rem"
    height: "48px"
  button-primary-hover:
    backgroundColor: "{colors.signal-yellow-hover}"
  button-dark:
    backgroundColor: "{colors.panabo-green}"
    textColor: "{colors.paper}"
    rounded: "{rounded.sm}"
    height: "48px"
  hero-field:
    backgroundColor: "{colors.paper}"
    textColor: "{colors.asphalt}"
    rounded: "{rounded.md}"
    height: "60px"
  status-received:
    backgroundColor: "{colors.paper}"
    textColor: "{colors.asphalt}"
    rounded: "{rounded.sm}"
  status-verified:
    backgroundColor: "{colors.asphalt}"
    textColor: "{colors.paper}"
    rounded: "{rounded.sm}"
  status-crew:
    backgroundColor: "{colors.signal-yellow}"
    textColor: "{colors.asphalt}"
    rounded: "{rounded.sm}"
  status-fixed:
    backgroundColor: "{colors.fixed-green}"
    textColor: "{colors.paper}"
    rounded: "{rounded.sm}"
  hotline:
    backgroundColor: "{colors.asphalt}"
    textColor: "{colors.signal-yellow}"
    rounded: "{rounded.md}"
---

# Design System: CivicPatrol

## Overview

**Creative North Star: "Street Signage"**

CivicPatrol should read like the city's own road signs and lane markings: bold, plain and legible at a glance,
outdoors, on a phone, in full sun. Residents arrive with one job (report a hazard, or find out what happened to one),
often on slow mobile data, so every page leads with that job and says it in short, friendly Filipino-English.

The visual language is borrowed from the street itself: deep green like a city sign, road-sign yellow for "act here",
asphalt for text and dark bands, dashed lane lines, map pins and a road that fills as a report moves. Surfaces are
flat and ruled rather than layered. Decoration is allowed only when it comes from the street (linework, pins, lanes)
and never competes with the task.

**Key Characteristics:**
- Green, yellow, asphalt. Nothing else is a brand colour.
- Condensed, heavy headlines (Archivo at 112% width); highly legible body (Atkinson Hyperlegible).
- One primary action per screen, always yellow.
- Status is a filled tag with fixed colours, identical everywhere.
- One purposeful motion moment per page; everything respects reduced motion.

## Colors

Three brand colours with fixed jobs; neutrals carry everything else.

### Primary
- **Panabo Green** (#0b5134): hero bands (deep: #0a3f29), section accents, links, icons, done steps, focus rings.
  Wash (#ecf4ee) and tint (#e2efe6) are its light surfaces.

### Secondary
- **Asphalt** (#111412): all text (as ink), dark bands, the emergency block, the footer.

### Tertiary (the highlight)
- **Signal Yellow** (#ffc414): the one thing to press or notice. Primary buttons, the current stop on the road,
  the highlighted headline word on dark bands, hotline numbers on asphalt. Hover #ffb300. Text on yellow is asphalt.

### Neutral
- **Ink 2 / Ink 3** (#3b403c / #5c625d): body copy and secondary text. Ink 3 is the floor for small text contrast.
- **Paper / Paper 2** (#ffffff / #f1f2ee): cards and quiet fills.
- **Line** (#d9dcd5): dividers and card borders.

### Status (semantic, not brand)
- Received: white, asphalt outline. Verified by City: asphalt. Crew working on it: yellow. Fixed: #0f7a43 (lighter than
  Panabo Green so "Fixed" still reads as a status). Not accepted: paper 2. Labels always come from `Report::STATUS_LABELS`.
- Danger (#b42318) is for errors and emergency icons on white only; on green or asphalt use yellow.

### Named Rules
**The One Highlight Rule.** Yellow marks the single most important action or state on a screen. Two yellow buttons
side by side means one of them is wrong: demote it to a text link or a secondary button.

## Typography

**Display Font:** Archivo, width 112% (fallback Arial Narrow, system-ui)
**Body Font:** Atkinson Hyperlegible (fallback system-ui)

**Character:** a condensed, heavy sign-painter headline over a typeface designed for low-vision legibility.

### Hierarchy
- **Hero** (800, clamp(2.1rem → 3.6rem), 1.02, -0.03em): one per page, in the hero. Photo heroes may go to 4.4rem.
- **Section** (800, clamp(1.3rem → 1.7rem), 1.15, -0.02em): `.p-h2`, often with a green icon.
- **Title** (700, 1.125rem, 1.3): card and step titles (`.s-h3`).
- **Lead** (400, 1.05–1.2rem, 1.55): one paragraph under a hero headline, max 52ch.
- **Body** (400, 1rem, 1.6): max 65–70ch.
- **Label** (700, 0.78rem, 0.06em, uppercase): small field labels and role tags only. Never above a headline.

### Named Rules
**The No Eyebrow Rule.** No small uppercase label sits above a heading. The heading says it.

## Layout

Bootstrap containers (max 1320px) with a 16px phone gutter. Public pages follow one of two shells:
- **Photo hero** (Persuade: Home, About): a real Panabo photograph with the headline on the dark or green side.
- **Task hero** (Operate/Read: Track, FAQ, Report, Map): `<x-page-hero>`, a green band with faint street linework,
  headline, lead and the page's one tool in a white bar (`.p-field`). The body below is `.p-main` on green wash.

Mobile first: tap targets ≥ 44px, one column under 768px, nothing scrolls sideways. Section rhythm
`clamp(3.5rem, 7vw, 6rem)`. More space above a heading than below it.

## Elevation & Depth

Flat by default. Cards are white on wash, separated by colour and a 1px line, not by shadow. Shadows are reserved for
things that float over something else (the hero field, ticket, map popups, drawn phone and dashboard previews) and
always carry an offset and a soft blur, e.g. `0 22px 48px -26px rgba(0,0,0,.7)`.

**The Flat Street Rule.** If it sits on the page, it is flat. Only what floats above the page casts a shadow.

## Shapes

Small, sign-like corners: 4px on buttons and tags, 6px on cards and fields, pills (999px) only for filter chips and
counts. Recurring silhouettes: the map pin (teardrop), the dashed lane line, the road with round stops, the ticket
with perforated notches.

## Components

### Buttons
- **Primary:** yellow, asphalt text, 2px border, 4px radius, min 48px (56px large). Hover darkens to #ffb300 and lifts
  1px on pointer devices; press scales to .97.
- **Dark:** Panabo Green with white text, for the secondary action on light surfaces.
- **Text link:** the default secondary action next to a primary button (`.ab-hero-link`, `.s-link`): bold, underlined.

### Chips
- Filter chips are pills: white with a 1px line; selected is solid green with a yellow icon. Counts sit in a small tint pill.

### Cards / Containers
- White, 6px radius, no shadow on wash backgrounds. Padding 1.1–1.75rem. The report ticket adds a dashed tear line.

### Inputs / Fields
- **Hero field** (`.p-field`): one white bar holding icon, input and optional yellow button; 3px yellow focus ring.
  Codes use `.is-code` (bold, tracked, uppercase, tabular numbers).
- Form fields: 2px asphalt outline when focused; errors in danger red with the fix in words.

### Navigation
- Asphalt top bar; links in white at 600; the current page is yellow with a dashed underline (a lane line).
  "Report a hazard" is the one yellow button in the bar.

### Signature: The Road
Four round stops on a road (Received → Verified by City → Crew working on it → Fixed). Done stops are green, the
current stop is yellow with a soft ring, upcoming stops are white. The road fills green up to the current stop.
Used on About (`<x-how-it-works>`) and on the Track ticket. Home shows results instead: "Fixed by the City", a before/after slider of recent verified repairs.

### Logo: Pin on the road
A Panabo Green map pin holding a Signal Yellow disc with an asphalt check, standing on an asphalt road with yellow
lane dashes: pin the hazard, get it fixed.
- **Full mark** (`public/images/logo-mark.svg`): app icons (`public/icons/*`), splash, print, large uses.
- **Small mark** (`<x-logo-mark />`, `public/favicon.svg`, `favicon.ico`): pin only with a white edge so the green
  reads on asphalt. Navbar, footer, staff sidebar, sign-in pages, the browser tab. Use it at 48px and below.
- Wordmark: "Civic" + "Patrol" in Archivo 800 at 112% width (asphalt + green on light, white + yellow on dark).
- Don't put the mark on a yellow tile, recolour the pin, or rotate it. App icons are re-rendered from the SVGs;
  bump `VERSION` in `public/sw.js` when they change (icons are cached first).

### Emergency block
`<x-hotline>`: asphalt card, yellow icon disc, the CDRRMO landline and mobile in yellow as 44px tap targets.

## Motion

**One moment per page.** Each page gets a single purposeful animation; everything else is feedback.
- Home: the phone makes a report on a loop (pin, photo, Send pressed, the code ticket feeds up and prints), paused off screen; on phones it sits over the City Hall photo.
- Home headline: the yellow word flips through the hazards residents report (hazard, pothole, fallen tree…), on its own line so it never reflows.
- About: pins drop onto the streets; one status steps through the lifecycle.
- About road: the ticket drives to the current stop as you scroll.
- Report sent: the real ticket feeds down, the code prints left to right, then the status stamps on; Copy presses the code like a stamp.
- Track: the result ticket rises in, then the green lane fills stop by stop to where the report is now and that stop's sign springs up.
- Feedback: 140–250ms; press scale .97; hover lift 1px on pointer devices only.
- Easing: `cubic-bezier(.16, 1, .3, 1)` (ease-out). Library: Motion (motion.dev) via CDN, `window.Motion`.
- Everything starts from a visible state and stops under `prefers-reduced-motion`. No pulsing "live" dots.

## Do's and Don'ts

### Do:
- **Do** keep green, yellow and asphalt as the only brand colours, with yellow on ≤10% of a screen.
- **Do** lead each page with its one job: a search, a form, or a single primary button.
- **Do** use street motifs (lane lines, pins, the road, street linework) as the decoration.
- **Do** take status words from `Report::STATUS_LABELS` and status colours from `status.css`.
- **Do** mark drawn example content as an example and hide it from screen readers.

### Don't:
- **Don't** put a small uppercase label above a heading.
- **Don't** place two yellow buttons side by side.
- **Don't** build a process as a row of equal numbered 1/2/3/4 cards; use the road.
- **Don't** use pulsing "live" dots, gradient text, or glassy blur.
- **Don't** flatten the brand to only black, yellow and white: green leads.
- **Don't** add Tailwind, React or another CSS framework (Bootstrap 5 + `resources/css/` only).
