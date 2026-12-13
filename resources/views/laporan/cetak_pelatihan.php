<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($title) ?></title>
    <style>
        @media print { .btn-cetak { display: none; } }
        body { font-family: Arial, sans-serif; background-color: #f4f4f4; margin: 0; padding: 20px; color: #000; }
        header { background-color: #ffcc00; padding: 20px; text-align: center; }
        h1 { margin: 0; font-size: 28px; }
        h2 { margin-top: 24px; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; background: #fff; }
        th, td { padding: 10px; border-bottom: 1px solid #ddd; text-align: left; }
        th { background-color: #ffcc00; }
        .btn-cetak { display: block; margin: 20px auto; background-color: #ffcc00; border: none; padding: 10px 20px; border-radius: 5px; cursor: pointer; }
        a.kembali { display: block; text-align: center; margin-top: 20px; }
    </style>
</head>
<body>
    <header><h1>Cetak Laporan Pelatihan</h1></header>
    <main>
        <?php foreach ($pelatihan as $p):
            $idPelatihan = (int) $p['id_pelatihan'];
            $daftar = $pesertaMap[$idPelatihan] ?? [];
        ?>
        <section>
            <h2><?= e($p['nama_pelatihan']) ?></h2>
            <table>
                <thead>
                    <tr><th>Nama Peserta</th><th>Nilai</th><th>Biaya</th><th>Honor Pelatihan</th></tr>
                </thead>
                <tbody>
                    <?php foreach ($daftar as $pes): ?>
                    <tr>
                        <td><?= e($pes['nama']) ?></td>
                        <td><?= e($pes['nilai']) ?></td>
                        <td><?= e($pes['biaya']) ?></td>
                        <td><?= e($pes['honor_pelatihan']) ?></td>
                    </tr>
                    <?php endforeach; ?>
                    <?php if (empty($daftar)): ?>
                        <tr><td colspan="4" class="text-center">Belum ada peserta</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </section>
        <?php endforeach; ?>
        <?php if (empty($pelatihan)): ?>
            <p class="text-center">Belum ada data pelatihan</p>
        <?php endif; ?>
    </main>
    <button onclick="window.print()" class="btn-cetak">Cetak Laporan</button>
    <a class="kembali" href="<?= url('laporan/pelatihan') ?>">Kembali</a>
</body>
</html>
