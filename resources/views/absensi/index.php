<section id="breadcrumbs" class="breadcrumbs">
    <div class="container">
        <div class="d-flex justify-content-between align-items-center">
            <h2>Manajemen Absensi Karyawan</h2>
            <div class="d-flex align-items-center gap-2 flex-wrap">
                <a href="<?= url('absensi/masuk') ?>" class="btn btn-primary btn-sm">Absen Masuk</a>
                <ol class="mb-0"><li><a href="<?= url('dashboard') ?>">Home</a></li><li>Absensi Karyawan</li></ol>
            </div>
        </div>
    </div>
</section>

<main id="main">
    <div id="tambah-absensi" class="container mt-4 mb-4">
        <div class="row">
            <div class="col-md-6">
                <a href="<?= url('absensi/masuk') ?>" class="btn btn-primary me-2">Absen Masuk</a>
                <a href="<?= url('absensi/keluar') ?>" class="btn btn-primary me-2">Absen Keluar</a>
            </div>
            <div class="col-md-6">
                <a href="<?= url('absensi/izin') ?>" class="btn btn-primary me-2">Izin</a>
                <a href="<?= url('absensi/sakit') ?>" class="btn btn-primary me-2">Sakit</a>
                <?php if ($jabatan !== 'karyawan'): ?>
                    <a href="<?= url('absensi/tambah') ?>" class="btn btn-primary">Tambah Absensi</a>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <section id="daftar-absensi" class="container">
        <h2>Daftar Data Absensi</h2>
        <?php if (!empty($pesan)): ?><div class="alert alert-info"><?= e($pesan) ?></div><?php endif; ?>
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
                            <td><?= e($a['jam_masuk']) ?></td>
                            <td><?= e($a['jam_keluar']) ?></td>
                            <td><?= e($a['keterangan']) ?></td>
                        <?php else: ?>
                            <td colspan="5">Belum melakukan absensi</td>
                        <?php endif; ?>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </section>
</main>
