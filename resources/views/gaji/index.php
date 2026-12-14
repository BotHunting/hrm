<section id="breadcrumbs" class="breadcrumbs">
    <div class="container">
        <div class="d-flex justify-content-between align-items-center">
            <h2>Manajemen Gaji Karyawan</h2>
            <nav aria-label="breadcrumb"><ol class="breadcrumb"><li><a href="<?= url('dashboard') ?>">Home</a></li><li aria-current="page">Gaji Karyawan</li></ol></nav>
        </div>
    </div>
</section>

<div class="container action-bar d-flex flex-wrap gap-2 mb-3">
    <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modalGenerateGaji">
        <i class="bi bi-magic me-1"></i>Generate Gaji Bulanan
    </button>
    <a href="<?= url('gaji/tambah') ?>" class="btn btn-outline-primary"><i class="bi bi-plus-lg me-1"></i>Tambah Data Gaji</a>
    <a href="<?= url('gaji/besaran') ?>" class="btn btn-outline-secondary">Besaran Gaji</a>
</div>

<main class="container mt-4">
    <?php if (!empty($pesan)): ?><div class="alert alert-success"><?= e($pesan) ?></div><?php endif; ?>
    <?php if (!empty($gaji_error)): ?><div class="alert alert-danger"><?= e($gaji_error) ?></div><?php endif; ?>

    <!-- Kartu ringkasan dinamis (mengikuti filter aktif) -->
    <div class="row g-3 mb-3">
        <div class="col-6 col-lg-4">
            <div class="gj-summary card border-0 shadow-sm h-100">
                <div class="card-body d-flex align-items-center gap-3 py-3">
                    <div class="gj-summary-icon bg-primary-subtle text-primary"><i class="bi bi-receipt"></i></div>
                    <div>
                        <div class="gj-summary-label">Total Transaksi Gaji</div>
                        <div class="gj-summary-value" id="gjTotalTransaksi">0</div>
                        <div class="gj-summary-sub">slip gaji</div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-6 col-lg-4">
            <div class="gj-summary card border-0 shadow-sm h-100">
                <div class="card-body d-flex align-items-center gap-3 py-3">
                    <div class="gj-summary-icon bg-success-subtle text-success"><i class="bi bi-cash-stack"></i></div>
                    <div>
                        <div class="gj-summary-label">Total Pengeluaran Bersih</div>
                        <div class="gj-summary-value text-success" id="gjTotalBersih">Rp 0</div>
                        <div class="gj-summary-sub">gaji diterima karyawan</div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-6 col-lg-4">
            <div class="gj-summary card border-0 shadow-sm h-100">
                <div class="card-body d-flex align-items-center gap-3 py-3">
                    <div class="gj-summary-icon bg-warning-subtle text-warning"><i class="bi bi-percent"></i></div>
                    <div>
                        <div class="gj-summary-label">Total PPh 2,5%</div>
                        <div class="gj-summary-value" id="gjTotalPajak">Rp 0</div>
                        <div class="gj-summary-sub">pajak penghasilan dipotong</div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <section id="daftar-gaji" class="mt-2 js-live-scope">
        <div class="toolbar flex-wrap">
            <div class="search-box">
                <i class="bi bi-search"></i>
                <input type="search" class="form-control js-live-search" placeholder="Cari nama, ID karyawan, periode..." aria-label="Cari data gaji">
            </div>
            <select class="form-select form-select-sm" style="width:auto;" data-live-filter="bulan" aria-label="Filter bulan">
                <option value="">Semua Bulan</option>
                <?php foreach ($bulan_options as $num => $nama): ?>
                    <option value="<?= $num ?>"><?= e($nama) ?></option>
                <?php endforeach; ?>
            </select>
            <select class="form-select form-select-sm" style="width:auto;" data-live-filter="tahun" aria-label="Filter tahun">
                <option value="">Semua Tahun</option>
                <?php foreach ($tahun_options as $th): ?>
                    <option value="<?= (int) $th ?>"><?= (int) $th ?></option>
                <?php endforeach; ?>
            </select>
            <button type="button" class="btn btn-sm btn-outline-secondary" id="gjResetFilter">
                <i class="bi bi-arrow-counterclockwise me-1"></i>Reset Filter
            </button>
            <span class="ms-auto text-muted small align-self-center" id="gjCounter"></span>
        </div>
        <div class="js-live-empty empty-state d-none">
            <i class="bi bi-search"></i>
            <p>Tidak ada data yang cocok dengan filter.</p>
        </div>
        <div class="table-responsive">
            <table class="table table-bordered table-hover align-middle gj-table">
                <thead class="thead-light">
                    <tr>
                        <th>Karyawan</th>
                        <th>Periode</th>
                        <th class="text-end">Gaji Pokok / Hari</th>
                        <th>Ringkasan Komponen</th>
                        <th class="text-end">Total Gaji Bersih</th>
                        <th class="text-end col-action">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($gaji as $g):
                        $bulanInt = bulan_ke_int($g['bulan']);
                        $periode = periode_label($g['bulan'], $g['tahun']);
                        $tunjPct = (float) $g['tunjangan_kinerja'];
                    ?>
                    <tr
                        data-f-bulan="<?= $bulanInt ?>"
                        data-f-tahun="<?= (int) $g['tahun'] ?>"
                        data-total="<?= e($g['total_gaji']) ?>"
                        data-pajak="<?= e($g['pajak_penghasilan']) ?>"
                        data-detail='<?= e(json_encode([
                            'id' => (int) $g['id_gaji'],
                            'nama' => $g['nama'],
                            'id_karyawan' => $g['id_karyawan'],
                            'periode' => $periode,
                            'gaji_pokok' => (float) $g['gaji_pokok'],
                            'jumlah_absensi' => (int) $g['jumlah_absensi'],
                            'tunjangan_kinerja' => $tunjPct,
                            'jumlah_honor' => (float) $g['jumlah_honor'],
                            'pajak_penghasilan' => (float) $g['pajak_penghasilan'],
                            'total_gaji' => (float) $g['total_gaji'],
                        ], JSON_UNESCAPED_UNICODE)) ?>'
                    >
                        <td>
                            <div class="fw-semibold"><?= e($g['nama']) ?></div>
                            <div class="text-muted small">ID: <?= e($g['id_karyawan']) ?></div>
                        </td>
                        <td><span class="badge bg-secondary-subtle text-secondary-emphasis border"><?= e($periode) ?></span></td>
                        <td class="text-end text-nowrap">Rp <?= e(number_format((float) $g['gaji_pokok'], 0, ',', '.')) ?><div class="text-muted" style="font-size:.72rem;">/hari</div></td>
                        <td>
                            <div class="gj-chips">
                                <span class="badge bg-success-subtle text-success border" title="Hari hadir">Hadir: <?= (int) $g['jumlah_absensi'] ?></span>
                                <span class="badge bg-info-subtle text-info border" title="Tunjangan kinerja">Kin: <?= e(rtrim(rtrim(number_format($tunjPct, 1, ',', '.'), '0'), ',')) ?>%</span>
                                <span class="badge bg-primary-subtle text-primary border" title="Honor pelatihan">Honor: <?= ((float) $g['jumlah_honor']) > 0 ? 'Rp ' . e(number_format((float) $g['jumlah_honor'], 0, ',', '.')) : '-' ?></span>
                                <span class="badge bg-danger-subtle text-danger border" title="PPh 2,5%">PPh: Rp <?= e(number_format((float) $g['pajak_penghasilan'], 0, ',', '.')) ?></span>
                            </div>
                        </td>
                        <td class="text-end text-nowrap fw-bold text-success">Rp <?= e(number_format((float) $g['total_gaji'], 0, ',', '.')) ?></td>
                        <td class="col-action text-end">
                            <div class="d-inline-flex flex-wrap justify-content-end gap-1">
                                <a href="<?= url('gaji/slip/' . (int) $g['id_gaji']) ?>" target="_blank" rel="noopener" class="btn btn-success btn-sm" title="Cetak Slip Gaji A4" aria-label="Cetak Slip Gaji <?= e($g['nama']) ?>"><i class="bi bi-printer"></i> Slip</a>
                                <button type="button" class="btn btn-info btn-sm gj-detail-btn" title="Rincian komponen" aria-label="Detail gaji <?= e($g['nama']) ?>" data-bs-toggle="modal" data-bs-target="#modalDetailGaji"><i class="bi bi-eye"></i></button>
                                <a href="<?= url('gaji/edit/' . (int) $g['id_gaji']) ?>" class="btn btn-warning btn-sm" title="Edit data gaji" aria-label="Edit gaji <?= e($g['nama']) ?>"><i class="bi bi-pencil"></i></a>
                                <button type="button" class="btn btn-danger btn-sm" title="Hapus data gaji" aria-label="Hapus gaji <?= e($g['nama']) ?>"
                                        data-confirm-post="<?= url('gaji/hapus/' . (int) $g['id_gaji']) ?>"
                                        data-confirm-title="Hapus Data Gaji"
                                        data-confirm-message="Hapus slip gaji <?= e($g['nama']) ?> periode <?= e($periode) ?>? Tindakan ini tidak dapat dibatalkan."
                                        data-confirm-ok="Ya, Hapus"><i class="bi bi-trash"></i></button>
                            </div>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                    <?php if (empty($gaji)): ?>
                        <tr><td colspan="6" class="text-center text-muted py-4">Belum ada data gaji. Gunakan <strong>Generate Gaji Bulanan</strong> atau <strong>Tambah Data Gaji</strong> untuk memulai.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </section>
</main>

<!-- Modal Detail Gaji -->
<div class="modal fade" id="modalDetailGaji" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title"><i class="bi bi-receipt me-2"></i>Rincian Gaji</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>
            <div class="modal-body" id="gjDetailBody"></div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                <a href="#" id="gjDetailSlip" class="btn btn-success" target="_blank" rel="noopener"><i class="bi bi-printer me-1"></i>Cetak Slip A4</a>
            </div>
        </div>
    </div>
</div>

<!-- Modal Generate Gaji Bulanan -->
<div class="modal fade" id="modalGenerateGaji" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <form method="post" action="<?= url('gaji/generate') ?>">
                <?= csrf_field() ?>
                <div class="modal-header">
                    <h5 class="modal-title"><i class="bi bi-magic me-2"></i>Generate Gaji Bulanan</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>
                <div class="modal-body">
                    <p class="text-muted small mb-3">
                        Sistem akan menghitung draf gaji seluruh karyawan berdasarkan rekap absensi,
                        skor kinerja, dan honor pelatihan pada periode terpilih.
                        Karyawan yang sudah punya gaji di periode tersebut <strong>dilewati</strong>.
                    </p>
                    <div class="row g-3">
                        <div class="col-6">
                            <label for="gen-bulan" class="form-label">Bulan</label>
                            <select id="gen-bulan" name="bulan" class="form-select" required>
                                <?php foreach ($bulan_options as $num => $nama): ?>
                                    <option value="<?= $num ?>" <?= $num === (int) date('n') ? 'selected' : '' ?>><?= e($nama) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-6">
                            <label for="gen-tahun" class="form-label">Tahun</label>
                            <input type="number" id="gen-tahun" name="tahun" class="form-control" value="<?= (int) date('Y') ?>" min="2000" max="2100" required>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary"><i class="bi bi-magic me-1"></i>Generate Sekarang</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
(function () {
    'use strict';
    var scope = document.querySelector('.js-live-scope');
    if (!scope) return;

    function rp(n) {
        return 'Rp ' + Number(n || 0).toLocaleString('id-ID');
    }

    // Ringkasan mengikuti baris yang sedang tampil (setelah live-search + filter bulan/tahun)
    function hitungRingkasan() {
        var rows = scope.querySelectorAll('tbody tr');
        var n = 0, total = 0, pajak = 0;
        rows.forEach(function (row) {
            if (row.style.display === 'none') return;
            var t = parseFloat(row.getAttribute('data-total') || '0');
            var p = parseFloat(row.getAttribute('data-pajak') || '0');
            if (!isNaN(t)) { n++; total += t; }
            if (!isNaN(p)) { pajak += p; }
        });
        var elN = document.getElementById('gjTotalTransaksi');
        var elT = document.getElementById('gjTotalBersih');
        var elP = document.getElementById('gjTotalPajak');
        var elC = document.getElementById('gjCounter');
        if (elN) elN.textContent = n.toLocaleString('id-ID');
        if (elT) elT.textContent = rp(total);
        if (elP) elP.textContent = rp(pajak);
        if (elC) elC.textContent = 'Menampilkan ' + n + ' dari ' + rows.length + ' slip gaji';
    }

    scope.addEventListener('hrm:livefilter', hitungRingkasan);
    // Fallback: hitung juga saat input/search berubah (jaga-jaga event tidak terkirim)
    scope.querySelectorAll('input.js-live-search, select[data-live-filter]').forEach(function (el) {
        el.addEventListener('input', hitungRingkasan);
        el.addEventListener('change', hitungRingkasan);
    });
    hitungRingkasan();

    // Reset filter: kosongkan search + semua select lalu picu ulang filter global
    var btnReset = document.getElementById('gjResetFilter');
    if (btnReset) {
        btnReset.addEventListener('click', function () {
            var search = scope.querySelector('input.js-live-search');
            if (search) { search.value = ''; search.dispatchEvent(new Event('input', { bubbles: true })); }
            scope.querySelectorAll('select[data-live-filter]').forEach(function (sel) {
                sel.value = '';
                sel.dispatchEvent(new Event('change', { bubbles: true }));
            });
        });
    }

    // Modal detail — isi dari atribut data-detail baris yang diklik
    var modalEl = document.getElementById('modalDetailGaji');
    var body = document.getElementById('gjDetailBody');
    var slipLink = document.getElementById('gjDetailSlip');
    if (modalEl && body) {
        modalEl.addEventListener('show.bs.modal', function (e) {
            var btn = e.relatedTarget;
            var row = btn && btn.closest('tr');
            if (!row) return;
            var d;
            try { d = JSON.parse(row.getAttribute('data-detail') || '{}'); } catch (err) { d = {}; }
            var tunjPct = Number(d.tunjangan_kinerja || 0);
            var tunjNilai = (tunjPct / 100) * 520000;
            var rowsHtml = [
                ['Nama Karyawan', d.nama || '-'],
                ['ID Karyawan', d.id_karyawan || '-'],
                ['Periode', d.periode || '-'],
                ['Gaji Pokok (per hari)', rp(d.gaji_pokok)],
                ['Jumlah Hari Hadir', (d.jumlah_absensi || 0) + ' hari'],
                ['Tunjangan Kinerja (' + tunjPct + '%)', rp(tunjNilai)],
                ['Honor Pelatihan', rp(d.jumlah_honor)],
                ['Pajak Penghasilan (PPh 2,5%)', '−' + rp(d.pajak_penghasilan)],
            ].map(function (r) {
                return '<tr><td class="text-muted" style="width:45%;">' + r[0] + '</td><td class="text-end fw-semibold">' + r[1] + '</td></tr>';
            }).join('');
            body.innerHTML =
                '<table class="table table-sm table-borderless mb-0"><tbody>' + rowsHtml + '</tbody></table>' +
                '<div class="d-flex justify-content-between align-items-center border-top pt-2 mt-1">' +
                '<span class="fw-semibold">Total Gaji Bersih</span>' +
                '<span class="fw-bold text-success fs-5">' + rp(d.total_gaji) + '</span></div>';
            if (slipLink && d.id) {
                slipLink.href = '<?= url('gaji/slip/') ?>' + d.id;
            }
        });
    }
})();
</script>
