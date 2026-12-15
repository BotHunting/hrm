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
            foreach ($details as &$list) {
                foreach ($list as &$d) {
                    $d['tanggal'] = tanggal_label((string) ($d['tanggal'] ?? ''));
                }
                unset($d);
            }
            unset($list);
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

        // Statistik ringkas untuk kartu di atas tabel.
        $stat = [
            'total'       => count($karyawan),
            'belum'       => 0,
            'hadir'       => 0,
            'izin'        => 0,
            'sakit'       => 0,
            'alpha'       => 0,
            'lainnya'     => 0,
            'hari_ini'    => Absensi::hariIni(),
        ];
        foreach ($terakhir as $a) {
            $ket = strtolower(trim((string) ($a['keterangan'] ?? '')));
            if ($ket === 'hadir') {
                $stat['hadir']++;
            } elseif ($ket === 'izin') {
                $stat['izin']++;
            } elseif ($ket === 'sakit') {
                $stat['sakit']++;
            } elseif ($ket === 'alpha' || $ket === '') {
                $stat['alpha']++;
            } else {
                $stat['lainnya']++;
            }
        }
        $stat['belum'] = $stat['total'] - array_sum([$stat['hadir'], $stat['izin'], $stat['sakit'], $stat['alpha'], $stat['lainnya']]);

        $this->view('absensi/index', [
            'title' => 'Absensi',
            'active' => 'absensi',
            'karyawan' => $karyawan,
            'terakhir' => $terakhir,
            'stat' => $stat,
            'jabatan' => $jabatan,
            'modeKaryawan' => false,
            'selfService' => $this->myIdKaryawan() !== null,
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
        $tanggal = trim((string) ($_POST['tanggal'] ?? ''));
        $jamMasuk = trim((string) ($_POST['jam_masuk'] ?? ''));
        $jamKeluar = trim((string) ($_POST['jam_keluar'] ?? ''));
        $ketRaw = trim((string) ($_POST['keterangan'] ?? ''));
        $keterangan = in_array($ketRaw, ['Hadir', 'Izin', 'Sakit', 'Alpha'], true) ? $ketRaw : '';

        $ts = $tanggal !== '' ? strtotime($tanggal) : false;
        $validTgl = $ts !== false && date('Y-m-d', $ts) === $tanggal;
        $validJam = static fn(string $j): bool => $j === '' || preg_match('/^\d{2}:\d{2}(:\d{2})?$/', $j) === 1;

        if (!$karyawan) {
            $this->renderCreate('Tidak dapat mengambil nama karyawan.');
            return;
        }
        if (!$validTgl || !$validJam($jamMasuk) || !$validJam($jamKeluar) || $keterangan === '') {
            flash_old_input();
            $_SESSION['pesan'] = 'Data absensi tidak valid — periksa tanggal, jam, dan keterangan.';
            $this->redirect('/absensi/tambah');
            return;
        }

        // Izin/Sakit/Alpha tidak mencatat jam — simpan 00:00:00 seperti alur self-service.
        $isHadir = $keterangan === 'Hadir';
        Absensi::create([
            'id_karyawan' => $idKaryawan,
            'nama' => $karyawan['nama'],
            'tanggal' => $tanggal,
            'jam_masuk' => $isHadir ? ($jamMasuk !== '' ? $jamMasuk . (strlen($jamMasuk) === 5 ? ':00' : '') : '00:00:00') : '00:00:00',
            'jam_keluar' => $isHadir ? ($jamKeluar !== '' ? $jamKeluar . (strlen($jamKeluar) === 5 ? ':00' : '') : '00:00:00') : '00:00:00',
            'keterangan' => $keterangan,
        ]);
        $_SESSION['pesan'] = 'Data absensi berhasil ditambahkan.';
        $this->redirect('/absensi');
    }

    // --- Self-service karyawan ---

    /** Pastikan akun punya relasi ke data karyawan; jika tidak, arahkan ke daftar. */
    private function selfFormGuard(): ?string
    {
        $id = $this->myIdKaryawan();
        if (!$id) {
            $_SESSION['absen_pesan'] = 'Akun Anda tidak terhubung ke data karyawan.';
            $this->redirect('/absensi');
        }
        return $id;
    }

    public function masukForm(): void
    {
        $id = $this->selfFormGuard();
        if ($id === null) {
            return;
        }
        $this->view('absensi/form', [
            'title' => 'Absen Masuk',
            'active' => 'absensi',
            'idKaryawan' => $id,
            'nama' => $this->namaKaryawan($id),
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
        $id = $this->selfFormGuard();
        if ($id === null) {
            return;
        }
        $this->view('absensi/form', [
            'title' => 'Absen Keluar',
            'active' => 'absensi',
            'idKaryawan' => $id,
            'nama' => $this->namaKaryawan($id),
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
        $id = $this->selfFormGuard();
        if ($id === null) {
            return;
        }
        $this->view('absensi/alasan', [
            'title' => 'Absen Izin',
            'active' => 'absensi',
            'idKaryawan' => $id,
            'nama' => $this->namaKaryawan($id),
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
        $id = $this->selfFormGuard();
        if ($id === null) {
            return;
        }
        $this->view('absensi/alasan', [
            'title' => 'Absen Sakit',
            'active' => 'absensi',
            'idKaryawan' => $id,
            'nama' => $this->namaKaryawan($id),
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
        if (!$idKaryawan) {
            $_SESSION['absen_pesan'] = 'Akun Anda tidak terhubung ke data karyawan — gunakan menu Tambah Absensi.';
            $this->redirect('/absensi/' . $aksi);
            return;
        }
        $karyawan = Karyawan::find($idKaryawan);
        $nama = $karyawan['nama'] ?? '';
        $hariIni = date('Y-m-d');
        $waktu = date('H:i:s');

        switch ($aksi) {
            case 'masuk':
                if (Absensi::today($idKaryawan)) {
                    flash_old_input();
                    $_SESSION['absen_pesan'] = 'Karyawan sudah melakukan absensi pada hari ini.';
                } else {
                    Absensi::create(['id_karyawan' => $idKaryawan, 'nama' => $nama, 'tanggal' => $hariIni, 'jam_masuk' => $waktu, 'keterangan' => 'Hadir']);
                    $_SESSION['absen_pesan'] = 'Absen masuk berhasil dicatat.';
                }
                break;
            case 'keluar':
                $absen = Absensi::today($idKaryawan);
                if (!$absen) {
                    flash_old_input();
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
                    flash_old_input();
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
            flash_old_input();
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

    private function namaKaryawan(?string $id): string
    {
        return $id ? (string) (Karyawan::find($id)['nama'] ?? '') : '';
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
