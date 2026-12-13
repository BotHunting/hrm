<?php
declare(strict_types=1);

namespace App\Models;

use App\Core\Database;

class Galery
{
    private static ?bool $tableExists = null;

    private static function ready(): bool
    {
        if (self::$tableExists === null) {
            try {
                self::$tableExists = (int) Database::query(
                    "SELECT COUNT(*) FROM information_schema.TABLES
                     WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'galery'"
                )->fetchColumn() > 0;
            } catch (\Throwable) {
                self::$tableExists = false;
            }
        }
        return self::$tableExists;
    }

    /** Item published diurutkan by urutan lalu terbaru. */
    public static function allPublished(): array
    {
        if (!self::ready()) {
            return [];
        }
        return Database::query(
            "SELECT * FROM galery WHERE status = 'published' ORDER BY urutan ASC, created_at DESC"
        )->fetchAll();
    }

    public static function getDistinctCategories(): array
    {
        if (!self::ready()) {
            return [];
        }
        return array_column(Database::query(
            "SELECT DISTINCT kategori FROM galery WHERE status = 'published' ORDER BY kategori"
        )->fetchAll(), 'kategori');
    }

    public static function findBySlugOrId(string $slugOrId): ?array
    {
        if (!self::ready()) {
            return null;
        }
        $stmt = Database::query(
            "SELECT * FROM galery WHERE status = 'published' AND (slug = ? OR id_galery = ?) ORDER BY id_galery DESC LIMIT 1",
            [$slugOrId, ctype_digit($slugOrId) ? (int) $slugOrId : 0]
        );
        $row = $stmt->fetch();
        return $row === false ? null : $row;
    }

    // ---------- Admin ----------

    public static function allAdmin(): array
    {
        if (!self::ready()) {
            return [];
        }
        return Database::query('SELECT * FROM galery ORDER BY urutan ASC, created_at DESC')->fetchAll();
    }

    public static function find(int $id): ?array
    {
        if (!self::ready()) {
            return null;
        }
        $stmt = Database::query('SELECT * FROM galery WHERE id_galery = ?', [$id]);
        $row = $stmt->fetch();
        return $row === false ? null : $row;
    }

    public static function create(array $d): int
    {
        Database::query(
            'INSERT INTO galery (judul, slug, kategori, klien, tanggal_proyek, deskripsi, gambar, urutan, status)
             VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)',
            [
                $d['judul'], $d['slug'], $d['kategori'], $d['klien'], $d['tanggal_proyek'],
                $d['deskripsi'], $d['gambar'], $d['urutan'], $d['status'],
            ]
        );
        return (int) Database::pdo()->lastInsertId();
    }

    public static function update(int $id, array $d): bool
    {
        return Database::query(
            'UPDATE galery SET judul=?, slug=?, kategori=?, klien=?, tanggal_proyek=?, deskripsi=?, gambar=?, urutan=?, status=? WHERE id_galery=?',
            [
                $d['judul'], $d['slug'], $d['kategori'], $d['klien'], $d['tanggal_proyek'],
                $d['deskripsi'], $d['gambar'], $d['urutan'], $d['status'], $id,
            ]
        )->rowCount() >= 0;
    }

    public static function delete(int $id): bool
    {
        return Database::query('DELETE FROM galery WHERE id_galery = ?', [$id])->rowCount() > 0;
    }

    public static function generateSlug(string $judul, ?int $excludeId = null): string
    {
        $slug = Blog::slugify($judul);
        $base = $slug;
        $i = 2;
        while (self::slugExists($slug, $excludeId)) {
            $slug = $base . '-' . $i;
            $i++;
        }
        return $slug;
    }

    private static function slugExists(string $slug, ?int $excludeId = null): bool
    {
        $sql = 'SELECT COUNT(*) FROM galery WHERE slug = ?';
        $params = [$slug];
        if ($excludeId !== null) {
            $sql .= ' AND id_galery != ?';
            $params[] = $excludeId;
        }
        return (int) Database::query($sql, $params)->fetchColumn() > 0;
    }
}
