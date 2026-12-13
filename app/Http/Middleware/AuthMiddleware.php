<?php
declare(strict_types=1);

namespace App\Http\Middleware;

class AuthMiddleware
{
    /**
     * Pastikan pengguna sudah login.
     * Return false bila sudah menangani response (redirect ke login).
     */
    public static function check(): bool
    {
        if (empty($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true) {
            if (self::wantsJson()) {
                http_response_code(401);
                header('Content-Type: application/json; charset=utf-8');
                echo json_encode(['error' => 'Unauthorized']);
            } else {
                header('Location: ' . url('login'));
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
