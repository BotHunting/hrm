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

    /** Upsert ke kinerja + sinkron ke kinerja_laporan (perilaku tambah_kinerja.php lama). */
    public static function upsert(string $idKaryawan, string $nama, int $bulan, int $tahun, int $penilaian, string $saran): void
    {
        $kategori = self::kategori($penilaian);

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
            Database::query(
                'UPDATE kinerja_laporan SET nama=?, penilaian=?, kategori_penilaian=?, saran_rekomendasi=? WHERE id_karyawan=? AND bulan=? AND tahun=?',
                [$nama, $penilaian, $kategori, $saran, $idKaryawan, $bulan, $tahun]
            );
        } else {
            Database::query(
                'INSERT INTO kinerja_laporan (id_karyawan, nama, bulan, tahun, penilaian, kategori_penilaian, saran_rekomendasi) VALUES (?, ?, ?, ?, ?, ?, ?)',
                [$idKaryawan, $nama, $bulan, $tahun, $penilaian, $kategori, $saran]
            );
        }
    }

    /** API get_performance.php lama: penilaian dari kinerja_laporan per bulan. */
    public static function penilaianByBulan(string $idKaryawan, int $bulan): ?array
    {
        $stmt = Database::query(
            'SELECT penilaian FROM kinerja_laporan WHERE id_karyawan = ? AND bulan = ?',
            [$idKaryawan, $bulan]
        );
        $row = $stmt->fetch();
        return $row === false ? null : $row;
    }
}
