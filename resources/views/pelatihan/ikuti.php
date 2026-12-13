<section id="breadcrumbs" class="breadcrumbs">
    <div class="container">
        <div class="d-flex justify-content-between align-items-center">
            <h2>Ikuti Pelatihan</h2>
            <nav aria-label="breadcrumb"><ol class="breadcrumb"><li><a href="<?= url('dashboard') ?>">Home</a></li><li>Pelatihan</li><li aria-current="page">Ikuti Pelatihan</li></ol></nav>
        </div>
    </div>
</section>

<main class="container mt-4">
    <h1 class="text-center">Ikuti Pelatihan</h1>
    <section id="ikuti-pelatihan" class="mx-auto" style="max-width: 600px;">
        <p class="text-center">Pelatihan: <strong><?= e($pelatihan['nama_pelatihan']) ?></strong></p>
        <form action="<?= url('pelatihan/ikuti/' . $pelatihan['id_pelatihan']) ?>" method="post">
            <?= csrf_field() ?>
            <div class="mb-3">
                <label for="karyawan" class="form-label">Pilih Karyawan:</label>
                <select id="karyawan" name="karyawan[]" multiple class="form-select" size="8" required>
                    <?php if (empty($karyawan)): ?>
                        <option value="" disabled selected>Tidak ada karyawan yang tersedia</option>
                    <?php else: ?>
                        <?php foreach ($karyawan as $k): ?>
                            <option value="<?= e($k['id_karyawan']) ?>"><?= e($k['nama']) ?></option>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </select>
                <small class="text-muted">Tahan Ctrl untuk memilih lebih dari satu.</small>
            </div>
            <button type="submit" class="btn btn-primary">Ikuti Pelatihan</button>
            <a href="<?= url('pelatihan') ?>" class="btn btn-secondary">Kembali</a>
        </form>
        <?php if (!empty($pesan)): ?><p class="mt-3 alert alert-info"><?= e($pesan) ?></p><?php endif; ?>
    </section>
</main>
