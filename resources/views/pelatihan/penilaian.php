<section id="breadcrumbs" class="breadcrumbs">
    <div class="container">
        <div class="d-flex justify-content-between align-items-center">
            <h2>Penilaian Peserta</h2>
            <nav aria-label="breadcrumb"><ol class="breadcrumb"><li><a href="<?= url('dashboard') ?>">Home</a></li><li>Pelatihan</li><li aria-current="page">Penilaian Peserta</li></ol></nav>
        </div>
    </div>
</section>

<main class="container mt-4">
    <section id="peserta-pelatihan">
        <h2>Data Peserta Pelatihan</h2>
        <div class="table-responsive">
            <table class="table">
                <thead>
                    <tr>
                        <th>ID Peserta</th>
                        <th>Nama Pelatihan</th>
                        <th>Nama Karyawan</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($peserta as $p): ?>
                    <tr>
                        <td><?= e($p['id_peserta']) ?></td>
                        <td><?= e($p['nama_pelatihan']) ?></td>
                        <td><?= e($p['nama']) ?></td>
                        <td class="col-action"><a href="<?= url('pelatihan/penilaian/aksi/' . $p['id_peserta']) ?>" class="btn btn-primary btn-sm">Nilai</a></td>
                    </tr>
                    <?php endforeach; ?>
                    <?php if (empty($peserta)): ?>
                        <tr><td colspan="4" class="text-center">Tidak ada data peserta</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
        <a href="<?= url('pelatihan') ?>" class="btn btn-secondary">Kembali</a>
    </section>
</main>
