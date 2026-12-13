<?php
declare(strict_types=1);

namespace App\Models;

use App\Core\Database;

class Testimoni
{
    private static ?bool $tableExists = null;

    private static function ready(): bool
    {
        if (self::$tableExists === null) {
            try {
                self::$tableExists = (int) Database::query(
                    "SELECT COUNT(*) FROM information_schema.TABLES
                     WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'testimonials'"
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
            "SELECT * FROM testimonials WHERE status = 'published' ORDER BY urutan ASC, created_at DESC"
        )->fetchAll();
    }

    // ---------- Admin ----------

    public static function allAdmin(): array
    {
        if (!self::ready()) {
            return [];
        }
        return Database::query('SELECT * FROM testimonials ORDER BY urutan ASC, created_at DESC')->fetchAll();
    }

    public static function find(int $id): ?array
    {
        if (!self::ready()) {
            return null;
        }
        $stmt = Database::query('SELECT * FROM testimonials WHERE id_testimoni = ?', [$id]);
        $row = $stmt->fetch();
        return $row === false ? null : $row;
    }

    public static function create(array $d): int
    {
        Database::query(
            'INSERT INTO testimonials (nama, jabatan, perusahaan, isi_testimoni, rating, foto, urutan, status)
             VALUES (?, ?, ?, ?, ?, ?, ?, ?)',
            [
                $d['nama'], $d['jabatan'], $d['perusahaan'], $d['isi_testimoni'],
                $d['rating'], $d['foto'], $d['urutan'], $d['status'],
            ]
        );
        return (int) Database::pdo()->lastInsertId();
    }

    public static function update(int $id, array $d): bool
    {
        return Database::query(
            'UPDATE testimonials SET nama=?, jabatan=?, perusahaan=?, isi_testimoni=?, rating=?, foto=?, urutan=?, status=? WHERE id_testimoni=?',
            [
                $d['nama'], $d['jabatan'], $d['perusahaan'], $d['isi_testimoni'],
                $d['rating'], $d['foto'], $d['urutan'], $d['status'], $id,
            ]
        )->rowCount() >= 0;
    }

    public static function delete(int $id): bool
    {
        return Database::query('DELETE FROM testimonials WHERE id_testimoni = ?', [$id])->rowCount() > 0;
    }
}
