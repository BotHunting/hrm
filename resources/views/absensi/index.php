<section id="breadcrumbs" class="breadcrumbs">
    <div class="container">
        <div class="d-flex justify-content-between align-items-center">
            <h2>Manajemen Absensi Karyawan</h2>
            <nav aria-label="breadcrumb"><ol class="breadcrumb"><li><a href="<?= url('dashboard') ?>">Home</a></li><li aria-current="page">Absensi Karyawan</li></ol></nav>
        </div>
    </div>
</section>

<main id="main">
    <div id="tambah-absensi" class="container mt-4 mb-2">
        <div class="d-flex flex-wrap gap-2">
            <a href="<?= url('absensi/masuk') ?>" class="btn btn-primary">Absen Masuk</a>
            <a href="<?= url('absensi/keluar') ?>" class="btn btn-outline-primary">Absen Keluar</a>
            <a href="<?= url('absensi/izin') ?>" class="btn btn-outline-primary">Izin</a>
            <a href="<?= url('absensi/sakit') ?>" class="btn btn-outline-primary">Sakit</a>
            <?php if ($jabatan !== 'karyawan'): ?>
                <a href="<?= url('absensi/tambah') ?>" class="btn btn-outline-secondary ms-auto">Tambah Absensi</a>
            <?php endif; ?>
        </div>
    </div>

    <?php if (!empty($modeKaryawan)): ?>
    <section id="daftar-absensi" class="container js-live-scope">
        <h2>Rekap Presensi Saya<?= !empty($namaSendiri) ? ' — ' . e($namaSendiri) : '' ?></h2>
        <?php if (!empty($pesan)): ?><div class="alert alert-info"><?= e($pesan) ?></div><?php endif; ?>
        <div class="toolbar">
            <div class="search-box">
                <i class="bi bi-search"></i>
                <input type="search" class="form-control js-live-search" placeholder="Cari bulan..." aria-label="Cari rekap absensi">
            </div>
            <form method="get" action="<?= url('absensi') ?>" class="d-flex align-items-center gap-2">
                <label for="filter-tahun" class="form-label mb-0 text-nowrap">Tahun:</label>
                <select id="filter-tahun" name="tahun" class="form-select form-select-sm" style="width:auto;" onchange="this.form.submit()">
                    <?php foreach (($tahunOptions ?? []) as $th): ?>
                        <option value="<?= (int) $th ?>" <?= (int) $th === (int) ($tahunTerpilih ?? 0) ? 'selected' : '' ?>><?= (int) $th ?></option>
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
                        <th class="text-center">Hadir</th>
                        <th class="text-center">Izin</th>
                        <th class="text-center">Sakit</th>
                        <th class="text-center">Alpha</th>
                        <th>Persentase Presensi</th>
                        <th class="text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $bulanId = [1=>'Januari',2=>'Februari',3=>'Maret',4=>'April',5=>'Mei',6=>'Juni',7=>'Juli',8=>'Agustus',9=>'September',10=>'Oktober',11=>'November',12=>'Desember'];
                    foreach ($bulanan as $b):
                        $warna = $b['persen'] >= 85 ? 'success' : ($b['persen'] >= 70 ? 'warning' : 'danger');
                        $periodeLabel = $bulanId[(int) $b['bulan']] . ' ' . (int) $b['tahun'];
                        $adaData = ($b['hadir'] + $b['izin'] + $b['sakit'] + $b['alpha'] + $b['lainnya']) > 0;
                    ?>
                    <tr>
                        <td><?= e($periodeLabel) ?></td>
                        <td class="text-center"><?= (int) $b['hadir'] ?></td>
                        <td class="text-center"><?= (int) $b['izin'] ?></td>
                        <td class="text-center"><?= (int) $b['sakit'] ?></td>
                        <td class="text-center"><?= (int) ($b['alpha'] + $b['lainnya']) ?></td>
                        <td>
                            <span class="badge bg-<?= $warna ?> fs-6"><?= e(rtrim(rtrim(number_format($b['persen'], 1, ',', '.'), '0'), ',')) ?>%</span>
                            <div class="progress mt-1" style="height:6px;min-width:90px;">
                                <div class="progress-bar bg-<?= $warna ?>" style="width: <?= min(100, $b['persen']) ?>%"></div>
                            </div>
                            <small class="text-muted"><?= (int) $b['hadir'] ?> / <?= (int) $b['hari_kerja'] ?> hari kerja</small>
                        </td>
                        <td class="col-action text-end">
                            <button type="button" class="btn btn-info btn-sm btn-histori"
                                    data-key="<?= e($b['key']) ?>"
                                    data-bs-toggle="modal" data-bs-target="#modalHistori">
                                <i class="bi bi-calendar3 me-1"></i>Histori
                            </button>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                    <?php if (empty($bulanan)): ?>
                        <tr><td colspan="7" class="text-center text-muted">Belum ada catatan absensi.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </section>

    <div class="modal fade" id="modalHistori" tabindex="-1" aria-labelledby="modalHistoriLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="modalHistoriLabel"><i class="bi bi-calendar3 me-2"></i>Histori Absensi</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>
                <div class="modal-body">
                    <h6 id="mh-periode" class="mb-3"></h6>
                    <div class="table-responsive">
                        <table class="table table-sm table-striped align-middle">
                            <thead>
                                <tr>
                                    <th>Tanggal</th>
                                    <th>Jam Masuk</th>
                                    <th>Jam Keluar</th>
                                    <th>Keterangan</th>
                                </tr>
                            </thead>
                            <tbody id="mh-rows"></tbody>
                        </table>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Tutup</button>
                </div>
            </div>
        </div>
    </div>

    <script>
    (function () {
        var data = <?= $detailsJson ?? '{}' ?>;
        var bulanNama = <?= json_encode(array_combine(range(1, 12), ['Januari','Februari','Maret','April','Mei','Juni','Juli','Agustus','September','Oktober','November','Desember']), JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) ?>;
        var rows = document.getElementById('mh-rows');
        var periode = document.getElementById('mh-periode');

        function esc(s) {
            return String(s == null ? '' : s).replace(/[&<>"']/g, function (c) {
                return {'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[c];
            });
        }
        function jam(t) {
            return t && t !== '00:00:00' ? String(t).slice(0, 5) : '-';
        }

        document.querySelectorAll('.btn-histori').forEach(function (btn) {
            btn.addEventListener('click', function () {
                var key = btn.getAttribute('data-key');
                var parts = key.split('-');
                periode.textContent = (bulanNama[parseInt(parts[1], 10)] || parts[1]) + ' ' + parts[0];
                var list = data[key] || [];
                rows.innerHTML = '';
                list.forEach(function (d) {
                    var tr = document.createElement('tr');
                    var ket = esc(d.keterangan || '-');
                    if (d.alasan) ket += ' <small class="text-muted">(' + esc(d.alasan) + ')</small>';
                    tr.innerHTML = '<td>' + esc(d.tanggal) + '</td><td>' + jam(d.jam_masuk) + '</td><td>' + jam(d.jam_keluar) + '</td><td>' + ket + '</td>';
                    rows.appendChild(tr);
                });
                if (!list.length) {
                    rows.innerHTML = '<tr><td colspan="4" class="text-center text-muted">Belum ada catatan presensi pada bulan ini.</td></tr>';
                }
            });
        });
    })();
    </script>
    <?php else: ?>
    <section id="daftar-absensi" class="container js-live-scope">
        <h2>Daftar Data Absensi</h2>
        <?php if (!empty($pesan)): ?><div class="alert alert-info"><?= e($pesan) ?></div><?php endif; ?>
        <div class="toolbar">
            <div class="search-box">
                <i class="bi bi-search"></i>
                <input type="search" class="form-control js-live-search" placeholder="Cari nama, ID karyawan, tanggal, keterangan..." aria-label="Cari absensi">
            </div>
        </div>
        <div class="js-live-empty empty-state d-none">
            <i class="bi bi-search"></i>
            <p>Tidak ada data yang cocok dengan pencarian.</p>
        </div>
        <div class="table-responsive">
            <table class="table table-striped">
                <thead>
                    <tr>
                        <th>ID Karyawan</th>
                        <th>Nama</th>
                        <th>Tanggal</th>
                        <th>Jam Masuk</th>
                        <th>Jam Keluar</th>
                        <th>Keterangan</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($karyawan as $k):
                        $a = $terakhir[(string) $k['id_karyawan']] ?? null;
                    ?>
                    <tr>
                        <td><?= e($k['id_karyawan']) ?></td>
                        <td><?= e($k['nama']) ?></td>
                        <?php if ($a): ?>
                            <td><?= e($a['tanggal']) ?></td>
                            <td><?= e(!empty($a['jam_masuk']) && $a['jam_masuk'] !== '00:00:00' ? substr((string) $a['jam_masuk'], 0, 5) : '-') ?></td>
                            <td><?= e(!empty($a['jam_keluar']) && $a['jam_keluar'] !== '00:00:00' ? substr((string) $a['jam_keluar'], 0, 5) : '-') ?></td>
                            <td><?= e($a['keterangan']) ?></td>
                        <?php else: ?>
                            <td colspan="5" class="text-center text-muted"><span class="badge bg-light text-muted border">Belum melakukan absensi</span></td>
                        <?php endif; ?>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </section>
    <?php endif; ?>
</main>
