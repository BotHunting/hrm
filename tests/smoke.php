<?php
declare(strict_types=1);
/**
 * Smoke test untuk fungsi murni (tanpa database).
 * Jalankan: php tests/smoke.php
 */

$root = dirname(__DIR__);
$GLOBALS['base_path'] = '';
$GLOBALS['app_debug'] = false;

spl_autoload_register(static function (string $class) use ($root): void {
    $prefix = 'App\\';
    if (!str_starts_with($class, $prefix)) {
        return;
    }
    $file = $root . '/app/' . str_replace('\\', '/', substr($class, strlen($prefix))) . '.php';
    if (is_file($file)) {
        require $file;
    }
});

require_once $root . '/app/Core/helpers.php';

$pass = 0;
$fail = 0;

function check(string $name, bool $cond): void
{
    global $pass, $fail;
    if ($cond) {
        $pass++;
        echo "  PASS  $name\n";
    } else {
        $fail++;
        echo "  FAIL  $name\n";
    }
}

echo "== helpers ==\n";
check('e() escape HTML', e('<b>"x"</b>') === '&lt;b&gt;&quot;x&quot;&lt;/b&gt;');
check('e() null aman', e(null) === '');
check('url() prefix slash', url('karyawan') === '/karyawan');
check('url() base path', (function () { $GLOBALS['base_path'] = '/hrm'; $r = url('blog'); $GLOBALS['base_path'] = ''; return $r === '/hrm/blog'; })());
check('asset()', asset('css/style.css') === '/assets/css/style.css');
check('request_path() strip query', request_path() === '/');

echo "== Blog::slugify ==\n";
check('slugify judul', \App\Models\Blog::slugify('Halo Dunia!') === 'halo-dunia');
check('slugify transliterasi', \App\Models\Blog::slugify('Kegiatan & Perayaan') === 'kegiatan-perayaan');
check('slugify kosong fallback', \App\Models\Blog::slugify('!!!') === 'artikel');
check('slugify unik suffix logic ada', method_exists(\App\Models\Blog::class, 'generateSlug'));

echo "== ErrorHandler metadata ==\n";
check('meta 404 ada', \App\Core\ErrorHandler::meta(404)[0] === 'Not Found');
check('meta 500 punya solusi', count(\App\Core\ErrorHandler::meta(500)[2]) > 0);
check('meta kode asing fallback', \App\Core\ErrorHandler::meta(999)[0] === 'HTTP Error');

echo "\nHasil: $pass passed, $fail failed\n";
exit($fail > 0 ? 1 : 0);
