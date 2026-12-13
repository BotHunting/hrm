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
</main>
