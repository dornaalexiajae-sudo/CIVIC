---
date: 2026-11-12
status: accepted
tags: [adr]
---

# ADR-0001: Agent workspace, vault memory and /next

## Context
Sessions kept re-discovering the codebase (large views, two data paths), burning tokens.

## Decision
- `AGENTS.md` = single source of project rules + token-efficiency protocol (all agents).
- `CLAUDE.md` imports `AGENTS.md` and adds only Claude-specific workflow, to avoid duplication.
- Laravel Boost guidelines are installed **only into CLAUDE.md** (Claude Code agent), not duplicated in AGENTS.md.
- `vault/` (Obsidian) is long-term memory. `vault/NOW.md` is the only file read on resume.
- `/next` resumes from NOW.md; `/wrap` writes the session log and rewrites NOW.md.
- Design skills installed globally (`~/.claude/skills`); routing table lives in CLAUDE.md.

## Consequences
- NOW.md must stay ≤ 60 lines or resumes get expensive again.
- Anyone using another agent still gets the rules via AGENTS.md.
