<?php
declare(strict_types=1);

namespace App\Http\Controllers;

use App\Core\Controller;
use App\Core\Database;
use App\Models\Gaji;
use App\Models\Karyawan;
use App\Models\Kinerja;
use App\Models\Salary;

class GajiController extends Controller
{
    protected ?string $layout = 'layouts/dashboard';

    public function index(): void
    {
        $this->view('gaji/index', [
            'title' => 'Penggajian',
            'active' => 'gaji',
            'gaji' => Gaji::all(),
            'bulan_options' => self::BULAN,
            'tahun_options' => Gaji::tahunList(),
            'pesan' => $_SESSION['pesan'] ?? '',
            'gaji_error' => $_SESSION['gaji_error'] ?? '',
        ]);
        unset($_SESSION['pesan'], $_SESSION['gaji_error']);
    }

    public function create(): void
    {
        $this->view('gaji/create', [
            'title' => 'Tambah Gaji',
            'active' => 'gaji',
            'karyawan' => $this->karyawanWithGajiHarian(),
            'bulan_options' => self::BULAN,
            'mode' => 'create',
            'gaji' => null,
            'pesan' => $_SESSION['pesan'] ?? '',
            'gaji_error' => $_SESSION['gaji_error'] ?? '',
        ]);
        unset($_SESSION['pesan'], $_SESSION['gaji_error']);
    }

    public function edit(string $id): void
    {
        $gaji = Gaji::findById((int) $id);
        if (!$gaji) {
            render_error(404);
        }
        $this->view('gaji/create', [
            'title' => 'Edit Gaji',
            'active' => 'gaji',
            'karyawan' => $this->karyawanWithGajiHarian(),
            'bulan_options' => self::BULAN,
            'mode' => 'edit',
            'gaji' => $gaji,
            'pesan' => $_SESSION['pesan'] ?? '',
            'gaji_error' => $_SESSION['gaji_error'] ?? '',
        ]);
        unset($_SESSION['pesan'], $_SESSION['gaji_error']);
    }

    /** Parse & validasi input form gaji. Return null + set error, atau array data valid. */
    private function parseInput(): ?array
    {
        $idKaryawan = trim((string) ($_POST['id_karyawan'] ?? ''));
        $bulan = bulan_ke_int($_POST['bulan'] ?? 0);
        $tahun = (int) ($_POST['tahun'] ?? 0);
        $gajiPokok = (float) ($_POST['gaji_pokok'] ?? -1);
        $jumlahAbsensi = (int) ($_POST['jumlah_absensi'] ?? -1);
        $tunjangan = (float) ($_POST['tunjangan_kinerja'] ?? 0);
        $honor = (float) ($_POST['jumlah_honor'] ?? -1);

        if ($idKaryawan === '' || !Karyawan::find($idKaryawan)) {
            $_SESSION['gaji_error'] = 'Karyawan tidak valid.';
            return null;
        }
        if ($bulan < 1 || $bulan > 12) {
            $_SESSION['gaji_error'] = 'Bulan tidak valid.';
            return null;
        }
        if ($tahun < 2000 || $tahun > 2100) {
            $_SESSION['gaji_error'] = 'Tahun tidak valid.';
            return null;
        }
        if ($gajiPokok < 0 || $jumlahAbsensi < 0 || $honor < 0 || $tunjangan < 0) {
            $_SESSION['gaji_error'] = 'Nominal atau jumlah hari tidak boleh negatif.';
            return null;
        }
        return [
            'id_karyawan' => $idKaryawan,
            'bulan' => $bulan,
            'tahun' => $tahun,
            'gaji_pokok' => $gajiPokok,
            'jumlah_absensi' => $jumlahAbsensi,
            'tunjangan_kinerja' => $tunjangan,
            'jumlah_honor' => $honor,
        ];
    }

    public function store(): void
    {
        if (!csrf_verify()) {
            $this->redirect('/gaji/tambah');
        }
        $data = $this->parseInput();
        if ($data === null) {
            $this->redirect('/gaji/tambah');
        }
        if (Gaji::exists($data['id_karyawan'], $data['bulan'], $data['tahun'])) {
            $_SESSION['gaji_error'] = 'Gaji untuk karyawan ini pada ' . periode_label($data['bulan'], $data['tahun'])
                . ' sudah ada. Gunakan menu Edit untuk mengubah data tersebut.';
            $this->redirect('/gaji/tambah');
        }
        $karyawan = Karyawan::find($data['id_karyawan']);
        $hasil = Gaji::simpan(
            $data['id_karyawan'],
            (string) $karyawan['nama'],
            $data['bulan'],
            $data['tahun'],
            $data['gaji_pokok'],
            $data['jumlah_absensi'],
            $data['tunjangan_kinerja'],
            $data['jumlah_honor']
        );
        $_SESSION['pesan'] = $hasil === 'updated'
            ? 'Data gaji berhasil diperbarui!'
            : 'Data gaji berhasil disimpan!';
        $this->redirect('/gaji');
    }

    public function update(string $id): void
    {
        if (!csrf_verify()) {
            $this->redirect('/gaji/edit/' . (int) $id);
        }
        $gaji = Gaji::findById((int) $id);
        if (!$gaji) {
            render_error(404);
        }
        $data = $this->parseInput();
        if ($data === null) {
            $this->redirect('/gaji/edit/' . (int) $id);
        }
        if (Gaji::exists($data['id_karyawan'], $data['bulan'], $data['tahun'], (int) $id)) {
            $_SESSION['gaji_error'] = 'Gaji untuk karyawan ini pada ' . periode_label($data['bulan'], $data['tahun'])
                . ' sudah ada pada data lain. Pilih periode atau karyawan yang berbeda.';
            $this->redirect('/gaji/edit/' . (int) $id);
        }
        $karyawan = Karyawan::find($data['id_karyawan']);
        Gaji::update(
            (int) $id,
            (string) $karyawan['nama'],
            $data['bulan'],
            $data['tahun'],
            $data['gaji_pokok'],
            $data['jumlah_absensi'],
            $data['tunjangan_kinerja'],
            $data['jumlah_honor'],
            $data['id_karyawan']
        );
        $_SESSION['pesan'] = 'Data gaji berhasil diperbarui!';
        $this->redirect('/gaji');
    }

    /** POST /gaji/hapus/{id} — hapus slip gaji (gaji + gaji_laporan). */
    public function destroy(string $id): void
    {
        if (!csrf_verify()) {
            $this->redirect('/gaji');
        }
        $gaji = Gaji::findById((int) $id);
        if ($gaji && Gaji::delete((int) $id)) {
            $_SESSION['pesan'] = 'Data gaji ' . $gaji['nama'] . ' (' . periode_label($gaji['bulan'], $gaji['tahun']) . ') berhasil dihapus.';
        } else {
            $_SESSION['gaji_error'] = 'Data gaji tidak ditemukan.';
        }
        $this->redirect('/gaji');
    }

    /**
     * POST /gaji/generate — generate draf gaji seluruh karyawan pada bulan/tahun.
     * Melewati karyawan yang sudah punya gaji di periode tersebut.
     */
    public function generate(): void
    {
        if (!csrf_verify()) {
            $this->redirect('/gaji');
        }
        $bulan = bulan_ke_int($_POST['bulan'] ?? 0);
        $tahun = (int) ($_POST['tahun'] ?? 0);
        if ($bulan < 1 || $bulan > 12 || $tahun < 2000 || $tahun > 2100) {
            $_SESSION['gaji_error'] = 'Periode generate tidak valid.';
            $this->redirect('/gaji');
        }
        $hasil = Gaji::generateBulanan($bulan, $tahun);
        $_SESSION['pesan'] = sprintf(
            'Generate gaji %s %d selesai: %d slip dibuat, %d karyawan dilewati (sudah ada gaji periode ini).',
            bulan_label($bulan),
            $tahun,
            $hasil['dibuat'],
            $hasil['dilewati']
        );
        $this->redirect('/gaji');
    }

    /** Parse daftar id dari request (comma-string GET atau ids[] POST) → int[] unik >0. */
    private function parseIds($raw, int $max = 500): array
    {
        if (is_string($raw)) {
            $raw = explode(',', $raw);
        }
        if (!is_array($raw)) {
            return [];
        }
        $ids = [];
        foreach ($raw as $v) {
            $n = (int) $v;
            if ($n > 0) {
                $ids[$n] = true;
            }
        }
        return array_slice(array_keys($ids), 0, $max);
    }

    /**
     * POST /gaji/rekalkulasi — hitung ulang komponen & PPh baris terpilih (ids[]).
     * Me-recompute via Gaji::simpan (idempotent, sinkron gaji + gaji_laporan).
     */
    public function rekalkulasi(): void
    {
        if (!csrf_verify()) {
            $this->redirect('/gaji');
        }
        $ids = $this->parseIds($_POST['ids'] ?? []);
        $ok = 0;
        foreach ($ids as $id) {
            $g = Gaji::findById($id);
            if (!$g) {
                continue;
            }
            Gaji::simpan(
                (string) $g['id_karyawan'],
                (string) $g['nama'],
                bulan_ke_int($g['bulan']),
                (int) $g['tahun'],
                (float) $g['gaji_pokok'],
                (int) $g['jumlah_absensi'],
                (float) $g['tunjangan_kinerja'],
                (float) $g['jumlah_honor']
            );
            $ok++;
        }
        $_SESSION['pesan'] = "Rekalkulasi selesai: $ok data gaji diperbarui.";
        $this->redirect('/gaji');
    }

    /** POST /gaji/hapus-massal — hapus banyak slip terpilih (ids[]). */
    public function hapusMassal(): void
    {
        if (!csrf_verify()) {
            $this->redirect('/gaji');
        }
        $ids = $this->parseIds($_POST['ids'] ?? []);
        $ok = 0;
        foreach ($ids as $id) {
            if (Gaji::delete($id)) {
                $ok++;
            }
        }
        $_SESSION['pesan'] = "Penghapusan massal selesai: $ok data gaji dihapus.";
        $this->redirect('/gaji');
    }

    /**
     * GET /gaji/cetak-terpilih?ids=1,2,3 — cetak gabungan slip A4 untuk baris terpilih.
     */
    public function cetakTerpilih(): void
    {
        $ids = $this->parseIds($_GET['ids'] ?? '');
        if (empty($ids)) {
            render_error(422, 'Tidak ada slip yang dipilih.');
        }
        $placeholders = implode(',', array_fill(0, count($ids), '?'));
        $rows = Database::query(
            "SELECT * FROM gaji WHERE id_gaji IN ($placeholders) ORDER BY tahun DESC, bulan DESC, nama ASC",
            $ids
        )->fetchAll();
        if (empty($rows)) {
            render_error(404, 'Data gaji tidak ditemukan.');
        }
        $slips = [];
        foreach ($rows as $g) {
            $bulan = bulan_ke_int($g['bulan']);
            $tahun = (int) $g['tahun'];
            $karyawan = Karyawan::find((string) $g['id_karyawan']);
            $slips[] = [
                'gaji'     => $g,
                'karyawan' => $karyawan ?: [],
                'reks'     => Gaji::rekapAbsensi((string) $g['id_karyawan'], $bulan, $tahun),
                'bulanNama'=> self::BULAN[$bulan] ?? bulan_label($g['bulan']),
                'nomorRef' => 'GS/' . $tahun . '/' . str_pad((string) $bulan, 2, '0', STR_PAD_LEFT) . '/' . str_pad((string) $g['id_karyawan'], 7, '0', STR_PAD_LEFT),
            ];
        }
        $this->view('gaji/cetak_terpilih', [
            'title' => 'Slip Gaji Terpilih',
            'slips' => $slips,
        ], null);
    }

    /**
     * GET /gaji/kalkulasi?id_karyawan=&bulan=&tahun= — rekap otomatis
     * kehadiran + honor pelatihan + estimasi gaji (JSON).
     */
    public function kalkulasi(): void
    {
        $idKaryawan = (string) ($_GET['id_karyawan'] ?? '');
        $bulan = bulan_ke_int($_GET['bulan'] ?? 0);
        $tahun = (int) ($_GET['tahun'] ?? 0);
        $karyawan = $idKaryawan !== '' ? Karyawan::find($idKaryawan) : null;
        if (!$karyawan || $bulan < 1 || $bulan > 12 || $tahun < 2000 || $tahun > 2100) {
            $this->json(['error' => 'Parameter tidak valid'], 422);
        }

        $gajiHarian = (float) ($karyawan['gaji_harian'] ?? 0);
        $reks = Gaji::rekapAbsensi($idKaryawan, $bulan, $tahun);
        $hadir = $reks['hadir'];
        $honor = Gaji::honorPelatihanPeriode($idKaryawan, $bulan, $tahun);

        // Tunjangan kinerja: penilaian (%) bulan tsb (kinerja_laporan, tanpa filter tahun — sama seperti form lama)
        $penilaian = Kinerja::penilaianByBulan($idKaryawan, $bulan);
        $tunjanganPct = (float) ($penilaian['penilaian'] ?? 0);

        $gajiPokok = $gajiHarian;
        $hitung = Gaji::hitung($gajiPokok, $hadir, $tunjanganPct, (float) $honor['total']);

        $this->json([
            'id_karyawan'       => $idKaryawan,
            'nama'              => $karyawan['nama'],
            'jabatan'           => $karyawan['jabatan'] ?? '',
            'gaji_harian'       => $gajiHarian,
            'rekap_absensi'     => $reks,
            'jumlah_absensi'    => $hadir,
            'tunjangan_kinerja' => $tunjanganPct,
            'honor_pelatihan'   => $honor['total'],
            'honor_program'     => $honor['program'],
            'honor_detail'      => $honor['detail'],
            'sudah_ada'         => Gaji::exists($idKaryawan, $bulan, $tahun),
            'estimasi'          => [
                'gaji_kehadiran'    => $hitung['gaji_kehadiran'],
                'gaji_bruto'        => $hitung['gaji_bruto'],
                'pajak_penghasilan' => $hitung['pajak'],
                'tunjangan_nilai'   => $hitung['tunjangan_nilai'],
                'total_gaji'        => $hitung['total'],
            ],
        ]);
    }

    /** GET /gaji/slip/{id} — slip gaji individual A4 (tanpa layout dashboard). */
    public function slip(string $id): void
    {
        $gaji = Gaji::findById((int) $id);
        if (!$gaji) {
            render_error(404);
        }
        $karyawan = Karyawan::find((string) $gaji['id_karyawan']);
        $bulan = bulan_ke_int($gaji['bulan']);
        $tahun = (int) $gaji['tahun'];

        $this->view('gaji/slip', [
            'title'    => 'Slip Gaji — ' . $gaji['nama'],
            'gaji'     => $gaji,
            'karyawan' => $karyawan ?: [],
            'reks'     => Gaji::rekapAbsensi((string) $gaji['id_karyawan'], $bulan, $tahun),
            'bulanNama'=> self::BULAN[$bulan] ?? bulan_label($gaji['bulan']),
            'nomorRef' => 'GS/' . $tahun . '/' . str_pad((string) $bulan, 2, '0', STR_PAD_LEFT) . '/' . str_pad((string) $gaji['id_karyawan'], 7, '0', STR_PAD_LEFT),
        ], null);
    }

    /**
     * GET /slip-gaji — riwayat gaji milik sendiri (khusus role karyawan).
     * Filter tahun via ?tahun=YYYY; default tahun berjalan.
     */
    public function saya(): void
    {
        $myId = $this->myIdKaryawan();
        $tahunSekarang = (int) date('Y');
        $tahunOptions = [];
        $tahunTerpilih = $tahunSekarang;
        if ($myId) {
            [$tahunAwal, $tahunAkhir] = Gaji::tahunRentangKaryawan($myId);
            for ($t = $tahunAkhir; $t >= $tahunAwal; $t--) {
                $tahunOptions[] = $t;
            }
            $req = (int) ($_GET['tahun'] ?? $tahunAkhir);
            if ($req >= $tahunAwal && $req <= $tahunAkhir) {
                $tahunTerpilih = $req;
            }
        }
        $semua = $myId ? Gaji::riwayatKaryawan($myId) : [];
        $riwayat = array_values(array_filter(
            $semua,
            fn($g) => (int) $g['tahun'] === $tahunTerpilih
        ));

        $this->view('gaji/saya', [
            'title'      => 'Slip Gaji Saya',
            'active'     => 'slip-gaji',
            'riwayat'    => $riwayat,
            'tahunTerpilih' => $tahunTerpilih,
            'tahunOptions'  => $tahunOptions,
            'namaSendiri'   => $myId ? (Karyawan::find($myId)['nama'] ?? '') : '',
            'bulanNama'  => self::BULAN,
            'pesan'      => $_SESSION['pesan'] ?? '',
        ]);
        unset($_SESSION['pesan']);
    }

    /**
     * GET /slip-gaji/cetak/{id} — cetak slip gaji milik sendiri.
     * IDOR guard: id_karyawan record wajib sama dengan session.
     */
    public function cetakSendiri(string $id): void
    {
        $gaji = Gaji::findById((int) $id);
        $myId = $this->myIdKaryawan();
        if (!$gaji || !$myId || (int) $gaji['id_karyawan'] !== (int) $myId) {
            render_error(403, 'Anda tidak memiliki akses ke slip gaji ini.');
        }

        $karyawan = Karyawan::find((string) $gaji['id_karyawan']);
        $bulan = bulan_ke_int($gaji['bulan']);
        $tahun = (int) $gaji['tahun'];

        $this->view('gaji/slip', [
            'title'    => 'Slip Gaji — ' . $gaji['nama'],
            'gaji'     => $gaji,
            'karyawan' => $karyawan ?: [],
            'reks'     => Gaji::rekapAbsensi((string) $gaji['id_karyawan'], $bulan, $tahun),
            'bulanNama'=> self::BULAN[$bulan] ?? bulan_label($gaji['bulan']),
            'nomorRef' => 'GS/' . $tahun . '/' . str_pad((string) $bulan, 2, '0', STR_PAD_LEFT) . '/' . str_pad((string) $gaji['id_karyawan'], 7, '0', STR_PAD_LEFT),
        ], null);
    }

    private function myIdKaryawan(): ?string
    {
        $username = (string) ($_SESSION['username'] ?? '');
        return $username !== '' ? Karyawan::idByUsername($username) : null;
    }

    public function besaran(): void
    {
        // Render langsung daftar besaran gaji (hindari redirect ke route admin-only).
        $this->view('jabatan/index', [
            'title' => 'Besaran Gaji',
            'active' => 'gaji',
            'jabatan' => \App\Models\Salary::all(),
        ]);
    }

    /** API: GET /api/gaji-by-jabatan?jabatan=... (fetch_gaji.php lama) */
    public function apiByJabatan(): void
    {
        $jabatan = trim((string) ($_GET['jabatan'] ?? ''));
        $row = $jabatan !== '' ? Salary::byJabatan($jabatan) : null;
        if (!$row) {
            $this->json(['ok' => false, 'error' => 'Jabatan tidak ditemukan'], 404);
        }
        $rp = static fn($n) => 'Rp ' . number_format((float) $n, 0, ',', '.');
        $this->json([
            'ok'                  => true,
            'jabatan'             => (string) $row['jabatan'],
            'upah'                => (int) $row['upah'],
            'upah_formatted'      => $rp($row['upah']),
            'gaji_harian'         => (int) $row['gaji_harian'],
            'gaji_harian_formatted' => $rp($row['gaji_harian']),
        ]);
    }

    /** API: GET /api/karyawan/{id}/gaji-harian (get_salary.php lama) */
    public function apiGajiHarian(string $id): void
    {
        $karyawan = Karyawan::find($id);
        if (!$karyawan) {
            $this->json(['error' => 'ID Karyawan tidak ditemukan'], 404);
        }
        $this->json(['gaji_harian' => $karyawan['gaji_harian']]);
    }

    private function karyawanWithGajiHarian(): array
    {
        return Database::query(
            'SELECT karyawan.id_karyawan, karyawan.nama, karyawan.jabatan, salary.gaji_harian
             FROM karyawan LEFT OUTER JOIN salary ON salary.jabatan = karyawan.jabatan
             ORDER BY karyawan.id_karyawan'
        )->fetchAll();
    }

    private const BULAN = [
        1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
        5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
        9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember',
    ];
}
