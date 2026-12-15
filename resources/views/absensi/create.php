<section id="breadcrumbs" class="breadcrumbs">
    <div class="container">
        <div class="d-flex justify-content-between align-items-center">
            <h2>Tambah Absensi</h2>
            <nav aria-label="breadcrumb"><ol class="breadcrumb"><li><a href="<?= url('dashboard') ?>">Home</a></li><li><a href="<?= url('absensi') ?>">Absensi</a></li><li aria-current="page">Tambah Absensi</li></ol></nav>
        </div>
    </div>
</section>

<main class="container mt-4">
    <section id="tambah-absensi" class="mt-4">
        <div class="row">
            <div class="col-md-6 offset-md-3">
                <div class="card form-card">
                    <div class="card-body">
                        <h2 class="h5 mb-3">Tambah Data Absensi Baru</h2>
                        <form action="<?= url('absensi') ?>" method="post">
                            <?= csrf_field() ?>
                            <div class="mb-3">
                                <label for="id_karyawan" class="form-label">Karyawan</label>
                                <select id="id_karyawan" name="id_karyawan" class="form-select" required onchange="fetchNama()">
                                    <option value="">Pilih Karyawan</option>
                                    <?php $oldKaryawan = (string) old('id_karyawan', ''); ?>
                                    <?php foreach ($karyawan as $k): ?>
                                        <option value="<?= e($k['id_karyawan']) ?>" <?= $oldKaryawan === (string) $k['id_karyawan'] ? 'selected' : '' ?>><?= e($k['nama']) ?> — <?= e($k['id_karyawan']) ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="mb-3">
                                <label for="nama" class="form-label">Nama</label>
                                <input type="text" id="nama" name="nama" class="form-control" readonly>
                            </div>
                            <div class="mb-3">
                                <label for="tanggal" class="form-label">Tanggal</label>
                                <input type="date" id="tanggal" name="tanggal" class="form-control" required value="<?= e((string) old('tanggal', '')) ?>">
                            </div>
                            <div class="mb-3">
                                <label for="keterangan" class="form-label">Keterangan</label>
                                <select id="keterangan" name="keterangan" class="form-select" required>
                                    <?php $oldKet = (string) old('keterangan', 'Hadir'); ?>
                                    <?php foreach (['Hadir', 'Izin', 'Sakit', 'Alpha'] as $opt): ?>
                                        <option value="<?= $opt ?>" <?= $oldKet === $opt ? 'selected' : '' ?>><?= $opt ?></option>
                                    <?php endforeach; ?>
                                </select>
                                <div class="form-text" id="jamHint">Jam masuk/keluar hanya diperlukan untuk status Hadir.</div>
                            </div>
                            <div class="row g-3 mb-3" id="jamGroup">
                                <div class="col-6">
                                    <label for="jam_masuk" class="form-label">Jam Masuk</label>
                                    <input type="time" id="jam_masuk" name="jam_masuk" class="form-control" value="<?= e((string) old('jam_masuk', '')) ?>">
                                </div>
                                <div class="col-6">
                                    <label for="jam_keluar" class="form-label">Jam Keluar</label>
                                    <input type="time" id="jam_keluar" name="jam_keluar" class="form-control" value="<?= e((string) old('jam_keluar', '')) ?>">
                                </div>
                            </div>
                            <div class="d-flex gap-2">
                                <button type="submit" class="btn btn-primary"><i class="bi bi-check-lg me-1"></i>Simpan Absensi</button>
                                <a href="<?= url('absensi') ?>" class="btn btn-outline-secondary">Kembali</a>
                            </div>
                        </form>
                        <?php if (!empty($pesan)): ?><div class="alert alert-danger mt-3 mb-0"><?= e($pesan) ?></div><?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </section>
</main>

<script>
function fetchNama() {
    var idKaryawan = document.getElementById('id_karyawan').value;
    var nama = document.getElementById('nama');
    if (!idKaryawan) { nama.value = ''; return; }
    fetch('<?= url('api/karyawan') ?>/' + encodeURIComponent(idKaryawan) + '/nama')
        .then(function (r) { return r.json(); })
        .then(function (data) { nama.value = data.nama || ''; });
}

(function () {
    var ket = document.getElementById('keterangan');
    var jamGroup = document.getElementById('jamGroup');
    var jm = document.getElementById('jam_masuk');
    var jk = document.getElementById('jam_keluar');
    var hint = document.getElementById('jamHint');
    function toggleJam() {
        var hadir = ket.value === 'Hadir';
        jamGroup.style.opacity = hadir ? '1' : '.55';
        jm.required = hadir;
        jk.required = hadir;
        hint.textContent = hadir
            ? 'Jam masuk/keluar wajib diisi untuk status Hadir.'
            : 'Status ' + ket.value + ' tidak mencatat jam — disimpan sebagai 00:00.';
    }
    ket.addEventListener('change', toggleJam);
    toggleJam();
    fetchNama();
})();
</script>
