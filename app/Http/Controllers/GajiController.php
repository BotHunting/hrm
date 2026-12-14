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
            'gaji' => Gaji::lastPerKaryawan(),
            'pesan' => $_SESSION['pesan'] ?? '',
        ]);
        unset($_SESSION['pesan']);
    }

    public function create(): void
    {
        $this->view('gaji/create', [
            'title' => 'Tambah Gaji',
            'active' => 'gaji',
            'karyawan' => $this->karyawanWithGajiHarian(),
            'bulan_options' => self::BULAN,
            'pesan' => $_SESSION['pesan'] ?? '',
        ]);
        unset($_SESSION['pesan']);
    }

    public function store(): void
    {
        if (!csrf_verify()) {
            $this->redirect('/gaji/tambah');
        }
        $idKaryawan = (string) ($_POST['id_karyawan'] ?? '');
        $karyawan = Karyawan::find($idKaryawan);
        if (!$karyawan) {
            $this->redirect('/gaji/tambah');
        }

        Gaji::simpan(
            $idKaryawan,
            (string) $karyawan['nama'],
            (int) ($_POST['bulan'] ?? 0),
            (int) ($_POST['tahun'] ?? date('Y')),
            (float) ($_POST['gaji_pokok'] ?? 0),
            (int) ($_POST['jumlah_absensi'] ?? 0),
            (float) ($_POST['tunjangan_kinerja'] ?? 0),
            (float) ($_POST['jumlah_honor'] ?? 0)
        );
        $_SESSION['pesan'] = 'Data gaji berhasil disimpan!';
        $this->redirect('/gaji');
    }

    /**
     * GET /gaji/kalkulasi?id_karyawan=&bulan=&tahun= — rekap otomatis
     * kehadiran + honor pelatihan + estimasi gaji (JSON).
     */
    public function kalkulasi(): void
    {
        $idKaryawan = (string) ($_GET['id_karyawan'] ?? '');
        $bulan = (int) ($_GET['bulan'] ?? 0);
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
        $pajak = $gajiPokok * 0.025;
        $tunjanganNilai = ($tunjanganPct / 100) * 520000;
        $total = ($gajiPokok * $hadir) + $tunjanganNilai + $honor['total'] - $pajak;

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
            'estimasi'          => [
                'gaji_pokok'        => $gajiPokok,
                'pajak_penghasilan' => $pajak,
                'tunjangan_nilai'   => $tunjanganNilai,
                'total_gaji'        => $total,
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
        $bulan = (int) $gaji['bulan'];
        $tahun = (int) $gaji['tahun'];

        $this->view('gaji/slip', [
            'title'    => 'Slip Gaji — ' . $gaji['nama'],
            'gaji'     => $gaji,
            'karyawan' => $karyawan ?: [],
            'reks'     => Gaji::rekapAbsensi((string) $gaji['id_karyawan'], $bulan, $tahun),
            'bulanNama'=> self::BULAN[$bulan] ?? (string) $bulan,
            'nomorRef' => 'GS/' . $tahun . '/' . str_pad((string) $bulan, 2, '0', STR_PAD_LEFT) . '/' . str_pad((string) $gaji['id_karyawan'], 7, '0', STR_PAD_LEFT),
        ], null);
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
        $jabatan = (string) ($_GET['jabatan'] ?? '');
        $this->json(Salary::byJabatan($jabatan) ?: ['upah' => 0, 'gaji_harian' => 0]);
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
