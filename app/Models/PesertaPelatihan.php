<?php
declare(strict_types=1);

namespace App\Models;

use App\Core\Database;

class PesertaPelatihan
{
    public static function find(int $idPeserta): ?array
    {
        $stmt = Database::query('SELECT * FROM peserta_pelatihan WHERE id_peserta = ?', [$idPeserta]);
        $row = $stmt->fetch();
        return $row === false ? null : $row;
    }

    public static function allWithNames(): array
    {
        return Database::query(
            'SELECT peserta_pelatihan.id_peserta, pelatihan.nama_pelatihan, karyawan.nama
             FROM peserta_pelatihan
             INNER JOIN pelatihan ON peserta_pelatihan.id_pelatihan = pelatihan.id_pelatihan
             INNER JOIN karyawan ON peserta_pelatihan.id_karyawan = karyawan.id_karyawan'
        )->fetchAll();
    }

    /** Karyawan yang belum terdaftar di pelatihan tertentu. */
    public static function karyawanBelumTerdaftar(int $idPelatihan): array
    {
        return Database::query(
            'SELECT * FROM karyawan WHERE id_karyawan NOT IN
             (SELECT id_karyawan FROM peserta_pelatihan WHERE id_pelatihan = ?)',
            [$idPelatihan]
        )->fetchAll();
    }

    public static function daftar(int $idPelatihan, string $idKaryawan, string $namaPeserta, string $namaPelatihan, $biaya): bool
    {
        return Database::query(
            'INSERT INTO peserta_pelatihan (id_pelatihan, id_karyawan, nama_peserta, nama_pelatihan, biaya) VALUES (?, ?, ?, ?, ?)',
            [$idPelatihan, $idKaryawan, $namaPeserta, $namaPelatihan, $biaya]
        )->rowCount() > 0;
    }

    /** Update nilai & honor (honor = nilai/100 * biaya), perilaku aksi_penilaian.php lama. */
    public static function updateNilai(int $idPeserta, int $nilai): bool
    {
        $stmt = Database::query('SELECT biaya FROM peserta_pelatihan WHERE id_peserta = ?', [$idPeserta]);
        $biaya = (float) $stmt->fetchColumn();
        $honor = $nilai / 100 * $biaya;
        return Database::query(
            'UPDATE peserta_pelatihan SET nilai = ?, honor_pelatihan = ? WHERE id_peserta = ?',
            [$nilai, $honor, $idPeserta]
        )->rowCount() >= 0;
    }

    /** Data grafik: nama_peserta + nilai. */
    public static function grafik(): array
    {
        return Database::query('SELECT nama_peserta, nilai FROM peserta_pelatihan')->fetchAll();
    }

    /**
     * Riwayat pelatihan yang diikuti satu karyawan (role karyawan).
     * $tahun = null berarti semua tahun; selain itu filter YEAR(tanggal_mulai).
     */
    public static function riwayatKaryawan(string $idKaryawan, ?int $tahun): array
    {
        $sql = 'SELECT pelatihan.*, peserta_pelatihan.id_peserta, peserta_pelatihan.nilai,
                       peserta_pelatihan.honor_pelatihan, peserta_pelatihan.biaya AS biaya_peserta
                FROM peserta_pelatihan
                INNER JOIN pelatihan ON peserta_pelatihan.id_pelatihan = pelatihan.id_pelatihan
                WHERE peserta_pelatihan.id_karyawan = ?';
        $params = [$idKaryawan];
        if ($tahun !== null) {
            $sql .= ' AND YEAR(pelatihan.tanggal_mulai) = ?';
            $params[] = $tahun;
        }
        $sql .= ' ORDER BY pelatihan.tanggal_mulai DESC, pelatihan.id_pelatihan DESC';
        return Database::query($sql, $params)->fetchAll();
    }

    /** Rentang tahun pelatihan karyawan: [tahun awal, tahun berjalan]. */
    public static function tahunRentangKaryawan(string $idKaryawan): array
    {
        $awal = (int) Database::query(
            'SELECT MIN(YEAR(pelatihan.tanggal_mulai)) FROM peserta_pelatihan
             INNER JOIN pelatihan ON peserta_pelatihan.id_pelatihan = pelatihan.id_pelatihan
             WHERE peserta_pelatihan.id_karyawan = ?',
            [$idKaryawan]
        )->fetchColumn();
        $akhir = (int) date('Y');
        if ($awal <= 0) {
            $awal = $akhir;
        }
        return [$awal, $akhir];
    }
}
