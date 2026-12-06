# zpte-cli

All-in-one CLI for the [Zandy PHP Template Engine](https://github.com/zandy/php-template-engine) —
one command in your project's CI: `vendor/bin/zpte validate templates/`.

## Commands

| Command | Purpose |
|---|---|
| `zpte validate <dir> [--audit] [--json] [--quiet]` | Batch structural diagnostics (`--audit` escaping audit) — ZPTE1xx codes / levels / lines / suggestions |
| `zpte precompile <tplDir> <cacheDir>` | Deploy-time precompilation of all templates (all official plugins loaded, render verification) |
| `zpte gate [parallelism]` | Exhaustive release gate — 7 directives × depth 1-5 full sequences, 19,607 templates with render consistency |
| `zpte lint <files...>` | Single-template compile check (Parse errors as messages, CI exit codes passed through) |
| `zpte help` | Usage |

## Installation & Engine Location

Engine lookup order (multi-level fallback in bin/zpte):

1. **phar runtime** — engine bundled (Template.php + plugins + scripts packed into the phar)
2. `ZPTE_ENGINE_DIR` environment variable — points to the engine repo containing `Template.php`
3. Sibling `../php-template-engine` (development layout with both repos side by side)
4. composer dependency `zandy/php-template-engine`

### composer (development)

```bash
composer require --dev zandy/zpte-cli
vendor/bin/zpte validate templates/
```

### phar (self-contained single file)

```bash
# Pack (auto-locates a sibling engine repo; otherwise set ZPTE_ENGINE_DIR)
php -d phar.readonly=0 build-phar.php [output=dist/zpte.phar]

# Use
php dist/zpte.phar validate templates/
php dist/zpte.phar gate 8
```

The phar bundles the engine and all official plugins and runs on machines
without the engine repo. Internally, the phar scenario extracts a temporary
mirror layout (the PHP CLI cannot execute `phar://` stream scripts directly,
and the exhaustive gate's `--worker` child processes need a real `__FILE__`);
the mirror is cleaned up automatically after each run.

## CI Example

```yaml
# e.g. GitHub Actions
- run: vendor/bin/zpte validate templates/ --quiet
- run: vendor/bin/zpte lint templates/*.htm
```

Exit codes: 0 all passed; 1 structural errors / compile failures; 2 usage or environment error.

## Requirements

- PHP >= 5.6 (same as the engine)
- Engine: `zandy/php-template-engine` (bundled in phar, or located via composer/path)
