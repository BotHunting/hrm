<section id="breadcrumbs" class="breadcrumbs">
    <div class="container">
        <div class="d-flex justify-content-between align-items-center">
            <h2>Laporan Pelatihan</h2>
            <nav aria-label="breadcrumb"><ol class="breadcrumb"><li><a href="<?= url('dashboard') ?>">Home</a></li><li><a href="<?= url('laporan') ?>">Laporan</a></li><li aria-current="page">Pelatihan</li></ol></nav>
        </div>
    </div>
</section>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<main class="container mt-4">
    <h1 class="text-center mb-4">Laporan Pelatihan</h1>
    <?php include __DIR__ . '/_periode.php'; ?>
    <?php foreach ($pelatihan as $p):
        $idPelatihan = (int) $p['id_pelatihan'];
        $daftar = $pesertaMap[$idPelatihan] ?? [];
        $labels = json_encode(array_map(fn($x) => $x['nama_peserta'], $daftar), JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT);
        $nilai = json_encode(array_map(fn($x) => (float) $x['nilai'], $daftar));
    ?>
    <section class="pelatihan mb-4">
        <h2><?= e($p['nama_pelatihan']) ?></h2>
        <div class="row">
            <div class="col-md-6">
                <canvas id="grafik_<?= $idPelatihan ?>"></canvas>
            </div>
            <div class="col-md-6">
                <div class="table-responsive">
                    <table class="table table-bordered">
                        <thead>
                            <tr><th>Nama Peserta</th><th>Nilai</th></tr>
                        </thead>
                        <tbody>
                            <?php foreach ($daftar as $pes): ?>
                            <tr>
                                <td><?= e($pes['nama_peserta']) ?></td>
                                <td><?= e($pes['nilai']) ?></td>
                            </tr>
                            <?php endforeach; ?>
                            <?php if (empty($daftar)): ?>
                                <tr><td colspan="2" class="text-center">Belum ada peserta</td></tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </section>
    <script>
        new Chart(document.getElementById('grafik_<?= $idPelatihan ?>'), {
            type: 'bar',
            data: {
                labels: <?= $labels ?>,
                datasets: [{
                    label: 'Nilai',
                    data: <?= $nilai ?>,
                    backgroundColor: 'rgba(54, 162, 235, 0.2)',
                    borderColor: 'rgba(54, 162, 235, 1)',
                    borderWidth: 1
                }]
            },
            options: { scales: { y: { beginAtZero: true } } }
        });
    </script>
    <?php endforeach; ?>
    <?php if (empty($pelatihan)): ?>
        <p class="text-center">Belum ada data pelatihan</p>
    <?php endif; ?>

    <div class="text-center mt-4">
        <a href="<?= url('laporan/cetak/pelatihan') ?>?bulan=<?= (int) $bulan ?>&tahun=<?= (int) $tahun ?>" class="btn btn-success" target="_blank">Cetak Laporan</a>
        <a href="<?= url('laporan') ?>" class="btn btn-secondary ms-2">Kembali</a>
    </div>
</main>
