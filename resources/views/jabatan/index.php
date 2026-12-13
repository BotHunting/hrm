<main class="container mt-4">
    <h1 class="text-center mb-4">Besaran Gaji</h1>
    <div class="mb-4">
        <a href="<?= url('jabatan/tambah') ?>" class="btn btn-primary">Tambah Jabatan</a>
    </div>
    <?php if (!empty($pesan)): ?><div class="alert alert-info"><?= e($pesan) ?></div><?php endif; ?>
    <div class="table-responsive">
        <table class="table table-striped">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Jabatan</th>
                    <th>Upah</th>
                    <th>Gaji Harian</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($jabatan as $j): ?>
                <tr>
                    <td><?= e($j['id_jabatan']) ?></td>
                    <td><?= e($j['jabatan']) ?></td>
                    <td>Rp <?= e(number_format((float) $j['upah'], 0, ',', '.')) ?></td>
                    <td>Rp <?= e(number_format((float) $j['gaji_harian'], 0, ',', '.')) ?></td>
                    <td><a href="<?= url('jabatan/edit/' . $j['id_jabatan']) ?>" class="btn btn-sm btn-info">Edit</a></td>
                </tr>
                <?php endforeach; ?>
                <?php if (empty($jabatan)): ?>
                    <tr><td colspan="5" class="text-center">Tidak ada data gaji</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
    <a href="<?= url('laporan') ?>" class="btn btn-secondary">Kembali</a>
</main>
