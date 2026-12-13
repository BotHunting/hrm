<?php
declare(strict_types=1);

namespace App\Http\Controllers;

use App\Core\Controller;
use App\Models\Karyawan;
use App\Models\Pengguna;

class PenggunaController extends Controller
{
    protected ?string $layout = 'layouts/dashboard';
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
        if (!$pengguna) {
            $this->redirect('/pengguna');
        }
        $nama = trim((string) ($_POST['nama_pengguna'] ?? ''));
        $password = (string) ($_POST['password'] ?? '');
        $jabatan = (string) ($_POST['jabatan'] ?? $pengguna['jabatan']);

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
        Pengguna::delete($id);
        $_SESSION['pesan'] = 'Pengguna berhasil dihapus.';
        $this->redirect('/pengguna');
    }
}
