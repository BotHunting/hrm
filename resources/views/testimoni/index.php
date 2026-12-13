<section id="breadcrumbs" class="breadcrumbs">
    <div class="container">
        <div class="d-flex justify-content-between align-items-center">
            <h2>Kelola Testimoni</h2>
            <nav aria-label="breadcrumb"><ol class="breadcrumb"><li><a href="<?= url('dashboard') ?>">Home</a></li><li aria-current="page">Kelola Testimoni</li></ol></nav>
        </div>
    </div>
</section>

<div class="container action-bar d-flex flex-wrap gap-2 mb-3">
    <a href="<?= url('kelola-testimoni/tambah') ?>" class="btn btn-primary"><i class="bi bi-plus-lg me-1"></i>Tambah Testimoni</a>
    <a href="<?= url('testimonials') ?>" target="_blank" rel="noopener" class="btn btn-outline-secondary"><i class="bi bi-box-arrow-up-right me-1"></i>Lihat di Web</a>
</div>

<main class="container mt-4 js-live-scope">
    <?php if (!empty($pesan)): ?><div class="alert alert-info"><?= e($pesan) ?></div><?php endif; ?>

    <div class="toolbar">
        <div class="search-box">
            <i class="bi bi-search"></i>
            <input type="search" class="form-control js-live-search" placeholder="Cari nama, jabatan, perusahaan..." aria-label="Cari testimoni">
        </div>
    </div>
    <div class="js-live-empty empty-state d-none">
        <i class="bi bi-search"></i>
        <p>Tidak ada testimoni yang cocok dengan pencarian.</p>
    </div>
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
                    <td><?= str_repeat('â˜…', (int) $a['rating']) . str_repeat('â˜†', 5 - (int) $a['rating']) ?></td>
                    <td><?= (int) $a['urutan'] ?></td>
                    <td>
                        <?php if ($a['status'] === 'published'): ?>
                            <span class="badge bg-success">Published</span>
                        <?php else: ?>
                            <span class="badge bg-secondary">Draft</span>
                        <?php endif; ?>
                    </td>
                    <td class="col-action text-nowrap">
                        <a href="<?= url('kelola-testimoni/edit/' . $a['id_testimoni']) ?>" class="btn btn-info btn-sm">Edit</a>
                        <a href="<?= url('kelola-testimoni/hapus/' . $a['id_testimoni']) ?>" class="btn btn-danger btn-sm" data-confirm-post="<?= url('kelola-testimoni/hapus/' . $a['id_testimoni']) ?>" data-confirm-title="Hapus Testimoni" data-confirm-message="Apakah Anda yakin ingin menghapus testimoni <?= e($a['nama']) ?>?" data-confirm-ok="Ya, Hapus">Hapus</a>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</main>
