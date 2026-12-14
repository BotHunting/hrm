<?php
declare(strict_types=1);

namespace App\Http\Controllers;

use App\Core\Controller;
use App\Models\Galery;

class GaleryController extends Controller
{
    private const UPLOAD_DIR = 'assets/img/portfolio/';
    private const MAX_SIZE = 2 * 1024 * 1024; // 2 MB
    private const ALLOWED_EXT = ['jpg', 'jpeg', 'png', 'webp'];
    private const KATEGORI = ['Layanan', 'Kegiatan', 'Fasilitas', 'Proyek', 'Dokumentasi'];

    protected ?string $layout = 'layouts/dashboard';

    public function index(): void
    {
        $this->view('galery/index', [
            'title' => 'Kelola Galery', 'active' => 'kelola-galery',
            'items' => Galery::allAdmin(),
            'pesan' => $_SESSION['galery_pesan'] ?? '',
        ]);
        unset($_SESSION['galery_pesan']);
    }

    public function create(): void
    {
        $this->view('galery/create', $this->formData());
    }

    public function store(): void
    {
        if (!csrf_verify()) {
            $this->redirect('/kelola-galery');
        }
        [$data, $error] = $this->validateInput();
        if ($error !== null) {
            $_SESSION['galery_error'] = $error;
            flash_old_input();
            $this->redirect('/kelola-galery/tambah');
        }

        $gambar = $this->handleUpload();
        if (is_string($gambar) && str_starts_with($gambar, 'ERR:')) {
            $_SESSION['galery_error'] = substr($gambar, 4);
            flash_old_input();
            $this->redirect('/kelola-galery/tambah');
        }
        if (!is_string($gambar)) {
            $_SESSION['galery_error'] = 'Gambar wajib diunggah.';
            flash_old_input();
            $this->redirect('/kelola-galery/tambah');
        }

        $data['gambar'] = $gambar;
        Galery::create($data);
        $_SESSION['galery_pesan'] = 'Item galery berhasil ditambahkan.';
        $this->redirect('/kelola-galery');
    }

    public function edit(string $id): void
    {
        $item = Galery::find((int) $id);
        if ($item === null) {
            $this->redirect('/kelola-galery');
        }
        $this->view('galery/edit', $this->formData($item));
    }

    public function update(string $id): void
    {
        $item = Galery::find((int) $id);
        if ($item === null || !csrf_verify()) {
            $this->redirect('/kelola-galery');
        }
        [$data, $error] = $this->validateInput((int) $id);
        if ($error !== null) {
            $_SESSION['galery_error'] = $error;
            flash_old_input();
            $this->redirect('/kelola-galery/edit/' . $id);
        }

        $gambar = $this->handleUpload();
        if (is_string($gambar) && str_starts_with($gambar, 'ERR:')) {
            $_SESSION['galery_error'] = substr($gambar, 4);
            flash_old_input();
            $this->redirect('/kelola-galery/edit/' . $id);
        }
        $data['gambar'] = is_string($gambar) ? $gambar : ($item['gambar'] ?? '');
        if (is_string($gambar) && !empty($item['gambar']) && $item['gambar'] !== $gambar) {
            $this->deleteFile($item['gambar']);
        }

        Galery::update((int) $id, $data);
        $_SESSION['galery_pesan'] = 'Item galery berhasil diperbarui.';
        $this->redirect('/kelola-galery');
    }

    public function confirmDelete(string $id): void
    {
        $item = Galery::find((int) $id);
        if ($item === null) {
            $this->redirect('/kelola-galery');
        }
        $this->view('galery/delete', [
            'title' => 'Hapus Item Galery', 'active' => 'kelola-galery',
            'item' => $item,
        ]);
    }

    public function destroy(string $id): void
    {
        $item = Galery::find((int) $id);
        if ($item === null || !csrf_verify()) {
            $this->redirect('/kelola-galery');
        }
        Galery::delete((int) $id);
        if (!empty($item['gambar'])) {
            $this->deleteFile($item['gambar']);
        }
        $_SESSION['galery_pesan'] = 'Item galery berhasil dihapus.';
        $this->redirect('/kelola-galery');
    }

    // ---------- Helpers ----------

    private function formData(?array $item = null): array
    {
        $a = $item ?? [];
        $error = $_SESSION['galery_error'] ?? '';
        unset($_SESSION['galery_error']);
        return [
            'title' => ($item ? 'Edit Item Galery' : 'Tambah Item Galery'),
            'active' => 'kelola-galery',
            'item' => $item,
            'kategoriList' => self::KATEGORI,
            'error' => $error,
            'judul' => old('judul', $a['judul'] ?? ''),
            'kategori' => old('kategori', $a['kategori'] ?? ''),
            'klien' => old('klien', $a['klien'] ?? ''),
            'tanggal_proyek' => old('tanggal_proyek', $a['tanggal_proyek'] ?? ''),
            'deskripsi' => old('deskripsi', $a['deskripsi'] ?? ''),
            'urutan' => old('urutan', $a['urutan'] ?? 0),
            'status' => old('status', $a['status'] ?? 'published'),
        ];
    }

    /** @return array{0:array,1:?string} [data, error] */
    private function validateInput(?int $excludeId = null): array
    {
        $judul = trim((string) ($_POST['judul'] ?? ''));
        $kategori = trim((string) ($_POST['kategori'] ?? ''));
        $klien = trim((string) ($_POST['klien'] ?? ''));
        $tanggal = trim((string) ($_POST['tanggal_proyek'] ?? ''));
        $deskripsi = trim((string) ($_POST['deskripsi'] ?? ''));
        $urutan = (int) ($_POST['urutan'] ?? 0);
        $status = in_array($_POST['status'] ?? '', ['published', 'draft'], true) ? $_POST['status'] : 'published';

        if ($judul === '' || $deskripsi === '') {
            return [[], 'Judul dan deskripsi wajib diisi.'];
        }
        if ($kategori === '') {
            return [[], 'Kategori wajib diisi.'];
        }
        if ($tanggal !== '' && !preg_match('/^\d{4}-\d{2}-\d{2}$/', $tanggal)) {
            return [[], 'Format tanggal proyek tidak valid (YYYY-MM-DD).'];
        }

        return [[
            'judul' => $judul,
            'slug' => Galery::generateSlug($judul, $excludeId),
            'kategori' => $kategori,
            'klien' => $klien !== '' ? $klien : null,
            'tanggal_proyek' => $tanggal !== '' ? $tanggal : null,
            'deskripsi' => $deskripsi,
            'gambar' => '',
            'urutan' => max(0, $urutan),
            'status' => $status,
        ], null];
    }

    /** Upload gambar; return nama file, null bila tidak ada file, atau 'ERR:pesan'. */
    private function handleUpload(): ?string
    {
        if (empty($_FILES['gambar']['name'])) {
            return null;
        }
        $file = $_FILES['gambar'];
        if (($file['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_OK) {
            return 'ERR:Upload gambar gagal.';
        }
        if ($file['size'] > self::MAX_SIZE) {
            return 'ERR:Ukuran gambar maksimal 2 MB.';
        }
        $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
        if (!in_array($ext, self::ALLOWED_EXT, true)) {
            return 'ERR:Format gambar harus jpg, jpeg, png, atau webp.';
        }
        if (!is_valid_image($file['tmp_name'])) {
            return 'ERR:File bukan gambar yang valid.';
        }
        $dir = dirname(__DIR__, 3) . '/public/' . self::UPLOAD_DIR;
        if (!is_dir($dir) && !mkdir($dir, 0755, true)) {
            return 'ERR:Tidak dapat membuat folder upload.';
        }
        $name = 'galery-' . date('YmdHis') . '-' . bin2hex(random_bytes(4)) . '.' . $ext;
        if (!move_uploaded_file($file['tmp_name'], $dir . $name)) {
            return 'ERR:Gagal menyimpan gambar.';
        }
        return $name;
    }

    private function deleteFile(string $name): void
    {
        $name = basename($name);
        $path = dirname(__DIR__, 3) . '/public/' . self::UPLOAD_DIR . $name;
        if (is_file($path)) {
            @unlink($path);
        }
    }
}
