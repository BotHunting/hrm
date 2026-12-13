<main id="main">

    <!-- ======= Breadcrumbs ======= -->
    <section id="breadcrumbs" class="breadcrumbs">
        <div class="container">
            <div class="d-flex justify-content-between align-items-center">
                <h2>Detail Portofolio</h2>
                <ol>
                    <li><a href="<?= url('/') ?>">Home</a></li>
                    <li><a href="<?= url('portfolio') ?>">Portofolio</a></li>
                    <li>Detail</li>
                </ol>
            </div>
        </div>
    </section>

    <!-- ======= Portfolio Details Section ======= -->
    <section id="portfolio-details" class="portfolio-details">
        <div class="container">
            <div class="row gy-4">
                <div class="col-lg-8">
                    <div class="portfolio-details-slider swiper">
                        <div class="swiper-wrapper align-items-center">
                            <div class="swiper-slide">
                                <img src="<?= asset('img/portfolio/portfolio-details-1.jpg') ?>" alt="Portofolio 1">
                            </div>
                            <div class="swiper-slide">
                                <img src="<?= asset('img/portfolio/portfolio-details-2.jpg') ?>" alt="Portofolio 2">
                            </div>
                            <div class="swiper-slide">
                                <img src="<?= asset('img/portfolio/portfolio-details-3.jpg') ?>" alt="Portofolio 3">
                            </div>
                        </div>
                        <div class="swiper-pagination"></div>
                    </div>
                </div>
                <div class="col-lg-4">
                    <div class="portfolio-info">
                        <h3>Catering</h3>
                        <ul>
                            <li><strong>Category</strong>: Food</li>
                            <li><strong>Client</strong>: CV. Saksana Antakara</li>
                            <li><strong>Menu date</strong>: 01 March, 2024</li>
                            <li><strong>Order</strong>: <a href="mailto:saksana.antakara@mailnesia.com">saksana.antakara@mailnesia.com</a></li>
                        </ul>
                    </div>
                    <div class="portfolio-description">
                        <h2>Nikmati Kelezatan Kuliner Favoritmu</h2>
                        <p>
                            Temukan berbagai pilihan menu makanan dan minuman lezat dari berbagai restoran favoritmu.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section><!-- End Portfolio Details Section -->

</main><!-- End #main -->
