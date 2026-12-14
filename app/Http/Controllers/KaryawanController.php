<?php
declare(strict_types=1);

namespace App\Http\Controllers;

use App\Core\Controller;
use App\Models\Karyawan;
use App\Models\Salary;

class KaryawanController extends Controller
{
    protected ?string $layout = 'layouts/dashboard';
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
            'role' => (string) ($_SESSION['jabatan'] ?? ''),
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
        $data['foto'] = '';

        if (($_SESSION['jabatan'] ?? '') === 'ceo') {
            // CEO boleh menyesuaikan nominal gaji manual.
            $data['upah'] = max(0, (int) ($_POST['upah'] ?? 0));
            $data['gaji_harian'] = max(0, (int) ($_POST['gaji_harian'] ?? 0));
        } else {
            // Admin & lainnya: gaji selalu mengikuti master salary jabatan.
            $data['upah'] = 0;
            $data['gaji_harian'] = 0;
            $gaji = Salary::byJabatan((string) ($_POST['jabatan'] ?? ''));
            if ($gaji) {
                $data['upah'] = (int) $gaji['upah'];
                $data['gaji_harian'] = (int) $gaji['gaji_harian'];
            }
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
            'role' => (string) ($_SESSION['jabatan'] ?? ''),
            'pesan' => $_SESSION['pesan'] ?? '',
        ]);
        unset($_SESSION['pesan']);
    }

    /**
     * $selfRole = null  → update manajemen oleh admin/ceo (POST upah/gaji_harian dipakai).
     * $selfRole diisi   → self-service profil; pembatasan field per role:
     *   karyawan: jabatan, upah & gaji_harian dikunci (pakai nilai existing).
     *   admin   : jabatan boleh diganti, upah & gaji_harian dikunci.
     *   ceo     : semua field boleh diubah (upah/gaji_harian divalidasi >= 0).
     */
    public function update(string $id, ?string $selfRole = null): void
    {
        $mandiri = $selfRole !== null;
        if (!csrf_verify()) {
            $this->redirect($mandiri ? '/profil' : '/karyawan/edit/' . $id);
        }
        $karyawan = Karyawan::find($id);
        if (!$karyawan) {
            $this->redirect($mandiri ? '/profil' : '/karyawan');
        }

        $data = $this->readForm();
        // Role efektif: self-service memakai $selfRole; manajemen memakai session.
        $roleAkses = $selfRole ?? (string) ($_SESSION['jabatan'] ?? '');
        if ($selfRole === 'karyawan') {
            $data['jabatan'] = (string) ($karyawan['jabatan'] ?? '');
            $data['upah'] = (int) ($karyawan['upah'] ?? 0);
            $data['gaji_harian'] = (int) ($karyawan['gaji_harian'] ?? 0);
        } else {
            // Self-service non-karyawan: jabatan wajib dari master salary yang valid.
            if ($mandiri && !in_array($data['jabatan'], Karyawan::jabatanList(), true)) {
                $data['jabatan'] = (string) ($karyawan['jabatan'] ?? '');
            }
            if ($roleAkses === 'admin') {
                // Admin (manajemen & self-service): gaji selalu mengikuti master salary jabatan.
                $gaji = Salary::byJabatan($data['jabatan']);
                $data['upah'] = $gaji ? (int) $gaji['upah'] : (int) ($karyawan['upah'] ?? 0);
                $data['gaji_harian'] = $gaji ? (int) $gaji['gaji_harian'] : (int) ($karyawan['gaji_harian'] ?? 0);
            } else {
                // CEO (manajemen & self-service): nominal gaji boleh diatur manual.
                $data['upah'] = max(0, (int) ($_POST['upah'] ?? $karyawan['upah'] ?? 0));
                $data['gaji_harian'] = max(0, (int) ($_POST['gaji_harian'] ?? $karyawan['gaji_harian'] ?? 0));
            }
        }
        $data['foto'] = $karyawan['foto'] ?? '';

        $fotoBaru = $this->handleFoto($id, false);
        if ($fotoBaru !== null) {
            if ($mandiri) {
                $_SESSION['profil_error'] = $fotoBaru;
                $this->redirect('/profil/edit');
            }
            $this->renderEditError($id, $karyawan, $fotoBaru);
            return;
        }
        if (!empty($_FILES['foto']['name'])) {
            $data['foto'] = $id . '.' . strtolower(pathinfo($_FILES['foto']['name'], PATHINFO_EXTENSION));
        }

        Karyawan::update($id, $data);
        $_SESSION['pesan'] = 'Data karyawan berhasil diperbarui.';
        $this->redirect($mandiri ? '/profil' : '/karyawan');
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
        if (!in_array($ext, ['jpg', 'jpeg', 'png', 'webp'], true)) {
            return 'Hanya file JPG, JPEG, PNG, atau WebP yang diperbolehkan.';
        }
        if ($file['size'] > self::MAX_UPLOAD) {
            return 'Ukuran file melebihi batas maksimal (1 MB).';
        }
        if (!is_valid_image($file['tmp_name'])) {
            return 'File bukan gambar yang valid.';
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

    private function renderCreateError(string $pesan): void
    {
        $this->view('karyawan/create', [
            'title' => 'Tambah Karyawan',
            'active' => 'karyawan',
            'jabatan_options' => Karyawan::jabatanList(),
            'role' => (string) ($_SESSION['jabatan'] ?? ''),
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
            'role' => (string) ($_SESSION['jabatan'] ?? ''),
            'pesan' => $pesan,
        ]);
    }
}
