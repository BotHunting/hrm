<section id="breadcrumbs" class="breadcrumbs">
    <div class="container">
        <div class="d-flex justify-content-between align-items-center">
            <h2>Manajemen Pengguna</h2>
            <nav aria-label="breadcrumb"><ol class="breadcrumb"><li><a href="<?= url('dashboard') ?>">Home</a></li><li aria-current="page">Pengguna</li></ol></nav>
        </div>
    </div>
</section>

<div class="container action-bar d-flex flex-wrap gap-2 mb-3">
    <a href="<?= url('pengguna/tambah') ?>" class="btn btn-primary"><i class="bi bi-plus-lg me-1"></i>Tambah Pengguna</a>
</div>

<main class="container mt-4">
    <?php if (!empty($pesan)): ?><div class="alert alert-info"><?= e($pesan) ?></div><?php endif; ?>
    <h2>Daftar Pengguna</h2>
    <div class="js-live-scope">
    <div class="toolbar">
        <div class="search-box">
            <i class="bi bi-search"></i>
            <input type="search" class="form-control js-live-search" placeholder="Cari nama pengguna, ID karyawan, jabatan..." aria-label="Cari pengguna">
        </div>
    </div>
    <div class="js-live-empty empty-state d-none">
        <i class="bi bi-search"></i>
        <p>Tidak ada data yang cocok dengan pencarian.</p>
    </div>
    <div class="table-responsive">
        <table class="table">
            <thead>
                <tr>
                    <th>ID Karyawan</th>
                    <th>Nama Pengguna</th>
                    <th>Jabatan</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($pengguna as $p): ?>
                <tr>
                    <td><?= e($p['id_karyawan']) ?></td>
                    <td><?= e($p['nama_pengguna']) ?></td>
                    <td><?= e($p['jabatan']) ?></td>
                    <td class="col-action"><a href="<?= url('pengguna/edit/' . $p['id_karyawan']) ?>" class="btn btn-primary btn-sm">Edit</a>
                        <a href="<?= url('pengguna/hapus/' . $p['id_karyawan']) ?>" class="btn btn-danger btn-sm" data-confirm-post="<?= url('pengguna/hapus/' . $p['id_karyawan']) ?>" data-confirm-title="Hapus Pengguna" data-confirm-message="Apakah Anda yakin ingin menghapus pengguna <?= e($p['nama_pengguna']) ?>?" data-confirm-ok="Ya, Hapus">Hapus</a>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    </div>
</main>
