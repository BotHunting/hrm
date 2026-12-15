<section id="breadcrumbs" class="breadcrumbs">
    <div class="container">
        <div class="d-flex justify-content-between align-items-center">
            <h2>Pengaturan Situs</h2>
            <nav aria-label="breadcrumb"><ol class="breadcrumb"><li><a href="<?= url('dashboard') ?>">Home</a></li><li aria-current="page">Pengaturan</li></ol></nav>
        </div>
    </div>
</section>

<main class="container mt-4">
    <section id="pengaturan-situs">
        <h2 class="mb-4">Identitas &amp; Konfigurasi</h2>
        <?php if (!empty($pengaturan_error)): ?><div class="alert alert-danger"><?= e($pengaturan_error) ?></div><?php endif; ?>
        <?php if (!empty($pesan)): ?><div class="alert alert-info"><?= e($pesan) ?></div><?php endif; ?>

        <?php $canEdit = !empty($canEdit); $ro = $canEdit ? '' : 'readonly'; ?>
        <?php if (!$canEdit): ?>
        <div class="alert alert-secondary py-2">
            <i class="bi bi-lock me-1"></i>Mode lihat saja — perubahan pengaturan (termasuk besaran tunjangan kinerja) hanya dapat dilakukan oleh <strong>CEO</strong>.
        </div>
        <?php endif; ?>

        <form action="<?= url('pengaturan') ?>" method="post">
            <?= csrf_field() ?>

            <div class="card mb-3">
                <div class="card-header"><i class="bi bi-building me-2"></i>Identitas Perusahaan</div>
                <div class="card-body row g-3">
                    <div class="col-md-6">
                        <label for="nama_perusahaan" class="form-label">Nama Perusahaan:</label>
                        <input type="text" id="nama_perusahaan" name="nama_perusahaan" class="form-control" maxlength="255" value="<?= e((string) old('nama_perusahaan', (string) ($row['nama_perusahaan'] ?? ''))) ?>" <?= $ro ?>>
                    </div>
                    <div class="col-md-6">
                        <label for="telepon" class="form-label">Telepon:</label>
                        <input type="text" id="telepon" name="telepon" class="form-control" maxlength="50" value="<?= e((string) old('telepon', (string) ($row['telepon'] ?? ''))) ?>" <?= $ro ?>>
                    </div>
                    <div class="col-md-6">
                        <label for="email" class="form-label">Email:</label>
                        <input type="email" id="email" name="email" class="form-control" maxlength="255" value="<?= e((string) old('email', (string) ($row['email'] ?? ''))) ?>" <?= $ro ?>>
                    </div>
                    <div class="col-md-6">
                        <label for="website" class="form-label">Website:</label>
                        <input type="url" id="website" name="website" class="form-control" maxlength="255" placeholder="https://..." value="<?= e((string) old('website', (string) ($row['website'] ?? ''))) ?>" <?= $ro ?>>
                    </div>
                    <div class="col-12">
                        <label for="alamat" class="form-label">Alamat:</label>
                        <textarea id="alamat" name="alamat" class="form-control" rows="2" <?= $ro ?>><?= e((string) old('alamat', (string) ($row['alamat'] ?? ''))) ?></textarea>
                    </div>
                    <div class="col-md-6">
                        <label for="logo" class="form-label">Path Logo:</label>
                        <input type="text" id="logo" name="logo" class="form-control" maxlength="255" placeholder="assets/img/Logo.jpeg" value="<?= e((string) old('logo', (string) ($row['logo'] ?? ''))) ?>" <?= $ro ?>>
                    </div>
                </div>
            </div>

            <div class="card mb-3">
                <div class="card-header"><i class="bi bi-cash-stack me-2"></i>Tunjangan Kinerja</div>
                <div class="card-body">
                    <div class="row g-3 align-items-end">
                        <div class="col-md-5">
                            <label for="besaran_tunjangan_kinerja" class="form-label">Besaran Tunjangan Kinerja (Rp/periode):</label>
                            <div class="input-group">
                                <span class="input-group-text">Rp</span>
                                <input type="text" id="besaran_tunjangan_kinerja" name="besaran_tunjangan_kinerja" class="form-control text-end" inputmode="numeric"
                                       value="<?= e((string) old('besaran_tunjangan_kinerja', number_format((int) ($row['besaran_tunjangan_kinerja'] ?? 0), 0, ',', '.'))) ?>"
                                       <?= $ro ?>>
                            </div>
                            <div class="form-text">
                                Nominal tunjangan = <strong>Presensi Absensi (%) × Besaran</strong>.
                                Digunakan sebagai nilai default di modul Kinerja — CEO dapat menimpa per penilaian.
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <?php if ($canEdit): ?>
            <button type="submit" class="btn btn-primary me-2"><i class="bi bi-check-lg me-1"></i>Simpan Pengaturan</button>
            <?php endif; ?>
            <a href="<?= url('dashboard') ?>" class="btn btn-secondary">Kembali</a>
        </form>
    </section>
</main>

<?php if ($canEdit): ?>
<script>
(function () {
    var inp = document.getElementById('besaran_tunjangan_kinerja');
    inp.addEventListener('input', function () {
        var digits = this.value.replace(/\D/g, '').slice(0, 10);
        this.value = digits === '' ? '' : parseInt(digits, 10).toLocaleString('id-ID');
    });
})();
</script>
<?php endif; ?>
