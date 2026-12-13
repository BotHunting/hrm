<?php
declare(strict_types=1);

namespace App\Core;

/**
 * Render halaman error HTTP terpusat.
 * HTML -> resources/views/errors/error.php (standalone, tanpa CDN).
 * JSON -> {"error":true,"code":..,"message":..,"solution":..} untuk /api & AJAX.
 */
class ErrorHandler
{
    /** Metadata per kode error: [judul, penyebab, solusi[]] */
    private const META = [
        400 => ['Bad Request', 'Permintaan tidak valid atau format data yang dikirim rusak.', [
            'Periksa kembali isian formulir atau parameter URL.',
            'Bersihkan cache browser lalu kirim ulang permintaan.',
        ]],
        401 => ['Unauthorized', 'Anda belum terautentikasi atau sesi login sudah berakhir.', [
            'Silakan masuk (login) terlebih dahulu menggunakan akun pegawai/admin yang valid.',
        ]],
        403 => ['Forbidden', 'Akses ditolak karena hak akses jabatan Anda tidak mencukupi.', [
            'Pastikan akun Anda memiliki role yang sesuai (admin, ceo, atau karyawan).',
            'Hubungi administrator sistem untuk penyesuaian hak akses.',
        ]],
        404 => ['Not Found', 'Halaman, data, atau rute URL yang diminta tidak ditemukan.', [
            'Periksa kembali ejaan alamat URL.',
            'Gunakan menu navigasi di halaman utama atau sidebar.',
            'Pastikan data yang dicari belum dihapus.',
        ]],
        405 => ['Method Not Allowed', 'Metode HTTP (GET/POST) tidak diizinkan untuk rute ini.', [
            'Jangan mengakses endpoint pemrosesan form secara langsung lewat address bar.',
            'Gunakan tombol aksi resmi pada halaman terkait.',
        ]],
        408 => ['Request Timeout', 'Waktu tunggu permintaan ke server telah habis.', [
            'Periksa kestabilan koneksi internet/WiFi lokal Anda.',
            'Muat ulang halaman dan coba lagi.',
        ]],
        419 => ['Page Expired', 'Sesi formulir kedaluwarsa atau token keamanan (CSRF) tidak cocok.', [
            'Kembali ke halaman sebelumnya.',
            'Muat ulang (refresh) halaman untuk memperbarui token keamanan.',
            'Kirim ulang formulir.',
        ]],
        422 => ['Unprocessable Entity', 'Data yang dikirim gagal divalidasi oleh server.', [
            'Periksa kembali kolom input yang wajib diisi.',
            'Periksa format tanggal, angka, atau ekstensi file yang diunggah.',
        ]],
        429 => ['Too Many Requests', 'Terlalu banyak permintaan dalam waktu singkat.', [
            'Tunggu beberapa saat (1–2 menit) sebelum mencoba lagi.',
            'Login kembali bila sesi Anda terputus.',
        ]],
        500 => ['Internal Server Error', 'Terjadi kesalahan internal pada server atau query database.', [
            'Muat ulang halaman beberapa saat lagi.',
            'Bila terus berulang, periksa log error PHP/Apache.',
            'Pastikan struktur tabel database sim_hrm sudah sesuai.',
        ]],
        502 => ['Bad Gateway', 'Server penghubung menerima respons yang tidak valid.', [
            'Periksa layanan web server (Apache/Nginx/PHP-FPM) di server agar berjalan normal.',
            'Muat ulang halaman.',
        ]],
        503 => ['Service Unavailable', 'Layanan sedang dalam pemeliharaan atau kelebihan beban.', [
            'Tunggu beberapa menit hingga proses pemeliharaan selesai.',
            'Akses kembali halaman ini.',
        ]],
        504 => ['Gateway Timeout', 'Waktu tunggu respons dari server telah habis.', [
            'Pastikan layanan database MySQL/MariaDB aktif dan responsif.',
            'Coba muat ulang halaman.',
        ]],
    ];

    /** Ambil metadata error untuk suatu kode. */
    public static function meta(int $code): array
    {
        return self::META[$code] ?? [
            'HTTP Error',
            'Terjadi kesalahan pada server.',
            ['Muat ulang halaman.', 'Bila berulang, hubungi administrator sistem.'],
        ];
    }

    public static function wantsJson(): bool
    {
        return str_starts_with(request_path(), '/api')
            || str_contains($_SERVER['HTTP_ACCEPT'] ?? '', 'application/json');
    }

    public static function render(int $code, ?string $message = null, ?\Throwable $e = null): never
    {
        http_response_code($code);
        [$title, $cause, $solutions] = self::meta($code);

        if (self::wantsJson()) {
            header('Content-Type: application/json; charset=utf-8');
            echo json_encode([
                'error'    => true,
                'code'     => $code,
                'title'    => $title,
                'message'  => $message ?? $cause,
                'solution' => $solutions,
            ]);
            exit;
        }

        $debug = (bool) ($GLOBALS['app_debug'] ?? false);
        $viewFile = dirname(__DIR__, 2) . '/resources/views/errors/error.php';
        extract([
            'code'      => $code,
            'title'     => $title,
            'cause'     => $cause,
            'message'   => $message,
            'solutions' => $solutions,
            'debug'     => $debug,
            'exception' => $e,
        ], EXTR_SKIP);
        require $viewFile;
        exit;
    }
}
