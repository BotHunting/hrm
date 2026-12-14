<?php
declare(strict_types=1);

namespace App\Http\Controllers;

use App\Core\Controller;
use App\Models\Karyawan;
use App\Models\Pengguna;

class PenggunaController extends Controller
{
    protected ?string $layout = 'layouts/dashboard';
    private const JABATAN_VALID = ['admin', 'ceo', 'karyawan'];

    /** Jabatan baru valid & sesuai hak sesi (hanya admin boleh memberi 'admin'). */
    private function jabatanDiizinkan(string $jabatan): bool
    {
        if (!in_array($jabatan, self::JABATAN_VALID, true)) {
            return false;
        }
        return $jabatan !== 'admin' || (string) ($_SESSION['jabatan'] ?? '') === 'admin';
    }

    /** Non-admin tidak boleh mengubah/menghapus akun yang ber-jabatan admin. */
    private function targetAdminTerlarang(string $idKaryawan): bool
    {
        if ((string) ($_SESSION['jabatan'] ?? '') === 'admin') {
            return false;
        }
        $target = Pengguna::findByIdKaryawan($idKaryawan);
        return $target !== null && $target['jabatan'] === 'admin';
    }

    public function index(): void
    {
        $this->view('pengguna/index', [
            'title' => 'Pengguna',
            'active' => 'pengguna',
            'pengguna' => Pengguna::all(),
            'pesan' => $_SESSION['pesan'] ?? '',
        ]);
        unset($_SESSION['pesan']);
    }

    public function create(): void
    {
        $this->view('pengguna/create', [
            'title' => 'Tambah Pengguna',
            'active' => 'pengguna',
            'karyawan' => Karyawan::all(),
            'pesan' => '',
        ]);
    }

    public function store(): void
    {
        if (!csrf_verify()) {
            $this->redirect('/pengguna/tambah');
        }
        $idKaryawan = trim((string) ($_POST['id_karyawan'] ?? ''));
        $nama = trim((string) ($_POST['nama_pengguna'] ?? ''));
        $password = (string) ($_POST['password'] ?? '');
        $jabatan = (string) ($_POST['jabatan'] ?? 'karyawan');

        if (!$this->jabatanDiizinkan($jabatan)) {
            $this->view('pengguna/create', [
                'title' => 'Tambah Pengguna',
                'active' => 'pengguna',
                'karyawan' => Karyawan::all(),
                'pesan' => 'Jabatan tidak valid atau di luar wewenang Anda.',
            ]);
            return;
        }

        if ($idKaryawan === '' || $nama === '' || $password === '') {
            $this->view('pengguna/create', [
                'title' => 'Tambah Pengguna',
                'active' => 'pengguna',
                'karyawan' => Karyawan::all(),
                'pesan' => 'Semua field wajib diisi.',
            ]);
            return;
        }

        if (strlen($password) < 8) {
            $this->view('pengguna/create', [
                'title' => 'Tambah Pengguna',
                'active' => 'pengguna',
                'karyawan' => Karyawan::all(),
                'pesan' => 'Password minimal 8 karakter.',
            ]);
            return;
        }

        if (Pengguna::findByIdKaryawan($idKaryawan)) {
            $this->view('pengguna/create', [
                'title' => 'Tambah Pengguna',
                'active' => 'pengguna',
                'karyawan' => Karyawan::all(),
                'pesan' => 'Pengguna untuk ID karyawan tersebut sudah ada.',
            ]);
            return;
        }

        Pengguna::create($idKaryawan, $nama, $password, $jabatan);
        $_SESSION['pesan'] = 'Pengguna berhasil ditambahkan.';
        $this->redirect('/pengguna');
    }

    public function edit(string $id): void
    {
        $pengguna = Pengguna::findByIdKaryawan($id);
        $this->view('pengguna/edit', [
            'title' => 'Edit Pengguna',
            'active' => 'pengguna',
            'pengguna' => $pengguna,
            'pesan' => $_SESSION['pesan'] ?? '',
        ]);
        unset($_SESSION['pesan']);
    }

    public function update(string $id): void
    {
        if (!csrf_verify()) {
            $this->redirect('/pengguna/edit/' . $id);
        }
        $pengguna = Pengguna::findByIdKaryawan($id);
        if (!$pengguna || $this->targetAdminTerlarang($id)) {
            $this->redirect('/pengguna');
        }
        $nama = trim((string) ($_POST['nama_pengguna'] ?? ''));
        $password = (string) ($_POST['password'] ?? '');
        $jabatan = (string) ($_POST['jabatan'] ?? $pengguna['jabatan']);

        if (!$this->jabatanDiizinkan($jabatan)) {
            render_error(403, 'Jabatan tidak valid atau di luar wewenang Anda.');
        }

        if ($password === '') {
            $this->view('pengguna/edit', [
                'title' => 'Edit Pengguna',
                'active' => 'pengguna',
                'pengguna' => $pengguna,
                'pesan' => 'Password wajib diisi.',
            ]);
            return;
        }

        if (strlen($password) < 8) {
            $this->view('pengguna/edit', [
                'title' => 'Edit Pengguna',
                'active' => 'pengguna',
                'pengguna' => $pengguna,
                'pesan' => 'Password minimal 8 karakter.',
            ]);
            return;
        }

        Pengguna::update($id, $nama, $password, $jabatan);
        $_SESSION['pesan'] = 'Informasi pengguna berhasil diperbarui.';
        $this->redirect('/pengguna');
    }

    public function confirmDelete(string $id): void
    {
        $pengguna = Pengguna::findByIdKaryawan($id);
        $this->view('pengguna/delete', [
            'title' => 'Hapus Pengguna',
            'active' => 'pengguna',
            'pengguna' => $pengguna,
            'pesan' => '',
        ]);
    }

    public function destroy(string $id): void
    {
        if (!csrf_verify()) {
            $this->redirect('/pengguna');
        }
        // Cegah hapus akun sendiri & non-admin menghapus akun admin.
        if ($id === (string) ($_SESSION['id_pengguna'] ?? '') || $this->targetAdminTerlarang($id)) {
            render_error(403, 'Anda tidak dapat menghapus akun ini.');
        }
        Pengguna::delete($id);
        $_SESSION['pesan'] = 'Pengguna berhasil dihapus.';
        $this->redirect('/pengguna');
    }
}
