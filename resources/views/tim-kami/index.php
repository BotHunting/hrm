<section id="breadcrumbs" class="breadcrumbs">
    <div class="container">
        <div class="d-flex justify-content-between align-items-center">
            <h2>Kelola Tim Kami</h2>
            <nav aria-label="breadcrumb"><ol class="breadcrumb"><li><a href="<?= url('dashboard') ?>">Home</a></li><li aria-current="page">Kelola Tim</li></ol></nav>
        </div>
    </div>
</section>

<div class="container action-bar d-flex flex-wrap gap-2 mb-3">
    <a href="<?= url('kelola-tim/tambah') ?>" class="btn btn-primary"><i class="bi bi-plus-lg me-1"></i>Tambah Tim</a>
    <a href="<?= url('about') ?>" target="_blank" rel="noopener" class="btn btn-outline-secondary"><i class="bi bi-box-arrow-up-right me-1"></i>Lihat di Web</a>
</div>

<main class="container mt-4 js-live-scope">
    <?php if (!empty($pesan)): ?><div class="alert alert-info"><?= e($pesan) ?></div><?php endif; ?>

    <div class="toolbar">
        <div class="search-box">
            <i class="bi bi-search"></i>
            <input type="search" class="form-control js-live-search" placeholder="Cari divisi, peran, deskripsi..." aria-label="Cari tim">
        </div>
    </div>
    <div class="js-live-empty empty-state d-none">
        <i class="bi bi-search"></i>
        <p>Tidak ada data yang cocok dengan pencarian.</p>
    </div>
    <div class="table-responsive">
        <table class="table table-hover align-middle">
            <thead>
                <tr>
                    <th style="width:70px;">Foto</th>
                    <th>Divisi</th>
                    <th>Peran Singkat</th>
                    <th>Deskripsi</th>
                    <th>Urutan</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($items)): ?>
                <tr><td colspan="7" class="text-center text-muted">Belum ada data tim. <a href="<?= url('kelola-tim/tambah') ?>">Tambah tim pertama</a>.</td></tr>
                <?php endif; ?>
                <?php foreach ($items as $a):
                    $thumb = !empty($a['foto']) ? url('assets/img/tim/' . basename($a['foto'])) : asset('img/team/team-' . (((int) $a['id_tim']) % 4 + 1) . '.jpg');
                ?>
                <tr>
                    <td><img src="<?= e($thumb) ?>" alt="" loading="lazy" onerror="this.onerror=null;this.src='<?= e(asset('img/team/team-1.jpg')) ?>'" style="width:56px;height:56px;object-fit:cover;object-position:top;border-radius:8px;"></td>
                    <td><strong><?= e($a['nama_divisi']) ?></strong></td>
                    <td><?= e($a['peran_singkat']) ?></td>
                    <td><small class="text-muted"><?= e(mb_strimwidth((string) $a['deskripsi'], 0, 80, 'â€¦')) ?></small></td>
                    <td><?= (int) $a['urutan'] ?></td>
                    <td>
                        <?php if ($a['status'] === 'published'): ?>
                            <span class="badge bg-success">Published</span>
                        <?php else: ?>
                            <span class="badge bg-secondary">Draft</span>
                        <?php endif; ?>
                    </td>
                    <td class="col-action text-nowrap">
                        <a href="<?= url('kelola-tim/edit/' . $a['id_tim']) ?>" class="btn btn-info btn-sm">Edit</a>
                        <a href="<?= url('kelola-tim/hapus/' . $a['id_tim']) ?>" class="btn btn-danger btn-sm" data-confirm-post="<?= url('kelola-tim/hapus/' . $a['id_tim']) ?>" data-confirm-title="Hapus Tim" data-confirm-message="Apakah Anda yakin ingin menghapus divisi <?= e($a['nama_divisi']) ?>?" data-confirm-ok="Ya, Hapus">Hapus</a>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</main>
