<section id="breadcrumbs" class="breadcrumbs">
    <div class="container">
        <div class="d-flex justify-content-between align-items-center">
            <h2>Manajemen Pelatihan</h2>
            <nav aria-label="breadcrumb"><ol class="breadcrumb"><li><a href="<?= url('dashboard') ?>">Home</a></li><li aria-current="page">Pelatihan</li></ol></nav>
        </div>
    </div>
</section>

<div class="container action-bar d-flex flex-wrap gap-2 mb-3">
    <?php if ($jabatan !== 'karyawan'): ?>
        <a href="<?= url('pelatihan/tambah') ?>" class="btn btn-primary"><i class="bi bi-plus-lg me-1"></i>Tambah Pelatihan</a>
        <a href="<?= url('pelatihan/penilaian') ?>" class="btn btn-outline-primary">Penilaian</a>
    <?php endif; ?>
</div>

<main class="container mt-4">
    <section id="daftar-pelatihan" class="mt-4 js-live-scope">
        <h2>Daftar Pelatihan</h2>
        <?php if (!empty($pesan)): ?><div class="alert alert-info"><?= e($pesan) ?></div><?php endif; ?>
        <div class="toolbar">
            <div class="search-box">
                <i class="bi bi-search"></i>
                <input type="search" class="form-control js-live-search" placeholder="Cari pelatihan, lokasi, peserta..." aria-label="Cari pelatihan">
            </div>
        </div>
        <div class="js-live-empty empty-state d-none">
            <i class="bi bi-search"></i>
            <p>Tidak ada data yang cocok dengan pencarian.</p>
        </div>
        <div class="table-responsive">
            <table class="table">
                <thead>
                    <tr>
                        <th>ID Pelatihan</th>
                        <th>Nama Pelatihan</th>
                        <th>Tanggal Mulai</th>
                        <th>Tanggal Selesai</th>
                        <th>Lokasi</th>
                        <th>Durasi (jam)</th>
                        <th class="text-end">Biaya</th>
                        <th>Peserta</th>
                        <?php if ($jabatan !== 'karyawan'): ?><th class="text-end">Aksi</th><?php endif; ?>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($pelatihan as $p):
                        $peserta = $pesertaMap[(int) $p['id_pelatihan']] ?? [];
                        $namaPeserta = implode(', ', array_map(fn($ps) => (string) $ps['nama'], $peserta));
                    ?>
                    <tr>
                        <td><?= e($p['id_pelatihan']) ?></td>
                        <td><?= e($p['nama_pelatihan']) ?></td>
                        <td><?= e($p['tanggal_mulai']) ?></td>
                        <td><?= e($p['tanggal_selesai']) ?></td>
                        <td><?= e($p['lokasi']) ?></td>
                        <td><?= e($p['durasi']) ?></td>
                        <td class="text-end text-nowrap">Rp <?= e(number_format((float) $p['biaya'], 0, ',', '.')) ?></td>
                        <td>
                            <button type="button" class="btn btn-sm <?= count($peserta) > 0 ? 'btn-outline-primary' : 'btn-outline-secondary' ?> btn-peserta"
                                    data-id="<?= (int) $p['id_pelatihan'] ?>"
                                    data-bs-toggle="modal" data-bs-target="#modalPeserta">
                                <i class="bi bi-people me-1"></i><?= count($peserta) ?> Peserta
                            </button>
                            <span class="visually-hidden"><?= e($namaPeserta) ?></span>
                        </td>
                        <?php if ($jabatan !== 'karyawan'): ?>
                        <td class="col-action text-end"><a href="<?= url('pelatihan/edit/' . $p['id_pelatihan']) ?>" class="btn btn-info btn-sm">Edit</a>
                            <a href="<?= url('pelatihan/hapus/' . $p['id_pelatihan']) ?>" class="btn btn-danger btn-sm" data-confirm-post="<?= url('pelatihan/hapus/' . $p['id_pelatihan']) ?>" data-confirm-title="Hapus Pelatihan" data-confirm-message="Apakah Anda yakin ingin menghapus pelatihan <?= e($p['nama_pelatihan']) ?>?" data-confirm-ok="Ya, Hapus">Hapus</a>
                            <a href="<?= url('pelatihan/ikuti/' . $p['id_pelatihan']) ?>" class="btn btn-primary btn-sm">Ikuti</a>
                        </td>
                        <?php endif; ?>
                    </tr>
                    <?php endforeach; ?>
                    <?php if (empty($pelatihan)): ?>
                        <tr><td colspan="<?= $jabatan !== 'karyawan' ? 9 : 8 ?>" class="text-center text-muted">Belum ada data pelatihan.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </section>
</main>

<div class="modal fade" id="modalPeserta" tabindex="-1" aria-labelledby="modalPesertaLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="modalPesertaLabel"><i class="bi bi-people me-2"></i>Daftar Peserta</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>
            <div class="modal-body">
                <h6 id="mp-nama" class="mb-1"></h6>
                <p id="mp-meta" class="text-muted small mb-3"></p>
                <ul id="mp-daftar" class="list-group list-group-flush"></ul>
                <p id="mp-kosong" class="text-muted text-center d-none mb-0">Belum ada peserta terdaftar.</p>
            </div>
            <div class="modal-footer">
                <?php if ($jabatan !== 'karyawan'): ?>
                <a href="#" id="mp-link-ikuti" class="btn btn-primary btn-sm">Kelola Peserta</a>
                <a href="<?= url('pelatihan/penilaian') ?>" class="btn btn-outline-primary btn-sm">Penilaian</a>
                <?php endif; ?>
                <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Tutup</button>
            </div>
        </div>
    </div>
</div>

<script>
(function () {
    var data = <?= json_encode(array_column($pelatihan, null, 'id_pelatihan'), JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) ?>;
    var peserta = <?= json_encode($pesertaMap, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) ?>;
    var mpNama = document.getElementById('mp-nama');
    var mpMeta = document.getElementById('mp-meta');
    var mpDaftar = document.getElementById('mp-daftar');
    var mpKosong = document.getElementById('mp-kosong');
    var mpLinkIkuti = document.getElementById('mp-link-ikuti');

    document.querySelectorAll('.btn-peserta').forEach(function (btn) {
        btn.addEventListener('click', function () {
            var id = btn.getAttribute('data-id');
            var p = data[id] || {};
            var list = peserta[id] || [];
            mpNama.textContent = p.nama_pelatihan || 'Pelatihan #' + id;
            mpMeta.textContent = (p.tanggal_mulai || '') + ' s.d. ' + (p.tanggal_selesai || '') +
                (p.lokasi ? ' — ' + p.lokasi : '');
            mpDaftar.innerHTML = '';
            list.forEach(function (ps) {
                var li = document.createElement('li');
                li.className = 'list-group-item d-flex justify-content-between align-items-center px-0';
                var nama = document.createElement('span');
                nama.textContent = ps.nama || ('Karyawan #' + ps.id_karyawan);
                li.appendChild(nama);
                if (ps.nilai !== null && ps.nilai !== undefined && ps.nilai !== '') {
                    var badge = document.createElement('span');
                    badge.className = 'badge bg-info text-dark';
                    badge.textContent = 'Nilai ' + ps.nilai;
                    li.appendChild(badge);
                }
                mpDaftar.appendChild(li);
            });
            mpKosong.classList.toggle('d-none', list.length > 0);
            if (mpLinkIkuti) mpLinkIkuti.href = '<?= url('pelatihan/ikuti') ?>/' + id;
        });
    });
})();
</script>
