<?php
$totalGaji = array_sum(array_map(fn($r) => (float) $r['total_gaji'], $rows));
$periodeLabel = date('F', mktime(0, 0, 0, (int) $bulan, 1)) . ' ' . (int) $tahun;
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($title) ?></title>
    <style>
        @media print {
            #btn-cetak, .no-print, form { display: none !important; }
            body { background: #fff; padding: 0; }
            header { background: #fff; color: #000; border-bottom: 3px solid #ffcc00; padding: 0 0 12px; }
            th { background-color: #fff; }
            table { page-break-inside: auto; }
            tr { page-break-inside: avoid; }
        }
        body { font-family: Arial, sans-serif; background-color: #f4f4f4; margin: 0; padding: 20px; color: #000; }
        header { background-color: #ffcc00; padding: 20px; text-align: center; }
        .kop-company { font-size: 22px; font-weight: bold; letter-spacing: 1px; }
        .kop-sub { font-size: 12px; text-transform: uppercase; letter-spacing: 2px; opacity: .8; margin-top: 2px; }
        h1 { margin: 8px 0 0; font-size: 20px; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; background: #fff; }
        th, td { padding: 10px; border-bottom: 1px solid #ddd; text-align: left; }
        th { background-color: #ffcc00; }
        #btn-cetak { display: block; margin: 20px auto; background-color: #ffcc00; border: none; padding: 10px 20px; border-radius: 5px; cursor: pointer; }
        a.kembali { display: block; text-align: center; margin-top: 20px; }
    </style>
</head>
<body>
    <header>
        <img src="<?= url('assets/img/Logo.jpeg') ?>" alt="Logo" style="height:60px;width:60px;object-fit:cover;border-radius:10px;margin-bottom:6px;">
        <div class="kop-company">CV. SAKSANA ANTAKARA</div>
        <div class="kop-sub">Human Resource Management</div>
        <h1>Laporan Gaji Karyawan - <?= e($periodeLabel) ?></h1>
    </header>
    <main>
        <table>
            <tr>
                <th>ID Karyawan</th><th>Nama Karyawan</th><th>Bulan</th><th>Tahun</th>
                <th>Gaji Pokok</th><th>Jumlah Absensi</th><th>Tunjangan Kinerja (%)</th>
                <th>Jumlah Honor</th><th>Pajak Penghasilan</th><th>Total Gaji</th>
            </tr>
            <?php foreach ($rows as $r): ?>
            <tr>
                <td><?= e($r['id_karyawan']) ?></td>
                <td><?= e($r['nama']) ?></td>
                <td><?= e(date('F', mktime(0, 0, 0, (int) $r['bulan'], 1))) ?></td>
                <td><?= e($r['tahun']) ?></td>
                <td>Rp <?= e(number_format((float) $r['gaji_pokok'], 0, ',', '.')) ?></td>
                <td><?= e($r['jumlah_absensi']) ?></td>
                <td><?= e($r['tunjangan_kinerja']) ?> %</td>
                <td>Rp <?= e(number_format((float) $r['jumlah_honor'], 0, ',', '.')) ?></td>
                <td>Rp <?= e(number_format((float) $r['pajak_penghasilan'], 0, ',', '.')) ?></td>
                <td>Rp <?= e(number_format((float) $r['total_gaji'], 0, ',', '.')) ?></td>
            </tr>
            <?php endforeach; ?>
            <tr>
                <td colspan="9" style="text-align: right;"><strong>Total:</strong></td>
                <td><strong>Rp <?= e(number_format($totalGaji, 0, ',', '.')) ?></strong></td>
            </tr>
        </table>
    </main>
    <button id="btn-cetak" onclick="window.print()">Cetak Laporan</button>
    <a class="kembali" href="<?= url('laporan/gaji') ?>?bulan=<?= (int) $bulan ?>&tahun=<?= (int) $tahun ?>">Kembali</a>
</body>
</html>
