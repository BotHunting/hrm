<?php
$labels = json_encode(array_map(fn($r) => $r['nama'], $grafik ?? []), JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT);
$nilai = json_encode(array_map(fn($r) => (float) $r['penilaian'], $grafik ?? []));
$periodeLabel = periode_label($bulan, $tahun);
$kopJudul = 'Laporan Kinerja Karyawan';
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
                <h2>Data Kinerja</h2>
                <table class="data">
                    <thead>
                        <tr>
                            <th>ID Karyawan</th><th>Nama Karyawan</th><th class="ctr">Bulan</th><th class="ctr">Tahun</th>
                            <th class="num">Penilaian</th><th>Kategori Penilaian</th><th class="ctr">Presensi</th><th class="num">Besaran Tunjangan</th><th class="num">Nominal Kinerja</th><th>Saran dan Rekomendasi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($rows as $r): ?>
                        <tr>
                            <td><?= e($r['id_karyawan']) ?></td>
                            <td><?= e($r['nama']) ?></td>
                            <td class="ctr"><?= e($r['bulan']) ?></td>
                            <td class="ctr"><?= e($r['tahun']) ?></td>
                            <td class="num"><?= e($r['penilaian']) ?></td>
                            <td><?= e($r['kategori_penilaian']) ?></td>
                            <td class="ctr"><?= isset($r['persentase_absensi']) && $r['persentase_absensi'] !== null ? e(rtrim(rtrim(number_format((float) $r['persentase_absensi'], 1, ',', '.'), '0'), ',')) . '%' : '-' ?></td>
                            <td class="num"><?= ((int) ($r['besaran_tunjangan'] ?? 0)) > 0 ? 'Rp ' . number_format((int) $r['besaran_tunjangan'], 0, ',', '.') : 'Rp 0' ?></td>
                            <td class="num"><?= ((int) ($r['nominal_kinerja'] ?? 0)) > 0 ? 'Rp ' . number_format((int) $r['nominal_kinerja'], 0, ',', '.') : 'Rp 0' ?></td>
                            <td><?= e($r['saran_rekomendasi']) ?></td>
                        </tr>
                        <?php endforeach; ?>
                        <?php if (empty($rows)): ?>
                            <tr><td colspan="10" class="ctr">Belum ada data kinerja</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </section>
            <section class="grafik-container avoid-break">
                <h2>Grafik Penilaian Karyawan</h2>
                <canvas id="grafikPenilaian"></canvas>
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
        new Chart(document.getElementById('grafikPenilaian'), {
            type: 'bar',
            data: {
                labels: <?= $labels ?>,
                datasets: [{
                    label: 'Penilaian',
                    data: <?= $nilai ?>,
                    backgroundColor: 'rgba(75, 192, 192, 0.2)',
                    borderColor: 'rgba(75, 192, 192, 1)',
                    borderWidth: 1
                }]
            },
            options: { maintainAspectRatio: true, scales: { y: { beginAtZero: true } } }
        });
    </script>
    <a class="kembali no-print" href="<?= url('laporan/kinerja') ?>?bulan=<?= (int) $bulan ?>&tahun=<?= (int) $tahun ?>">Kembali</a>
</body>
</html>
