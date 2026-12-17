<?php
/**
 * zpte-cli 冒烟测试（tests/smoke.php）
 *
 * 覆盖 lint / precompile 的 cache / defer 组件模板，并机械校验 README
 * 记录的逐命令退出码契约（lint 0/1/2/255、validate 0/1/2、precompile 0/1/255、
 * 未知命令 2、help 0），以及 lint 结构错误输出（含诊断、无 PHP Fatal error）与
 * 多文件处理（文件不存在 + 正常文件均被处理）。
 *
 * 用法：php tests/smoke.php
 * 退出：全部断言通过 0；任一失败 1。
 *
 * 兼容 PHP 5.6（与引擎一致）：不使用箭头函数 / null 合并 / 数组解构等新语法。
 */

error_reporting(E_ALL);

// 本仓根目录（tests/ 上一级）
$cliRoot = dirname(__DIR__);
$zpteBin = $cliRoot . '/bin/zpte';
$fixtureDir = $cliRoot . '/tests/fixtures/cache-defer';

// 同一运行时 PHP 二进制（跨版本一致）
$php = defined('PHP_BINARY') && PHP_BINARY !== '' ? PHP_BINARY : 'php';

$checks = 0;
$failures = array();

/**
 * 执行 bin/zpte 命令并收集退出码与合并输出
 *
 * @param string $php  PHP 二进制
 * @param string $bin  bin/zpte 路径
 * @param string $args 已拼接参数串（调用方负责 escapeshellarg）
 * @return array [退出码, 合并输出]
 */
function zpteSmokeRun($php, $bin, $args)
{
    $cmd = escapeshellarg($php) . ' ' . escapeshellarg($bin);
    if ($args !== '') {
        $cmd .= ' ' . $args;
    }
    $out = array();
    $rc = 0;
    exec($cmd . ' 2>&1', $out, $rc);
    return array($rc, implode("\n", $out));
}

/**
 * 断言退出码并记录结果
 *
 * @param string $label 用例名
 * @param int    $rc    实际退出码
 * @param int    $want  期望退出码
 * @return void
 */
function zpteSmokeExpect($label, $rc, $want)
{
    global $checks, $failures;
    $checks++;
    if ($rc === $want) {
        echo '✓ ' . $label . '（退出码 ' . $rc . '）' . "\n";
    } else {
        echo '✗ ' . $label . '：期望退出码 ' . $want . '，实际 ' . $rc . "\n";
        $failures[] = $label;
    }
}

/**
 * 断言布尔条件并记录结果
 *
 * @param string $label 用例名
 * @param bool   $ok    实际条件
 * @return void
 */
function zpteSmokeExpectTrue($label, $ok)
{
    global $checks, $failures;
    $checks++;
    if ($ok) {
        echo '✓ ' . $label . "\n";
    } else {
        echo '✗ ' . $label . "\n";
        $failures[] = $label;
    }
}

// ── 退出码契约 ──

list($rc) = zpteSmokeRun($php, $zpteBin, 'help');
zpteSmokeExpect('help', $rc, 0);

list($rc) = zpteSmokeRun($php, $zpteBin, '');
zpteSmokeExpect('无命令（help → 0）', $rc, 0);

list($rc) = zpteSmokeRun($php, $zpteBin, 'bogus');
zpteSmokeExpect('未知命令 bogus（→ 2）', $rc, 2);

list($rc) = zpteSmokeRun($php, $zpteBin, 'lint');
zpteSmokeExpect('lint 无文件参数（用法错误 → 2）', $rc, 2);

list($rc) = zpteSmokeRun($php, $zpteBin, 'validate');
zpteSmokeExpect('validate 缺目录参数（用法错误 → 2）', $rc, 2);

list($rc) = zpteSmokeRun($php, $zpteBin, 'precompile');
zpteSmokeExpect('precompile 缺参数（用法错误 → 1）', $rc, 1);

list($rc) = zpteSmokeRun($php, $zpteBin, 'lint ' . escapeshellarg($cliRoot . '/tests/fixtures/tpl/ok.zpte.htm'));
zpteSmokeExpect('lint ok.zpte.htm', $rc, 0);

// broken 结构错误：退出 255（引擎 halt），输出含结构错误诊断、且无 PHP Fatal error
list($rc, $out) = zpteSmokeRun($php, $zpteBin, 'lint ' . escapeshellarg($cliRoot . '/tests/fixtures/broken/broken.zpte.htm'));
zpteSmokeExpect('lint broken.zpte.htm（引擎 halt → 255）', $rc, 255);
zpteSmokeExpectTrue('broken.zpte.htm 输出含结构错误诊断', strpos($out, '模板语法错误') !== false);
zpteSmokeExpectTrue('broken.zpte.htm 输出不含 PHP Fatal error', stripos($out, 'fatal error') === false);

// 多文件 lint：不存在文件 + 正常文件 → 退出 1，且两个文件都被处理
list($rc, $out) = zpteSmokeRun(
    $php,
    $zpteBin,
    'lint ' . escapeshellarg($cliRoot . '/tests/fixtures/__不存在__.zpte.htm') . ' ' . escapeshellarg($cliRoot . '/tests/fixtures/tpl/ok.zpte.htm')
);
zpteSmokeExpect('lint 多文件（不存在 + 正常）→ 1', $rc, 1);
zpteSmokeExpectTrue('多文件：不存在文件被报告', strpos($out, '文件不存在') !== false);
zpteSmokeExpectTrue('多文件：正常文件被处理（✓）', strpos($out, '✓') !== false);

list($rc) = zpteSmokeRun($php, $zpteBin, 'lint ' . escapeshellarg($cliRoot . '/tests/fixtures/__不存在__.zpte.htm'));
zpteSmokeExpect('lint 文件不存在（lint 层失败 → 1）', $rc, 1);

// ── cache / defer 组件模板 ──

list($rc) = zpteSmokeRun($php, $zpteBin, 'lint ' . escapeshellarg($fixtureDir . '/cache.zpte.htm'));
zpteSmokeExpect('lint cache.zpte.htm', $rc, 0);

list($rc) = zpteSmokeRun($php, $zpteBin, 'lint ' . escapeshellarg($fixtureDir . '/defer.zpte.htm'));
zpteSmokeExpect('lint defer.zpte.htm', $rc, 0);

list($rc) = zpteSmokeRun($php, $zpteBin, 'lint ' . escapeshellarg($fixtureDir . '/cache-defer.zpte.htm'));
zpteSmokeExpect('lint cache-defer.zpte.htm', $rc, 0);

// ── precompile ──

$cacheDir = sys_get_temp_dir() . '/zpte_smoke_cache_' . uniqid();
list($rc) = zpteSmokeRun($php, $zpteBin, 'precompile ' . escapeshellarg($fixtureDir) . ' ' . escapeshellarg($cacheDir));
zpteSmokeExpect('precompile cache/defer 模板目录', $rc, 0);

// 清理预编译缓存目录（递归删除）
if (is_dir($cacheDir)) {
    $rii = new RecursiveIteratorIterator(
        new RecursiveDirectoryIterator($cacheDir, FilesystemIterator::SKIP_DOTS),
        RecursiveIteratorIterator::CHILD_FIRST
    );
    foreach ($rii as $p) {
        if ($p->isDir()) {
            @rmdir($p->getPathname());
        } else {
            @unlink($p->getPathname());
        }
    }
    @rmdir($cacheDir);
}

// ── 汇总 ──

echo "\n冒烟完成：" . $checks . ' 项，失败 ' . count($failures) . ' 项' . "\n";
if (!empty($failures)) {
    foreach ($failures as $f) {
        echo '  失败：' . $f . "\n";
    }
    exit(1);
}
exit(0);
