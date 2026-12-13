<section id="breadcrumbs" class="breadcrumbs">
    <div class="container">
        <div class="d-flex justify-content-between align-items-center">
            <h2>Absen Bolos (Alpha)</h2>
            <nav aria-label="breadcrumb"><ol class="breadcrumb"><li><a href="<?= url('dashboard') ?>">Home</a></li><li>Absensi</li><li aria-current="page">Absen Bolos (Alpha)</li></ol></nav>
        </div>
    </div>
</section>

<main class="container mt-4">
    <section id="form-absen" class="mt-4">
        <div class="row">
            <div class="col-md-6 offset-md-3">
                <h2 class="text-center">Absen Bolos (Alpha)</h2>
                <form action="<?= url('absensi/bolos') ?>" method="post">
                    <?= csrf_field() ?>
                    <div class="mb-3">
                        <label for="id_karyawan" class="form-label">Pilih Karyawan:</label>
                        <select id="id_karyawan" name="id_karyawan" class="form-select" required>
                            <option value="">Pilih Karyawan</option>
                            <?php foreach ($karyawan as $k): ?>
                                <option value="<?= e($k['id_karyawan']) ?>"><?= e($k['nama']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label for="alasan" class="form-label">Alasan Alpha:</label>
                        <textarea id="alasan" name="alasan" rows="4" class="form-control" required></textarea>
                    </div>
                    <button type="submit" class="btn btn-primary">Absen Alpha</button>
                </form>
                <?php if (!empty($pesan)): ?><p class="mt-3 alert alert-info"><?= e($pesan) ?></p><?php endif; ?>
                <a href="<?= url('absensi') ?>" class="btn btn-secondary mt-2">Kembali</a>
            </div>
        </div>
    </section>
</main>
