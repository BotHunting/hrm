<?php
$img = static function (array $p): string {
    if (!empty($p['gambar'])) {
        $path = dirname(__DIR__, 3) . '/public/assets/img/portfolio/' . basename($p['gambar']);
        if (is_file($path)) {
            return url('assets/img/portfolio/' . basename($p['gambar']));
        }
    }
    return asset('img/portfolio/portfolio-1.jpg');
};
$tanggal = !empty($item['tanggal_proyek']) ? date('d F Y', strtotime($item['tanggal_proyek'])) : '-';
$prevUrl = !empty($prev) ? url('portfolio/details/' . urlencode($prev['slug'])) : null;
$nextUrl = !empty($next) ? url('portfolio/details/' . urlencode($next['slug'])) : null;
?>
<link rel="stylesheet" href="<?= url('assets/css/portfolio.css') ?>">

<main id="main">

    <!-- ======= Breadcrumbs ======= -->
    <section id="breadcrumbs" class="breadcrumbs">
        <div class="container">
            <div class="d-flex justify-content-between align-items-center">
                <h2><?= e($item['judul']) ?></h2>
                <nav aria-label="breadcrumb"><ol class="breadcrumb">
                    <li><a href="<?= url('/') ?>">Home</a></li>
                    <li><a href="<?= url('portfolio') ?>">Portofolio</a></li>
                    <li aria-current="page"><?= e($item['kategori']) ?></li>
                </ol></nav>
            </div>
        </div>
    </section>

    <!-- ======= Portfolio Details Section ======= -->
    <section id="portfolio-details" class="portfolio-details" style="padding-top:30px;">
        <div class="container">
            <div class="row gy-4">
                <div class="col-lg-8">
                    <img src="<?= e($img($item)) ?>" alt="<?= e($item['judul']) ?>" class="pf-detail-img">
                </div>
                <div class="col-lg-4">
                    <span class="pf-cat" style="display:inline-block;background:rgba(255,204,0,.18);color:#8a6d00;font-size:.7rem;font-weight:700;letter-spacing:.05em;text-transform:uppercase;padding:3px 10px;border-radius:999px;"><?= e($item['kategori']) ?></span>
                    <div class="portfolio-info mt-3">
                        <h3><?= e($item['judul']) ?></h3>
                        <ul>
                            <li><strong>Kategori</strong>: <?= e($item['kategori']) ?></li>
                            <?php if (!empty($item['klien'])): ?>
                            <li><strong>Klien</strong>: <?= e($item['klien']) ?></li>
                            <?php endif; ?>
                            <li><strong>Tanggal Proyek</strong>: <?= e($tanggal) ?></li>
                            <li><strong>Kontak</strong>: <a href="mailto:saksana.antakara@mailnesia.com">saksana.antakara@mailnesia.com</a></li>
                        </ul>
                    </div>
                    <div class="portfolio-description">
                        <p><?= nl2br(e($item['deskripsi'])) ?></p>
                    </div>
                </div>
            </div>

            <div class="pf-detail-nav">
                <?php if ($prevUrl): ?>
                    <a href="<?= e($prevUrl) ?>"><span>&larr;</span><span><span class="pf-nav-label">Sebelumnya</span><span class="pf-nav-title"><?= e($prev['judul']) ?></span></span></a>
                <?php else: ?>
                    <span></span>
                <?php endif; ?>
                <a href="<?= url('portfolio') ?>" style="max-width:200px;"><span><span class="pf-nav-label">Semua</span><span class="pf-nav-title">Kembali ke Galery</span></span></a>
                <?php if ($nextUrl): ?>
                    <a href="<?= e($nextUrl) ?>" class="pf-nav-next"><span><span class="pf-nav-label">Berikutnya</span><span class="pf-nav-title"><?= e($next['judul']) ?></span></span><span>&rarr;</span></a>
                <?php endif; ?>
            </div>
        </div>
    </section><!-- End Portfolio Details Section -->

</main><!-- End #main -->
