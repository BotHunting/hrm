<?php
declare(strict_types=1);

namespace App\Models;

use App\Core\Database;

class Pelatihan
{
    public static function all(): array
    {
        return Database::query('SELECT * FROM pelatihan ORDER BY id_pelatihan')->fetchAll();
    }

    public static function find(int $id): ?array
    {
        $stmt = Database::query('SELECT * FROM pelatihan WHERE id_pelatihan = ?', [$id]);
        $row = $stmt->fetch();
        return $row === false ? null : $row;
    }

    public static function create(array $d): bool
    {
        return Database::query(
            'INSERT INTO pelatihan (nama_pelatihan, tanggal_mulai, tanggal_selesai, lokasi, durasi, biaya) VALUES (?, ?, ?, ?, ?, ?)',
            [$d['nama_pelatihan'], $d['tanggal_mulai'], $d['tanggal_selesai'], $d['lokasi'], $d['durasi'], $d['biaya']]
        )->rowCount() > 0;
    }

    public static function update(int $id, array $d): bool
    {
        return Database::query(
            'UPDATE pelatihan SET nama_pelatihan=?, tanggal_mulai=?, tanggal_selesai=?, lokasi=?, durasi=?, biaya=? WHERE id_pelatihan=?',
            [$d['nama_pelatihan'], $d['tanggal_mulai'], $d['tanggal_selesai'], $d['lokasi'], $d['durasi'], $d['biaya'], $id]
        )->rowCount() >= 0;
    }

    public static function delete(int $id): bool
    {
        return Database::query('DELETE FROM pelatihan WHERE id_pelatihan = ?', [$id])->rowCount() > 0;
    }

    /** Peserta per pelatihan: id_pelatihan => [ ['id_karyawan'=>..,'nama'=>..], ... ] */
    public static function pesertaPerPelatihan(): array
    {
        $rows = Database::query(
            'SELECT peserta_pelatihan.id_pelatihan, peserta_pelatihan.nilai, karyawan.id_karyawan, karyawan.nama
             FROM peserta_pelatihan
             INNER JOIN karyawan ON karyawan.id_karyawan = peserta_pelatihan.id_karyawan'
        )->fetchAll();
        $map = [];
        foreach ($rows as $r) {
            $map[(int) $r['id_pelatihan']][] = $r;
        }
        return $map;
    }
}
