<section id="breadcrumbs" class="breadcrumbs">
    <div class="container">
        <div class="d-flex justify-content-between align-items-center">
            <h2>Tambah Pengguna</h2>
            <nav aria-label="breadcrumb"><ol class="breadcrumb"><li><a href="<?= url('dashboard') ?>">Home</a></li><li>Pengguna</li><li aria-current="page">Tambah Pengguna</li></ol></nav>
        </div>
    </div>
</section>

<main class="container mt-4">
    <h1 class="text-center mb-4">Tambah Pengguna</h1>
    <form action="<?= url('pengguna') ?>" method="post" class="row g-3">
        <?= csrf_field() ?>
        <div class="col-md-6">
            <label for="id_karyawan" class="form-label">ID Karyawan:</label>
            <select id="id_karyawan" name="id_karyawan" class="form-select" required>
                <?php foreach ($karyawan as $k): ?>
                    <option value="<?= e($k['id_karyawan']) ?>"><?= e($k['id_karyawan']) ?> â€” <?= e($k['nama']) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="col-md-6">
            <label for="nama_pengguna" class="form-label">Nama Pengguna:</label>
            <input type="text" id="nama_pengguna" name="nama_pengguna" class="form-control" required autocomplete="username">
        </div>
        <div class="col-md-6">
            <label for="password" class="form-label">Password:</label>
            <input type="password" id="password" name="password" class="form-control" required minlength="8" autocomplete="new-password">
        </div>
        <div class="col-md-6">
            <label for="jabatan" class="form-label">Jabatan:</label>
            <select id="jabatan" name="jabatan" class="form-select" required>
                <option value="karyawan">Karyawan</option>
                <option value="admin">Admin</option>
                <option value="ceo">CEO</option>
            </select>
        </div>
        <div class="col-12">
            <button type="submit" class="btn btn-primary">Tambah Pengguna</button>
            <a href="<?= url('pengguna') ?>" class="btn btn-secondary">Kembali</a>
        </div>
    </form>
    <?php if (!empty($pesan)): ?><p class="text-danger mt-3"><?= e($pesan) ?></p><?php endif; ?>
</main>
