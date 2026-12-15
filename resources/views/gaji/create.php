<?php
$isEdit = ($mode ?? 'create') === 'edit';
$g = $gaji ?? null;
$formAction = $isEdit ? url('gaji/update/' . (int) $g['id_gaji']) : url('gaji');
$bulanTerpilih = $isEdit ? bulan_ke_int($g['bulan']) : (int) date('n');
$tahunTerpilih = $isEdit ? (int) $g['tahun'] : (int) date('Y');
$val = static fn(string $k, $default = '') => $isEdit ? (string) ($g[$k] ?? $default) : (string) $default;
?>
<section id="breadcrumbs" class="breadcrumbs">
    <div class="container">
        <div class="d-flex justify-content-between align-items-center">
            <h2><?= $isEdit ? 'Edit Data Gaji' : 'Tambah Data Gaji' ?></h2>
            <nav aria-label="breadcrumb"><ol class="breadcrumb"><li><a href="<?= url('dashboard') ?>">Home</a></li><li><a href="<?= url('gaji') ?>">Gaji Karyawan</a></li><li aria-current="page"><?= $isEdit ? 'Edit' : 'Tambah' ?></li></ol></nav>
        </div>
    </div>
</section>

<div class="container action-bar d-flex flex-wrap gap-2 mb-3">
    <a href="<?= url('gaji') ?>" class="btn btn-outline-secondary"><i class="bi bi-arrow-left me-1"></i>Kembali ke Daftar Gaji</a>
</div>

<main class="container mt-2">
    <section id="form-gaji" class="mt-3">
        <?php if (!empty($pesan)): ?><div class="alert alert-success"><?= e($pesan) ?></div><?php endif; ?>
        <?php if (!empty($gaji_error)): ?><div class="alert alert-danger"><?= e($gaji_error) ?></div><?php endif; ?>

        <form action="<?= $formAction ?>" method="post" id="formGaji">
            <?= csrf_field() ?>
            <div class="row g-4">
                <!-- Kolom kiri: input -->
                <div class="col-lg-7">
                    <div class="card border-0 shadow-sm h-100">
                        <div class="card-header bg-white fw-semibold"><i class="bi bi-pencil-square me-2"></i>Data Penggajian</div>
                        <div class="card-body">
                            <div class="row g-3">
                                <div class="col-12">
                                    <label for="id_karyawan" class="form-label">Karyawan <span class="text-danger">*</span></label>
                                    <select id="id_karyawan" name="id_karyawan" class="form-select" required>
                                        <option value="">— Pilih Karyawan —</option>
                                        <?php foreach ($karyawan as $k): ?>
                                            <option value="<?= e($k['id_karyawan']) ?>" <?= $isEdit && (string) $g['id_karyawan'] === (string) $k['id_karyawan'] ? 'selected' : '' ?>>
                                                <?= e($k['id_karyawan']) ?> — <?= e($k['nama']) ?><?= !empty($k['jabatan']) ? ' (' . e($k['jabatan']) . ')' : '' ?>
                                            </option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                                <div class="col-6">
                                    <label for="bulan" class="form-label">Bulan <span class="text-danger">*</span></label>
                                    <select id="bulan" name="bulan" class="form-select" required>
                                        <?php foreach ($bulan_options as $num => $nama): ?>
                                            <option value="<?= $num ?>" <?= $num === $bulanTerpilih ? 'selected' : '' ?>><?= e($nama) ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                                <div class="col-6">
                                    <label for="tahun" class="form-label">Tahun <span class="text-danger">*</span></label>
                                    <input type="number" id="tahun" name="tahun" class="form-control" value="<?= $tahunTerpilih ?>" min="2000" max="2100" required>
                                </div>
                            </div>

                            <hr class="my-4">
                            <div class="d-flex align-items-center justify-content-between mb-3">
                                <h6 class="mb-0 fw-semibold"><i class="bi bi-sliders me-2"></i>Parameter Penggajian</h6>
                                <button type="button" id="btnTarikData" class="btn btn-sm btn-outline-primary">
                                    <i class="bi bi-arrow-repeat me-1" id="tarik-spinner"></i>Tarik Data Absensi &amp; Kinerja
                                </button>
                            </div>
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label for="gaji_pokok" class="form-label">Gaji Pokok (Upah Harian, Rp) <span class="text-danger">*</span></label>
                                    <input type="number" id="gaji_pokok" name="gaji_pokok" step="0.01" min="0" class="form-control" value="<?= e($val('gaji_pokok')) ?>" required>
                                </div>
                                <div class="col-md-6">
                                    <label for="jumlah_absensi" class="form-label">Jumlah Hari Hadir <span class="text-danger">*</span></label>
                                    <input type="number" id="jumlah_absensi" name="jumlah_absensi" class="form-control" value="<?= e($val('jumlah_absensi')) ?>" min="0" required>
                                </div>
                                <div class="col-md-6">
                                    <label for="tunjangan_kinerja" class="form-label">Tunjangan Kinerja (%)</label>
                                    <input type="number" id="tunjangan_kinerja" name="tunjangan_kinerja" step="0.01" min="0" max="100" class="form-control" value="<?= e($val('tunjangan_kinerja')) ?>">
                                    <div class="form-text">Nilai = % × Rp 520.000</div>
                                </div>
                                <div class="col-md-6">
                                    <label for="jumlah_honor" class="form-label">Honor Pelatihan (Rp) <span class="text-danger">*</span></label>
                                    <input type="number" id="jumlah_honor" name="jumlah_honor" step="0.01" min="0" class="form-control" value="<?= e($val('jumlah_honor')) ?>" required>
                                </div>
                            </div>
                            <div id="panel-rekap" class="alert alert-light border mt-3 mb-0 py-2 small d-none">
                                <i class="bi bi-info-circle me-1"></i><span id="rekap-info"></span>
                                <span id="rekap-warn" class="text-danger fw-semibold"></span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Kolom kanan: struk live -->
                <div class="col-lg-5">
                    <div class="card border-0 shadow-sm gj-struk h-100">
                        <div class="card-header bg-white fw-semibold d-flex justify-content-between align-items-center">
                            <span><i class="bi bi-calculator me-2"></i>Ringkasan Struk (Live)</span>
                            <span class="badge bg-secondary-subtle text-secondary" id="struk-status">Siap</span>
                        </div>
                        <div class="card-body">
                            <table class="table table-sm gj-struk-table mb-0">
                                <tbody>
                                    <tr>
                                        <td>Pendapatan Pokok<br><small class="text-muted">Gaji harian × hari hadir</small></td>
                                        <td class="text-end text-nowrap" id="st-pokok">Rp 0</td>
                                    </tr>
                                    <tr>
                                        <td>Tunjangan Kinerja<br><small class="text-muted" id="st-tunj-sub">0% × Rp 520.000 (hadir &gt; 0)</small></td>
                                        <td class="text-end text-nowrap" id="st-tunj">Rp 0</td>
                                    </tr>
                                    <tr>
                                        <td>Honor Pelatihan</td>
                                        <td class="text-end text-nowrap" id="st-honor">Rp 0</td>
                                    </tr>
                                    <tr>
                                        <td class="text-muted">Gaji Bruto</td>
                                        <td class="text-end text-nowrap" id="st-pendapatan">Rp 0</td>
                                    </tr>
                                    <tr>
                                        <td>Potongan PPh 2,5% (dari bruto)</td>
                                        <td class="text-end text-nowrap text-danger" id="st-pajak">−Rp 0</td>
                                    </tr>
                                </tbody>
                            </table>
                            <div class="gj-struk-total d-flex justify-content-between align-items-center mt-2">
                                <span class="fw-semibold">Estimasi Total Gaji Bersih</span>
                                <span class="fw-bold fs-4 text-success" id="st-total">Rp 0</span>
                            </div>
                            <p class="text-muted small mt-3 mb-0">
                                * Perhitungan mengikuti rumus server: bruto = (gaji_pokok × hari_hadir) + tunjangan (bila hadir &gt; 0) + honor; PPh = 2,5% × bruto (0 bila bruto 0); total = bruto − PPh (min. Rp 0).
                                <?= $isEdit ? 'Periode & karyawan saat ini tidak dapat diduplikasi.' : 'Periode yang sama untuk karyawan yang sama tidak dapat diduplikasi.' ?>
                            </p>
                        </div>
                        <div class="card-footer bg-white d-flex gap-2">
                            <button type="submit" class="btn btn-primary flex-grow-1"><i class="bi bi-save me-1"></i><?= $isEdit ? 'Simpan Perubahan' : 'Simpan Data Gaji' ?></button>
                            <a href="<?= url('gaji') ?>" class="btn btn-outline-secondary">Batal</a>
                        </div>
                    </div>
                </div>
            </div>
        </form>
    </section>
</main>

<script>
(function () {
    'use strict';
    var TUNJANGAN_DASAR = 520000;
    var PPH_RATE = 0.025;

    var el = {
        karyawan: document.getElementById('id_karyawan'),
        bulan: document.getElementById('bulan'),
        tahun: document.getElementById('tahun'),
        pokok: document.getElementById('gaji_pokok'),
        hadir: document.getElementById('jumlah_absensi'),
        tunj: document.getElementById('tunjangan_kinerja'),
        honor: document.getElementById('jumlah_honor'),
        btnTarik: document.getElementById('btnTarikData'),
        spinner: document.getElementById('tarik-spinner'),
        panel: document.getElementById('panel-rekap'),
        info: document.getElementById('rekap-info'),
        warn: document.getElementById('rekap-warn'),
        status: document.getElementById('struk-status'),
        stPokok: document.getElementById('st-pokok'),
        stTunjSub: document.getElementById('st-tunj-sub'),
        stTunj: document.getElementById('st-tunj'),
        stHonor: document.getElementById('st-honor'),
        stPendapatan: document.getElementById('st-pendapatan'),
        stPajak: document.getElementById('st-pajak'),
        stTotal: document.getElementById('st-total'),
    };
    var urlKalkulasi = '<?= url('gaji/kalkulasi') ?>';
    var lastRequest = 0;

    function rp(n) {
        return 'Rp ' + Number(n || 0).toLocaleString('id-ID');
    }
    function num(id) {
        var v = parseFloat(document.getElementById(id).value);
        return isNaN(v) ? 0 : v;
    }

    // Struk live — selalu sinkron dengan rumus server (Gaji::hitung)
    function hitungStruk() {
        var pokok = num('gaji_pokok');
        var hadir = num('jumlah_absensi');
        var tunjPct = num('tunjangan_kinerja');
        var honor = num('jumlah_honor');

        var hadirNorm = Math.max(0, hadir);
        var pendapatanPokok = pokok * hadirNorm;
        var tunjNilai = hadirNorm > 0 ? (tunjPct / 100) * TUNJANGAN_DASAR : 0;
        var bruto = Math.max(0, pendapatanPokok + tunjNilai + honor);
        var pajak = bruto > 0 ? Math.round(bruto * PPH_RATE) : 0;
        var total = Math.max(0, bruto - pajak);

        el.stPokok.textContent = rp(pendapatanPokok);
        el.stTunjSub.textContent = tunjPct + '% × Rp ' + TUNJANGAN_DASAR.toLocaleString('id-ID') + (hadirNorm > 0 ? '' : ' — tidak diberikan (hadir 0)');
        el.stTunj.textContent = rp(tunjNilai);
        el.stHonor.textContent = rp(honor);
        el.stPendapatan.textContent = rp(bruto);
        el.stPajak.textContent = '−' + rp(pajak);
        el.stTotal.textContent = rp(total);
        el.status.textContent = total < 0 ? 'Negatif!' : 'Live';
        el.status.className = 'badge ' + (total < 0 ? 'bg-danger' : 'bg-success-subtle text-success');
    }

    // Tarik data absensi + kinerja + honor via AJAX
    function tarikData() {
        var kid = el.karyawan.value, b = el.bulan.value, t = el.tahun.value;
        if (!kid || !b || !t) {
            el.panel.classList.remove('d-none');
            el.info.textContent = 'Pilih karyawan, bulan, dan tahun terlebih dahulu.';
            el.warn.textContent = '';
            return;
        }
        var reqId = ++lastRequest;
        el.panel.classList.remove('d-none');
        el.spinner.classList.add('spin');
        el.info.textContent = 'Menghitung rekap absensi, kinerja & honor...';
        el.warn.textContent = '';

        fetch(urlKalkulasi + '?id_karyawan=' + encodeURIComponent(kid) + '&bulan=' + encodeURIComponent(b) + '&tahun=' + encodeURIComponent(t))
            .then(function (r) { return r.json(); })
            .then(function (d) {
                if (reqId !== lastRequest) return;
                el.spinner.classList.remove('spin');
                if (d.error) {
                    el.info.textContent = d.error;
                    return;
                }
                el.pokok.value = d.gaji_harian;
                el.hadir.value = d.jumlah_absensi;
                el.tunj.value = d.tunjangan_kinerja;
                el.honor.value = d.honor_pelatihan;
                var r = d.rekap_absensi || {};
                el.info.textContent = (d.nama || '') + ' — Hadir ' + (r.hadir || 0) + ', Izin ' + (r.izin || 0)
                    + ', Sakit ' + (r.sakit || 0) + ', Alpha ' + (r.alpha || 0)
                    + '. Honor ' + (d.honor_program || 0) + ' program. Estimasi server: ' + rp(d.estimasi.total_gaji) + '.';
                el.warn.textContent = d.sudah_ada ? '  Perhatian: periode ini sudah punya data gaji — simpan akan ditolak (buat baru) / menggantikan (edit).' : '';
                hitungStruk();
            })
            .catch(function () {
                if (reqId !== lastRequest) return;
                el.spinner.classList.remove('spin');
                el.info.textContent = 'Gagal memuat kalkulasi — periksa koneksi.';
            });
    }

    el.btnTarik.addEventListener('click', tarikData);
    [el.karyawan, el.bulan, el.tahun].forEach(function (node) {
        node.addEventListener('change', function () {
            el.panel.classList.add('d-none');
            hitungStruk();
        });
    });
    [el.pokok, el.hadir, el.tunj, el.honor].forEach(function (node) {
        node.addEventListener('input', hitungStruk);
    });
    hitungStruk();
})();
</script>
<style>
#tarik-spinner.spin { animation: hrm-spin .8s linear infinite; display: inline-block; }
@keyframes hrm-spin { to { transform: rotate(360deg); } }
.gj-struk-table td { border: none; padding: .45rem 0; }
.gj-struk-total { border-top: 2px dashed #cbd5e1; padding-top: .75rem; }
</style>
