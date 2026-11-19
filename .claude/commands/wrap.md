---
description: End a session — log it to the vault and rewrite vault/NOW.md for the next /next
argument-hint: "[optional session slug]"
allowed-tools: Read, Write, Edit, Glob, Bash(git status:*), Bash(git log:*), Bash(git diff --stat:*), Bash(date:*)
---

Close out this session into the Obsidian vault. Use what is already in context — do not
re-read source files to "summarise" them.

1. `git status --short`, `git diff --stat`, `git log --oneline -5` (one batch).
2. Write `vault/sessions/<YYYY-MM-DD>-<slug>.md` from `vault/templates/session.md`
   (slug = `$ARGUMENTS` or 2–4 words for the main topic). ≤ 40 lines. Facts only:
   goal, what changed (file paths), decisions, open threads, gotchas learned.
3. **Rewrite** `vault/NOW.md` (do not append). Keep ≤ 60 lines:
   - frontmatter `updated` (today) and `last-commit` (short hash)
   - **Focus** — one sentence
   - **Next up** — ordered checklist, each item actionable in one session, with file paths;
     mark items that need a human decision `(needs user)`
   - **Blockers / waiting on**
   - **Context the next session needs** — only things not obvious from the code
   - link to this session log: `[[sessions/<file>]]`
4. If a decision was made that someone might re-argue later, add
   `vault/decisions/ADR-NNNN-<slug>.md` (next number) and link it from NOW.md.
5. New bugs/debt → one line each in `vault/known-issues.md`; fixed ones → strike through
   with the date. Ideas → `vault/backlog.md`.
6. Reply with ≤ 4 lines: log path, the top Next-up item, anything uncommitted.

Do not commit unless the user asks.
