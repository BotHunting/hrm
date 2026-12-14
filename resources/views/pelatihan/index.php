<section id="breadcrumbs" class="breadcrumbs">
    <div class="container">
        <div class="d-flex justify-content-between align-items-center">
            <h2>Pelatihan<?= !empty($modeKaryawan) && !empty($namaSendiri) ? ' — ' . e($namaSendiri) : '' ?></h2>
            <nav aria-label="breadcrumb"><ol class="breadcrumb"><li><a href="<?= url('dashboard') ?>">Home</a></li><li aria-current="page">Pelatihan</li></ol></nav>
        </div>
    </div>
</section>

<div class="container action-bar d-flex flex-wrap gap-2 mb-3">
    <?php if (($jabatan ?? '') !== 'karyawan'): ?>
        <a href="<?= url('pelatihan/tambah') ?>" class="btn btn-primary"><i class="bi bi-plus-lg me-1"></i>Tambah Pelatihan</a>
        <a href="<?= url('pelatihan/penilaian') ?>" class="btn btn-outline-primary">Penilaian</a>
    <?php endif; ?>
</div>

<main class="container mt-4">
    <?php if (!empty($modeKaryawan)): ?>
    <section id="daftar-pelatihan" class="mt-4 js-live-scope">
        <h2>Riwayat Pelatihan Saya</h2>
        <?php if (!empty($pesan)): ?><div class="alert alert-info"><?= e($pesan) ?></div><?php endif; ?>
        <div class="toolbar">
            <div class="search-box">
                <i class="bi bi-search"></i>
                <input type="search" class="form-control js-live-search" placeholder="Cari pelatihan, lokasi..." aria-label="Cari pelatihan">
            </div>
            <form method="get" action="<?= url('pelatihan') ?>" class="d-flex align-items-center gap-2">
                <label for="filter-tahun" class="form-label mb-0 text-nowrap">Tahun:</label>
                <select id="filter-tahun" name="tahun" class="form-select form-select-sm" style="width:auto;" onchange="this.form.submit()">
                    <option value="0" <?= empty($tahunTerpilih) ? 'selected' : '' ?>>Semua Tahun</option>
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
                        <th>Nama Pelatihan</th>
                        <th>Periode</th>
                        <th>Lokasi</th>
                        <th class="text-center">Durasi</th>
                        <th class="text-center">Nilai</th>
                        <th class="text-end">Honor</th>
                        <th class="text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($riwayat as $p): ?>
                    <tr>
                        <td class="fw-semibold"><?= e($p['nama_pelatihan']) ?></td>
                        <td class="text-nowrap"><?= e($p['tanggal_mulai']) ?> s.d. <?= e($p['tanggal_selesai']) ?></td>
                        <td><?= e($p['lokasi']) ?></td>
                        <td class="text-center text-nowrap"><?= e($p['durasi']) ?> jam</td>
                        <td class="text-center">
                            <?php if ($p['nilai'] !== null && $p['nilai'] !== ''): ?>
                                <span class="badge bg-info text-dark"><?= e($p['nilai']) ?></span>
                            <?php else: ?>
                                <span class="badge bg-secondary">Belum dinilai</span>
                            <?php endif; ?>
                        </td>
                        <td class="text-end text-nowrap">
                            <?php if ($p['honor_pelatihan'] !== null && (float) $p['honor_pelatihan'] > 0): ?>
                                Rp <?= e(number_format((float) $p['honor_pelatihan'], 0, ',', '.')) ?>
                            <?php else: ?>-
                            <?php endif; ?>
                        </td>
                        <td class="col-action text-end">
                            <button type="button" class="btn btn-info btn-sm btn-detail"
                                    data-id="<?= (int) $p['id_peserta'] ?>"
                                    data-bs-toggle="modal" data-bs-target="#modalDetail">
                                <i class="bi bi-list-ul me-1"></i>Detail
                            </button>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                    <?php if (empty($riwayat)): ?>
                        <tr><td colspan="7" class="text-center text-muted">Belum ada riwayat pelatihan<?= !empty($tahunTerpilih) ? ' pada tahun ' . (int) $tahunTerpilih : '' ?>.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </section>

    <div class="modal fade" id="modalDetail" tabindex="-1" aria-labelledby="modalDetailLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="modalDetailLabel"><i class="bi bi-mortarboard me-2"></i>Detail Pelatihan</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>
                <div class="modal-body">
                    <h6 id="md-nama" class="mb-3"></h6>
                    <table class="table table-sm">
                        <tbody>
                            <tr><th style="width:40%">Periode</th><td id="md-periode"></td></tr>
                            <tr><th>Lokasi</th><td id="md-lokasi"></td></tr>
                            <tr><th>Durasi</th><td id="md-durasi"></td></tr>
                            <tr><th>Biaya Program</th><td id="md-biaya"></td></tr>
                            <tr><th>Nilai</th><td id="md-nilai"></td></tr>
                            <tr><th>Honor Diterima</th><td id="md-honor" class="fw-semibold"></td></tr>
                        </tbody>
                    </table>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Tutup</button>
                </div>
            </div>
        </div>
    </div>

    <script>
    (function () {
        var data = <?= json_encode(array_column($riwayat, null, 'id_peserta'), JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) ?>;
        var el = function (id) { return document.getElementById(id); };
        function esc(s) {
            return String(s == null ? '' : s).replace(/[&<>"']/g, function (c) {
                return {'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[c];
            });
        }
        function rp(n) {
            return 'Rp ' + Number(n || 0).toLocaleString('id-ID');
        }
        document.querySelectorAll('.btn-detail').forEach(function (btn) {
            btn.addEventListener('click', function () {
                var d = data[btn.getAttribute('data-id')] || {};
                el('md-nama').textContent = d.nama_pelatihan || '-';
                el('md-periode').textContent = (d.tanggal_mulai || '') + ' s.d. ' + (d.tanggal_selesai || '');
                el('md-lokasi').textContent = d.lokasi || '-';
                el('md-durasi').textContent = (d.durasi || 0) + ' jam';
                el('md-biaya').textContent = rp(d.biaya_peserta !== undefined ? d.biaya_peserta : d.biaya);
                el('md-nilai').innerHTML = (d.nilai !== null && d.nilai !== undefined && d.nilai !== '')
                    ? '<span class="badge bg-info text-dark">' + esc(d.nilai) + '</span>'
                    : '<span class="badge bg-secondary">Belum dinilai</span>';
                el('md-honor').textContent = (d.honor_pelatihan !== null && Number(d.honor_pelatihan) > 0) ? rp(d.honor_pelatihan) : '-';
            });
        });
    })();
    </script>
    <?php else: ?>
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
                        <th class="text-end">Aksi</th>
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
                        <td class="col-action text-end"><a href="<?= url('pelatihan/edit/' . $p['id_pelatihan']) ?>" class="btn btn-info btn-sm">Edit</a>
                            <a href="<?= url('pelatihan/hapus/' . $p['id_pelatihan']) ?>" class="btn btn-danger btn-sm" data-confirm-post="<?= url('pelatihan/hapus/' . $p['id_pelatihan']) ?>" data-confirm-title="Hapus Pelatihan" data-confirm-message="Apakah Anda yakin ingin menghapus pelatihan <?= e($p['nama_pelatihan']) ?>?" data-confirm-ok="Ya, Hapus">Hapus</a>
                            <a href="<?= url('pelatihan/ikuti/' . $p['id_pelatihan']) ?>" class="btn btn-primary btn-sm">Ikuti</a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                    <?php if (empty($pelatihan)): ?>
                        <tr><td colspan="9" class="text-center text-muted">Belum ada data pelatihan.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </section>
    <?php endif; ?>
</main>

<?php if (empty($modeKaryawan)): ?>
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
                <a href="#" id="mp-link-ikuti" class="btn btn-primary btn-sm">Kelola Peserta</a>
                <a href="<?= url('pelatihan/penilaian') ?>" class="btn btn-outline-primary btn-sm">Penilaian</a>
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
<?php endif; ?>
