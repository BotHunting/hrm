<?php
$foto = $karyawan ? \App\Models\Karyawan::fotoUrl($karyawan) : 'assets/img/pp/pp.jpg';
$action = url(($formAction ?? 'karyawan/update/' . $karyawan['id_karyawan']));
$cancel = url($cancelUrl ?? 'karyawan');
?>
<section id="breadcrumbs" class="breadcrumbs">
    <div class="container">
        <div class="d-flex justify-content-between align-items-center">
            <h2>Edit Karyawan</h2>
            <nav aria-label="breadcrumb"><ol class="breadcrumb"><li><a href="<?= url('dashboard') ?>">Home</a></li><li>Karyawan</li><li aria-current="page">Edit Karyawan</li></ol></nav>
        </div>
    </div>
</section>

<main class="container mt-4">
    <section id="edit-karyawan">
        <?php if (!$karyawan): ?>
            <div class="alert alert-danger">Data karyawan tidak ditemukan.</div>
        <?php else: ?>
        <form action="<?= e($action) ?>" method="post" enctype="multipart/form-data">
            <?= csrf_field() ?>
            <div class="row">
                <div class="col-md-4">
                    <div class="gambar-karyawan">
                        <img id="previewFoto" src="<?= url($foto) ?>" class="img-fluid mb-3" alt="Foto profil">
                        <div class="mb-3">
                            <button type="button" class="btn btn-secondary" onclick="document.getElementById('fileInput').click()">Edit Foto</button>
                            <input type="file" id="fileInput" name="foto" style="display: none;" accept="image/jpeg,image/png" onchange="previewImage(event)">
                        </div>
                    </div>
                </div>
                <div class="col-md-8">
                    <div class="mb-3">
                        <label for="nama" class="form-label">Nama:</label>
                        <input type="text" id="nama" name="nama" value="<?= e($karyawan['nama']) ?>" class="form-control" required autocomplete="off">
                    </div>
                    <div class="mb-3">
                        <label for="jenis_kelamin" class="form-label">Jenis Kelamin:</label>
                        <select id="jenis_kelamin" name="jenis_kelamin" class="form-select" required>
                            <option value="Laki-laki" <?= $karyawan['jenis_kelamin'] === 'Laki-laki' ? 'selected' : '' ?>>Laki-laki</option>
                            <option value="Perempuan" <?= $karyawan['jenis_kelamin'] === 'Perempuan' ? 'selected' : '' ?>>Perempuan</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label for="tanggal_lahir" class="form-label">Tanggal Lahir:</label>
                        <input type="date" id="tanggal_lahir" name="tanggal_lahir" value="<?= e($karyawan['tanggal_lahir']) ?>" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label for="alamat" class="form-label">Alamat:</label>
                        <textarea id="alamat" name="alamat" class="form-control" required><?= e($karyawan['alamat']) ?></textarea>
                    </div>
                    <div class="mb-3">
                        <label for="telepon" class="form-label">Telepon:</label>
                        <input type="tel" id="telepon" name="telepon" value="<?= e($karyawan['telepon']) ?>" class="form-control" required autocomplete="off">
                    </div>
                    <div class="mb-3">
                        <label for="email" class="form-label">Email:</label>
                        <input type="email" id="email" name="email" value="<?= e($karyawan['email']) ?>" class="form-control" required autocomplete="off">
                    </div>
                    <div class="mb-3">
                        <label for="status" class="form-label">Status:</label>
                        <select id="status" name="status" class="form-select" required>
                            <?php foreach (['Lajang', 'Menikah'] as $s): ?>
                                <option value="<?= $s ?>" <?= $karyawan['status'] === $s ? 'selected' : '' ?>><?= $s ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label for="jabatan" class="form-label">Jabatan:</label>
                        <select id="jabatan" name="jabatan" class="form-select" onchange="fetchGaji(this.value)" required>
                            <?php foreach ($jabatan_options as $j): ?>
                                <option value="<?= e($j) ?>" <?= $karyawan['jabatan'] === $j ? 'selected' : '' ?>><?= e($j) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label for="upah" class="form-label">Upah:</label>
                        <input type="number" id="upah" name="upah" value="<?= e($karyawan['upah']) ?>" class="form-control" readonly>
                    </div>
                    <div class="mb-3">
                        <label for="gaji_harian" class="form-label">Gaji Harian:</label>
                        <input type="number" id="gaji_harian" name="gaji_harian" value="<?= e($karyawan['gaji_harian']) ?>" class="form-control" readonly>
                    </div>
                    <button type="submit" class="btn btn-primary">Simpan</button>
                    <a href="<?= $cancel ?>" class="btn btn-secondary">Kembali</a>
                </div>
            </div>
        </form>
        <?php if (!empty($pesan)): ?><p class="text-danger"><?= e($pesan) ?></p><?php endif; ?>
        <?php endif; ?>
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
function previewImage(event) {
    var reader = new FileReader();
    reader.onload = function() {
        document.getElementById('previewFoto').src = reader.result;
    };
    reader.readAsDataURL(event.target.files[0]);
}
</script>
