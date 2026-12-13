<section id="breadcrumbs" class="breadcrumbs">
    <div class="container">
        <div class="d-flex justify-content-between align-items-center">
            <h2>Laporan Gaji</h2>
            <nav aria-label="breadcrumb"><ol class="breadcrumb"><li><a href="<?= url('dashboard') ?>">Home</a></li><li><a href="<?= url('laporan') ?>">Laporan</a></li><li aria-current="page">Gaji</li></ol></nav>
        </div>
    </div>
</section>

<main class="container mt-4">
    <h1 class="text-center mb-4">Laporan Gaji Karyawan</h1>
    <?php include __DIR__ . '/_periode.php'; ?>
    <div class="table-responsive">
        <table class="table table-striped table-bordered">
            <thead>
                <tr>
                    <th>ID Karyawan</th>
                    <th>Nama Karyawan</th>
                    <th>Bulan</th>
                    <th>Tahun</th>
                    <th>Gaji Pokok</th>
                    <th>Jumlah Absensi</th>
                    <th>Tunjangan Kinerja (%)</th>
                    <th>Jumlah Honor</th>
                    <th>Pajak Penghasilan</th>
                    <th>Total Gaji</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($rows as $r): ?>
                <tr>
                    <td><?= e($r['id_karyawan']) ?></td>
                    <td><?= e($r['nama']) ?></td>
                    <td><?= e(date('F', mktime(0, 0, 0, (int) $r['bulan'], 1))) ?></td>
                    <td><?= e($r['tahun']) ?></td>
                    <td>Rp <?= e(number_format((float) $r['gaji_pokok'], 0, ',', '.')) ?></td>
                    <td><?= e($r['jumlah_absensi']) ?></td>
                    <td><?= e($r['tunjangan_kinerja']) ?></td>
                    <td>Rp <?= e(number_format((float) $r['jumlah_honor'], 0, ',', '.')) ?></td>
                    <td>Rp <?= e(number_format((float) $r['pajak_penghasilan'], 0, ',', '.')) ?></td>
                    <td>Rp <?= e(number_format((float) $r['total_gaji'], 0, ',', '.')) ?></td>
                </tr>
                <?php endforeach; ?>
                <?php if (empty($rows)): ?>
                    <tr><td colspan="10" class="text-center">Tidak ada data gaji</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
    <a href="<?= url('laporan/cetak/gaji') ?>?bulan=<?= (int) $bulan ?>&tahun=<?= (int) $tahun ?>" class="btn btn-success" target="_blank">Cetak Laporan</a>
    <a href="<?= url('laporan') ?>" class="btn btn-secondary ms-2">Kembali</a>
</main>
