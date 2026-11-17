---
description: Resume work from the vault handoff (vault/NOW.md) with minimal context loading
argument-hint: "[optional focus override]"
allowed-tools: Read, Grep, Glob, Bash(git status:*), Bash(git log:*), Bash(git diff --stat:*)
---

Resume CivicPatrol work cheaply. Do exactly this, in one parallel batch where possible:

1. Read `vault/NOW.md` (the only vault file you read by default).
2. Run `git status --short` and `git log --oneline -5` to see drift since NOW.md was written
   (compare against the `last-commit` in NOW.md's frontmatter).
3. Do NOT read session history, other vault notes, or source files yet. Open a linked note
   only if the chosen task explicitly needs it.

Then:

- If `$ARGUMENTS` is given, treat it as the focus and ignore NOW.md's ordering.
- Otherwise take the first unchecked item under **Next up**.
- Reply in ≤ 6 lines: the task, the files you expect to touch, and the first step.
  If the item is marked `(needs user)` or is ambiguous, ask one precise question instead.
- Then start working on it immediately — don't wait for a go-ahead unless you asked a question.

If git shows work that NOW.md doesn't mention, say so in one line before continuing.
