<?php
declare(strict_types=1);

namespace App\Models;

use App\Core\Database;

class Gaji
{
    /** PPh dipotong 2,5% dari gaji pokok (upah harian). */
    public const PPH_RATE = 0.025;

    /** Nilai tunjangan kinerja maksimum (100% penilaian). */
    public const TUNJANGAN_DASAR = 520000.0;

    /** Gaji terakhir per karyawan (query asli gaji.php). */
    public static function lastPerKaryawan(): array
    {
        return Database::query(
            'SELECT * FROM gaji WHERE (id_karyawan, tahun, bulan) IN
             (SELECT id_karyawan, MAX(tahun), MAX(bulan) FROM gaji GROUP BY id_karyawan)'
        )->fetchAll();
    }

    /** Seluruh data gaji, urut periode terbaru lalu nama. */
    public static function all(): array
    {
        return Database::query(
            'SELECT * FROM gaji ORDER BY tahun DESC, bulan DESC, nama ASC, id_karyawan ASC'
        )->fetchAll();
    }

    /** Satu baris gaji berdasarkan id_gaji (untuk slip/edit gaji). */
    public static function findById(int $idGaji): ?array
    {
        $stmt = Database::query('SELECT * FROM gaji WHERE id_gaji = ?', [$idGaji]);
        $row = $stmt->fetch();
        return $row === false ? null : $row;
    }

    /** Cek duplikat periode gaji untuk satu karyawan (tabel `gaji`). */
    public static function exists(string $idKaryawan, int $bulan, int $tahun, ?int $excludeId = null): bool
    {
        $sql = 'SELECT COUNT(*) FROM gaji WHERE id_karyawan = ? AND bulan = ? AND tahun = ?';
        $params = [$idKaryawan, $bulan, $tahun];
        if ($excludeId !== null) {
            $sql .= ' AND id_gaji <> ?';
            $params[] = $excludeId;
        }
        return (int) Database::query($sql, $params)->fetchColumn() > 0;
    }

    /**
     * Rekap kehadiran aktual per keterangan pada bulan/tahun tertentu.
     * Return: ['hadir'=>n, 'izin'=>n, 'sakit'=>n, 'alpha'=>n, 'lainnya'=>n]
     */
    public static function rekapAbsensi(string $idKaryawan, int $bulan, int $tahun): array
    {
        $reks = ['hadir' => 0, 'izin' => 0, 'sakit' => 0, 'alpha' => 0, 'lainnya' => 0];
        $stmt = Database::query(
            "SELECT keterangan, COUNT(*) AS jml FROM absensi
             WHERE id_karyawan = ? AND MONTH(tanggal) = ? AND YEAR(tanggal) = ?
             GROUP BY keterangan",
            [$idKaryawan, $bulan, $tahun]
        );
        foreach ($stmt->fetchAll() as $row) {
            $ket = strtolower(trim((string) ($row['keterangan'] ?? '')));
            $jml = (int) $row['jml'];
            match (true) {
                $ket === 'hadir' => $reks['hadir'] += $jml,
                $ket === 'izin'  => $reks['izin']  += $jml,
                $ket === 'sakit' => $reks['sakit'] += $jml,
                $ket === 'alpha', $ket === '' => $reks['alpha'] += $jml,
                default          => $reks['lainnya'] += $jml,
            };
        }
        return $reks;
    }

    /**
     * Honor pelatihan karyawan pada bulan/tahun (berdasar tanggal_mulai pelatihan).
     * Return: ['total' => float, 'program' => int, 'detail' => [...]]
     */
    public static function honorPelatihanPeriode(string $idKaryawan, int $bulan, int $tahun): array
    {
        $stmt = Database::query(
            'SELECT peserta_pelatihan.nama_pelatihan, peserta_pelatihan.nilai, peserta_pelatihan.honor_pelatihan
             FROM peserta_pelatihan
             INNER JOIN pelatihan ON peserta_pelatihan.id_pelatihan = pelatihan.id_pelatihan
             WHERE peserta_pelatihan.id_karyawan = ?
               AND MONTH(pelatihan.tanggal_mulai) = ? AND YEAR(pelatihan.tanggal_mulai) = ?
             ORDER BY pelatihan.tanggal_mulai',
            [$idKaryawan, $bulan, $tahun]
        );
        $detail = $stmt->fetchAll();
        return [
            'total'   => array_sum(array_map(fn($d) => (float) ($d['honor_pelatihan'] ?? 0), $detail)),
            'program' => count($detail),
            'detail'  => $detail,
        ];
    }

    /** Semua riwayat gaji milik satu karyawan, urut terbaru dulu. */
    public static function riwayatKaryawan(string $idKaryawan): array
    {
        return Database::query(
            'SELECT * FROM gaji WHERE id_karyawan = ? ORDER BY tahun DESC, bulan DESC, id_gaji DESC',
            [$idKaryawan]
        )->fetchAll();
    }

    /** Rentang tahun data gaji karyawan: [tahun awal, tahun berjalan]. */
    public static function tahunRentangKaryawan(string $idKaryawan): array
    {
        $awal = (int) Database::query(
            'SELECT MIN(tahun) FROM gaji WHERE id_karyawan = ?',
            [$idKaryawan]
        )->fetchColumn();
        $akhir = (int) date('Y');
        if ($awal <= 0) {
            $awal = $akhir;
        }
        return [$awal, $akhir];
    }

    /** Daftar tahun unik yang punya data gaji (untuk filter). */
    public static function tahunList(): array
    {
        $rows = Database::query('SELECT DISTINCT tahun FROM gaji ORDER BY tahun DESC')->fetchAll();
        return array_map('intval', array_column($rows, 'tahun'));
    }

    public static function existsLaporan(string $idKaryawan, int $bulan, int $tahun): bool
    {
        // Cocokkan baik '3' (int-string) maupun 'Maret' (nama bulan) pada data lama.
        $stmt = Database::query(
            'SELECT COUNT(*) FROM gaji_laporan WHERE id_karyawan = ? AND tahun = ? AND bulan IN (?, ?)',
            [$idKaryawan, $tahun, (string) $bulan, bulan_label($bulan)]
        );
        return (int) $stmt->fetchColumn() > 0;
    }

    /**
     * Hitung komponen gaji (dipakai store/update/generate/kalkulasi — satu sumber rumus).
     *
     * Rumus:
     *   gaji_kehadiran    = gaji_pokok (upah harian) × jumlah hari hadir
     *   tunjangan_kinerja = (pct / 100) × TUNJANGAN_DASAR — hanya bila hadir > 0
     *   gaji_bruto        = max(0, kehadiran + tunjangan + honor)
     *   pajak_penghasilan = bruto > 0 ? round(bruto × PPH_RATE) : 0
     *   total_gaji        = max(0, bruto − pajak)   (take-home pay, tak pernah minus)
     *
     * Return: ['gaji_kehadiran','tunjangan_nilai','gaji_bruto','pajak','total']
     */
    public static function hitung(float $gajiPokok, int $jumlahAbsensi, float $tunjanganKinerjaPct, float $jumlahHonor): array
    {
        $hadir = max(0, $jumlahAbsensi);
        $gajiKehadiran = $gajiPokok * $hadir;
        $tunjanganNilai = $hadir > 0 ? ($tunjanganKinerjaPct / 100) * self::TUNJANGAN_DASAR : 0.0;
        $gajiBruto = max(0.0, $gajiKehadiran + $tunjanganNilai + $jumlahHonor);
        $pajak = $gajiBruto > 0 ? (int) round($gajiBruto * self::PPH_RATE) : 0;
        $total = max(0.0, $gajiBruto - $pajak);
        return [
            'gaji_kehadiran' => $gajiKehadiran,
            'tunjangan_nilai' => $tunjanganNilai,
            'gaji_bruto'     => $gajiBruto,
            'pajak'          => $pajak,
            'total'          => $total,
        ];
    }

    /**
     * Simpan perhitungan gaji — idempotent per (id_karyawan, bulan, tahun).
     * - `gaji`: UPDATE bila periode sudah ada, INSERT bila belum.
     * - `gaji_laporan`: upsert mengikuti baris yang ada (varchar bulan).
     * Return 'created' | 'updated'.
     */
    public static function simpan(string $idKaryawan, string $nama, int $bulan, int $tahun, float $gajiPokok, int $jumlahAbsensi, float $tunjanganKinerja, float $jumlahHonor): string
    {
        $hitung = self::hitung($gajiPokok, $jumlahAbsensi, $tunjanganKinerja, $jumlahHonor);
        $pajak = $hitung['pajak'];
        $total = $hitung['total'];

        $ada = self::exists($idKaryawan, $bulan, $tahun);
        if ($ada) {
            Database::query(
                'UPDATE gaji SET nama=?, gaji_pokok=?, jumlah_absensi=?, tunjangan_kinerja=?, jumlah_honor=?, pajak_penghasilan=?, total_gaji=?
                 WHERE id_karyawan=? AND bulan=? AND tahun=?',
                [$nama, $gajiPokok, $jumlahAbsensi, $tunjanganKinerja, $jumlahHonor, $pajak, $total, $idKaryawan, $bulan, $tahun]
            );
        } else {
            Database::query(
                'INSERT INTO gaji (id_karyawan, nama, bulan, tahun, gaji_pokok, jumlah_absensi, tunjangan_kinerja, jumlah_honor, pajak_penghasilan, total_gaji) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)',
                [$idKaryawan, $nama, $bulan, $tahun, $gajiPokok, $jumlahAbsensi, $tunjanganKinerja, $jumlahHonor, $pajak, $total]
            );
        }

        if (self::existsLaporan($idKaryawan, $bulan, $tahun)) {
            Database::query(
                'UPDATE gaji_laporan SET nama=?, gaji_pokok=?, jumlah_absensi=?, tunjangan_kinerja=?, jumlah_honor=?, pajak_penghasilan=?, total_gaji=? WHERE id_karyawan=? AND tahun=? AND bulan IN (?, ?)',
                [$nama, $gajiPokok, $jumlahAbsensi, $tunjanganKinerja, $jumlahHonor, $pajak, $total, $idKaryawan, $tahun, (string) $bulan, bulan_label($bulan)]
            );
        } else {
            Database::query(
                'INSERT INTO gaji_laporan (id_karyawan, nama, bulan, tahun, gaji_pokok, jumlah_absensi, tunjangan_kinerja, jumlah_honor, pajak_penghasilan, total_gaji) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)',
                [$idKaryawan, $nama, (string) $bulan, $tahun, $gajiPokok, $jumlahAbsensi, $tunjanganKinerja, $jumlahHonor, $pajak, $total]
            );
        }
        return $ada ? 'updated' : 'created';
    }

    /** Update baris gaji existing berdasarkan id_gaji + sinkron gaji_laporan. */
    public static function update(int $idGaji, string $nama, int $bulan, int $tahun, float $gajiPokok, int $jumlahAbsensi, float $tunjanganKinerja, float $jumlahHonor, string $idKaryawan): string
    {
        $lama = self::findById($idGaji);
        $hitung = self::hitung($gajiPokok, $jumlahAbsensi, $tunjanganKinerja, $jumlahHonor);
        Database::query(
            'UPDATE gaji SET id_karyawan=?, nama=?, bulan=?, tahun=?, gaji_pokok=?, jumlah_absensi=?, tunjangan_kinerja=?, jumlah_honor=?, pajak_penghasilan=?, total_gaji=? WHERE id_gaji=?',
            [$idKaryawan, $nama, $bulan, $tahun, $gajiPokok, $jumlahAbsensi, $tunjanganKinerja, $jumlahHonor, $hitung['pajak'], $hitung['total'], $idGaji]
        );
        // Bersihkan gaji_laporan untuk karyawan+periode lama & baru, lalu insert periode baru.
        // (gaji_laporan.bulan varchar — cocokkan via bulan_ke_int agar tahan data nama bulan.)
        $karyawanIds = array_values(array_unique(array_filter([
            (string) $idKaryawan,
            $lama ? (string) $lama['id_karyawan'] : '',
        ])));
        $periodeLama = $lama ? [bulan_ke_int($lama['bulan']), (int) $lama['tahun']] : null;
        foreach ($karyawanIds as $kid) {
            Database::query(
                'DELETE FROM gaji_laporan WHERE id_karyawan = ? AND tahun = ? AND bulan IN (?, ?)',
                [$kid, $tahun, (string) $bulan, bulan_label($bulan)]
            );
            if ($periodeLama !== null && ($periodeLama[0] !== $bulan || $periodeLama[1] !== $tahun)) {
                Database::query(
                    'DELETE FROM gaji_laporan WHERE id_karyawan = ? AND tahun = ? AND bulan IN (?, ?)',
                    [$kid, $periodeLama[1], (string) $periodeLama[0], (string) $lama['bulan']]
                );
            }
        }
        Database::query(
            'INSERT INTO gaji_laporan (id_karyawan, nama, bulan, tahun, gaji_pokok, jumlah_absensi, tunjangan_kinerja, jumlah_honor, pajak_penghasilan, total_gaji) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)',
            [$idKaryawan, $nama, (string) $bulan, $tahun, $gajiPokok, $jumlahAbsensi, $tunjanganKinerja, $jumlahHonor, $hitung['pajak'], $hitung['total']]
        );
        return 'updated';
    }

    /** Hapus baris gaji + baris gaji_laporan pada periode yang sama. */
    public static function delete(int $idGaji): bool
    {
        $row = self::findById($idGaji);
        if (!$row) {
            return false;
        }
        Database::query('DELETE FROM gaji WHERE id_gaji = ?', [$idGaji]);
        $bulanInt = bulan_ke_int($row['bulan']);
        Database::query(
            'DELETE FROM gaji_laporan WHERE id_karyawan = ? AND tahun = ? AND bulan IN (?, ?)',
            [(string) $row['id_karyawan'], (int) $row['tahun'], (string) $bulanInt, bulan_label($bulanInt)]
        );
        return true;
    }

    /**
     * Generate draf gaji seluruh karyawan untuk satu bulan/tahun.
     * Melewati karyawan yang sudah punya gaji di periode tsb.
     * Return: ['dibuat'=>int, 'dilewati'=>int, 'detail'=>array]
     */
    public static function generateBulanan(int $bulan, int $tahun): array
    {
        $dibuat = 0;
        $dilewati = 0;
        $detail = [];
        foreach (Karyawan::all() as $k) {
            $idKaryawan = (string) $k['id_karyawan'];
            if (self::exists($idKaryawan, $bulan, $tahun)) {
                $dilewati++;
                $detail[] = ['id_karyawan' => $idKaryawan, 'nama' => $k['nama'], 'status' => 'sudah_ada'];
                continue;
            }
            $gajiHarian = (float) ($k['gaji_harian'] ?? 0);
            if ($gajiHarian <= 0) {
                $gajiHarian = (float) (Salary::byJabatan((string) ($k['jabatan'] ?? ''))['gaji_harian'] ?? 0);
            }
            $reks = self::rekapAbsensi($idKaryawan, $bulan, $tahun);
            $honor = self::honorPelatihanPeriode($idKaryawan, $bulan, $tahun);
            $penilaian = Kinerja::penilaianByBulan($idKaryawan, $bulan);
            $tunjPct = (float) ($penilaian['penilaian'] ?? 0);

            self::simpan(
                $idKaryawan,
                (string) $k['nama'],
                $bulan,
                $tahun,
                $gajiHarian,
                $reks['hadir'],
                $tunjPct,
                $honor['total']
            );
            $dibuat++;
            $detail[] = [
                'id_karyawan' => $idKaryawan,
                'nama'        => $k['nama'],
                'status'      => 'dibuat',
                'hadir'       => $reks['hadir'],
                'total'       => self::hitung($gajiHarian, $reks['hadir'], $tunjPct, $honor['total'])['total'],
            ];
        }
        return ['dibuat' => $dibuat, 'dilewati' => $dilewati, 'detail' => $detail];
    }
}
