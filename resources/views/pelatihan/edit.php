<section id="breadcrumbs" class="breadcrumbs">
    <div class="container">
        <div class="d-flex justify-content-between align-items-center">
            <h2>Edit Pelatihan</h2>
            <nav aria-label="breadcrumb"><ol class="breadcrumb"><li><a href="<?= url('dashboard') ?>">Home</a></li><li>Pelatihan</li><li aria-current="page">Edit Pelatihan</li></ol></nav>
        </div>
    </div>
</section>

<main class="container mt-4">
    <h1 class="text-center">Edit Pelatihan</h1>
    <?php if (!$pelatihan): ?>
        <div class="alert alert-danger">Data pelatihan tidak ditemukan.</div>
    <?php else: ?>
    <section id="edit-pelatihan" class="mx-auto" style="max-width: 600px;">
        <form action="<?= url('pelatihan/update/' . $pelatihan['id_pelatihan']) ?>" method="post">
            <?= csrf_field() ?>
            <div class="mb-3">
                <label for="nama_pelatihan" class="form-label">Nama Pelatihan:</label>
                <input type="text" id="nama_pelatihan" name="nama_pelatihan" value="<?= e($pelatihan['nama_pelatihan']) ?>" class="form-control" required>
            </div>
            <div class="mb-3">
                <label for="tanggal_mulai" class="form-label">Tanggal Mulai:</label>
                <input type="date" id="tanggal_mulai" name="tanggal_mulai" value="<?= e($pelatihan['tanggal_mulai']) ?>" class="form-control" required>
            </div>
            <div class="mb-3">
                <label for="tanggal_selesai" class="form-label">Tanggal Selesai:</label>
                <input type="date" id="tanggal_selesai" name="tanggal_selesai" value="<?= e($pelatihan['tanggal_selesai']) ?>" class="form-control" required>
            </div>
            <div class="mb-3">
                <label for="lokasi" class="form-label">Lokasi:</label>
                <input type="text" id="lokasi" name="lokasi" value="<?= e($pelatihan['lokasi']) ?>" class="form-control" required>
            </div>
            <div class="mb-3">
                <label for="durasi" class="form-label">Durasi (jam):</label>
                <input type="number" id="durasi" name="durasi" value="<?= e($pelatihan['durasi']) ?>" class="form-control" required min="1">
            </div>
            <div class="mb-3">
                <label for="biaya" class="form-label">Biaya:</label>
                <input type="number" id="biaya" name="biaya" value="<?= e($pelatihan['biaya']) ?>" class="form-control" required min="0">
            </div>
            <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
            <a href="<?= url('pelatihan') ?>" class="btn btn-secondary">Kembali</a>
        </form>
        <?php if (!empty($pesan)): ?><p class="text-danger mt-2"><?= e($pesan) ?></p><?php endif; ?>
    </section>
    <?php endif; ?>
</main>
