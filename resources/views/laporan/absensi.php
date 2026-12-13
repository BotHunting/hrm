<section id="breadcrumbs" class="breadcrumbs">
    <div class="container">
        <div class="d-flex justify-content-between align-items-center">
            <h2>Laporan Absensi</h2>
            <nav aria-label="breadcrumb"><ol class="breadcrumb"><li><a href="<?= url('dashboard') ?>">Home</a></li><li><a href="<?= url('laporan') ?>">Laporan</a></li><li aria-current="page">Absensi</li></ol></nav>
        </div>
    </div>
</section>

<main class="container mt-4">
    <h2>Data Absensi</h2>
    <?php include __DIR__ . '/_periode.php'; ?>
    <div class="table-responsive">
        <table class="table table-bordered table-hover">
            <thead class="thead-light">
                <tr>
                    <th>ID Karyawan</th>
                    <th>Nama Karyawan</th>
                    <th>Tanggal</th>
                    <th>Jam Masuk</th>
                    <th>Jam Keluar</th>
                    <th>Keterangan</th>
                    <th>Alasan</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($rows as $r): ?>
                <tr>
                    <td><?= e($r['id_karyawan']) ?></td>
                    <td><?= e($r['nama']) ?></td>
                    <td><?= e($r['tanggal']) ?></td>
                    <td><?= e($r['jam_masuk']) ?></td>
                    <td><?= e($r['jam_keluar']) ?></td>
                    <td><?= e($r['keterangan']) ?></td>
                    <td><?= e($r['alasan']) ?></td>
                </tr>
                <?php endforeach; ?>
                <?php if (empty($rows)): ?>
                    <tr><td colspan="7" class="text-center">Tidak ada data absensi</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
    <a href="<?= url('laporan/cetak/absensi') ?>?bulan=<?= (int) $bulan ?>&tahun=<?= (int) $tahun ?>" class="btn btn-success" target="_blank">Cetak Laporan</a>
    <a href="<?= url('laporan') ?>" class="btn btn-secondary ms-2">Kembali</a>
</main>
