<?php
$periodeQ = 'bulan=' . (int) $bulan . '&tahun=' . (int) $tahun;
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
        th, td { border: 1px solid black; padding: 8px; text-align: center; }
        th { background-color: #ffcc00; }
        form.no-print { margin: 20px 0; }
        select, button { padding: 6px 10px; margin: 0 5px; }
        #btn-cetak { display: block; margin: 20px auto; background-color: #ffcc00; border: none; padding: 10px 20px; border-radius: 5px; cursor: pointer; }
        a.kembali { display: block; text-align: center; margin-top: 20px; }
    </style>
</head>
<body>
    <header>
        <img src="<?= url('assets/img/Logo.jpeg') ?>" alt="Logo" style="height:60px;width:60px;object-fit:cover;border-radius:10px;margin-bottom:6px;">
        <div class="kop-company">CV. SAKSANA ANTAKARA</div>
        <div class="kop-sub">Human Resource Management</div>
        <h1>Laporan Absensi Karyawan - <?= e($periodeLabel) ?></h1>
    </header>
    <main>
        <section>
            <h2>Data Absensi</h2>
            <form method="get" action="<?= e(url('laporan/absensi/cetak')) ?>">
                <label for="bulan">Pilih Bulan:</label>
                <select id="bulan" name="bulan">
                    <?php for ($i = 1; $i <= 12; $i++): ?>
                        <option value="<?= $i ?>" <?= $i === (int) $bulan ? 'selected' : '' ?>><?= e(date('F', mktime(0, 0, 0, $i, 1))) ?></option>
                    <?php endfor; ?>
                </select>
                <label for="tahun">Pilih Tahun:</label>
                <select id="tahun" name="tahun">
                    <?php $ys = (int) date('Y'); for ($i = $ys; $i >= $ys - 10; $i--): ?>
                        <option value="<?= $i ?>" <?= $i === (int) $tahun ? 'selected' : '' ?>><?= $i ?></option>
                    <?php endfor; ?>
                </select>
                <button type="submit">Tampilkan</button>
            </form>
            <table>
                <tr>
                    <th>ID Karyawan</th>
                    <th>Nama Karyawan</th>
                    <th>Hadir</th>
                    <th>Izin</th>
                    <th>Sakit</th>
                    <th>Alpha</th>
                </tr>
                <?php foreach ($rows as $r): ?>
                <tr>
                    <td><?= e($r['id_karyawan']) ?></td>
                    <td><?= e($r['nama']) ?></td>
                    <td><?= e($r['hadir']) ?></td>
                    <td><?= e($r['izin']) ?></td>
                    <td><?= e($r['sakit']) ?></td>
                    <td><?= e($r['alpha']) ?></td>
                </tr>
                <?php endforeach; ?>
            </table>
        </section>
    </main>
    <button id="btn-cetak" onclick="window.print()">Cetak Laporan</button>
    <a class="kembali" href="<?= url('laporan/absensi') ?>?<?= $periodeQ ?>">Kembali</a>
</body>
</html>
