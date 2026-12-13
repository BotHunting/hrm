<section id="breadcrumbs" class="breadcrumbs">
    <div class="container">
        <div class="d-flex justify-content-between align-items-center">
            <h2>Hapus Karyawan</h2>
            <nav aria-label="breadcrumb"><ol class="breadcrumb"><li><a href="<?= url('dashboard') ?>">Home</a></li><li>Karyawan</li><li aria-current="page">Hapus Karyawan</li></ol></nav>
        </div>
    </div>
</section>

<main class="container mt-4">
    <section id="hapus-karyawan">
        <h2 class="text-center">Apakah Anda yakin ingin menghapus karyawan berikut?</h2>
        <?php if (!$karyawan): ?>
            <div class="alert alert-danger">Data karyawan tidak ditemukan.</div>
        <?php else: ?>
        <div class="card mx-auto" style="max-width: 600px;">
            <div class="card-body">
                <p>Nama: <strong><?= e($karyawan['nama']) ?></strong></p>
                <p>Jenis Kelamin: <?= e($karyawan['jenis_kelamin']) ?></p>
                <p>Tanggal Lahir: <?= e($karyawan['tanggal_lahir']) ?></p>
                <p>Alamat: <?= e($karyawan['alamat']) ?></p>
                <p>Telepon: <?= e($karyawan['telepon']) ?></p>
                <p>Email: <?= e($karyawan['email']) ?></p>
                <p>Status: <?= e($karyawan['status']) ?></p>
                <p>Jabatan: <?= e($karyawan['jabatan']) ?></p>
                <form action="<?= url('karyawan/hapus/' . $karyawan['id_karyawan']) ?>" method="post" class="d-flex gap-2">
                    <?= csrf_field() ?>
                    <button type="submit" name="hapus" class="btn btn-danger">Ya, Hapus</button>
                    <a href="<?= url('karyawan') ?>" class="btn btn-secondary">Tidak</a>
                </form>
            </div>
        </div>
        <?php if (!empty($pesan)): ?><p class="text-center text-danger"><?= e($pesan) ?></p><?php endif; ?>
        <?php endif; ?>
    </section>
</main>
