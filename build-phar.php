<?php
/**
 * zpte-cli phar 打包（build-phar.php）
 *
 * 打包内容与相对布局（保持引擎脚本 require 的相对关系）：
 *   zpte.phar
 *   ├── bin/zpte                    入口（stub 直接执行）
 *   ├── Template.php                引擎主文件
 *   ├── plugins/                    全部官方插件（builtin.php 聚合所需）
 *   └── scripts/                    validate / precompile / exhaustive-gate
 *
 * 用法：php build-phar.php [输出路径=dist/zpte.phar]
 * 需要 CLI php -d phar.readonly=0。
 */
error_reporting(E_ALL);

$root = __DIR__;
$out = isset($argv[1]) && $argv[1] !== '' ? $argv[1] : $root . '/dist/zpte.phar';

// 引擎定位（与 bin/zpte 同策略：同级仓库优先）
$engineDir = getenv('ZPTE_ENGINE_DIR') ?: '';
$candidates = array(
    $engineDir,
    dirname($root) . '/php-template-engine',
    dirname(dirname($root)) . '/php-template-engine',   // PHP 5.6 兼容（dirname 仅单参）
);
$engineDir = null;
foreach ($candidates as $c) {
    if ($c !== '' && is_file($c . '/Template.php')) {
        $engineDir = $c;
        break;
    }
}
if ($engineDir === null) {
    fwrite(STDERR, "build-phar: 找不到引擎仓库（Template.php）——设置 ZPTE_ENGINE_DIR 或与引擎仓同级放置\n");
    exit(2);
}

$entry = $root . '/bin/zpte';
$scripts = array('validate.php', 'precompile.php', 'exhaustive-gate.php');
foreach ($scripts as $s) {
    if (!is_file($engineDir . '/scripts/' . $s)) {
        fwrite(STDERR, "build-phar: 引擎缺 scripts/$s\n");
        exit(2);
    }
}

@mkdir(dirname($out), 0777, true);
if (is_file($out)) {
    unlink($out);
}

$phar = new Phar($out);
// stub：引导 phar 内 bin/zpte（其引擎定位含 Phar::running 分支）
$phar->setStub(
    "#!/usr/bin/env php\n<?php\nPhar::mapPhar('zpte.phar');\nrequire 'phar://zpte.phar/bin/zpte';\n__HALT_COMPILER();\n"
);

// 目录条目（phar 不自动创建父目录）
$phar->addEmptyDir('bin');
$phar->addEmptyDir('plugins');
$phar->addEmptyDir('scripts');

// 入口
$phar->addFromString('bin/zpte', file_get_contents($entry));

// 引擎主文件
$phar->addFromString('Template.php', file_get_contents($engineDir . '/Template.php'));

// plugins/ 全部
foreach (glob($engineDir . '/plugins/*.php') as $f) {
    $phar->addFromString('plugins/' . basename($f), file_get_contents($f));
}

// scripts/ 三脚本
foreach ($scripts as $s) {
    $phar->addFromString('scripts/' . $s, file_get_contents($engineDir . '/scripts/' . $s));
}

$size = filesize($out);
echo '打包完成：' . $out . '（' . $size . ' 字节，引擎 ' . $engineDir . '）' . PHP_EOL;
echo "用法：php $out validate <目录> | php $out lint <模板...> | php $out gate\n";
