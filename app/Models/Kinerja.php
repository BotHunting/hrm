<?php
declare(strict_types=1);

namespace App\Models;

use App\Core\Database;

class Kinerja
{
    public const BULAN = [
        1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
        5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
        9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember',
    ];

    public static function kategori(int $nilai): string
    {
        return match (true) {
            $nilai >= 81 => 'Sangat Baik',
            $nilai >= 61 => 'Baik',
            $nilai >= 51 => 'Cukup Baik',
            $nilai >= 41 => 'Cukup Kurang',
            $nilai >= 21 => 'Kurang',
            $nilai >= 1  => 'Sangat Kurang',
            default     => '',
        };
    }

    /** Penilaian terakhir per karyawan (query asli kinerja.php). */
    public static function lastPerKaryawan(): array
    {
        return Database::query(
            'SELECT kinerja.*, karyawan.nama
             FROM kinerja
             INNER JOIN (
                 SELECT id_karyawan, MAX(bulan) AS max_bulan
                 FROM kinerja GROUP BY id_karyawan
             ) AS max_kinerja
               ON kinerja.id_karyawan = max_kinerja.id_karyawan
              AND kinerja.bulan = max_kinerja.max_bulan
             INNER JOIN karyawan ON kinerja.id_karyawan = karyawan.id_karyawan'
        )->fetchAll();
    }

    public static function find(string $idKaryawan, int $bulan, int $tahun): ?array
    {
        $stmt = Database::query(
            'SELECT * FROM kinerja WHERE id_karyawan = ? AND bulan = ? AND tahun = ?',
            [$idKaryawan, $bulan, $tahun]
        );
        $row = $stmt->fetch();
        return $row === false ? null : $row;
    }

    /**
     * Rumus nominal tunjangan kinerja: persentase absensi (0–100) × besaran tunjangan.
     * Dibulatkan ke Rupiah penuh dan tidak pernah negatif.
     */
    public static function hitungNominal(float $persenAbsensi, int $besaran): int
    {
        if ($besaran <= 0) {
            return 0;
        }
        return max(0, (int) round(max(0.0, min(100.0, $persenAbsensi)) / 100 * $besaran));
    }

    /** Periode default daftar admin: (tahun,bulan) terbaru yang punya data; fallback bulan berjalan. */
    public static function periodeDefault(): array
    {
        $row = Database::query(
            'SELECT tahun, bulan FROM kinerja ORDER BY tahun DESC, bulan DESC LIMIT 1'
        )->fetch();
        if ($row) {
            return [(int) $row['bulan'], (int) $row['tahun']];
        }
        return [(int) date('n'), (int) date('Y')];
    }

    /**
     * Semua karyawan untuk satu periode (bulan+tahun) — LEFT JOIN ke penilaian.
     * Karyawan yang belum dinilai tetap tampil (penilaian NULL).
     */
    public static function periodeRows(int $bulan, int $tahun): array
    {
        return Database::query(
            'SELECT karyawan.id_karyawan, karyawan.nama,
                    k.id_kinerja, k.penilaian, k.kategori_penilaian,
                    l.saran_rekomendasi, l.nominal_kinerja,
                    l.persentase_absensi, l.besaran_tunjangan
             FROM karyawan
             LEFT JOIN kinerja k
               ON k.id_karyawan = karyawan.id_karyawan AND k.bulan = ? AND k.tahun = ?
             LEFT JOIN kinerja_laporan l
               ON l.id_karyawan = karyawan.id_karyawan AND l.bulan = ? AND l.tahun = ?
             ORDER BY karyawan.nama ASC',
            [$bulan, $tahun, $bulan, $tahun]
        )->fetchAll();
    }

    /**
     * Upsert ke kinerja + sinkron ke kinerja_laporan.
     * $persen: persentase absensi periode (0–100). $besaranOverride: besaran tunjangan
     * versi CEO — null berarti mengikuti pengaturan global (pengaturan_situs).
     * Nominal dihitung via hitungNominal() dengan besaran efektif (override ?? global).
     * Bila $persen null, kolom tunjangan tidak disentuh.
     */
    public static function upsert(string $idKaryawan, string $nama, int $bulan, int $tahun, int $penilaian, string $saran, ?float $persen = null, ?int $besaranOverride = null): void
    {
        $kategori = self::kategori($penilaian);
        $punyaTunjangan = $persen !== null;
        $nominal = $punyaTunjangan ? self::hitungNominal($persen, self::besaranEfektif($besaranOverride)) : null;

        if (self::find($idKaryawan, $bulan, $tahun)) {
            Database::query(
                'UPDATE kinerja SET penilaian = ?, kategori_penilaian = ? WHERE id_karyawan = ? AND bulan = ? AND tahun = ?',
                [$penilaian, $kategori, $idKaryawan, $bulan, $tahun]
            );
        } else {
            Database::query(
                'INSERT INTO kinerja (id_karyawan, bulan, tahun, penilaian, kategori_penilaian) VALUES (?, ?, ?, ?, ?)',
                [$idKaryawan, $bulan, $tahun, $penilaian, $kategori]
            );
        }

        $stmt = Database::query(
            'SELECT id_kinerja FROM kinerja_laporan WHERE id_karyawan = ? AND bulan = ? AND tahun = ?',
            [$idKaryawan, $bulan, $tahun]
        );
        if ($stmt->fetch()) {
            if ($punyaTunjangan) {
                Database::query(
                    'UPDATE kinerja_laporan SET nama=?, penilaian=?, kategori_penilaian=?, saran_rekomendasi=?, nominal_kinerja=?, persentase_absensi=?, besaran_tunjangan=? WHERE id_karyawan=? AND bulan=? AND tahun=?',
                    [$nama, $penilaian, $kategori, $saran, $nominal, $persen, $besaranOverride, $idKaryawan, $bulan, $tahun]
                );
            } else {
                Database::query(
                    'UPDATE kinerja_laporan SET nama=?, penilaian=?, kategori_penilaian=?, saran_rekomendasi=? WHERE id_karyawan=? AND bulan=? AND tahun=?',
                    [$nama, $penilaian, $kategori, $saran, $idKaryawan, $bulan, $tahun]
                );
            }
        } else {
            Database::query(
                'INSERT INTO kinerja_laporan (id_karyawan, nama, bulan, tahun, penilaian, kategori_penilaian, saran_rekomendasi, nominal_kinerja, persentase_absensi, besaran_tunjangan) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)',
                [$idKaryawan, $nama, $bulan, $tahun, $penilaian, $kategori, $saran, $nominal, $persen, $besaranOverride]
            );
        }
    }

    /** Besaran tunjangan efektif: override per penilaian (CEO) ?? pengaturan global. */
    public static function besaranEfektif(?int $override): int
    {
        return $override !== null ? max(0, $override) : Pengaturan::besaranTunjangan();
    }

    /** Rentang tahun penilaian karyawan: [tahun_pertama, tahun_sekarang]. */
    public static function tahunRentang(string $idKaryawan): array
    {
        $min = Database::query(
            'SELECT MIN(tahun) FROM kinerja WHERE id_karyawan = ?',
            [$idKaryawan]
        )->fetchColumn();
        $awal = $min ? (int) $min : (int) date('Y');
        return [$awal, (int) date('Y')];
    }

    /**
     * Rekap 12 bulan (Januari–Desember) penilaian satu karyawan pada tahun tsb.
     * Gabung saran_rekomendasi dari kinerja_laporan untuk modal detail.
     */
    public static function rekapTahun(string $idKaryawan, int $tahun): array
    {
        $stmt = Database::query(
            'SELECT k.bulan, k.penilaian, k.kategori_penilaian, l.saran_rekomendasi, l.nominal_kinerja,
                    l.persentase_absensi, l.besaran_tunjangan
             FROM kinerja k
             LEFT JOIN kinerja_laporan l
               ON l.id_karyawan = k.id_karyawan AND l.bulan = k.bulan AND l.tahun = k.tahun
             WHERE k.id_karyawan = ? AND k.tahun = ?',
            [$idKaryawan, $tahun]
        );
        $map = [];
        foreach ($stmt->fetchAll() as $row) {
            $map[(int) $row['bulan']] = $row;
        }
        $hasil = [];
        for ($m = 1; $m <= 12; $m++) {
            $r = $map[$m] ?? null;
            $hasil[] = [
                'key'        => $tahun . '-' . str_pad((string) $m, 2, '0', STR_PAD_LEFT),
                'tahun'      => $tahun,
                'bulan'      => $m,
                'penilaian'  => $r ? (float) $r['penilaian'] : null,
                'kategori'   => $r['kategori_penilaian'] ?? '',
                'saran'      => $r['saran_rekomendasi'] ?? '',
                'nominal'    => isset($r['nominal_kinerja']) ? (int) $r['nominal_kinerja'] : null,
                'persen_absensi' => isset($r['persentase_absensi']) && $r['persentase_absensi'] !== null ? (float) $r['persentase_absensi'] : null,
                'besaran'    => isset($r['besaran_tunjangan']) && $r['besaran_tunjangan'] !== null ? (int) $r['besaran_tunjangan'] : null,
                'ada'        => $r !== null,
            ];
        }
        return $hasil;
    }

    /** API get_performance.php lama: penilaian dari kinerja_laporan per bulan. */
    public static function penilaianByBulan(string $idKaryawan, int $bulan, int $tahun = 0): ?array
    {
        if ($tahun > 0) {
            $stmt = Database::query(
                'SELECT * FROM kinerja_laporan WHERE id_karyawan = ? AND bulan = ? AND tahun = ?',
                [$idKaryawan, $bulan, $tahun]
            );
        } else {
            $stmt = Database::query(
                'SELECT * FROM kinerja_laporan WHERE id_karyawan = ? AND bulan = ? ORDER BY tahun DESC LIMIT 1',
                [$idKaryawan, $bulan]
            );
        }
        $row = $stmt->fetch();
        return $row === false ? null : $row;
    }

    /** Semua penilaian (admin) digabung nama karyawan + saran rekomendasi. */
    public static function allWithDetails(): array
    {
        return Database::query(
            'SELECT k.id_kinerja, k.id_karyawan, k.bulan, k.tahun, k.penilaian,
                    k.kategori_penilaian, karyawan.nama, l.saran_rekomendasi
             FROM kinerja k
             INNER JOIN karyawan ON k.id_karyawan = karyawan.id_karyawan
             LEFT JOIN kinerja_laporan l
               ON l.id_karyawan = k.id_karyawan AND l.bulan = k.bulan AND l.tahun = k.tahun
             ORDER BY k.tahun DESC, k.bulan DESC, karyawan.nama ASC'
        )->fetchAll();
    }

    /** Satu baris kinerja berdasarkan PK id_kinerja. */
    public static function findById(int $idKinerja): ?array
    {
        $stmt = Database::query('SELECT * FROM kinerja WHERE id_kinerja = ?', [$idKinerja]);
        $row = $stmt->fetch();
        return $row === false ? null : $row;
    }

    /** Ubah nilai + saran + komponen tunjangan penilaian yang sudah ada. */
    public static function updateById(int $idKinerja, int $penilaian, string $saran, ?float $persen = null, ?int $besaranOverride = null): bool
    {
        $row = self::findById($idKinerja);
        if ($row === null) {
            return false;
        }
        $kategori = self::kategori($penilaian);
        $idKaryawan = (string) $row['id_karyawan'];
        $bulan = (int) $row['bulan'];
        $tahun = (int) $row['tahun'];
        $nama = Karyawan::find($idKaryawan)['nama'] ?? '';
        $punyaTunjangan = $persen !== null;
        $nominal = $punyaTunjangan ? self::hitungNominal($persen, self::besaranEfektif($besaranOverride)) : null;

        Database::query(
            'UPDATE kinerja SET penilaian = ?, kategori_penilaian = ? WHERE id_kinerja = ?',
            [$penilaian, $kategori, $idKinerja]
        );
        $stmt = Database::query(
            'SELECT id_kinerja FROM kinerja_laporan WHERE id_karyawan = ? AND bulan = ? AND tahun = ?',
            [$idKaryawan, $bulan, $tahun]
        );
        if ($stmt->fetch()) {
            if ($punyaTunjangan) {
                Database::query(
                    'UPDATE kinerja_laporan SET nama=?, penilaian=?, kategori_penilaian=?, saran_rekomendasi=?, nominal_kinerja=?, persentase_absensi=?, besaran_tunjangan=? WHERE id_karyawan=? AND bulan=? AND tahun=?',
                    [$nama, $penilaian, $kategori, $saran, $nominal, $persen, $besaranOverride, $idKaryawan, $bulan, $tahun]
                );
            } else {
                Database::query(
                    'UPDATE kinerja_laporan SET nama=?, penilaian=?, kategori_penilaian=?, saran_rekomendasi=? WHERE id_karyawan=? AND bulan=? AND tahun=?',
                    [$nama, $penilaian, $kategori, $saran, $idKaryawan, $bulan, $tahun]
                );
            }
        } else {
            Database::query(
                'INSERT INTO kinerja_laporan (id_karyawan, nama, bulan, tahun, penilaian, kategori_penilaian, saran_rekomendasi, nominal_kinerja, persentase_absensi, besaran_tunjangan) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)',
                [$idKaryawan, $nama, $bulan, $tahun, $penilaian, $kategori, $saran, $nominal, $persen, $besaranOverride]
            );
        }
        return true;
    }

    /** Hapus penilaian dari kedua tabel (kinerja + kinerja_laporan) via kunci komposit. */
    public static function deleteById(int $idKinerja): bool
    {
        $row = self::findById($idKinerja);
        if ($row === null) {
            return false;
        }
        $params = [(string) $row['id_karyawan'], (int) $row['bulan'], (int) $row['tahun']];
        Database::query(
            'DELETE FROM kinerja_laporan WHERE id_karyawan = ? AND bulan = ? AND tahun = ?',
            $params
        );
        Database::query('DELETE FROM kinerja WHERE id_kinerja = ?', [$idKinerja]);
        return true;
    }

    /** Daftar tahun unik pada tabel kinerja (untuk filter), terbaru dulu. */
    public static function tahunList(): array
    {
        $rows = Database::query('SELECT DISTINCT tahun FROM kinerja ORDER BY tahun DESC')->fetchAll();
        $out = [];
        foreach ($rows as $r) {
            $out[] = (int) $r['tahun'];
        }
        $cur = (int) date('Y');
        if (!in_array($cur, $out, true)) {
            array_unshift($out, $cur);
        }
        return $out;
    }

    /**
     * Statistik ringkasan seluruh penilaian.
     * @return array{total:int, rata:float, baik:int, pembinaan:int}
     */
    public static function stats(): array
    {
        $row = Database::query(
            "SELECT COUNT(*) AS total,
                    COALESCE(AVG(penilaian),0) AS rata,
                    SUM(CASE WHEN kategori_penilaian IN ('Sangat Baik','Baik','Cukup Baik') THEN 1 ELSE 0 END) AS baik,
                    SUM(CASE WHEN kategori_penilaian IN ('Cukup Kurang','Kurang','Sangat Kurang') THEN 1 ELSE 0 END) AS pembinaan
             FROM kinerja"
        )->fetch();
        return [
            'total'      => (int) ($row['total'] ?? 0),
            'rata'       => round((float) ($row['rata'] ?? 0), 1),
            'baik'       => (int) ($row['baik'] ?? 0),
            'pembinaan'  => (int) ($row['pembinaan'] ?? 0),
        ];
    }
}
