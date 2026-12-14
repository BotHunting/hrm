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
            <div class="col-md-8">
                <form action="<?= url('gaji') ?>" method="post">
                    <?= csrf_field() ?>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="id_karyawan">Pilih ID Karyawan:</label>
                            <select id="id_karyawan" name="id_karyawan" class="form-select" required>
                                <option value="">Pilih ID Karyawan</option>
                                <?php foreach ($karyawan as $k): ?>
                                    <option value="<?= e($k['id_karyawan']) ?>"><?= e($k['id_karyawan']) ?> - <?= e($k['nama']) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-3 mb-3">
                            <label for="bulan">Pilih Bulan:</label>
                            <select id="bulan" name="bulan" class="form-select" required>
                                <?php foreach ($bulan_options as $num => $nama): ?>
                                    <option value="<?= $num ?>" <?= $num === (int) date('n') ? 'selected' : '' ?>><?= e($nama) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-3 mb-3">
                            <label for="tahun">Tahun:</label>
                            <input type="number" id="tahun" name="tahun" value="<?= date('Y') ?>" class="form-control" required>
                        </div>
                    </div>

                    <div id="panel-rekap" class="card mb-3 d-none">
                        <div class="card-body py-2">
                            <div class="d-flex align-items-center gap-2 mb-2">
                                <i class="bi bi-arrow-repeat" id="rekap-spinner"></i>
                                <strong>Rekap Otomatis</strong>
                                <span id="rekap-nama" class="text-muted"></span>
                            </div>
                            <div id="rekap-isi" class="row g-2 small"></div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="gaji_pokok">Gaji Pokok (Gaji Harian):</label>
                            <input type="number" id="gaji_pokok" name="gaji_pokok" step="0.01" min="0" class="form-control" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="jumlah_absensi">Jumlah Hari Hadir:</label>
                            <input type="number" id="jumlah_absensi" name="jumlah_absensi" class="form-control" required min="0">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="tunjangan_kinerja">Tunjangan Kinerja (%):</label>
                            <input type="number" id="tunjangan_kinerja" name="tunjangan_kinerja" step="0.01" min="0" class="form-control">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="jumlah_honor">Honor Pelatihan (Rp):</label>
                            <input type="number" id="jumlah_honor" name="jumlah_honor" step="0.01" min="0" class="form-control" required>
                        </div>
                    </div>

                    <div class="mb-3">
                        <button type="submit" name="tambah" class="btn btn-primary">Simpan Data Gaji</button>
                        <a href="<?= url('gaji') ?>" class="btn btn-secondary">Kembali</a>
                    </div>
                </form>
                <?php if (!empty($pesan)): ?><p class="mt-3 alert alert-info"><?= e($pesan) ?></p><?php endif; ?>
            </div>
        </div>
    </section>
</main>

<script>
(function () {
    var idKaryawan = document.getElementById('id_karyawan');
    var bulan = document.getElementById('bulan');
    var tahun = document.getElementById('tahun');
    var panel = document.getElementById('panel-rekap');
    var spinner = document.getElementById('rekap-spinner');
    var rekapNama = document.getElementById('rekap-nama');
    var rekapIsi = document.getElementById('rekap-isi');
    var fGajiPokok = document.getElementById('gaji_pokok');
    var fAbsensi = document.getElementById('jumlah_absensi');
    var fTunjangan = document.getElementById('tunjangan_kinerja');
    var fHonor = document.getElementById('jumlah_honor');
    var urlKalkulasi = '<?= url('gaji/kalkulasi') ?>';
    var lastRequest = 0;

    function rp(n) {
        return 'Rp ' + Number(n || 0).toLocaleString('id-ID');
    }

    function hitung() {
        var kid = idKaryawan.value, b = bulan.value, t = tahun.value;
        if (!kid || !b || !t) { panel.classList.add('d-none'); return; }
        var reqId = ++lastRequest;
        panel.classList.remove('d-none');
        spinner.classList.add('spin');
        rekapNama.textContent = '— menghitung...';
        rekapIsi.innerHTML = '';

        fetch(urlKalkulasi + '?id_karyawan=' + encodeURIComponent(kid) + '&bulan=' + encodeURIComponent(b) + '&tahun=' + encodeURIComponent(t))
            .then(function (r) { return r.json(); })
            .then(function (d) {
                if (reqId !== lastRequest) return; // respons request lama, abaikan
                spinner.classList.remove('spin');
                if (d.error) { rekapNama.textContent = d.error; return; }

                fGajiPokok.value = d.gaji_harian;
                fAbsensi.value = d.jumlah_absensi;
                fTunjangan.value = d.tunjangan_kinerja;
                fHonor.value = d.honor_pelatihan;

                var r = d.rekap_absensi || {};
                var chips = [
                    ['Hadir', r.hadir, 'success'],
                    ['Izin', r.izin, 'info'],
                    ['Sakit', r.sakit, 'warning'],
                    ['Alpha', r.alpha, 'danger'],
                    ['Lainnya', r.lainnya, 'secondary']
                ];
                var html = chips.map(function (c) {
                    return '<div class="col-6 col-md-4"><span class="badge bg-' + c[2] + '">' + c[0] + ': ' + (c[1] || 0) + ' hari</span></div>';
                }).join('');
                html += '<div class="col-6 col-md-4"><span class="badge bg-primary">Honor Pelatihan: ' + rp(d.honor_pelatihan) + ' (' + (d.honor_program || 0) + ' program)</span></div>';
                html += '<div class="col-6 col-md-4"><span class="badge bg-dark">Estimasi Total: ' + rp(d.estimasi.total_gaji) + '</span></div>';
                rekapIsi.innerHTML = html;
                rekapNama.textContent = '— ' + (d.nama || '') + ' (' + (d.jabatan || '-') + ')';
            })
            .catch(function () {
                if (reqId !== lastRequest) return;
                spinner.classList.remove('spin');
                rekapNama.textContent = '— gagal memuat kalkulasi';
            });
    }

    [idKaryawan, bulan, tahun].forEach(function (el) {
        el.addEventListener('change', hitung);
    });
    tahun.addEventListener('input', hitung);
})();
</script>
<style>
#rekap-spinner.spin { animation: hrm-spin .8s linear infinite; display: inline-block; }
@keyframes hrm-spin { to { transform: rotate(360deg); } }
</style>
