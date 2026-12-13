<section id="breadcrumbs" class="breadcrumbs">
    <div class="container">
        <div class="d-flex justify-content-between align-items-center">
            <h2><?= e($title) ?></h2>
            <nav aria-label="breadcrumb"><ol class="breadcrumb"><li><a href="<?= url('dashboard') ?>">Home</a></li><li><a href="<?= url('kelola-testimoni') ?>">Kelola Testimoni</a></li><li aria-current="page"><?= e($title) ?></li></ol></nav>
        </div>
    </div>
</section>

<main class="container mt-4" style="max-width: 760px;">
    <?php if (!empty($error)): ?><div class="alert alert-danger"><?= e($error) ?></div><?php endif; ?>

    <form action="<?= url('kelola-testimoni') ?>" method="post" enctype="multipart/form-data">
        <?= csrf_field() ?>

        <div class="mb-3">
            <label for="nama" class="form-label">Nama *</label>
            <input type="text" class="form-control" id="nama" name="nama" required maxlength="150" value="<?= e($nama) ?>">
        </div>

        <div class="row">
            <div class="col-md-6 mb-3">
                <label for="jabatan" class="form-label">Jabatan *</label>
                <input type="text" class="form-control" id="jabatan" name="jabatan" required maxlength="150" value="<?= e($jabatan) ?>" placeholder="cth: Direktur Operasional">
            </div>
            <div class="col-md-6 mb-3">
                <label for="perusahaan" class="form-label">Perusahaan</label>
                <input type="text" class="form-control" id="perusahaan" name="perusahaan" maxlength="150" value="<?= e($perusahaan) ?>" placeholder="cth: PT Maju Jaya">
            </div>
        </div>

        <div class="mb-3">
            <label for="isi_testimoni" class="form-label">Isi Testimoni *</label>
            <textarea class="form-control" id="isi_testimoni" name="isi_testimoni" rows="5" required><?= e($isi_testimoni) ?></textarea>
        </div>

        <div class="row">
            <div class="col-md-4 mb-3">
                <label for="rating" class="form-label">Rating (1–5)</label>
                <select class="form-select" id="rating" name="rating">
                    <?php for ($r = 5; $r >= 1; $r--): ?>
                        <option value="<?= $r ?>"<?= (int) $rating === $r ? ' selected' : '' ?>><?= $r ?> ★</option>
                    <?php endfor; ?>
                </select>
            </div>
            <div class="col-md-4 mb-3">
                <label for="urutan" class="form-label">Urutan Tampil</label>
                <input type="number" class="form-control" id="urutan" name="urutan" min="0" value="<?= e($urutan) ?>">
            </div>
            <div class="col-md-4 mb-3">
                <label for="status" class="form-label">Status</label>
                <select class="form-select" id="status" name="status">
                    <option value="published"<?= $status === 'published' ? ' selected' : '' ?>>Published</option>
                    <option value="draft"<?= $status === 'draft' ? ' selected' : '' ?>>Draft</option>
                </select>
            </div>
        </div>

        <div class="mb-4">
            <label for="foto" class="form-label">Foto</label>
            <input type="file" class="form-control" id="foto" name="foto" accept=".jpg,.jpeg,.png,.webp">
            <small class="text-muted">Maks 2 MB. Kosongkan untuk memakai avatar inisial.</small>
            <?php if (!empty($item['foto'])): ?>
                <div class="mt-2">
                    <img src="<?= url('assets/img/testimonials/' . basename($item['foto'])) ?>" alt="" style="width:64px;height:64px;object-fit:cover;border-radius:50%;">
                    <div><small class="text-muted">Foto saat ini: <?= e($item['foto']) ?> (dipertahankan bila tidak upload baru)</small></div>
                </div>
            <?php endif; ?>
        </div>

        <button type="submit" class="btn btn-primary">Simpan</button>
        <a href="<?= url('kelola-testimoni') ?>" class="btn btn-secondary">Batal</a>
    </form>
</main>
