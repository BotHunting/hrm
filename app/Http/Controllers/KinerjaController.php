<?php
declare(strict_types=1);

namespace App\Http\Controllers;

use App\Core\Controller;
use App\Models\Absensi;
use App\Models\Karyawan;
use App\Models\Kinerja;
use App\Models\Pengaturan;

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
            // Persentase absensi live per bulan + besaran global dari pengaturan situs.
            $persenMap = [];
            $besaranDefault = Pengaturan::besaranTunjangan();
            if ($myId && $bulanan !== []) {
                foreach ($bulanan as $i => $b) {
                    $pm = Absensi::persenPeriodeBanyak([$myId], (int) $b['bulan'], $tahunTerpilih);
                    $persenMap[(int) $b['bulan']] = $pm[$myId] ?? 0.0;
                }
            }
            foreach ($bulanan as &$b) {
                $m = (int) $b['bulan'];
                if ($b['persen_absensi'] === null) {
                    $b['persen_absensi'] = $persenMap[$m] ?? 0.0;
                }
                // besaran null = ikuti pengaturan global; nominal dari besaran efektif.
                $besaranEfektif = Kinerja::besaranEfektif($b['besaran'] === null ? null : (int) $b['besaran']);
                $b['besaran'] = $besaranEfektif;
                $b['nominal'] = Kinerja::hitungNominal((float) $b['persen_absensi'], $besaranEfektif);
            }
            unset($b);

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

        // Periode terpilih via GET (default: periode data terbaru).
        [$defBulan, $defTahun] = Kinerja::periodeDefault();
        $bulan = (int) ($_GET['bulan'] ?? $defBulan);
        $tahun = (int) ($_GET['tahun'] ?? $defTahun);
        if ($bulan < 1 || $bulan > 12) { $bulan = $defBulan; }
        if ($tahun < 2000 || $tahun > (int) date('Y') + 1) { $tahun = $defTahun; }

        $rows = Kinerja::periodeRows($bulan, $tahun);
        $ids = array_map('strval', array_column($rows, 'id_karyawan'));
        $persenMap = Absensi::persenPeriodeBanyak($ids, $bulan, $tahun);
        $besaranDefault = Pengaturan::besaranTunjangan();

        $this->view('kinerja/index', [
            'title' => 'Kinerja',
            'active' => 'kinerja',
            'rows' => $rows,
            'persenMap' => $persenMap,
            'besaranDefault' => $besaranDefault,
            'stats' => Kinerja::stats(),
            'bulan_options' => Kinerja::BULAN,
            'tahun_options' => Kinerja::tahunList(),
            'periodeBulan' => $bulan,
            'periodeTahun' => $tahun,
            'jabatan' => $jabatan,
            'modeKaryawan' => false,
            'pesan' => $_SESSION['pesan'] ?? '',
        ]);
        unset($_SESSION['pesan']);
    }

    public function create(): void
    {
        // Preselect dari baris "Input Nilai" (GET) — hanya mode tambah.
        $preKar = trim((string) ($_GET['id_karyawan'] ?? ''));
        $preBulan = (int) ($_GET['bulan'] ?? 0);
        $preTahun = (int) ($_GET['tahun'] ?? 0);
        $tunjangan = null;
        if ($preKar !== '' && $preBulan >= 1 && $preBulan <= 12 && $preTahun >= 2000) {
            $tunjangan = $this->komponenTunjangan($preKar, $preBulan, $preTahun);
        }

        $this->view('kinerja/create', [
            'title' => 'Tambah Kinerja',
            'active' => 'kinerja',
            'mode' => 'create',
            'karyawan' => Karyawan::all(),
            'bulan_options' => Kinerja::BULAN,
            'tahun' => $preTahun >= 2000 ? $preTahun : (int) date('Y'),
            'bulan_terpilih' => ($preBulan >= 1 && $preBulan <= 12) ? $preBulan : (int) date('n'),
            'karyawan_terpilih' => $preKar,
            'penilaian' => 0,
            'saran' => '',
            'tunjangan' => $tunjangan,
            'canEditNominal' => $this->isCeo(),
            'pesan' => $_SESSION['pesan'] ?? '',
            'kinerja_error' => $_SESSION['kinerja_error'] ?? '',
        ]);
        unset($_SESSION['pesan'], $_SESSION['kinerja_error']);
    }

    public function edit(string $id): void
    {
        $row = Kinerja::findById((int) $id);
        if ($row === null) {
            $_SESSION['pesan'] = 'Data penilaian tidak ditemukan.';
            $this->redirect('/kinerja');
        }
        $laporan = Kinerja::penilaianByBulan(
            (string) $row['id_karyawan'],
            (int) $row['bulan'],
            (int) $row['tahun']
        );
        $this->view('kinerja/create', [
            'title' => 'Edit Kinerja',
            'active' => 'kinerja',
            'mode' => 'edit',
            'kinerja_id' => (int) $row['id_kinerja'],
            'periode' => periode_label($row['bulan'], $row['tahun']),
            'karyawan' => Karyawan::all(),
            'bulan_options' => Kinerja::BULAN,
            'tahun' => (int) $row['tahun'],
            'penilaian' => (int) $row['penilaian'],
            'saran' => (string) ($laporan['saran_rekomendasi'] ?? ''),
            'tunjangan' => $this->komponenTunjangan(
                (string) $row['id_karyawan'],
                (int) $row['bulan'],
                (int) $row['tahun']
            ),
            'canEditNominal' => $this->isCeo(),
            'pesan' => $_SESSION['pesan'] ?? '',
            'kinerja_error' => $_SESSION['kinerja_error'] ?? '',
        ]);
        unset($_SESSION['pesan'], $_SESSION['kinerja_error']);
    }

    public function store(): void
    {
        if (!csrf_verify()) {
            $this->redirect('/kinerja/tambah');
        }
        $data = $this->validasiInput();
        if ($data === null) {
            flash_old_input();
            $_SESSION['kinerja_error'] = 'Data penilaian tidak valid — periksa karyawan, bulan, tahun, nilai (1–100), dan saran.';
            $this->redirect('/kinerja/tambah');
        }
        [$idKaryawan, $bulan, $tahun, $penilaian, $saran] = $data;

        $karyawan = Karyawan::find($idKaryawan);
        if (!$karyawan) {
            flash_old_input();
            $_SESSION['kinerja_error'] = 'Karyawan tidak ditemukan.';
            $this->redirect('/kinerja/tambah');
        }

        // Persentase absensi dihitung ulang server-side dari data absensi periode tsb.
        $persen = Absensi::persenPeriodeBanyak([$idKaryawan], $bulan, $tahun)[$idKaryawan] ?? 0.0;
        // Override besaran hanya dari CEO; role lain mempertahankan override tersimpan (null = ikut global).
        $laporanLama = Kinerja::penilaianByBulan($idKaryawan, $bulan, $tahun);
        $besaranOverride = $this->resolveBesaranOverride($laporanLama);

        $sudahAda = Kinerja::find($idKaryawan, $bulan, $tahun) !== null;
        Kinerja::upsert(
            $idKaryawan,
            (string) $karyawan['nama'],
            $bulan,
            $tahun,
            $penilaian,
            $saran,
            $persen,
            $besaranOverride
        );
        $_SESSION['pesan'] = $sudahAda
            ? 'Penilaian ' . periode_label($bulan, $tahun) . ' untuk ' . $karyawan['nama'] . ' diperbarui!'
            : 'Penilaian kinerja berhasil ditambahkan!';
        $this->redirect('/kinerja?bulan=' . $bulan . '&tahun=' . $tahun);
    }

    public function update(string $id): void
    {
        if (!csrf_verify()) {
            $this->redirect('/kinerja');
        }
        $row = Kinerja::findById((int) $id);
        if ($row === null) {
            $_SESSION['pesan'] = 'Data penilaian tidak ditemukan.';
            $this->redirect('/kinerja');
        }
        $penilaian = (int) ($_POST['penilaian'] ?? 0);
        $saran = trim((string) ($_POST['saran_rekomendasi'] ?? ''));
        if ($penilaian < 1 || $penilaian > 100 || $saran === '') {
            flash_old_input();
            $_SESSION['kinerja_error'] = 'Nilai penilaian harus 1–100 dan saran wajib diisi.';
            $this->redirect('/kinerja/edit/' . (int) $id);
        }
        $persen = Absensi::persenPeriodeBanyak([(string) $row['id_karyawan']], (int) $row['bulan'], (int) $row['tahun'])[(string) $row['id_karyawan']] ?? 0.0;
        $laporanLama = Kinerja::penilaianByBulan((string) $row['id_karyawan'], (int) $row['bulan'], (int) $row['tahun']);
        $besaranOverride = $this->resolveBesaranOverride($laporanLama);
        Kinerja::updateById((int) $id, $penilaian, $saran, $persen, $besaranOverride);
        $_SESSION['pesan'] = 'Penilaian kinerja berhasil diperbarui!';
        $this->redirect('/kinerja?bulan=' . (int) $row['bulan'] . '&tahun=' . (int) $row['tahun']);
    }

    public function destroy(string $id): void
    {
        if (!csrf_verify()) {
            $this->redirect('/kinerja');
        }
        $row = Kinerja::findById((int) $id);
        if (Kinerja::deleteById((int) $id)) {
            $_SESSION['pesan'] = 'Data penilaian berhasil dihapus.';
            if ($row) {
                $this->redirect('/kinerja?bulan=' . (int) $row['bulan'] . '&tahun=' . (int) $row['tahun']);
            }
        } else {
            $_SESSION['pesan'] = 'Data penilaian tidak ditemukan.';
        }
        $this->redirect('/kinerja');
    }

    /**
     * Validasi & normalisasi input form penilaian.
     * @return array{0:string,1:int,2:int,3:int,4:string}|null
     */
    private function validasiInput(): ?array
    {
        $idKaryawan = trim((string) ($_POST['id_karyawan'] ?? ''));
        $bulan = (int) ($_POST['bulan'] ?? 0);
        $tahun = (int) ($_POST['tahun'] ?? 0);
        $penilaian = (int) ($_POST['penilaian'] ?? 0);
        $saran = trim((string) ($_POST['saran_rekomendasi'] ?? ''));

        $tahunMax = (int) date('Y') + 1;
        if ($idKaryawan === ''
            || $bulan < 1 || $bulan > 12
            || $tahun < 2000 || $tahun > $tahunMax
            || $penilaian < 1 || $penilaian > 100
            || $saran === ''
        ) {
            return null;
        }
        return [$idKaryawan, $bulan, $tahun, $penilaian, $saran];
    }

    private function isCeo(): bool
    {
        return (string) ($_SESSION['jabatan'] ?? '') === 'ceo';
    }

    /**
     * Override besaran tunjangan untuk disimpan di kinerja_laporan.
     * Return null = ikuti pengaturan global (pengaturan_situs).
     * CEO: input POST menang (kosong = hapus override, ikut global).
     * Role lain: POST diabaikan — override tersimpan dipertahankan.
     */
    private function resolveBesaranOverride(?array $laporanLama): ?int
    {
        if ($this->isCeo()) {
            return $this->validasiBesaran();
        }
        $tersimpan = $laporanLama['besaran_tunjangan'] ?? null;
        return ($tersimpan !== null && $tersimpan !== '') ? (int) $tersimpan : null;
    }

    /**
     * Komponen tunjangan untuk form: persentase absensi live + besaran efektif
     * (override ?? pengaturan global) + nominal hasil hitungNominal.
     */
    private function komponenTunjangan(string $idKaryawan, int $bulan, int $tahun): array
    {
        $laporan = Kinerja::penilaianByBulan($idKaryawan, $bulan, $tahun);
        $persen = isset($laporan['persentase_absensi']) && $laporan['persentase_absensi'] !== null
            ? (float) $laporan['persentase_absensi']
            : (Absensi::persenPeriodeBanyak([$idKaryawan], $bulan, $tahun)[$idKaryawan] ?? 0.0);
        $override = isset($laporan['besaran_tunjangan']) && $laporan['besaran_tunjangan'] !== null
            ? (int) $laporan['besaran_tunjangan']
            : null;
        $besaran = Kinerja::besaranEfektif($override);
        return [
            'persen'  => $persen,
            'besaran' => $besaran,
            'nominal' => Kinerja::hitungNominal($persen, $besaran),
        ];
    }

    /** Besaran tunjangan (Rupiah) dari POST — CEO only. Null bila kosong/tidak dikirim. */
    private function validasiBesaran(): ?int
    {
        if (!isset($_POST['besaran_tunjangan'])) {
            return null;
        }
        $raw = trim((string) $_POST['besaran_tunjangan']);
        if ($raw === '') {
            return null; // kosong = pakai default/tersimpan
        }
        $angka = (int) preg_replace('/\D/', '', $raw);
        return max(0, min($angka, 1000000000));
    }

    private function myIdKaryawan(): ?string
    {
        $username = (string) ($_SESSION['username'] ?? '');
        return $username !== '' ? Karyawan::idByUsername($username) : null;
    }

    /** API: GET /api/kinerja?id_karyawan=...&bulan=...&tahun=... (cek duplikasi form) */
    public function apiGet(): void
    {
        $id = (string) ($_GET['id_karyawan'] ?? '');
        $bulan = (int) ($_GET['bulan'] ?? 0);
        $tahun = (int) ($_GET['tahun'] ?? 0);
        if ($id === '' || $bulan < 1 || $bulan > 12) {
            $this->json(['error' => 'Parameter tidak valid'], 400);
        }
        $row = Kinerja::penilaianByBulan($id, $bulan, $tahun);
        $t = $this->komponenTunjangan($id, $bulan, $tahun);
        if (!$row) {
            $this->json([
                'ada' => false,
                'persen_absensi' => $t['persen'],
                'besaran' => $t['besaran'],
                'nominal' => $t['nominal'],
            ]);
        }
        $this->json([
            'ada' => true,
            'penilaian' => (float) $row['penilaian'],
            'kategori' => (string) ($row['kategori_penilaian'] ?? ''),
            'saran' => (string) ($row['saran_rekomendasi'] ?? ''),
            'persen_absensi' => $t['persen'],
            'besaran' => $t['besaran'],
            'nominal' => $t['nominal'],
        ]);
    }
}
