<?php
declare(strict_types=1);

namespace App\Http\Controllers;

use App\Core\Controller;
use App\Models\TimKami;

class TimKamiController extends Controller
{
    private const UPLOAD_DIR = 'assets/img/team/';
    /** File bawaan yang tidak boleh dihapus saat ganti/hapus data tim. */
    private const PROTECTED_FILES = ['team-1.jpg', 'team-2.jpg', 'team-3.jpg', 'team-4.jpg'];
    private const MAX_SIZE = 2 * 1024 * 1024; // 2 MB
    private const ALLOWED_EXT = ['jpg', 'jpeg', 'png', 'webp'];

    protected ?string $layout = 'layouts/dashboard';

    public function index(): void
    {
        $this->view('tim-kami/index', [
            'title' => 'Kelola Tim Kami', 'active' => 'kelola-tim',
            'items' => TimKami::allAdmin(),
            'pesan' => $_SESSION['tim_pesan'] ?? '',
        ]);
        unset($_SESSION['tim_pesan']);
    }

    public function create(): void
    {
        $this->view('tim-kami/create', $this->formData());
    }

    public function store(): void
    {
        if (!csrf_verify()) {
            $this->redirect('/kelola-tim');
        }
        [$data, $error] = $this->validateInput();
        if ($error !== null) {
            $_SESSION['tim_error'] = $error;
            flash_old_input();
            $this->redirect('/kelola-tim/tambah');
        }

        $foto = $this->handleUpload();
        if (is_string($foto) && str_starts_with($foto, 'ERR:')) {
            $_SESSION['tim_error'] = substr($foto, 4);
            flash_old_input();
            $this->redirect('/kelola-tim/tambah');
        }

        $data['foto'] = is_string($foto) ? $foto : null;
        TimKami::create($data);
        $_SESSION['tim_pesan'] = 'Tim berhasil ditambahkan.';
        $this->redirect('/kelola-tim');
    }

    public function edit(string $id): void
    {
        $item = TimKami::find((int) $id);
        if ($item === null) {
            $this->redirect('/kelola-tim');
        }
        $this->view('tim-kami/edit', $this->formData($item));
    }

    public function update(string $id): void
    {
        $item = TimKami::find((int) $id);
        if ($item === null || !csrf_verify()) {
            $this->redirect('/kelola-tim');
        }
        [$data, $error] = $this->validateInput();
        if ($error !== null) {
            $_SESSION['tim_error'] = $error;
            flash_old_input();
            $this->redirect('/kelola-tim/edit/' . $id);
        }

        $foto = $this->handleUpload();
        if (is_string($foto) && str_starts_with($foto, 'ERR:')) {
            $_SESSION['tim_error'] = substr($foto, 4);
            flash_old_input();
            $this->redirect('/kelola-tim/edit/' . $id);
        }
        $data['foto'] = is_string($foto) ? $foto : ($item['foto'] ?? null);
        if (is_string($foto) && !empty($item['foto']) && $item['foto'] !== $foto) {
            $this->deleteFile($item['foto']);
        }

        TimKami::update((int) $id, $data);
        $_SESSION['tim_pesan'] = 'Tim berhasil diperbarui.';
        $this->redirect('/kelola-tim');
    }

    public function confirmDelete(string $id): void
    {
        $item = TimKami::find((int) $id);
        if ($item === null) {
            $this->redirect('/kelola-tim');
        }
        $this->view('tim-kami/delete', [
            'title' => 'Hapus Tim', 'active' => 'kelola-tim',
            'item' => $item,
        ]);
    }

    public function destroy(string $id): void
    {
        $item = TimKami::find((int) $id);
        if ($item === null || !csrf_verify()) {
            $this->redirect('/kelola-tim');
        }
        TimKami::delete((int) $id);
        if (!empty($item['foto'])) {
            $this->deleteFile($item['foto']);
        }
        $_SESSION['tim_pesan'] = 'Tim berhasil dihapus.';
        $this->redirect('/kelola-tim');
    }

    // ---------- Helpers ----------

    private function formData(?array $item = null): array
    {
        $a = $item ?? [];
        $error = $_SESSION['tim_error'] ?? '';
        unset($_SESSION['tim_error']);
        return [
            'title' => ($item ? 'Edit Tim' : 'Tambah Tim'),
            'active' => 'kelola-tim',
            'item' => $item,
            'error' => $error,
            'nama_divisi' => old('nama_divisi', $a['nama_divisi'] ?? ''),
            'peran_singkat' => old('peran_singkat', $a['peran_singkat'] ?? ''),
            'deskripsi' => old('deskripsi', $a['deskripsi'] ?? ''),
            'urutan' => old('urutan', $a['urutan'] ?? 0),
            'status' => old('status', $a['status'] ?? 'published'),
        ];
    }

    /** @return array{0:array,1:?string} [data, error] */
    private function validateInput(): array
    {
        $nama = trim((string) ($_POST['nama_divisi'] ?? ''));
        $peran = trim((string) ($_POST['peran_singkat'] ?? ''));
        $deskripsi = trim((string) ($_POST['deskripsi'] ?? ''));
        $urutan = (int) ($_POST['urutan'] ?? 0);
        $status = in_array($_POST['status'] ?? '', ['published', 'draft'], true) ? $_POST['status'] : 'published';

        if ($nama === '' || $peran === '' || $deskripsi === '') {
            return [[], 'Nama divisi, peran singkat, dan deskripsi wajib diisi.'];
        }

        return [[
            'nama_divisi' => $nama,
            'peran_singkat' => $peran,
            'deskripsi' => $deskripsi,
            'foto' => null,
            'urutan' => max(0, $urutan),
            'status' => $status,
        ], null];
    }

    /** Upload foto; return nama file, null bila tidak ada file, atau 'ERR:pesan'. */
    private function handleUpload(): ?string
    {
        if (empty($_FILES['foto']['name'])) {
            return null;
        }
        $file = $_FILES['foto'];
        if (($file['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_OK) {
            return 'ERR:Upload foto gagal.';
        }
        if ($file['size'] > self::MAX_SIZE) {
            return 'ERR:Ukuran foto maksimal 2 MB.';
        }
        $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
        if (!in_array($ext, self::ALLOWED_EXT, true)) {
            return 'ERR:Format foto harus jpg, jpeg, png, atau webp.';
        }
        if (!is_valid_image($file['tmp_name'])) {
            return 'ERR:File bukan gambar yang valid.';
        }
        $dir = dirname(__DIR__, 3) . '/public/' . self::UPLOAD_DIR;
        if (!is_dir($dir) && !mkdir($dir, 0755, true)) {
            return 'ERR:Tidak dapat membuat folder upload.';
        }
        $name = 'tim-' . date('YmdHis') . '-' . bin2hex(random_bytes(4)) . '.' . $ext;
        if (!move_uploaded_file($file['tmp_name'], $dir . $name)) {
            return 'ERR:Gagal menyimpan foto.';
        }
        return $name;
    }

    private function deleteFile(string $name): void
    {
        $name = basename($name);
        if (in_array(strtolower($name), self::PROTECTED_FILES, true)) {
            return;
        }
        $path = dirname(__DIR__, 3) . '/public/' . self::UPLOAD_DIR . $name;
        if (is_file($path)) {
            @unlink($path);
        }
    }
}
