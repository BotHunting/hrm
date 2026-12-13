<section id="breadcrumbs" class="breadcrumbs">
    <div class="container">
        <div class="d-flex justify-content-between align-items-center">
            <h2>Kuantitas SDM</h2>
            <nav aria-label="breadcrumb"><ol class="breadcrumb"><li><a href="<?= url('dashboard') ?>">Home</a></li><li><a href="<?= url('laporan') ?>">Laporan</a></li><li aria-current="page">Kuantitas SDM</li></ol></nav>
        </div>
    </div>
</section>

<main class="container mt-4">
    <div class="print-only print-kop">
        <div class="pk-row">
            <div>
                <img src="<?= url('assets/img/Logo.jpeg') ?>" alt="Logo CV. Saksana Antakara">
                <div class="pk-company">CV. SAKSANA ANTAKARA</div>
                <div class="pk-sub">Human Resource Management</div>
                <div class="pk-addr">Jl. Pare No.24, Tejoagung, Kec. Metro Timur, Kota Metro, Lampung 34123<br>Email: saksana.antakara@mailnesia.com</div>
            </div>
            <div>
                <div class="pk-report">Laporan Kuantitas SDM</div>
                <div class="pk-meta">Dicetak: <?= date('d/m/Y H:i') ?></div>
            </div>
        </div>
    </div>
    <div class="card mx-auto mb-4" style="max-width: 800px;">
        <div class="card-body">
            <canvas id="myChart" height="90"></canvas>
        </div>
    </div>
    <div class="table-responsive" style="max-width: 800px; margin: 0 auto;">
        <table class="table table-bordered table-hover">
            <thead class="thead-light">
                <tr><th>Jabatan</th><th>Jumlah Karyawan</th></tr>
            </thead>
            <tbody>
                <?php foreach ($rows as $r): ?>
                <tr>
                    <td><?= e($r['jabatan']) ?></td>
                    <td class="text-center"><?= e($r['jumlah_karyawan']) ?></td>
                </tr>
                <?php endforeach; ?>
                <?php if (empty($rows)): ?>
                    <tr><td colspan="2" class="text-center">Tidak ada data karyawan</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
    <div class="text-center mt-4 no-print">
        <button id="btn-cetak" class="btn btn-success" onclick="window.print()"><i class="bi bi-printer me-1"></i>Cetak Laporan</button>
        <a href="<?= url('laporan') ?>" class="btn btn-secondary ms-2">Kembali</a>
    </div>
</main>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
new Chart(document.getElementById('myChart'), {
    type: 'bar',
    data: {
        labels: <?= json_encode($labels, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) ?>,
        datasets: [{
            label: 'Jumlah Karyawan per Jabatan',
            data: <?= json_encode($data) ?>,
            backgroundColor: 'rgba(255, 204, 0, 0.5)',
            borderColor: 'rgba(255, 204, 0, 1)',
            borderWidth: 1
        }]
    },
    options: { scales: { y: { beginAtZero: true, ticks: { stepSize: 1 } } } }
});
</script>
