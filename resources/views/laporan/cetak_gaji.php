<?php
// Nilai uang dihitung ulang via Gaji::hitung — sama persis dengan modul /gaji.
$totalBruto = 0.0; $totalPajak = 0; $totalGaji = 0.0; $totalPokok = 0.0; $totalHonor = 0.0;
$hitungRows = [];
foreach ($rows as $r) {
    $h = \App\Models\Gaji::hitung(
        (float) $r['gaji_pokok'],
        (int) $r['jumlah_absensi'],
        (float) $r['tunjangan_kinerja'],
        (float) $r['jumlah_honor']
    );
    $hitungRows[] = $h;
    $totalBruto += $h['gaji_bruto'];
    $totalPajak += $h['pajak'];
    $totalGaji += $h['total'];
    $totalPokok += $h['gaji_kehadiran'];
    $totalHonor += (float) $r['jumlah_honor'];
}
$periodeLabel = periode_label($bulan, $tahun);
$kopJudul = !empty($_GET['ids']) ? 'Laporan Gaji Karyawan (Terpilih)' : 'Laporan Gaji Karyawan';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($title) ?></title>
    <link rel="stylesheet" href="<?= url('assets/css/print.css') ?>">
    <style>
        /* Tabel 11 kolom -> A4 landscape */
        @page { size: A4 landscape; margin: 10mm 12mm; }
        table.data { font-size: 8.5pt; }
        table.data th, table.data td { padding: 1.4mm 1.6mm; }
        tfoot td { font-weight: 700; background: #f1f5f9; }
    </style>
</head>
<body>
    <div class="print-doc">
        <header>
            <table class="kop">
                <tr>
                    <td class="kop-left">
                        <img src="<?= url('assets/img/Logo.jpeg') ?>" alt="Logo CV. Saksana Antakara" class="kop-logo">
                        <div class="kop-company">CV. SAKSANA ANTAKARA</div>
                        <div class="kop-sub">Human Resource Management</div>
                        <div class="kop-addr">Jl. Pare No.24, Tejoagung, Kec. Metro Timur, Kota Metro, Lampung 34123<br>Email: saksana.antakara@mailnesia.com</div>
                    </td>
                    <td class="kop-right">
                        <div class="kop-report"><?= e($kopJudul) ?></div>
                        <div class="kop-meta">Periode: <?= e($periodeLabel) ?><br>Dicetak: <?= date('d/m/Y H:i') ?></div>
                    </td>
                </tr>
            </table>
            <div class="kop-rule"></div>
        </header>
        <main>
            <h1 class="print-title"><?= e($kopJudul) ?></h1>
            <p class="print-periode">Periode: <?= e($periodeLabel) ?><?= !empty($_GET['ids']) ? ' — ' . count($rows) . ' karyawan terpilih' : '' ?></p>

            <table class="data">
                <thead>
                    <tr>
                        <th>ID Karyawan</th><th>Nama Karyawan</th><th class="ctr">Bulan</th><th class="ctr">Tahun</th>
                        <th class="num">Gaji Pokok/Hari</th><th class="num">Hari Hadir</th><th class="num">Gaji Bruto</th>
                        <th class="num">Tunjangan Kinerja (%)</th><th class="num">Jumlah Honor</th>
                        <th class="num">PPh 2,5%</th><th class="num">Total Gaji Bersih</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($rows as $i => $r): $h = $hitungRows[$i]; ?>
                    <tr>
                        <td><?= e($r['id_karyawan']) ?></td>
                        <td><?= e($r['nama']) ?></td>
                        <td class="ctr"><?= e(bulan_label($r['bulan'])) ?></td>
                        <td class="ctr"><?= e($r['tahun']) ?></td>
                        <td class="num">Rp <?= e(number_format((float) $r['gaji_pokok'], 0, ',', '.')) ?></td>
                        <td class="num"><?= (int) $r['jumlah_absensi'] ?></td>
                        <td class="num">Rp <?= e(number_format($h['gaji_bruto'], 0, ',', '.')) ?></td>
                        <td class="num"><?= e(rtrim(rtrim(number_format((float) $r['tunjangan_kinerja'], 1, ',', '.'), '0'), ',')) ?> %</td>
                        <td class="num">Rp <?= e(number_format((float) $r['jumlah_honor'], 0, ',', '.')) ?></td>
                        <td class="num">Rp <?= e(number_format($h['pajak'], 0, ',', '.')) ?></td>
                        <td class="num">Rp <?= e(number_format($h['total'], 0, ',', '.')) ?></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
                <tfoot>
                    <tr>
                        <td colspan="6" class="num">Total Keseluruhan (<?= count($rows) ?> karyawan):</td>
                        <td class="num">Rp <?= e(number_format($totalBruto, 0, ',', '.')) ?></td>
                        <td></td>
                        <td class="num">Rp <?= e(number_format($totalHonor, 0, ',', '.')) ?></td>
                        <td class="num">Rp <?= e(number_format($totalPajak, 0, ',', '.')) ?></td>
                        <td class="num">Rp <?= e(number_format($totalGaji, 0, ',', '.')) ?></td>
                    </tr>
                </tfoot>
            </table>

            <div class="ttd avoid-break">
                <div>Metro, <?= date('d F Y') ?></div>
                <div>Menyetujui,</div>
                <div class="ttd-space"></div>
                <div class="ttd-line"><strong>Direktur / CEO</strong><br>CV. Saksana Antakara</div>
            </div>
        </main>
    </div>
    <button id="btn-cetak" class="btn-cetak no-print" onclick="window.print()">Cetak Laporan</button>
    <a class="kembali no-print" href="<?= url('laporan/gaji') ?>?bulan=<?= (int) $bulan ?>&tahun=<?= (int) $tahun ?>">Kembali</a>
</body>
</html>
