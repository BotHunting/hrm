<section id="breadcrumbs" class="breadcrumbs">
    <div class="container">
        <div class="d-flex justify-content-between align-items-center">
            <h2>Kelola Galery</h2>
            <nav aria-label="breadcrumb"><ol class="breadcrumb"><li><a href="<?= url('dashboard') ?>">Home</a></li><li aria-current="page">Kelola Galery</li></ol></nav>
        </div>
    </div>
</section>

<div class="container action-bar d-flex flex-wrap gap-2 mb-3">
    <a href="<?= url('kelola-galery/tambah') ?>" class="btn btn-primary"><i class="bi bi-plus-lg me-1"></i>Tambah Item</a>
    <a href="<?= url('portfolio') ?>" target="_blank" rel="noopener" class="btn btn-outline-secondary"><i class="bi bi-box-arrow-up-right me-1"></i>Lihat di Web</a>
</div>

<main class="container mt-4 js-live-scope">
    <?php if (!empty($pesan)): ?><div class="alert alert-info"><?= e($pesan) ?></div><?php endif; ?>

    <div class="toolbar">
        <div class="search-box">
            <i class="bi bi-search"></i>
            <input type="search" class="form-control js-live-search" placeholder="Cari judul, kategori, klien..." aria-label="Cari item galery">
        </div>
    </div>
    <div class="js-live-empty empty-state d-none">
        <i class="bi bi-search"></i>
        <p>Tidak ada item yang cocok dengan pencarian.</p>
    </div>
    <div class="table-responsive">
        <table class="table table-hover align-middle">
            <thead>
                <tr>
                    <th style="width:70px;">Gambar</th>
                    <th>Judul</th>
                    <th>Kategori</th>
                    <th>Klien</th>
                    <th>Urutan</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($items)): ?>
                <tr><td colspan="7" class="text-center text-muted">Belum ada item galery. <a href="<?= url('kelola-galery/tambah') ?>">Tambah item pertama</a>.</td></tr>
                <?php endif; ?>
                <?php foreach ($items as $a):
                    $thumb = !empty($a['gambar']) ? url('assets/img/portfolio/' . basename($a['gambar'])) : asset('img/portfolio/portfolio-1.jpg');
                    $fallback = asset('img/portfolio/portfolio-1.jpg');
                ?>
                <tr>
                    <td><img src="<?= e($thumb) ?>" alt="" loading="lazy" onerror="this.onerror=null;this.src='<?= e($fallback) ?>'" style="width:56px;height:40px;object-fit:cover;border-radius:4px;"></td>
                    <td>
                        <strong><?= e($a['judul']) ?></strong><br>
                        <small class="text-muted"><?= e($a['slug']) ?></small>
                    </td>
                    <td><?= e($a['kategori']) ?></td>
                    <td><?= e($a['klien'] ?? '-') ?></td>
                    <td><?= (int) $a['urutan'] ?></td>
                    <td>
                        <?php if ($a['status'] === 'published'): ?>
                            <span class="badge bg-success">Published</span>
                        <?php else: ?>
                            <span class="badge bg-secondary">Draft</span>
                        <?php endif; ?>
                    </td>
                    <td class="col-action text-nowrap">
                        <a href="<?= url('portfolio/details/' . urlencode($a['slug'])) ?>" target="_blank" rel="noopener" class="btn btn-outline-primary btn-sm">Lihat</a>
                        <a href="<?= url('kelola-galery/edit/' . $a['id_galery']) ?>" class="btn btn-info btn-sm">Edit</a>
                        <a href="<?= url('kelola-galery/hapus/' . $a['id_galery']) ?>" class="btn btn-danger btn-sm" data-confirm-post="<?= url('kelola-galery/hapus/' . $a['id_galery']) ?>" data-confirm-title="Hapus Item Galery" data-confirm-message="Apakah Anda yakin ingin menghapus <?= e($a['judul']) ?>?" data-confirm-ok="Ya, Hapus">Hapus</a>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</main>
