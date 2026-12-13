<?php
declare(strict_types=1);

namespace App\Http\Controllers;

use App\Core\Controller;
use App\Models\Pengguna;

class AuthController extends Controller
{
    public function showLogin(): void
    {
        if (!empty($_SESSION['logged_in']) && $_SESSION['logged_in'] === true) {
            $this->redirect(match ($_SESSION['jabatan'] ?? '') {
                'admin', 'ceo' => '/karyawan',
                'karyawan'     => '/absensi',
                default        => '/profil',
            });
        }
        $this->view('auth/login', ['error' => $_SESSION['login_error'] ?? ''], null);
        unset($_SESSION['login_error']);
    }

    /** Maks percobaan login gagal sebelum lockout sementara. */
    private const MAX_ATTEMPTS = 5;
    private const LOCKOUT_SECONDS = 300; // 5 menit

    public function login(): void
    {
        if (!csrf_verify()) {
            $_SESSION['login_error'] = 'Sesi tidak valid, coba lagi.';
            $this->redirect('/login');
        }

        $username = trim((string) ($_POST['username'] ?? ''));
        $password = (string) ($_POST['password'] ?? '');

        // Rate limiting: kunci login sementara setelah terlalu banyak gagal (per username + IP).
        $attemptKey = 'login_attempts_' . hash('sha256', strtolower($username) . '|' . ($_SERVER['REMOTE_ADDR'] ?? ''));
        $attempts = (int) ($_SESSION[$attemptKey] ?? 0);
        $lockUntil = (int) ($_SESSION[$attemptKey . '_until'] ?? 0);
        if ($attempts >= self::MAX_ATTEMPTS && time() < $lockUntil) {
            $wait = (int) ceil(($lockUntil - time()) / 60);
            $_SESSION['login_error'] = "Terlalu banyak percobaan login gagal. Coba lagi dalam {$wait} menit.";
            $this->redirect('/login');
        }
        if ($attempts >= self::MAX_ATTEMPTS && time() >= $lockUntil) {
            // Lockout habis — reset counter
            unset($_SESSION[$attemptKey], $_SESSION[$attemptKey . '_until']);
            $attempts = 0;
        }

        $user = $username !== '' ? Pengguna::findByUsername($username) : null;

        if ($user && password_verify($password, $user['password'])) {
            unset($_SESSION[$attemptKey], $_SESSION[$attemptKey . '_until']);
            session_regenerate_id(true);
            $_SESSION['logged_in']    = true;
            $_SESSION['id_pengguna']  = $user['id_karyawan'];
            $_SESSION['username']     = $user['nama_pengguna'];
            $_SESSION['jabatan']      = $user['jabatan'];
            // Admin/CEO langsung ke menu utama Karyawan; role lain ke menu pertama yang diizinkan.
            $this->redirect(match ($user['jabatan']) {
                'admin', 'ceo' => '/karyawan',
                'karyawan'     => '/absensi',
                default        => '/profil',
            });
        }

        // Catat percobaan gagal; picu lockout setelah MAX_ATTEMPTS.
        $attempts++;
        $_SESSION[$attemptKey] = $attempts;
        if ($attempts >= self::MAX_ATTEMPTS) {
            $_SESSION[$attemptKey . '_until'] = time() + self::LOCKOUT_SECONDS;
            $_SESSION['login_error'] = 'Terlalu banyak percobaan login gagal. Akun dikunci sementara 5 menit.';
        } else {
            $_SESSION['login_error'] = $user
                ? 'Password yang Anda masukkan salah.'
                : 'Username tidak ditemukan.';
        }
        $this->redirect('/login');
    }

    public function logout(): void
    {
        $_SESSION = [];
        if (ini_get('session.use_cookies')) {
            $p = session_get_cookie_params();
            setcookie(session_name(), '', time() - 42000, $p['path'], $p['domain'], $p['secure'], $p['httponly']);
        }
        session_destroy();
        $this->redirect('/');
    }
}
