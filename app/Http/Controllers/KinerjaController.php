<?php
declare(strict_types=1);

namespace App\Http\Controllers;

use App\Core\Controller;
use App\Models\Karyawan;
use App\Models\Kinerja;

class KinerjaController extends Controller
{
    protected ?string $layout = 'layouts/dashboard';
    public function index(): void
    {
        $this->view('kinerja/index', [
            'title' => 'Kinerja',
            'active' => 'kinerja',
            'rows' => Kinerja::lastPerKaryawan(),
            'bulan_options' => Kinerja::BULAN,
            'jabatan' => $_SESSION['jabatan'] ?? 'karyawan',
            'pesan' => $_SESSION['pesan'] ?? '',
        ]);
        unset($_SESSION['pesan']);
    }

    public function create(): void
    {
        $this->view('kinerja/create', [
            'title' => 'Tambah Kinerja',
            'active' => 'kinerja',
            'karyawan' => Karyawan::all(),
            'bulan_options' => Kinerja::BULAN,
            'pesan' => $_SESSION['pesan'] ?? '',
        ]);
        unset($_SESSION['pesan']);
    }

    public function store(): void
    {
        if (!csrf_verify()) {
            $this->redirect('/kinerja/tambah');
        }
        $idKaryawan = (string) ($_POST['id_karyawan'] ?? '');
        $karyawan = Karyawan::find($idKaryawan);
        if (!$karyawan) {
            $this->redirect('/kinerja/tambah');
        }

        Kinerja::upsert(
            $idKaryawan,
            (string) $karyawan['nama'],
            (int) ($_POST['bulan'] ?? 0),
            (int) ($_POST['tahun'] ?? 0),
            (int) ($_POST['penilaian'] ?? 0),
            trim((string) ($_POST['saran_rekomendasi'] ?? ''))
        );
        $_SESSION['pesan'] = 'Penilaian kinerja berhasil disimpan!';
        $this->redirect('/kinerja/tambah');
    }

    /** API: GET /api/kinerja?id_karyawan=...&bulan=... (get_performance.php lama) */
    public function apiGet(): void
    {
        $id = (string) ($_GET['id_karyawan'] ?? '');
        $bulan = (int) ($_GET['bulan'] ?? 0);
        if ($id === '' || $bulan < 1 || $bulan > 12) {
            $this->json(['error' => 'Parameter tidak valid'], 400);
        }
        $row = Kinerja::penilaianByBulan($id, $bulan);
        $this->json($row ?: ['error' => 'Gagal mengambil data penilaian kinerja']);
    }
}
