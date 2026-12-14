<?php
declare(strict_types=1);

namespace App\Http\Controllers;

use App\Core\Controller;
use App\Models\Testimoni;

class TestimoniController extends Controller
{
    private const UPLOAD_DIR = 'assets/img/testimonials/';
    private const MAX_SIZE = 2 * 1024 * 1024; // 2 MB
    private const ALLOWED_EXT = ['jpg', 'jpeg', 'png', 'webp'];

    protected ?string $layout = 'layouts/dashboard';

    public function index(): void
    {
        $this->view('testimoni/index', [
            'title' => 'Kelola Testimoni', 'active' => 'kelola-testimoni',
            'items' => Testimoni::allAdmin(),
            'pesan' => $_SESSION['testimoni_pesan'] ?? '',
        ]);
        unset($_SESSION['testimoni_pesan']);
    }

    public function create(): void
    {
        $this->view('testimoni/create', $this->formData());
    }

    public function store(): void
    {
        if (!csrf_verify()) {
            $this->redirect('/kelola-testimoni');
        }
        [$data, $error] = $this->validateInput();
        if ($error !== null) {
            $_SESSION['testimoni_error'] = $error;
            flash_old_input();
            $this->redirect('/kelola-testimoni/tambah');
        }

        $foto = $this->handleUpload();
        if (is_string($foto) && str_starts_with($foto, 'ERR:')) {
            $_SESSION['testimoni_error'] = substr($foto, 4);
            flash_old_input();
            $this->redirect('/kelola-testimoni/tambah');
        }

        $data['foto'] = is_string($foto) ? $foto : null;
        Testimoni::create($data);
        $_SESSION['testimoni_pesan'] = 'Testimoni berhasil ditambahkan.';
        $this->redirect('/kelola-testimoni');
    }

    public function edit(string $id): void
    {
        $item = Testimoni::find((int) $id);
        if ($item === null) {
            $this->redirect('/kelola-testimoni');
        }
        $this->view('testimoni/edit', $this->formData($item));
    }

    public function update(string $id): void
    {
        $item = Testimoni::find((int) $id);
        if ($item === null || !csrf_verify()) {
            $this->redirect('/kelola-testimoni');
        }
        [$data, $error] = $this->validateInput();
        if ($error !== null) {
            $_SESSION['testimoni_error'] = $error;
            flash_old_input();
            $this->redirect('/kelola-testimoni/edit/' . $id);
        }

        $foto = $this->handleUpload();
        if (is_string($foto) && str_starts_with($foto, 'ERR:')) {
            $_SESSION['testimoni_error'] = substr($foto, 4);
            flash_old_input();
            $this->redirect('/kelola-testimoni/edit/' . $id);
        }
        $data['foto'] = is_string($foto) ? $foto : ($item['foto'] ?? null);
        if (is_string($foto) && !empty($item['foto']) && $item['foto'] !== $foto) {
            $this->deleteFile($item['foto']);
        }

        Testimoni::update((int) $id, $data);
        $_SESSION['testimoni_pesan'] = 'Testimoni berhasil diperbarui.';
        $this->redirect('/kelola-testimoni');
    }

    public function confirmDelete(string $id): void
    {
        $item = Testimoni::find((int) $id);
        if ($item === null) {
            $this->redirect('/kelola-testimoni');
        }
        $this->view('testimoni/delete', [
            'title' => 'Hapus Testimoni', 'active' => 'kelola-testimoni',
            'item' => $item,
        ]);
    }

    public function destroy(string $id): void
    {
        $item = Testimoni::find((int) $id);
        if ($item === null || !csrf_verify()) {
            $this->redirect('/kelola-testimoni');
        }
        Testimoni::delete((int) $id);
        if (!empty($item['foto'])) {
            $this->deleteFile($item['foto']);
        }
        $_SESSION['testimoni_pesan'] = 'Testimoni berhasil dihapus.';
        $this->redirect('/kelola-testimoni');
    }

    // ---------- Helpers ----------

    private function formData(?array $item = null): array
    {
        $a = $item ?? [];
        $error = $_SESSION['testimoni_error'] ?? '';
        unset($_SESSION['testimoni_error']);
        return [
            'title' => ($item ? 'Edit Testimoni' : 'Tambah Testimoni'),
            'active' => 'kelola-testimoni',
            'item' => $item,
            'error' => $error,
            'nama' => old('nama', $a['nama'] ?? ''),
            'jabatan' => old('jabatan', $a['jabatan'] ?? ''),
            'perusahaan' => old('perusahaan', $a['perusahaan'] ?? ''),
            'isi_testimoni' => old('isi_testimoni', $a['isi_testimoni'] ?? ''),
            'rating' => old('rating', $a['rating'] ?? 5),
            'urutan' => old('urutan', $a['urutan'] ?? 0),
            'status' => old('status', $a['status'] ?? 'published'),
        ];
    }

    /** @return array{0:array,1:?string} [data, error] */
    private function validateInput(): array
    {
        $nama = trim((string) ($_POST['nama'] ?? ''));
        $jabatan = trim((string) ($_POST['jabatan'] ?? ''));
        $perusahaan = trim((string) ($_POST['perusahaan'] ?? ''));
        $isi = trim((string) ($_POST['isi_testimoni'] ?? ''));
        $rating = (int) ($_POST['rating'] ?? 5);
        $urutan = (int) ($_POST['urutan'] ?? 0);
        $status = in_array($_POST['status'] ?? '', ['published', 'draft'], true) ? $_POST['status'] : 'published';

        if ($nama === '' || $jabatan === '' || $isi === '') {
            return [[], 'Nama, jabatan, dan isi testimoni wajib diisi.'];
        }
        $rating = max(1, min(5, $rating));

        return [[
            'nama' => $nama,
            'jabatan' => $jabatan,
            'perusahaan' => $perusahaan !== '' ? $perusahaan : null,
            'isi_testimoni' => $isi,
            'rating' => $rating,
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
        $name = 'testimoni-' . date('YmdHis') . '-' . bin2hex(random_bytes(4)) . '.' . $ext;
        if (!move_uploaded_file($file['tmp_name'], $dir . $name)) {
            return 'ERR:Gagal menyimpan foto.';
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
