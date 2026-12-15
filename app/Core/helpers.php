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
    /** Ambil input POST terakhir untuk repopulate form (bertahan 1 redirect). */
    function old(string $key, $default = '')
    {
        $old = $_SESSION['_old'] ?? null;
        if (is_array($old) && ($old['_exp'] ?? 0) > time() && array_key_exists($key, $old)) {
            return $old[$key];
        }
        return $_POST[$key] ?? $default;
    }
}

if (!function_exists('flash_old_input')) {
    /** Simpan $_POST (tanpa field sensitif) ke sesi untuk old(). */
    function flash_old_input(): void
    {
        $data = $_POST;
        foreach (array_keys($data) as $k) {
            if (preg_match('/pass|token|csrf|secret/i', (string) $k)) {
                unset($data[$k]);
            }
        }
        $data['_exp'] = time() + 60; // berlaku 1 menit — hanya untuk redirect validasi-gagal
        $_SESSION['_old'] = $data;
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

if (!function_exists('bulan_ke_int')) {
    /**
     * Normalisasi bulan ke int 1-12.
     * Menerima int/string angka ('3'), nama Indonesia ('Januari'..'Desember'),
     * nama Inggris ('January'..'December'), atau singkatan ('Jan','Feb', dst).
     * Return 0 bila tidak dikenali.
     */
    function bulan_ke_int($bulan): int
    {
        if (is_int($bulan) || (is_string($bulan) && ctype_digit($bulan))) {
            $n = (int) $bulan;
            return ($n >= 1 && $n <= 12) ? $n : 0;
        }
        $nama = strtolower(trim((string) $bulan));
        if ($nama === '') {
            return 0;
        }
        $id = ['januari','februari','maret','april','mei','juni','juli','agustus','september','oktober','november','desember'];
        $en = ['january','february','march','april','may','june','july','august','september','october','november','december'];
        $idSingkat = ['jan','feb','mar','apr','mei','jun','jul','agu','ags','sep','okt','nov','des'];
        $enSingkat = ['jan','feb','mar','apr','may','jun','jul','aug','sep','oct','nov','dec'];
        foreach ([$id, $en] as $i => $list) {
            $pos = array_search($nama, $list, true);
            if ($pos !== false) {
                return $pos + 1;
            }
        }
        foreach ([$idSingkat, $enSingkat] as $list) {
            $pos = array_search($nama, $list, true);
            if ($pos !== false) {
                return $pos + 1;
            }
        }
        return 0;
    }
}

if (!function_exists('bulan_label')) {
    /** Nama bulan Bahasa Indonesia untuk int/nama bulan apa pun. */
    function bulan_label($bulan): string
    {
        static $nama = [
            1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
            5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
            9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember',
        ];
        $n = bulan_ke_int($bulan);
        return $n > 0 ? $nama[$n] : (string) $bulan;
    }
}

if (!function_exists('periode_label')) {
    /** Label periode "Januari 2024" yang tahan terhadap penyimpanan bulan campuran. */
    function periode_label($bulan, $tahun): string
    {
        return bulan_label($bulan) . ' ' . (int) $tahun;
    }
}

if (!function_exists('tanggal_label')) {
    /** Format tanggal "14 Des 2026" dari 'YYYY-MM-DD'/'YYYY-MM-DD HH:MM:SS'. */
    function tanggal_label($date): string
    {
        $ts = is_string($date) || is_int($date) ? strtotime((string) $date) : false;
        if ($ts === false) {
            return (string) $date;
        }
        static $bln = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];
        return date('j', $ts) . ' ' . $bln[((int) date('n', $ts)) - 1] . ' ' . date('Y', $ts);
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
