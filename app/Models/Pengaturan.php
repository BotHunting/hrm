<?php
declare(strict_types=1);

namespace App\Models;

use App\Core\Database;

class Pengaturan
{
    /** Kolom yang boleh diubah lewat form pengaturan. */
    private const FIELD = [
        'nama_perusahaan', 'alamat', 'telepon', 'email', 'website', 'logo',
        'besaran_tunjangan_kinerja',
    ];

    /** Ambil baris pengaturan pertama (selalu id=1). */
    public static function row(): array
    {
        $row = Database::query('SELECT * FROM pengaturan_situs ORDER BY id LIMIT 1')->fetch();
        if ($row === false) {
            // Bootstrap baris default bila tabel kosong.
            Database::query(
                'INSERT INTO pengaturan_situs (nama_perusahaan, besaran_tunjangan_kinerja) VALUES (?, ?)',
                ['', 0]
            );
            $row = Database::query('SELECT * FROM pengaturan_situs ORDER BY id LIMIT 1')->fetch();
        }
        return $row === false ? [] : $row;
    }

    /** Besaran tunjangan kinerja global (default seluruh karyawan). */
    public static function besaranTunjangan(): int
    {
        $row = self::row();
        return max(0, (int) ($row['besaran_tunjangan_kinerja'] ?? 0));
    }

    /** Update field pengaturan. Hanya kolom whitelist yang ditulis. */
    public static function update(array $data): bool
    {
        $row = self::row();
        if ($row === []) {
            return false;
        }
        $set = [];
        $params = [];
        foreach (self::FIELD as $f) {
            if (array_key_exists($f, $data)) {
                $set[] = "`$f` = ?";
                $params[] = $data[$f];
            }
        }
        if ($set === []) {
            return true;
        }
        $params[] = (int) $row['id'];
        return Database::query(
            'UPDATE pengaturan_situs SET ' . implode(', ', $set) . ' WHERE id = ?',
            $params
        )->rowCount() >= 0;
    }
}
