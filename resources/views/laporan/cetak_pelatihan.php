<?php $periodeLabel = date('F', mktime(0, 0, 0, (int) $bulan, 1)) . ' ' . (int) $tahun; ?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($title) ?></title>
    <style>
        @media print {
            .btn-cetak, .no-print, form { display: none !important; }
            body { background: #fff; padding: 0; }
            header { background: #fff; color: #000; border-bottom: 3px solid #ffcc00; padding: 0 0 12px; }
            th { background-color: #fff; }
            table, section { page-break-inside: avoid; }
            tr { page-break-inside: avoid; }
        }
        body { font-family: Arial, sans-serif; background-color: #f4f4f4; margin: 0; padding: 20px; color: #000; }
        header { background-color: #ffcc00; padding: 20px; text-align: center; }
        .kop-company { font-size: 22px; font-weight: bold; letter-spacing: 1px; }
        .kop-sub { font-size: 12px; text-transform: uppercase; letter-spacing: 2px; opacity: .8; margin-top: 2px; }
        h1 { margin: 8px 0 0; font-size: 20px; }
        h2 { margin-top: 24px; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; background: #fff; }
        th, td { padding: 10px; border-bottom: 1px solid #ddd; text-align: left; }
        th { background-color: #ffcc00; }
        .btn-cetak { display: block; margin: 20px auto; background-color: #ffcc00; border: none; padding: 10px 20px; border-radius: 5px; cursor: pointer; }
        a.kembali { display: block; text-align: center; margin-top: 20px; }
    </style>
</head>
<body>
    <header>
        <img src="<?= url('assets/img/Logo.jpeg') ?>" alt="Logo" style="height:60px;width:60px;object-fit:cover;border-radius:10px;margin-bottom:6px;">
        <div class="kop-company">CV. SAKSANA ANTAKARA</div>
        <div class="kop-sub">Human Resource Management</div>
        <h1>Cetak Laporan Pelatihan - <?= e($periodeLabel) ?></h1>
    </header>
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
                        <td>Rp <?= e(number_format((float) $pes['biaya'], 0, ',', '.')) ?></td>
                        <td>Rp <?= e(number_format((float) $pes['honor_pelatihan'], 0, ',', '.')) ?></td>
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
