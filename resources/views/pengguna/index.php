<section id="breadcrumbs" class="breadcrumbs">
    <div class="container">
        <div class="d-flex justify-content-between align-items-center">
            <h2>Manajemen Pengguna</h2>
            <div class="d-flex align-items-center gap-2 flex-wrap">
                <a href="<?= url('pengguna/tambah') ?>" class="btn btn-primary btn-sm">+ Tambah Pengguna</a>
                <ol class="mb-0"><li><a href="<?= url('dashboard') ?>">Home</a></li><li>Pengguna</li></ol>
            </div>
        </div>
    </div>
</section>

<main class="container mt-4">
    <h1 class="text-center mb-4">Manajemen Pengguna</h1>
    <div class="mb-4">
        <a href="<?= url('pengguna/tambah') ?>" class="btn btn-primary">Tambah Pengguna</a>
    </div>
    <?php if (!empty($pesan)): ?><div class="alert alert-info"><?= e($pesan) ?></div><?php endif; ?>
    <h2>Daftar Pengguna</h2>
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
                    <td>
                        <a href="<?= url('pengguna/edit/' . $p['id_karyawan']) ?>" class="btn btn-primary btn-sm">Edit</a>
                        <a href="<?= url('pengguna/hapus/' . $p['id_karyawan']) ?>" class="btn btn-danger btn-sm" onclick="return confirm('Hapus pengguna ini?')">Hapus</a>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</main>
