<?php
// Layout utama — digantikan header.php + footer.php lama.
// Variabel yang diharapkan dari view: $title, $active, $content, $allowed_tabs, $page_titles
$title = $title ?? 'SIM Saksana Antakara';
$active = $active ?? '';
$current_page = $active;
$logged_in = !empty($_SESSION['logged_in']) && $_SESSION['logged_in'] === true;
$allowed_tabs = [];
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <title><?= e($title) ?> — SIM Saksana Antakara</title>
    <meta content="Sistem Informasi Manajemen Human Resource" name="description">
    <link href="<?= url('assets/img/favicon.png') ?>" rel="icon">
    <link href="<?= url('assets/img/apple-touch-icon.png') ?>" rel="apple-touch-icon">
    <link href="https://fonts.googleapis.com/css?family=Open+Sans:300,300i,400,400i,600,600i,700,700i|Raleway:300,300i,400,400i,500,500i,600,600i,700,700i|Poppins:300,300i,400,400i,500,500i,600,600i,700,700i" rel="stylesheet">
    <link href="<?= url('assets/vendor/animate.css/animate.min.css') ?>" rel="stylesheet">
    <link href="<?= url('assets/vendor/bootstrap/css/bootstrap.min.css') ?>" rel="stylesheet">
    <link href="<?= url('assets/vendor/bootstrap-icons/bootstrap-icons.css') ?>" rel="stylesheet">
    <link href="<?= url('assets/vendor/boxicons/css/boxicons.min.css') ?>" rel="stylesheet">
    <link href="<?= url('assets/vendor/glightbox/css/glightbox.min.css') ?>" rel="stylesheet">
    <link href="<?= url('assets/vendor/remixicon/remixicon.css') ?>" rel="stylesheet">
    <link href="<?= url('assets/vendor/swiper/swiper-bundle.min.css') ?>" rel="stylesheet">
    <link href="<?= url('assets/css/style.css') ?>" rel="stylesheet">
</head>

<body>
    <header id="header" class="fixed-top d-flex align-items-center">
        <div class="container d-flex align-items-center">
            <h1 class="logo me-auto d-flex align-items-center gap-2"><a href="<?= url('/') ?>" class="d-flex align-items-center gap-2 text-decoration-none"><img src="<?= url('assets/img/Logo.jpeg') ?>" alt="Logo CV. Saksana Antakara" style="height:38px;width:38px;object-fit:cover;border-radius:8px;">CV. Saksana Antakara</a></h1>
            <nav id="navbar" class="navbar">
                <ul>
                    <li><a href="<?= url('/') ?>">Beranda</a></li>
                    <li><a href="<?= url('about') ?>">Tentang</a></li>
                    <li><a href="<?= url('portfolio') ?>">Galery</a></li>
                    <li><a href="<?= url('blog') ?>">Blog</a></li>
                    <li><a href="<?= url('testimonials') ?>">Testimonials</a></li>
                    <li><a href="<?= url('contact') ?>">Kontak</a></li>
                    <?php if ($logged_in): ?>
                        <li><a href="<?= url('dashboard') ?>" class="getstarted">Dashboard</a></li>
                    <?php else: ?>
                        <li><a href="<?= url('login') ?>" class="getstarted">Login</a></li>
                    <?php endif; ?>
                </ul>
                <i class="bi bi-list mobile-nav-toggle" role="button" aria-label="Toggle navigasi"></i>
            </nav>
        </div>
    </header>

    <?= $content ?>

    <footer id="footer">
        <div class="footer-top">
            <div class="container">
                <div class="row">
                    <div class="col-lg-3 col-md-6">
                        <div class="footer-info">
                            <h3>CV. Saksana Antakara</h3>
                            <p>
                                Jalan Pare 24 Metro Timur,<br>
                                Kota Metro Provinsi Lampung<br><br>
                                <strong>Email:</strong> saksana.antakara@mailnesia.com
                            </p>
                            <div class="social-links mt-3">
                                <a href="#" class="twitter" aria-label="Twitter"><i class="bx bxl-twitter"></i></a>
                                <a href="#" class="facebook" aria-label="Facebook"><i class="bx bxl-facebook"></i></a>
                                <a href="#" class="instagram" aria-label="Instagram"><i class="bx bxl-instagram"></i></a>
                                <a href="#" class="linkedin" aria-label="LinkedIn"><i class="bx bxl-linkedin"></i></a>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-2 col-md-6 footer-links">
                        <h4>Menu</h4>
                        <ul>
                            <li><i class="bx bx-chevron-right"></i> <a href="<?= url('about') ?>">Tentang Perusahaan</a></li>
                            <li><i class="bx bx-chevron-right"></i> <a href="<?= url('portfolio') ?>">Galery</a></li>
                            <li><i class="bx bx-chevron-right"></i> <a href="<?= url('blog') ?>">Blog</a></li>
                            <li><i class="bx bx-chevron-right"></i> <a href="<?= url('testimonials') ?>">Testimonials</a></li>
                            <li><i class="bx bx-chevron-right"></i> <a href="<?= url('contact') ?>">Kontak</a></li>
                            <?php if ($logged_in): ?>
                                <li><i class="bx bx-chevron-right"></i> <a href="<?= url('dashboard') ?>">Dashboard</a></li>
                            <?php else: ?>
                                <li><i class="bx bx-chevron-right"></i> <a href="<?= url('login') ?>">Login Pegawai</a></li>
                            <?php endif; ?>
                        </ul>
                    </div>
                    <div class="col-lg-3 col-md-6 footer-links">
                        <h4>Services</h4>
                        <ul>
                            <li><i class="bx bx-chevron-right"></i> <a href="<?= url('portfolio') ?>">Galery</a></li>
                            <li><i class="bx bx-chevron-right"></i> <a href="<?= url('blog') ?>">Blog</a></li>
                            <li><i class="bx bx-chevron-right"></i> <a href="<?= url('contact') ?>">Contact</a></li>
                        </ul>
                    </div>
                    <div class="col-lg-4 col-md-6 footer-newsletter">
                        <h4>Survey Kepuasan</h4>
                        <p>Bantu kami meningkatkan layanan dengan mengisi survey kepuasan.</p>
                        <a href="https://forms.gle/qRqwSL511cKfdhZ87" class="btn btn-primary" target="_blank" rel="noopener">Isi Survey</a>
                    </div>
                </div>
            </div>
        </div>
        <div class="container">
            <div class="copyright">
                &copy; <?= date('Y') ?> <strong><span>Human Resource Management</span></strong>. CV. Saksana Antakara
            </div>
            <div class="credits">
                <a href="https://teer.id/hunty/" rel="noopener">Bot Hunting Company Limited</a>
            </div>
        </div>
    </footer>

    <a href="#" class="back-to-top d-flex align-items-center justify-content-center" aria-label="Kembali ke atas"><i class="bi bi-arrow-up-short"></i></a>

    <script src="<?= url('assets/vendor/bootstrap/js/bootstrap.bundle.min.js') ?>"></script>
    <script src="<?= url('assets/vendor/glightbox/js/glightbox.min.js') ?>"></script>
    <script src="<?= url('assets/vendor/isotope-layout/isotope.pkgd.min.js') ?>"></script>
    <script src="<?= url('assets/vendor/swiper/swiper-bundle.min.js') ?>"></script>
    <script src="<?= url('assets/vendor/waypoints/noframework.waypoints.js') ?>"></script>
    <script src="<?= url('assets/vendor/php-email-form/validate.js') ?>"></script>
    <script src="<?= url('assets/js/main.js') ?>"></script>
</body>

</html>
