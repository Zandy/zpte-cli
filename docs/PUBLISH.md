# Packagist 发布清单（zpte-cli）

## 前置条件

- Packagist 账号（packagist.org 注册）
- GitHub 仓库（github.com/Zandy/zpte-cli）已推送 main

## 提交步骤

1. 登录 Packagist → Submit：
   - 仓库 URL 填 `https://github.com/Zandy/zpte-cli.git`
   - Packagist 拉取 composer.json 生成包页 `zandy/zpte-cli`
2. 依赖包 `zandy/php-template-engine`：引擎已发布至 Packagist
   （当前要求 `^1.22.0 || dev-main`），Packagist 会自动解析依赖；
   若后续依赖尚未发布的引擎新版本，须先发布对应引擎 tag
3. 版本同步：Packagist 默认按 git tag 生成版本——打 `v0.1.0` tag 并
   推送后，包页出现对应版本（未打 tag 时只有 `dev-main`）
4. 更新钩子（可选）：Packagist 包页 Settings → API Token 配合 GitHub
   webhook 实现推送自动同步

## 用户安装口径（发布后验证）

```bash
composer require --dev zandy/zpte-cli        # 拉取引擎依赖
vendor/bin/zpte validate <模板目录>
```

构建 phar 需引擎仓（同级目录或 `ZPTE_ENGINE_DIR`）：`php -d phar.readonly=0 build-phar.php`
产出自包含 `dist/zpte.phar`；无引擎仓的部署环境直接使用该 phar 即可（详见 README「phar（自包含单文件）」）。

## 发布前核对清单

- [ ] `composer.json` 的 `require.php` 与实测最低版本一致（PHP >= 5.6），
      引擎约束 `^1.22.0 || dev-main`（cache/defer 组件需引擎 v1.22.0）
- [ ] `php tests/smoke.php` 全绿（lint/precompile 的 cache/defer 模板 + 退出码契约）
- [ ] GitHub 上打发布 tag（v0.1.0）并推送
- [ ] `php dist/zpte.phar` 四命令实测（validate/precompile/gate/lint）
- [ ] README.md（中英双语单文件）与 docs/README.md 安装说明、命令及退出码契约一致
- [ ] CHANGELOG.md 已记录本次发布版本与日期
