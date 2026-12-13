<section id="breadcrumbs" class="breadcrumbs">
    <div class="container">
        <div class="d-flex justify-content-between align-items-center">
            <h2><?= e($title) ?></h2>
            <nav aria-label="breadcrumb"><ol class="breadcrumb"><li><a href="<?= url('dashboard') ?>">Home</a></li><li><a href="<?= url('kelola-galery') ?>">Kelola Galery</a></li><li aria-current="page"><?= e($title) ?></li></ol></nav>
        </div>
    </div>
</section>

<main class="container mt-4" style="max-width: 860px;">
    <?php if (!empty($error)): ?><div class="alert alert-danger"><?= e($error) ?></div><?php endif; ?>

    <form action="<?= url('kelola-galery') ?>" method="post" enctype="multipart/form-data">
        <?= csrf_field() ?>

        <div class="mb-3">
            <label for="judul" class="form-label">Judul *</label>
            <input type="text" class="form-control" id="judul" name="judul" required maxlength="255" value="<?= e($judul) ?>">
            <small class="text-muted">Slug dihasilkan otomatis dari judul.</small>
        </div>

        <div class="row">
            <div class="col-md-6 mb-3">
                <label for="kategori" class="form-label">Kategori *</label>
                <input type="text" class="form-control" id="kategori" name="kategori" required maxlength="100" list="kategori-list" value="<?= e($kategori) ?>">
                <datalist id="kategori-list">
                    <?php foreach ($kategoriList as $k): ?><option value="<?= e($k) ?>"><?php endforeach; ?>
                </datalist>
            </div>
            <div class="col-md-6 mb-3">
                <label for="tanggal_proyek" class="form-label">Tanggal Proyek</label>
                <input type="date" class="form-control" id="tanggal_proyek" name="tanggal_proyek" value="<?= e($tanggal_proyek) ?>">
            </div>
        </div>

        <div class="mb-3">
            <label for="klien" class="form-label">Klien</label>
            <input type="text" class="form-control" id="klien" name="klien" maxlength="150" value="<?= e($klien) ?>">
        </div>

        <div class="mb-3">
            <label for="deskripsi" class="form-label">Deskripsi *</label>
            <textarea class="form-control" id="deskripsi" name="deskripsi" rows="5" required><?= e($deskripsi) ?></textarea>
        </div>

        <div class="row">
            <div class="col-md-6 mb-3">
                <label for="urutan" class="form-label">Urutan Tampil</label>
                <input type="number" class="form-control" id="urutan" name="urutan" min="0" value="<?= e($urutan) ?>">
                <small class="text-muted">Angka kecil tampil lebih dulu.</small>
            </div>
            <div class="col-md-6 mb-3">
                <label for="status" class="form-label">Status</label>
                <select class="form-select" id="status" name="status">
                    <option value="published"<?= $status === 'published' ? ' selected' : '' ?>>Published</option>
                    <option value="draft"<?= $status === 'draft' ? ' selected' : '' ?>>Draft</option>
                </select>
            </div>
        </div>

        <div class="mb-4">
            <label for="gambar" class="form-label">Gambar *</label>
            <input type="file" class="form-control" id="gambar" name="gambar" accept=".jpg,.jpeg,.png,.webp" <?= empty($item) ? 'required' : '' ?>>
            <small class="text-muted">Maks 2 MB. Format: jpg, jpeg, png, webp.<?= !empty($item) ? ' Kosongkan untuk mempertahankan gambar lama.' : '' ?></small>
            <?php if (!empty($item['gambar'])): ?>
                <div class="mt-2">
                    <img src="<?= url('assets/img/portfolio/' . basename($item['gambar'])) ?>" alt="" style="max-height:100px;border-radius:6px;">
                    <div><small class="text-muted">Gambar saat ini: <?= e($item['gambar']) ?></small></div>
                </div>
            <?php endif; ?>
        </div>

        <button type="submit" class="btn btn-primary">Simpan</button>
        <a href="<?= url('kelola-galery') ?>" class="btn btn-secondary">Batal</a>
    </form>
</main>
