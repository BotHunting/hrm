<section id="breadcrumbs" class="breadcrumbs">
    <div class="container">
        <div class="d-flex justify-content-between align-items-center">
            <h2>Penilaian Kinerja Karyawan</h2>
            <div class="d-flex align-items-center gap-2 flex-wrap">
                <a href="<?= url('laporan/kinerja') ?>" class="btn btn-outline-primary btn-sm">Laporan Kinerja</a>
                <ol class="mb-0"><li><a href="<?= url('dashboard') ?>">Home</a></li><li>Kinerja Karyawan</li></ol>
            </div>
        </div>
    </div>
</section>

<main id="main" class="container mt-4">
    <div class="row">
        <div class="col-md-6">
            <?php if ($jabatan !== 'karyawan'): ?>
                <a href="<?= url('kinerja/tambah') ?>" class="btn btn-primary">Tambah Penilaian Kinerja</a>
            <?php endif; ?>
        </div>
    </div>

    <section id="daftar-penilaian" class="mt-4">
        <h2>Daftar Penilaian Kinerja</h2>
        <?php if (!empty($pesan)): ?><div class="alert alert-info"><?= e($pesan) ?></div><?php endif; ?>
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
</main>
