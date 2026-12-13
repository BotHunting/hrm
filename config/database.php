<?php
declare(strict_types=1);
// Konfigurasi koneksi database PDO.
// Prioritas: environment variable > default lokal (sesuaikan DB_USER/DB_PASS).
$env = static function (string $key, string $default = ''): string {
    $v = getenv($key);
    return ($v === false || $v === '') ? $default : $v;
};

// Di production, kredensial DB wajib via environment variable.
if (getenv('APP_ENV') === 'production'
    && ($env('DB_USER', '') === '' || $env('DB_PASS', '') === '')) {
    throw new \RuntimeException('APP_ENV=production mewajibkan DB_USER dan DB_PASS di-set via environment variable.');
}

return [
    'driver'   => 'mysql',
    'host'     => $env('DB_HOST', 'localhost'),
    'port'     => $env('DB_PORT', '3306'),
    'database' => $env('DB_NAME', 'sim_hrm'),
    'username' => $env('DB_USER', 'root'),
    'password' => $env('DB_PASS', ''),
    'charset'  => 'utf8mb4',
    'options'  => [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES   => false,
    ],
];
