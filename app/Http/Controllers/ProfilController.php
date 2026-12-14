<?php
declare(strict_types=1);

namespace App\Http\Controllers;

use App\Core\Controller;
use App\Models\Karyawan;
use App\Models\Pengguna;

class ProfilController extends Controller
{
    protected ?string $layout = 'layouts/dashboard';
    public function index(): void
    {
        $username = (string) ($_SESSION['username'] ?? '');
        $idKaryawan = Karyawan::idByUsername($username);
        $karyawan = $idKaryawan ? Karyawan::find($idKaryawan) : null;

        if (!$karyawan) {
            $this->view('profil/index', [
                'title' => 'Profil',
                'active' => 'profil',
                'karyawan' => null,
                'pesan' => 'Data karyawan tidak ditemukan untuk akun Anda.',
            ]);
            return;
        }

        $this->view('profil/index', [
            'title' => 'Profil',
            'active' => 'profil',
            'karyawan' => $karyawan,
            'foto' => Karyawan::fotoUrl($karyawan),
            'role' => (string) ($_SESSION['jabatan'] ?? 'karyawan'),
            'pesan' => $_SESSION['pesan'] ?? '',
            'error' => $_SESSION['profil_error'] ?? '',
        ]);
        unset($_SESSION['pesan'], $_SESSION['profil_error']);
    }

    public function editForm(): void
    {
        $username = (string) ($_SESSION['username'] ?? '');
        $idKaryawan = Karyawan::idByUsername($username);
        $karyawan = $idKaryawan ? Karyawan::find($idKaryawan) : null;

        if (!$karyawan) {
            $this->redirect('/profil');
        }

        $this->view('profil/edit', [
            'title' => 'Edit Profil',
            'active' => 'profil',
            'karyawan' => $karyawan,
            'foto' => Karyawan::fotoUrl($karyawan),
            'role' => (string) ($_SESSION['jabatan'] ?? 'karyawan'),
            'jabatan_options' => in_array(($_SESSION['jabatan'] ?? ''), ['admin', 'ceo'], true)
                ? Karyawan::jabatanList() : [],
            'pesan' => $_SESSION['pesan'] ?? '',
            'error' => $_SESSION['profil_error'] ?? '',
        ]);
        unset($_SESSION['pesan'], $_SESSION['profil_error']);
    }

    /** POST /profil/password — ubah password mandiri untuk semua role. */
    public function password(): void
    {
        if (!csrf_verify()) {
            $this->redirect('/profil');
        }
        $idKaryawan = (string) ($_SESSION['id_pengguna'] ?? '');
        $user = $idKaryawan !== '' ? Pengguna::findByIdKaryawan($idKaryawan) : null;
        if (!$user) {
            $_SESSION['profil_error'] = 'Akun pengguna tidak ditemukan.';
            $this->redirect('/profil');
        }

        $lama = (string) ($_POST['password_lama'] ?? '');
        $baru = (string) ($_POST['password_baru'] ?? '');
        $konfirmasi = (string) ($_POST['konfirmasi_password'] ?? '');

        $gagal = null;
        if (!password_verify($lama, (string) $user['password'])) {
            $gagal = 'Password saat ini salah.';
        } elseif (strlen($baru) < 8) {
            $gagal = 'Password baru minimal 8 karakter.';
        } elseif ($baru === $lama) {
            $gagal = 'Password baru tidak boleh sama dengan password saat ini.';
        } elseif ($baru !== $konfirmasi) {
            $gagal = 'Konfirmasi password baru tidak cocok.';
        }

        if ($gagal !== null) {
            $_SESSION['profil_error'] = $gagal;
            $this->redirect('/profil');
        }

        Pengguna::updatePassword($idKaryawan, $baru);
        session_regenerate_id(true);
        $_SESSION['pesan'] = 'Password berhasil diubah. Gunakan password baru pada login berikutnya.';
        $this->redirect('/profil');
    }

    public function update(): void
    {
        $username = (string) ($_SESSION['username'] ?? '');
        $idKaryawan = Karyawan::idByUsername($username);
        if (!$idKaryawan) {
            $this->redirect('/profil');
        }
        // Self-service: hak edit field mengikuti role session (diverifikasi ulang di KaryawanController::update).
        (new KaryawanController())->update($idKaryawan, (string) ($_SESSION['jabatan'] ?? 'karyawan'));
    }
}
