<section id="breadcrumbs" class="breadcrumbs">
    <div class="container">
        <div class="d-flex justify-content-between align-items-center">
            <h2>Tambah Penilaian Kinerja</h2>
            <nav aria-label="breadcrumb"><ol class="breadcrumb"><li><a href="<?= url('dashboard') ?>">Home</a></li><li>Kinerja</li><li aria-current="page">Tambah Penilaian Kinerja</li></ol></nav>
        </div>
    </div>
</section>

<main class="container mt-4">
    <section id="tambah-penilaian">
        <h2 class="mb-4">Tambah Penilaian Kinerja Baru</h2>
        <form action="<?= url('kinerja') ?>" method="post">
            <?= csrf_field() ?>
            <div class="mb-3">
                <label for="id_karyawan" class="form-label">ID Karyawan:</label>
                <select id="id_karyawan" name="id_karyawan" class="form-select" required>
                    <?php foreach ($karyawan as $k): ?>
                        <option value="<?= e($k['id_karyawan']) ?>"><?= e($k['id_karyawan']) ?> - <?= e($k['nama']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="mb-3">
                <label for="bulan" class="form-label">Bulan:</label>
                <select id="bulan" name="bulan" class="form-select" required>
                    <?php foreach ($bulan_options as $num => $nama): ?>
                        <option value="<?= $num ?>"><?= e($nama) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="mb-3">
                <label for="tahun" class="form-label">Tahun:</label>
                <input type="number" id="tahun" name="tahun" class="form-control" value="<?= date('Y') ?>" required>
            </div>
            <div class="mb-3">
                <label for="penilaian" class="form-label">Penilaian Kinerja: <span id="nilaiLabel">50</span></label>
                <input type="range" id="penilaian" name="penilaian" min="1" max="100" value="50" required class="form-range" oninput="document.getElementById('nilaiLabel').textContent=this.value">
            </div>
            <div class="mb-3">
                <label for="saran_rekomendasi" class="form-label">Saran dan Rekomendasi:</label>
                <textarea id="saran_rekomendasi" name="saran_rekomendasi" class="form-control" required></textarea>
            </div>
            <button type="submit" class="btn btn-primary me-2">Tambah Penilaian Kinerja</button>
            <a href="<?= url('kinerja') ?>" class="btn btn-secondary">Kembali</a>
        </form>
        <?php if (!empty($pesan)): ?><p class="mt-3 alert alert-info"><?= e($pesan) ?></p><?php endif; ?>
    </section>
</main>
