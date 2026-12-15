<section id="breadcrumbs" class="breadcrumbs">
    <div class="container">
        <div class="d-flex justify-content-between align-items-center">
            <h2>Penilaian Kinerja Karyawan</h2>
            <nav aria-label="breadcrumb"><ol class="breadcrumb"><li><a href="<?= url('dashboard') ?>">Home</a></li><li aria-current="page">Kinerja Karyawan</li></ol></nav>
        </div>
    </div>
</section>

<div class="container action-bar d-flex flex-wrap gap-2 mb-3">
    <?php if ($jabatan !== 'karyawan'): ?>
        <a href="<?= url('kinerja/tambah') ?>" class="btn btn-primary"><i class="bi bi-plus-lg me-1"></i>Tambah Penilaian</a>
        <a href="<?= url('laporan/kinerja') ?>" class="btn btn-outline-primary">Laporan Kinerja</a>
    <?php endif; ?>
</div>

<main id="main" class="container mt-4">
    <?php if (!empty($modeKaryawan)): ?>
    <section id="daftar-penilaian" class="mt-4 js-live-scope">
        <h2>Rekap Kinerja Saya<?= !empty($namaSendiri) ? ' — ' . e($namaSendiri) : '' ?></h2>
        <?php if (!empty($pesan)): ?><div class="alert alert-info"><?= e($pesan) ?></div><?php endif; ?>
        <div class="toolbar">
            <div class="search-box">
                <i class="bi bi-search"></i>
                <input type="search" class="form-control js-live-search" placeholder="Cari bulan..." aria-label="Cari rekap kinerja">
            </div>
            <form method="get" action="<?= url('kinerja') ?>" class="d-flex align-items-center gap-2">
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
                        <th class="text-nowrap">Periode</th>
                        <th class="text-center text-nowrap">Nilai Kinerja</th>
                        <th class="text-nowrap">Kategori</th>
                        <th class="text-nowrap">Presensi</th>
                        <th class="text-nowrap">Nominal Tunjangan</th>
                        <th>Catatan Penilai</th>
                        <th class="text-end text-nowrap">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $bulanId = [1=>'Januari',2=>'Februari',3=>'Maret',4=>'April',5=>'Mei',6=>'Juni',7=>'Juli',8=>'Agustus',9=>'September',10=>'Oktober',11=>'November',12=>'Desember'];
                    $warnaKat = fn(string $k) => match ($k) {
                        'Sangat Baik' => 'success',
                        'Baik'        => 'primary',
                        'Cukup Baik'  => 'warning',
                        'Cukup Kurang', 'Kurang', 'Sangat Kurang' => 'danger',
                        default       => 'secondary',
                    };
                    foreach ($bulanan as $b):
                        $periodeLabel = $bulanId[(int) $b['bulan']] . ' ' . (int) $b['tahun'];
                        $katLabel = $b['ada'] ? ($b['kategori'] !== '' ? $b['kategori'] : 'Dinilai') : 'Belum Dinilai';
                        $saranSingkat = trim((string) ($b['saran'] ?? ''));
                        if (mb_strlen($saranSingkat) > 60) { $saranSingkat = mb_substr($saranSingkat, 0, 60) . '…'; }
                        $nominalKar = isset($b['nominal']) && $b['nominal'] !== null ? (int) $b['nominal'] : 0;
                    ?>
                    <tr>
                        <td class="text-nowrap"><?= e($periodeLabel) ?></td>
                        <td class="text-center text-nowrap">
                            <?php if ($b['ada']): ?>
                                <span class="fw-semibold"><?= e(rtrim(rtrim(number_format((float) $b['penilaian'], 0, ',', '.'), '0'), ',')) ?></span>
                                <div class="progress mt-1" style="height:5px;min-width:70px;">
                                    <div class="progress-bar bg-<?= $warnaKat($katLabel) ?>" style="width: <?= min(100, (float) $b['penilaian']) ?>%"></div>
                                </div>
                            <?php else: ?>
                                <span class="text-muted">-</span>
                            <?php endif; ?>
                        </td>
                        <td class="text-nowrap"><span class="badge bg-<?= $warnaKat($katLabel) ?>"><?= e($katLabel) ?></span></td>
                        <td class="text-nowrap text-end"><?= ($b['persen_absensi'] ?? 0) > 0 ? e(rtrim(rtrim(number_format((float) $b['persen_absensi'], 1, ',', '.'), '0'), ',')) . '%' : '<span class="text-muted">0%</span>' ?></td>
                        <td class="text-nowrap text-end"><?= $nominalKar > 0 ? 'Rp ' . number_format($nominalKar, 0, ',', '.') : '<span class="text-muted">Rp 0</span>' ?></td>
                        <td class="text-muted small"><?= $saranSingkat !== '' ? e($saranSingkat) : '-' ?></td>
                        <td class="col-action text-end text-nowrap">
                            <button type="button" class="btn btn-info btn-sm btn-detail"
                                    data-key="<?= e($b['key']) ?>"
                                    data-bs-toggle="modal" data-bs-target="#modalDetail">
                                <i class="bi bi-list-ul me-1"></i>Detail
                            </button>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                    <?php if (empty($bulanan)): ?>
                        <tr><td colspan="7" class="text-center text-muted">Belum ada data kinerja.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </section>

    <div class="modal fade" id="modalDetail" tabindex="-1" aria-labelledby="modalDetailLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="modalDetailLabel"><i class="bi bi-list-ul me-2"></i>Detail Penilaian</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>
                <div class="modal-body">
                    <h6 id="md-periode" class="mb-3"></h6>
                    <table class="table table-sm">
                        <tbody>
                            <tr><th style="width:40%">Nilai Kinerja</th><td id="md-nilai"></td></tr>
                            <tr><th>Kategori</th><td id="md-kategori"></td></tr>
                            <tr><th>Presensi Absensi</th><td id="md-presen"></td></tr>
                            <tr><th>Besaran Tunjangan</th><td id="md-besaran"></td></tr>
                            <tr><th>Nominal Kinerja</th><td id="md-nominal"></td></tr>
                            <tr><th>Saran / Catatan Penilai</th><td id="md-saran"></td></tr>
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
        <?php $bulananMap = []; foreach (($bulanan ?? []) as $b) { $bulananMap[$b['key']] = $b; } ?>
        var data = <?= json_encode($bulananMap, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) ?>;
        var bulanNama = <?= json_encode(array_combine(range(1, 12), ['Januari','Februari','Maret','April','Mei','Juni','Juli','Agustus','September','Oktober','November','Desember']), JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) ?>;
        var mdPeriode = document.getElementById('md-periode');
        var mdNilai = document.getElementById('md-nilai');
        var mdKategori = document.getElementById('md-kategori');
        var mdPresen = document.getElementById('md-presen');
        var mdBesaran = document.getElementById('md-besaran');
        var mdNominal = document.getElementById('md-nominal');
        var mdSaran = document.getElementById('md-saran');

        function esc(s) {
            return String(s == null ? '' : s).replace(/[&<>"']/g, function (c) {
                return {'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[c];
            });
        }
        function rupiah(n) {
            n = parseInt(n, 10) || 0;
            return 'Rp ' + n.toLocaleString('id-ID');
        }

        document.querySelectorAll('.btn-detail').forEach(function (btn) {
            btn.addEventListener('click', function () {
                var d = data[btn.getAttribute('data-key')] || {};
                var parts = (d.key || '').split('-');
                mdPeriode.textContent = (bulanNama[parseInt(parts[1], 10)] || '') + ' ' + (parts[0] || '');
                if (d.ada) {
                    mdNilai.textContent = d.penilaian;
                    mdKategori.innerHTML = '<span class="badge bg-secondary">' + esc(d.kategori || 'Dinilai') + '</span>';
                    mdPresen.textContent = (d.persen_absensi != null ? d.persen_absensi : 0) + '%';
                    mdBesaran.textContent = rupiah(d.besaran || 0);
                    mdNominal.textContent = rupiah(d.nominal || 0);
                    mdSaran.textContent = d.saran ? d.saran : '-';
                } else {
                    mdNilai.textContent = 'Belum dinilai';
                    mdKategori.innerHTML = '<span class="badge bg-secondary">Belum Dinilai</span>';
                    mdPresen.textContent = (d.persen_absensi != null ? d.persen_absensi : 0) + '%';
                    mdBesaran.textContent = rupiah(d.besaran || 0);
                    mdNominal.textContent = rupiah(d.nominal || 0);
                    mdSaran.textContent = 'Belum ada penilaian kinerja pada bulan ini.';
                }
            });
        });
    })();
    </script>
    <?php else: ?>
    <?php
    $stats = $stats ?? ['total' => 0, 'rata' => 0, 'baik' => 0, 'pembinaan' => 0];
    $pb = (int) ($periodeBulan ?? 0);
    $pt = (int) ($periodeTahun ?? 0);
    $katBadge = static function (string $k): array {
        return match ($k) {
            'Sangat Baik' => ['Sangat Baik', 'success'],
            'Baik'        => ['Baik', 'primary'],
            'Cukup Baik'  => ['Cukup Baik', 'warning'],
            'Cukup Kurang' => ['Cukup Kurang', 'danger'],
            'Kurang'      => ['Kurang', 'danger'],
            'Sangat Kurang' => ['Sangat Kurang', 'dark'],
            default       => [$k !== '' ? $k : 'Belum Dinilai', 'secondary'],
        };
    };
    ?>
    <section id="stat-kinerja" class="mt-4">
        <div class="stat-grid">
            <div class="stat-card">
                <div class="stat-icon brand"><i class="bi bi-clipboard-data"></i></div>
                <div><div class="stat-num" id="ks-total"><?= count($rows ?? []) ?></div><div class="stat-label">Total Karyawan</div></div>
            </div>
            <div class="stat-card">
                <div class="stat-icon info"><i class="bi bi-speedometer2"></i></div>
                <div><div class="stat-num" id="ks-avg"><?= e(rtrim(rtrim(number_format((float) $stats['rata'], 1, ',', '.'), '0'), ',')) ?></div><div class="stat-label">Rata-rata Skor</div></div>
            </div>
            <div class="stat-card">
                <div class="stat-icon success"><i class="bi bi-emoji-smile"></i></div>
                <div><div class="stat-num" id="ks-baik"><?= (int) $stats['baik'] ?></div><div class="stat-label">Predikat Baik ke Atas</div></div>
            </div>
            <div class="stat-card">
                <div class="stat-icon warning"><i class="bi bi-tools"></i></div>
                <div><div class="stat-num" id="ks-pembinaan"><?= (int) $stats['pembinaan'] ?></div><div class="stat-label">Perlu Pembinaan</div></div>
            </div>
        </div>
    </section>

    <section id="daftar-penilaian" class="mt-4 js-live-scope">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-2">
            <h2 class="mb-0">Daftar Penilaian Kinerja — <?= e(bulan_label($pb) . ' ' . $pt) ?></h2>
        </div>
        <?php if (!empty($pesan)): ?><div class="alert alert-info"><?= e($pesan) ?></div><?php endif; ?>
        <div class="toolbar">
            <div class="search-box">
                <i class="bi bi-search"></i>
                <input type="search" class="form-control js-live-search" placeholder="Cari nama, ID karyawan, kategori..." aria-label="Cari penilaian">
            </div>
            <form method="get" action="<?= url('kinerja') ?>" class="d-flex flex-wrap align-items-center gap-2">
                <label for="filter-bulan" class="form-label mb-0 text-nowrap">Periode:</label>
                <select id="filter-bulan" name="bulan" class="form-select form-select-sm" style="width:auto;" onchange="this.form.submit()" aria-label="Filter bulan">
                    <?php foreach (($bulan_options ?? []) as $num => $nama): ?>
                        <option value="<?= (int) $num ?>" <?= (int) $num === $pb ? 'selected' : '' ?>><?= e($nama) ?></option>
                    <?php endforeach; ?>
                </select>
                <select id="filter-tahun" name="tahun" class="form-select form-select-sm" style="width:auto;" onchange="this.form.submit()" aria-label="Filter tahun">
                    <?php foreach (($tahun_options ?? []) as $th): ?>
                        <option value="<?= (int) $th ?>" <?= (int) $th === $pt ? 'selected' : '' ?>><?= (int) $th ?></option>
                    <?php endforeach; ?>
                </select>
                <label for="filter-kategori" class="form-label mb-0 text-nowrap">Kategori:</label>
                <select id="filter-kategori" class="form-select form-select-sm" style="width:auto;" data-live-filter="kat" aria-label="Filter kategori">
                    <option value="">Semua</option>
                    <option value="Sangat Baik">Sangat Baik</option>
                    <option value="Baik">Baik</option>
                    <option value="Cukup Baik">Cukup Baik</option>
                    <option value="Cukup Kurang">Cukup Kurang</option>
                    <option value="Kurang">Kurang</option>
                    <option value="Sangat Kurang">Sangat Kurang</option>
                    <option value="Belum Dinilai">Belum Dinilai</option>
                </select>
                <a href="<?= url('kinerja') ?>" class="btn btn-outline-secondary btn-sm text-nowrap"><i class="bi bi-arrow-counterclockwise me-1"></i>Reset</a>
            </form>
        </div>
        <div class="js-live-empty empty-state d-none">
            <i class="bi bi-search"></i>
            <p>Tidak ada data yang cocok dengan pencarian atau filter.</p>
        </div>
        <div class="table-responsive">
            <table class="table table-striped">
                <thead>
                    <tr>
                        <th class="text-nowrap">ID Karyawan</th>
                        <th>Nama</th>
                        <th class="text-nowrap">Nilai</th>
                        <th class="text-nowrap">Kategori</th>
                        <th class="text-nowrap">Presensi</th>
                        <th class="text-nowrap">Besaran Tunjangan</th>
                        <th class="text-nowrap">Nominal Kinerja</th>
                        <th>Saran / Catatan</th>
                        <th class="text-end text-nowrap">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $bulanId = [1=>'Jan',2=>'Feb',3=>'Mar',4=>'Apr',5=>'Mei',6=>'Jun',7=>'Jul',8=>'Agu',9=>'Sep',10=>'Okt',11=>'Nov',12=>'Des'];
                    $persenMap = $persenMap ?? [];
                    $besaranDefault = (int) ($besaranDefault ?? 0);
                    $detailMap = [];
                    foreach (($rows ?? []) as $row):
                        $kid = (int) ($row['id_kinerja'] ?? 0);
                        $ada = $kid > 0;
                        $katKey = (string) ($row['kategori_penilaian'] ?? '');
                        [$katLabel, $katWarna] = $katBadge($ada ? $katKey : '');
                        $nilai = $ada ? (float) ($row['penilaian'] ?? 0) : null;
                        $kidStr = (string) $row['id_karyawan'];
                        $persen = isset($row['persentase_absensi']) && $row['persentase_absensi'] !== null
                            ? (float) $row['persentase_absensi']
                            : (float) ($persenMap[$kidStr] ?? 0.0);
                        $besaran = isset($row['besaran_tunjangan']) && $row['besaran_tunjangan'] !== null
                            ? (int) $row['besaran_tunjangan']
                            : $besaranDefault;
                        $nominalHitung = $besaran > 0 ? (int) round(min(100.0, max(0.0, $persen)) / 100 * $besaran) : 0;
                        $nominal = $ada && isset($row['nominal_kinerja']) && $row['nominal_kinerja'] !== null
                            ? (int) $row['nominal_kinerja']
                            : $nominalHitung;
                        $saran = trim((string) ($row['saran_rekomendasi'] ?? ''));
                        if (mb_strlen($saran) > 50) { $saran = mb_substr($saran, 0, 50) . '…'; }
                        if ($ada) {
                            $detailMap[$kid] = [
                                'nama' => (string) $row['nama'],
                                'periode' => bulan_label($pb) . ' ' . $pt,
                                'nilai' => $nilai,
                                'kategori' => $katLabel,
                                'persen' => $persen,
                                'besaran' => $besaran,
                                'nominal' => $nominal,
                                'saran' => (string) ($row['saran_rekomendasi'] ?? ''),
                            ];
                        }
                        $inputUrl = url('kinerja/tambah?id_karyawan=' . urlencode((string) $row['id_karyawan']) . '&bulan=' . $pb . '&tahun=' . $pt);
                    ?>
                    <tr data-f-kat="<?= e($katLabel) ?>" <?= $ada ? 'data-nilai="' . e((string) $nilai) . '"' : '' ?>>
                        <td class="text-nowrap"><?= e($row['id_karyawan']) ?></td>
                        <td><?= e($row['nama']) ?></td>
                        <td class="text-center text-nowrap">
                            <?php if ($ada): ?>
                                <span class="fw-semibold"><?= e(rtrim(rtrim(number_format($nilai, 0, ',', '.'), '0'), ',')) ?></span>
                                <div class="progress mt-1" style="height:5px;min-width:60px;">
                                    <div class="progress-bar bg-<?= e($katWarna) ?>" style="width: <?= min(100, $nilai) ?>%"></div>
                                </div>
                            <?php else: ?>
                                <span class="text-muted">-</span>
                            <?php endif; ?>
                        </td>
                        <td class="text-nowrap"><span class="badge bg-<?= e($katWarna) ?>"><?= e($katLabel) ?></span></td>
                        <td class="text-nowrap text-end"><?= $persen > 0 ? e(rtrim(rtrim(number_format($persen, 1, ',', '.'), '0'), ',')) . '%' : '<span class="text-muted">0%</span>' ?></td>
                        <td class="text-nowrap text-end"><?= $besaran > 0 ? '<span class="text-nowrap">Rp ' . number_format($besaran, 0, ',', '.') . '</span>' : '<span class="text-muted">Rp 0</span>' ?></td>
                        <td class="text-nowrap text-end"><?= $nominal > 0 ? '<span class="text-nowrap">Rp ' . number_format($nominal, 0, ',', '.') . '</span>' : '<span class="text-muted">Rp 0</span>' ?></td>
                        <td class="text-muted small"><?= $saran !== '' ? e($saran) : '-' ?></td>
                        <td class="col-action text-end text-nowrap">
                            <?php if ($ada): ?>
                                <button type="button" class="btn btn-info btn-sm" title="Detail" aria-label="Detail <?= e($row['nama']) ?>"
                                        data-key="<?= $kid ?>" data-bs-toggle="modal" data-bs-target="#modalDetail"><i class="bi bi-eye"></i></button>
                                <a href="<?= url('kinerja/edit/' . $kid) ?>" class="btn btn-warning btn-sm" title="Edit" aria-label="Edit <?= e($row['nama']) ?>"><i class="bi bi-pencil"></i></a>
                                <button type="button" class="btn btn-danger btn-sm" title="Hapus" aria-label="Hapus <?= e($row['nama']) ?>"
                                        data-confirm-post="<?= url('kinerja/hapus/' . $kid) ?>"
                                        data-confirm-title="Hapus Penilaian"
                                        data-confirm-message="Hapus penilaian <?= e($row['nama']) ?> periode <?= e(bulan_label($pb) . ' ' . $pt) ?>? Tindakan ini tidak dapat dibatalkan."
                                        data-confirm-ok="Ya, Hapus"><i class="bi bi-trash"></i></button>
                            <?php else: ?>
                                <a href="<?= e($inputUrl) ?>" class="btn btn-success btn-sm" title="Input nilai <?= e($row['nama']) ?>"><i class="bi bi-plus-lg me-1"></i>Nilai</a>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                    <?php if (empty($rows)): ?>
                        <tr><td colspan="9" class="text-center text-muted">Tidak ada karyawan.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </section>

    <div class="modal fade" id="modalDetail" tabindex="-1" aria-labelledby="modalDetailLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="modalDetailLabel"><i class="bi bi-list-ul me-2"></i>Detail Penilaian</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>
                <div class="modal-body">
                    <h6 id="kd-nama" class="mb-1"></h6>
                    <p class="text-muted small mb-3" id="kd-periode"></p>
                    <table class="table table-sm">
                        <tbody>
                            <tr><th style="width:40%">Nilai Kinerja</th><td id="kd-nilai"></td></tr>
                            <tr><th>Kategori</th><td id="kd-kategori"></td></tr>
                            <tr><th>Presensi Absensi</th><td id="kd-presen"></td></tr>
                            <tr><th>Besaran Tunjangan</th><td id="kd-besaran"></td></tr>
                            <tr><th>Nominal Kinerja</th><td id="kd-nominal"></td></tr>
                            <tr><th>Saran / Catatan Penilai</th><td id="kd-saran"></td></tr>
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
        var detailMap = <?= json_encode($detailMap ?? [], JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) ?>;
        var katWarna = <?= json_encode(array_combine(array_keys($katMap ?? []), array_map(fn($v) => $v[1], $katMap ?? [])), JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) ?>;

        function esc(s) {
            return String(s == null ? '' : s).replace(/[&<>"']/g, function (c) {
                return {'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[c];
            });
        }
        function rupiah(n) { return 'Rp ' + (parseInt(n, 10) || 0).toLocaleString('id-ID'); }

        // Modal detail per baris
        document.querySelectorAll('.btn[data-key]').forEach(function (btn) {
            btn.addEventListener('click', function () {
                var d = detailMap[btn.getAttribute('data-key')] || {};
                document.getElementById('kd-nama').textContent = d.nama || '';
                document.getElementById('kd-periode').textContent = d.periode || '';
                document.getElementById('kd-nilai').textContent = d.nilai != null ? d.nilai : '-';
                var kc = d.kategori || 'Belum Dinilai';
                var kw = katWarna[kc] || 'secondary';
                document.getElementById('kd-kategori').innerHTML = '<span class="badge bg-' + esc(kw) + '">' + esc(kc) + '</span>';
                document.getElementById('kd-presen').textContent = (d.persen != null ? d.persen : 0) + '%';
                document.getElementById('kd-besaran').textContent = rupiah(d.besaran || 0);
                document.getElementById('kd-nominal').textContent = rupiah(d.nominal || 0);
                document.getElementById('kd-saran').textContent = d.saran ? d.saran : '-';
            });
        });

        // Statistik live mengikuti baris yang tampil (search + filter kategori)
        var scope = document.getElementById('daftar-penilaian');
        var BAIK = {'Sangat Baik':1,'Baik':1,'Cukup Baik':1};
        var PEMBINAAN = {'Cukup Kurang':1,'Kurang':1,'Sangat Kurang':1};
        function recompute() {
            var rows = scope.querySelectorAll('tbody tr');
            var total = 0, sum = 0, cnt = 0, baik = 0, pembinaan = 0;
            rows.forEach(function (r) {
                if (r.style.display === 'none') return;
                total++;
                var nv = r.getAttribute('data-nilai');
                if (nv !== null) { sum += parseFloat(nv) || 0; cnt++; }
                var kat = r.getAttribute('data-f-kat') || '';
                if (BAIK[kat]) baik++;
                else if (PEMBINAAN[kat]) pembinaan++;
            });
            document.getElementById('ks-total').textContent = total;
            document.getElementById('ks-avg').textContent = cnt ? (Math.round((sum / cnt) * 10) / 10) : 0;
            document.getElementById('ks-baik').textContent = baik;
            document.getElementById('ks-pembinaan').textContent = pembinaan;
        }
        scope.addEventListener('hrm:livefilter', recompute);
        recompute();
    })();
    </script>
    <?php endif; ?>
</main>
