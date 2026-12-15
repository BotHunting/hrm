<section id="hero">
    <div id="heroCarousel" data-bs-interval="5000" class="carousel slide carousel-fade" data-bs-ride="carousel">
        <div class="carousel-inner" role="listbox">
            <div class="carousel-item active" style="background-image: url(<?= url('assets/img/slide/slide-1.jpg') ?>)">
                <div class="carousel-container">
                    <div class="container">
                        <h2 class="animate__animated animate__fadeInDown">CV. Saksana Antakara</h2>
                        <p class="animate__animated animate__fadeInUp">Mitra terpercaya untuk kebutuhan konstruksi dan jasa di Provinsi Lampung.</p>
                        <a href="<?= url('login') ?>" class="btn-get-started animate__animated animate__fadeInUp scrollto">Login Portal Pegawai</a>
                    </div>
                </div>
            </div>
            <div class="carousel-item" style="background-image: url(<?= url('assets/img/slide/slide-2.jpg') ?>)">
                <div class="carousel-container">
                    <div class="container">
                        <h2 class="animate__animated animate__fadeInDown">Tentang Kami</h2>
                        <p class="animate__animated animate__fadeInUp">Profil perusahaan, portofolio proyek, dan layanan yang kami tawarkan.</p>
                        <a href="<?= url('about') ?>" class="btn-get-started animate__animated animate__fadeInUp scrollto">Selengkapnya</a>
                    </div>
                </div>
            </div>
            <div class="carousel-item" style="background-image: url(<?= url('assets/img/slide/slide-3.jpg') ?>)">
                <div class="carousel-container">
                    <div class="container">
                        <h2 class="animate__animated animate__fadeInDown">Hubungi Kami</h2>
                        <p class="animate__animated animate__fadeInUp">Punya pertanyaan atau proyek? Tim kami siap membantu.</p>
                        <a href="<?= url('contact') ?>" class="btn-get-started animate__animated animate__fadeInUp scrollto">Hubungi Kami</a>
                    </div>
                </div>
            </div>
        </div>
        <a class="carousel-control-prev" href="#heroCarousel" role="button" data-bs-slide="prev">
            <span class="carousel-control-prev-icon bi bi-chevron-left" aria-hidden="true"></span>
        </a>
        <a class="carousel-control-next" href="#heroCarousel" role="button" data-bs-slide="next">
            <span class="carousel-control-next-icon bi bi-chevron-right" aria-hidden="true"></span>
        </a>
    </div>
</section>

<main id="main">
    <section id="about" class="about">
        <div class="container">
            <div class="row content">
                <div class="col-lg-6">
                    <h2>CV. Saksana Antakara</h2>
                    <h3>Perusahaan yang bergerak di bidang jasa dengan komitmen pada kualitas, ketepatan waktu, dan kepuasan pelanggan.</h3>
                </div>
                <div class="col-lg-6 pt-4 pt-lg-0">
                    <p>Berdomisili di Kota Metro, Provinsi Lampung, CV. Saksana Antakara melayani kebutuhan klien dengan profesionalisme dan dedikasi tinggi.</p>
                    <ul>
                        <li><i class="ri-check-double-line"></i> Pengalaman bertahun-tahun di bidang layanan</li>
                        <li><i class="ri-check-double-line"></i> Tim kerja profesional dan terampil</li>
                        <li><i class="ri-check-double-line"></i> Komitmen pada mutu dan ketepatan waktu</li>
                    </ul>
                    <p class="fst-italic">Kunjungi halaman portofolio dan testimoni untuk melihat rekam jejak layanan kami.</p>
                </div>
            </div>
        </div>
    </section>

    <section id="services" class="services">
        <div class="container">
            <div class="section-title">
                <h2>Layanan & Informasi</h2>
                <p>Jelajahi informasi publik perusahaan kami</p>
            </div>
            <div class="row">
                <div class="col-md-6">
                    <div class="icon-box">
                        <i class="bi bi-building"></i>
                        <h4><a href="<?= url('about') ?>">Tentang Perusahaan</a></h4>
                        <p>Profil, visi misi, dan informasi lengkap CV. Saksana Antakara.</p>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="icon-box">
                        <i class="bi bi-images"></i>
                        <h4><a href="<?= url('portfolio') ?>">Portofolio & Galeri</a></h4>
                        <p>Lihat hasil kerja dan dokumentasi proyek yang telah kami kerjakan.</p>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="icon-box">
                        <i class="bi bi-journal-text"></i>
                        <h4><a href="<?= url('blog') ?>">Blog</a></h4>
                        <p>Artikel, berita, dan kegiatan terbaru perusahaan.</p>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="icon-box">
                        <i class="bi bi-person-check"></i>
                        <h4><a href="<?= url('testimonials') ?>">Testimonials</a></h4>
                        <p>Kata puas dari klien dan mitra kerja kami.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section id="clients" class="clients">
        <div class="container">
            <div class="section-title">
                <h2>Mitra & Klien</h2>
                <p>Dipercaya oleh berbagai mitra di Lampung</p>
            </div>
            <div class="row align-items-center">
                <?php
                // Dimensi natural logo mitra — memberi aspect-ratio ke browser
                // agar tidak ada layout shift saat lazy-load.
                $clientDims = [1 => [437, 349], 2 => [3890, 2168], 3 => [1600, 1200], 4 => [1182, 596], 5 => [512, 512], 6 => [348, 332]];
                for ($i = 1; $i <= 6; $i++):
                    [$cw, $ch] = $clientDims[$i];
                ?>
                <div class="col-lg-2 col-md-4 col-6">
                    <img src="<?= asset('img/clients/client-' . $i . '.png') ?>" alt="Mitra <?= $i ?>" width="<?= $cw ?>" height="<?= $ch ?>" loading="lazy" decoding="async">
                </div>
                <?php endfor; ?>
            </div>
        </div>
    </section>

    <section id="cta" class="cta">
        <div class="container">
            <div class="row">
                <div class="col-lg-9 text-center text-lg-start">
                    <h3>Portal Pegawai SIM HRM</h3>
                    <p>Sudah terdaftar sebagai karyawan? Login untuk mengakses absensi, kinerja, pelatihan, dan layanan HR lainnya.</p>
                </div>
                <div class="col-lg-3 text-center text-lg-end">
                    <a class="cta-btn" href="<?= url('login') ?>">Login Sekarang</a>
                </div>
            </div>
        </div>
    </section>
</main>
