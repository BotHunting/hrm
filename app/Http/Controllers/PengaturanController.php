<?php
declare(strict_types=1);

namespace App\Http\Controllers;

use App\Core\Controller;
use App\Models\Pengaturan;

class PengaturanController extends Controller
{
    protected ?string $layout = 'layouts/dashboard';

    /** Halaman pengaturan identitas situs — admin & ceo boleh melihat. */
    public function index(): void
    {
        $this->view('pengaturan/index', [
            'title' => 'Pengaturan',
            'active' => 'pengaturan',
            'row' => Pengaturan::row(),
            'canEdit' => $this->isCeo(),
            'pesan' => $_SESSION['pesan'] ?? '',
            'pengaturan_error' => $_SESSION['pengaturan_error'] ?? '',
        ]);
        unset($_SESSION['pesan'], $_SESSION['pengaturan_error']);
    }

    /** Simpan pengaturan — hanya CEO (route role:ceo + cek ulang di sini). */
    public function update(): void
    {
        if (!csrf_verify() || !$this->isCeo()) {
            $this->redirect('/pengaturan');
        }

        $data = [
            'nama_perusahaan' => mb_substr(trim((string) ($_POST['nama_perusahaan'] ?? '')), 0, 255),
            'alamat'          => trim((string) ($_POST['alamat'] ?? '')),
            'telepon'         => mb_substr(trim((string) ($_POST['telepon'] ?? '')), 0, 50),
            'email'           => mb_substr(trim((string) ($_POST['email'] ?? '')), 0, 255),
            'website'         => mb_substr(trim((string) ($_POST['website'] ?? '')), 0, 255),
            'logo'            => mb_substr(trim((string) ($_POST['logo'] ?? '')), 0, 255),
        ];

        $email = $data['email'];
        if ($email !== '' && !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            flash_old_input();
            $_SESSION['pengaturan_error'] = 'Format email tidak valid.';
            $this->redirect('/pengaturan');
        }
        foreach (['website'] as $urlField) {
            $u = $data[$urlField];
            if ($u !== '' && !preg_match('#^https?://#i', $u)) {
                flash_old_input();
                $_SESSION['pengaturan_error'] = 'Website harus diawali http:// atau https://';
                $this->redirect('/pengaturan');
            }
        }

        $raw = trim((string) ($_POST['besaran_tunjangan_kinerja'] ?? '0'));
        $data['besaran_tunjangan_kinerja'] = max(0, min((int) preg_replace('/\D/', '', $raw), 1000000000));

        Pengaturan::update($data);
        $_SESSION['pesan'] = 'Pengaturan berhasil disimpan.';
        $this->redirect('/pengaturan');
    }

    private function isCeo(): bool
    {
        return (string) ($_SESSION['jabatan'] ?? '') === 'ceo';
    }
}
