# zpte-cli 使用说明

ZPTE 一体化 CLI，将引擎的结构诊断、转义审计、部署预编译、穷举发布门禁与单文件编译检查收拢为统一入口，可直接接入项目 CI。完整说明见根目录 [README.md](../README.md)。

## 常用命令

```bash
# 查看帮助（help / --help / -h / 无命令均退出 0）
vendor/bin/zpte help

# 批量结构诊断（--audit 追加转义审计；--json 输出机器可读结果；--quiet 仅输出错误）
vendor/bin/zpte validate templates/
vendor/bin/zpte validate templates/ --audit
vendor/bin/zpte validate templates/ --json

# 单文件编译检查（支持多文件；支持组件 cache / defer 模板）
vendor/bin/zpte lint templates/index.zpte.htm templates/partial.zpte.htm

# 部署期预编译全部模板（加载全部官方插件并做渲染校验）
vendor/bin/zpte precompile templates/ var/cache/zpte

# 穷举发布门禁（7 指令 × 深度 1-5 全序列，19,607 模板渲染一致性）
vendor/bin/zpte gate 8
```

使用自包含 phar 时，将 `vendor/bin/zpte` 替换为 `php dist/zpte.phar` 即可。

新增模板推荐 `.zpte.htm` 后缀（浏览器可直接预览 + 专属文件类型）；`.zpte` 后缀同样支持（纯 `.zpte` 原生解析与 CLI 目录扫描在引擎 main / 下一版本提供，已发布引擎版本请用 `.zpte.htm`）；旧 `.htm` 后缀仍完全兼容。

## 引擎定位

按以下顺序自动定位引擎：phar 内置引擎 → `ZPTE_ENGINE_DIR` 环境变量 → 同级 `../php-template-engine` → Composer 依赖 `zandy/php-template-engine`。

## 退出码契约

| 命令 | 0 | 1 | 2 | 255 |
|---|---|---|---|---|
| `lint` | 全部通过 | 文件不存在或可捕获编译异常（继续处理后续文件） | 缺文件参数 | 引擎 `halt()` 结构/编译错误（中止运行） |
| `validate` | 无结构错误 | 发现结构错误 | 用法错误（缺目录参数或目录不存在） | — |
| `precompile` | 成功 | 缺参数或可捕获编译失败 | — | 引擎 `halt()` 结构/编译错误 |
| `gate` | 通过 | 存在渲染不一致 | — | — |
| `help` / 无命令 | 正常输出 | — | — | — |
| 未知命令 | — | — | 未知命令 | — |

所有命令在找不到引擎仓（`Template.php`）或所需引擎脚本缺失时，统一退出 `2`。

## 发布

Packagist 提交与发布前核对见 [PUBLISH.md](PUBLISH.md)。
