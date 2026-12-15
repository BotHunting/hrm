<section id="breadcrumbs" class="breadcrumbs">
    <div class="container">
        <div class="d-flex justify-content-between align-items-center">
            <h2>Absen Bolos (Alpha)</h2>
            <nav aria-label="breadcrumb"><ol class="breadcrumb"><li><a href="<?= url('dashboard') ?>">Home</a></li><li><a href="<?= url('absensi') ?>">Absensi</a></li><li aria-current="page">Absen Bolos (Alpha)</li></ol></nav>
        </div>
    </div>
</section>

<main class="container mt-4">
    <section id="form-absen" class="mt-4">
        <div class="row">
            <div class="col-md-6 offset-md-3">
                <div class="card form-card">
                    <div class="card-body">
                        <h2 class="h5 text-center mb-3">Absen Bolos (Alpha)</h2>
                        <form action="<?= url('absensi/bolos') ?>" method="post">
                            <?= csrf_field() ?>
                            <div class="mb-3">
                                <label for="id_karyawan" class="form-label">Karyawan</label>
                                <select id="id_karyawan" name="id_karyawan" class="form-select" required>
                                    <option value="">Pilih Karyawan</option>
                                    <?php $oldKaryawan = (string) old('id_karyawan', ''); ?>
                                    <?php foreach ($karyawan as $k): ?>
                                        <option value="<?= e($k['id_karyawan']) ?>" <?= $oldKaryawan === (string) $k['id_karyawan'] ? 'selected' : '' ?>><?= e($k['nama']) ?> — <?= e($k['id_karyawan']) ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="mb-3">
                                <label for="alasan" class="form-label">Alasan Alpha</label>
                                <textarea id="alasan" name="alasan" rows="4" class="form-control" required placeholder="Jelaskan alasan karyawan tidak hadir..."><?= e((string) old('alasan', '')) ?></textarea>
                            </div>
                            <div class="alert alert-light border small mb-3">
                                <i class="bi bi-info-circle me-1"></i>
                                Alpha dicatat untuk <strong>hari ini</strong> (<?= e(tanggal_label(date('Y-m-d'))) ?>).
                            </div>
                            <div class="d-flex gap-2">
                                <button type="submit" class="btn btn-danger"><i class="bi bi-x-lg me-1"></i>Catat Alpha</button>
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
