<?php
declare(strict_types=1);
/**
 * Front Controller — SIM HRM
 * Seluruh request web diarahkan ke file ini.
 */

$root = dirname(__DIR__);

// --- Autoloading: Composer bila ada, fallback PSR-4 native ---
if (is_file($root . '/vendor/autoload.php')) {
    require $root . '/vendor/autoload.php';
} else {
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
}

// --- Bootstrap ---
$appConfig = require $root . '/config/app.php';
date_default_timezone_set($appConfig['timezone']);

/*
 * Deteksi base path aplikasi dari SCRIPT_NAME:
 *   /index.php                -> ''        (virtual host / domain root)
 *   /hrm/public/index.php     -> '/hrm'   (subfolder XAMPP/Laragon)
 *   /public/index.php         -> ''       (docroot = public/)
 */
$scriptName = str_replace('\\', '/', (string) ($_SERVER['SCRIPT_NAME'] ?? ''));
$basePath   = rtrim(dirname($scriptName), '/');
if (basename($basePath) === 'public') {
    $basePath = dirname($basePath);
}
$basePath = ($basePath === '.' || $basePath === '/' || $basePath === '\\') ? '' : $basePath;
$GLOBALS['base_path'] = $basePath;
$GLOBALS['app_debug'] = !empty($appConfig['debug']);

// --- Pengaturan sesi yang aman (sebelum session_start) ---
$isHttps = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
    || (($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '') === 'https');
ini_set('session.use_strict_mode', '1');
ini_set('session.use_only_cookies', '1');
ini_set('session.cookie_httponly', '1');
ini_set('session.cookie_samesite', 'Lax');
if ($isHttps) {
    ini_set('session.cookie_secure', '1');
}
session_start();

require_once $root . '/app/Core/helpers.php';

use App\Core\Router;

$router = new Router();
require $root . '/routes/web.php';

$method = $_SERVER['REQUEST_METHOD'] ?? 'GET';
$uri    = $_SERVER['REQUEST_URI'] ?? '/';

try {
    $router->dispatch($method, $uri);
} catch (\Throwable $e) {
    error_log('[SIM-HRM] ' . $e->getMessage() . ' @ ' . $e->getFile() . ':' . $e->getLine());
    \render_error(500, null, $e);
}
