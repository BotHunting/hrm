<section id="breadcrumbs" class="breadcrumbs">
    <div class="container">
        <div class="d-flex justify-content-between align-items-center">
            <h2>Manajemen Karyawan</h2>
            <div class="d-flex align-items-center gap-2 flex-wrap">
                <a href="<?= url('karyawan/tambah') ?>" class="btn btn-primary btn-sm">+ Tambah Karyawan</a>
                <ol class="mb-0"><li><a href="<?= url('dashboard') ?>">Home</a></li><li>Karyawan</li></ol>
            </div>
        </div>
    </div>
</section>

<main id="main">
    <section id="team" class="team">
        <div class="text-center">
            <a href="<?= url('karyawan/tambah') ?>" class="btn btn-primary">Tambah Karyawan</a>
        </div>
        <?php if (!empty($pesan)): ?><div class="alert alert-info text-center"><?= e($pesan) ?></div><?php endif; ?>
        <div class="container">
            <div class="row">
                <?php foreach ($karyawan as $k):
                    $foto = \App\Models\Karyawan::fotoUrl($k);
                ?>
                    <div class="col-lg-6 mt-4">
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
                                    Upah: <?= e($k['upah']) ?><br>
                                    Gaji Harian: <?= e($k['gaji_harian']) ?>
                                </p>
                                <div class="social">
                                    <a href="<?= url('karyawan/edit/' . $k['id_karyawan']) ?>" class="btn btn-info btn-sm">Edit</a>
                                    <a href="<?= url('karyawan/hapus/' . $k['id_karyawan']) ?>" class="btn btn-danger btn-sm" onclick="return confirm('Apakah Anda yakin ingin menghapus karyawan ini?')">Hapus</a>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>
</main>
