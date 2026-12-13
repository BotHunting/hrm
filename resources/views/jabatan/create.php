<section id="breadcrumbs" class="breadcrumbs">
    <div class="container">
        <div class="d-flex justify-content-between align-items-center">
            <h2>Tambah Jabatan</h2>
            <nav aria-label="breadcrumb"><ol class="breadcrumb"><li><a href="<?= url('dashboard') ?>">Home</a></li><li>Besaran Gaji</li><li aria-current="page">Tambah Jabatan</li></ol></nav>
        </div>
    </div>
</section>

<main class="container mt-4">
    <h1 class="text-center mb-4">Tambah Jabatan</h1>
    <section id="tambah-jabatan" class="mx-auto" style="max-width: 500px;">
        <form action="<?= url('jabatan') ?>" method="post">
            <?= csrf_field() ?>
            <div class="mb-3">
                <label for="jabatan" class="form-label">Jabatan:</label>
                <input type="text" class="form-control" id="jabatan" name="jabatan" required>
            </div>
            <div class="mb-3">
                <label for="upah" class="form-label">Upah:</label>
                <input type="number" class="form-control" id="upah" name="upah" required min="1">
            </div>
            <button type="submit" class="btn btn-primary">Tambah Jabatan</button>
        </form>
        <?php if (!empty($pesan)): ?><p class="text-danger mt-2"><?= e($pesan) ?></p><?php endif; ?>
        <a href="<?= url('besaran-gaji') ?>" class="btn btn-secondary mt-2">Kembali</a>
    </section>
</main>
