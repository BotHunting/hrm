<?php
// Mode 'edit': periode (karyawan/bulan/tahun) terkunci — hanya nilai & saran yang diubah.
$isEdit = ($mode ?? 'create') === 'edit';
$katMap = [
    'Sangat Baik' => 'success', 'Baik' => 'primary', 'Cukup Baik' => 'warning',
    'Cukup Kurang' => 'danger', 'Kurang' => 'danger', 'Sangat Kurang' => 'dark',
];
?>
<section id="breadcrumbs" class="breadcrumbs">
    <div class="container">
        <div class="d-flex justify-content-between align-items-center">
            <h2><?= $isEdit ? 'Edit Penilaian Kinerja' : 'Tambah Penilaian Kinerja' ?></h2>
            <nav aria-label="breadcrumb"><ol class="breadcrumb"><li><a href="<?= url('dashboard') ?>">Home</a></li><li><a href="<?= url('kinerja') ?>">Kinerja</a></li><li aria-current="page"><?= $isEdit ? 'Edit' : 'Tambah' ?></li></ol></nav>
        </div>
    </div>
</section>

<main class="container mt-4">
    <section id="tambah-penilaian">
        <h2 class="mb-4"><?= $isEdit ? 'Edit Penilaian — ' . e($periode ?? '') : 'Tambah Penilaian Kinerja Baru' ?></h2>
        <?php if (!empty($kinerja_error)): ?><div class="alert alert-danger"><?= e($kinerja_error) ?></div><?php endif; ?>
        <?php if (!empty($pesan)): ?><div class="alert alert-info"><?= e($pesan) ?></div><?php endif; ?>

        <form action="<?= $isEdit ? url('kinerja/update/' . (int) ($kinerja_id ?? 0)) : url('kinerja') ?>" method="post">
            <?= csrf_field() ?>

            <?php if ($isEdit): ?>
            <div class="alert alert-secondary py-2">
                <i class="bi bi-info-circle me-1"></i>
                Periode <strong><?= e($periode ?? '') ?></strong> terkunci — yang diubah hanya nilai & saran.
            </div>
            <?php else: ?>
            <div class="mb-3">
                <label for="id_karyawan" class="form-label">Karyawan:</label>
                <select id="id_karyawan" name="id_karyawan" class="form-select" required>
                    <option value="">— Pilih karyawan —</option>
                    <?php
                    $oldKar = (string) old('id_karyawan', (string) ($karyawan_terpilih ?? ''));
                    foreach ($karyawan as $k):
                    ?>
                        <option value="<?= e($k['id_karyawan']) ?>" <?= $oldKar === (string) $k['id_karyawan'] ? 'selected' : '' ?>><?= e($k['id_karyawan']) ?> - <?= e($k['nama']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="row g-3 mb-3">
                <div class="col-md-6">
                    <label for="bulan" class="form-label">Bulan:</label>
                    <select id="bulan" name="bulan" class="form-select" required>
                        <?php $oldBln = (string) old('bulan', (string) ($bulan_terpilih ?? '')); ?>
                        <?php foreach ($bulan_options as $num => $nama): ?>
                            <option value="<?= $num ?>" <?= $oldBln !== '' ? ((string) $num === $oldBln ? 'selected' : '') : ((int) $num === 1 ? 'selected' : '') ?>><?= e($nama) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-6">
                    <label for="tahun" class="form-label">Tahun:</label>
                    <input type="number" id="tahun" name="tahun" class="form-control" min="2000" max="<?= (int) date('Y') + 1 ?>" value="<?= e((string) old('tahun', (string) ($tahun ?? date('Y')))) ?>" required>
                </div>
            </div>
            <?php endif; ?>

            <div class="mb-3">
                <label for="penilaian" class="form-label">Penilaian Kinerja: <strong id="nilaiLabel"><?= (int) ($penilaian ?? 0) ?: (int) old('penilaian', '0') ?></strong></label>
                <div class="d-flex flex-wrap align-items-center gap-3">
                    <div class="input-group" style="max-width:130px;">
                        <input type="number" id="penilaian" name="penilaian" min="1" max="100"
                               value="<?= (int) old('penilaian', (string) ($penilaian ?? 1)) ?: 1 ?>" required>
                        <span class="input-group-text">/100</span>
                    </div>
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" id="autoNilai" <?= ($isEdit || old('penilaian') !== '') ? '' : 'checked' ?>>
                        <label class="form-check-label" for="autoNilai">Otomatis dari presensi absensi</label>
                    </div>
                </div>
                <div class="d-flex justify-content-between align-items-center mt-1">
                    <small class="text-muted">1 – 100 · otomatis = presensi dibulatkan (min 1, maks 100); centang ulang untuk mode manual</small>
                    <span id="kategoriPreview" class="badge bg-secondary fs-6">—</span>
                </div>
            </div>
            <div class="mb-3">
                <label for="saran_rekomendasi" class="form-label">Saran dan Rekomendasi:</label>
                <textarea id="saran_rekomendasi" name="saran_rekomendasi" class="form-control" rows="4" required placeholder="Catatan evaluasi / rekomendasi pengembangan..."><?= e((string) old('saran_rekomendasi', (string) ($saran ?? ''))) ?></textarea>
            </div>
            <?php
            $tun = $tunjangan ?? ['persen' => 0.0, 'besaran' => 0, 'nominal' => 0];
            $canNominal = !empty($canEditNominal);
            ?>
            <div class="row g-3 mb-3">
                <div class="col-md-4">
                    <label for="persen_absensi" class="form-label">Presensi Absensi:</label>
                    <div class="input-group">
                        <input type="text" id="persen_absensi" class="form-control text-end" value="<?= e(rtrim(rtrim(number_format((float) ($tun['persen'] ?? 0), 1, ',', '.'), '0'), ',')) ?>" readonly aria-readonly="true">
                        <span class="input-group-text">%</span>
                    </div>
                    <div class="form-text">Hadir ÷ hari kerja bulan tsb (modul Absensi).</div>
                </div>
                <div class="col-md-4">
                    <label for="besaran_tunjangan" class="form-label">Besaran Tunjangan (Rp):</label>
                    <div class="input-group">
                        <span class="input-group-text">Rp</span>
                        <input type="text" id="besaran_tunjangan" name="besaran_tunjangan" class="form-control text-end" inputmode="numeric"
                               value="<?= e((string) old('besaran_tunjangan', (int) ($tun['besaran'] ?? 0) > 0 ? number_format((int) $tun['besaran'], 0, ',', '.') : '')) ?>"
                               placeholder="0" <?= $canNominal ? '' : 'readonly' ?>>
                    </div>
                    <?php if ($canNominal): ?>
                        <div class="form-text">Default dari <a href="<?= url('pengaturan') ?>">Pengaturan Situs</a> — CEO dapat menimpa per penilaian; kosongkan untuk ikut pengaturan global.</div>
                    <?php else: ?>
                        <div class="form-text text-warning-emphasis"><i class="bi bi-lock me-1"></i>Besaran terkunci — hanya CEO yang dapat mengubahnya (via Pengaturan atau override di sini).</div>
                    <?php endif; ?>
                </div>
                <div class="col-md-4">
                    <label for="nominal_kinerja" class="form-label">Nominal Kinerja (Rp):</label>
                    <div class="input-group">
                        <span class="input-group-text">Rp</span>
                        <input type="text" id="nominal_kinerja" class="form-control text-end fw-semibold" value="<?= e((string) old('nominal_kinerja', (int) ($tun['nominal'] ?? 0) > 0 ? number_format((int) $tun['nominal'], 0, ',', '.') : '0')) ?>" readonly aria-readonly="true">
                    </div>
                    <div class="form-text">= Presensi × Besaran, dihitung otomatis.</div>
                </div>
            </div>
            <div id="dupWarning" class="border border-warning rounded p-2 mb-3 d-none" role="alert">
                <i class="bi bi-exclamation-triangle text-warning me-1"></i>
                <span id="dupWarningText" class="text-warning-emphasis"></span>
            </div>
            <button type="submit" class="btn btn-primary me-2"><?= $isEdit ? 'Simpan Perubahan' : 'Tambah Penilaian Kinerja' ?></button>
            <a href="<?= url('kinerja') ?>" class="btn btn-secondary">Kembali</a>
        </form>
    </section>
</main>

<script>
(function () {
    var numInp = document.getElementById('penilaian');
    var autoChk = document.getElementById('autoNilai');
    var label = document.getElementById('nilaiLabel');
    var prev = document.getElementById('kategoriPreview');
    var katMap = <?= json_encode($katMap, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) ?>;
    var lastPresen = <?= json_encode((float) ($tun['persen'] ?? 0), JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) ?>;
    function kategoriNilai(v) {
        v = parseInt(v, 10) || 0;
        if (v >= 81) return 'Sangat Baik';
        if (v >= 61) return 'Baik';
        if (v >= 51) return 'Cukup Baik';
        if (v >= 41) return 'Cukup Kurang';
        if (v >= 21) return 'Kurang';
        if (v >= 1)  return 'Sangat Kurang';
        return '';
    }
    function render() {
        var v = parseInt(numInp.value, 10) || 0;
        label.textContent = v;
        var k = kategoriNilai(v);
        prev.textContent = k || '—';
        prev.className = 'badge fs-6 ' + (katMap[k] ? 'bg-' + katMap[k] : 'bg-secondary');
    }
    // Mode otomatis: nilai = presensi absensi dibulatkan (min 1, maks 100).
    function applyAuto() {
        if (!autoChk.checked) { render(); return; }
        var v = Math.min(100, Math.max(1, Math.round(lastPresen || 0)));
        numInp.value = v;
        render();
    }
    numInp.addEventListener('input', function () {
        if (autoChk.checked) { autoChk.checked = false; } // ketik manual = lepas mode otomatis
        render();
    });
    autoChk.addEventListener('change', applyAuto);
    applyAuto();

    // Komponen tunjangan kinerja: presensi (readonly, dari server/API),
    // besaran (editable CEO), nominal = presensi% × besaran (readonly, live).
    var persenInp = document.getElementById('persen_absensi');
    var besInp = document.getElementById('besaran_tunjangan');
    var nomOut = document.getElementById('nominal_kinerja');

    function angka(el) { return parseInt(String(el.value || '').replace(/\D/g, ''), 10) || 0; }
    function fmtNum(n) { return n > 0 ? n.toLocaleString('id-ID') : '0'; }
    function hitungNominal() {
        var persen = parseFloat(String(persenInp.value || '').replace(/\./g, '').replace(',', '.')) || 0;
        var besaran = angka(besInp);
        var nominal = besaran > 0 ? Math.round(Math.min(100, Math.max(0, persen)) / 100 * besaran) : 0;
        nomOut.value = fmtNum(nominal);
    }
    if (besInp) {
        if (!besInp.readOnly) {
            besInp.addEventListener('input', function () {
                var digits = this.value.replace(/\D/g, '').slice(0, 10);
                this.value = digits === '' ? '' : parseInt(digits, 10).toLocaleString('id-ID');
                hitungNominal();
            });
        }
        hitungNominal();
    }
    // Terapkan komponen tunjangan dari respons API/server.
    function terapkanTunjangan(d) {
        if (!d) return;
        if (d.persen_absensi != null) {
            lastPresen = parseFloat(d.persen_absensi) || 0;
            persenInp.value = String(d.persen_absensi).replace('.', ',');
        }
        if (d.besaran != null) {
            besInp.value = d.besaran > 0 ? Number(d.besaran).toLocaleString('id-ID') : '';
        }
        hitungNominal();
        applyAuto();
    }

    // Cek duplikasi karyawan+bulan+tahun (mode tambah saja — edit terkunci periodenya)
    var karSel = document.getElementById('id_karyawan');
    var blnSel = document.getElementById('bulan');
    var thnInp = document.getElementById('tahun');
    var warn = document.getElementById('dupWarning');
    var warnText = document.getElementById('dupWarningText');
    if (!karSel || !blnSel || !thnInp) return;
    var timer = null;
    function cekDuplikat() {
        var id = karSel.value, bln = blnSel.value, thn = thnInp.value;
        if (!id || !bln || !thn) { warn.classList.add('d-none'); return; }
        var url = '<?= url('api/kinerja') ?>?id_karyawan=' + encodeURIComponent(id)
                + '&bulan=' + encodeURIComponent(bln) + '&tahun=' + encodeURIComponent(thn);
        fetch(url, { headers: { 'Accept': 'application/json' } })
            .then(function (r) { return r.json(); })
            .then(function (d) {
                terapkanTunjangan(d);
                if (d && d.ada) {
                    warnText.textContent = 'Penilaian untuk periode ini sudah ada (nilai ' + d.penilaian
                        + ', ' + (d.kategori || '-') + ') — menyimpan akan MEMPERBARUI data tersebut.';
                    warn.classList.remove('d-none');
                } else {
                    warn.classList.add('d-none');
                }
            })
            .catch(function () { warn.classList.add('d-none'); });
    }
    [karSel, blnSel, thnInp].forEach(function (el) {
        el.addEventListener('change', function () {
            clearTimeout(timer); timer = setTimeout(cekDuplikat, 250);
        });
    });
    cekDuplikat();
})();
</script>
