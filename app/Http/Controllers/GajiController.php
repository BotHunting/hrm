<?php
declare(strict_types=1);

namespace App\Http\Controllers;

use App\Core\Controller;
use App\Core\Database;
use App\Models\Gaji;
use App\Models\Karyawan;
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
