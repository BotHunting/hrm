<?php
declare(strict_types=1);

namespace App\Models;

use App\Core\Database;

class Absensi
{
    /** Absensi terakhir tiap karyawan (untuk daftar absensi.php). */
    public static function lastPerKaryawan(array $idsKaryawan): array
    {
        $result = [];
        // Ambil semua absensi urut tanggal desc, ambil yang pertama per karyawan (hindari N+1)
        $all = Database::query('SELECT * FROM absensi ORDER BY tanggal DESC, id_absensi DESC')->fetchAll();
        foreach ($all as $row) {
            $id = (string) $row['id_karyawan'];
            if (in_array($id, $idsKaryawan, true) && !isset($result[$id])) {
                $result[$id] = $row;
            }
        }
        return $result;
    }

    public static function today(string $idKaryawan): ?array
    {
        $stmt = Database::query(
            'SELECT * FROM absensi WHERE id_karyawan = ? AND tanggal = CURDATE()',
            [$idKaryawan]
        );
        $row = $stmt->fetch();
        return $row === false ? null : $row;
    }

    public static function create(array $data): bool
    {
        return Database::query(
            'INSERT INTO absensi (id_karyawan, nama, tanggal, jam_masuk, jam_keluar, keterangan) VALUES (?, ?, ?, ?, ?, ?)',
            [
                $data['id_karyawan'], $data['nama'] ?? null, $data['tanggal'],
                $data['jam_masuk'] ?? null, $data['jam_keluar'] ?? null, $data['keterangan'],
            ]
        )->rowCount() > 0;
    }

    public static function updateKeluar(string $idKaryawan, string $tanggal, string $jamKeluar, string $keterangan): bool
    {
        return Database::query(
            'UPDATE absensi SET jam_keluar = ?, keterangan = ? WHERE id_karyawan = ? AND tanggal = ?',
            [$jamKeluar, $keterangan, $idKaryawan, $tanggal]
        )->rowCount() >= 0;
    }

    public static function laporanTodayExists(string $idKaryawan, string $tanggal): bool
    {
        $stmt = Database::query(
            'SELECT COUNT(*) FROM absensi_laporan WHERE id_karyawan = ? AND tanggal = ?',
            [$idKaryawan, $tanggal]
        );
        return (int) $stmt->fetchColumn() > 0;
    }

    public static function laporanUpsertKeluar(string $idKaryawan, string $nama, string $tanggal, string $jamMasuk, string $jamKeluar, string $keterangan): bool
    {
        if (self::laporanTodayExists($idKaryawan, $tanggal)) {
            return Database::query(
                'UPDATE absensi_laporan SET jam_keluar = ?, keterangan = ? WHERE id_karyawan = ? AND tanggal = ?',
                [$jamKeluar, $keterangan, $idKaryawan, $tanggal]
            )->rowCount() >= 0;
        }
        return Database::query(
            'INSERT INTO absensi_laporan (id_karyawan, nama, tanggal, jam_masuk, jam_keluar, keterangan) VALUES (?, ?, ?, ?, ?, ?)',
            [$idKaryawan, $nama, $tanggal, $jamMasuk, $jamKeluar, $keterangan]
        )->rowCount() > 0;
    }

    public static function laporanCreate(string $idKaryawan, string $nama, string $tanggal, string $jamMasuk, string $jamKeluar, string $keterangan, string $alasan): bool
    {
        return Database::query(
            'INSERT INTO absensi_laporan (id_karyawan, nama, tanggal, jam_masuk, jam_keluar, keterangan, alasan) VALUES (?, ?, ?, ?, ?, ?, ?)',
            [$idKaryawan, $nama, $tanggal, $jamMasuk, $jamKeluar, $keterangan, $alasan]
        )->rowCount() > 0;
    }
}
