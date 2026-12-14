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

    /** Satu baris gaji berdasarkan id_gaji (untuk slip gaji). */
    public static function findById(int $idGaji): ?array
    {
        $stmt = Database::query('SELECT * FROM gaji WHERE id_gaji = ?', [$idGaji]);
        $row = $stmt->fetch();
        return $row === false ? null : $row;
    }

    /**
     * Rekap kehadiran aktual per keterangan pada bulan/tahun tertentu.
     * Return: ['hadir'=>n, 'izin'=>n, 'sakit'=>n, 'alpha'=>n, 'lainnya'=>n]
     */
    public static function rekapAbsensi(string $idKaryawan, int $bulan, int $tahun): array
    {
        $reks = ['hadir' => 0, 'izin' => 0, 'sakit' => 0, 'alpha' => 0, 'lainnya' => 0];
        $stmt = Database::query(
            "SELECT keterangan, COUNT(*) AS jml FROM absensi
             WHERE id_karyawan = ? AND MONTH(tanggal) = ? AND YEAR(tanggal) = ?
             GROUP BY keterangan",
            [$idKaryawan, $bulan, $tahun]
        );
        foreach ($stmt->fetchAll() as $row) {
            $ket = strtolower(trim((string) ($row['keterangan'] ?? '')));
            $jml = (int) $row['jml'];
            match (true) {
                $ket === 'hadir' => $reks['hadir'] += $jml,
                $ket === 'izin'  => $reks['izin']  += $jml,
                $ket === 'sakit' => $reks['sakit'] += $jml,
                $ket === 'alpha', $ket === '' => $reks['alpha'] += $jml,
                default          => $reks['lainnya'] += $jml,
            };
        }
        return $reks;
    }

    /**
     * Honor pelatihan karyawan pada bulan/tahun (berdasar tanggal_mulai pelatihan).
     * Return: ['total' => float, 'program' => int, 'detail' => [...]]
     */
    public static function honorPelatihanPeriode(string $idKaryawan, int $bulan, int $tahun): array
    {
        $stmt = Database::query(
            'SELECT peserta_pelatihan.nama_pelatihan, peserta_pelatihan.nilai, peserta_pelatihan.honor_pelatihan
             FROM peserta_pelatihan
             INNER JOIN pelatihan ON peserta_pelatihan.id_pelatihan = pelatihan.id_pelatihan
             WHERE peserta_pelatihan.id_karyawan = ?
               AND MONTH(pelatihan.tanggal_mulai) = ? AND YEAR(pelatihan.tanggal_mulai) = ?
             ORDER BY pelatihan.tanggal_mulai',
            [$idKaryawan, $bulan, $tahun]
        );
        $detail = $stmt->fetchAll();
        return [
            'total'   => array_sum(array_map(fn($d) => (float) ($d['honor_pelatihan'] ?? 0), $detail)),
            'program' => count($detail),
            'detail'  => $detail,
        ];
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
