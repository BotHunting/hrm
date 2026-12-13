<section id="breadcrumbs" class="breadcrumbs">
    <div class="container">
        <div class="d-flex justify-content-between align-items-center">
            <h2>Hapus Item Galery</h2>
            <nav aria-label="breadcrumb"><ol class="breadcrumb"><li><a href="<?= url('dashboard') ?>">Home</a></li><li>Kelola Galery</li><li aria-current="page">Hapus Item Galery</li></ol></nav>
        </div>
    </div>
</section>

<main class="container mt-4">
    <div class="card mx-auto" style="max-width: 500px;">
        <div class="card-body text-center">
            <h2>Hapus Item Galery</h2>
            <?php if (!$item): ?>
                <p>Item tidak ditemukan.</p>
            <?php else: ?>
                <p>Apakah Anda yakin ingin menghapus <strong><?= e($item['judul']) ?></strong>?</p>
                <p class="text-muted small">Tindakan ini tidak dapat dibatalkan.</p>
                <form action="<?= url('kelola-galery/hapus/' . $item['id_galery']) ?>" method="post" class="d-flex justify-content-center gap-2">
                    <?= csrf_field() ?>
                    <button type="submit" class="btn btn-danger">Ya, Hapus</button>
                    <a href="<?= url('kelola-galery') ?>" class="btn btn-secondary">Batal</a>
                </form>
            <?php endif; ?>
        </div>
    </div>
</main>
