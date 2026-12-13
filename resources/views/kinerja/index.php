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
    <?php endif; ?>
    <a href="<?= url('laporan/kinerja') ?>" class="btn btn-outline-primary">Laporan Kinerja</a>
</div>

<main id="main" class="container mt-4">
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
</main>
