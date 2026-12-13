<section id="breadcrumbs" class="breadcrumbs">
    <div class="container">
        <div class="d-flex justify-content-between align-items-center">
            <h2>Tambah Data Gaji</h2>
            <nav aria-label="breadcrumb"><ol class="breadcrumb"><li><a href="<?= url('dashboard') ?>">Home</a></li><li>Gaji Karyawan</li><li aria-current="page">Tambah Data Gaji</li></ol></nav>
        </div>
    </div>
</section>

<main class="container mt-4">
    <section id="tambah-gaji" class="mt-4">
        <h1 class="text-center">Tambah Data Gaji Baru</h1>
        <div class="row justify-content-center">
            <div class="col-md-6">
                <form action="<?= url('gaji') ?>" method="post">
                    <?= csrf_field() ?>
                    <div class="mb-3">
                        <label for="id_karyawan">Pilih ID Karyawan:</label>
                        <select id="id_karyawan" name="id_karyawan" onchange="getSalary(this.value)" class="form-select" required>
                            <option value="">Pilih ID Karyawan</option>
                            <?php foreach ($karyawan as $k): ?>
                                <option value="<?= e($k['id_karyawan']) ?>"><?= e($k['id_karyawan']) ?> - <?= e($k['nama']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label for="bulan">Pilih Bulan:</label>
                        <select id="bulan" name="bulan" onchange="getPerformance()" class="form-select" required>
                            <?php foreach ($bulan_options as $num => $nama): ?>
                                <option value="<?= $num ?>"><?= e($nama) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label for="tahun">Tahun:</label>
                        <input type="number" id="tahun" name="tahun" value="<?= date('Y') ?>" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label for="gaji_pokok">Gaji Pokok:</label>
                        <input type="number" id="gaji_pokok" name="gaji_pokok" readonly class="form-control">
                    </div>
                    <div class="mb-3">
                        <label for="jumlah_absensi">Jumlah Absensi:</label>
                        <input type="number" id="jumlah_absensi" name="jumlah_absensi" class="form-control" required min="0">
                    </div>
                    <div class="mb-3">
                        <label for="tunjangan_kinerja">Tunjangan Kinerja (%):</label>
                        <input type="number" id="tunjangan_kinerja" name="tunjangan_kinerja" readonly class="form-control">
                    </div>
                    <div class="mb-3">
                        <label for="jumlah_honor">Honor Pelatihan:</label>
                        <input type="number" id="jumlah_honor" name="jumlah_honor" class="form-control" required min="0">
                    </div>
                    <div class="mb-3">
                        <button type="submit" name="tambah" class="btn btn-primary">Tambah Data Gaji</button>
                        <a href="<?= url('gaji') ?>" class="btn btn-secondary">Kembali</a>
                    </div>
                </form>
                <?php if (!empty($pesan)): ?><p class="mt-3 alert alert-info"><?= e($pesan) ?></p><?php endif; ?>
            </div>
        </div>
    </section>
</main>

<script>
function getSalary(idKaryawan) {
    var el = document.getElementById('gaji_pokok');
    if (!idKaryawan) { el.value = ''; return; }
    fetch('<?= url('api/karyawan') ?>/' + encodeURIComponent(idKaryawan) + '/gaji-harian')
        .then(r => r.json())
        .then(d => { el.value = d.gaji_harian || ''; });
}
function getPerformance() {
    var idKaryawan = document.getElementById('id_karyawan').value;
    var bulan = document.getElementById('bulan').value;
    var el = document.getElementById('tunjangan_kinerja');
    if (!idKaryawan || !bulan) { el.value = ''; return; }
    fetch('<?= url('api/kinerja') ?>?id_karyawan=' + encodeURIComponent(idKaryawan) + '&bulan=' + encodeURIComponent(bulan))
        .then(r => r.json())
        .then(d => { el.value = d.penilaian || ''; });
}
</script>
