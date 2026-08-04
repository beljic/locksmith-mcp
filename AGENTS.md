# Locksmith MCP — agent context

An MCP server exposing the internals of a running Magento 1 / OpenMage store (merged config,
class rewrites, observers, cron, EAV, layout, routes, DB schema, logs) to AI coding agents.
Magento 1 counterpart of Inchoo's Magento Bricklayer (which targets Magento 2).

**Read `docs/superpowers/specs/2026-08-04-locksmith-mcp-design.md` before writing any code.**
It is the authority on scope and architecture; this file is the short version.

**Read `docs/PROGRESS.md` to find where the work stands and what the next task is.** It also
carries the verified `mcp/sdk` class names and the environment gotchas — do not re-derive them.

The implementation plan, 20 tasks with TDD steps and concrete code, is
`docs/superpowers/plans/2026-08-04-locksmith-mcp-v1.md`.

## Fixed decisions — do not relitigate

| | |
|---|---|
| Repo / package | `beljic/locksmith-mcp`, MIT, https://github.com/beljic/locksmith-mcp |
| PHP | 8.1+ (`^8.1`), strict_types everywhere, PSR-12 |
| Target | OpenMage LTS 20.x/21.x and modernised Magento 1.9 forks running on PHP 8. Not PHP 5.6/7.0 stores. |
| MCP layer | `mcp/sdk` (official PHP SDK, Apache-2.0). Pinned — it is pre-1.0 and experimental. Do not hand-roll JSON-RPC. |
| Transport | stdio |
| Distribution | Composer package (project or global) + `locksmith.phar` in GitHub Releases. Zero files installed into the store. |
| v1 scope | 22 read-only tools. No writes, no `code-runner`. |
| Provenance | Independent implementation. No Bricklayer code is copied. Tool *names* match Bricklayer where semantics match. Credit Inchoo in the README. |

## Non-negotiable invariants

1. **Nothing but JSON-RPC on stdout.** Magento 1 prints from its own error handler
   (`Mage_Core_Model_App::_initEnvironment()` → `set_error_handler`, and `mageCoreErrorHandler`
   echoes). `OutputGuard` must be installed before bootstrap and our error handler re-installed
   after `Mage::app()`. Any `echo`/`print_r`/`var_dump` in this codebase is a bug.
2. **Lazy bootstrap.** Magento boots on the first tool call, never at server start, so
   `tools/list` works against a broken store.
3. **No `Mage::` calls inside tool bodies.** Tools take `MagentoBootstrap` via constructor.
4. **Every list tool** takes `limit`, `offset`, `verbosity` (`minimal|standard|full`) and returns
   `{items, total, truncated}`.
5. **A tool never throws out of the wrapper.** Errors come back as structured content.
6. **Nothing identifying a real store enters this repository.** No client name, no absolute path,
   no hostname, no module list, no store data — not in code, documentation, test fixtures or
   commit messages. Live-call output is read and discarded. Check before pushing:
   `git grep -niE '/Users/|/home/' -- . ':!composer.lock'` must come back empty.

## Layout

```
bin/locksmith            entry point; also --list-tools / --call / --docs modes
src/Bootstrap/           MagentoLocator, MagentoBootstrap, OutputGuard
src/Config/              .locksmith.json + LOCKSMITH_* env
src/Server/              mcp/sdk wiring
src/Support/             TableNameResolver, XmlFormatter, Paginator
src/Tool/                one class per domain, #[McpTool] methods, auto-discovered
config/context/          Magento 1 guidelines served by the development-context tool
tests/                   unit (no store) + integration (fixture store)
```

## Commands

```bash
composer install
vendor/bin/phpunit --testsuite=unit
vendor/bin/phpunit --testsuite=integration     # needs the fixture store
vendor/bin/phpstan analyse
PHP_CS_FIXER_IGNORE_ENV=1 vendor/bin/php-cs-fixer fix --dry-run --diff

bin/locksmith --magento-root="$LOCKSMITH_REF_STORE" --list-tools
bin/locksmith --magento-root="$LOCKSMITH_REF_STORE" --call rewrite-list --args '{"type":"models"}'
bin/locksmith --docs > docs/tools.md
```

## Reference store

Every task ends with a live call against a real Magento 1 store. Its path comes from the
`LOCKSMITH_REF_STORE` environment variable, set locally in the shell and recorded nowhere in this
repository. The store is **read-only**: never write to it, never run anything that changes its
database, never quote its data, hostnames or module names in a commit, a document or a test
fixture.

```bash
export LOCKSMITH_REF_STORE=/path/to/a/local/magento1/store
```

## Style

- English for all code, comments, docs and commit messages.
- Comments only where they earn their place; the spec carries the reasoning, not the code.
- No `vendor/` edits, no generated files committed except `docs/tools.md`.