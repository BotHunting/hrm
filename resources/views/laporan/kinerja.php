<section id="breadcrumbs" class="breadcrumbs">
    <div class="container">
        <div class="d-flex justify-content-between align-items-center">
            <h2>Laporan Kinerja</h2>
            <nav aria-label="breadcrumb"><ol class="breadcrumb"><li><a href="<?= url('dashboard') ?>">Home</a></li><li><a href="<?= url('laporan') ?>">Laporan</a></li><li aria-current="page">Kinerja</li></ol></nav>
        </div>
    </div>
</section>

<main class="container mt-4">
    <h1 class="text-center">Laporan Kinerja Karyawan</h1>
    <?php include __DIR__ . '/_periode.php'; ?>
    <div class="table-responsive">
        <table class="table table-bordered table-hover">
            <thead class="thead-light">
                <tr>
                    <th>ID Karyawan</th>
                    <th>Nama Karyawan</th>
                    <th>Bulan</th>
                    <th>Tahun</th>
                    <th>Penilaian</th>
                    <th>Kategori Penilaian</th>
                    <th>Saran dan Rekomendasi</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($rows as $r): ?>
                <tr>
                    <td><?= e($r['id_karyawan']) ?></td>
                    <td><?= e($r['nama']) ?></td>
                    <td><?= e(date('F', mktime(0, 0, 0, (int) $r['bulan'], 1))) ?></td>
                    <td><?= e($r['tahun']) ?></td>
                    <td><?= e($r['penilaian']) ?></td>
                    <td><?= e($r['kategori_penilaian']) ?></td>
                    <td><?= e($r['saran_rekomendasi']) ?></td>
                </tr>
                <?php endforeach; ?>
                <?php if (empty($rows)): ?>
                    <tr><td colspan="7" class="text-center">Tidak ada data kinerja</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
    <a href="<?= url('laporan/cetak/kinerja') ?>?bulan=<?= (int) $bulan ?>&tahun=<?= (int) $tahun ?>" class="btn btn-success" target="_blank">Cetak Laporan</a>
    <a href="<?= url('laporan') ?>" class="btn btn-secondary ms-2">Kembali</a>
</main>
