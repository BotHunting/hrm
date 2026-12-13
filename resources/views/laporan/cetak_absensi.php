<?php
$labels = json_encode(array_map(fn($r) => $r['nama'], $rows), JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT);
$hadir = json_encode(array_map(fn($r) => (int) $r['hadir'], $rows));
$izin = json_encode(array_map(fn($r) => (int) $r['izin'], $rows));
$sakit = json_encode(array_map(fn($r) => (int) $r['sakit'], $rows));
$alpha = json_encode(array_map(fn($r) => (int) $r['alpha'], $rows));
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
        h2 { margin-top: 24px; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; background: #fff; }
        th, td { border: 1px solid black; padding: 8px; text-align: center; }
        th { background-color: #ffcc00; }
        .grafik-container { width: 60%; margin: 20px auto; }
        #btn-cetak { display: block; margin: 20px auto; background-color: #ffcc00; border: none; padding: 10px 20px; border-radius: 5px; cursor: pointer; }
        a.kembali { display: block; text-align: center; margin-top: 20px; }
    </style>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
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
            <table>
                <tr><th>Nama Karyawan</th><th>Hadir</th><th>Izin</th><th>Sakit</th><th>Alpha</th></tr>
                <?php foreach ($rows as $r): ?>
                <tr>
                    <td><?= e($r['nama']) ?></td>
                    <td><?= e($r['hadir']) ?></td>
                    <td><?= e($r['izin']) ?></td>
                    <td><?= e($r['sakit']) ?></td>
                    <td><?= e($r['alpha']) ?></td>
                </tr>
                <?php endforeach; ?>
            </table>
        </section>
        <section class="grafik-container">
            <h2>Grafik Absensi</h2>
            <canvas id="grafikAbsensi"></canvas>
        </section>
    </main>
    <button id="btn-cetak" onclick="window.print()">Cetak Laporan</button>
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
            options: { scales: { y: { beginAtZero: true } } }
        });
    </script>
    <a class="kembali" href="<?= url('laporan/absensi') ?>?bulan=<?= (int) $bulan ?>&tahun=<?= (int) $tahun ?>">Kembali</a>
</body>
</html>
