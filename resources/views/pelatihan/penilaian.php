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
                        <td><a href="<?= url('pelatihan/penilaian/aksi/' . $p['id_peserta']) ?>" class="btn btn-primary btn-sm">Nilai</a></td>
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
