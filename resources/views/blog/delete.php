<section id="breadcrumbs" class="breadcrumbs">
    <div class="container">
        <div class="d-flex justify-content-between align-items-center">
            <h2>Hapus Artikel</h2>
            <nav aria-label="breadcrumb"><ol class="breadcrumb"><li><a href="<?= url('dashboard') ?>">Home</a></li><li>Kelola Blog</li><li aria-current="page">Hapus Artikel</li></ol></nav>
        </div>
    </div>
</section>

<main class="container mt-4">
    <div class="card mx-auto" style="max-width: 500px;">
        <div class="card-body text-center">
            <h2>Hapus Artikel</h2>
            <?php if (!$artikel): ?>
                <p>Artikel tidak ditemukan.</p>
            <?php else: ?>
                <p>Apakah Anda yakin ingin menghapus artikel <strong><?= e($artikel['judul']) ?></strong>?</p>
                <p class="text-muted small">Tindakan ini tidak dapat dibatalkan.</p>
                <form action="<?= url('kelola-blog/hapus/' . $artikel['id_blog']) ?>" method="post" class="d-flex justify-content-center gap-2">
                    <?= csrf_field() ?>
                    <button type="submit" class="btn btn-danger">Ya, Hapus</button>
                    <a href="<?= url('kelola-blog') ?>" class="btn btn-secondary">Batal</a>
                </form>
            <?php endif; ?>
        </div>
    </div>
</main>
