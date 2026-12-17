English | [中文](#zpte-cli中文版)

# zpte-cli

All-in-one CLI for the [Zandy PHP Template Engine](https://github.com/Zandy/php-template-engine) —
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
- run: vendor/bin/zpte lint templates/*.zpte.htm
```

Template suffixes: `.zpte.htm` is recommended for new templates (previewable
as HTML in a browser with a dedicated file type); `.zpte` is also supported
(native `.zpte` resolution and CLI directory scanning are in engine `main` /
the next release; released engine versions should use `.zpte.htm`); legacy
`.htm` remains fully compatible.

Exit codes (per command, as actually emitted):

- `lint`: `0` all passed; `1` a file is missing or a catchable compile exception
  occurred (reported per file, the run continues); `2` no file arguments;
  `255` the engine `halt()`ed on a structural/compile error (the run stops).
- `validate`: `0` no structural errors; `1` structural errors found; `2` usage
  error (missing directory argument).
- `precompile`: `0` success; `1` missing arguments or a caught compile failure;
  `255` the engine `halt()`ed on a structural/compile error.
- `gate`: `0` passed; `1` a rendering inconsistency.
- `help` (also `--help`, `-h`, or no command) exits `0`; an unknown command exits `2`.
- All commands: `2` for the shared environment error of a missing engine
  repository (`Template.php`) or required engine script.

`lint` multi-file behaviour: files are checked one by one; a missing file or a
catchable compile exception is reported per file and the run continues (final
exit `1`), but an engine `halt()` (255) terminates the whole process, so later
files are not checked.

## Requirements

- PHP >= 5.6 (same as the engine)
- Engine: `zandy/php-template-engine` (bundled in phar, or located via composer/path)

---

[English](#zpte-cli) | 中文

# zpte-cli（中文版）

[Zandy PHP Template Engine](https://github.com/Zandy/php-template-engine) 的一体化 CLI——
用户项目 CI 一条命令接入：`vendor/bin/zpte validate templates/`。

## 命令

| 命令 | 用途 |
|---|---|
| `zpte validate <目录> [--audit] [--json] [--quiet]` | 批量结构诊断（`--audit` 转义审计）——ZPTE1xx 规范码/等级/行号/建议 |
| `zpte precompile <tplDir> <cacheDir>` | 部署期预编译全部模板（全量官方插件加载，渲染校验 50/50 覆盖） |
| `zpte gate [并行度]` | 穷举发布门禁——7 指令 × 深度 1-5 全序列，19,607 模板渲染一致 |
| `zpte lint <文件...>` | 单模板编译检查（Parse error 消息化，CI 退出码直通） |
| `zpte help` | 用法说明 |

## 安装与引擎定位

引擎定位顺序（bin/zpte 多级回退）：

1. **phar 运行**——引擎内置（Template.php + plugins + scripts 打包进 phar）
2. `ZPTE_ENGINE_DIR` 环境变量——指向含 `Template.php` 的引擎仓
3. 同级 `../php-template-engine`（本仓与引擎仓并列放置的开发场景）
4. composer 依赖 `zandy/php-template-engine`

### composer（开发场景）

```bash
composer require --dev zandy/zpte-cli
vendor/bin/zpte validate templates/
```

### phar（自包含单文件）

```bash
# 打包（引擎仓同级放置时自动定位；否则设 ZPTE_ENGINE_DIR）
php -d phar.readonly=0 build-phar.php [输出路径=dist/zpte.phar]

# 使用
php dist/zpte.phar validate templates/
php dist/zpte.phar gate 8
```

phar 自包含引擎与全部官方插件，可在无引擎仓的机器直接运行。
内部实现：phar 场景按临时镜像布局落盘执行（php CLI 无法直接执行
`phar://` 流脚本，且穷举门禁的 `--worker` 子进程依赖真实 `__FILE__`），
执行完自动清理。

## CI 接入示例

```yaml
# 例：GitHub Actions
- run: vendor/bin/zpte validate templates/ --quiet
- run: vendor/bin/zpte lint templates/*.zpte.htm
```

模板后缀：新增模板推荐 `.zpte.htm`（浏览器可直接以 HTML 预览 + 专属文件类型）；
同时支持 `.zpte`（纯 `.zpte` 原生解析与 CLI 目录扫描在引擎 main / 下一版本提供，
已发布引擎版本请用 `.zpte.htm`）；旧 `.htm` 后缀仍完全兼容。

退出码（按命令实际行为）：

- `lint`：`0` 全部通过；`1` 文件不存在或编译期抛出可捕获异常（逐文件报告，运行继续）；
  `2` 缺文件参数；`255` 引擎 `halt()` 于结构/编译错误（运行中止）。
- `validate`：`0` 无结构错误；`1` 发现结构错误；`2` 用法错误（缺目录参数或目录不存在）。
- `precompile`：`0` 成功；`1` 缺参数或被捕获的编译失败；`255` 引擎 `halt()` 于结构/编译错误。
- `gate`：`0` 通过；`1` 存在渲染不一致。
- `help`（含 `--help` / `-h` / 无命令）退出 `0`；未知命令退出 `2`。
- 所有命令：引擎仓（`Template.php`）或所需引擎脚本缺失时，共有环境错误退出 `2`。

`lint` 多文件行为：逐个文件检查；文件不存在或可捕获的编译错误逐文件报告、
运行继续（最终退出 `1`），但引擎 `halt()`（255）会终止整个进程，后续文件不再检查。

## 依赖

- PHP >= 5.6（与引擎一致）
- 引擎：`zandy/php-template-engine`（phar 内置或 composer/path 定位）
