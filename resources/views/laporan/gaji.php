<?php
// Seluruh nilai uang dihitung ulang via Gaji::hitung (satu sumber rumus dengan modul /gaji).
$hitungRows = [];
$totBruto = 0.0; $totPajak = 0; $totTotal = 0.0; $totPokok = 0.0; $totHonor = 0.0; $totTunjangan = 0.0;
foreach ($rows as $r) {
    $h = \App\Models\Gaji::hitung(
        (float) $r['gaji_pokok'],
        (int) $r['jumlah_absensi'],
        (float) $r['tunjangan_kinerja'],
        (float) $r['jumlah_honor']
    );
    $hitungRows[] = $h;
    $totBruto += $h['gaji_bruto'];
    $totPajak += $h['pajak'];
    $totTotal += $h['total'];
    $totPokok += $h['gaji_kehadiran'];
    $totHonor += (float) $r['jumlah_honor'];
    $totTunjangan += $h['tunjangan_nilai'];
}
$rp = static fn($n) => 'Rp ' . number_format((float) $n, 0, ',', '.');
?>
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

    <!-- Bulk action bar (muncul saat ada pilihan) -->
    <div id="bulkBar" class="alert alert-primary d-none d-flex align-items-center flex-wrap gap-2 py-2">
        <i class="bi bi-check2-square"></i>
        <strong id="bulkCount">0</strong> karyawan dipilih
        <span class="vr"></span>
        <a href="#" id="btnCetakTerpilih" class="btn btn-sm btn-success" target="_blank" rel="noopener">
            <i class="bi bi-printer me-1"></i>Cetak Karyawan Terpilih
        </a>
        <button type="button" class="btn btn-sm btn-outline-secondary ms-auto" id="btnBatalPilih">
            <i class="bi bi-x-lg me-1"></i>Batal Pilihan
        </button>
    </div>

    <div class="table-responsive">
        <table class="table table-striped table-bordered align-middle" id="tabelLaporanGaji">
            <thead>
                <tr>
                    <th style="width:38px;"><input type="checkbox" id="check-all-rows" aria-label="Pilih semua baris yang tampil"></th>
                    <th>Karyawan</th>
                    <th>Periode</th>
                    <th class="text-center">Kehadiran</th>
                    <th class="text-end">Gaji Bruto</th>
                    <th>Komponen</th>
                    <th class="text-end">Total Gaji Bersih</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($rows as $i => $r): $h = $hitungRows[$i]; ?>
                <tr>
                    <td class="text-center"><input type="checkbox" class="js-row-check" value="<?= e((string) $r['id_karyawan']) ?>" aria-label="Pilih <?= e($r['nama']) ?>"></td>
                    <td>
                        <strong><?= e($r['nama']) ?></strong><br>
                        <small class="text-muted">ID <?= e($r['id_karyawan']) ?></small>
                    </td>
                    <td><span class="badge bg-light text-dark border"><?= e(periode_label($r['bulan'], $r['tahun'])) ?></span></td>
                    <td class="text-center text-nowrap">
                        <strong><?= (int) $r['jumlah_absensi'] ?> hari</strong><br>
                        <small class="text-muted"><?= $rp($r['gaji_pokok']) ?>/hari</small>
                    </td>
                    <td class="text-end text-nowrap fw-semibold"><?= $rp($h['gaji_bruto']) ?></td>
                    <td>
                        <div class="gj-chips">
                            <?php if ($h['tunjangan_nilai'] > 0): ?>
                                <span class="badge bg-success-subtle text-success border">Tjn <?= $rp($h['tunjangan_nilai']) ?></span>
                            <?php endif; ?>
                            <?php if ((float) $r['jumlah_honor'] > 0): ?>
                                <span class="badge bg-info-subtle text-info border">Hon <?= $rp($r['jumlah_honor']) ?></span>
                            <?php endif; ?>
                            <?php if ($h['pajak'] > 0): ?>
                                <span class="badge bg-danger-subtle text-danger border">PPh <?= $rp($h['pajak']) ?></span>
                            <?php endif; ?>
                            <?php if ($h['tunjangan_nilai'] <= 0 && (float) $r['jumlah_honor'] <= 0 && $h['pajak'] <= 0): ?>
                                <span class="text-muted small">-</span>
                            <?php endif; ?>
                        </div>
                    </td>
                    <td class="text-end text-nowrap fw-bold text-success"><?= $rp($h['total']) ?></td>
                </tr>
                <?php endforeach; ?>
                <?php if (empty($rows)): ?>
                    <tr><td colspan="7" class="text-center">Tidak ada data gaji</td></tr>
                <?php endif; ?>
            </tbody>
            <?php if (!empty($rows)): ?>
            <tfoot>
                <tr class="fw-bold">
                    <td colspan="4" class="text-end">Total Keseluruhan (<?= count($rows) ?> karyawan):</td>
                    <td class="text-end text-nowrap"><?= $rp($totBruto) ?></td>
                    <td>
                        <div class="gj-chips">
                            <?php if ($totTunjangan > 0): ?>
                                <span class="badge bg-success-subtle text-success border">Tjn <?= $rp($totTunjangan) ?></span>
                            <?php endif; ?>
                            <?php if ($totHonor > 0): ?>
                                <span class="badge bg-info-subtle text-info border">Hon <?= $rp($totHonor) ?></span>
                            <?php endif; ?>
                            <?php if ($totPajak > 0): ?>
                                <span class="badge bg-danger-subtle text-danger border">PPh <?= $rp($totPajak) ?></span>
                            <?php endif; ?>
                        </div>
                    </td>
                    <td class="text-end text-nowrap text-success"><?= $rp($totTotal) ?></td>
                </tr>
            </tfoot>
            <?php endif; ?>
        </table>
    </div>
    <a href="<?= url('laporan/cetak/gaji') ?>?bulan=<?= (int) $bulan ?>&tahun=<?= (int) $tahun ?>" class="btn btn-success" target="_blank">Cetak Laporan</a>
    <a href="<?= url('laporan') ?>" class="btn btn-secondary ms-2">Kembali</a>
</main>

<script>
(function () {
    'use strict';
    var table = document.getElementById('tabelLaporanGaji');
    if (!table) return;
    var checkAll = document.getElementById('check-all-rows');
    var checks = table.querySelectorAll('.js-row-check');
    var bulkBar = document.getElementById('bulkBar');
    var bulkCount = document.getElementById('bulkCount');
    var btnCetak = document.getElementById('btnCetakTerpilih');
    var btnBatal = document.getElementById('btnBatalPilih');
    var periodeBulan = <?= (int) $bulan ?>;
    var periodeTahun = <?= (int) $tahun ?>;

    function visibleChecks() {
        // Hanya baris yang sedang tampil ( hormati filter live-search/periode )
        return Array.prototype.filter.call(checks, function (cb) {
            var tr = cb.closest('tr');
            return tr && tr.style.display !== 'none';
        });
    }
    function selectedIds() {
        return Array.prototype.filter.call(checks, function (cb) { return cb.checked; })
            .map(function (cb) { return cb.value; });
    }
    function refresh() {
        var n = selectedIds().length;
        bulkCount.textContent = n;
        bulkBar.classList.toggle('d-none', n === 0);
        bulkBar.classList.toggle('d-flex', n > 0);
        if (btnCetak) {
            btnCetak.href = '<?= url('laporan/cetak/gaji') ?>?bulan=' + periodeBulan + '&tahun=' + periodeTahun
                + (n ? '&ids=' + encodeURIComponent(selectedIds().join(',')) : '');
        }
        // Status check-all mengikuti baris yang terlihat
        var vis = visibleChecks();
        var visChecked = vis.filter(function (cb) { return cb.checked; }).length;
        if (checkAll) {
            checkAll.checked = vis.length > 0 && visChecked === vis.length;
            checkAll.indeterminate = visChecked > 0 && visChecked < vis.length;
        }
    }
    if (checkAll) {
        checkAll.addEventListener('change', function () {
            visibleChecks().forEach(function (cb) { cb.checked = checkAll.checked; });
            refresh();
        });
    }
    checks.forEach(function (cb) { cb.addEventListener('change', refresh); });
    // Hitung ulang saat live-search/period form mengubah visibilitas baris
    document.querySelectorAll('.js-live-search, select[data-live-filter]').forEach(function (el) {
        el.addEventListener('input', refresh);
        el.addEventListener('change', refresh);
    });
    // _periode.php memakai GET form (reload) — tidak perlu listener tambahan.
    if (btnBatal) btnBatal.addEventListener('click', function () {
        checks.forEach(function (cb) { cb.checked = false; });
        refresh();
    });
    refresh();
})();
</script>
