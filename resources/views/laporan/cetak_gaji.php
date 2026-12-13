<?php
$totalGaji = array_sum(array_map(fn($r) => (float) $r['total_gaji'], $rows));
$periodeLabel = date('F', mktime(0, 0, 0, (int) $bulan, 1)) . ' ' . (int) $tahun;
$kopJudul = 'Laporan Gaji Karyawan';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($title) ?></title>
    <link rel="stylesheet" href="<?= url('assets/css/print.css') ?>">
    <style>
        /* Tabel 10 kolom -> A4 landscape */
        @page { size: A4 landscape; margin: 10mm 12mm; }
        table.data { font-size: 8.5pt; }
        table.data th, table.data td { padding: 1.4mm 1.6mm; }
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
            <p class="print-periode">Periode: <?= e($periodeLabel) ?></p>

            <table class="data">
                <thead>
                    <tr>
                        <th>ID Karyawan</th><th>Nama Karyawan</th><th class="ctr">Bulan</th><th class="ctr">Tahun</th>
                        <th class="num">Gaji Pokok</th><th class="num">Jumlah Absensi</th><th class="num">Tunjangan Kinerja (%)</th>
                        <th class="num">Jumlah Honor</th><th class="num">Pajak Penghasilan</th><th class="num">Total Gaji</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($rows as $r): ?>
                    <tr>
                        <td><?= e($r['id_karyawan']) ?></td>
                        <td><?= e($r['nama']) ?></td>
                        <td class="ctr"><?= e(date('F', mktime(0, 0, 0, (int) $r['bulan'], 1))) ?></td>
                        <td class="ctr"><?= e($r['tahun']) ?></td>
                        <td class="num">Rp <?= e(number_format((float) $r['gaji_pokok'], 0, ',', '.')) ?></td>
                        <td class="num"><?= e($r['jumlah_absensi']) ?></td>
                        <td class="num"><?= e($r['tunjangan_kinerja']) ?> %</td>
                        <td class="num">Rp <?= e(number_format((float) $r['jumlah_honor'], 0, ',', '.')) ?></td>
                        <td class="num">Rp <?= e(number_format((float) $r['pajak_penghasilan'], 0, ',', '.')) ?></td>
                        <td class="num">Rp <?= e(number_format((float) $r['total_gaji'], 0, ',', '.')) ?></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
                <tfoot>
                    <tr>
                        <td colspan="9" class="num">Total:</td>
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
