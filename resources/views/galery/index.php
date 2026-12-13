<section id="breadcrumbs" class="breadcrumbs">
    <div class="container">
        <div class="d-flex justify-content-between align-items-center">
            <h2>Kelola Galery</h2>
            <div class="d-flex align-items-center gap-2 flex-wrap">
                <a href="<?= url('kelola-galery/tambah') ?>" class="btn btn-primary btn-sm">+ Tambah Item</a>
                <a href="<?= url('portfolio') ?>" target="_blank" rel="noopener" class="btn btn-outline-secondary btn-sm">Lihat di Web</a>
                <ol class="mb-0"><li><a href="<?= url('dashboard') ?>">Home</a></li><li>Kelola Galery</li></ol>
            </div>
        </div>
    </div>
</section>

<main class="container mt-4">
    <?php if (!empty($pesan)): ?><div class="alert alert-info"><?= e($pesan) ?></div><?php endif; ?>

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
                ?>
                <tr>
                    <td><img src="<?= e($thumb) ?>" alt="" style="width:56px;height:40px;object-fit:cover;border-radius:4px;"></td>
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
                    <td class="text-nowrap">
                        <a href="<?= url('portfolio/details/' . urlencode($a['slug'])) ?>" target="_blank" rel="noopener" class="btn btn-outline-primary btn-sm">Lihat</a>
                        <a href="<?= url('kelola-galery/edit/' . $a['id_galery']) ?>" class="btn btn-info btn-sm">Edit</a>
                        <a href="<?= url('kelola-galery/hapus/' . $a['id_galery']) ?>" class="btn btn-danger btn-sm">Hapus</a>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</main>
