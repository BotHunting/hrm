<section id="hero">
    <div id="heroCarousel" data-bs-interval="5000" class="carousel slide carousel-fade" data-bs-ride="carousel">
        <div class="carousel-inner" role="listbox">
            <div class="carousel-item active" style="background-image: url(<?= url('assets/img/slide/slide-1.jpg') ?>)">
                <div class="carousel-container">
                    <div class="container">
                        <h2 class="animate__animated animate__fadeInDown">Welcome to <span>Sistem Informasi Manajemen Human Resource</span></h2>
                        <p class="animate__animated animate__fadeInUp">Sistem ini dirancang untuk membantu Anda mengelola data karyawan, payroll, absensi, dan berbagai aspek HR lainnya dengan mudah dan efisien.</p>
                    </div>
                </div>
            </div>
            <div class="carousel-item" style="background-image: url(<?= url('assets/img/slide/slide-2.jpg') ?>)">
                <div class="carousel-container">
                    <div class="container">
                        <h2 class="animate__animated animate__fadeInDown">Halo, Tim Hebat!</h2>
                        <p class="animate__animated animate__fadeInUp">Mari ciptakan tim yang lebih kuat dan produktif dengan SIM HRM.</p>
                    </div>
                </div>
            </div>
            <div class="carousel-item" style="background-image: url(<?= url('assets/img/slide/slide-3.jpg') ?>)">
                <div class="carousel-container">
                    <div class="container">
                        <h2 class="animate__animated animate__fadeInDown">Bangun Masa Depan HR yang Lebih Cerah dengan SIM HRM!</h2>
                        <p class="animate__animated animate__fadeInUp">Sistem ini membantu Anda dalam Meningkatkan Efisiensi, Akurasi, dan Kinerja Tim.</p>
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
                    <h2>Selamat datang di SIM HRM!</h2>
                    <h3>Sistem Informasi Manajemen Human Resource (SIM HRM) adalah platform terintegrasi yang membantu perusahaan mengoptimalkan pengelolaan sumber daya manusia (SDM).</h3>
                </div>
                <div class="col-lg-6 pt-4 pt-lg-0">
                    <p>Sistem Informasi Manajemen Human Resource (SIM HRM) adalah platform terintegrasi yang dirancang untuk membantu perusahaan mengoptimalkan pengelolaan sumber daya manusia (SDM).</p>
                    <ul>
                        <li><i class="ri-check-double-line"></i> Meningkatkan produktivitas tim HR Anda</li>
                        <li><i class="ri-check-double-line"></i> Meminimalisir kesalahan dan menghemat waktu</li>
                        <li><i class="ri-check-double-line"></i> Membuat keputusan HR yang lebih strategis</li>
                    </ul>
                    <p class="fst-italic">Sistem kami mempermudah pengelolaan data karyawan, menotomatiskan proses payroll dan absensi, serta menyediakan analisa untuk pengambilan keputusan HR yang lebih baik.</p>
                </div>
            </div>
        </div>
    </section>

    <section id="services" class="services">
        <div class="container">
            <div class="row">
                <?php
                $meta = [
                    'karyawan' => ['Karyawan', 'bi bi-people', 'Kelola data karyawan secara lengkap dan terpusat'],
                    'absensi'  => ['Absensi', 'bi bi-calendar-check', 'Catat absensi masuk dan keluar secara real-time'],
                    'kinerja'  => ['Kinerja', 'bi bi-bar-chart-line', 'Lakukan penilaian kinerja karyawan secara berkala'],
                    'pelatihan' => ['Pelatihan', 'bi bi-book', 'Kelola program pelatihan dan pengembangan karyawan'],
                    'gaji'     => ['Penggajian', 'bi bi-currency-dollar', 'Pastikan kepatuhan terhadap peraturan ketenagakerjaan'],
                    'pengguna' => ['Pengguna', 'bi bi-person', 'Kelola akun pengguna dan hak akses'],
                    'laporan'  => ['Pelaporan', 'bi bi-file-text', 'Dapatkan laporan HR yang komprehensif'],
                    'profil'   => ['Profil', 'bi bi-person-circle', 'Perbarui data diri dan informasi pribadi'],
                ];
                foreach (nav_tabs() as $tab):
                    $m = $meta[$tab['route']] ?? [$tab['label'], 'bi bi-grid', ''];
                ?>
                <div class="col-md-6">
                    <div class="icon-box">
                        <i class="<?= e($m[1]) ?>"></i>
                        <h4><a href="<?= url($tab['route']) ?>"><?= e($m[0]) ?></a></h4>
                        <p><?= e($m[2]) ?></p>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>
</main>
