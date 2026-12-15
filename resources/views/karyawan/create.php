<?php
$role = (string) ($role ?? '');
$bolehGajiManual = $role === 'ceo';
?>
<section id="breadcrumbs" class="breadcrumbs">
    <div class="container">
        <div class="d-flex justify-content-between align-items-center">
            <h2>Tambah Karyawan</h2>
            <nav aria-label="breadcrumb"><ol class="breadcrumb"><li><a href="<?= url('dashboard') ?>">Home</a></li><li><a href="<?= url('karyawan') ?>">Karyawan</a></li><li aria-current="page">Tambah Karyawan</li></ol></nav>
        </div>
    </div>
</section>

<main class="container mt-4">
    <section id="tambah-karyawan">
        <h2 class="text-center mb-4">Tambah Karyawan</h2>
        <form action="<?= url('karyawan') ?>" method="post" enctype="multipart/form-data" class="form-card card">
            <?= csrf_field() ?>
            <div class="card-body">
                <?php if (!empty($pesan)): ?><div class="alert alert-danger"><?= e($pesan) ?></div><?php endif; ?>
                <div class="row g-4">
                    <div class="col-md-4">
                        <label for="fileInput" class="form-label">Foto Profil</label>
                        <img id="previewFoto" src="<?= url('assets/img/pp/pp.jpg') ?>" class="img-fluid rounded mb-3 border"
                             style="width:100%;max-width:220px;aspect-ratio:1/1;object-fit:cover;object-position:top;"
                             alt="Pratinjau foto profil">
                        <input type="file" id="fileInput" name="foto" class="form-control" accept="image/jpeg,image/png,image/webp" required onchange="previewImage(event)">
                        <div class="form-text">JPG, PNG, atau WebP — maks 1 MB.</div>
                    </div>
                    <div class="col-md-8">
                        <h2 class="h6 text-uppercase text-muted mb-3">Data Karyawan</h2>
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label for="nama" class="form-label">Nama Lengkap</label>
                                <input type="text" class="form-control" id="nama" name="nama" required autocomplete="off">
                            </div>
                            <div class="col-md-6">
                                <label for="jenis_kelamin" class="form-label">Jenis Kelamin</label>
                                <select class="form-select" id="jenis_kelamin" name="jenis_kelamin" required>
                                    <option value="Laki-laki">Laki-laki</option>
                                    <option value="Perempuan">Perempuan</option>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label for="tanggal_lahir" class="form-label">Tanggal Lahir</label>
                                <input type="date" class="form-control" id="tanggal_lahir" name="tanggal_lahir" required>
                            </div>
                            <div class="col-md-6">
                                <label for="status" class="form-label">Status</label>
                                <select class="form-select" id="status" name="status" required>
                                    <option value="Lajang">Lajang</option>
                                    <option value="Menikah">Menikah</option>
                                </select>
                            </div>
                            <div class="col-12">
                                <label for="alamat" class="form-label">Alamat</label>
                                <textarea class="form-control" id="alamat" name="alamat" rows="2" required></textarea>
                            </div>
                            <div class="col-md-6">
                                <label for="telepon" class="form-label">Telepon</label>
                                <input type="tel" class="form-control" id="telepon" name="telepon" required autocomplete="off">
                            </div>
                            <div class="col-md-6">
                                <label for="email" class="form-label">Email</label>
                                <input type="email" class="form-control" id="email" name="email" required autocomplete="off">
                            </div>
                            <div class="col-md-6">
                                <label for="jabatan" class="form-label">Jabatan</label>
                                <select class="form-select" id="jabatan" name="jabatan" required>
                                    <option value="">Pilih Jabatan</option>
                                    <?php foreach ($jabatan_options as $j): ?>
                                        <option value="<?= e($j) ?>"><?= e($j) ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <?php if ($bolehGajiManual): ?>
                            <div class="col-md-3">
                                <label for="upah" class="form-label">Upah / Bulan</label>
                                <input type="number" class="form-control" id="upah" name="upah" min="0" step="1">
                            </div>
                            <div class="col-md-3">
                                <label for="gaji_harian" class="form-label">Gaji Harian</label>
                                <input type="number" class="form-control" id="gaji_harian" name="gaji_harian" min="0" step="1">
                            </div>
                            <?php else: ?>
                            <div class="col-md-3">
                                <label for="prev-upah" class="form-label">Upah / Bulan</label>
                                <input type="text" class="form-control" id="prev-upah" value="-" readonly disabled>
                                <div class="form-text"><i class="bi bi-lock me-1"></i>Mengikuti master jabatan.</div>
                            </div>
                            <div class="col-md-3">
                                <label for="prev-gaji-harian" class="form-label">Gaji Harian</label>
                                <input type="text" class="form-control" id="prev-gaji-harian" value="-" readonly disabled>
                            </div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
                <div class="d-flex gap-2 mt-4">
                    <button type="submit" class="btn btn-primary"><i class="bi bi-check-lg me-1"></i>Tambah Karyawan</button>
                    <a href="<?= url('karyawan') ?>" class="btn btn-outline-secondary">Kembali</a>
                </div>
            </div>
        </form>
    </section>
</main>

<script>
function previewImage(event) {
    var file = event.target.files && event.target.files[0];
    if (!file) return;
    var reader = new FileReader();
    reader.onload = function () {
        document.getElementById('previewFoto').src = reader.result;
    };
    reader.readAsDataURL(file);
}

// AJAX lookup besaran gaji saat jabatan dipilih (admin: preview terkunci,
// ceo: mengisi default yang tetap bisa disesuaikan manual).
(function () {
    var sel = document.getElementById('jabatan');
    if (!sel) return;
    var prevGaji = document.getElementById('prev-gaji-harian');
    var prevUpah = document.getElementById('prev-upah');
    var inGaji = document.getElementById('gaji_harian');
    var inUpah = document.getElementById('upah');
    var apiUrl = '<?= url('api/gaji-by-jabatan') ?>';
    var fmt = function (n) { return 'Rp ' + Number(n).toLocaleString('id-ID'); };

    sel.addEventListener('change', function () {
        var jabatan = sel.value;
        if (!jabatan) return;
        fetch(apiUrl + '?jabatan=' + encodeURIComponent(jabatan), { headers: { 'Accept': 'application/json' } })
            .then(function (r) { return r.json(); })
            .then(function (d) {
                if (!d || !d.ok) return;
                if (prevGaji) prevGaji.value = d.gaji_harian_formatted;
                if (prevUpah) prevUpah.value = d.upah_formatted;
                if (inGaji) inGaji.value = d.gaji_harian;
                if (inUpah) inUpah.value = d.upah;
            })
            .catch(function () {});
    });
})();
</script>
