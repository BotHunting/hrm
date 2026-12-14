<?php
declare(strict_types=1);

namespace App\Http\Controllers;

use App\Core\Controller;
use App\Models\Blog;

class BlogController extends Controller
{
    private const UPLOAD_DIR = 'assets/img/blog/';
    private const MAX_SIZE = 2 * 1024 * 1024; // 2 MB
    private const ALLOWED_EXT = ['jpg', 'jpeg', 'png', 'webp'];
    private const KATEGORI = ['Berita Perusahaan', 'Pengumuman', 'Kegiatan', 'Karir & SDM', 'Edukasi'];

    protected ?string $layout = 'layouts/dashboard';

    public function index(): void
    {
        $this->view('blog/index', [
            'title' => 'Kelola Blog', 'active' => 'kelola-blog',
            'artikel' => Blog::allAdmin(),
            'pesan' => $_SESSION['blog_pesan'] ?? '',
        ]);
        unset($_SESSION['blog_pesan']);
    }

    public function create(): void
    {
        $this->view('blog/create', $this->formData());
    }

    public function store(): void
    {
        if (!csrf_verify()) {
            $this->redirect('/kelola-blog');
        }
        [$data, $error] = $this->validateInput();
        if ($error !== null) {
            $_SESSION['blog_error'] = $error;
            flash_old_input();
            $this->redirect('/kelola-blog/tambah');
        }

        $gambar = $this->handleUpload();
        if (is_string($gambar) && str_starts_with($gambar, 'ERR:')) {
            $_SESSION['blog_error'] = substr($gambar, 4);
            flash_old_input();
            $this->redirect('/kelola-blog/tambah');
        }

        $data['gambar'] = $gambar;
        Blog::create($data);
        $_SESSION['blog_pesan'] = 'Artikel berhasil ditambahkan.';
        $this->redirect('/kelola-blog');
    }

    public function edit(string $id): void
    {
        $artikel = Blog::find((int) $id);
        if ($artikel === null) {
            $this->redirect('/kelola-blog');
        }
        $this->view('blog/edit', $this->formData($artikel));
    }

    public function update(string $id): void
    {
        $artikel = Blog::find((int) $id);
        if ($artikel === null || !csrf_verify()) {
            $this->redirect('/kelola-blog');
        }
        [$data, $error] = $this->validateInput((int) $id);
        if ($error !== null) {
            $_SESSION['blog_error'] = $error;
            flash_old_input();
            $this->redirect('/kelola-blog/edit/' . $id);
        }

        // Upload baru menimpa; tanpa file baru pertahankan gambar lama.
        $gambar = $this->handleUpload();
        if (is_string($gambar) && str_starts_with($gambar, 'ERR:')) {
            $_SESSION['blog_error'] = substr($gambar, 4);
            flash_old_input();
            $this->redirect('/kelola-blog/edit/' . $id);
        }
        $data['gambar'] = is_string($gambar) ? $gambar : ($artikel['gambar'] ?? null);
        // Hapus file lama bila diganti
        if (is_string($gambar) && !empty($artikel['gambar']) && $artikel['gambar'] !== $gambar) {
            $this->deleteFile($artikel['gambar']);
        }

        Blog::update((int) $id, $data);
        $_SESSION['blog_pesan'] = 'Artikel berhasil diperbarui.';
        $this->redirect('/kelola-blog');
    }

    public function confirmDelete(string $id): void
    {
        $artikel = Blog::find((int) $id);
        if ($artikel === null) {
            $this->redirect('/kelola-blog');
        }
        $this->view('blog/delete', [
            'title' => 'Hapus Artikel', 'active' => 'kelola-blog',
            'artikel' => $artikel,
        ]);
    }

    public function destroy(string $id): void
    {
        $artikel = Blog::find((int) $id);
        if ($artikel === null || !csrf_verify()) {
            $this->redirect('/kelola-blog');
        }
        Blog::delete((int) $id);
        if (!empty($artikel['gambar'])) {
            $this->deleteFile($artikel['gambar']);
        }
        $_SESSION['blog_pesan'] = 'Artikel berhasil dihapus.';
        $this->redirect('/kelola-blog');
    }

    // ---------- Helpers ----------

    private function formData(?array $artikel = null): array
    {
        $a = $artikel ?? [];
        $error = $_SESSION['blog_error'] ?? '';
        unset($_SESSION['blog_error']);
        return [
            'title' => ($artikel ? 'Edit Artikel' : 'Tambah Artikel'),
            'active' => 'kelola-blog',
            'artikel' => $artikel,
            'kategoriList' => self::KATEGORI,
            'error' => $error,
            'judul' => old('judul', $a['judul'] ?? ''),
            'kategori' => old('kategori', $a['kategori'] ?? ''),
            'ringkasan' => old('ringkasan', $a['ringkasan'] ?? ''),
            'konten' => old('konten', $a['konten'] ?? ''),
            'penulis' => old('penulis', $a['penulis'] ?? ''),
            'tags' => old('tags', $a['tags'] ?? ''),
            'status' => old('status', $a['status'] ?? 'published'),
        ];
    }

    /** @return array{0:array,1:?string} [data, error] */
    private function validateInput(?int $excludeId = null): array
    {
        $judul = trim((string) ($_POST['judul'] ?? ''));
        $kategori = trim((string) ($_POST['kategori'] ?? ''));
        $ringkasan = trim((string) ($_POST['ringkasan'] ?? ''));
        $konten = trim((string) ($_POST['konten'] ?? ''));
        $penulis = trim((string) ($_POST['penulis'] ?? ''));
        $tags = trim((string) ($_POST['tags'] ?? ''));
        $status = in_array($_POST['status'] ?? '', ['published', 'draft'], true) ? $_POST['status'] : 'published';

        if ($judul === '' || $ringkasan === '' || $konten === '' || $penulis === '') {
            return [[], 'Judul, ringkasan, konten, dan penulis wajib diisi.'];
        }
        if ($kategori === '' || !in_array($kategori, self::KATEGORI, true)) {
            return [[], 'Kategori tidak valid.'];
        }

        return [[
            'judul' => $judul,
            'slug' => Blog::generateSlug($judul, $excludeId),
            'kategori' => $kategori,
            'ringkasan' => $ringkasan,
            'konten' => $konten,
            'gambar' => null,
            'penulis' => $penulis,
            'tags' => $tags !== '' ? $tags : null,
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
        $name = 'blog-' . date('YmdHis') . '-' . bin2hex(random_bytes(4)) . '.' . $ext;
        if (!move_uploaded_file($file['tmp_name'], $dir . $name)) {
            return 'ERR:Gagal menyimpan gambar.';
        }
        return $name;
    }

    private function deleteFile(string $name): void
    {
        // Hanya hapus file di dalam folder blog (cegah path traversal)
        $name = basename($name);
        $path = dirname(__DIR__, 3) . '/public/' . self::UPLOAD_DIR . $name;
        if (is_file($path)) {
            @unlink($path);
        }
    }
}
