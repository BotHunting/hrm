<section id="breadcrumbs" class="breadcrumbs">
    <div class="container">
        <div class="d-flex justify-content-between align-items-center">
            <h2>Manajemen Pelatihan</h2>
            <div class="d-flex align-items-center gap-2 flex-wrap">
                <?php if ($jabatan !== 'karyawan'): ?>
                    <a href="<?= url('pelatihan/tambah') ?>" class="btn btn-primary btn-sm">+ Tambah Pelatihan</a>
                    <a href="<?= url('pelatihan/penilaian') ?>" class="btn btn-outline-primary btn-sm">Penilaian</a>
                <?php endif; ?>
                <ol class="mb-0"><li><a href="<?= url('dashboard') ?>">Home</a></li><li>Pelatihan</li></ol>
            </div>
        </div>
    </div>
</section>

<main class="container mt-4">
    <div id="tambah-pelatihan">
        <?php if ($jabatan !== 'karyawan'): ?>
            <a href="<?= url('pelatihan/tambah') ?>" class="btn btn-primary me-2">Tambah Pelatihan</a>
            <a href="<?= url('pelatihan/penilaian') ?>" class="btn btn-primary">Penilaian Pelatihan</a>
        <?php endif; ?>
    </div>

    <section id="daftar-pelatihan" class="mt-4">
        <h2>Daftar Pelatihan</h2>
        <?php if (!empty($pesan)): ?><div class="alert alert-info"><?= e($pesan) ?></div><?php endif; ?>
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
                        <th>Biaya</th>
                        <?php if ($jabatan !== 'karyawan'): ?><th>Aksi</th><?php endif; ?>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($pelatihan as $p): ?>
                    <tr>
                        <td><?= e($p['id_pelatihan']) ?></td>
                        <td><?= e($p['nama_pelatihan']) ?></td>
                        <td><?= e($p['tanggal_mulai']) ?></td>
                        <td><?= e($p['tanggal_selesai']) ?></td>
                        <td><?= e($p['lokasi']) ?></td>
                        <td><?= e($p['durasi']) ?></td>
                        <td>Rp <?= e(number_format((float) $p['biaya'], 0, ',', '.')) ?></td>
                        <?php if ($jabatan !== 'karyawan'): ?>
                        <td>
                            <a href="<?= url('pelatihan/edit/' . $p['id_pelatihan']) ?>" class="btn btn-info btn-sm">Edit</a>
                            <a href="<?= url('pelatihan/hapus/' . $p['id_pelatihan']) ?>" class="btn btn-danger btn-sm">Hapus</a>
                            <a href="<?= url('pelatihan/ikuti/' . $p['id_pelatihan']) ?>" class="btn btn-primary btn-sm">Ikuti</a>
                        </td>
                        <?php endif; ?>
                    </tr>
                    <?php $peserta = $pesertaMap[(int) $p['id_pelatihan']] ?? []; ?>
                    <?php if (!empty($peserta)): ?>
                    <tr>
                        <td colspan="<?= $jabatan !== 'karyawan' ? '8' : '7' ?>">
                            <h3>Peserta Pelatihan</h3>
                            <ul>
                                <?php foreach ($peserta as $ps): ?>
                                    <li><?= e($ps['nama']) ?></li>
                                <?php endforeach; ?>
                            </ul>
                        </td>
                    </tr>
                    <?php endif; ?>
                    <?php endforeach; ?>
                    <?php if (empty($pelatihan)): ?>
                        <tr><td colspan="8" class="text-center">Tidak ada data pelatihan</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </section>
</main>
