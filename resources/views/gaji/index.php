<section id="breadcrumbs" class="breadcrumbs">
    <div class="container">
        <div class="d-flex justify-content-between align-items-center">
            <h2>Manajemen Gaji Karyawan</h2>
            <nav aria-label="breadcrumb"><ol class="breadcrumb"><li><a href="<?= url('dashboard') ?>">Home</a></li><li aria-current="page">Gaji Karyawan</li></ol></nav>
        </div>
    </div>
</section>

<div class="container action-bar d-flex flex-wrap gap-2 mb-3">
    <a href="<?= url('gaji/tambah') ?>" class="btn btn-primary"><i class="bi bi-plus-lg me-1"></i>Tambah Data Gaji</a>
    <a href="<?= url('gaji/besaran') ?>" class="btn btn-outline-primary">Besaran Gaji</a>
</div>

<main class="container mt-4">
    <?php if (!empty($pesan)): ?><div class="alert alert-info"><?= e($pesan) ?></div><?php endif; ?>
    <section id="daftar-gaji" class="mt-4 js-live-scope">
        <div class="toolbar">
            <div class="search-box">
                <i class="bi bi-search"></i>
                <input type="search" class="form-control js-live-search" placeholder="Cari nama, ID karyawan, bulan, tahun..." aria-label="Cari data gaji">
            </div>
        </div>
        <div class="js-live-empty empty-state d-none">
            <i class="bi bi-search"></i>
            <p>Tidak ada data yang cocok dengan pencarian.</p>
        </div>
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
                        <th class="text-end">Aksi</th>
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
                        <td class="col-action text-end">
                            <a href="<?= url('gaji/slip/' . (int) $g['id_gaji']) ?>" target="_blank" rel="noopener" class="btn btn-success btn-sm" title="Cetak Slip Gaji" aria-label="Cetak Slip Gaji"><i class="bi bi-printer"></i> Slip</a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                    <?php if (empty($gaji)): ?>
                        <tr><td colspan="11" class="text-center text-muted">Belum ada data gaji.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </section>
</main>
