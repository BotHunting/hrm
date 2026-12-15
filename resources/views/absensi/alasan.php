<section id="breadcrumbs" class="breadcrumbs">
    <div class="container">
        <div class="d-flex justify-content-between align-items-center">
            <h2><?= e($title) ?></h2>
            <nav aria-label="breadcrumb"><ol class="breadcrumb"><li><a href="<?= url('dashboard') ?>">Home</a></li><li><a href="<?= url('absensi') ?>">Absensi</a></li><li aria-current="page"><?= e($title) ?></li></ol></nav>
        </div>
    </div>
</section>

<main class="container mt-4">
    <section id="form-absen" class="mt-4">
        <div class="row">
            <div class="col-md-6 offset-md-3">
                <div class="card form-card">
                    <div class="card-body">
                        <h2 class="h5 text-center mb-3"><?= e($title) ?></h2>
                        <form action="<?= url('absensi/' . $aksi) ?>" method="post">
                            <?= csrf_field() ?>
                            <div class="mb-3">
                                <label for="id_karyawan_ro" class="form-label">ID Karyawan</label>
                                <input type="text" id="id_karyawan_ro" value="<?= e($idKaryawan ?? '') ?>" class="form-control" readonly>
                            </div>
                            <?php if (!empty($nama)): ?>
                            <div class="mb-3">
                                <label for="nama_ro" class="form-label">Nama</label>
                                <input type="text" id="nama_ro" value="<?= e($nama) ?>" class="form-control" readonly>
                            </div>
                            <?php endif; ?>
                            <div class="mb-3">
                                <label for="alasan" class="form-label"><?= e($label) ?></label>
                                <textarea id="alasan" name="alasan" rows="4" class="form-control" required placeholder="Jelaskan singkat alasan <?= strtolower($label) ?>..."><?= e((string) old('alasan', '')) ?></textarea>
                            </div>
                            <div class="alert alert-light border small mb-3">
                                <i class="bi bi-info-circle me-1"></i>
                                Absensi akan dicatat untuk <strong>hari ini</strong> (<?= e(tanggal_label(date('Y-m-d'))) ?>).
                            </div>
                            <div class="d-flex gap-2">
                                <button type="submit" class="btn btn-primary"><i class="bi bi-check-lg me-1"></i><?= e($title) ?></button>
                                <a href="<?= url('absensi') ?>" class="btn btn-outline-secondary">Kembali</a>
                            </div>
                        </form>
                        <?php if (!empty($pesan)): ?><div class="alert alert-info mt-3 mb-0"><?= e($pesan) ?></div><?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </section>
</main>
