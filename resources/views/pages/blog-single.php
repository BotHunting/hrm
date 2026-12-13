<?php
$img = static function (array $p): string {
    if (!empty($p['gambar'])) {
        return url('assets/img/blog/' . basename($p['gambar']));
    }
    $n = ((int) ($p['id_blog'] ?? 0) % 5) + 1;
    return asset('img/blog/blog-' . $n . '.jpg');
};
$tgl = static function (?string $dt): string {
    return $dt ? date('d M Y', strtotime($dt)) : '-';
};
$postTags = array_filter(array_map('trim', explode(',', (string) ($artikel['tags'] ?? ''))));
?>
<main id="main">

    <!-- ======= Breadcrumbs ======= -->
    <section id="breadcrumbs" class="breadcrumbs">
        <div class="container">
            <div class="d-flex justify-content-between align-items-center">
                <h2><?= e($artikel['judul']) ?></h2>
                <nav aria-label="breadcrumb"><ol class="breadcrumb">
                    <li><a href="<?= url('/') ?>">Home</a></li>
                    <li><a href="<?= url('blog') ?>">Blog</a></li>
                    <li aria-current="page"><?= e($artikel['kategori']) ?></li>
                </ol></nav>
            </div>
        </div>
    </section><!-- End Breadcrumbs -->

    <!-- ======= Blog Single Section ======= -->
    <section id="blog" class="blog">
        <div class="container" data-aos="fade-up">

            <div class="row">

                <div class="col-lg-8 entries">

                    <article class="entry entry-single">

                        <div class="entry-img">
                            <img src="<?= e($img($artikel)) ?>" alt="<?= e($artikel['judul']) ?>" class="img-fluid">
                        </div>

                        <h2 class="entry-title">
                            <?= e($artikel['judul']) ?>
                        </h2>

                        <div class="entry-meta">
                            <ul>
                                <li class="d-flex align-items-center"><i class="bi bi-person"></i> <?= e($artikel['penulis']) ?></li>
                                <li class="d-flex align-items-center"><i class="bi bi-clock"></i> <time datetime="<?= e($artikel['created_at']) ?>"><?= e($tgl($artikel['created_at'])) ?></time></li>
                                <li class="d-flex align-items-center"><i class="bi bi-tag"></i> <?= e($artikel['kategori']) ?></li>
                            </ul>
                        </div>

                        <div class="entry-content">
                            <?php foreach (preg_split('/\R{2,}/', trim($artikel['konten'])) as $para): ?>
                                <?php if (trim($para) !== ''): ?>
                                    <p><?= nl2br(e(trim($para))) ?></p>
                                <?php endif; ?>
                            <?php endforeach; ?>
                        </div>

                        <div class="entry-footer">
                            <i class="bi bi-folder"></i>
                            <ul class="cats">
                                <li><a href="<?= url('blog?kategori=' . urlencode($artikel['kategori'])) ?>"><?= e($artikel['kategori']) ?></a></li>
                            </ul>

                            <?php if (!empty($postTags)): ?>
                            <i class="bi bi-tags"></i>
                            <ul class="tags">
                                <?php foreach ($postTags as $t): ?>
                                <li><a href="<?= url('blog?tag=' . urlencode($t)) ?>"><?= e($t) ?></a></li>
                                <?php endforeach; ?>
                            </ul>
                            <?php endif; ?>
                        </div>

                    </article><!-- End blog entry -->

                    <div class="blog-author d-flex align-items-center">
                        <img src="<?= asset('img/blog/blog-author.jpg') ?>" alt="<?= e($artikel['penulis']) ?>" style="width:64px;height:64px;border-radius:50%;object-fit:cover;">
                        <div>
                            <h4><?= e($artikel['penulis']) ?></h4>
                            <p>Penulis artikel di CV. Saksana Antakara.</p>
                        </div>
                    </div><!-- End blog author bio -->

                </div><!-- End blog entries list -->

                <div class="col-lg-4">

                    <div class="sidebar">

                        <h3 class="sidebar-title">Search</h3>
                        <div class="sidebar-item search-form">
                            <form action="<?= url('blog') ?>" method="get">
                                <input type="text" name="q" placeholder="Cari artikel...">
                                <button type="submit"><i class="bi bi-search"></i></button>
                            </form>
                        </div><!-- End sidebar search form -->

                        <h3 class="sidebar-title">Categories</h3>
                        <div class="sidebar-item categories">
                            <ul>
                                <li><a href="<?= url('blog') ?>">Semua</a></li>
                                <?php foreach ($kategoriList as $cat): ?>
                                <li>
                                    <a href="<?= url('blog?kategori=' . urlencode($cat['kategori'])) ?>">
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
                        </div><!-- End sidebar recent posts -->

                        <?php if (!empty($tags)): ?>
                        <h3 class="sidebar-title">Tags</h3>
                        <div class="sidebar-item tags">
                            <ul>
                                <?php foreach ($tags as $t): ?>
                                <li><a href="<?= url('blog?tag=' . urlencode($t)) ?>"><?= e($t) ?></a></li>
                                <?php endforeach; ?>
                            </ul>
                        </div><!-- End sidebar tags -->
                        <?php endif; ?>

                    </div><!-- End sidebar -->

                </div><!-- End blog sidebar -->

            </div>

        </div>
    </section><!-- End Blog Single Section -->

</main><!-- End #main -->
