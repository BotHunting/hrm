<section id="breadcrumbs" class="breadcrumbs">
    <div class="container">
        <div class="d-flex justify-content-between align-items-center">
            <h2>Manajemen Gaji Karyawan</h2>
            <div class="d-flex align-items-center gap-2 flex-wrap">
                <a href="<?= url('gaji/tambah') ?>" class="btn btn-primary btn-sm">+ Tambah Data Gaji</a>
                <a href="<?= url('gaji/besaran') ?>" class="btn btn-outline-primary btn-sm">Besaran Gaji</a>
                <ol class="mb-0"><li><a href="<?= url('dashboard') ?>">Home</a></li><li>Gaji Karyawan</li></ol>
            </div>
        </div>
    </div>
</section>

<main class="container mt-4">
    <h1 class="text-center">Manajemen Gaji Karyawan</h1>
    <div id="tambah-gaji" class="text-center mt-3">
        <a href="<?= url('gaji/tambah') ?>" class="btn btn-primary">Tambah Data Gaji</a>
        <a href="<?= url('gaji/besaran') ?>" class="btn btn-secondary ms-2">Besaran Gaji</a>
    </div>
    <?php if (!empty($pesan)): ?><div class="alert alert-info text-center mt-3"><?= e($pesan) ?></div><?php endif; ?>
    <section id="daftar-gaji" class="mt-4">
        <div class="table-responsive">
            <table class="table table-bordered table-hover">
                <thead class="thead-light">
                    <tr>
                        <th>ID Karyawan</th>
                        <th>Nama</th>
                        <th>Bulan</th>
                        <th>Tahun</th>
                        <th>Gaji Pokok</th>
                        <th>Jumlah Absensi</th>
                        <th>Tunjangan Kinerja (%)</th>
                        <th>Honor Pelatihan</th>
                        <th>Pajak Penghasilan</th>
                        <th>Total Gaji</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($gaji as $g): ?>
                    <tr>
                        <td><?= e($g['id_karyawan']) ?></td>
                        <td><?= e($g['nama']) ?></td>
                        <td><?= e(date('F', mktime(0, 0, 0, (int) $g['bulan'], 1))) ?></td>
                        <td><?= e($g['tahun']) ?></td>
                        <td>Rp <?= e(number_format((float) $g['gaji_pokok'], 0, ',', '.')) ?></td>
                        <td><?= e($g['jumlah_absensi']) ?></td>
                        <td><?= e($g['tunjangan_kinerja']) ?></td>
                        <td>Rp <?= e(number_format((float) $g['jumlah_honor'], 0, ',', '.')) ?></td>
                        <td>Rp <?= e(number_format((float) $g['pajak_penghasilan'], 0, ',', '.')) ?></td>
                        <td>Rp <?= e(number_format((float) $g['total_gaji'], 0, ',', '.')) ?></td>
                    </tr>
                    <?php endforeach; ?>
                    <?php if (empty($gaji)): ?>
                        <tr><td colspan="10" class="text-center">Tidak ada data gaji</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </section>
</main>
