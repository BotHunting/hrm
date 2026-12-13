<section id="breadcrumbs" class="breadcrumbs">
    <div class="container">
        <div class="d-flex justify-content-between align-items-center">
            <h2>Nilai Peserta</h2>
            <nav aria-label="breadcrumb"><ol class="breadcrumb"><li><a href="<?= url('dashboard') ?>">Home</a></li><li>Pelatihan</li><li aria-current="page">Nilai Peserta</li></ol></nav>
        </div>
    </div>
</section>

<main class="container mt-4">
    <section id="isi-nilai" class="mx-auto" style="max-width: 600px;">
        <h2>Isi Nilai dan Honor Pelatihan</h2>
        <p>Peserta: <strong><?= e($peserta['nama_peserta']) ?></strong> â€” <?= e($peserta['nama_pelatihan']) ?></p>
        <form action="<?= url('pelatihan/penilaian/aksi/' . $peserta['id_peserta']) ?>" method="post">
            <?= csrf_field() ?>
            <div class="mb-3">
                <label for="nilai" class="form-label">Nilai (1-100): <span id="nilaiLabel"><?= e($peserta['nilai'] ?? 50) ?></span></label>
                <input type="range" class="form-range" id="nilai" name="nilai" min="1" max="100" value="<?= e($peserta['nilai'] ?? 50) ?>" oninput="document.getElementById('nilaiLabel').textContent=this.value">
            </div>
            <div class="mb-3">
                <label for="biaya_ro" class="form-label">Biaya Pelatihan:</label>
                <input type="text" id="biaya_ro" class="form-control" value="Rp <?= e(number_format((float) ($peserta['biaya'] ?? 0), 0, ',', '.')) ?>" readonly>
            </div>
            <div class="mb-3">
                <label for="honor_ro" class="form-label">Honor Pelatihan:</label>
                <input type="text" id="honor_ro" class="form-control" value="Rp <?= e(number_format((float) ($peserta['honor_pelatihan'] ?? 0), 0, ',', '.')) ?>" readonly>
            </div>
            <button type="submit" class="btn btn-primary">Simpan</button>
        </form>
        <?php if (!empty($pesan)): ?><p class="alert alert-info mt-3"><?= e($pesan) ?></p><?php endif; ?>
        <a href="<?= url('pelatihan/penilaian') ?>" class="btn btn-secondary mt-2">Kembali</a>
    </section>
</main>
