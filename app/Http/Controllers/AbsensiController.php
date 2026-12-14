<?php
declare(strict_types=1);

namespace App\Http\Controllers;

use App\Core\Controller;
use App\Models\Absensi;
use App\Models\Karyawan;

class AbsensiController extends Controller
{
    protected ?string $layout = 'layouts/dashboard';
    public function index(): void
    {
        $jabatan = (string) ($_SESSION['jabatan'] ?? 'karyawan');

        // Role karyawan: rekap 12 bulan per tahun milik sendiri saja.
        if ($jabatan === 'karyawan') {
            $myId = $this->myIdKaryawan();
            $tahunSekarang = (int) date('Y');
            $tahunOptions = [];
            $tahunTerpilih = $tahunSekarang;
            if ($myId) {
                [$tahunAwal, $tahunAkhir] = Absensi::tahunRentang($myId);
                for ($t = $tahunAkhir; $t >= $tahunAwal; $t--) {
                    $tahunOptions[] = $t;
                }
                $req = (int) ($_GET['tahun'] ?? 0);
                if ($req >= $tahunAwal && $req <= $tahunAkhir) {
                    $tahunTerpilih = $req;
                }
            }
            $bulanan = $myId ? Absensi::rekapTahun($myId, $tahunTerpilih) : [];
            $details = [];
            foreach ($bulanan as $b) {
                $details[$b['key']] = Absensi::detailBulanan($myId, (int) $b['bulan'], (int) $b['tahun']);
            }
            $this->view('absensi/index', [
                'title' => 'Absensi',
                'active' => 'absensi',
                'jabatan' => $jabatan,
                'modeKaryawan' => true,
                'namaSendiri' => $myId ? (Karyawan::find($myId)['nama'] ?? '') : '',
                'bulanan' => $bulanan,
                'tahunTerpilih' => $tahunTerpilih,
                'tahunOptions' => $tahunOptions,
                'detailsJson' => json_encode($details, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT),
                'pesan' => $_SESSION['pesan'] ?? '',
            ]);
            unset($_SESSION['pesan']);
            return;
        }

        $karyawan = Karyawan::all();
        $ids = array_map(fn($k) => (string) $k['id_karyawan'], $karyawan);
        $terakhir = Absensi::lastPerKaryawan($ids);

        $this->view('absensi/index', [
            'title' => 'Absensi',
            'active' => 'absensi',
            'karyawan' => $karyawan,
            'terakhir' => $terakhir,
            'jabatan' => $jabatan,
            'modeKaryawan' => false,
            'pesan' => $_SESSION['pesan'] ?? '',
        ]);
        unset($_SESSION['pesan']);
    }

    public function create(): void
    {
        $this->view('absensi/create', [
            'title' => 'Tambah Absensi',
            'active' => 'absensi',
            'karyawan' => Karyawan::all(),
            'pesan' => '',
        ]);
    }

    public function store(): void
    {
        if (!csrf_verify()) {
            $this->redirect('/absensi/tambah');
        }
        $idKaryawan = (string) ($_POST['id_karyawan'] ?? '');
        $karyawan = Karyawan::find($idKaryawan);
        if (!$karyawan) {
            $this->renderCreate('Tidak dapat mengambil nama karyawan.');
            return;
        }

        Absensi::create([
            'id_karyawan' => $idKaryawan,
            'nama' => $karyawan['nama'],
            'tanggal' => (string) ($_POST['tanggal'] ?? ''),
            'jam_masuk' => (string) ($_POST['jam_masuk'] ?? ''),
            'jam_keluar' => (string) ($_POST['jam_keluar'] ?? ''),
            'keterangan' => (string) ($_POST['keterangan'] ?? ''),
        ]);
        $_SESSION['pesan'] = 'Data absensi berhasil ditambahkan.';
        $this->redirect('/absensi');
    }

    // --- Self-service karyawan ---

    public function masukForm(): void
    {
        $this->view('absensi/form', [
            'title' => 'Absen Masuk',
            'active' => 'absensi',
            'idKaryawan' => $this->myIdKaryawan(),
            'aksi' => 'masuk',
            'pesan' => $_SESSION['absen_pesan'] ?? '',
        ]);
        unset($_SESSION['absen_pesan']);
    }

    public function masuk(): void
    {
        $this->selfAbsen('masuk');
    }

    public function keluarForm(): void
    {
        $this->view('absensi/form', [
            'title' => 'Absen Keluar',
            'active' => 'absensi',
            'idKaryawan' => $this->myIdKaryawan(),
            'aksi' => 'keluar',
            'pesan' => $_SESSION['absen_pesan'] ?? '',
        ]);
        unset($_SESSION['absen_pesan']);
    }

    public function keluar(): void
    {
        $this->selfAbsen('keluar');
    }

    public function izinForm(): void
    {
        $this->view('absensi/alasan', [
            'title' => 'Absen Izin',
            'active' => 'absensi',
            'idKaryawan' => $this->myIdKaryawan(),
            'aksi' => 'izin',
            'label' => 'Alasan Izin',
            'pesan' => $_SESSION['absen_pesan'] ?? '',
        ]);
        unset($_SESSION['absen_pesan']);
    }

    public function izin(): void
    {
        $this->selfAbsen('izin');
    }

    public function sakitForm(): void
    {
        $this->view('absensi/alasan', [
            'title' => 'Absen Sakit',
            'active' => 'absensi',
            'idKaryawan' => $this->myIdKaryawan(),
            'aksi' => 'sakit',
            'label' => 'Alasan Sakit',
            'pesan' => $_SESSION['absen_pesan'] ?? '',
        ]);
        unset($_SESSION['absen_pesan']);
    }

    public function sakit(): void
    {
        $this->selfAbsen('sakit');
    }

    public function bolosForm(): void
    {
        $this->view('absensi/alasan_admin', [
            'title' => 'Absen Bolos (Alpha)',
            'active' => 'absensi',
            'karyawan' => Karyawan::all(),
            'pesan' => $_SESSION['absen_pesan'] ?? '',
        ]);
        unset($_SESSION['absen_pesan']);
    }

    public function bolos(): void
    {
        if (!csrf_verify()) {
            $this->redirect('/absensi/bolos');
        }
        $idKaryawan = (string) ($_POST['id_karyawan'] ?? '');
        $karyawan = Karyawan::find($idKaryawan);
        $this->catatStatus($idKaryawan, $karyawan ? $karyawan['nama'] : '', 'Alpha', (string) ($_POST['alasan'] ?? ''));
    }

    private function selfAbsen(string $aksi): void
    {
        if (!csrf_verify()) {
            $this->redirect('/absensi/' . $aksi);
        }
        $idKaryawan = $this->myIdKaryawan();
        $karyawan = $idKaryawan ? Karyawan::find($idKaryawan) : null;
        $nama = $karyawan['nama'] ?? '';
        $hariIni = date('Y-m-d');
        $waktu = date('H:i:s');

        switch ($aksi) {
            case 'masuk':
                if (Absensi::today($idKaryawan)) {
                    $_SESSION['absen_pesan'] = 'Karyawan sudah melakukan absensi pada hari ini.';
                } else {
                    Absensi::create(['id_karyawan' => $idKaryawan, 'nama' => $nama, 'tanggal' => $hariIni, 'jam_masuk' => $waktu, 'keterangan' => 'Hadir']);
                    $_SESSION['absen_pesan'] = 'Absen masuk berhasil dicatat.';
                }
                break;
            case 'keluar':
                $absen = Absensi::today($idKaryawan);
                if (!$absen) {
                    $_SESSION['absen_pesan'] = 'Karyawan belum melakukan absen masuk hari ini.';
                } else {
                    Absensi::updateKeluar($idKaryawan, $hariIni, $waktu, 'Hadir');
                    Absensi::laporanUpsertKeluar($idKaryawan, $nama, $hariIni, (string) $absen['jam_masuk'], $waktu, 'Hadir');
                    $_SESSION['absen_pesan'] = 'Absen keluar berhasil dicatat.';
                }
                break;
            case 'izin':
            case 'sakit':
                $ket = $aksi === 'izin' ? 'Izin' : 'Sakit';
                if (Absensi::today($idKaryawan)) {
                    $_SESSION['absen_pesan'] = 'Karyawan sudah melakukan absensi pada hari ini.';
                } else {
                    Absensi::create(['id_karyawan' => $idKaryawan, 'nama' => $nama, 'tanggal' => $hariIni, 'jam_masuk' => '00:00:00', 'jam_keluar' => '00:00:00', 'keterangan' => $ket]);
                    Absensi::laporanCreate($idKaryawan, $nama, $hariIni, '00:00:00', '00:00:00', $ket, (string) ($_POST['alasan'] ?? ''));
                    $_SESSION['absen_pesan'] = "Absen dengan keterangan '{$ket}' berhasil dicatat.";
                }
                break;
        }
        $this->redirect('/absensi/' . $aksi);
    }

    private function catatStatus(string $idKaryawan, string $nama, string $keterangan, string $alasan): void
    {
        if (!csrf_verify()) {
            $this->redirect('/absensi/bolos');
        }
        $hariIni = date('Y-m-d');
        if (Absensi::today($idKaryawan)) {
            $_SESSION['absen_pesan'] = 'Karyawan sudah melakukan absensi pada hari ini.';
        } else {
            Absensi::create(['id_karyawan' => $idKaryawan, 'nama' => $nama, 'tanggal' => $hariIni, 'jam_masuk' => '00:00:00', 'jam_keluar' => '00:00:00', 'keterangan' => $keterangan]);
            Absensi::laporanCreate($idKaryawan, $nama, $hariIni, '00:00:00', '00:00:00', $keterangan, $alasan);
            $_SESSION['absen_pesan'] = "Absen dengan keterangan '{$keterangan}' berhasil dicatat.";
        }
        $this->redirect('/absensi/bolos');
    }

    private function myIdKaryawan(): ?string
    {
        $username = (string) ($_SESSION['username'] ?? '');
        return $username !== '' ? Karyawan::idByUsername($username) : null;
    }

    private function renderCreate(string $pesan): void
    {
        $this->view('absensi/create', [
            'title' => 'Tambah Absensi',
            'active' => 'absensi',
            'karyawan' => Karyawan::all(),
            'pesan' => $pesan,
        ]);
    }
}
