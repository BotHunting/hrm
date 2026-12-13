<?php
declare(strict_types=1);

namespace App\Models;

use App\Core\Database;

class TimKami
{
    private static ?bool $tableExists = null;

    private static function ready(): bool
    {
        if (self::$tableExists === null) {
            try {
                self::$tableExists = (int) Database::query(
                    "SELECT COUNT(*) FROM information_schema.TABLES
                     WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'tim_kami'"
                )->fetchColumn() > 0;
            } catch (\Throwable) {
                self::$tableExists = false;
            }
        }
        return self::$tableExists;
    }

    public static function allPublished(): array
    {
        if (!self::ready()) {
            return [];
        }
        return Database::query(
            "SELECT * FROM tim_kami WHERE status = 'published' ORDER BY urutan ASC, id_tim ASC"
        )->fetchAll();
    }

    // ---------- Admin ----------

    public static function allAdmin(): array
    {
        if (!self::ready()) {
            return [];
        }
        return Database::query('SELECT * FROM tim_kami ORDER BY urutan ASC, id_tim ASC')->fetchAll();
    }

    public static function find(int $id): ?array
    {
        if (!self::ready()) {
            return null;
        }
        $stmt = Database::query('SELECT * FROM tim_kami WHERE id_tim = ?', [$id]);
        $row = $stmt->fetch();
        return $row === false ? null : $row;
    }

    public static function create(array $d): int
    {
        Database::query(
            'INSERT INTO tim_kami (nama_divisi, peran_singkat, deskripsi, foto, urutan, status)
             VALUES (?, ?, ?, ?, ?, ?)',
            [
                $d['nama_divisi'], $d['peran_singkat'], $d['deskripsi'],
                $d['foto'], $d['urutan'], $d['status'],
            ]
        );
        return (int) Database::pdo()->lastInsertId();
    }

    public static function update(int $id, array $d): bool
    {
        return Database::query(
            'UPDATE tim_kami SET nama_divisi=?, peran_singkat=?, deskripsi=?, foto=?, urutan=?, status=? WHERE id_tim=?',
            [
                $d['nama_divisi'], $d['peran_singkat'], $d['deskripsi'],
                $d['foto'], $d['urutan'], $d['status'], $id,
            ]
        )->rowCount() >= 0;
    }

    public static function delete(int $id): bool
    {
        return Database::query('DELETE FROM tim_kami WHERE id_tim = ?', [$id])->rowCount() > 0;
    }
}
