<?php
$role = (string) ($role ?? ($_SESSION['jabatan'] ?? 'karyawan'));
$labelRole = ['admin' => 'Admin', 'ceo' => 'CEO', 'karyawan' => 'Karyawan'][$role] ?? ucfirst($role);
$kelasBadge = ['admin' => 'bg-danger', 'ceo' => 'bg-warning text-dark', 'karyawan' => 'bg-info text-dark'][$role] ?? 'bg-secondary';
$rp = static fn($n) => 'Rp ' . number_format((float) $n, 0, ',', '.');
?>
<section id="breadcrumbs" class="breadcrumbs">
    <div class="container">
        <div class="d-flex justify-content-between align-items-center">
            <h2>Profil</h2>
            <nav aria-label="breadcrumb"><ol class="breadcrumb"><li><a href="<?= url('dashboard') ?>">Home</a></li><li aria-current="page">Profil</li></ol></nav>
        </div>
    </div>
</section>

<main class="container mt-4">
    <section id="profil">
        <?php if (!empty($pesan)): ?>
            <div class="alert alert-info"><?= e($pesan) ?></div>
        <?php endif; ?>
        <?php if (!empty($error)): ?>
            <div class="alert alert-danger"><?= e($error) ?></div>
        <?php endif; ?>

        <?php if (!$karyawan): ?>
            <div class="alert alert-warning">Data karyawan tidak ditemukan untuk akun Anda.</div>
        <?php else: ?>
        <div class="row g-4">
            <!-- Kolom kiri: identitas & aksi -->
            <div class="col-lg-4">
                <div class="card h-100">
                    <div class="card-body text-center">
                        <img src="<?= url($foto) ?>" alt="Foto profil <?= e($karyawan['nama']) ?>"
                             class="rounded-circle border shadow-sm mb-3"
                             style="width:180px;height:180px;object-fit:cover;object-position:top;background:#f2f4f7;"
                             onerror="this.onerror=null;this.src='<?= url('assets/img/pp/pp.jpg') ?>';">
                        <h3 class="h5 mb-1"><?= e($karyawan['nama']) ?></h3>
                        <span class="badge <?= $kelasBadge ?> mb-2"><?= e($labelRole) ?></span>
                        <ul class="list-unstyled small text-muted mb-3">
                            <li><i class="bi bi-person-badge me-2"></i>ID: <?= e($karyawan['id_karyawan']) ?></li>
                            <li><i class="bi bi-briefcase me-2"></i><?= e($karyawan['jabatan']) ?></li>
                        </ul>
                        <div class="p-3 rounded mb-3" style="background:var(--hrm-brand-soft);">
                            <div class="small text-muted">Gaji Harian</div>
                            <div class="fw-bold fs-5"><?= $rp($karyawan['gaji_harian']) ?></div>
                            <div class="small text-muted">Upah / Bulan: <?= $rp($karyawan['upah']) ?></div>
                        </div>
                        <div class="d-grid gap-2">
                            <a href="<?= url('profil/edit') ?>" class="btn btn-primary"><i class="bi bi-pencil-square me-1"></i>Edit Profil</a>
                            <a href="#keamanan" class="btn btn-outline-primary"><i class="bi bi-key me-1"></i>Ubah Password</a>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Kolom kanan: info dikelompokkan -->
            <div class="col-lg-8">
                <div class="card mb-4">
                    <div class="card-body">
                        <h2 class="h6 text-uppercase text-muted mb-3"><i class="bi bi-person-lines-fill me-2"></i>Informasi Umum &amp; Kontak</h2>
                        <dl class="row mb-0">
                            <dt class="col-sm-4">Nama Lengkap</dt><dd class="col-sm-8"><?= e($karyawan['nama']) ?></dd>
                            <dt class="col-sm-4">Jenis Kelamin</dt><dd class="col-sm-8"><?= e($karyawan['jenis_kelamin']) ?></dd>
                            <dt class="col-sm-4">Tanggal Lahir</dt><dd class="col-sm-8"><?= e($karyawan['tanggal_lahir']) ?></dd>
                            <dt class="col-sm-4">Alamat</dt><dd class="col-sm-8"><?= nl2br(e($karyawan['alamat'])) ?></dd>
                            <dt class="col-sm-4">Telepon</dt><dd class="col-sm-8"><?= e($karyawan['telepon']) ?></dd>
                            <dt class="col-sm-4">Email</dt><dd class="col-sm-8"><?= e($karyawan['email']) ?></dd>
                            <dt class="col-sm-4">Status</dt><dd class="col-sm-8"><?= e($karyawan['status']) ?></dd>
                        </dl>
                    </div>
                </div>

                <div class="card mb-4">
                    <div class="card-body">
                        <h2 class="h6 text-uppercase text-muted mb-3"><i class="bi bi-briefcase me-2"></i>Informasi Kepegawaian &amp; Kompensasi</h2>
                        <dl class="row mb-0">
                            <dt class="col-sm-4">ID Karyawan</dt><dd class="col-sm-8"><?= e($karyawan['id_karyawan']) ?></dd>
                            <dt class="col-sm-4">Jabatan</dt><dd class="col-sm-8"><?= e($karyawan['jabatan']) ?></dd>
                            <dt class="col-sm-4">Gaji Harian</dt><dd class="col-sm-8 fw-semibold"><?= $rp($karyawan['gaji_harian']) ?></dd>
                            <dt class="col-sm-4">Upah / Bulan</dt><dd class="col-sm-8 fw-semibold"><?= $rp($karyawan['upah']) ?></dd>
                        </dl>
                        <?php if ($role === 'karyawan'): ?>
                            <p class="small text-muted mt-3 mb-0"><i class="bi bi-lock me-1"></i>Perubahan jabatan &amp; kompensasi hanya dapat dilakukan oleh Admin/CEO.</p>
                        <?php elseif ($role === 'admin'): ?>
                            <p class="small text-muted mt-3 mb-0"><i class="bi bi-lock me-1"></i>Perubahan nominal gaji hanya dapat dilakukan oleh CEO.</p>
                        <?php endif; ?>
                    </div>
                </div>

                <div class="card" id="keamanan">
                    <div class="card-body">
                        <h2 class="h6 text-uppercase text-muted mb-1"><i class="bi bi-shield-lock me-2"></i>Keamanan Akun — Ubah Password</h2>
                        <p class="small text-muted">Password baru minimal 8 karakter dan tidak boleh sama dengan password saat ini.</p>
                        <form action="<?= url('profil/password') ?>" method="post" class="row g-3" style="max-width: 640px;">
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
                </div>
            </div>
        </div>
        <?php endif; ?>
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
