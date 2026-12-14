<?php
declare(strict_types=1);
/**
 * Test 2 — Audit keamanan statis: proteksi middleware rute, CSRF form, aset.
 */

$root = dirname(__DIR__);
require_once __DIR__ . '/lib.php';

echo "== Security audit statis ==\n";

// ---------- 2a. routes/web.php: rute internal & mutasi wajib 'auth' ----------
$routesFile = $root . '/routes/web.php';
$code = (string) file_get_contents($routesFile);

// Path publik (tanpa auth). '/' hanya exact — bukan prefix.
$publicPaths = [
    '/', '/about', '/tentang', '/testimonials', '/portfolio', '/galery',
    '/blog', '/contact', '/login', '/logout',
];
$publicPostPaths = ['/login', '/contact'];

$isPublic = static function (string $path) use ($publicPaths): bool {
    foreach ($publicPaths as $pub) {
        if ($path === $pub) {
            return true;
        }
        // '/blog/{slug}' publik karena diawali '/blog/'
        if ($pub !== '/' && str_starts_with($path, $pub . '/')) {
            return true;
        }
    }
    return false;
};

preg_match_all(
    '/\$router->(get|post|put|delete|patch)\(\s*[\'"]([^\'"]+)[\'"]\s*,(.*?)(?=;\s*(?:\n|$))/s',
    $code,
    $matches,
    PREG_SET_ORDER
);

$routeCount = 0;
foreach ($matches as $m) {
    $method = strtoupper($m[1]);
    $path = $m[2];
    $stmt = $m[3];
    $routeCount++;
    $hasAuth = str_contains($stmt, "'auth'") || str_contains($stmt, '"auth"');
    $isMutating = in_array($method, ['POST', 'PUT', 'DELETE', 'PATCH'], true);

    if ($isMutating) {
        $allowedPublic = in_array($path, $publicPostPaths, true);
        hrm_check("route $method $path auth+csrf-context", $hasAuth || $allowedPublic,
            $hasAuth ? '' : 'tidak ada middleware auth');
    } else {
        hrm_check("route GET $path", $hasAuth || $isPublic($path),
            ($hasAuth || $isPublic($path)) ? '' : 'rute internal tanpa auth');
    }
}
hrm_check("total rute terdaftar > 0", $routeCount > 30, "hanya $routeCount rute");

// ---------- 2b. Semua form POST di views wajib csrf_field() ----------
$viewFiles = hrm_php_files($root . '/resources/views');
$formCount = 0;
$csrfMissing = [];
foreach ($viewFiles as $file) {
    $html = (string) file_get_contents($file);
    foreach (hrm_form_tags($html) as $ft) {
        if (!preg_match('/method\s*=\s*["\']?post["\']?/i', $ft['tag'])) {
            continue; // bukan POST (GET/default) → tidak wajib CSRF
        }
        $formCount++;
        // cari </form> penutup setelah tag pembuka
        $endPos = stripos($html, '</form>', $ft['end']);
        $block = $endPos === false ? substr($html, $ft['pos']) : substr($html, $ft['pos'], $endPos - $ft['pos']);
        if (!str_contains($block, 'csrf_field()')) {
            $rel = str_replace('\\', '/', substr($file, strlen($root) + 1));
            $csrfMissing[] = "$rel @offset {$ft['pos']}";
        }
    }
}
hrm_check("form POST tanpa csrf_field(): 0", $csrfMissing === [], implode('; ', $csrfMissing));
hrm_check("form POST ditemukan > 0", $formCount > 10, "hanya $formCount");

// ---------- 2c. Referensi aset gambar/css/js di views harus ada filenya ----------
$assetRefs = [];
foreach ($viewFiles as $file) {
    $code = (string) file_get_contents($file);
    // url('assets/...'), asset('...'), src="...assets/...", href="...assets/..."
    if (preg_match_all('#(?:url\(|asset\()?[\'"]?(assets/[A-Za-z0-9_\\/.\\-]+\.(?:png|jpe?g|gif|webp|svg|css|js|ico|woff2?|ttf))[\'")]?#i', $code, $mm)) {
        foreach ($mm[1] as $ref) {
            $assetRefs[$ref] = true;
        }
    }
}
$missingAssets = [];
foreach (array_keys($assetRefs) as $ref) {
    $ref = strtok($ref, "'\"?)"); // buang query string bila ada
    if ($ref === false || $ref === '') {
        continue;
    }
    $path = $root . '/public/' . ltrim($ref, '/');
    // Abaikan placeholder dinamis seperti {id} atau ${}
    if (str_contains($ref, '{') || str_contains($ref, '$')) {
        continue;
    }
    if (!is_file($path)) {
        $missingAssets[] = $ref;
    }
}
hrm_check('referensi aset hilang: 0', $missingAssets === [], implode('; ', array_slice($missingAssets, 0, 10)));
hrm_check('referensi aset dicek > 0', count($assetRefs) > 5, 'hanya ' . count($assetRefs));

// ---------- 2d. Direktori gambar modul wajib ada ----------
foreach (['team', 'blog', 'portfolio', 'testimonials', 'pp'] as $dir) {
    hrm_check("dir public/assets/img/$dir", is_dir($root . "/public/assets/img/$dir"));
}
