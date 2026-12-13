<?php

namespace App\Http\Controllers;

use App\Core\Controller;
use App\Models\Karyawan;
use App\Models\Salary;

class KaryawanController extends Controller
{
    private const UPLOAD_DIR = 'assets/img/pp/';
    private const MAX_UPLOAD = 1048576; // 1 MB

    public function index(): void
    {
        $this->view('karyawan/index', [
            'title' => 'Karyawan',
            'active' => 'karyawan',
            'karyawan' => Karyawan::all(),
            'pesan' => $_SESSION['pesan'] ?? '',
        ]);
        unset($_SESSION['pesan']);
    }

    public function create(): void
    {
        $this->view('karyawan/create', [
            'title' => 'Tambah Karyawan',
            'active' => 'karyawan',
            'jabatan_options' => Karyawan::jabatanList(),
            'pesan' => '',
        ]);
    }

    public function store(): void
    {
        if (!csrf_verify()) {
            $this->redirect('/karyawan/tambah');
        }

        $id = Karyawan::nextId();
        $data = $this->readForm();
        $data['upah'] = 0;
        $data['gaji_harian'] = 0;
        $data['foto'] = '';

        $gaji = Salary::byJabatan((string) ($_POST['jabatan'] ?? ''));
        if ($gaji) {
            $data['upah'] = (int) $gaji['upah'];
            $data['gaji_harian'] = (int) $gaji['gaji_harian'];
        }

        $error = $this->handleFoto($id);
        if ($error !== null) {
            $this->renderCreateError($error);
            return;
        }
        $data['foto'] = $id . '.' . strtolower(pathinfo($_FILES['foto']['name'], PATHINFO_EXTENSION));

        Karyawan::create($data + ['id_karyawan' => $id]);
        $_SESSION['pesan'] = 'Karyawan berhasil ditambahkan.';
        $this->redirect('/karyawan');
    }

    public function edit(string $id): void
    {
        $karyawan = Karyawan::find($id);
        $this->view('karyawan/edit', [
            'title' => 'Edit Karyawan',
            'active' => 'karyawan',
            'karyawan' => $karyawan,
            'jabatan_options' => Karyawan::jabatanList(),
            'pesan' => $_SESSION['pesan'] ?? '',
        ]);
        unset($_SESSION['pesan']);
    }

    public function update(string $id): void
    {
        if (!csrf_verify()) {
            $this->redirect('/karyawan/edit/' . $id);
        }
        $karyawan = Karyawan::find($id);
        if (!$karyawan) {
            $this->redirect('/karyawan');
        }

        $data = $this->readForm();
        $data['upah'] = (int) ($_POST['upah'] ?? 0);
        $data['gaji_harian'] = (int) ($_POST['gaji_harian'] ?? 0);
        $data['foto'] = $karyawan['foto'] ?? '';

        $fotoBaru = $this->handleFoto($id, false);
        if ($fotoBaru !== null) {
            $this->renderEditError($id, $karyawan, $fotoBaru);
            return;
        }
        if (!empty($_FILES['foto']['name'])) {
            $data['foto'] = $id . '.' . strtolower(pathinfo($_FILES['foto']['name'], PATHINFO_EXTENSION));
        }

        Karyawan::update($id, $data);
        $_SESSION['pesan'] = 'Data karyawan berhasil diperbarui.';
        $this->redirect('/profil');
    }

    public function confirmDelete(string $id): void
    {
        $this->view('karyawan/delete', [
            'title' => 'Hapus Karyawan',
            'active' => 'karyawan',
            'karyawan' => Karyawan::find($id),
            'pesan' => '',
        ]);
    }

    public function destroy(string $id): void
    {
        if (!csrf_verify()) {
            $this->redirect('/karyawan');
        }
        Karyawan::delete($id);
        $_SESSION['pesan'] = "Karyawan dengan ID {$id} berhasil dihapus.";
        $this->redirect('/karyawan');
    }

    /** API: GET /api/karyawan/{id}/nama */
    public function apiNama(string $id): void
    {
        $karyawan = Karyawan::find($id);
        $this->json(['nama' => $karyawan['nama'] ?? 'Nama tidak ditemukan']);
    }

    private function readForm(): array
    {
        return [
            'nama'           => trim((string) ($_POST['nama'] ?? '')),
            'jenis_kelamin'  => (string) ($_POST['jenis_kelamin'] ?? ''),
            'tanggal_lahir'  => (string) ($_POST['tanggal_lahir'] ?? ''),
            'alamat'         => trim((string) ($_POST['alamat'] ?? '')),
            'telepon'        => (string) ($_POST['telepon'] ?? ''),
            'email'          => trim((string) ($_POST['email'] ?? '')),
            'status'         => (string) ($_POST['status'] ?? ''),
            'jabatan'        => (string) ($_POST['jabatan'] ?? ''),
        ];
    }

    /**
     * Validasi & simpan upload foto ke public/assets/img/pp/{id}.{ext}.
     * Return null bila sukses/tidak ada upload, string pesan error bila gagal.
     */
    private function handleFoto(string $id, bool $required = true): ?string
    {
        $file = $_FILES['foto'] ?? null;
        if (!$file || ($file['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_NO_FILE) {
            return $required ? 'Foto harus diunggah.' : null;
        }
        if ($file['error'] !== UPLOAD_ERR_OK) {
            return 'Gagal mengunggah file foto.';
        }
        $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
        if (!in_array($ext, ['jpg', 'jpeg', 'png'], true)) {
            return 'Hanya file JPG, JPEG, atau PNG yang diperbolehkan.';
        }
        if ($file['size'] > self::MAX_UPLOAD) {
            return 'Ukuran file melebihi batas maksimal (1 MB).';
        }
        $dir = dirname(__DIR__, 3) . '/public/' . self::UPLOAD_DIR;
        if (!is_dir($dir)) {
            mkdir($dir, 0755, true);
        }
        if (!move_uploaded_file($file['tmp_name'], $dir . $id . '.' . $ext)) {
            return 'Gagal mengunggah file foto.';
        }
        return null;
    }

    private function fotoUrl(?string $foto, string $id): string
    {
        $name = $foto ?: $id . '.jpg';
        $path = self::UPLOAD_DIR . $name;
        return is_file(dirname(__DIR__, 3) . '/public/' . $path) ? $path : self::UPLOAD_DIR . 'pp.jpg';
    }

    private function renderCreateError(string $pesan): void
    {
        $this->view('karyawan/create', [
            'title' => 'Tambah Karyawan',
            'active' => 'karyawan',
            'jabatan_options' => Karyawan::jabatanList(),
            'pesan' => $pesan,
        ]);
    }

    private function renderEditError(string $id, array $karyawan, string $pesan): void
    {
        $this->view('karyawan/edit', [
            'title' => 'Edit Karyawan',
            'active' => 'karyawan',
            'karyawan' => $karyawan,
            'jabatan_options' => Karyawan::jabatanList(),
            'pesan' => $pesan,
        ]);
    }
}
