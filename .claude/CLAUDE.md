# Locksmith MCP — working agreement

**Facts about the project live in [AGENTS.md](../AGENTS.md).** Read it first. This file covers
only how to work here.

## Where things are

| Document | Purpose |
|---|---|
| `AGENTS.md` | Fixed decisions, invariants, layout, commands. The single source of truth. |
| `docs/superpowers/specs/2026-08-04-locksmith-mcp-design.md` | Why the design is what it is. Authority on scope. **Local only — `docs/superpowers/` is git-ignored.** |
| `docs/superpowers/plans/2026-08-04-locksmith-mcp-v1.md` | 20 tasks with TDD steps and concrete code. **Local only — git-ignored.** |
| `docs/PROGRESS.md` | What is done, what is next, what bit us along the way. **Update it at the end of every task.** |

## How to continue the work

1. Read `docs/PROGRESS.md` to find the next unfinished task.
2. Open that task in the plan and follow its steps in order. Do not skip the "run the test and
   watch it fail" step — it is what proves the test tests anything.
3. Each task ends with a live call against the reference store. That call is not optional; it is
   the only proof that the Magento API assumption in the task was right.
4. If the store disagrees with the plan, the store is right. Fix the implementation, keep the test
   asserting shape rather than content, and record what happened in `docs/PROGRESS.md`.
5. Commit at the end of each task, with the message the plan gives.

## Rules for edits here

- Never `echo`, `print`, `var_dump` or `print_r` from `src/` or `bin/`. Anything on stdout that is
  not JSON-RPC breaks the protocol. Diagnostics go to STDERR or through `OutputGuard`.
- No Magento class in a type hint, `use`, or `instanceof` inside `src/`. Accessors return `object`.
- No `Mage::` static call inside `src/Tool/`. Tools receive `MagentoBootstrap` by constructor.
- Do not edit `vendor/`. Do not commit `build/` or `*.phar`.
- The reference store lives at `$LOCKSMITH_REF_STORE` and is **read-only**. Never write to it, never
  run anything that changes its database, and never put its path, hostnames, module names or data
  into a file in this repository — not in a document, not in a test fixture, not in a commit
  message. Live-call output is read and discarded.

## Verification before claiming anything works

```bash
vendor/bin/phpunit --testsuite=unit
vendor/bin/phpstan analyse
PHP_CS_FIXER_IGNORE_ENV=1 vendor/bin/php-cs-fixer fix --dry-run --diff
```

All three green, plus the task's live call, before saying a task is done.