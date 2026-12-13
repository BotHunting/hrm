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
            'pesan' => $_SESSION['pesan'] ?? '',
        ]);
        unset($_SESSION['pesan']);
    }

    public function editForm(): void
    {
        $username = (string) ($_SESSION['username'] ?? '');
        $idKaryawan = Karyawan::idByUsername($username);
        $karyawan = $idKaryawan ? Karyawan::find($idKaryawan) : null;

        $this->view('karyawan/edit', [
            'title' => 'Edit Profil',
            'active' => 'profil',
            'karyawan' => $karyawan,
            'jabatan_options' => Karyawan::jabatanList(),
            'formAction' => 'profil',
            'cancelUrl' => 'profil',
            'pesan' => $_SESSION['pesan'] ?? '',
        ]);
        unset($_SESSION['pesan']);
    }

    public function update(): void
    {
        $username = (string) ($_SESSION['username'] ?? '');
        $idKaryawan = Karyawan::idByUsername($username);
        if (!$idKaryawan) {
            $this->redirect('/profil');
        }
        (new KaryawanController())->update($idKaryawan);
    }
}
