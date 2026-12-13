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
    </section>
</main>
