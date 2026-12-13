<?php
declare(strict_types=1);

namespace App\Models;

use App\Core\Database;

class Gaji
{
    /** Gaji terakhir per karyawan (query asli gaji.php). */
    public static function lastPerKaryawan(): array
    {
        return Database::query(
            'SELECT * FROM gaji WHERE (id_karyawan, tahun, bulan) IN
             (SELECT id_karyawan, MAX(tahun), MAX(bulan) FROM gaji GROUP BY id_karyawan)'
        )->fetchAll();
    }

    public static function existsLaporan(string $idKaryawan, int $bulan, int $tahun): bool
    {
        $stmt = Database::query(
            'SELECT COUNT(*) FROM gaji_laporan WHERE id_karyawan = ? AND bulan = ? AND tahun = ?',
            [$idKaryawan, (string) $bulan, $tahun]
        );
        return (int) $stmt->fetchColumn() > 0;
    }

    /**
     * Simpan perhitungan gaji ke `gaji` + `gaji_laporan`.
     * Rumus dipertahankan persis dari tambah_gaji.php lama.
     */
    public static function simpan(string $idKaryawan, string $nama, int $bulan, int $tahun, float $gajiPokok, int $jumlahAbsensi, float $tunjanganKinerja, float $jumlahHonor): void
    {
        $pajak = $gajiPokok * 0.025;
        $total = ($gajiPokok * $jumlahAbsensi) + (($tunjanganKinerja / 100) * 520000) + $jumlahHonor - $pajak;

        if (self::existsLaporan($idKaryawan, $bulan, $tahun)) {
            Database::query(
                'UPDATE gaji_laporan SET gaji_pokok=?, jumlah_absensi=?, tunjangan_kinerja=?, jumlah_honor=?, pajak_penghasilan=?, total_gaji=? WHERE id_karyawan=? AND bulan=? AND tahun=?',
                [$gajiPokok, $jumlahAbsensi, $tunjanganKinerja, $jumlahHonor, $pajak, $total, $idKaryawan, (string) $bulan, $tahun]
            );
        } else {
            Database::query(
                'INSERT INTO gaji (id_karyawan, nama, bulan, tahun, gaji_pokok, jumlah_absensi, tunjangan_kinerja, jumlah_honor, pajak_penghasilan, total_gaji) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)',
                [$idKaryawan, $nama, $bulan, $tahun, $gajiPokok, $jumlahAbsensi, $tunjanganKinerja, $jumlahHonor, $pajak, $total]
            );
            Database::query(
                'INSERT INTO gaji_laporan (id_karyawan, nama, bulan, tahun, gaji_pokok, jumlah_absensi, tunjangan_kinerja, jumlah_honor, pajak_penghasilan, total_gaji) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)',
                [$idKaryawan, $nama, $bulan, $tahun, $gajiPokok, $jumlahAbsensi, $tunjanganKinerja, $jumlahHonor, $pajak, $total]
            );
        }
    }
}
