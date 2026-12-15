<?php
declare(strict_types=1);

namespace App\Http\Controllers;

use App\Core\Controller;
use App\Core\Database;

class LaporanController extends Controller
{
    protected ?string $layout = 'layouts/dashboard';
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
            'SELECT id_karyawan, nama, bulan, tahun, penilaian, kategori_penilaian, saran_rekomendasi,
                    nominal_kinerja, persentase_absensi, besaran_tunjangan
             FROM kinerja_laporan WHERE bulan = ? AND tahun = ? ORDER BY id_karyawan',
            [$bulan, $tahun]
        )->fetchAll();
        // besaran NULL = ikuti pengaturan global.
        $global = \App\Models\Pengaturan::besaranTunjangan();
        foreach ($rows as &$r) {
            if ($r['besaran_tunjangan'] === null) {
                $r['besaran_tunjangan'] = $global;
            }
        }
        unset($r);

        $this->view('laporan/kinerja', [
            'title' => 'Laporan Kinerja', 'active' => 'laporan',
            'rows' => $rows, 'bulan' => $bulan, 'tahun' => $tahun,
        ]);
    }

    public function pelatihan(): void
    {
        [$bulan, $tahun] = $this->periode();
        $pelatihan = Database::query(
            'SELECT * FROM pelatihan
             WHERE MONTH(tanggal_mulai) = ? AND YEAR(tanggal_mulai) = ?
             ORDER BY id_pelatihan',
            [$bulan, $tahun]
        )->fetchAll();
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
            'bulan' => $bulan, 'tahun' => $tahun,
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

        $view = match ($jenis) {
            'absensi'   => 'laporan/cetak_absensi',
            'gaji'      => 'laporan/cetak_gaji',
            'kinerja'   => 'laporan/cetak_kinerja',
            'pelatihan' => 'laporan/cetak_pelatihan',
            default     => null,
        };
        if ($view === null) {
            http_response_code(404);
            echo '404 - Jenis laporan tidak dikenal';
            return;
        }

        $judul = [
            'absensi'   => 'Cetak Laporan Absensi',
            'gaji'      => 'Cetak Laporan Gaji',
            'kinerja'   => 'Cetak Laporan Kinerja',
            'pelatihan' => 'Cetak Laporan Pelatihan',
        ][$jenis];

        $data = match ($jenis) {
            'absensi' => ['rows' => $this->absensiSummary($bulan, $tahun)],
            'gaji' => ['rows' => $this->dataGajiCetak($bulan, $tahun)],
            'kinerja' => $this->dataKinerjaCetak($bulan, $tahun),
            'pelatihan' => $this->dataPelatihanCetak($bulan, $tahun),
        };

        $this->view($view, $data + [
            'title' => $judul, 'active' => 'laporan',
            'bulan' => $bulan, 'tahun' => $tahun,
        ], null);
    }

    /**
     * Data gaji untuk laporan/cetak — dari gaji_laporan (varchar bulan).
     * Parameter GET opsional `ids` = daftar id_karyawan dipisah koma untuk cetak terpilih.
     */
    private function dataGajiCetak(int $bulan, int $tahun): array
    {
        $sql = 'SELECT id_karyawan, nama, bulan, tahun, gaji_pokok, jumlah_absensi, tunjangan_kinerja, jumlah_honor, pajak_penghasilan, total_gaji
                FROM gaji_laporan WHERE bulan = ? AND tahun = ?';
        $params = [(string) $bulan, $tahun];
        $ids = $this->parseIdKaryawan($_GET['ids'] ?? '');
        if (!empty($ids)) {
            $sql .= ' AND id_karyawan IN (' . implode(',', array_fill(0, count($ids), '?')) . ')';
            foreach ($ids as $id) {
                $params[] = $id;
            }
        }
        $sql .= ' ORDER BY id_karyawan';
        return Database::query($sql, $params)->fetchAll();
    }

    /** Parse ids=id_karyawan comma-string → string[] (id_karyawan bisa non-numerik). */
    private function parseIdKaryawan($raw): array
    {
        if (!is_string($raw) || trim($raw) === '') {
            return [];
        }
        $ids = [];
        foreach (explode(',', $raw) as $v) {
            $v = trim($v);
            if ($v !== '' && strlen($v) <= 20) {
                $ids[$v] = true;
            }
        }
        return array_slice(array_keys($ids), 0, 500);
    }

    /** Data tabel + grafik untuk cetak kinerja. */
    private function dataKinerjaCetak(int $bulan, int $tahun): array
    {
        $rows = Database::query(
            'SELECT id_karyawan, nama, bulan, tahun, penilaian, kategori_penilaian, saran_rekomendasi,
                    nominal_kinerja, persentase_absensi, besaran_tunjangan
             FROM kinerja_laporan WHERE bulan = ? AND tahun = ? ORDER BY id_karyawan',
            [$bulan, $tahun]
        )->fetchAll();
        $global = \App\Models\Pengaturan::besaranTunjangan();
        foreach ($rows as &$r) {
            if ($r['besaran_tunjangan'] === null) {
                $r['besaran_tunjangan'] = $global;
            }
        }
        unset($r);
        return [
            'rows'   => $rows,
            'grafik' => array_map(fn($r) => ['nama' => $r['nama'], 'penilaian' => $r['penilaian']], $rows),
        ];
    }

    /** Data per pelatihan + peserta untuk cetak pelatihan (difilter periode tanggal_mulai). */
    private function dataPelatihanCetak(int $bulan, int $tahun): array
    {
        $pelatihan = Database::query(
            'SELECT * FROM pelatihan
             WHERE MONTH(tanggal_mulai) = ? AND YEAR(tanggal_mulai) = ?
             ORDER BY id_pelatihan',
            [$bulan, $tahun]
        )->fetchAll();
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
        return ['pelatihan' => $pelatihan, 'pesertaMap' => $map];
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
        ]);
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
