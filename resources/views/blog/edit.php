<section id="breadcrumbs" class="breadcrumbs">
    <div class="container">
        <div class="d-flex justify-content-between align-items-center">
            <h2>Edit Artikel</h2>
            <nav aria-label="breadcrumb"><ol class="breadcrumb"><li><a href="<?= url('dashboard') ?>">Home</a></li><li><a href="<?= url('kelola-blog') ?>">Kelola Blog</a></li><li aria-current="page">Edit</li></ol></nav>
        </div>
    </div>
</section>

<main class="container mt-4" style="max-width: 860px;">
    <?php if (!empty($error)): ?><div class="alert alert-danger"><?= e($error) ?></div><?php endif; ?>

    <form action="<?= url('kelola-blog/update/' . $artikel['id_blog']) ?>" method="post" enctype="multipart/form-data">
        <?= csrf_field() ?>

        <div class="mb-3">
            <label for="judul" class="form-label">Judul Artikel *</label>
            <input type="text" class="form-control" id="judul" name="judul" required maxlength="255" value="<?= e($judul) ?>">
            <small class="text-muted">Slug: <code><?= e($artikel['slug']) ?></code> â€” berubah otomatis bila judul diubah.</small>
        </div>

        <div class="row">
            <div class="col-md-6 mb-3">
                <label for="kategori" class="form-label">Kategori *</label>
                <select class="form-select" id="kategori" name="kategori" required>
                    <option value="">â€” Pilih Kategori â€”</option>
                    <?php foreach ($kategoriList as $k): ?>
                        <option value="<?= e($k) ?>"<?= $kategori === $k ? ' selected' : '' ?>><?= e($k) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-6 mb-3">
                <label for="status" class="form-label">Status</label>
                <select class="form-select" id="status" name="status">
                    <option value="published"<?= $status === 'published' ? ' selected' : '' ?>>Published</option>
                    <option value="draft"<?= $status === 'draft' ? ' selected' : '' ?>>Draft</option>
                </select>
            </div>
        </div>

        <div class="mb-3">
            <label for="ringkasan" class="form-label">Ringkasan *</label>
            <textarea class="form-control" id="ringkasan" name="ringkasan" rows="3" required maxlength="1000"><?= e($ringkasan) ?></textarea>
        </div>

        <div class="mb-3">
            <label for="konten" class="form-label">Konten Artikel *</label>
            <textarea class="form-control" id="konten" name="konten" rows="12" required><?= e($konten) ?></textarea>
        </div>

        <div class="row">
            <div class="col-md-6 mb-3">
                <label for="penulis" class="form-label">Penulis *</label>
                <input type="text" class="form-control" id="penulis" name="penulis" required maxlength="100" value="<?= e($penulis) ?>">
            </div>
            <div class="col-md-6 mb-3">
                <label for="tags" class="form-label">Tags</label>
                <input type="text" class="form-control" id="tags" name="tags" maxlength="255" value="<?= e($tags) ?>" placeholder="cth: HRM, Perusahaan, Pengumuman">
            </div>
        </div>

        <div class="mb-4">
            <label for="gambar" class="form-label">Gambar Artikel (thumbnail)</label>
            <input type="file" class="form-control" id="gambar" name="gambar" accept=".jpg,.jpeg,.png,.webp">
            <small class="text-muted">Maks 2 MB. Kosongkan untuk mempertahankan gambar lama.</small>
            <?php if (!empty($artikel['gambar'])): ?>
                <div class="mt-2">
                    <img src="<?= url('assets/img/blog/' . basename($artikel['gambar'])) ?>" alt="" style="max-height:80px;border-radius:6px;">
                    <div><small class="text-muted">Gambar saat ini: <?= e($artikel['gambar']) ?></small></div>
                </div>
            <?php endif; ?>
        </div>

        <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
        <a href="<?= url('kelola-blog') ?>" class="btn btn-secondary">Batal</a>
    </form>
</main>
