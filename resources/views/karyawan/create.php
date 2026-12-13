<section id="breadcrumbs" class="breadcrumbs">
    <div class="container">
        <div class="d-flex justify-content-between align-items-center">
            <h2>Tambah Karyawan</h2>
            <nav aria-label="breadcrumb"><ol class="breadcrumb"><li><a href="<?= url('dashboard') ?>">Home</a></li><li>Karyawan</li><li aria-current="page">Tambah Karyawan</li></ol></nav>
        </div>
    </div>
</section>

<main class="container mt-4">
    <section id="tambah-karyawan" class="mt-4">
        <h2 class="text-center">Tambah Karyawan</h2>
        <div class="row justify-content-center">
            <div class="col-md-6">
                <form action="<?= url('karyawan') ?>" method="post" enctype="multipart/form-data">
                    <?= csrf_field() ?>
                    <div class="mb-3">
                        <label for="nama" class="form-label">Nama:</label>
                        <input type="text" class="form-control" id="nama" name="nama" required autocomplete="off">
                    </div>
                    <div class="mb-3">
                        <label for="jenis_kelamin" class="form-label">Jenis Kelamin:</label>
                        <select class="form-select" id="jenis_kelamin" name="jenis_kelamin" required>
                            <option value="Laki-laki">Laki-laki</option>
                            <option value="Perempuan">Perempuan</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label for="tanggal_lahir" class="form-label">Tanggal Lahir:</label>
                        <input type="date" class="form-control" id="tanggal_lahir" name="tanggal_lahir" required>
                    </div>
                    <div class="mb-3">
                        <label for="alamat" class="form-label">Alamat:</label>
                        <textarea class="form-control" id="alamat" name="alamat" required></textarea>
                    </div>
                    <div class="mb-3">
                        <label for="telepon" class="form-label">Telepon:</label>
                        <input type="tel" class="form-control" id="telepon" name="telepon" required autocomplete="off">
                    </div>
                    <div class="mb-3">
                        <label for="email" class="form-label">Email:</label>
                        <input type="email" class="form-control" id="email" name="email" required autocomplete="off">
                    </div>
                    <div class="mb-3">
                        <label for="status" class="form-label">Status:</label>
                        <select class="form-select" id="status" name="status" required>
                            <option value="Lajang">Lajang</option>
                            <option value="Menikah">Menikah</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label for="jabatan" class="form-label">Jabatan:</label>
                        <select class="form-select" id="jabatan" name="jabatan" onchange="fetchGaji(this.value)" required>
                            <option value="">Pilih Jabatan</option>
                            <?php foreach ($jabatan_options as $j): ?>
                                <option value="<?= e($j) ?>"><?= e($j) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label for="upah" class="form-label">Upah:</label>
                        <input type="number" class="form-control" id="upah" name="upah" readonly>
                    </div>
                    <div class="mb-3">
                        <label for="gaji_harian" class="form-label">Gaji Harian:</label>
                        <input type="number" class="form-control" id="gaji_harian" name="gaji_harian" readonly>
                    </div>
                    <div class="mb-3">
                        <label for="foto" class="form-label">Foto:</label>
                        <input type="file" class="form-control" id="foto" name="foto" accept="image/jpeg,image/png" required>
                    </div>
                    <div class="mb-3 d-grid">
                        <button type="submit" class="btn btn-primary">Tambah Karyawan</button>
                    </div>
                    <div class="mb-3 d-grid">
                        <a href="<?= url('karyawan') ?>" class="btn btn-secondary">Kembali</a>
                    </div>
                </form>
                <?php if (!empty($pesan)): ?><p class="text-center text-danger"><?= e($pesan) ?></p><?php endif; ?>
            </div>
        </div>
    </section>
</main>

<script>
function fetchGaji(jabatan) {
    if (!jabatan) return;
    fetch('<?= url('api/gaji-by-jabatan') ?>?jabatan=' + encodeURIComponent(jabatan))
        .then(r => r.json())
        .then(data => {
            document.getElementById('upah').value = data.upah;
            document.getElementById('gaji_harian').value = data.gaji_harian;
        });
}
</script>
