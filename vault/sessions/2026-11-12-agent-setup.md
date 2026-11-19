---
date: 2026-11-12
tags: [session, setup]
commits: []
---

# Agent workspace setup

**Goal:** Install design/dev skills, write grounded CLAUDE.md + AGENTS.md, create Obsidian vault with `/next`.

## Changed
- `AGENTS.md` — rewritten: project domain, two data paths, stack, hard rules, UI rules, token-efficiency protocol.
- `CLAUDE.md` — imports AGENTS.md; vault protocol, skill routing, references; Boost guidelines block appended by `boost:install`.
- `.claude/commands/next.md`, `.claude/commands/wrap.md` — resume/close-out commands.
- `vault/` — Home, NOW, known-issues, backlog, design/references, ADR-0001, templates, `.obsidian/` config.
- `.gitignore` — Obsidian per-user state.
- `composer.json/.lock` — `laravel/boost` (dev). Boost added `.mcp.json`, `boost.json`, `.claude/skills/*` (5 Laravel skills).
- `.env` created from `.env.example` + `key:generate` (local only, gitignored).

## Skills installed (global, `~/.claude/skills`)
Matt Pocock pack (`mattpocock/skills`), `design-taste-frontend` (Leonxlnx/taste-skill), `oil-ui`, `stageshow` (benjitaylor/skills), `playwright-cli` (+ `@playwright/cli` npm global).
Already present: impeccable, ui-ux-pro-max, emil-design-eng, security-audit (Cloudflare), ux-review, ux-laws-qol.

## Decisions
- [[decisions/ADR-0001-agent-workspace-and-vault]]

## Open threads
- ~~`.claude/settings.json` pending approval~~ — written after user approved (2026-11-12).
- `composer audit`: 10 advisories in 5 packages (symfony/http-foundation ×5, http-kernel, routing, mime, league/commonmark ×2).
- `playwright-cli install-browser` not run yet.

## Gotchas learned
- Boost commands only register when `APP_ENV=local` → needs `.env` first.
- Boost writes guidelines only into CLAUDE.md when Claude Code is the only detected agent.

← [[NOW]]
