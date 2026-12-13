<section id="breadcrumbs" class="breadcrumbs">
    <div class="container">
        <div class="d-flex justify-content-between align-items-center">
            <h2>Hapus Pengguna</h2>
            <nav aria-label="breadcrumb"><ol class="breadcrumb"><li><a href="<?= url('dashboard') ?>">Home</a></li><li>Pengguna</li><li aria-current="page">Hapus Pengguna</li></ol></nav>
        </div>
    </div>
</section>

<main class="container mt-4">
    <div class="card mx-auto" style="max-width: 500px;">
        <div class="card-body text-center">
            <h2>Hapus Pengguna</h2>
            <?php if (!$pengguna): ?>
                <p>Pengguna tidak ditemukan.</p>
            <?php else: ?>
                <p>Apakah Anda yakin ingin menghapus pengguna <strong><?= e($pengguna['nama_pengguna']) ?></strong>?</p>
                <form action="<?= url('pengguna/hapus/' . $pengguna['id_karyawan']) ?>" method="post" class="d-flex justify-content-center gap-2">
                    <?= csrf_field() ?>
                    <button type="submit" class="btn btn-danger">Ya</button>
                    <a href="<?= url('pengguna') ?>" class="btn btn-secondary">Tidak</a>
                </form>
            <?php endif; ?>
        </div>
    </div>
</main>
