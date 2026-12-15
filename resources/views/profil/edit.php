<?php
$foto = $karyawan ? \App\Models\Karyawan::fotoUrl($karyawan) : 'assets/img/pp/pp.jpg';
$role = (string) ($role ?? 'karyawan');
$bolehJabatan = in_array($role, ['admin', 'ceo'], true);
$bolehGaji = $role === 'ceo';
$rp = static fn($n) => 'Rp ' . number_format((float) $n, 0, ',', '.');
$idGaji = $bolehGaji ? 'gaji_harian' : 'prev-gaji-harian';
$idUpah = $bolehGaji ? 'upah' : 'prev-upah';
?>
<section id="breadcrumbs" class="breadcrumbs">
    <div class="container">
        <div class="d-flex justify-content-between align-items-center">
            <h2>Edit Profil</h2>
            <nav aria-label="breadcrumb"><ol class="breadcrumb"><li><a href="<?= url('dashboard') ?>">Home</a></li><li><a href="<?= url('profil') ?>">Profil</a></li><li aria-current="page">Edit</li></ol></nav>
        </div>
    </div>
</section>

<main class="container mt-4">
    <section id="edit-profil">
        <?php if (!$karyawan): ?>
            <div class="alert alert-danger">Data karyawan tidak ditemukan.</div>
        <?php else: ?>
        <form action="<?= url('profil') ?>" method="post" enctype="multipart/form-data" class="form-card card">
            <?= csrf_field() ?>
            <div class="card-body">
                <?php if (!empty($pesan)): ?><div class="alert alert-danger"><?= e($pesan) ?></div><?php endif; ?>
                <?php if (!empty($error)): ?><div class="alert alert-danger"><?= e($error) ?></div><?php endif; ?>

                <div class="row g-4">
                    <div class="col-md-4">
                        <label for="fileInput" class="form-label">Foto Profil</label>
                        <img id="previewFoto" src="<?= url($foto) ?>" class="img-fluid rounded mb-3 border"
                             style="width:100%;max-width:220px;aspect-ratio:1/1;object-fit:cover;object-position:top;"
                             alt="Pratinjau foto profil">
                        <input type="file" id="fileInput" name="foto" class="form-control" accept="image/jpeg,image/png,image/webp" onchange="previewImage(event)">
                        <div class="form-text">JPG, PNG, atau WebP — maks 1 MB.</div>
                    </div>
                    <div class="col-md-8">
                        <h2 class="h6 text-uppercase text-muted mb-3">Informasi Umum</h2>
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label for="nama" class="form-label">Nama Lengkap</label>
                                <input type="text" id="nama" name="nama" value="<?= e($karyawan['nama']) ?>" class="form-control" required autocomplete="off">
                            </div>
                            <div class="col-md-6">
                                <label for="jenis_kelamin" class="form-label">Jenis Kelamin</label>
                                <select id="jenis_kelamin" name="jenis_kelamin" class="form-select" required>
                                    <option value="Laki-laki" <?= $karyawan['jenis_kelamin'] === 'Laki-laki' ? 'selected' : '' ?>>Laki-laki</option>
                                    <option value="Perempuan" <?= $karyawan['jenis_kelamin'] === 'Perempuan' ? 'selected' : '' ?>>Perempuan</option>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label for="tanggal_lahir" class="form-label">Tanggal Lahir</label>
                                <input type="date" id="tanggal_lahir" name="tanggal_lahir" value="<?= e($karyawan['tanggal_lahir']) ?>" class="form-control" required>
                            </div>
                            <div class="col-md-6">
                                <label for="status" class="form-label">Status</label>
                                <select id="status" name="status" class="form-select" required>
                                    <?php foreach (['Lajang', 'Menikah'] as $s): ?>
                                        <option value="<?= $s ?>" <?= $karyawan['status'] === $s ? 'selected' : '' ?>><?= $s ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="col-12">
                                <label for="alamat" class="form-label">Alamat</label>
                                <textarea id="alamat" name="alamat" class="form-control" rows="2" required><?= e($karyawan['alamat']) ?></textarea>
                            </div>
                            <div class="col-md-6">
                                <label for="telepon" class="form-label">Telepon</label>
                                <input type="tel" id="telepon" name="telepon" value="<?= e($karyawan['telepon']) ?>" class="form-control" required autocomplete="off">
                            </div>
                            <div class="col-md-6">
                                <label for="email" class="form-label">Email</label>
                                <input type="email" id="email" name="email" value="<?= e($karyawan['email']) ?>" class="form-control" required autocomplete="off">
                            </div>
                        </div>
                    </div>
                </div>

                <hr class="my-4">
                <h2 class="h6 text-uppercase text-muted mb-3">Informasi Kepegawaian &amp; Kompensasi</h2>
                <div class="row g-3">
                    <div class="col-md-4">
                        <label for="id_karyawan" class="form-label">ID Karyawan</label>
                        <input type="text" class="form-control" id="id_karyawan" value="<?= e($karyawan['id_karyawan']) ?>" readonly disabled>
                    </div>
                    <div class="col-md-4">
                        <label for="jabatan" class="form-label">Jabatan</label>
                        <?php if ($bolehJabatan): ?>
                            <select id="jabatan" name="jabatan" class="form-select" required>
                                <?php foreach ($jabatan_options as $j): ?>
                                    <option value="<?= e($j) ?>" <?= $karyawan['jabatan'] === $j ? 'selected' : '' ?>><?= e($j) ?></option>
                                <?php endforeach; ?>
                                <?php if (!in_array($karyawan['jabatan'], $jabatan_options, true) && $karyawan['jabatan'] !== ''): ?>
                                    <option value="<?= e($karyawan['jabatan']) ?>" selected><?= e($karyawan['jabatan']) ?> (saat ini)</option>
                                <?php endif; ?>
                            </select>
                        <?php else: ?>
                            <input type="text" class="form-control" value="<?= e($karyawan['jabatan']) ?>" readonly disabled>
                            <div class="form-text"><i class="bi bi-lock me-1"></i>Hanya dapat diubah oleh Admin/CEO.</div>
                        <?php endif; ?>
                    </div>
                    <div class="col-md-4">
                        <label for="<?= $idGaji ?>" class="form-label">Gaji Harian</label>
                        <?php if ($bolehGaji): ?>
                            <input type="number" id="gaji_harian" name="gaji_harian" value="<?= (int) $karyawan['gaji_harian'] ?>" class="form-control" min="0" step="1">
                        <?php else: ?>
                            <input type="text" class="form-control" id="prev-gaji-harian" value="<?= $rp($karyawan['gaji_harian']) ?>" readonly disabled>
                            <div class="form-text"><i class="bi bi-lock me-1"></i><?= $role === 'admin' ? 'Mengikuti master jabatan / hanya CEO yang dapat ubah nominal.' : 'Diatur oleh Admin/CEO.' ?></div>
                        <?php endif; ?>
                    </div>
                    <div class="col-md-4">
                        <label for="<?= $idUpah ?>" class="form-label">Upah / Bulan</label>
                        <?php if ($bolehGaji): ?>
                            <input type="number" id="upah" name="upah" value="<?= (int) $karyawan['upah'] ?>" class="form-control" min="0" step="1">
                        <?php else: ?>
                            <input type="text" class="form-control" id="prev-upah" value="<?= $rp($karyawan['upah']) ?>" readonly disabled>
                        <?php endif; ?>
                    </div>
                </div>

                <div class="d-flex gap-2 mt-4">
                    <button type="submit" class="btn btn-primary"><i class="bi bi-check-lg me-1"></i>Simpan Perubahan</button>
                    <a href="<?= url('profil') ?>" class="btn btn-outline-secondary">Batal</a>
                </div>
            </div>
        </form>
        <?php endif; ?>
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

<?php if ($bolehJabatan): ?>
// AJAX lookup besaran gaji saat jabatan berubah (admin & ceo).
(function () {
    var sel = document.getElementById('jabatan');
    if (!sel) return;
    var prevGaji = document.getElementById('prev-gaji-harian');
    var prevUpah = document.getElementById('prev-upah');
    var inGaji = document.getElementById('gaji_harian');
    var inUpah = document.getElementById('upah');
    var apiUrl = '<?= url('api/gaji-by-jabatan') ?>';

    sel.addEventListener('change', function () {
        var jabatan = sel.value;
        if (!jabatan) return;
        [prevGaji, prevUpah, inGaji, inUpah].forEach(function (el) {
            if (el) el.classList.add('opacity-50');
        });
        fetch(apiUrl + '?jabatan=' + encodeURIComponent(jabatan), { headers: { 'Accept': 'application/json' } })
            .then(function (r) { return r.json(); })
            .then(function (d) {
                if (!d || !d.ok) return;
                if (prevGaji) prevGaji.value = d.gaji_harian_formatted;
                if (prevUpah) prevUpah.value = d.upah_formatted;
                // CEO: isi default dari master, tetap bisa disesuaikan manual.
                if (inGaji) inGaji.value = d.gaji_harian;
                if (inUpah) inUpah.value = d.upah;
            })
            .catch(function () {})
            .finally(function () {
                [prevGaji, prevUpah, inGaji, inUpah].forEach(function (el) {
                    if (el) el.classList.remove('opacity-50');
                });
            });
    });
})();
<?php endif; ?>
</script>
