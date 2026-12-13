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
    http_response_code(500);
    if (!empty($appConfig['debug'])) {
        echo '<h1>Application Error</h1><pre>' . e($e->getMessage()) . "\n" . e($e->getTraceAsString()) . '</pre>';
    } else {
        echo '500 - Terjadi kesalahan pada server. Silakan coba beberapa saat lagi.';
    }
}
