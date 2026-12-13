<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($title) ?></title>
    <style>
        @media print { #btn-cetak { display: none; } }
        body { font-family: Arial, sans-serif; background-color: #f4f4f4; margin: 0; padding: 20px; color: #000; }
        header { background-color: #ffcc00; padding: 20px; text-align: center; }
        h1 { margin: 0; font-size: 28px; }
        #myChart { width: 100%; max-width: 800px; margin: 20px auto; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; background: #fff; }
        th, td { padding: 10px; border-bottom: 1px solid #ddd; text-align: center; }
        th { background-color: #ffcc00; }
        #btn-cetak { display: block; margin: 20px auto; background-color: #ffcc00; border: none; padding: 10px 20px; border-radius: 5px; cursor: pointer; }
        a.kembali { display: block; text-align: center; margin-top: 20px; }
    </style>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body>
    <header><h1>Laporan Kuantitas SDM</h1></header>
    <main>
        <canvas id="myChart"></canvas>
        <table>
            <tr><th>Jabatan</th><th>Jumlah Karyawan</th></tr>
            <?php foreach ($rows as $r): ?>
            <tr>
                <td><?= e($r['jabatan']) ?></td>
                <td><?= e($r['jumlah_karyawan']) ?></td>
            </tr>
            <?php endforeach; ?>
        </table>
    </main>
    <button id="btn-cetak" onclick="window.print()">Cetak Laporan</button>
    <script>
        new Chart(document.getElementById('myChart'), {
            type: 'line',
            data: {
                labels: <?= json_encode($labels, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) ?>,
                datasets: [{
                    label: 'Jumlah Karyawan per Jabatan',
                    data: <?= json_encode($data) ?>,
                    backgroundColor: 'rgba(75, 192, 192, 0.2)',
                    borderColor: 'rgba(75, 192, 192, 1)',
                    borderWidth: 1
                }]
            },
            options: { scales: { y: { beginAtZero: true } } }
        });
    </script>
    <a class="kembali" href="<?= url('laporan') ?>">Kembali</a>
</body>
</html>
