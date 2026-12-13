<section id="breadcrumbs" class="breadcrumbs">
    <div class="container">
        <div class="d-flex justify-content-between align-items-center">
            <h2>Edit Pengguna</h2>
            <nav aria-label="breadcrumb"><ol class="breadcrumb"><li><a href="<?= url('dashboard') ?>">Home</a></li><li>Pengguna</li><li aria-current="page">Edit Pengguna</li></ol></nav>
        </div>
    </div>
</section>

<main class="container mt-4">
    <h1 class="text-center mb-4">Edit Pengguna</h1>
    <?php if (!$pengguna): ?>
        <div class="alert alert-danger">Pengguna tidak ditemukan.</div>
    <?php else: ?>
    <form action="<?= url('pengguna/update/' . $pengguna['id_karyawan']) ?>" method="post">
        <?= csrf_field() ?>
        <div class="mb-3">
            <label for="id_karyawan_ro" class="form-label">ID Karyawan:</label>
            <input type="text" id="id_karyawan_ro" value="<?= e($pengguna['id_karyawan']) ?>" class="form-control" readonly>
        </div>
        <div class="mb-3">
            <label for="nama_pengguna" class="form-label">Nama Pengguna:</label>
            <input type="text" id="nama_pengguna" name="nama_pengguna" value="<?= e($pengguna['nama_pengguna']) ?>" class="form-control" required autocomplete="username">
        </div>
        <div class="mb-3">
            <label for="password" class="form-label">Password:</label>
            <input type="password" id="password" name="password" class="form-control" required minlength="8" autocomplete="new-password">
        </div>
        <div class="mb-3">
            <label for="jabatan" class="form-label">Jabatan:</label>
            <select id="jabatan" name="jabatan" class="form-select" required>
                <?php foreach (['karyawan' => 'Karyawan', 'admin' => 'Admin', 'ceo' => 'CEO'] as $val => $label): ?>
                    <option value="<?= $val ?>" <?= $pengguna['jabatan'] === $val ? 'selected' : '' ?>><?= $label ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
        <a href="<?= url('pengguna') ?>" class="btn btn-secondary">Kembali</a>
    </form>
    <?php if (!empty($pesan)): ?><p class="text-danger mt-3"><?= e($pesan) ?></p><?php endif; ?>
    <?php endif; ?>
</main>
