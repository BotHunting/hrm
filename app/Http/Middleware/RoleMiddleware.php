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
            \render_error(403, 'Akses ditolak: jabatan "' . ($jabatan ?? 'tidak diketahui') . '" tidak memiliki izin untuk halaman ini.');
        }
        return true;
    }
}
