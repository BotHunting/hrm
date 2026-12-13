<?php $periodeLabel = date('F', mktime(0, 0, 0, (int) $bulan, 1)) . ' ' . (int) $tahun; $kopJudul = 'Laporan Pelatihan'; ?>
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

            <?php foreach ($pelatihan as $p):
                $idPelatihan = (int) $p['id_pelatihan'];
                $daftar = $pesertaMap[$idPelatihan] ?? [];
            ?>
            <section>
                <h2><?= e($p['nama_pelatihan']) ?></h2>
                <table class="data">
                    <thead>
                        <tr><th>Nama Peserta</th><th class="num">Nilai</th><th class="num">Biaya</th><th class="num">Honor Pelatihan</th></tr>
                    </thead>
                    <tbody>
                        <?php foreach ($daftar as $pes): ?>
                        <tr>
                            <td><?= e($pes['nama']) ?></td>
                            <td class="num"><?= e($pes['nilai']) ?></td>
                            <td class="num">Rp <?= e(number_format((float) $pes['biaya'], 0, ',', '.')) ?></td>
                            <td class="num">Rp <?= e(number_format((float) $pes['honor_pelatihan'], 0, ',', '.')) ?></td>
                        </tr>
                        <?php endforeach; ?>
                        <?php if (empty($daftar)): ?>
                            <tr><td colspan="4" class="ctr">Belum ada peserta</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </section>
            <?php endforeach; ?>
            <?php if (empty($pelatihan)): ?>
                <p class="print-periode">Belum ada data pelatihan</p>
            <?php endif; ?>

            <div class="ttd avoid-break">
                <div>Metro, <?= date('d F Y') ?></div>
                <div>Menyetujui,</div>
                <div class="ttd-space"></div>
                <div class="ttd-line"><strong>Direktur / CEO</strong><br>CV. Saksana Antakara</div>
            </div>
        </main>
    </div>
    <button onclick="window.print()" class="btn-cetak no-print">Cetak Laporan</button>
    <a class="kembali no-print" href="<?= url('laporan/pelatihan') ?>?bulan=<?= (int) $bulan ?>&tahun=<?= (int) $tahun ?>">Kembali</a>
</body>
</html>
