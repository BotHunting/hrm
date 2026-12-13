<?php
/** Partial: form filter bulan/tahun (GET). Variabel: $bulan, $tahun, $action (opsional) */
$action = $action ?? url(ltrim(request_path(), '/'));
$reset  = $action;
?>
<form method="get" action="<?= e($action) ?>" class="row g-2 align-items-end mb-4 p-3 border rounded bg-light">
    <div class="col-6 col-md-3">
        <label for="bulan" class="form-label mb-1">Bulan</label>
        <select id="bulan" name="bulan" class="form-select">
            <?php for ($i = 1; $i <= 12; $i++): ?>
                <option value="<?= $i ?>" <?= $i === (int) $bulan ? 'selected' : '' ?>><?= e(date('F', mktime(0, 0, 0, $i, 1))) ?></option>
            <?php endfor; ?>
        </select>
    </div>
    <div class="col-6 col-md-3">
        <label for="tahun" class="form-label mb-1">Tahun</label>
        <select id="tahun" name="tahun" class="form-select">
            <?php $ys = (int) date('Y'); for ($i = $ys; $i >= $ys - 10; $i--): ?>
                <option value="<?= $i ?>" <?= $i === (int) $tahun ? 'selected' : '' ?>><?= $i ?></option>
            <?php endfor; ?>
        </select>
    </div>
    <div class="col-12 col-md-6 d-flex gap-2">
        <button type="submit" class="btn btn-primary"><i class="bi bi-funnel me-1"></i>Terapkan</button>
        <a href="<?= e($reset) ?>" class="btn btn-outline-secondary">Reset</a>
    </div>
</form>
