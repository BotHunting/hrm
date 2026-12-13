<section id="breadcrumbs" class="breadcrumbs">
    <div class="container">
        <div class="d-flex justify-content-between align-items-center">
            <h2><?= e($title) ?></h2>
            <nav aria-label="breadcrumb"><ol class="breadcrumb"><li><a href="<?= url('dashboard') ?>">Home</a></li><li><a href="<?= url('kelola-tim') ?>">Kelola Tim</a></li><li aria-current="page"><?= e($title) ?></li></ol></nav>
        </div>
    </div>
</section>

<main class="container mt-4" style="max-width: 760px;">
    <?php if (!empty($error)): ?><div class="alert alert-danger"><?= e($error) ?></div><?php endif; ?>

    <form action="<?= url('kelola-tim') ?>" method="post" enctype="multipart/form-data">
        <?= csrf_field() ?>

        <div class="mb-3">
            <label for="nama_divisi" class="form-label">Nama Divisi *</label>
            <input type="text" class="form-control" id="nama_divisi" name="nama_divisi" required maxlength="150" value="<?= e($nama_divisi) ?>" placeholder="cth: Manajemen">
        </div>

        <div class="mb-3">
            <label for="peran_singkat" class="form-label">Peran Singkat *</label>
            <input type="text" class="form-control" id="peran_singkat" name="peran_singkat" required maxlength="180" value="<?= e($peran_singkat) ?>" placeholder="cth: Perencanaan & Strategi">
        </div>

        <div class="mb-3">
            <label for="deskripsi" class="form-label">Deskripsi *</label>
            <textarea class="form-control" id="deskripsi" name="deskripsi" rows="4" required maxlength="1000"><?= e($deskripsi) ?></textarea>
            <small class="text-muted">Deskripsi singkat peran divisi yang tampil di halaman Tentang.</small>
        </div>

        <div class="row">
            <div class="col-md-6 mb-3">
                <label for="urutan" class="form-label">Urutan Tampil</label>
                <input type="number" class="form-control" id="urutan" name="urutan" min="0" value="<?= e($urutan) ?>">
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
            <label for="foto" class="form-label">Foto</label>
            <input type="file" class="form-control" id="foto" name="foto" accept=".jpg,.jpeg,.png,.webp">
            <small class="text-muted">Maks 2 MB. Kosongkan untuk memakai gambar tim bawaan.</small>
            <?php if (!empty($item['foto'])): ?>
                <div class="mt-2">
                    <img src="<?= url('assets/img/tim/' . basename($item['foto'])) ?>" alt="" style="width:96px;height:96px;object-fit:cover;object-position:top;border-radius:8px;">
                    <div><small class="text-muted">Foto saat ini: <?= e($item['foto']) ?> (dipertahankan bila tidak upload baru)</small></div>
                </div>
            <?php endif; ?>
        </div>

        <button type="submit" class="btn btn-primary">Simpan</button>
        <a href="<?= url('kelola-tim') ?>" class="btn btn-secondary">Batal</a>
    </form>
</main>
