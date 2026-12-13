<section id="breadcrumbs" class="breadcrumbs">
    <div class="container">
        <div class="d-flex justify-content-between align-items-center">
            <h2>Laporan</h2>
            <nav aria-label="breadcrumb"><ol class="breadcrumb"><li><a href="<?= url('dashboard') ?>">Home</a></li><li aria-current="page">Laporan</li></ol></nav>
        </div>
    </div>
</section>

<div class="container action-bar d-flex flex-wrap gap-2 mb-3">
    <a href="<?= url('dashboard') ?>" class="btn btn-outline-secondary btn-sm"><i class="bi bi-arrow-left me-1"></i>Kembali ke Dashboard</a>
    <a href="<?= url('laporan/cetak/absensi') ?>" target="_blank" rel="noopener" class="btn btn-outline-success btn-sm"><i class="bi bi-printer me-1"></i>Cetak Laporan Absensi</a>
</div>

<section id="services" class="services">
    <div class="container">
        <div class="row">
            <?php
            $kartu = [
                ['bi-briefcase', 'Laporan Kuantitas SDM', 'kuantitas-sdm', 'Laporan tentang jumlah karyawan dan distribusi mereka dalam berbagai posisi atau departemen.'],
                ['bi-card-checklist', 'Laporan Absensi', 'laporan/absensi', 'Laporan tentang kehadiran karyawan dalam periode waktu tertentu.'],
                ['bi-bar-chart', 'Laporan Kinerja', 'laporan/kinerja', 'Laporan tentang kinerja karyawan berdasarkan penilaian atau evaluasi.'],
                ['bi-binoculars', 'Laporan Pelatihan', 'laporan/pelatihan', 'Laporan tentang pelatihan yang diikuti oleh karyawan dan hasilnya.'],
                ['bi-brightness-high', 'Laporan Gaji', 'laporan/gaji', 'Laporan tentang pembayaran gaji kepada karyawan, termasuk detail komponen gaji.'],
                ['bi-calendar4-week', 'Besaran Gaji', 'besaran-gaji', 'Informasi tentang besaran gaji yang berlaku di perusahaan untuk setiap jabatan atau level.'],
            ];
            foreach ($kartu as [$icon, $judul, $href, $desc]): ?>
            <div class="col-md-6 mt-4 mt-md-0">
                <div class="icon-box">
                    <i class="bi <?= e($icon) ?>"></i>
                    <h4><a href="<?= url($href) ?>"><?= e($judul) ?></a></h4>
                    <p><?= e($desc) ?></p>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<section id="features" class="features">
    <div class="container">
        <div class="section-title">
            <h2>Features</h2>
            <p>Check our Features</p>
        </div>
        <div class="row">
            <div class="col-lg-3">
                <ul class="nav nav-tabs flex-column">
                    <?php foreach ($kartu as $i => [$icon, $judul, $href, $desc]): ?>
                    <li class="nav-item">
                        <a class="nav-link <?= $i === 0 ? 'active show' : '' ?>" data-bs-toggle="tab" href="#tab-<?= $i + 1 ?>"><?= e($judul) ?></a>
                    </li>
                    <?php endforeach; ?>
                </ul>
            </div>
            <div class="col-lg-9 mt-4 mt-lg-0">
                <div class="tab-content">
                    <?php
                    $deskripsi = [
                        ['Analisis Jumlah Karyawan', 'Pantau jumlah karyawan per divisi, jenis kelamin, dan status pekerjaan untuk memahami struktur SDM perusahaan Anda', 'Gunakan data ini untuk mengevaluasi kebutuhan rekrutmen, perencanaan suksesi, dan strategi pengembangan SDM yang efektif'],
                        ['Rekapitulasi Kehadiran Karyawan', 'Dapatkan ringkasan tingkat absensi karyawan per bulan, divisi, dan individu', 'Analisa pola absensi, identifikasi potensi masalah, dan tingkatkan disiplin karyawan dengan laporan ini'],
                        ['Evaluasi Pencapaian Karyawan', 'Pantau performa karyawan melalui penilaian berkala dan identifikasi area yang perlu ditingkatkan', 'Gunakan data ini untuk memberikan umpan balik yang konstruktif, mendorong pengembangan diri karyawan, dan meningkatkan kinerja tim secara keseluruhan'],
                        ['Rekapitulasi Program Pelatihan', 'Lacak partisipasi karyawan dalam program pelatihan dan ukur efektivitasnya', 'Identifikasi kebutuhan pelatihan di masa depan, tingkatkan skillset karyawan, dan dukung pengembangan karir mereka'],
                        ['Rincian Distribusi Gaji', 'Dapatkan informasi detail mengenai gaji karyawan per divisi, jabatan, dan periode pembayaran', 'Lakukan analisis kesetaraan gaji, kelola anggaran gaji, dan pastikan kepatuhan terhadap peraturan ketenagakerjaan'],
                        ['Struktur Gaji Karyawan', 'Lihat tabel gaji standar berdasarkan divisi, jabatan, dan tingkat pengalaman', 'Gunakan informasi ini untuk menentukan gaji yang kompetitif, meningkatkan retensi karyawan, dan membangun struktur gaji yang adil dan transparan'],
                    ];
                    foreach ($deskripsi as $i => [$judul, $p1, $p2]): ?>
                    <div class="tab-pane <?= $i === 0 ? 'active show' : '' ?>" id="tab-<?= $i + 1 ?>">
                        <div class="row">
                            <div class="col-lg-8 details order-2 order-lg-1">
                                <h3><?= e($judul) ?></h3>
                                <p class="fst-italic"><?= e($p1) ?></p>
                                <p><?= e($p2) ?></p>
                            </div>
                            <div class="col-lg-4 text-center order-1 order-lg-2">
                                <img src="<?= url('assets/img/features-' . ($i + 1) . '.png') ?>" alt="<?= e($judul) ?>" class="img-fluid" loading="lazy">
                            </div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </div>
</section>
