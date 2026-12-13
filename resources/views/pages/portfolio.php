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
$total = count($items);
?>
<link rel="stylesheet" href="<?= url('assets/css/portfolio.css') ?>">

<main id="main">

    <!-- ======= Breadcrumbs ======= -->
    <section id="breadcrumbs" class="breadcrumbs">
        <div class="container">
            <div class="d-flex justify-content-between align-items-center">
                <h2>Portofolio</h2>
                <nav aria-label="breadcrumb"><ol class="breadcrumb">
                    <li><a href="<?= url('/') ?>">Home</a></li>
                    <li aria-current="page">Portofolio</li>
                </ol></nav>
            </div>
        </div>
    </section><!-- End Breadcrumbs -->

    <!-- ======= Portfolio Section ======= -->
    <section id="portfolio" class="portfolio" style="padding-top:30px;">
        <div class="container">

            <?php if (!empty($pesan)): ?>
                <div class="alert alert-info"><?= e($pesan) ?></div>
            <?php endif; ?>

            <?php if ($total > 0 || !empty($kategori)): ?>
            <div class="pf-toolbar">
                <div class="pf-search">
                    <i class="bi bi-search"></i>
                    <input type="text" id="pfSearch" placeholder="Cari portofolio (judul, kategori, klien)..." autocomplete="off">
                </div>
                <ul class="pf-filters" id="pfFilters">
                    <li><button type="button" class="active" data-filter="all">Semua<span class="count">(<?= $total ?>)</span></button></li>
                    <?php foreach ($kategori as $k): ?>
                    <li><button type="button" data-filter="<?= e(\App\Models\Blog::slugify($k)) ?>"><?= e($k) ?><span class="count">(<?= (int) ($counts[$k] ?? 0) ?>)</span></button></li>
                    <?php endforeach; ?>
                </ul>
            </div>
            <?php endif; ?>

            <div class="pf-grid" id="pfGrid">

                <?php if (empty($items)): ?>
                    <div class="pf-empty">Belum ada item portofolio yang dipublikasikan.</div>
                <?php endif; ?>

                <?php foreach ($items as $item):
                    $filterKey = \App\Models\Blog::slugify((string) $item['kategori']);
                    $detailUrl = url('portfolio/details/' . urlencode($item['slug']) . '?modal=1');
                    $fullUrl = url('portfolio/details/' . urlencode($item['slug']));
                ?>
                <article class="pf-card" data-category="<?= e($filterKey) ?>"
                         data-search="<?= e(strtolower($item['judul'] . ' ' . $item['kategori'] . ' ' . ($item['klien'] ?? '') . ' ' . $item['deskripsi'])) ?>">
                    <div class="pf-thumb">
                        <a href="<?= e($img($item)) ?>" data-gallery="portfolioGallery" class="portfolio-lightbox" title="<?= e($item['judul']) ?>">
                            <img src="<?= e($img($item)) ?>" alt="<?= e($item['judul']) ?>" loading="lazy" decoding="async">
                        </a>
                        <div class="pf-overlay">
                            <a href="<?= e($img($item)) ?>" data-gallery="portfolioGallery" class="portfolio-lightbox" title="Perbesar Foto <?= e($item['judul']) ?>" aria-label="Perbesar foto"><i class="bx bx-expand-alt"></i></a>
                            <a href="<?= e($detailUrl) ?>" class="portfolio-details-lightbox" data-glightbox="type: external" title="Lihat Detail" aria-label="Lihat detail"><i class="bx bx-link"></i></a>
                        </div>
                    </div>
                    <div class="pf-body">
                        <span class="pf-cat"><?= e($item['kategori']) ?></span>
                        <h3><a href="<?= e($fullUrl) ?>"><?= e($item['judul']) ?></a></h3>
                        <div class="pf-meta">
                            <?php if (!empty($item['klien'])): ?><span><i class="bi bi-building"></i> <?= e($item['klien']) ?></span><?php endif; ?>
                            <?php if (!empty($item['tanggal_proyek'])): ?><span><i class="bi bi-calendar3"></i> <?= e(date('d M Y', strtotime($item['tanggal_proyek']))) ?></span><?php endif; ?>
                        </div>
                    </div>
                </article>
                <?php endforeach; ?>

                <div class="pf-empty" id="pfNoResult" hidden>Tidak ada portofolio yang cocok dengan pencarian/filter Anda.</div>

            </div>

        </div>
    </section><!-- End Portfolio Section -->

</main><!-- End #main -->

<script>
(function () {
    var search = document.getElementById('pfSearch');
    var filters = document.getElementById('pfFilters');
    var grid = document.getElementById('pfGrid');
    if (!grid) return;
    var cards = Array.prototype.slice.call(grid.querySelectorAll('.pf-card'));
    var noResult = document.getElementById('pfNoResult');
    var activeFilter = 'all';
    var query = '';

    function apply() {
        var visible = 0;
        cards.forEach(function (card) {
            var catOk = activeFilter === 'all' || card.dataset.category === activeFilter;
            var q = query.trim().toLowerCase();
            var textOk = q === '' || (card.dataset.search || '').indexOf(q) !== -1;
            var show = catOk && textOk;
            card.hidden = !show;
            if (show) visible++;
        });
        if (noResult) noResult.hidden = visible > 0;
    }

    if (search) {
        search.addEventListener('input', function () {
            query = search.value;
            apply();
        });
    }
    if (filters) {
        filters.addEventListener('click', function (e) {
            var btn = e.target.closest('button[data-filter]');
            if (!btn) return;
            filters.querySelectorAll('button').forEach(function (b) { b.classList.remove('active'); });
            btn.classList.add('active');
            activeFilter = btn.dataset.filter;
            apply();
        });
    }
})();
</script>
