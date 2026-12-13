<?php
/** Partial: form filter bulan/tahun (GET). Variabel: $bulan, $tahun, $action */
$action = $action ?? url('laporan');
?>
<form method="get" action="<?= e($action) ?>" class="row g-2 mb-4">
    <div class="col-md-4">
        <label for="bulan" class="form-label">Pilih Bulan:</label>
        <select id="bulan" name="bulan" class="form-select">
            <?php for ($i = 1; $i <= 12; $i++): ?>
                <option value="<?= $i ?>" <?= $i === (int) $bulan ? 'selected' : '' ?>><?= e(date('F', mktime(0, 0, 0, $i, 1))) ?></option>
            <?php endfor; ?>
        </select>
    </div>
    <div class="col-md-4">
        <label for="tahun" class="form-label">Pilih Tahun:</label>
        <select id="tahun" name="tahun" class="form-select">
            <?php $ys = (int) date('Y'); for ($i = $ys; $i >= $ys - 10; $i--): ?>
                <option value="<?= $i ?>" <?= $i === (int) $tahun ? 'selected' : '' ?>><?= $i ?></option>
            <?php endfor; ?>
        </select>
    </div>
    <div class="col-md-4 d-flex align-items-end">
        <button type="submit" class="btn btn-primary">Tampilkan</button>
    </div>
</form>
