<section id="breadcrumbs" class="breadcrumbs">
    <div class="container">
        <div class="d-flex justify-content-between align-items-center">
            <h2>Kelola Blog</h2>
            <div class="d-flex align-items-center gap-2 flex-wrap">
                <a href="<?= url('kelola-blog/tambah') ?>" class="btn btn-primary btn-sm">+ Tambah Artikel</a>
                <a href="<?= url('blog') ?>" target="_blank" rel="noopener" class="btn btn-outline-secondary btn-sm">Lihat di Web</a>
                <ol class="mb-0"><li><a href="<?= url('dashboard') ?>">Home</a></li><li>Kelola Blog</li></ol>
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
                ?>
                <tr>
                    <td><img src="<?= e($thumb) ?>" alt="" style="width:56px;height:40px;object-fit:cover;border-radius:4px;"></td>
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
                    <td class="text-nowrap">
                        <a href="<?= url('blog/' . urlencode($a['slug'])) ?>" target="_blank" rel="noopener" class="btn btn-outline-primary btn-sm">Lihat</a>
                        <a href="<?= url('kelola-blog/edit/' . $a['id_blog']) ?>" class="btn btn-info btn-sm">Edit</a>
                        <a href="<?= url('kelola-blog/hapus/' . $a['id_blog']) ?>" class="btn btn-danger btn-sm">Hapus</a>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</main>
