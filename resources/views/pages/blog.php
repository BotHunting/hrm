<?php
$img = static function (array $p): string {
    if (!empty($p['gambar'])) {
        return url('assets/img/blog/' . basename($p['gambar']));
    }
    // Fallback bergilir blog-1..5.jpg agar tiap artikel tanpa gambar tetap terlihat rapi
    $n = ((int) ($p['id_blog'] ?? 0) % 5) + 1;
    return asset('img/blog/blog-' . $n . '.jpg');
};
$tgl = static function (?string $dt): string {
    return $dt ? date('d M Y', strtotime($dt)) : '-';
};
$qs = static function (array $over = []) use ($q, $kategori, $tag): string {
    $p = array_filter(array_merge(['q' => $q, 'kategori' => $kategori, 'tag' => $tag], $over));
    return $p ? '?' . http_build_query($p) : '';
};
?>
<main id="main">

    <!-- ======= Breadcrumbs ======= -->
    <section id="breadcrumbs" class="breadcrumbs">
        <div class="container">
            <div class="d-flex justify-content-between align-items-center">
                <h2>Blog</h2>
                <nav aria-label="breadcrumb"><ol class="breadcrumb">
                    <li><a href="<?= url('/') ?>">Home</a></li>
                    <li aria-current="page">Blog</li>
                </ol></nav>
            </div>
        </div>
    </section><!-- End Breadcrumbs -->

    <!-- ======= Blog Section ======= -->
    <section id="blog" class="blog">
        <div class="container" data-aos="fade-up">

            <div class="row">

                <div class="col-lg-8 entries">

                    <?php if (!empty($pesan)): ?>
                        <div class="alert alert-info"><?= e($pesan) ?></div>
                    <?php endif; ?>

                    <?php if (empty($posts)): ?>
                        <div class="alert alert-secondary text-center">
                            <h4>Tidak ada artikel</h4>
                            <p class="mb-0">
                                <?php if ($q !== '' || $kategori !== '' || $tag !== ''): ?>
                                    Tidak ada artikel yang cocok dengan pencarian/filter Anda.
                                    <a href="<?= url('blog') ?>">Reset filter</a>
                                <?php else: ?>
                                    Belum ada artikel yang dipublikasikan.
                                <?php endif; ?>
                            </p>
                        </div>
                    <?php endif; ?>

                    <?php foreach ($posts as $post): ?>
                    <article class="entry">

                        <div class="entry-img">
                            <img src="<?= e($img($post)) ?>" alt="<?= e($post['judul']) ?>" class="img-fluid">
                        </div>

                        <h2 class="entry-title">
                            <a href="<?= url('blog/' . urlencode($post['slug'])) ?>"><?= e($post['judul']) ?></a>
                        </h2>

                        <div class="entry-meta">
                            <ul>
                                <li class="d-flex align-items-center"><i class="bi bi-person"></i> <?= e($post['penulis']) ?></li>
                                <li class="d-flex align-items-center"><i class="bi bi-clock"></i> <time datetime="<?= e($post['created_at']) ?>"><?= e($tgl($post['created_at'])) ?></time></li>
                                <li class="d-flex align-items-center"><i class="bi bi-tag"></i> <?= e($post['kategori']) ?></li>
                            </ul>
                        </div>

                        <div class="entry-content">
                            <p><?= e($post['ringkasan']) ?></p>
                            <div class="read-more">
                                <a href="<?= url('blog/' . urlencode($post['slug'])) ?>">Read More</a>
                            </div>
                        </div>

                    </article><!-- End blog entry -->
                    <?php endforeach; ?>

                    <?php if ($pages > 1): ?>
                    <div class="blog-pagination">
                        <ul class="justify-content-center">
                            <?php for ($i = 1; $i <= $pages; $i++): ?>
                                <li class="<?= $i === $page ? 'active' : '' ?>">
                                    <a href="<?= url('blog' . $qs(['page' => $i])) ?>"><?= $i ?></a>
                                </li>
                            <?php endfor; ?>
                        </ul>
                    </div>
                    <?php endif; ?>

                    <p class="text-muted small mt-3"><?= $total ?> artikel ditemukan</p>

                </div><!-- End blog entries list -->

                <div class="col-lg-4">

                    <div class="sidebar">

                        <h3 class="sidebar-title">Search</h3>
                        <div class="sidebar-item search-form">
                            <form action="<?= url('blog') ?>" method="get">
                                <input type="text" name="q" value="<?= e($q) ?>" placeholder="Cari artikel...">
                                <?php if ($kategori !== ''): ?><input type="hidden" name="kategori" value="<?= e($kategori) ?>"><?php endif; ?>
                                <?php if ($tag !== ''): ?><input type="hidden" name="tag" value="<?= e($tag) ?>"><?php endif; ?>
                                <button type="submit"><i class="bi bi-search"></i></button>
                            </form>
                        </div><!-- End sidebar search form -->

                        <h3 class="sidebar-title">Categories</h3>
                        <div class="sidebar-item categories">
                            <ul>
                                <li><a href="<?= url('blog' . $qs(['kategori' => null, 'page' => null])) ?>">Semua <span>(<?= $total ?>)</span></a></li>
                                <?php foreach ($kategoriList as $cat): ?>
                                <li>
                                    <a href="<?= url('blog' . $qs(['kategori' => $cat['kategori'], 'page' => null])) ?>">
                                        <?= e($cat['kategori']) ?> <span>(<?= (int) $cat['jumlah'] ?>)</span>
                                    </a>
                                </li>
                                <?php endforeach; ?>
                            </ul>
                        </div><!-- End sidebar categories -->

                        <h3 class="sidebar-title">Recent Posts</h3>
                        <div class="sidebar-item recent-posts">
                            <?php foreach ($recent as $r): ?>
                            <div class="post-item clearfix">
                                <img src="<?= e($img($r)) ?>" alt="">
                                <h4><a href="<?= url('blog/' . urlencode($r['slug'])) ?>"><?= e($r['judul']) ?></a></h4>
                                <time datetime="<?= e($r['created_at']) ?>"><?= e($tgl($r['created_at'])) ?></time>
                            </div>
                            <?php endforeach; ?>
                            <?php if (empty($recent)): ?>
                                <p class="text-muted">Belum ada artikel.</p>
                            <?php endif; ?>
                        </div><!-- End sidebar recent posts -->

                        <?php if (!empty($tags)): ?>
                        <h3 class="sidebar-title">Tags</h3>
                        <div class="sidebar-item tags">
                            <ul>
                                <?php foreach ($tags as $t): ?>
                                <li><a href="<?= url('blog' . $qs(['tag' => $t, 'page' => null])) ?>"><?= e($t) ?></a></li>
                                <?php endforeach; ?>
                            </ul>
                        </div><!-- End sidebar tags -->
                        <?php endif; ?>

                    </div><!-- End sidebar -->

                </div><!-- End blog sidebar -->

            </div>

        </div>
    </section><!-- End Blog Section -->

</main><!-- End #main -->
