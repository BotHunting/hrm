<section id="breadcrumbs" class="breadcrumbs">
    <div class="container">
        <div class="d-flex justify-content-between align-items-center">
            <h2>Besaran Gaji</h2>
            <nav aria-label="breadcrumb"><ol class="breadcrumb"><li><a href="<?= url('dashboard') ?>">Home</a></li><li>Pelaporan</li><li aria-current="page">Besaran Gaji</li></ol></nav>
        </div>
    </div>
</section>

<div class="container action-bar d-flex flex-wrap gap-2 mb-3">
    <?php if (($_SESSION['jabatan'] ?? '') === 'ceo'): ?>
        <a href="<?= url('jabatan/tambah') ?>" class="btn btn-primary"><i class="bi bi-plus-lg me-1"></i>Tambah Besaran Gaji</a>
    <?php endif; ?>
</div>

<main class="container mt-4">
    <h1 class="text-center mb-4">Besaran Gaji</h1>
    <?php if (!empty($pesan)): ?><div class="alert alert-info"><?= e($pesan) ?></div><?php endif; ?>
    <?php if (($_SESSION['jabatan'] ?? '') === 'admin'): ?>
        <p class="text-muted small"><i class="bi bi-eye me-1"></i>Mode lihat-saja — pengelolaan besaran gaji hanya dapat dilakukan oleh CEO.</p>
    <?php endif; ?>
    <div class="table-responsive">
        <table class="table table-striped">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Jabatan</th>
                    <th class="text-end">Upah</th>
                    <th class="text-end">Gaji Harian</th>
                    <?php if (($_SESSION['jabatan'] ?? '') === 'ceo'): ?><th class="text-end">Aksi</th><?php endif; ?>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($jabatan as $j): ?>
                <tr>
                    <td><?= e($j['id_jabatan']) ?></td>
                    <td><?= e($j['jabatan']) ?></td>
                    <td class="text-end text-nowrap">Rp <?= e(number_format((float) $j['upah'], 0, ',', '.')) ?></td>
                    <td class="text-end text-nowrap">Rp <?= e(number_format((float) $j['gaji_harian'], 0, ',', '.')) ?></td>
                    <?php if (($_SESSION['jabatan'] ?? '') === 'ceo'): ?>
                    <td class="col-action">
                        <a href="<?= url('jabatan/edit/' . $j['id_jabatan']) ?>" class="btn btn-sm btn-info">Edit</a>
                        <a href="<?= url('jabatan/hapus/' . $j['id_jabatan']) ?>" class="btn btn-sm btn-danger"
                           data-confirm-post="<?= url('jabatan/hapus/' . $j['id_jabatan']) ?>"
                           data-confirm-title="Hapus Besaran Gaji"
                           data-confirm-message="Apakah Anda yakin ingin menghapus besaran gaji untuk jabatan <?= e($j['jabatan']) ?>?"
                           data-confirm-ok="Ya, Hapus">Hapus</a>
                    </td>
                    <?php endif; ?>
                </tr>
                <?php endforeach; ?>
                <?php if (empty($jabatan)): ?>
                    <tr><td colspan="<?= (($_SESSION['jabatan'] ?? '') === 'ceo') ? 5 : 4 ?>" class="text-center">Tidak ada data gaji</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
    <a href="<?= url('laporan') ?>" class="btn btn-secondary">Kembali</a>
</main>
