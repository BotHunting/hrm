<?php
declare(strict_types=1);

namespace App\Models;

use App\Core\Database;

class Blog
{
    public const PER_PAGE = 6;

    private static ?bool $tableExists = null;

    /** Cegah 500 bila migrasi tabel blog belum dijalankan. */
    private static function ready(): bool
    {
        if (self::$tableExists === null) {
            try {
                self::$tableExists = (int) Database::query(
                    "SELECT COUNT(*) FROM information_schema.TABLES
                     WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'blog'"
                )->fetchColumn() > 0;
            } catch (\Throwable) {
                self::$tableExists = false;
            }
        }
        return self::$tableExists;
    }

    /** Bangun klausa WHERE + params untuk filter published. */
    private static function filterQuery(?string $keyword, ?string $kategori, ?string $tag, string $select = '*'): array
    {
        $where = ["status = 'published'"];
        $params = [];

        if ($keyword !== null && $keyword !== '') {
            $where[] = '(judul LIKE ? OR ringkasan LIKE ? OR konten LIKE ?)';
            $like = '%' . $keyword . '%';
            array_push($params, $like, $like, $like);
        }
        if ($kategori !== null && $kategori !== '') {
            $where[] = 'kategori = ?';
            $params[] = $kategori;
        }
        if ($tag !== null && $tag !== '') {
            $where[] = 'FIND_IN_SET(?, tags) > 0';
            $params[] = $tag;
        }

        return ['SELECT ' . $select . ' FROM blog WHERE ' . implode(' AND ', $where), $params];
    }

    /** Jumlah artikel published yang cocok dengan filter. */
    public static function countFiltered(?string $keyword = null, ?string $kategori = null, ?string $tag = null): int
    {
        if (!self::ready()) {
            return 0;
        }
        [$sql, $params] = self::filterQuery($keyword, $kategori, $tag, 'COUNT(*)');
        return (int) Database::query($sql, $params)->fetchColumn();
    }

    /**
     * Artikel published dengan filter opsional.
     * $limit/$offset di-clamp ke integer agar aman disisipkan ke SQL.
     */
    public static function searchAndFilter(?string $keyword = null, ?string $kategori = null, ?string $tag = null, ?int $limit = null, ?int $offset = null): array
    {
        if (!self::ready()) {
            return [];
        }
        [$sql, $params] = self::filterQuery($keyword, $kategori, $tag);
        $sql .= ' ORDER BY created_at DESC';
        if ($limit !== null) {
            $sql .= ' LIMIT ' . max(0, $limit);
            if ($offset !== null) {
                $sql .= ' OFFSET ' . max(0, $offset);
            }
        }
        return Database::query($sql, $params)->fetchAll();
    }

    public static function allPublished(): array
    {
        return self::searchAndFilter();
    }

    /** Cari artikel published berdasarkan slug atau id_blog. */
    public static function findBySlugOrId(string $slugOrId): ?array
    {
        if (!self::ready()) {
            return null;
        }
        $stmt = Database::query(
            "SELECT * FROM blog WHERE status = 'published' AND (slug = ? OR id_blog = ?) ORDER BY id_blog DESC LIMIT 1",
            [$slugOrId, ctype_digit($slugOrId) ? (int) $slugOrId : 0]
        );
        $row = $stmt->fetch();
        return $row === false ? null : $row;
    }

    /** Kategori beserta jumlah artikel published. */
    public static function getCategoriesWithCount(): array
    {
        if (!self::ready()) {
            return [];
        }
        return Database::query(
            "SELECT kategori, COUNT(*) AS jumlah FROM blog WHERE status = 'published' GROUP BY kategori ORDER BY kategori"
        )->fetchAll();
    }

    public static function getRecentPosts(int $limit = 5): array
    {
        if (!self::ready()) {
            return [];
        }
        $stmt = Database::query(
            "SELECT * FROM blog WHERE status = 'published' ORDER BY created_at DESC LIMIT " . (int) $limit
        );
        return $stmt->fetchAll();
    }

    /** Semua tag unik dari artikel published. */
    public static function getAllTags(): array
    {
        if (!self::ready()) {
            return [];
        }
        $rows = Database::query(
            "SELECT tags FROM blog WHERE status = 'published' AND tags IS NOT NULL AND tags != ''"
        )->fetchAll();
        $set = [];
        foreach ($rows as $r) {
            foreach (explode(',', (string) $r['tags']) as $t) {
                $t = trim($t);
                if ($t !== '') {
                    $set[$t] = true;
                }
            }
        }
        $tags = array_keys($set);
        sort($tags, SORT_NATURAL | SORT_FLAG_CASE);
        return $tags;
    }

    // ---------- Admin ----------

    public static function allAdmin(): array
    {
        if (!self::ready()) {
            return [];
        }
        return Database::query('SELECT * FROM blog ORDER BY created_at DESC')->fetchAll();
    }

    public static function find(int $id): ?array
    {
        if (!self::ready()) {
            return null;
        }
        $stmt = Database::query('SELECT * FROM blog WHERE id_blog = ?', [$id]);
        $row = $stmt->fetch();
        return $row === false ? null : $row;
    }

    public static function create(array $d): int
    {
        if (!self::ready()) {
            return 0;
        }
        Database::query(
            'INSERT INTO blog (judul, slug, kategori, ringkasan, konten, gambar, penulis, tags, status)
             VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)',
            [
                $d['judul'], $d['slug'], $d['kategori'], $d['ringkasan'],
                $d['konten'], $d['gambar'], $d['penulis'], $d['tags'], $d['status'],
            ]
        );
        return (int) Database::pdo()->lastInsertId();
    }

    public static function update(int $id, array $d): bool
    {
        return Database::query(
            'UPDATE blog SET judul=?, slug=?, kategori=?, ringkasan=?, konten=?, gambar=?, penulis=?, tags=?, status=? WHERE id_blog=?',
            [
                $d['judul'], $d['slug'], $d['kategori'], $d['ringkasan'],
                $d['konten'], $d['gambar'], $d['penulis'], $d['tags'], $d['status'], $id,
            ]
        )->rowCount() >= 0;
    }

    public static function delete(int $id): bool
    {
        return Database::query('DELETE FROM blog WHERE id_blog = ?', [$id])->rowCount() > 0;
    }

    /** Generate slug unik dari judul. */
    public static function generateSlug(string $judul, ?int $excludeId = null): string
    {
        $slug = self::slugify($judul);
        $base = $slug;
        $i = 2;
        while (self::slugExists($slug, $excludeId)) {
            $slug = $base . '-' . $i;
            $i++;
        }
        return $slug;
    }

    public static function slugify(string $text): string
    {
        $text = strtolower(trim($text));
        // Transliterate karakter umum Indonesia
        $map = [
            'à' => 'a', 'á' => 'a', 'â' => 'a', 'ã' => 'a', 'ä' => 'a',
            'è' => 'e', 'é' => 'e', 'ê' => 'e', 'ë' => 'e',
            'ì' => 'i', 'í' => 'i', 'î' => 'i', 'ï' => 'i',
            'ò' => 'o', 'ó' => 'o', 'ô' => 'o', 'õ' => 'o', 'ö' => 'o',
            'ù' => 'u', 'ú' => 'u', 'û' => 'u', 'ü' => 'u',
            'ç' => 'c', 'ñ' => 'n', 'ý' => 'y', 'ÿ' => 'y',
            'ă' => 'a', 'â' => 'a', 'ê' => 'e', 'ô' => 'o', 'ơ' => 'o', 'ư' => 'u',
            'đ' => 'd', 'ħ' => 'h', 'ı' => 'i', 'ł' => 'l', 'ß' => 'ss',
            'þ' => 'th', 'æ' => 'ae', 'œ' => 'oe', 'ø' => 'o',
        ];
        $text = strtr($text, $map);
        $text = preg_replace('/[^a-z0-9]+/', '-', $text) ?? '';
        return trim($text, '-') ?: 'artikel';
    }

    private static function slugExists(string $slug, ?int $excludeId = null): bool
    {
        $sql = 'SELECT COUNT(*) FROM blog WHERE slug = ?';
        $params = [$slug];
        if ($excludeId !== null) {
            $sql .= ' AND id_blog != ?';
            $params[] = $excludeId;
        }
        return (int) Database::query($sql, $params)->fetchColumn() > 0;
    }
}
