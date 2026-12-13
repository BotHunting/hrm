<?php

namespace App\Http\Controllers;

use App\Core\Controller;
use App\Core\Database;

class LaporanController extends Controller
{
    public function index(): void
    {
        $this->view('laporan/index', ['title' => 'Pelaporan', 'active' => 'laporan']);
    }

    public function absensi(): void
    {
        [$bulan, $tahun] = $this->periode();
        $rows = Database::query(
            'SELECT id_karyawan, nama, tanggal, jam_masuk, jam_keluar, keterangan, alasan
             FROM absensi_laporan WHERE MONTH(tanggal) = ? AND YEAR(tanggal) = ?
             ORDER BY tanggal, id_karyawan',
            [$bulan, $tahun]
        )->fetchAll();

        $this->view('laporan/absensi', [
            'title' => 'Laporan Absensi', 'active' => 'laporan',
            'rows' => $rows, 'bulan' => $bulan, 'tahun' => $tahun,
        ]);
    }

    public function gaji(): void
    {
        [$bulan, $tahun] = $this->periode();
        $rows = Database::query(
            'SELECT id_karyawan, nama, bulan, tahun, gaji_pokok, jumlah_absensi, tunjangan_kinerja, jumlah_honor, pajak_penghasilan, total_gaji
             FROM gaji_laporan WHERE bulan = ? AND tahun = ? ORDER BY id_karyawan',
            [(string) $bulan, $tahun]
        )->fetchAll();

        $this->view('laporan/gaji', [
            'title' => 'Laporan Gaji', 'active' => 'laporan',
            'rows' => $rows, 'bulan' => $bulan, 'tahun' => $tahun,
        ]);
    }

    public function kinerja(): void
    {
        [$bulan, $tahun] = $this->periode();
        $rows = Database::query(
            'SELECT id_karyawan, nama, bulan, tahun, penilaian, kategori_penilaian, saran_rekomendasi
             FROM kinerja_laporan WHERE bulan = ? AND tahun = ? ORDER BY id_karyawan',
            [$bulan, $tahun]
        )->fetchAll();

        $this->view('laporan/kinerja', [
            'title' => 'Laporan Kinerja', 'active' => 'laporan',
            'rows' => $rows, 'bulan' => $bulan, 'tahun' => $tahun,
        ]);
    }

    public function pelatihan(): void
    {
        $pelatihan = Database::query('SELECT * FROM pelatihan ORDER BY id_pelatihan')->fetchAll();
        $peserta = Database::query(
            'SELECT pp.id_pelatihan, k.nama AS nama_peserta, pp.nilai
             FROM peserta_pelatihan pp
             INNER JOIN karyawan k ON pp.id_karyawan = k.id_karyawan
             ORDER BY pp.id_peserta'
        )->fetchAll();

        $map = [];
        foreach ($peserta as $p) {
            $map[(int) $p['id_pelatihan']][] = $p;
        }

        $this->view('laporan/pelatihan', [
            'title' => 'Laporan Pelatihan', 'active' => 'laporan',
            'pelatihan' => $pelatihan, 'pesertaMap' => $map,
        ]);
    }

    /** Ringkasan absensi per karyawan (port laporan_absensi_cetak.php). */
    public function cetakAbsensi(): void
    {
        [$bulan, $tahun] = $this->periode();
        $rows = $this->absensiSummary($bulan, $tahun);

        $this->view('laporan/cetak_ringkasan_absensi', [
            'title' => 'Laporan Absensi Karyawan', 'active' => 'laporan',
            'rows' => $rows, 'bulan' => $bulan, 'tahun' => $tahun,
        ], null);
    }

    /** Halaman cetak: /laporan/cetak/{absensi|gaji|kinerja|pelatihan} */
    public function cetak(string $jenis): void
    {
        [$bulan, $tahun] = $this->periode();

        switch ($jenis) {
            case 'absensi':
                $this->view('laporan/cetak_absensi', [
                    'title' => 'Cetak Laporan Absensi', 'active' => 'laporan',
                    'rows' => $this->absensiSummary($bulan, $tahun), 'bulan' => $bulan, 'tahun' => $tahun,
                ], null);
                break;
            case 'gaji':
                $rows = Database::query(
                    'SELECT id_karyawan, nama, bulan, tahun, gaji_pokok, jumlah_absensi, tunjangan_kinerja, jumlah_honor, pajak_penghasilan, total_gaji
                     FROM gaji_laporan WHERE bulan = ? AND tahun = ? ORDER BY id_karyawan',
                    [(string) $bulan, $tahun]
                )->fetchAll();
                $this->view('laporan/cetak_gaji', [
                    'title' => 'Cetak Laporan Gaji', 'active' => 'laporan',
                    'rows' => $rows, 'bulan' => $bulan, 'tahun' => $tahun,
                ], null);
                break;
            case 'kinerja':
                $rows = Database::query(
                    'SELECT id_karyawan, nama, bulan, tahun, penilaian, kategori_penilaian, saran_rekomendasi
                     FROM kinerja_laporan WHERE bulan = ? AND tahun = ? ORDER BY id_karyawan',
                    [$bulan, $tahun]
                )->fetchAll();
                $grafik = array_map(fn($r) => ['nama' => $r['nama'], 'penilaian' => $r['penilaian']], $rows);
                $this->view('laporan/cetak_kinerja', [
                    'title' => 'Cetak Laporan Kinerja', 'active' => 'laporan',
                    'rows' => $rows, 'grafik' => $grafik, 'bulan' => $bulan, 'tahun' => $tahun,
                ], null);
                break;
            case 'pelatihan':
                $pelatihan = Database::query('SELECT * FROM pelatihan ORDER BY id_pelatihan')->fetchAll();
                $peserta = Database::query(
                    'SELECT pp.id_pelatihan, k.nama, pp.nilai, pp.biaya, pp.honor_pelatihan
                     FROM peserta_pelatihan pp
                     INNER JOIN karyawan k ON pp.id_karyawan = k.id_karyawan
                     ORDER BY pp.id_peserta'
                )->fetchAll();
                $map = [];
                foreach ($peserta as $p) {
                    $map[(int) $p['id_pelatihan']][] = $p;
                }
                $this->view('laporan/cetak_pelatihan', [
                    'title' => 'Cetak Laporan Pelatihan', 'active' => 'laporan',
                    'pelatihan' => $pelatihan, 'pesertaMap' => $map,
                ], null);
                break;
            default:
                http_response_code(404);
                echo '404 - Jenis laporan tidak dikenal';
        }
    }

    public function kuantitasSdm(): void
    {
        $rows = Database::query(
            'SELECT jabatan, COUNT(*) AS jumlah_karyawan FROM karyawan GROUP BY jabatan ORDER BY jabatan'
        )->fetchAll();
        $labels = array_column($rows, 'jabatan');
        $data = array_map('intval', array_column($rows, 'jumlah_karyawan'));

        $this->view('laporan/kuantitas_sdm', [
            'title' => 'Kuantitas SDM', 'active' => 'laporan',
            'rows' => $rows, 'labels' => $labels, 'data' => $data,
        ], null);
    }

    /** Agregat Hadir/Izin/Sakit/Alpha per karyawan untuk satu bulan/tahun. */
    private function absensiSummary(int $bulan, int $tahun): array
    {
        return Database::query(
            "SELECT karyawan.id_karyawan, karyawan.nama,
                    SUM(CASE WHEN absensi_laporan.keterangan = 'Hadir' THEN 1 ELSE 0 END) AS hadir,
                    SUM(CASE WHEN absensi_laporan.keterangan = 'Izin' THEN 1 ELSE 0 END) AS izin,
                    SUM(CASE WHEN absensi_laporan.keterangan = 'Sakit' THEN 1 ELSE 0 END) AS sakit,
                    SUM(CASE WHEN absensi_laporan.keterangan = 'Alpha' THEN 1 ELSE 0 END) AS alpha
             FROM karyawan
             LEFT JOIN absensi_laporan ON karyawan.id_karyawan = absensi_laporan.id_karyawan
                  AND MONTH(absensi_laporan.tanggal) = ? AND YEAR(absensi_laporan.tanggal) = ?
             GROUP BY karyawan.id_karyawan ORDER BY karyawan.nama",
            [$bulan, $tahun]
        )->fetchAll();
    }

    /** Ambil bulan/tahun dari request (GET/POST), default bulan & tahun berjalan. */
    private function periode(): array
    {
        $bulan = (int) ($_REQUEST['bulan'] ?? date('n'));
        $tahun = (int) ($_REQUEST['tahun'] ?? date('Y'));
        $bulan = max(1, min(12, $bulan));
        return [$bulan, $tahun];
    }
}
