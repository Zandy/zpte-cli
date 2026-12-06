# zpte-cli

[Zandy PHP Template Engine](../php-template-engine) 的一体化 CLI——
用户项目 CI 一条命令接入：`vendor/bin/zpte validate <目录>`。

## 命令

| 命令 | 用途 |
|---|---|
| `zpte validate <目录> [--audit] [--json] [--quiet]` | 批量结构诊断 / 转义审计 |
| `zpte precompile <tplDir> <cacheDir>` | 部署期预编译全部模板 |
| `zpte gate [并行度]` | 穷举发布门禁（7 指令 × 深度 1-5，19,607 模板） |
| `zpte lint <文件...>` | 单模板编译检查 |

## 安装

```bash
composer require --dev zandy/zpte-cli
vendor/bin/zpte validate templates/
```

引擎定位：`ZPTE_ENGINE_DIR` 环境变量 > 同级 `../php-template-engine` > composer 依赖。
