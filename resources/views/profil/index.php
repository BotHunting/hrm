<section id="breadcrumbs" class="breadcrumbs">
    <div class="container">
        <div class="d-flex justify-content-between align-items-center">
            <h2>Profil</h2>
            <nav aria-label="breadcrumb"><ol class="breadcrumb"><li><a href="<?= url('dashboard') ?>">Home</a></li><li>Akun</li><li aria-current="page">Profil</li></ol></nav>
        </div>
    </div>
</section>

<main class="container mt-4">
    <section id="profil">
        <h1 class="text-center mb-4">Profil</h1>
        <?php if (!empty($pesan)): ?>
            <div class="alert alert-info text-center"><?= e($pesan) ?></div>
        <?php endif; ?>
        <?php if (!empty($error)): ?>
            <div class="alert alert-danger text-center"><?= e($error) ?></div>
        <?php endif; ?>
        <?php if ($karyawan): ?>
        <div class="card profile-card">
            <img src="<?= url($foto) ?>" class="card-img-top img-fluid mx-auto d-block" alt="Foto profil" style="max-width: 300px;">
            <div class="card-body">
                <h2 class="card-title">Data Karyawan</h2>
                <table class="table">
                    <tr><th>Field</th><th>Value</th></tr>
                    <tr><td>ID Karyawan</td><td><?= e($karyawan['id_karyawan']) ?></td></tr>
                    <tr><td>Nama</td><td><?= e($karyawan['nama']) ?></td></tr>
                    <tr><td>Jenis Kelamin</td><td><?= e($karyawan['jenis_kelamin']) ?></td></tr>
                    <tr><td>Tanggal Lahir</td><td><?= e($karyawan['tanggal_lahir']) ?></td></tr>
                    <tr><td>Alamat</td><td><?= e($karyawan['alamat']) ?></td></tr>
                    <tr><td>Telepon</td><td><?= e($karyawan['telepon']) ?></td></tr>
                    <tr><td>Email</td><td><?= e($karyawan['email']) ?></td></tr>
                    <tr><td>Status</td><td><?= e($karyawan['status']) ?></td></tr>
                    <tr><td>Jabatan</td><td><?= e($karyawan['jabatan']) ?></td></tr>
                    <tr><td>Gaji Harian</td><td>Rp <?= e(number_format((float) $karyawan['gaji_harian'], 0, ',', '.')) ?></td></tr>
                </table>
            </div>
        </div>
        <a href="<?= url('profil/edit') ?>" class="btn btn-primary mt-3">Edit Profil</a>
        <?php endif; ?>

        <section class="card profile-card mt-4">
            <div class="card-body">
                <h2 class="card-title"><i class="bi bi-shield-lock me-2"></i>Keamanan Akun — Ubah Password</h2>
                <p class="text-muted small">Password baru minimal 8 karakter dan tidak boleh sama dengan password saat ini.</p>
                <form action="<?= url('profil/password') ?>" method="post" class="row g-3" style="max-width: 560px;">
                    <?= csrf_field() ?>
                    <div class="col-md-4">
                        <label for="password_lama" class="form-label">Password Saat Ini</label>
                        <div class="input-group">
                            <input type="password" id="password_lama" name="password_lama" class="form-control" required autocomplete="current-password">
                            <button type="button" class="btn btn-outline-secondary pw-toggle" data-target="password_lama" aria-label="Tampilkan password"><i class="bi bi-eye"></i></button>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <label for="password_baru" class="form-label">Password Baru</label>
                        <div class="input-group">
                            <input type="password" id="password_baru" name="password_baru" class="form-control" required minlength="8" autocomplete="new-password">
                            <button type="button" class="btn btn-outline-secondary pw-toggle" data-target="password_baru" aria-label="Tampilkan password"><i class="bi bi-eye"></i></button>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <label for="konfirmasi_password" class="form-label">Konfirmasi Password Baru</label>
                        <div class="input-group">
                            <input type="password" id="konfirmasi_password" name="konfirmasi_password" class="form-control" required minlength="8" autocomplete="new-password">
                            <button type="button" class="btn btn-outline-secondary pw-toggle" data-target="konfirmasi_password" aria-label="Tampilkan password"><i class="bi bi-eye"></i></button>
                        </div>
                    </div>
                    <div class="col-12">
                        <button type="submit" class="btn btn-primary"><i class="bi bi-key me-1"></i>Ubah Password</button>
                    </div>
                </form>
            </div>
        </section>
    </section>
</main>

<script>
document.querySelectorAll('.pw-toggle').forEach(function (btn) {
    btn.addEventListener('click', function () {
        var input = document.getElementById(btn.getAttribute('data-target'));
        var icon = btn.querySelector('i');
        var show = input.type === 'password';
        input.type = show ? 'text' : 'password';
        icon.className = show ? 'bi bi-eye-slash' : 'bi bi-eye';
        btn.setAttribute('aria-label', show ? 'Sembunyikan password' : 'Tampilkan password');
    });
});
</script>
