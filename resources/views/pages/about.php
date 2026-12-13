<main id="main">
    <section id="about" class="about">
        <div class="container">
            <div class="section-title">
                <h2>Tentang Perusahaan</h2>
                <p>Profil CV. Saksana Antakara</p>
            </div>
            <div class="row content">
                <div class="col-lg-6">
                    <h2>CV. Saksana Antakara</h2>
                    <p>CV. Saksana Antakara adalah perusahaan yang beralamat di Jalan Pare 24 Metro Timur, Kota Metro, Provinsi Lampung.</p>
                    <p>Kami melayani berbagai kebutuhan jasa dengan mengutamakan kualitas hasil kerja, ketepatan waktu, dan kepuasan pelanggan. Setiap proyek ditangani dengan pendekatan profesional, terstruktur, dan berorientasi pada hasil.</p>
                </div>
                <div class="col-lg-6 pt-4 pt-lg-0">
                    <h3>Visi</h3>
                    <p>Menjadi perusahaan jasa terpercaya yang dikenal karena kualitas, integritas, dan pelayanan terbaik di wilayah Lampung.</p>
                    <h3>Misi</h3>
                    <ul>
                        <li><i class="ri-check-double-line"></i> Memberikan layanan profesional dan berkualitas</li>
                        <li><i class="ri-check-double-line"></i> Membangun hubungan kerja sama jangka panjang dengan klien</li>
                        <li><i class="ri-check-double-line"></i> Mengembangkan kompetensi tim secara berkelanjutan</li>
                    </ul>
                </div>
            </div>
        </div>
    </section>

    <section id="contact" class="contact">
        <div class="container">
            <div class="row">
                <div class="col-lg-5 d-flex align-items-stretch">
                    <div class="info">
                        <div class="address">
                            <i class="bi bi-geo-alt"></i>
                            <h4>Alamat</h4>
                            <p>Jalan Pare 24 Metro Timur,<br>Kota Metro, Provinsi Lampung</p>
                        </div>
                        <div class="email">
                            <i class="bi bi-envelope"></i>
                            <h4>Email</h4>
                            <p>saksana.antakara@mailnesia.com</p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-7 mt-5 mt-lg-0 d-flex align-items-stretch">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="icon-box">
                                <i class="bi bi-briefcase"></i>
                                <h3>Layanan Kami</h3>
                                <p>Layanan jasa profesional dengan standar kerja yang terukur dan hasil yang memuaskan.</p>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="icon-box">
                                <i class="bi bi-people"></i>
                                <h3>Tim Profesional</h3>
                                <p>Didukung tim kerja berpengalaman dan berkomitmen tinggi terhadap setiap proyek.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section id="team" class="team team-cards">
        <div class="container" data-aos="fade-up">
            <div class="section-title">
                <h2>Tim Kami</h2>
                <p>Profesionalisme dalam setiap lini pekerjaan</p>
            </div>
            <div class="row">
                <?php
                $tim = [
                    ['team-1.jpg', 'Manajemen', 'Perencanaan & Strategi', 'Memimpin perencanaan strategis, koordinasi antar divisi, dan pengambilan keputusan untuk menjaga arah perusahaan tetap tepat sasaran.'],
                    ['team-2.jpg', 'Operasional', 'Pelaksanaan Layanan', 'Menjalankan seluruh aktivitas layanan sehari-hari dengan disiplin, tanggap, dan mengutamakan ketepatan hasil kerja.'],
                    ['team-3.jpg', 'Kualitas', 'Standar & Kontrol Mutu', 'Menetapkan dan mengawasi standar mutu agar setiap hasil kerja konsisten, terukur, dan sesuai harapan klien.'],
                    ['team-4.jpg', 'HR & Umum', 'Dukungan Internal', 'Mengelola administrasi internal, pengembangan SDM, dan kebutuhan operasional perusahaan secara efisien.'],
                ];
                foreach ($tim as [$foto, $nama, $jabatan, $desc]): ?>
                <div class="col-lg-3 col-md-6">
                    <div class="member">
                        <div class="pic"><img src="<?= asset('img/team/' . $foto) ?>" class="img-fluid" alt="Tim <?= e($nama) ?>" loading="lazy" decoding="async"></div>
                        <div class="member-info">
                            <h4><?= e($nama) ?></h4>
                            <span><?= e($jabatan) ?></span>
                            <p class="member-desc"><?= e($desc) ?></p>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>
</main>
