# Locksmith

An MCP server that gives an AI coding agent read access to the internals of a running
**Magento 1 / OpenMage** store: merged configuration, class rewrites, observers, cron jobs, EAV
attributes, layout, routes, database schema and logs.

> **Status: early development.** The design and the implementation plan are written; the code is
> being built task by task. Nothing here is usable yet. See
> [`docs/PROGRESS.md`](docs/PROGRESS.md).

## Why

An MCP server over Magento's REST/api2 can read *data* — orders, products, customers. It cannot
answer the questions that actually cost Magento 1 developers time:

- Which module's rewrite of `catalog/product` actually won, and is anything else rewriting it?
- Which observers fire on `sales_order_place_after`, and from which module?
- What does the merged `config.xml` node look like after every module has contributed?
- Which layout file put that block there?
- Is this module's `core_resource` version behind its `config.xml` version — did a setup script stall?

None of that is exposed over any API. It only exists inside a bootstrapped application. That is
what Locksmith opens up.

## Planned scope for v1

22 read-only tools. No writes, no arbitrary code execution. Full catalog in the
[design document](docs/superpowers/specs/2026-08-04-locksmith-mcp-design.md).

## Requirements

- PHP 8.1+
- OpenMage LTS 20.x / 21.x, or a modernised Magento 1.9 fork running on PHP 8
- Unmaintained 1.9 CE on PHP 5.6 / 7.0 is out of scope

## Installation

Three paths, all leaving **zero files** in the store's codebase — no Magento module is installed
and `app/code` is never touched:

```bash
composer require --dev beljic/locksmith-mcp      # composer-managed store
composer global require beljic/locksmith-mcp     # keeps the store's composer.json untouched
# or download locksmith.phar from GitHub Releases — for stores with no Composer at all
```

Then point your MCP client at it:

```json
{
  "mcpServers": {
    "locksmith": {
      "command": "php",
      "args": ["/path/to/locksmith.phar", "--magento-root=/var/www/store"]
    }
  }
}
```

## Credit

Locksmith is the Magento 1 counterpart of
[Inchoo's Magento Bricklayer](https://github.com/Inchoo/magento-bricklayer), which does this for
Magento 2. This is an independent implementation — no Bricklayer code is used — but tool names
deliberately match Bricklayer wherever the semantics match, so knowing one means knowing the other.

Bricklayer builds new walls. A locksmith opens up something old and closed.

## Licence

MIT. The MCP layer is the official [`mcp/sdk`](https://github.com/modelcontextprotocol/php-sdk)
(Apache-2.0).