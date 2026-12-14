<?php
declare(strict_types=1);
/**
 * Test 1 — Audit sintaks & kompatibilitas PHP 8.6.
 * Memindai seluruh .php di app/, config/, public/, resources/views/, routes/, tests/.
 */

$root = dirname(__DIR__);
require_once __DIR__ . '/lib.php';

echo "== Syntax & PHP 8.6 lint ==\n";

$dirs = ['app', 'config', 'public', 'resources/views', 'routes', 'tests'];
$files = [];
foreach ($dirs as $d) {
    $files = array_merge($files, hrm_php_files($root . '/' . $d));
}

// --- 1a. Syntax check: php -l via PHP_BINARY, fallback token_get_all(TOKEN_PARSE) ---
$useLint = PHP_BINARY !== '' && is_file(PHP_BINARY);
$lintMode = $useLint ? 'php -l (' . PHP_BINARY . ')' : 'token_get_all(TOKEN_PARSE)';
echo "  mode: $lintMode\n";

foreach ($files as $file) {
    $rel = str_replace('\\', '/', substr($file, strlen($root) + 1));
    $syntaxOk = true;
    $syntaxDetail = '';

    if ($useLint) {
        $cmd = '"' . PHP_BINARY . '" -l ' . escapeshellarg($file) . ' 2>&1';
        $out = @shell_exec($cmd);
        if ($out === null) {
            $useLint = false; // exec diblokir total → fallback untuk sisa file
            $lintMode = 'token_get_all(TOKEN_PARSE)';
        } else {
            $syntaxOk = str_contains($out, 'No syntax errors detected');
            if (!$syntaxOk) {
                $syntaxDetail = trim((string) $out);
            }
        }
    }
    if (!$useLint) {
        try {
            token_get_all((string) file_get_contents($file), TOKEN_PARSE);
            $syntaxOk = true;
        } catch (ParseError $e) {
            $syntaxOk = false;
            $syntaxDetail = $e->getMessage();
        }
    }
    hrm_check("syntax $rel", $syntaxOk, $syntaxDetail);
}

// --- 1b. declare(strict_types=1) untuk file class/controller/model/config/routes ---
$strictDirs = ['app', 'config', 'routes'];
foreach ($strictDirs as $d) {
    foreach (hrm_php_files($root . '/' . $d) as $file) {
        $rel = str_replace('\\', '/', substr($file, strlen($root) + 1));
        $head = (string) file_get_contents($file, false, null, 0, 600);
        hrm_check("strict_types $rel", (bool) preg_match('/declare\s*\(\s*strict_types\s*=\s*1\s*\)/', $head));
    }
}
$idx = $root . '/public/index.php';
if (is_file($idx)) {
    $head = (string) file_get_contents($idx, false, null, 0, 600);
    hrm_check('strict_types public/index.php', (bool) preg_match('/declare\s*\(\s*strict_types\s*=\s*1\s*\)/', $head));
}

// --- 1c. Pola deprecated / berisiko PHP 8.6 ---
$badPatterns = [
    'SORT_LOCALE_STRING'      => '/\bSORT_LOCALE_STRING\b/',
    'strftime()'              => '/\bstrftime\s*\(/',
    'utf8_encode()'           => '/\butf8_encode\s*\(/',
    'utf8_decode()'           => '/\butf8_decode\s*\(/',
    'each()'                  => '/(?<![\w$])each\s*\(/',
    'create_function()'       => '/\bcreate_function\s*\(/',
    'money_format()'          => '/\bmoney_format\s*\(/',
    'key_exists() (alias deprecated)' => '/\bkey_exists\s*\(/',
    'interpolasi ${} di string' => '/\$\{[a-zA-Z_]/',
];

// Parameter bertipe tanpa nullable marker di DALAM signature fungsi:
// Type $x = null (tanpa ?Type). Di-scope ke deklarasi fungsi agar tidak
// false-positive pada variabel statis lokal (mis. `static $tabs = null`).
$implicitNullable = '/(?<![?\w\\\\])(?:array|string|int|float|bool|callable|iterable|self|parent|[A-Z][\w\\\\]*)\s+\$\w+\s*=\s*null\b/';
$funcSig = '/function\s*[&*\s]*\w+\s*\((.*?)\)\s*(?::[^\{]+)?\{/s';

// File test sendiri memuat literal pola deprecated → kecualikan dari scan pola
// (tetap di-lint sintaks & strict_types di atas).
$patternFiles = array_filter($files, static fn(string $f) => !str_contains(str_replace('\\', '/', $f), '/tests/'));

foreach ($patternFiles as $file) {
    $rel = str_replace('\\', '/', substr($file, strlen($root) + 1));
    $code = (string) file_get_contents($file);
    // Buang komentar & nowdoc/heredoc kasar agar regex tidak false-positive pada contoh di komentar.
    $codeNoComments = preg_replace('#//[^\n]*|/\*.*?\*/#s', '', $code) ?? $code;

    foreach ($badPatterns as $label => $pattern) {
        if (preg_match($pattern, $codeNoComments)) {
            hrm_check("deprecated[$label] $rel", false, 'pola ditemukan');
        }
    }

    // Implicit nullable hanya diperiksa di dalam kurung signature fungsi.
    if (preg_match_all($funcSig, $codeNoComments, $sigs)) {
        foreach ($sigs[1] as $params) {
            if (preg_match_all($implicitNullable, $params, $m)) {
                $hits = array_unique($m[0]);
                hrm_check("implicit-nullable $rel", false, implode(' | ', array_slice($hits, 0, 3)));
                break; // satu FAIL per file cukup
            }
        }
    }
}
hrm_check('scan pola deprecated selesai', true);
