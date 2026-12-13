<section id="breadcrumbs" class="breadcrumbs">
    <div class="container">
        <div class="d-flex justify-content-between align-items-center">
            <h2>Grafik Pelatihan</h2>
            <nav aria-label="breadcrumb"><ol class="breadcrumb"><li><a href="<?= url('dashboard') ?>">Home</a></li><li>Pelatihan</li><li aria-current="page">Grafik Pelatihan</li></ol></nav>
        </div>
    </div>
</section>

<main class="container mt-4">
    <h1 class="text-center mb-4">Grafik Pelatihan</h1>
    <div class="card mx-auto" style="max-width: 800px;">
        <div class="card-body">
            <canvas id="grafikPeserta" height="100"></canvas>
        </div>
    </div>
    <div class="text-center mt-3">
        <a href="<?= url('pelatihan') ?>" class="btn btn-secondary">Kembali</a>
    </div>
</main>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
var dataPeserta = <?= json_encode($data, JSON_HEX_TAG | JSON_HEX_AMP) ?>;
var ctx = document.getElementById('grafikPeserta').getContext('2d');
new Chart(ctx, {
    type: 'bar',
    data: {
        labels: dataPeserta.map(i => i.nama_peserta),
        datasets: [{
            label: 'Nilai Peserta',
            data: dataPeserta.map(i => i.nilai),
            backgroundColor: 'rgba(54, 162, 235, 0.2)',
            borderColor: 'rgba(54, 162, 235, 1)',
            borderWidth: 1
        }]
    },
    options: { scales: { y: { beginAtZero: true, max: 100 } } }
});
</script>
