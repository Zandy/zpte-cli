# zpte-cli

[Zandy PHP Template Engine](https://github.com/zandy/php-template-engine) 的一体化 CLI——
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
- run: vendor/bin/zpte lint templates/*.htm
```

退出码：0 全部通过；1 存在结构错误 / 编译失败；2 用法或环境错误。

## 依赖

- PHP >= 5.6（与引擎一致）
- 引擎：`zandy/php-template-engine`（phar 内置或 composer/path 定位）
