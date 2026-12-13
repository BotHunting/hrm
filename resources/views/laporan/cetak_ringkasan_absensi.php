<?php
$periodeQ = 'bulan=' . (int) $bulan . '&tahun=' . (int) $tahun;
$periodeLabel = date('F', mktime(0, 0, 0, (int) $bulan, 1)) . ' ' . (int) $tahun;
$kopJudul = 'Laporan Absensi Karyawan';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($title) ?></title>
    <link rel="stylesheet" href="<?= url('assets/css/print.css') ?>">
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

            <section>
                <h2>Data Absensi</h2>
                <form method="get" action="<?= e(url('laporan/absensi/cetak')) ?>" class="form-filter no-print">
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
                <table class="data">
                    <thead>
                        <tr>
                            <th>ID Karyawan</th>
                            <th>Nama Karyawan</th>
                            <th class="num">Hadir</th>
                            <th class="num">Izin</th>
                            <th class="num">Sakit</th>
                            <th class="num">Alpha</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($rows as $r): ?>
                        <tr>
                            <td><?= e($r['id_karyawan']) ?></td>
                            <td><?= e($r['nama']) ?></td>
                            <td class="num"><?= e($r['hadir']) ?></td>
                            <td class="num"><?= e($r['izin']) ?></td>
                            <td class="num"><?= e($r['sakit']) ?></td>
                            <td class="num"><?= e($r['alpha']) ?></td>
                        </tr>
                        <?php endforeach; ?>
                        <?php if (empty($rows)): ?>
                            <tr><td colspan="6" class="ctr">Belum ada data absensi</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </section>

            <div class="ttd avoid-break">
                <div>Metro, <?= date('d F Y') ?></div>
                <div>Menyetujui,</div>
                <div class="ttd-space"></div>
                <div class="ttd-line"><strong>Direktur / CEO</strong><br>CV. Saksana Antakara</div>
            </div>
        </main>
    </div>
    <button id="btn-cetak" class="btn-cetak no-print" onclick="window.print()">Cetak Laporan</button>
    <a class="kembali no-print" href="<?= url('laporan/absensi') ?>?<?= $periodeQ ?>">Kembali</a>
</body>
</html>
