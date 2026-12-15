<?php
// Cetak gabungan slip gaji terpilih — kop surat sekali di atas, slip per karyawan.
if (!function_exists('terbilangRp')) {
function terbilangRp(float $n): string
{
    $n = round($n);
    $angka = ['', 'Satu', 'Dua', 'Tiga', 'Empat', 'Lima', 'Enam', 'Tujuh', 'Delapan', 'Sembilan', 'Sepuluh', 'Sebelas'];
    $f = function ($x) use (&$f, $angka) {
        if ($x < 12) return $angka[$x];
        if ($x < 20) return $f($x - 10) . ' Belas';
        if ($x < 100) {
            $tens = intdiv($x, 10); $ones = $x % 10;
            return $f($tens) . ' Puluh' . ($ones ? ' ' . $f($ones) : '');
        }
        if ($x < 200) return 'Seratus' . ($x - 100 ? ' ' . $f($x - 100) : '');
        if ($x < 1000) return trim($f(intdiv($x, 100)) . ' Ratus' . ($x % 100 ? ' ' . $f($x % 100) : ''));
        if ($x < 2000) return 'Seribu' . ($x - 1000 ? ' ' . $f($x - 1000) : '');
        if ($x < 1000000) return trim($f(intdiv($x, 1000)) . ' Ribu' . ($x % 1000 ? ' ' . $f($x % 1000) : ''));
        if ($x < 1000000000) return trim($f(intdiv($x, 1000000)) . ' Juta' . ($x % 1000000 ? ' ' . $f($x % 1000000) : ''));
        return trim($f(intdiv($x, 1000000000)) . ' Milyar' . ($x % 1000000000 ? ' ' . $f($x % 1000000000) : ''));
    };
    $bagian = '';
    foreach ([['Milyar', 1000000000], ['Juta', 1000000], ['Ribu', 1000]] as [$label, $div]) {
        if ($n >= $div) {
            $bagian .= $f(intdiv($n, $div)) . ' ' . $label . ' ';
            $n %= $div;
        }
    }
    if ($n > 0) $bagian .= $f($n);
    return trim($bagian) . ' Rupiah';
}
}
$rp = static fn($n) => 'Rp ' . number_format((float) $n, 0, ',', '.');
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($title) ?> (<?= count($slips) ?> slip)</title>
    <link rel="stylesheet" href="<?= url('assets/css/print.css') ?>">
    <style>
        @page { size: A4 portrait; margin: 12mm 14mm; }
        body { font-family: 'Segoe UI', Arial, sans-serif; color: #1e293b; }
        .kop { width: 100%; border-collapse: collapse; }
        .kop td { vertical-align: middle; }
        .kop-logo { width: 56px; height: 56px; object-fit: contain; }
        .kop-company { font-size: 14pt; font-weight: 700; letter-spacing: .5px; }
        .kop-sub { font-size: 8pt; color: #475569; text-transform: uppercase; letter-spacing: 1px; }
        .kop-addr { font-size: 7.5pt; color: #64748b; margin-top: 1.5mm; line-height: 1.4; }
        .kop-right { text-align: right; }
        .kop-report { font-size: 12pt; font-weight: 700; text-transform: uppercase; letter-spacing: 1px; }
        .kop-meta { font-size: 8pt; color: #475569; margin-top: 1mm; }
        .kop-rule { border: none; border-top: 3px double #0f172a; margin: 3mm 0 4mm; }
        .slip-block { margin-bottom: 6mm; }
        .slip-block + .slip-block { border-top: 1px dashed #cbd5e1; padding-top: 4mm; }
        .slip-head { display: flex; justify-content: space-between; align-items: baseline; margin-bottom: 2mm; }
        .slip-head h2 { font-size: 11pt; margin: 0; letter-spacing: 1px; }
        .slip-head .ref { font-size: 8pt; color: #64748b; }
        table.ident { width: 100%; border-collapse: collapse; margin-bottom: 3mm; }
        table.ident td { padding: .8mm 0; font-size: 8.5pt; border-bottom: 1px solid #e2e8f0; }
        table.ident td:first-child { width: 34%; color: #64748b; }
        table.ident td:last-child { font-weight: 600; }
        table.rincian { width: 100%; border-collapse: collapse; font-size: 8.5pt; margin-bottom: 2mm; }
        table.rincian th, table.rincian td { border: 1px solid #cbd5e1; padding: 1.4mm 2mm; }
        table.rincian thead th { background: #f1f5f9; font-size: 7.5pt; text-transform: uppercase; letter-spacing: .4px; }
        td.num, th.num { text-align: right; white-space: nowrap; }
        td.ctr, th.ctr { text-align: center; }
        tr.total td { font-weight: 700; font-size: 9.5pt; background: #f8fafc; }
        .terbilang { font-size: 8pt; font-style: italic; color: #475569; margin: 1.5mm 0 3mm; }
        .ttd-row { display: flex; gap: 8mm; margin-top: 8mm; }
        .ttd { flex: 1; text-align: center; font-size: 8.5pt; }
        .ttd-space { height: 16mm; }
        .ttd-line { border-top: 1px solid #1e293b; padding-top: 1.2mm; }
        .note { font-size: 7.5pt; color: #94a3b8; margin-top: 5mm; text-align: center; }
        @media print { .no-print { display: none !important; } }
        .avoid-break { break-inside: avoid; }
    </style>
</head>
<body>
<div class="print-doc">
    <header>
        <table class="kop">
            <tr>
                <td>
                    <img src="<?= url('assets/img/Logo.jpeg') ?>" alt="Logo CV. Saksana Antakara" class="kop-logo">
                    <div class="kop-company">CV. SAKSANA ANTAKARA</div>
                    <div class="kop-sub">Human Resource Management</div>
                    <div class="kop-addr">Jl. Pare No.24, Tejoagung, Kec. Metro Timur, Kota Metro, Lampung 34123<br>Email: saksana.antakara@mailnesia.com</div>
                </td>
                <td class="kop-right">
                    <div class="kop-report">Slip Gaji Karyawan — Pilihan</div>
                    <div class="kop-meta">Jumlah: <?= count($slips) ?> slip<br>Cetak: <?= date('d/m/Y H:i') ?></div>
                </td>
            </tr>
        </table>
        <hr class="kop-rule">
    </header>

    <main>
        <?php foreach ($slips as $s):
            $g = $s['gaji'];
            $k = $s['karyawan'];
            $periodeLabel = $s['bulanNama'] . ' ' . (int) $g['tahun'];
            $upahHarian = (float) $g['gaji_pokok'];
            $hariHadir = (int) $g['jumlah_absensi'];
            $tunjPct = (float) $g['tunjangan_kinerja'];
            $hitung = \App\Models\Gaji::hitung($upahHarian, $hariHadir, $tunjPct, (float) $g['jumlah_honor']);
            $pendapatanPokok = $hitung['gaji_kehadiran'];
            $tunjNilai = $hitung['tunjangan_nilai'];
            $gajiBruto = $hitung['gaji_bruto'];
            $honor = (float) $g['jumlah_honor'];
            $pajak = (float) $g['pajak_penghasilan'];
            $total = (float) $g['total_gaji'];
            $reks = $s['reks'];
        ?>
        <section class="slip-block avoid-break">
            <div class="slip-head">
                <h2>SLIP GAJI KARYAWAN</h2>
                <span class="ref">No. Ref: <?= e($s['nomorRef']) ?> — <?= e($periodeLabel) ?></span>
            </div>
            <table class="ident">
                <tr><td>Nama Karyawan</td><td><?= e($g['nama']) ?></td></tr>
                <tr><td>ID Karyawan</td><td><?= e($g['id_karyawan']) ?></td></tr>
                <tr><td>Jabatan</td><td><?= e($k['jabatan'] ?? '-') ?></td></tr>
                <tr><td>Periode Gaji</td><td><?= e($periodeLabel) ?></td></tr>
            </table>
            <table class="rincian">
                <thead>
                    <tr><th>Keterangan</th><th class="ctr">Jumlah</th><th class="num">Nominal (Rp)</th></tr>
                </thead>
                <tbody>
                    <tr>
                        <td>Gaji Pokok (Upah Harian <?= e(number_format($upahHarian, 0, ',', '.')) ?> × <?= $hariHadir ?> hari hadir)</td>
                        <td class="ctr"><?= $hariHadir ?> hari</td>
                        <td class="num"><?= e(number_format($pendapatanPokok, 0, ',', '.')) ?></td>
                    </tr>
                    <tr>
                        <td>Tunjangan Kinerja (<?= e(rtrim(rtrim(number_format($tunjPct, 1, ',', '.'), '0'), ',')) ?>%)<?= $hariHadir > 0 ? '' : ' — tidak diberikan' ?></td>
                        <td class="ctr">-</td>
                        <td class="num"><?= e(number_format($tunjNilai, 0, ',', '.')) ?></td>
                    </tr>
                    <tr>
                        <td>Honor / Insentif Pelatihan</td>
                        <td class="ctr">-</td>
                        <td class="num"><?= e(number_format($honor, 0, ',', '.')) ?></td>
                    </tr>
                    <tr>
                        <td colspan="2" class="num"><strong>Total Pendapatan (Bruto)</strong></td>
                        <td class="num"><strong><?= e(number_format($gajiBruto, 0, ',', '.')) ?></strong></td>
                    </tr>
                    <tr>
                        <td>Pajak Penghasilan (PPh 2,5% × gaji bruto)</td>
                        <td class="ctr">-</td>
                        <td class="num">-<?= e(number_format($pajak, 0, ',', '.')) ?></td>
                    </tr>
                    <tr class="total">
                        <td colspan="2" class="num">TOTAL GAJI DITERIMA</td>
                        <td class="num">Rp <?= e(number_format($total, 0, ',', '.')) ?></td>
                    </tr>
                </tbody>
            </table>
            <p class="terbilang">Terbilang: <?= e(terbilangRp($total)) ?></p>
            <table class="rincian">
                <thead>
                    <tr><th>Rekap Kehadiran <?= e($periodeLabel) ?></th><th class="ctr">Jumlah Hari</th></tr>
                </thead>
                <tbody>
                    <tr><td>Hadir</td><td class="ctr"><?= (int) $reks['hadir'] ?></td></tr>
                    <tr><td>Izin</td><td class="ctr"><?= (int) $reks['izin'] ?></td></tr>
                    <tr><td>Sakit</td><td class="ctr"><?= (int) $reks['sakit'] ?></td></tr>
                    <tr><td>Alpha / Tanpa Keterangan</td><td class="ctr"><?= (int) ($reks['alpha'] + $reks['lainnya']) ?></td></tr>
                </tbody>
            </table>
            <div class="ttd-row">
                <div class="ttd">
                    <div>Metro, <?= date('d F Y') ?></div>
                    <div>Menerima,</div>
                    <div class="ttd-space"></div>
                    <div class="ttd-line"><strong><?= e($g['nama']) ?></strong><br><?= e($k['jabatan'] ?? 'Karyawan') ?></div>
                </div>
                <div class="ttd">
                    <div>Mengetahui,</div>
                    <div class="ttd-space"></div>
                    <div class="ttd-line"><strong>Admin HRD</strong><br>CV. Saksana Antakara</div>
                </div>
            </div>
        </section>
        <?php endforeach; ?>

        <p class="note">Dokumen ini dicetak secara otomatis oleh SIM HRM dan sah tanpa tanda tangan basah.</p>
    </main>
</div>
<button id="btn-cetak" class="btn-cetak no-print" onclick="window.print()">Cetak <?= count($slips) ?> Slip</button>
<a class="kembali no-print" href="<?= url('gaji') ?>">Kembali ke Daftar Gaji</a>
</body>
</html>
