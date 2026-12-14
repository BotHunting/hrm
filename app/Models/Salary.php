<?php
declare(strict_types=1);

namespace App\Models;

use App\Core\Database;

class Salary
{
    public static function all(): array
    {
        return Database::query('SELECT * FROM salary ORDER BY id_jabatan')->fetchAll();
    }

    public static function find(int $id): ?array
    {
        $stmt = Database::query('SELECT * FROM salary WHERE id_jabatan = ?', [$id]);
        $row = $stmt->fetch();
        return $row === false ? null : $row;
    }

    public static function byJabatan(string $jabatan): ?array
    {
        $stmt = Database::query('SELECT * FROM salary WHERE jabatan = ?', [$jabatan]);
        $row = $stmt->fetch();
        return $row === false ? null : $row;
    }

    public static function delete(int $id): bool
    {
        return Database::query('DELETE FROM salary WHERE id_jabatan = ?', [$id])->rowCount() > 0;
    }

    public static function create(string $jabatan, int $upah): bool
    {
        return Database::query(
            'INSERT INTO salary (jabatan, upah, gaji_harian) VALUES (?, ?, ?)',
            [$jabatan, $upah, (int) round($upah / 26)]
        )->rowCount() > 0;
    }

    public static function update(int $id, string $jabatan, int $upah): bool
    {
        return Database::query(
            'UPDATE salary SET jabatan = ?, upah = ?, gaji_harian = ? WHERE id_jabatan = ?',
            [$jabatan, $upah, (int) round($upah / 26), $id]
        )->rowCount() >= 0;
    }
}
