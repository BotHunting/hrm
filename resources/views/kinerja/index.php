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
                        <th>Periode</th>
                        <th class="text-center">Nilai Kinerja</th>
                        <th>Kategori</th>
                        <th>Catatan Penilai</th>
                        <th class="text-end">Aksi</th>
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
                    ?>
                    <tr>
                        <td><?= e($periodeLabel) ?></td>
                        <td class="text-center fw-semibold"><?= $b['ada'] ? e(rtrim(rtrim(number_format((float) $b['penilaian'], 0, ',', '.'), '0'), ',')) : '-' ?></td>
                        <td><span class="badge bg-<?= $warnaKat($katLabel) ?>"><?= e($katLabel) ?></span></td>
                        <td class="text-muted small"><?= $saranSingkat !== '' ? e($saranSingkat) : '-' ?></td>
                        <td class="col-action text-end">
                            <button type="button" class="btn btn-info btn-sm btn-detail"
                                    data-key="<?= e($b['key']) ?>"
                                    data-bs-toggle="modal" data-bs-target="#modalDetail">
                                <i class="bi bi-list-ul me-1"></i>Detail
                            </button>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                    <?php if (empty($bulanan)): ?>
                        <tr><td colspan="5" class="text-center text-muted">Belum ada data kinerja.</td></tr>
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
        var mdSaran = document.getElementById('md-saran');

        function esc(s) {
            return String(s == null ? '' : s).replace(/[&<>"']/g, function (c) {
                return {'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[c];
            });
        }

        document.querySelectorAll('.btn-detail').forEach(function (btn) {
            btn.addEventListener('click', function () {
                var d = data[btn.getAttribute('data-key')] || {};
                var parts = (d.key || '').split('-');
                mdPeriode.textContent = (bulanNama[parseInt(parts[1], 10)] || '') + ' ' + (parts[0] || '');
                if (d.ada) {
                    mdNilai.textContent = d.penilaian;
                    mdKategori.innerHTML = '<span class="badge bg-secondary">' + esc(d.kategori || 'Dinilai') + '</span>';
                    mdSaran.textContent = d.saran ? d.saran : '-';
                } else {
                    mdNilai.textContent = 'Belum dinilai';
                    mdKategori.innerHTML = '<span class="badge bg-secondary">Belum Dinilai</span>';
                    mdSaran.textContent = 'Belum ada penilaian kinerja pada bulan ini.';
                }
            });
        });
    })();
    </script>
    <?php else: ?>
    <section id="daftar-penilaian" class="mt-4 js-live-scope">
        <h2>Daftar Penilaian Kinerja</h2>
        <?php if (!empty($pesan)): ?><div class="alert alert-info"><?= e($pesan) ?></div><?php endif; ?>
        <div class="toolbar">
            <div class="search-box">
                <i class="bi bi-search"></i>
                <input type="search" class="form-control js-live-search" placeholder="Cari nama, ID karyawan, bulan, kategori..." aria-label="Cari penilaian">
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
                        <th>Bulan</th>
                        <th>Penilaian Kinerja</th>
                        <th>Kategori Penilaian</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($rows as $row): ?>
                    <tr>
                        <td><?= e($row['id_karyawan']) ?></td>
                        <td><?= e($row['nama']) ?></td>
                        <td><?= e($bulan_options[(int) $row['bulan']] ?? $row['bulan']) ?></td>
                        <td><?= e($row['penilaian']) ?></td>
                        <td><?= e($row['kategori_penilaian']) ?></td>
                    </tr>
                    <?php endforeach; ?>
                    <?php if (empty($rows)): ?>
                        <tr><td colspan="5">Tidak ada data</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </section>
    <?php endif; ?>
</main>
