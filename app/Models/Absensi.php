<?php
declare(strict_types=1);

namespace App\Models;

use App\Core\Database;

class Absensi
{
    /** Absensi terakhir tiap karyawan (untuk daftar absensi.php). */
    public static function lastPerKaryawan(array $idsKaryawan): array
    {
        $result = [];
        // Ambil semua absensi urut tanggal desc, ambil yang pertama per karyawan (hindari N+1)
        $all = Database::query('SELECT * FROM absensi ORDER BY tanggal DESC, id_absensi DESC')->fetchAll();
        foreach ($all as $row) {
            $id = (string) $row['id_karyawan'];
            if (in_array($id, $idsKaryawan, true) && !isset($result[$id])) {
                $result[$id] = $row;
            }
        }
        return $result;
    }

    /**
     * Rekap bulanan satu karyawan: per (tahun,bulan) hitung Hadir/Izin/Sakit/Alpha/Lainnya
     * + total hari tercatat + persentase presensi. Urut terbaru dulu.
     */
    public static function rekapBulanan(string $idKaryawan): array
    {
        $stmt = Database::query(
            'SELECT YEAR(tanggal) AS tahun, MONTH(tanggal) AS bulan, keterangan, COUNT(*) AS jml
             FROM absensi WHERE id_karyawan = ?
             GROUP BY YEAR(tanggal), MONTH(tanggal), keterangan
             ORDER BY tahun DESC, bulan DESC',
            [$idKaryawan]
        );
        $map = [];
        foreach ($stmt->fetchAll() as $row) {
            $key = $row['tahun'] . '-' . str_pad((string) $row['bulan'], 2, '0', STR_PAD_LEFT);
            if (!isset($map[$key])) {
                $map[$key] = [
                    'key' => $key, 'tahun' => (int) $row['tahun'], 'bulan' => (int) $row['bulan'],
                    'hadir' => 0, 'izin' => 0, 'sakit' => 0, 'alpha' => 0, 'lainnya' => 0, 'total' => 0,
                ];
            }
            $ket = strtolower(trim((string) ($row['keterangan'] ?? '')));
            $jml = (int) $row['jml'];
            $map[$key]['total'] += $jml;
            match (true) {
                $ket === 'hadir'           => $map[$key]['hadir']   += $jml,
                $ket === 'izin'            => $map[$key]['izin']    += $jml,
                $ket === 'sakit'           => $map[$key]['sakit']   += $jml,
                $ket === 'alpha', $ket === '' => $map[$key]['alpha'] += $jml,
                default                    => $map[$key]['lainnya'] += $jml,
            };
        }
        foreach ($map as &$b) {
            $b['persen'] = $b['total'] > 0 ? round(($b['hadir'] / $b['total']) * 100, 1) : 0.0;
        }
        unset($b);
        return array_values($map);
    }

    /** Rentang tahun absensi karyawan: [tahun_pertama, tahun_sekarang]. */
    public static function tahunRentang(string $idKaryawan): array
    {
        $min = Database::query(
            'SELECT MIN(YEAR(tanggal)) FROM absensi WHERE id_karyawan = ?',
            [$idKaryawan]
        )->fetchColumn();
        $awal = $min ? (int) $min : (int) date('Y');
        return [$awal, (int) date('Y')];
    }

    /**
     * Jumlah hari kerja (Senin–Sabtu) efektif pada bulan tsb.
     * Bulan berjalan hanya menghitung sampai hari ini; bulan depan = 0.
     */
    private static function hariKerjaBulan(int $tahun, int $bulan, \DateTimeImmutable $today): int
    {
        $last = (int) date('t', mktime(0, 0, 0, $bulan, 1, $tahun));
        $count = 0;
        for ($d = 1; $d <= $last; $d++) {
            $date = new \DateTimeImmutable(sprintf('%04d-%02d-%02d', $tahun, $bulan, $d));
            if ($date->format('N') === '7') { // Minggu libur
                continue;
            }
            if ($date > $today) {
                break;
            }
            $count++;
        }
        return $count;
    }

    /**
     * Rekap 12 bulan (Januari–Desember) untuk satu tahun.
     * Persentase = hadir / hari kerja efektif bulan tsb (bukan jumlah catatan).
     * Alpha = catatan Alpha + hari kerja yang belum tercatat (untuk bulan berjalan/masa lalu).
     */
    public static function rekapTahun(string $idKaryawan, int $tahun): array
    {
        $stmt = Database::query(
            'SELECT MONTH(tanggal) AS bulan, keterangan, COUNT(*) AS jml
             FROM absensi WHERE id_karyawan = ? AND YEAR(tanggal) = ?
             GROUP BY MONTH(tanggal), keterangan',
            [$idKaryawan, $tahun]
        );
        $counts = [];
        foreach ($stmt->fetchAll() as $row) {
            $m = (int) $row['bulan'];
            if (!isset($counts[$m])) {
                $counts[$m] = ['hadir' => 0, 'izin' => 0, 'sakit' => 0, 'alpha' => 0, 'lainnya' => 0];
            }
            $ket = strtolower(trim((string) ($row['keterangan'] ?? '')));
            $jml = (int) $row['jml'];
            match (true) {
                $ket === 'hadir'             => $counts[$m]['hadir']    += $jml,
                $ket === 'izin'              => $counts[$m]['izin']     += $jml,
                $ket === 'sakit'             => $counts[$m]['sakit']    += $jml,
                $ket === 'alpha', $ket === '' => $counts[$m]['alpha']    += $jml,
                default                      => $counts[$m]['lainnya'] += $jml,
            };
        }

        $today = new \DateTimeImmutable('today');
        $hasil = [];
        for ($m = 1; $m <= 12; $m++) {
            $c = $counts[$m] ?? ['hadir' => 0, 'izin' => 0, 'sakit' => 0, 'alpha' => 0, 'lainnya' => 0];
            $hariKerja = self::hariKerjaBulan($tahun, $m, $today);
            $tercatat = $c['hadir'] + $c['izin'] + $c['sakit'] + $c['alpha'] + $c['lainnya'];
            // Hari kerja tanpa catatan apa pun dihitung Alpha (bulan lalu & berjalan)
            $c['alpha'] += max(0, $hariKerja - $tercatat);
            $hasil[] = [
                'key'        => $tahun . '-' . str_pad((string) $m, 2, '0', STR_PAD_LEFT),
                'tahun'      => $tahun,
                'bulan'      => $m,
                'hadir'      => $c['hadir'],
                'izin'       => $c['izin'],
                'sakit'      => $c['sakit'],
                'alpha'      => $c['alpha'],
                'lainnya'    => $c['lainnya'],
                'hari_kerja' => $hariKerja,
                'persen'     => $hariKerja > 0 ? min(100, round(($c['hadir'] / $hariKerja) * 100, 1)) : 0.0,
            ];
        }
        return $hasil;
    }

    /**
     * Persentase kehadiran per karyawan untuk satu bulan/tahun tertentu.
     * Rumus sama dengan rekapTahun(): hadir / hari kerja efektif bulan tsb (Minggu libur,
     * bulan berjalan hanya sampai hari ini), maks 100%. Return map id_karyawan => persen.
     *
     * @param array<int,string> $idsKaryawan
     * @return array<string,float>
     */
    public static function persenPeriodeBanyak(array $idsKaryawan, int $bulan, int $tahun): array
    {
        $out = [];
        if ($idsKaryawan === [] || $bulan < 1 || $bulan > 12) {
            return $out;
        }
        $today = new \DateTimeImmutable('today');
        $hariKerja = self::hariKerjaBulan($tahun, $bulan, $today);

        $placeholders = implode(',', array_fill(0, count($idsKaryawan), '?'));
        $stmt = Database::query(
            "SELECT id_karyawan, keterangan, COUNT(*) AS jml
             FROM absensi
             WHERE MONTH(tanggal) = ? AND YEAR(tanggal) = ?
               AND id_karyawan IN ($placeholders)
             GROUP BY id_karyawan, keterangan",
            array_merge([$bulan, $tahun], array_map('strval', $idsKaryawan))
        );
        $hadir = [];
        foreach ($stmt->fetchAll() as $row) {
            $ket = strtolower(trim((string) ($row['keterangan'] ?? '')));
            if ($ket !== 'hadir') {
                continue;
            }
            $id = (string) $row['id_karyawan'];
            $hadir[$id] = ($hadir[$id] ?? 0) + (int) $row['jml'];
        }
        foreach ($idsKaryawan as $id) {
            $id = (string) $id;
            $out[$id] = $hariKerja > 0 ? min(100.0, round((($hadir[$id] ?? 0) / $hariKerja) * 100, 1)) : 0.0;
        }
        return $out;
    }

    /** Detail harian absensi satu karyawan pada bulan/tahun tertentu (dengan alasan bila ada). */
    public static function detailBulanan(string $idKaryawan, int $bulan, int $tahun): array
    {
        return Database::query(
            'SELECT a.tanggal, a.jam_masuk, a.jam_keluar, a.keterangan,
                    (SELECT l.alasan FROM absensi_laporan l
                     WHERE l.id_karyawan = a.id_karyawan AND l.tanggal = a.tanggal
                     LIMIT 1) AS alasan
             FROM absensi a
             WHERE a.id_karyawan = ? AND MONTH(a.tanggal) = ? AND YEAR(a.tanggal) = ?
             ORDER BY a.tanggal ASC, a.id_absensi ASC',
            [$idKaryawan, $bulan, $tahun]
        )->fetchAll();
    }

    /** Rekap absensi hari ini: ['Hadir'=>n, 'Izin'=>n, 'Sakit'=>n, 'Alpha'=>n, ...]. */
    public static function hariIni(): array
    {
        $stmt = Database::query(
            'SELECT keterangan, COUNT(*) AS jml FROM absensi WHERE tanggal = CURDATE() GROUP BY keterangan'
        );
        $out = [];
        foreach ($stmt->fetchAll() as $row) {
            $ket = trim((string) ($row['keterangan'] ?? ''));
            $out[$ket === '' ? 'Lainnya' : $ket] = (int) $row['jml'];
        }
        return $out;
    }

    public static function today(string $idKaryawan): ?array
    {
        $stmt = Database::query(
            'SELECT * FROM absensi WHERE id_karyawan = ? AND tanggal = CURDATE()',
            [$idKaryawan]
        );
        $row = $stmt->fetch();
        return $row === false ? null : $row;
    }

    public static function create(array $data): bool
    {
        return Database::query(
            'INSERT INTO absensi (id_karyawan, nama, tanggal, jam_masuk, jam_keluar, keterangan) VALUES (?, ?, ?, ?, ?, ?)',
            [
                $data['id_karyawan'], $data['nama'] ?? null, $data['tanggal'],
                $data['jam_masuk'] ?? null, $data['jam_keluar'] ?? null, $data['keterangan'],
            ]
        )->rowCount() > 0;
    }

    public static function updateKeluar(string $idKaryawan, string $tanggal, string $jamKeluar, string $keterangan): bool
    {
        return Database::query(
            'UPDATE absensi SET jam_keluar = ?, keterangan = ? WHERE id_karyawan = ? AND tanggal = ?',
            [$jamKeluar, $keterangan, $idKaryawan, $tanggal]
        )->rowCount() >= 0;
    }

    public static function laporanTodayExists(string $idKaryawan, string $tanggal): bool
    {
        $stmt = Database::query(
            'SELECT COUNT(*) FROM absensi_laporan WHERE id_karyawan = ? AND tanggal = ?',
            [$idKaryawan, $tanggal]
        );
        return (int) $stmt->fetchColumn() > 0;
    }

    public static function laporanUpsertKeluar(string $idKaryawan, string $nama, string $tanggal, string $jamMasuk, string $jamKeluar, string $keterangan): bool
    {
        if (self::laporanTodayExists($idKaryawan, $tanggal)) {
            return Database::query(
                'UPDATE absensi_laporan SET jam_keluar = ?, keterangan = ? WHERE id_karyawan = ? AND tanggal = ?',
                [$jamKeluar, $keterangan, $idKaryawan, $tanggal]
            )->rowCount() >= 0;
        }
        return Database::query(
            'INSERT INTO absensi_laporan (id_karyawan, nama, tanggal, jam_masuk, jam_keluar, keterangan) VALUES (?, ?, ?, ?, ?, ?)',
            [$idKaryawan, $nama, $tanggal, $jamMasuk, $jamKeluar, $keterangan]
        )->rowCount() > 0;
    }

    public static function laporanCreate(string $idKaryawan, string $nama, string $tanggal, string $jamMasuk, string $jamKeluar, string $keterangan, string $alasan): bool
    {
        return Database::query(
            'INSERT INTO absensi_laporan (id_karyawan, nama, tanggal, jam_masuk, jam_keluar, keterangan, alasan) VALUES (?, ?, ?, ?, ?, ?, ?)',
            [$idKaryawan, $nama, $tanggal, $jamMasuk, $jamKeluar, $keterangan, $alasan]
        )->rowCount() > 0;
    }
}
