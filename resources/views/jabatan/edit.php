<section id="breadcrumbs" class="breadcrumbs">
    <div class="container">
        <div class="d-flex justify-content-between align-items-center">
            <h2>Edit Jabatan</h2>
            <nav aria-label="breadcrumb"><ol class="breadcrumb"><li><a href="<?= url('dashboard') ?>">Home</a></li><li>Besaran Gaji</li><li aria-current="page">Edit Jabatan</li></ol></nav>
        </div>
    </div>
</section>

<main class="container mt-4">
    <h1 class="text-center mb-4">Edit Jabatan</h1>
    <?php if (!$jabatan): ?>
        <div class="alert alert-danger">Data jabatan tidak ditemukan.</div>
    <?php else: ?>
    <section id="edit-jabatan" class="mx-auto" style="max-width: 500px;">
        <form action="<?= url('jabatan/update/' . $jabatan['id_jabatan']) ?>" method="post">
            <?= csrf_field() ?>
            <div class="mb-3">
                <label for="jabatan" class="form-label">Nama Jabatan:</label>
                <input type="text" class="form-control" id="jabatan" name="jabatan" value="<?= e($jabatan['jabatan']) ?>" required>
            </div>
            <div class="mb-3">
                <label for="upah" class="form-label">Upah:</label>
                <input type="number" class="form-control" id="upah" name="upah" value="<?= e($jabatan['upah']) ?>" required min="1" oninput="hitungGajiHarian(this.value)">
            </div>
            <div class="mb-3">
                <label for="gaji_harian" class="form-label">Gaji Harian:</label>
                <input type="number" class="form-control" id="gaji_harian" value="<?= e($jabatan['gaji_harian']) ?>" readonly>
            </div>
            <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
            <a href="<?= url('besaran-gaji') ?>" class="btn btn-secondary">Kembali</a>
        </form>
        <?php if (!empty($pesan)): ?><p class="text-danger mt-2"><?= e($pesan) ?></p><?php endif; ?>
    </section>
    <?php endif; ?>
</main>
<script>
function hitungGajiHarian(upah) {
    document.getElementById('gaji_harian').value = Math.round(upah / 26);
}
</script>
