<section id="breadcrumbs" class="breadcrumbs">
    <div class="container">
        <div class="d-flex justify-content-between align-items-center">
            <h2>Hapus Tim</h2>
            <nav aria-label="breadcrumb"><ol class="breadcrumb"><li><a href="<?= url('dashboard') ?>">Home</a></li><li>Kelola Tim</li><li aria-current="page">Hapus Tim</li></ol></nav>
        </div>
    </div>
</section>

<main class="container mt-4">
    <div class="card mx-auto" style="max-width: 500px;">
        <div class="card-body text-center">
            <h2>Hapus Tim</h2>
            <?php if (!$item): ?>
                <p>Data tim tidak ditemukan.</p>
            <?php else: ?>
                <p>Apakah Anda yakin ingin menghapus divisi <strong><?= e($item['nama_divisi']) ?></strong>?</p>
                <p class="text-muted small">Tindakan ini tidak dapat dibatalkan.</p>
                <form action="<?= url('kelola-tim/hapus/' . $item['id_tim']) ?>" method="post" class="d-flex justify-content-center gap-2">
                    <?= csrf_field() ?>
                    <button type="submit" class="btn btn-danger">Ya, Hapus</button>
                    <a href="<?= url('kelola-tim') ?>" class="btn btn-secondary">Batal</a>
                </form>
            <?php endif; ?>
        </div>
    </div>
</main>
