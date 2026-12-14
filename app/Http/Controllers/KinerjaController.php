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
        $jabatan = (string) ($_SESSION['jabatan'] ?? 'karyawan');

        // Role karyawan: rekap 12 bulan penilaian milik sendiri per tahun.
        if ($jabatan === 'karyawan') {
            $myId = $this->myIdKaryawan();
            $tahunSekarang = (int) date('Y');
            $tahunOptions = [];
            $tahunTerpilih = $tahunSekarang;
            if ($myId) {
                [$tahunAwal, $tahunAkhir] = Kinerja::tahunRentang($myId);
                for ($t = $tahunAkhir; $t >= $tahunAwal; $t--) {
                    $tahunOptions[] = $t;
                }
                $req = (int) ($_GET['tahun'] ?? 0);
                if ($req >= $tahunAwal && $req <= $tahunAkhir) {
                    $tahunTerpilih = $req;
                }
            }
            $bulanan = $myId ? Kinerja::rekapTahun($myId, $tahunTerpilih) : [];

            $this->view('kinerja/index', [
                'title' => 'Kinerja',
                'active' => 'kinerja',
                'jabatan' => $jabatan,
                'modeKaryawan' => true,
                'namaSendiri' => $myId ? (Karyawan::find($myId)['nama'] ?? '') : '',
                'bulanan' => $bulanan,
                'tahunTerpilih' => $tahunTerpilih,
                'tahunOptions' => $tahunOptions,
                'pesan' => $_SESSION['pesan'] ?? '',
            ]);
            unset($_SESSION['pesan']);
            return;
        }

        $this->view('kinerja/index', [
            'title' => 'Kinerja',
            'active' => 'kinerja',
            'rows' => Kinerja::lastPerKaryawan(),
            'bulan_options' => Kinerja::BULAN,
            'jabatan' => $jabatan,
            'modeKaryawan' => false,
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

    private function myIdKaryawan(): ?string
    {
        $username = (string) ($_SESSION['username'] ?? '');
        return $username !== '' ? Karyawan::idByUsername($username) : null;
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
