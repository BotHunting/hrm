<section id="breadcrumbs" class="breadcrumbs">
    <div class="container">
        <div class="d-flex justify-content-between align-items-center">
            <h2>Tambah Pelatihan</h2>
            <nav aria-label="breadcrumb"><ol class="breadcrumb"><li><a href="<?= url('dashboard') ?>">Home</a></li><li>Pelatihan</li><li aria-current="page">Tambah Pelatihan</li></ol></nav>
        </div>
    </div>
</section>

<main class="container mt-4">
    <section id="tambah-pelatihan">
        <h2 class="mb-4">Tambah Data Pelatihan Baru</h2>
        <form action="<?= url('pelatihan') ?>" method="post" class="mx-auto" style="max-width: 600px;">
            <?= csrf_field() ?>
            <div class="mb-3">
                <label for="nama_pelatihan" class="form-label">Nama Pelatihan:</label>
                <input type="text" id="nama_pelatihan" name="nama_pelatihan" class="form-control" required>
            </div>
            <div class="mb-3">
                <label for="tanggal_mulai" class="form-label">Tanggal Mulai:</label>
                <input type="date" id="tanggal_mulai" name="tanggal_mulai" class="form-control" required>
            </div>
            <div class="mb-3">
                <label for="tanggal_selesai" class="form-label">Tanggal Selesai:</label>
                <input type="date" id="tanggal_selesai" name="tanggal_selesai" class="form-control" required>
            </div>
            <div class="mb-3">
                <label for="lokasi" class="form-label">Lokasi:</label>
                <input type="text" id="lokasi" name="lokasi" class="form-control" required>
            </div>
            <div class="mb-3">
                <label for="durasi" class="form-label">Durasi (jam):</label>
                <input type="number" id="durasi" name="durasi" class="form-control" required min="1">
            </div>
            <div class="mb-3">
                <label for="biaya" class="form-label">Biaya:</label>
                <input type="number" id="biaya" name="biaya" class="form-control" required min="0">
            </div>
            <button type="submit" class="btn btn-primary me-2">Tambah Pelatihan</button>
            <a href="<?= url('pelatihan') ?>" class="btn btn-secondary">Kembali</a>
        </form>
        <?php if (!empty($pesan)): ?><div class="pesan mt-3 alert alert-info"><?= e($pesan) ?></div><?php endif; ?>
    </section>
</main>
