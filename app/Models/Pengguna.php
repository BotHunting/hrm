<?php
declare(strict_types=1);

namespace App\Models;

use App\Core\Database;

class Pengguna
{
    public static function all(): array
    {
        return Database::query('SELECT * FROM pengguna ORDER BY id_karyawan')->fetchAll();
    }

    public static function findByIdKaryawan(string $idKaryawan): ?array
    {
        $stmt = Database::query('SELECT * FROM pengguna WHERE id_karyawan = ?', [$idKaryawan]);
        $row = $stmt->fetch();
        return $row === false ? null : $row;
    }

    public static function findByUsername(string $username): ?array
    {
        $stmt = Database::query('SELECT * FROM pengguna WHERE nama_pengguna = ?', [$username]);
        $row = $stmt->fetch();
        return $row === false ? null : $row;
    }

    public static function create(string $idKaryawan, string $namaPengguna, string $password, string $jabatan): bool
    {
        return Database::query(
            'INSERT INTO pengguna (id_karyawan, nama_pengguna, password, jabatan) VALUES (?, ?, ?, ?)',
            [$idKaryawan, $namaPengguna, password_hash($password, PASSWORD_DEFAULT), $jabatan]
        )->rowCount() > 0;
    }

    public static function update(string $idKaryawan, string $namaPengguna, string $password, string $jabatan): bool
    {
        return Database::query(
            'UPDATE pengguna SET nama_pengguna = ?, password = ?, jabatan = ? WHERE id_karyawan = ?',
            [$namaPengguna, password_hash($password, PASSWORD_DEFAULT), $jabatan, $idKaryawan]
        )->rowCount() >= 0;
    }

    /** Ubah password mandiri — hash baru sudah di-hash oleh caller? Tidak: hash di sini. */
    public static function updatePassword(string $idKaryawan, string $passwordBaru): bool
    {
        return Database::query(
            'UPDATE pengguna SET password = ? WHERE id_karyawan = ?',
            [password_hash($passwordBaru, PASSWORD_DEFAULT), $idKaryawan]
        )->rowCount() >= 0;
    }

    public static function delete(string $idKaryawan): bool
    {
        return Database::query('DELETE FROM pengguna WHERE id_karyawan = ?', [$idKaryawan])->rowCount() > 0;
    }
}
