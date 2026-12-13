<?php
$labels = json_encode(array_map(fn($r) => $r['nama'], $rows), JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT);
$hadir = json_encode(array_map(fn($r) => (int) $r['hadir'], $rows));
$izin = json_encode(array_map(fn($r) => (int) $r['izin'], $rows));
$sakit = json_encode(array_map(fn($r) => (int) $r['sakit'], $rows));
$alpha = json_encode(array_map(fn($r) => (int) $r['alpha'], $rows));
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
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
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
                <table class="data">
                    <thead>
                        <tr><th>Nama Karyawan</th><th class="num">Hadir</th><th class="num">Izin</th><th class="num">Sakit</th><th class="num">Alpha</th></tr>
                    </thead>
                    <tbody>
                        <?php foreach ($rows as $r): ?>
                        <tr>
                            <td><?= e($r['nama']) ?></td>
                            <td class="num"><?= e($r['hadir']) ?></td>
                            <td class="num"><?= e($r['izin']) ?></td>
                            <td class="num"><?= e($r['sakit']) ?></td>
                            <td class="num"><?= e($r['alpha']) ?></td>
                        </tr>
                        <?php endforeach; ?>
                        <?php if (empty($rows)): ?>
                            <tr><td colspan="5" class="ctr">Belum ada data absensi</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </section>
            <section class="grafik-container avoid-break">
                <h2>Grafik Absensi</h2>
                <canvas id="grafikAbsensi"></canvas>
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
    <script>
        new Chart(document.getElementById('grafikAbsensi'), {
            type: 'bar',
            data: {
                labels: <?= $labels ?>,
                datasets: [
                    { label: 'Hadir', data: <?= $hadir ?>, backgroundColor: 'rgba(75, 192, 192, 0.2)', borderColor: 'rgba(75, 192, 192, 1)', borderWidth: 1 },
                    { label: 'Izin', data: <?= $izin ?>, backgroundColor: 'rgba(255, 206, 86, 0.2)', borderColor: 'rgba(255, 206, 86, 1)', borderWidth: 1 },
                    { label: 'Sakit', data: <?= $sakit ?>, backgroundColor: 'rgba(255, 99, 132, 0.2)', borderColor: 'rgba(255, 99, 132, 1)', borderWidth: 1 },
                    { label: 'Alpha', data: <?= $alpha ?>, backgroundColor: 'rgba(54, 162, 235, 0.2)', borderColor: 'rgba(54, 162, 235, 1)', borderWidth: 1 }
                ]
            },
            options: { maintainAspectRatio: true, scales: { y: { beginAtZero: true } } }
        });
    </script>
    <a class="kembali no-print" href="<?= url('laporan/absensi') ?>?bulan=<?= (int) $bulan ?>&tahun=<?= (int) $tahun ?>">Kembali</a>
</body>
</html>
