<section id="breadcrumbs" class="breadcrumbs">
    <div class="container">
        <div class="d-flex justify-content-between align-items-center">
            <h2>Slip Gaji Saya<?= !empty($namaSendiri) ? ' — ' . e($namaSendiri) : '' ?></h2>
            <nav aria-label="breadcrumb"><ol class="breadcrumb"><li><a href="<?= url('dashboard') ?>">Home</a></li><li aria-current="page">Slip Gaji Saya</li></ol></nav>
        </div>
    </div>
</section>

<main class="container mt-4">
    <section id="daftar-gaji" class="mt-4 js-live-scope">
        <h2>Riwayat Penggajian</h2>
        <?php if (!empty($pesan)): ?><div class="alert alert-info"><?= e($pesan) ?></div><?php endif; ?>
        <div class="toolbar">
            <div class="search-box">
                <i class="bi bi-search"></i>
                <input type="search" class="form-control js-live-search" placeholder="Cari periode..." aria-label="Cari periode gaji">
            </div>
            <form method="get" action="<?= url('slip-gaji') ?>" class="d-flex align-items-center gap-2">
                <label for="filter-tahun" class="form-label mb-0 text-nowrap">Tahun:</label>
                <select id="filter-tahun" name="tahun" class="form-select form-select-sm" style="width:auto;" onchange="this.form.submit()">
                    <?php foreach (($tahunOptions ?? []) as $th): ?>
                        <option value="<?= (int) $th ?>" <?= (int) $th === (int) $tahunTerpilih ? 'selected' : '' ?>><?= (int) $th ?></option>
                    <?php endforeach; ?>
                </select>
            </form>
        </div>
        <div class="js-live-empty empty-state d-none">
            <i class="bi bi-search"></i>
            <p>Tidak ada data yang cocok dengan pencarian.</p>
        </div>
        <div class="table-responsive">
            <table class="table table-striped">
                <thead>
                    <tr>
                        <th>Periode</th>
                        <th class="text-center">Hari Hadir</th>
                        <th class="text-end">Gaji Pokok</th>
                        <th class="text-center">Tunjj. Kinerja</th>
                        <th class="text-end">Honor</th>
                        <th class="text-end">PPh 2,5%</th>
                        <th class="text-end">Total Diterima</th>
                        <th class="text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($riwayat as $g):
                        $periode = periode_label($g['bulan'], $g['tahun']);
                    ?>
                    <tr>
                        <td class="fw-semibold"><?= e($periode) ?></td>
                        <td class="text-center"><?= e($g['jumlah_absensi']) ?> hari</td>
                        <td class="text-end text-nowrap">Rp <?= e(number_format((float) $g['gaji_pokok'], 0, ',', '.')) ?></td>
                        <td class="text-center"><?= e(rtrim(rtrim(number_format((float) $g['tunjangan_kinerja'], 0, ',', '.'), '0'), ',')) ?>%</td>
                        <td class="text-end text-nowrap">
                            <?php if ((float) $g['jumlah_honor'] > 0): ?>Rp <?= e(number_format((float) $g['jumlah_honor'], 0, ',', '.')) ?><?php else: ?>-<?php endif; ?>
                        </td>
                        <td class="text-end text-nowrap">Rp <?= e(number_format((float) $g['pajak_penghasilan'], 0, ',', '.')) ?></td>
                        <td class="text-end text-nowrap fw-bold text-success">Rp <?= e(number_format((float) $g['total_gaji'], 0, ',', '.')) ?></td>
                        <td class="col-action text-end">
                            <a href="<?= url('slip-gaji/cetak/' . (int) $g['id_gaji']) ?>" target="_blank" class="btn btn-success btn-sm"
                               title="Cetak Slip Gaji <?= e($periode) ?>" aria-label="Cetak Slip Gaji <?= e($periode) ?>">
                                <i class="bi bi-printer me-1"></i>Cetak Slip
                            </a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                    <?php if (empty($riwayat)): ?>
                        <tr><td colspan="8" class="text-center text-muted">Belum ada data penggajian<?= !empty($tahunTerpilih) ? ' pada tahun ' . (int) $tahunTerpilih : '' ?>.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </section>
</main>
