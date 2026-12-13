<section id="breadcrumbs" class="breadcrumbs">
    <div class="container">
        <div class="d-flex justify-content-between align-items-center">
            <h2>Kelola Testimoni</h2>
            <div class="d-flex align-items-center gap-2 flex-wrap">
                <a href="<?= url('kelola-testimoni/tambah') ?>" class="btn btn-primary btn-sm">+ Tambah Testimoni</a>
                <a href="<?= url('testimonials') ?>" target="_blank" rel="noopener" class="btn btn-outline-secondary btn-sm">Lihat di Web</a>
                <ol class="mb-0"><li><a href="<?= url('dashboard') ?>">Home</a></li><li>Kelola Testimoni</li></ol>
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
                    <th style="width:60px;">Foto</th>
                    <th>Nama</th>
                    <th>Jabatan / Perusahaan</th>
                    <th>Rating</th>
                    <th>Urutan</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($items)): ?>
                <tr><td colspan="7" class="text-center text-muted">Belum ada testimoni. <a href="<?= url('kelola-testimoni/tambah') ?>">Tambah testimoni pertama</a>.</td></tr>
                <?php endif; ?>
                <?php foreach ($items as $a):
                    $foto = !empty($a['foto']) ? url('assets/img/testimonials/' . basename($a['foto'])) : null;
                ?>
                <tr>
                    <td>
                        <?php if ($foto): ?>
                            <img src="<?= e($foto) ?>" alt="" style="width:40px;height:40px;object-fit:cover;border-radius:50%;">
                        <?php else: ?>
                            <div style="width:40px;height:40px;border-radius:50%;background:#ffcc00;color:#1e2a38;display:flex;align-items:center;justify-content:center;font-weight:700;"><?= e(strtoupper(substr($a['nama'], 0, 1))) ?></div>
                        <?php endif; ?>
                    </td>
                    <td><strong><?= e($a['nama']) ?></strong></td>
                    <td><?= e($a['jabatan']) ?><?= $a['perusahaan'] ? '<br><small class="text-muted">' . e($a['perusahaan']) . '</small>' : '' ?></td>
                    <td><?= str_repeat('★', (int) $a['rating']) . str_repeat('☆', 5 - (int) $a['rating']) ?></td>
                    <td><?= (int) $a['urutan'] ?></td>
                    <td>
                        <?php if ($a['status'] === 'published'): ?>
                            <span class="badge bg-success">Published</span>
                        <?php else: ?>
                            <span class="badge bg-secondary">Draft</span>
                        <?php endif; ?>
                    </td>
                    <td class="text-nowrap">
                        <a href="<?= url('kelola-testimoni/edit/' . $a['id_testimoni']) ?>" class="btn btn-info btn-sm">Edit</a>
                        <a href="<?= url('kelola-testimoni/hapus/' . $a['id_testimoni']) ?>" class="btn btn-danger btn-sm">Hapus</a>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</main>
