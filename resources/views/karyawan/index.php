<section id="breadcrumbs" class="breadcrumbs">
    <div class="container">
        <div class="d-flex justify-content-between align-items-center">
            <h2>Manajemen Karyawan</h2>
            <nav aria-label="breadcrumb"><ol class="breadcrumb"><li><a href="<?= url('dashboard') ?>">Home</a></li><li aria-current="page">Karyawan</li></ol></nav>
        </div>
    </div>
</section>

<div class="container action-bar d-flex flex-wrap gap-2 mb-3">
    <a href="<?= url('karyawan/tambah') ?>" class="btn btn-primary"><i class="bi bi-plus-lg me-1"></i>Tambah Karyawan</a>
</div>

<main id="main">
    <section id="team" class="team js-live-scope">
        <?php if (!empty($pesan)): ?><div class="alert alert-info text-center"><?= e($pesan) ?></div><?php endif; ?>
        <div class="container">
            <div class="toolbar">
                <div class="search-box">
                    <i class="bi bi-search"></i>
                    <input type="search" class="form-control js-live-search" placeholder="Cari nama, jabatan, ID karyawan..." aria-label="Cari karyawan">
                </div>
                <span class="text-muted small ms-auto d-none d-md-inline">Total: <?= count($karyawan) ?> karyawan</span>
            </div>
            <div class="js-live-empty empty-state d-none">
                <i class="bi bi-search"></i>
                <p>Tidak ada karyawan yang cocok dengan pencarian.</p>
            </div>
            <div class="row">
                <?php foreach ($karyawan as $k):
                    $foto = \App\Models\Karyawan::fotoUrl($k);
                ?>
                    <div class="col-lg-6 mt-4 js-live-card">
                        <div class="member d-flex align-items-start">
                            <div class="pic"><img src="<?= url($foto) ?>" class="img-fluid" alt="Foto <?= e($k['nama']) ?>"></div>
                            <div class="member-info">
                                <h4><?= e($k['nama']) ?></h4>
                                <span><?= e($k['jabatan']) ?></span>
                                <p>
                                    ID Karyawan: <?= e($k['id_karyawan']) ?><br>
                                    Jenis Kelamin: <?= e($k['jenis_kelamin']) ?><br>
                                    Tanggal Lahir: <?= e($k['tanggal_lahir']) ?><br>
                                    Alamat: <?= e($k['alamat']) ?><br>
                                    Telepon: <?= e($k['telepon']) ?><br>
                                    Email: <?= e($k['email']) ?><br>
                                    Status: <?= e($k['status']) ?><br>
                                    Upah: Rp <?= e(number_format((float) $k['upah'], 0, ',', '.')) ?><br>
                                    Gaji Harian: Rp <?= e(number_format((float) $k['gaji_harian'], 0, ',', '.')) ?>
                                </p>
                                <div class="social">
                                    <a href="<?= url('karyawan/edit/' . $k['id_karyawan']) ?>" class="btn btn-info btn-sm">Edit</a>
                                    <a href="<?= url('karyawan/hapus/' . $k['id_karyawan']) ?>" class="btn btn-danger btn-sm" data-confirm-post="<?= url('karyawan/hapus/' . $k['id_karyawan']) ?>" data-confirm-title="Hapus Karyawan" data-confirm-message="Apakah Anda yakin ingin menghapus karyawan <?= e($k['nama']) ?>? Tindakan ini tidak dapat dibatalkan." data-confirm-ok="Ya, Hapus">Hapus</a>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>
</main>
