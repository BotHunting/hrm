<section id="breadcrumbs" class="breadcrumbs">
    <div class="container">
        <div class="d-flex justify-content-between align-items-center">
            <h2>Hapus Pelatihan</h2>
            <nav aria-label="breadcrumb"><ol class="breadcrumb"><li><a href="<?= url('dashboard') ?>">Home</a></li><li>Pelatihan</li><li aria-current="page">Hapus Pelatihan</li></ol></nav>
        </div>
    </div>
</section>

<main class="container mt-4">
    <div class="card mx-auto" style="max-width: 500px;">
        <div class="card-body text-center">
            <h2>Hapus Pelatihan</h2>
            <?php if (!$pelatihan): ?>
                <p>Data pelatihan tidak ditemukan.</p>
                <a href="<?= url('pelatihan') ?>" class="btn btn-secondary">Kembali</a>
            <?php else: ?>
                <p>Apakah Anda yakin ingin menghapus pelatihan "<strong><?= e($pelatihan['nama_pelatihan']) ?></strong>"?</p>
                <form action="<?= url('pelatihan/hapus/' . $pelatihan['id_pelatihan']) ?>" method="post" class="d-flex justify-content-center gap-2">
                    <?= csrf_field() ?>
                    <button type="submit" class="btn btn-danger">Ya</button>
                    <a href="<?= url('pelatihan') ?>" class="btn btn-secondary">Tidak</a>
                </form>
            <?php endif; ?>
        </div>
    </div>
</main>
