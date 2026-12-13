<?php
declare(strict_types=1);

namespace App\Models;

use App\Core\Database;

class Karyawan
{
    public static function all(): array
    {
        return Database::query('SELECT * FROM karyawan ORDER BY id_karyawan')->fetchAll();
    }

    public static function find(string $id): ?array
    {
        $stmt = Database::query('SELECT * FROM karyawan WHERE id_karyawan = ?', [$id]);
        $row = $stmt->fetch();
        return $row === false ? null : $row;
    }

    /** Generate ID format YYYY### berikutnya. */
    public static function nextId(): string
    {
        $tahun = date('Y');
        $stmt = Database::query(
            'SELECT MAX(RIGHT(id_karyawan, 3)) AS max_id FROM karyawan WHERE LEFT(id_karyawan, 4) = ?',
            [$tahun]
        );
        $max = $stmt->fetchColumn();
        return $tahun . sprintf('%03d', ($max ? (int) $max + 1 : 1));
    }

    public static function create(array $data): bool
    {
        return Database::query(
            'INSERT INTO karyawan (id_karyawan, nama, jenis_kelamin, tanggal_lahir, alamat, telepon, email, status, jabatan, upah, gaji_harian, foto)
             VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)',
            [
                $data['id_karyawan'], $data['nama'], $data['jenis_kelamin'], $data['tanggal_lahir'],
                $data['alamat'], $data['telepon'], $data['email'], $data['status'], $data['jabatan'],
                $data['upah'], $data['gaji_harian'], $data['foto'],
            ]
        )->rowCount() > 0;
    }

    public static function update(string $id, array $data): bool
    {
        return Database::query(
            'UPDATE karyawan SET nama=?, jenis_kelamin=?, tanggal_lahir=?, alamat=?, telepon=?, email=?, status=?, jabatan=?, upah=?, gaji_harian=?, foto=? WHERE id_karyawan=?',
            [
                $data['nama'], $data['jenis_kelamin'], $data['tanggal_lahir'], $data['alamat'],
                $data['telepon'], $data['email'], $data['status'], $data['jabatan'],
                $data['upah'], $data['gaji_harian'], $data['foto'], $id,
            ]
        )->rowCount() >= 0;
    }

    public static function delete(string $id): bool
    {
        return Database::query('DELETE FROM karyawan WHERE id_karyawan = ?', [$id])->rowCount() > 0;
    }

    /** Ambil id_karyawan milik akun pengguna yang sedang login. */
    public static function idByUsername(string $username): ?string
    {
        $stmt = Database::query('SELECT id_karyawan FROM pengguna WHERE nama_pengguna = ?', [$username]);
        $id = $stmt->fetchColumn();
        return $id === false ? null : (string) $id;
    }

    public static function jabatanList(): array
    {
        return Database::query('SELECT DISTINCT jabatan FROM salary ORDER BY jabatan')->fetchAll(\PDO::FETCH_COLUMN);
    }

    /**
     * Resolve path foto publik (relatif, tanpa leading slash) untuk dipakai di view.
     *
     * Prioritas kandidat:
     *  1. Nama file di kolom `foto` — hanya bila konsisten dg id (format upload {id}.ext)
     *  2. File bernama {id_karyawan}.{jpg,jpeg,png,webp}
     *  3. Basename kolom `foto` (nama legacy non-id, mis. "uploads/tomas.jpg" -> tomas.jpg)
     *  4. Gambar default pp.jpg
     *
     * Kolom `foto` adalah BLOB berisi nama file; PDO mengembalikannya sebagai string.
     * basename() menormalkan prefix lama (../, assets/, img/, uploads/, image/).
     */
    public static function fotoUrl(array $karyawan): string
    {
        $dir  = 'assets/img/pp/';
        $root = dirname(__DIR__, 2) . '/public/';
        $id   = trim((string) ($karyawan['id_karyawan'] ?? ''));
        $foto = trim((string) ($karyawan['foto'] ?? ''));
        $base = $foto !== '' ? basename(str_replace('\\', '/', $foto)) : '';

        $candidates = [];
        if ($base !== '' && $id !== '' && str_starts_with($base, $id . '.')) {
            $candidates[] = $dir . $base;
        }
        foreach (['jpg', 'jpeg', 'png', 'webp'] as $ext) {
            $candidates[] = $dir . $id . '.' . $ext;
        }
        if ($base !== '') {
            $candidates[] = $dir . $base;
        }
        $candidates[] = $dir . 'pp.jpg';

        foreach ($candidates as $path) {
            if (is_file($root . $path)) {
                return $path;
            }
        }
        return $dir . 'pp.jpg';
    }
}
