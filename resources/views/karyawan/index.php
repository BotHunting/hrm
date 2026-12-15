<?php
$totalKaryawan = count($karyawan);
$jabatanUnik = [];
foreach ($karyawan as $k) {
    $j = trim((string) ($k['jabatan'] ?? ''));
    if ($j !== '' && !in_array($j, $jabatanUnik, true)) {
        $jabatanUnik[] = $j;
    }
}
sort($jabatanUnik, SORT_NATURAL | SORT_FLAG_CASE);
$rp = static fn($n) => 'Rp ' . number_format((float) $n, 0, ',', '.');
?>
<section id="breadcrumbs" class="breadcrumbs">
    <div class="container">
        <div class="d-flex justify-content-between align-items-center">
            <h2>Manajemen Karyawan</h2>
            <nav aria-label="breadcrumb"><ol class="breadcrumb"><li><a href="<?= url('dashboard') ?>">Home</a></li><li aria-current="page">Karyawan</li></ol></nav>
        </div>
    </div>
</section>

<div class="container action-bar d-flex flex-wrap gap-2 mb-3">
    <a href="<?= url('karyawan/tambah') ?>" class="btn btn-primary"><i class="bi bi-plus-lg me-1"></i>Tambah Karyawan</a>
</div>

<main id="main">
    <section id="team" class="team js-live-scope">
        <?php if (!empty($pesan)): ?><div class="alert alert-info text-center"><?= e($pesan) ?></div><?php endif; ?>
        <div class="container">
            <div class="toolbar">
                <div class="search-box">
                    <i class="bi bi-search"></i>
                    <input type="search" class="form-control js-live-search" placeholder="Cari nama, ID karyawan, jabatan, email, alamat..." aria-label="Cari karyawan">
                </div>
                <select class="form-select km-filter-jabatan" data-live-filter="jabatan" aria-label="Filter jabatan" style="max-width: 220px;">
                    <option value="">Semua Jabatan</option>
                    <?php foreach ($jabatanUnik as $j): ?>
                        <option value="<?= e($j) ?>"><?= e($j) ?></option>
                    <?php endforeach; ?>
                </select>
                <div class="btn-group km-view-toggle" role="group" aria-label="Mode tampilan">
                    <button type="button" class="btn btn-outline-primary btn-sm" data-view="grid"><i class="bi bi-grid-3x3-gap me-1"></i>Grid</button>
                    <button type="button" class="btn btn-outline-primary btn-sm" data-view="table"><i class="bi bi-table me-1"></i>Tabel</button>
                </div>
                <span class="text-muted small ms-auto" id="kmCounter" data-live-count>Menampilkan <?= $totalKaryawan ?> dari <?= $totalKaryawan ?> karyawan</span>
            </div>
            <div class="js-live-empty empty-state d-none">
                <i class="bi bi-search"></i>
                <p>Tidak ada karyawan yang cocok dengan pencarian atau filter.</p>
            </div>

            <!-- Mode Grid (Kartu) -->
            <div class="row" id="kmGrid">
                <?php foreach ($karyawan as $k):
                    $foto = \App\Models\Karyawan::fotoUrl($k);
                ?>
                    <div class="col-md-6 col-xl-4 mt-4 js-live-card" data-f-jabatan="<?= e($k['jabatan']) ?>"
                         data-km-nama="<?= e($k['nama']) ?>"
                         data-km-jabatan="<?= e($k['jabatan']) ?>"
                         data-km-id="<?= e($k['id_karyawan']) ?>"
                         data-km-jk="<?= e($k['jenis_kelamin']) ?>"
                         data-km-tgl="<?= e($k['tanggal_lahir']) ?>"
                         data-km-status="<?= e($k['status']) ?>"
                         data-km-telp="<?= e($k['telepon']) ?>"
                         data-km-email="<?= e($k['email']) ?>"
                         data-km-alamat="<?= e($k['alamat']) ?>"
                         data-km-gaji="<?= $rp($k['gaji_harian']) ?>"
                         data-km-upah="<?= $rp($k['upah']) ?>"
                         data-km-foto="<?= url($foto) ?>"
                         data-km-edit="<?= url('karyawan/edit/' . $k['id_karyawan']) ?>">
                        <div class="km-card">
                            <img src="<?= url($foto) ?>" class="km-card-img" alt="Foto <?= e($k['nama']) ?>" loading="lazy"
                                 onerror="this.onerror=null;this.src='<?= url('assets/img/pp/pp.jpg') ?>'">
                            <div class="km-card-body">
                                <h4 class="km-card-name js-km-detail"><?= e($k['nama']) ?></h4>
                                <span class="km-badge-jabatan"><?= e($k['jabatan']) ?></span>
                                <div class="km-meta">
                                    <div><i class="bi bi-person-badge me-1"></i>ID <?= e($k['id_karyawan']) ?></div>
                                    <div><i class="bi bi-telephone me-1"></i><?= e($k['telepon']) ?></div>
                                    <div class="text-truncate"><i class="bi bi-envelope me-1"></i><?= e($k['email']) ?></div>
                                </div>
                                <div class="km-gaji">
                                    <div class="d-flex justify-content-between"><span class="text-muted">Gaji Harian</span><strong class="text-nowrap"><?= $rp($k['gaji_harian']) ?></strong></div>
                                    <div class="d-flex justify-content-between"><span class="text-muted">Upah / Bulan</span><strong class="text-nowrap"><?= $rp($k['upah']) ?></strong></div>
                                </div>
                                <div class="km-actions">
                                    <button type="button" class="btn btn-info btn-sm js-km-detail"><i class="bi bi-eye me-1"></i>Detail</button>
                                    <a href="<?= url('karyawan/edit/' . $k['id_karyawan']) ?>" class="btn btn-warning btn-sm"><i class="bi bi-pencil me-1"></i>Edit</a>
                                    <a href="<?= url('karyawan/hapus/' . $k['id_karyawan']) ?>" class="btn btn-danger btn-sm"
                                       data-confirm-post="<?= url('karyawan/hapus/' . $k['id_karyawan']) ?>"
                                       data-confirm-title="Hapus Karyawan"
                                       data-confirm-message="Apakah Anda yakin ingin menghapus karyawan <?= e($k['nama']) ?>? Tindakan ini tidak dapat dibatalkan."
                                       data-confirm-ok="Ya, Hapus"><i class="bi bi-trash me-1"></i>Hapus</a>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>

            <!-- Mode Tabel -->
            <div class="table-responsive d-none" id="kmTable">
                <table class="table table-striped align-middle">
                    <thead>
                        <tr>
                            <th>Foto</th>
                            <th>ID Karyawan</th>
                            <th>Nama</th>
                            <th>Jabatan</th>
                            <th>Kontak</th>
                            <th class="text-end">Upah / Gaji Harian</th>
                            <th class="text-end">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($karyawan as $k):
                            $foto = \App\Models\Karyawan::fotoUrl($k);
                        ?>
                            <tr data-f-jabatan="<?= e($k['jabatan']) ?>"
                                data-km-nama="<?= e($k['nama']) ?>"
                                data-km-jabatan="<?= e($k['jabatan']) ?>"
                                data-km-id="<?= e($k['id_karyawan']) ?>"
                                data-km-jk="<?= e($k['jenis_kelamin']) ?>"
                                data-km-tgl="<?= e($k['tanggal_lahir']) ?>"
                                data-km-status="<?= e($k['status']) ?>"
                                data-km-telp="<?= e($k['telepon']) ?>"
                                data-km-email="<?= e($k['email']) ?>"
                                data-km-alamat="<?= e($k['alamat']) ?>"
                                data-km-gaji="<?= $rp($k['gaji_harian']) ?>"
                                data-km-upah="<?= $rp($k['upah']) ?>"
                                data-km-foto="<?= url($foto) ?>"
                                data-km-edit="<?= url('karyawan/edit/' . $k['id_karyawan']) ?>">
                                <td><img src="<?= url($foto) ?>" class="km-avatar" alt="<?= e($k['nama']) ?>" loading="lazy"
                                         onerror="this.onerror=null;this.src='<?= url('assets/img/pp/pp.jpg') ?>'"></td>
                                <td class="text-nowrap"><?= e($k['id_karyawan']) ?></td>
                                <td><a href="#" class="km-link js-km-detail fw-semibold"><?= e($k['nama']) ?></a></td>
                                <td><span class="badge text-bg-light border"><?= e($k['jabatan']) ?></span></td>
                                <td class="text-nowrap">
                                    <div class="small"><i class="bi bi-telephone me-1"></i><?= e($k['telepon']) ?></div>
                                    <div class="small text-muted text-truncate" style="max-width:220px;"><?= e($k['email']) ?></div>
                                </td>
                                <td class="text-end text-nowrap">
                                    <div class="small text-muted">Harian <?= $rp($k['gaji_harian']) ?></div>
                                    <div class="fw-semibold"><?= $rp($k['upah']) ?>/bln</div>
                                </td>
                                <td class="col-action text-end">
                                    <div class="d-inline-flex flex-wrap justify-content-end gap-1">
                                        <button type="button" class="btn btn-info btn-sm js-km-detail"><i class="bi bi-eye me-1"></i>Detail</button>
                                        <a href="<?= url('karyawan/edit/' . $k['id_karyawan']) ?>" class="btn btn-warning btn-sm"><i class="bi bi-pencil me-1"></i>Edit</a>
                                        <a href="<?= url('karyawan/hapus/' . $k['id_karyawan']) ?>" class="btn btn-danger btn-sm"
                                           data-confirm-post="<?= url('karyawan/hapus/' . $k['id_karyawan']) ?>"
                                           data-confirm-title="Hapus Karyawan"
                                           data-confirm-message="Apakah Anda yakin ingin menghapus karyawan <?= e($k['nama']) ?>? Tindakan ini tidak dapat dibatalkan."
                                           data-confirm-ok="Ya, Hapus"><i class="bi bi-trash me-1"></i>Hapus</a>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </section>
</main>

<!-- Modal Detail Karyawan -->
<div class="modal fade" id="modalDetailKaryawan" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Detail Karyawan</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>
            <div class="modal-body">
                <div class="d-flex align-items-center gap-3 mb-3">
                    <img id="kmModalFoto" src="<?= url('assets/img/pp/pp.jpg') ?>" alt="Foto" class="km-avatar-lg">
                    <div>
                        <h5 class="mb-1" id="kmModalNama"></h5>
                        <span class="badge text-bg-primary" id="kmModalJabatan"></span>
                        <div class="text-muted small" id="kmModalId"></div>
                    </div>
                </div>
                <dl class="row km-detail-list mb-0">
                    <dt class="col-sm-5">Jenis Kelamin</dt><dd class="col-sm-7" id="kmModalJk"></dd>
                    <dt class="col-sm-5">Tanggal Lahir</dt><dd class="col-sm-7" id="kmModalTgl"></dd>
                    <dt class="col-sm-5">Status</dt><dd class="col-sm-7" id="kmModalStatus"></dd>
                    <dt class="col-sm-5">Telepon</dt><dd class="col-sm-7" id="kmModalTelp"></dd>
                    <dt class="col-sm-5">Email</dt><dd class="col-sm-7 text-break" id="kmModalEmail"></dd>
                    <dt class="col-sm-5">Alamat</dt><dd class="col-sm-7" id="kmModalAlamat"></dd>
                    <dt class="col-sm-5">Gaji Harian</dt><dd class="col-sm-7 fw-semibold" id="kmModalGaji"></dd>
                    <dt class="col-sm-5">Upah / Bulan</dt><dd class="col-sm-7 fw-semibold" id="kmModalUpah"></dd>
                </dl>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                <a href="#" class="btn btn-warning" id="kmModalEdit"><i class="bi bi-pencil me-1"></i>Edit</a>
            </div>
        </div>
    </div>
</div>

<script>
(function () {
    var grid = document.getElementById('kmGrid');
    var table = document.getElementById('kmTable');
    var counter = document.getElementById('kmCounter');
    var btnGrid = document.querySelector('.km-view-toggle [data-view="grid"]');
    var btnTable = document.querySelector('.km-view-toggle [data-view="table"]');
    var KEY = 'km-view-mode';
    var total = <?= (int) $totalKaryawan ?>;

    function setView(mode) {
        var isGrid = mode === 'grid';
        grid.classList.toggle('d-none', !isGrid);
        table.classList.toggle('d-none', isGrid);
        btnGrid.classList.toggle('btn-primary', isGrid);
        btnGrid.classList.toggle('btn-outline-primary', !isGrid);
        btnTable.classList.toggle('btn-primary', !isGrid);
        btnTable.classList.toggle('btn-outline-primary', isGrid);
        try { localStorage.setItem(KEY, mode); } catch (e) {}
        updateCounter();
    }

    function updateCounter() {
        var pane = grid.classList.contains('d-none') ? table : grid;
        var rows = pane.querySelectorAll('.js-live-card, tbody tr');
        var vis = 0;
        rows.forEach(function (r) { if (r.style.display !== 'none') vis++; });
        counter.textContent = 'Menampilkan ' + vis + ' dari ' + total + ' karyawan';
    }

    btnGrid.addEventListener('click', function () { setView('grid'); });
    btnTable.addEventListener('click', function () { setView('table'); });
    document.querySelector('.js-live-scope').addEventListener('hrm:livefilter', updateCounter);

    var saved = 'grid';
    try { saved = localStorage.getItem(KEY) || 'grid'; } catch (e) {}
    setView(saved === 'table' ? 'table' : 'grid');

    // Modal detail — data dibawa via atribut data-km-* pada tombol/nama.
    var modalEl = document.getElementById('modalDetailKaryawan');
    var modal = null;

    document.addEventListener('click', function (e) {
        var btn = e.target.closest('.js-km-detail');
        if (!btn || !modalEl) return;
        if (!modal) modal = new bootstrap.Modal(modalEl);
        var card = btn.closest('.js-live-card, tr') || btn;
        function val(name) { return card.getAttribute('data-km-' + name) || ''; }
        document.getElementById('kmModalFoto').src = val('foto');
        document.getElementById('kmModalNama').textContent = val('nama');
        document.getElementById('kmModalJabatan').textContent = val('jabatan');
        document.getElementById('kmModalId').textContent = 'ID Karyawan: ' + val('id');
        document.getElementById('kmModalJk').textContent = val('jk');
        document.getElementById('kmModalTgl').textContent = val('tgl');
        document.getElementById('kmModalStatus').textContent = val('status');
        document.getElementById('kmModalTelp').textContent = val('telp');
        document.getElementById('kmModalEmail').textContent = val('email');
        document.getElementById('kmModalAlamat').textContent = val('alamat');
        document.getElementById('kmModalGaji').textContent = val('gaji');
        document.getElementById('kmModalUpah').textContent = val('upah');
        var editBtn = document.getElementById('kmModalEdit');
        editBtn.href = val('edit');
        if (e.target.closest('a')) e.preventDefault();
        modal.show();
    });
})();
</script>
