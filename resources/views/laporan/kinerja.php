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
                    <th>Presensi Absensi</th>
                    <th>Besaran Tunjangan</th>
                    <th>Nominal Kinerja</th>
                    <th>Saran dan Rekomendasi</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($rows as $r): ?>
                <tr>
                    <td><?= e($r['id_karyawan']) ?></td>
                    <td><?= e($r['nama']) ?></td>
                    <td><?= e(bulan_label($r['bulan'])) ?></td>
                    <td><?= e($r['tahun']) ?></td>
                    <td><?= e($r['penilaian']) ?></td>
                    <td><?= e($r['kategori_penilaian']) ?></td>
                    <td class="text-nowrap"><?= isset($r['persentase_absensi']) && $r['persentase_absensi'] !== null ? e(rtrim(rtrim(number_format((float) $r['persentase_absensi'], 1, ',', '.'), '0'), ',')) . '%' : '-' ?></td>
                    <td class="text-nowrap"><?= ((int) ($r['besaran_tunjangan'] ?? 0)) > 0 ? 'Rp ' . number_format((int) $r['besaran_tunjangan'], 0, ',', '.') : 'Rp 0' ?></td>
                    <td class="text-nowrap"><?= ((int) ($r['nominal_kinerja'] ?? 0)) > 0 ? 'Rp ' . number_format((int) $r['nominal_kinerja'], 0, ',', '.') : 'Rp 0' ?></td>
                    <td><?= e($r['saran_rekomendasi']) ?></td>
                </tr>
                <?php endforeach; ?>
                <?php if (empty($rows)): ?>
                    <tr><td colspan="10" class="text-center">Tidak ada data kinerja</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
    <a href="<?= url('laporan/cetak/kinerja') ?>?bulan=<?= (int) $bulan ?>&tahun=<?= (int) $tahun ?>" class="btn btn-success" target="_blank">Cetak Laporan</a>
    <a href="<?= url('laporan') ?>" class="btn btn-secondary ms-2">Kembali</a>
</main>
