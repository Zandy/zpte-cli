# 更新日志

## 0.1.1（2026-12-17）

- **测试夹具与文档统一 `.zpte.htm`**：`tests/fixtures` 下五个示例模板夹具统一改为 `.zpte.htm` 后缀（组件内部引用同步更新），`tests/smoke.php` 与 CI 工作流路径同步调整；README 中英双语与 `docs/README.md` 示例同步为 `.zpte.htm` 并补充后缀推荐与旧 `.htm` 兼容说明。运行时与命令行为无变化。

## 0.1.0（2026-12-16）

**首个公开发布版本**——ZPTE 一体化命令行工具，统一承载引擎结构诊断、部署预编译、穷举发布门禁与单文件编译检查，可直接接入项目 CI。

- **四命令入口**：
  - `zpte validate <目录> [--audit] [--json] [--quiet]`：批量结构诊断（ZPTE1xx 规范码、等级、行号与修复建议），支持转义审计与 JSON 输出；
  - `zpte precompile <tplDir> <cacheDir>`：部署期预编译全部模板（加载全部官方插件并做渲染校验）；
  - `zpte gate [并行度]`：穷举发布门禁（7 指令 × 深度 1-5 全序列，19,607 模板渲染一致性）；
  - `zpte lint <文件...>`：单文件编译检查（Parse error 消息化，多文件逐个报告，结束后自动清理临时缓存目录）；
  - `zpte help`（含 `--help` / `-h` / 无命令）：用法说明。
- **组件 cache / defer 支持**：`lint` 在 `builtin.php` 之外自动加载 `plugins/component-defer.php`（存在时），`precompile` 加载全部官方插件，支持含组件缓存与延迟渲染指令的模板。
- **PHP 5.6–8.6 兼容**：全仓代码与测试保持 PHP 5.6 语法兼容（嵌套 `dirname()`、`catch (Exception)` 与 `catch (Throwable)` 双捕获），CI 覆盖 PHP 5.6 / 7.2 / 8.0 / 8.6（官方 `php:X-cli` 容器）。
- **引擎定位与 phar 分发**：支持 phar 内置引擎、`ZPTE_ENGINE_DIR` 环境变量、同级引擎仓与 Composer 依赖多级回退；`build-phar.php` 可打包自包含单文件 `dist/zpte.phar`，运行时自动落盘临时镜像并在退出时清理。
- **退出码契约**：按命令固化并写入 README——`lint` 0/1/2/255、`validate` 0/1/2、`precompile` 0/1/255、`gate` 0/1、`help` 0、未知命令 2、引擎仓或脚本缺失统一退出 2；`tests/smoke.php` 提供 18 项机械断言。
- **依赖约束**：要求 PHP `>=5.6` 与 `zandy/php-template-engine` `^1.22.0 || dev-main`。
