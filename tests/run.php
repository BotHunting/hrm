<?php
declare(strict_types=1);
/**
 * Test runner utama SIM HRM.
 *
 * Jalankan:  php tests/run.php [base_url]
 * Contoh:    php tests/run.php http://localhost/hrm
 * Env:       TEST_BASE_URL, TEST_ADMIN_USER/PASS, TEST_KARYAWAN_USER/PASS,
 *            TEST_CEO_USER/PASS
 *
 * Exit code: 0 = semua lulus, 1 = ada kegagalan (siap pre-commit hook).
 */

$root = dirname(__DIR__);
$start = microtime(true);

echo "==============================================================\n";
echo " SIM HRM — Automated Test Suite\n";
echo " Base URL : " . ($argv[1] ?? getenv('TEST_BASE_URL') ?: 'http://localhost/hrm') . "\n";
echo " PHP      : " . PHP_VERSION . " (" . PHP_BINARY . ")\n";
echo " Waktu    : " . date('Y-m-d H:i:s') . "\n";
echo "==============================================================\n\n";

require_once __DIR__ . '/lib.php';

$suites = [
    'Syntax & PHP 8.6 Lint' => __DIR__ . '/syntax_and_lint_test.php',
    'Security Audit Statis'  => __DIR__ . '/security_audit_test.php',
    'Perhitungan Gaji'       => __DIR__ . '/gaji_calculation_test.php',
    'HTTP Routes Multi-Role' => __DIR__ . '/http_routes_test.php',
];

foreach ($suites as $name => $file) {
    echo "\n### $name ###\n";
    require $file;
}

$elapsed = round(microtime(true) - $start, 2);
$pass = $GLOBALS['hrm_pass'];
$fail = $GLOBALS['hrm_fail'];
$skip = $GLOBALS['hrm_skip'];

echo "\n==============================================================\n";
echo " HASIL: PASS=$pass  FAIL=$fail  SKIP=$skip  ({$elapsed}s)\n";
echo "==============================================================\n";

exit($fail > 0 ? 1 : 0);
