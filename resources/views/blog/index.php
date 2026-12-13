<section id="breadcrumbs" class="breadcrumbs">
    <div class="container">
        <div class="d-flex justify-content-between align-items-center">
            <h2>Kelola Blog</h2>
            <nav aria-label="breadcrumb"><ol class="breadcrumb"><li><a href="<?= url('dashboard') ?>">Home</a></li><li aria-current="page">Kelola Blog</li></ol></nav>
        </div>
    </div>
</section>

<div class="container action-bar d-flex flex-wrap gap-2 mb-3">
    <a href="<?= url('kelola-blog/tambah') ?>" class="btn btn-primary"><i class="bi bi-plus-lg me-1"></i>Tambah Artikel</a>
    <a href="<?= url('blog') ?>" target="_blank" rel="noopener" class="btn btn-outline-secondary"><i class="bi bi-box-arrow-up-right me-1"></i>Lihat di Web</a>
</div>

<main class="container mt-4 js-live-scope">
    <?php if (!empty($pesan)): ?><div class="alert alert-info"><?= e($pesan) ?></div><?php endif; ?>

    <div class="toolbar">
        <div class="search-box">
            <i class="bi bi-search"></i>
            <input type="search" class="form-control js-live-search" placeholder="Cari judul, kategori, penulis..." aria-label="Cari artikel">
        </div>
    </div>
    <div class="js-live-empty empty-state d-none">
        <i class="bi bi-search"></i>
        <p>Tidak ada artikel yang cocok dengan pencarian.</p>
    </div>
    <div class="table-responsive">
        <table class="table table-hover align-middle">
            <thead>
                <tr>
                    <th style="width:70px;">Gambar</th>
                    <th>Judul</th>
                    <th>Kategori</th>
                    <th>Penulis</th>
                    <th>Status</th>
                    <th>Tanggal</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($artikel)): ?>
                <tr><td colspan="7" class="text-center text-muted">Belum ada artikel. <a href="<?= url('kelola-blog/tambah') ?>">Tambah artikel pertama</a>.</td></tr>
                <?php endif; ?>
                <?php foreach ($artikel as $a):
                    $thumb = !empty($a['gambar']) ? url('assets/img/blog/' . basename($a['gambar'])) : asset('img/blog/blog-1.jpg');
                    $fallback = asset('img/blog/blog-1.jpg');
                ?>
                <tr>
                    <td><img src="<?= e($thumb) ?>" alt="" loading="lazy" onerror="this.onerror=null;this.src='<?= e($fallback) ?>'" style="width:56px;height:40px;object-fit:cover;border-radius:4px;"></td>
                    <td>
                        <strong><?= e($a['judul']) ?></strong><br>
                        <small class="text-muted"><?= e($a['slug']) ?></small>
                    </td>
                    <td><?= e($a['kategori']) ?></td>
                    <td><?= e($a['penulis']) ?></td>
                    <td>
                        <?php if ($a['status'] === 'published'): ?>
                            <span class="badge bg-success">Published</span>
                        <?php else: ?>
                            <span class="badge bg-secondary">Draft</span>
                        <?php endif; ?>
                    </td>
                    <td><?= e(date('d M Y', strtotime($a['created_at']))) ?></td>
                    <td class="col-action text-nowrap">
                        <a href="<?= url('blog/' . urlencode($a['slug'])) ?>" target="_blank" rel="noopener" class="btn btn-outline-primary btn-sm">Lihat</a>
                        <a href="<?= url('kelola-blog/edit/' . $a['id_blog']) ?>" class="btn btn-info btn-sm">Edit</a>
                        <a href="<?= url('kelola-blog/hapus/' . $a['id_blog']) ?>" class="btn btn-danger btn-sm" data-confirm-post="<?= url('kelola-blog/hapus/' . $a['id_blog']) ?>" data-confirm-title="Hapus Artikel" data-confirm-message="Apakah Anda yakin ingin menghapus artikel <?= e($a['judul']) ?>?" data-confirm-ok="Ya, Hapus">Hapus</a>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</main>
