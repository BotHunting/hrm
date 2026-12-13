<?php
declare(strict_types=1);

namespace App\Http\Middleware;

class RoleMiddleware
{
    /**
     * Pastikan jabatan session ada di daftar role yang diizinkan.
     * $roles contoh: ['admin','ceo']
     */
    public static function check(array $roles): bool
    {
        $jabatan = $_SESSION['jabatan'] ?? null;
        if ($jabatan === null || !in_array($jabatan, $roles, true)) {
            if (self::wantsJson()) {
                http_response_code(403);
                header('Content-Type: application/json; charset=utf-8');
                echo json_encode(['error' => 'Forbidden']);
            } else {
                http_response_code(403);
                echo '403 - Akses ditolak untuk jabatan Anda.';
            }
            return false;
        }
        return true;
    }

    private static function wantsJson(): bool
    {
        return str_starts_with(request_path(), '/api')
            || str_contains($_SERVER['HTTP_ACCEPT'] ?? '', 'application/json');
    }
}
