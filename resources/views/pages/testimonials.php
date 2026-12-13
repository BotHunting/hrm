<?php
$fotoUrl = static function (array $t): ?string {
    if (empty($t['foto'])) {
        return null;
    }
    $name = basename($t['foto']);
    $path = dirname(__DIR__, 3) . '/public/assets/img/testimonials/' . $name;
    return is_file($path) ? url('assets/img/testimonials/' . $name) : null;
};
$stars = static function (int $rating): string {
    $out = '';
    for ($i = 1; $i <= 5; $i++) {
        $out .= '<i class="bx ' . ($i <= $rating ? 'bxs-star' : 'bx-star') . '"></i>';
    }
    return $out;
};
?>
<main id="main">

    <!-- ======= Breadcrumbs ======= -->
    <section id="breadcrumbs" class="breadcrumbs">
        <div class="container">
            <div class="d-flex justify-content-between align-items-center">
                <h2>Testimonials</h2>
                <nav aria-label="breadcrumb"><ol class="breadcrumb">
                    <li><a href="<?= url('/') ?>">Home</a></li>
                    <li aria-current="page">Testimonials</li>
                </ol></nav>
            </div>
        </div>
    </section><!-- End Breadcrumbs -->

    <!-- ======= Testimonials Section ======= -->
    <section id="testimonials" class="testimonials">
        <div class="container">

            <?php if (empty($items)): ?>
                <div class="alert alert-secondary text-center">Belum ada testimoni yang dipublikasikan.</div>
            <?php endif; ?>

            <div class="row">
                <?php foreach ($items as $i => $t):
                    $foto = $fotoUrl($t);
                    $initial = strtoupper(substr($t['nama'], 0, 1));
                ?>
                <div class="col-lg-6">
                    <div class="testimonial-item<?= $i % 2 === 1 ? ' mt-4 mt-lg-0' : ($i > 0 ? ' mt-4' : '') ?>">
                        <?php if ($foto): ?>
                            <img src="<?= e($foto) ?>" class="testimonial-img" alt="<?= e($t['nama']) ?>">
                        <?php else: ?>
                            <div class="testimonial-img d-flex align-items-center justify-content-center" style="background:#ffcc00;color:#1e2a38;font-weight:700;font-size:2rem;width:90px;height:90px;border-radius:50%;margin:0 auto 15px;"><?= e($initial) ?></div>
                        <?php endif; ?>
                        <h3><?= e($t['nama']) ?></h3>
                        <h4><?= e(trim($t['jabatan'] . ($t['perusahaan'] ? ' — ' . $t['perusahaan'] : ''))) ?></h4>
                        <div class="mb-2" style="color:#f5b301;font-size:1.1rem;"><?= $stars((int) $t['rating']) ?></div>
                        <p>
                            <i class="bx bxs-quote-alt-left quote-icon-left"></i>
                            <?= nl2br(e($t['isi_testimoni'])) ?>
                            <i class="bx bxs-quote-alt-right quote-icon-right"></i>
                        </p>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>

        </div>
    </section><!-- End Testimonials Section -->

</main><!-- End #main -->
