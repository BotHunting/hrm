<?php
declare(strict_types=1);
/**
 * Unit test rumus penggajian — App\Models\Gaji::hitung() (fungsi murni, tanpa DB).
 * Rumus acuan:
 *   bruto = max(0, pokok×hadir + tunjangan(nilai, hanya bila hadir>0) + honor)
 *   pajak  = bruto > 0 ? round(bruto × 0.025) : 0
 *   total  = max(0, bruto − pajak)
 */

$root = dirname(__DIR__);
spl_autoload_register(static function (string $class) use ($root): void {
    if (str_starts_with($class, 'App\\')) {
        $f = $root . '/app/' . str_replace('\\', '/', substr($class, 4)) . '.php';
        if (is_file($f)) {
            require $f;
        }
    }
});

use App\Models\Gaji;

echo "\n### Perhitungan Gaji (Gaji::hitung) ###\n";

// --- Skenario 1: Hadir 0 tanpa honor → semua nol, tidak minus ---
$h = Gaji::hitung(115385.0, 0, 80.0, 0.0);
hrm_check('S1: bruto = 0 saat hadir 0', $h['gaji_bruto'] === 0.0, json_encode($h));
hrm_check('S1: pajak = 0 saat bruto 0', $h['pajak'] === 0, 'pajak=' . $h['pajak']);
hrm_check('S1: total = 0 (bukan -2885)', $h['total'] === 0.0, 'total=' . $h['total']);
hrm_check('S1: tunjangan tidak diberikan saat hadir 0', $h['tunjangan_nilai'] === 0.0);

// --- Skenario 1b: Hadir 0 TAPI ada honor → pajak tetap dipungut dari bruto honor ---
$h = Gaji::hitung(100000.0, 0, 50.0, 200000.0);
$eksBruto = 200000.0;
$eksPajak = (int) round($eksBruto * 0.025);
hrm_check('S1b: bruto = honor saja saat hadir 0', abs($h['gaji_bruto'] - $eksBruto) < 0.01, json_encode($h));
hrm_check('S1b: pajak = 2,5% bruto', $h['pajak'] === $eksPajak, "pajak={$h['pajak']} eks=$eksPajak");
hrm_check('S1b: total = bruto - pajak', abs($h['total'] - ($eksBruto - $eksPajak)) < 0.01);

// --- Skenario 2: Hadir 1 + tunjangan + honor → PPh dari bruto penuh ---
$pokok = 76923.0; $hadir = 1; $pct = 83.0; $honor = 50000.0;
$h = Gaji::hitung($pokok, $hadir, $pct, $honor);
$eksKehadiran = $pokok * $hadir;
$eksTunj = ($pct / 100) * Gaji::TUNJANGAN_DASAR;
$eksBruto = $eksKehadiran + $eksTunj + $honor;
$eksPajak = (int) round($eksBruto * 0.025);
hrm_check('S2: gaji_kehadiran = pokok × 1', abs($h['gaji_kehadiran'] - $eksKehadiran) < 0.01);
hrm_check('S2: tunjangan_nilai = 83% × 520rb', abs($h['tunjangan_nilai'] - $eksTunj) < 0.01);
hrm_check('S2: bruto menjumlah semua komponen', abs($h['gaji_bruto'] - $eksBruto) < 0.01, json_encode($h));
hrm_check('S2: pajak = round(bruto × 2,5%) — BUKAN pokok×2,5%', $h['pajak'] === $eksPajak, "pajak={$h['pajak']} eks=$eksPajak (lama akan " . (int) round($pokok * 0.025) . ')');
hrm_check('S2: total = bruto − pajak', abs($h['total'] - ($eksBruto - $eksPajak)) < 0.01);

// --- Skenario 3: Hadir penuh 26 hari ---
$pokok = 125000.0; $hadir = 26; $pct = 100.0; $honor = 750000.0;
$h = Gaji::hitung($pokok, $hadir, $pct, $honor);
$eksKehadiran = $pokok * 26;                    // 3.250.000
$eksTunj = 1.0 * Gaji::TUNJANGAN_DASAR;          // 520.000
$eksBruto = $eksKehadiran + $eksTunj + $honor;  // 4.520.000
$eksPajak = (int) round($eksBruto * 0.025);     // 113.000
hrm_check('S3: kehadiran 26 hari = 3.250.000', abs($h['gaji_kehadiran'] - 3250000.0) < 0.01, (string) $h['gaji_kehadiran']);
hrm_check('S3: bruto 26 hari = 4.520.000', abs($h['gaji_bruto'] - 4520000.0) < 0.01, (string) $h['gaji_bruto']);
hrm_check('S3: pajak = 113.000', $h['pajak'] === 113000, "pajak={$h['pajak']}");
hrm_check('S3: total bersih = 4.407.000', abs($h['total'] - 4407000.0) < 0.01, (string) $h['total']);

// --- Skenario 4: anti-negatif — fuzz input ekstrem ---
$kasus = [
    [0.0, 0, 0.0, 0.0],
    [0.0, 0, 100.0, 0.0],
    [50000.0, 0, 100.0, 0.0],
    [-1000.0, -5, -50.0, -5000.0],   // input negatif → diklamp
    [1.0, 1, 0.01, 0.0],             // nilai receh → pembulatan aman
    [999999999.0, 31, 100.0, 999999999.0], // nilai besar
];
$semuaAman = true;
foreach ($kasus as $i => [$p, $h2, $t, $o]) {
    $r = Gaji::hitung($p, $h2, $t, $o);
    if ($r['total'] < 0 || $r['pajak'] < 0 || $r['gaji_bruto'] < 0) {
        $semuaAman = false;
        echo "    kasus $i gagal: " . json_encode($r) . "\n";
    }
    // invariant: total == max(0, bruto - pajak)
    if (abs($r['total'] - max(0.0, $r['gaji_bruto'] - $r['pajak'])) > 0.01) {
        $semuaAman = false;
        echo "    kasus $i inkonsisten: " . json_encode($r) . "\n";
    }
    // invariant: bruto 0 → pajak 0 dan total 0
    if ($r['gaji_bruto'] === 0.0 && ($r['pajak'] !== 0 || $r['total'] !== 0.0)) {
        $semuaAman = false;
        echo "    kasus $i bruto 0 tapi pajak/total bukan 0: " . json_encode($r) . "\n";
    }
}
hrm_check('S4: 6 kasus ekstrem — total/pajak/bruto tak pernah negatif & invariant terpenuhi', $semuaAman);

// --- Konsistensi dengan data live: re-verify baris Malika Des 2026 (hadir 0) ---
$h = Gaji::hitung(96154.0, 0, 0.0, 0.0);
hrm_check('Data live: Malika Des-2026 → total Rp 0', $h['total'] === 0.0 && $h['pajak'] === 0);
