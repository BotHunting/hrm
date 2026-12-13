<section id="breadcrumbs" class="breadcrumbs">
    <div class="container">
        <div class="d-flex justify-content-between align-items-center">
            <h2><?= e($title) ?></h2>
            <nav aria-label="breadcrumb"><ol class="breadcrumb"><li><a href="<?= url('dashboard') ?>">Home</a></li><li>Absensi</li><li aria-current="page">Form Izin/Sakit</li></ol></nav>
        </div>
    </div>
</section>

<main class="container mt-4">
    <section id="form-absen" class="mt-4">
        <div class="row">
            <div class="col-md-6 offset-md-3">
                <h2 class="text-center"><?= e($title) ?></h2>
                <form action="<?= url('absensi/' . $aksi) ?>" method="post">
                    <?= csrf_field() ?>
                    <div class="mb-3">
                        <label for="id_karyawan_ro" class="form-label">ID Karyawan:</label>
                        <input type="text" id="id_karyawan_ro" value="<?= e($idKaryawan ?? '') ?>" class="form-control" readonly>
                    </div>
                    <div class="mb-3">
                        <label for="alasan" class="form-label"><?= e($label) ?>:</label>
                        <textarea id="alasan" name="alasan" rows="4" class="form-control" required></textarea>
                    </div>
                    <button type="submit" class="btn btn-primary"><?= e($title) ?></button>
                </form>
                <?php if (!empty($pesan)): ?><p class="mt-3 alert alert-info"><?= e($pesan) ?></p><?php endif; ?>
                <a href="<?= url('absensi') ?>" class="btn btn-secondary mt-2">Kembali</a>
            </div>
        </div>
    </section>
</main>
