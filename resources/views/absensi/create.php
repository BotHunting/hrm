<section id="breadcrumbs" class="breadcrumbs">
    <div class="container">
        <div class="d-flex justify-content-between align-items-center">
            <h2>Tambah Absensi</h2>
            <nav aria-label="breadcrumb"><ol class="breadcrumb"><li><a href="<?= url('dashboard') ?>">Home</a></li><li>Absensi</li><li aria-current="page">Tambah Absensi</li></ol></nav>
        </div>
    </div>
</section>

<main class="container mt-4">
    <section id="tambah-absensi" class="mt-4">
        <div class="row">
            <div class="col-md-6 offset-md-3">
                <h2>Tambah Data Absensi Baru</h2>
                <form action="<?= url('absensi') ?>" method="post">
                    <?= csrf_field() ?>
                    <div class="mb-3">
                        <label for="id_karyawan" class="form-label">ID Karyawan:</label>
                        <select id="id_karyawan" name="id_karyawan" class="form-select" required onchange="fetchNama()">
                            <?php foreach ($karyawan as $k): ?>
                                <option value="<?= e($k['id_karyawan']) ?>"><?= e($k['id_karyawan']) ?> - <?= e($k['nama']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label for="nama" class="form-label">Nama:</label>
                        <input type="text" id="nama" name="nama" class="form-control" readonly>
                    </div>
                    <div class="mb-3">
                        <label for="tanggal" class="form-label">Tanggal:</label>
                        <input type="date" id="tanggal" name="tanggal" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label for="jam_masuk" class="form-label">Jam Masuk:</label>
                        <input type="time" id="jam_masuk" name="jam_masuk" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label for="jam_keluar" class="form-label">Jam Keluar:</label>
                        <input type="time" id="jam_keluar" name="jam_keluar" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label for="keterangan" class="form-label">Keterangan:</label>
                        <select id="keterangan" name="keterangan" class="form-select" required>
                            <option value="Hadir">Hadir</option>
                            <option value="Izin">Izin</option>
                            <option value="Sakit">Sakit</option>
                        </select>
                    </div>
                    <button type="submit" class="btn btn-primary">Tambah Absensi</button>
                    <a href="<?= url('absensi/bolos') ?>" class="btn btn-secondary">Bolos</a>
                    <a href="<?= url('absensi') ?>" class="btn btn-secondary">Kembali</a>
                </form>
                <?php if (!empty($pesan)): ?><p class="text-danger mt-2"><?= e($pesan) ?></p><?php endif; ?>
            </div>
        </div>
    </section>
</main>

<script>
function fetchNama() {
    var idKaryawan = document.getElementById('id_karyawan').value;
    if (!idKaryawan) return;
    fetch('<?= url('api/karyawan') ?>/' + encodeURIComponent(idKaryawan) + '/nama')
        .then(r => r.json())
        .then(data => { document.getElementById('nama').value = data.nama || ''; });
}
</script>
