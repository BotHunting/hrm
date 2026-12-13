<?php
declare(strict_types=1);
// Helper global untuk view, escaping, dan redirect.

if (!function_exists('e')) {
    /** Escape output HTML (anti-XSS). */
    function e($value): string
    {
        return htmlspecialchars((string) ($value ?? ''), ENT_QUOTES, 'UTF-8');
    }
}

if (!function_exists('url')) {
    /** Bangun URL relatif terhadap base path aplikasi. */
    function url(string $path = ''): string
    {
        $base = rtrim($GLOBALS['base_path'] ?? '', '/');
        $path = '/' . ltrim($path, '/');
        return $base . $path;
    }
}

if (!function_exists('asset')) {
    /** URL asset statis di public/assets/. */
    function asset(string $path = ''): string
    {
        return url('assets/' . ltrim($path, '/'));
    }
}

if (!function_exists('request_path')) {
    /** Path request tanpa base path & tanpa query string. */
    function request_path(): string
    {
        $uri  = (string) ($_SERVER['REQUEST_URI'] ?? '/');
        $path = '/' . trim((string) (parse_url($uri, PHP_URL_PATH) ?: '/'), '/');
        $base = rtrim($GLOBALS['base_path'] ?? '', '/');
        if ($base !== '' && (str_starts_with($path, $base . '/') || $path === $base)) {
            $path = '/' . trim(substr($path, strlen($base)), '/');
        }
        if (str_starts_with($path, '/public/')) {
            $path = '/' . trim(substr($path, strlen('/public')), '/');
        }
        return $path === '' ? '/' : $path;
    }
}

if (!function_exists('redirect')) {
    function redirect(string $path): void
    {
        header('Location: ' . url($path));
        exit;
    }
}

if (!function_exists('old')) {
    /** Ambil input POST terakhir untuk repopulate form. */
    function old(string $key, $default = '')
    {
        return $_POST[$key] ?? $default;
    }
}

if (!function_exists('csrf_token')) {
    function csrf_token(): string
    {
        if (empty($_SESSION['_csrf'])) {
            $_SESSION['_csrf'] = bin2hex(random_bytes(32));
        }
        return $_SESSION['_csrf'];
    }
}

if (!function_exists('csrf_field')) {
    function csrf_field(): string
    {
        return '<input type="hidden" name="_csrf" value="' . csrf_token() . '">';
    }
}

if (!function_exists('csrf_verify')) {
    function csrf_verify(): bool
    {
        $token = $_POST['_csrf'] ?? '';
        $valid = is_string($token) && !empty($_SESSION['_csrf'])
            && hash_equals($_SESSION['_csrf'], $token);
        if (!$valid) {
            \App\Core\ErrorHandler::render(419, 'Token keamanan formulir tidak valid atau sesi telah kedaluwarsa.');
        }
        return true;
    }
}

if (!function_exists('render_error')) {
    /** Render halaman error HTTP terpusat (lihat app/Core/ErrorHandler.php). */
    function render_error(int $code, ?string $message = null, ?\Throwable $e = null): never
    {
        \App\Core\ErrorHandler::render($code, $message, $e);
    }
}

if (!function_exists('is_valid_image')) {
    /**
     * Verifikasi file upload benar-benar gambar (bukan PHP/script ber-ekstensi palsu).
     * Cek magic bytes via getimagesize() pada tmp file.
     */
    function is_valid_image(string $tmpPath): bool
    {
        if ($tmpPath === '' || !is_uploaded_file($tmpPath)) {
            return false;
        }
        return @getimagesize($tmpPath) !== false;
    }
}

if (!function_exists('nav_tabs')) {
    /** Daftar menu yang boleh diakses jabatan session saat ini. */
    function nav_tabs(): array
    {
        static $tabs = null;
        if ($tabs === null) {
            $menuFile = dirname(__DIR__, 2) . '/resources/views/layouts/menu.php';
            if (is_file($menuFile)) {
                require_once $menuFile;
            }
            $jabatan = $_SESSION['jabatan'] ?? 'karyawan';
            $tabs = function_exists('nav_menu') ? nav_menu($jabatan) : [];
        }
        return $tabs;
    }
}
