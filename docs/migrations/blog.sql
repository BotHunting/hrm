-- ============================================================
-- Migrasi: Tabel blog untuk SIM HRM — CV. Saksana Antakara
-- Database: sim_hrm
-- Jalankan di phpMyAdmin atau mysql client.
-- ============================================================

CREATE TABLE IF NOT EXISTS `blog` (
  `id_blog` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `judul` VARCHAR(255) NOT NULL,
  `slug` VARCHAR(255) NOT NULL,
  `kategori` VARCHAR(100) NOT NULL,
  `ringkasan` TEXT NOT NULL,
  `konten` LONGTEXT NOT NULL,
  `gambar` VARCHAR(255) NULL,
  `penulis` VARCHAR(100) NOT NULL,
  `tags` VARCHAR(255) NULL,
  `status` ENUM('published','draft') NOT NULL DEFAULT 'published',
  `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_blog`),
  UNIQUE KEY `uq_blog_slug` (`slug`),
  KEY `idx_blog_status` (`status`),
  KEY `idx_blog_kategori` (`kategori`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------- Seeder: artikel awal ----------------

INSERT INTO `blog` (`judul`, `slug`, `kategori`, `ringkasan`, `konten`, `gambar`, `penulis`, `tags`, `status`, `created_at`) VALUES
('CV. Saksana Antakara Resmi Beroperasi di Kota Metro', 'cv-saksana-antakara-resmi-beroperasi', 'Berita Perusahaan',
 'CV. Saksana Antakara hari ini resmi memulai kegiatan operasional di Jalan Pare 24 Metro Timur, Kota Metro, Provinsi Lampung.',
 'CV. Saksana Antakara dengan bangga mengumumkan dimulainya kegiatan operasional di Jalan Pare 24 Metro Timur, Kota Metro, Provinsi Lampung.\n\nPerusahaan yang bergerak di bidang jasa ini dibentuk dengan komitmen untuk menghadirkan layanan profesional, tepat waktu, dan berorientasi pada kepuasan pelanggan.\n\n"Kami percaya bahwa kepercayaan klien dibangun dari konsistensi dan kualitas kerja. Itulah alasan kami memulai langkah ini dengan tim yang solid dan semangat yang tinggi," ujar pihak manajemen.\n\nKe depan, CV. Saksana Antakara akan terus mengembangkan layanan serta memperluas jaringan kerja sama di wilayah Lampung dan sekitarnya.',
 NULL, 'Admin HRM', 'Perusahaan, Lampung, Kegiatan', 'published', '2025-01-05 09:00:00'),

('Layanan Kami: Solusi Jasa Profesional untuk Klien', 'layanan-jasa-profesional-untuk-klien', 'Berita Perusahaan',
 'Kenali rangkaian layanan yang ditawarkan CV. Saksana Antakara untuk mendukung kebutuhan proyek dan operasional Anda.',
 'CV. Saksana Antakara menyediakan berbagai layanan jasa yang dirancang untuk memenuhi kebutuhan klien dari berbagai sektor.\n\nLayanan kami mencakup konsultasi kebutuhan, pelaksanaan pekerjaan dengan standar mutu yang jelas, serta pendampingan hingga proyek selesai. Setiap tahapan dikerjakan oleh tim berpengalaman dengan pengawasan ketat.\n\nKami juga membuka kemitraan jangka panjang bagi klien yang membutuhkan dukungan berkesinambungan. Hubungi kami melalui halaman Kontak untuk diskusi lebih lanjut.',
 NULL, 'Admin HRM', 'Layanan, Perusahaan', 'published', '2025-01-12 10:30:00'),

('Pengumuman: Lowongan Posisi Staff Administrasi', 'lowongan-staff-administrasi', 'Karir & SDM',
 'CV. Saksana Antakara membuka lowongan posisi Staff Administrasi. Simak persyaratan dan cara melamar.',
 'CV. Saksana Antakara sedang membuka lowongan untuk posisi Staff Administrasi di kantor pusat Kota Metro.\n\nPersyaratan:\n- Minimal lulusan SMK/Sederajat\n- Menguasai Microsoft Office\n- Teliti, komunikatif, dan siap belajar sistem HRM internal\n\nLamaran dikirimkan ke email perusahaan dengan subjek "Lamaran - Staff Administrasi" paling lambat 14 hari sejak pengumuman ini.\n\nBergabunglah bersama tim kami dan kembangkan karir Anda di lingkungan kerja yang profesional.',
 NULL, 'Bagian SDM', 'Karir, Lowongan, SDM', 'published', '2025-01-20 08:15:00'),

('Kegiatan Internal: Pelatihan Keselamatan Kerja (K3)', 'pelatihan-keselamatan-kerja-k3', 'Kegiatan',
 'Seluruh karyawan mengikuti pelatihan Keselamatan dan Kesehatan Kerja untuk meningkatkan budaya kerja aman.',
 'Sebagai bagian dari komitmen perusahaan terhadap keselamatan kerja, CV. Saksana Antakara mengadakan pelatihan Keselamatan dan Kesehatan Kerja (K3) bagi seluruh karyawan.\n\nPelatihan mencakup identifikasi potensi bahaya, penggunaan alat pelindung diri (APD), dan prosedur tanggap darurat di lingkungan kerja.\n\n"Keselamatan adalah tanggung jawab bersama. Dengan pelatihan ini kami berharap setiap anggota tim memahami perannya dalam menciptakan lingkungan kerja yang aman," ujar koordinator pelatihan.\n\nSertifikat kelulusan diberikan kepada seluruh peserta yang menyelesaikan pelatihan.',
 NULL, 'Bagian SDM', 'K3, Pelatihan, Kegiatan', 'published', '2025-01-28 13:00:00'),

('Tips Produktivitas untuk Tim HR', 'tips-produktivitas-untuk-tim-hr', 'Edukasi',
 'Beberapa langkah praktis yang dapat diterapkan tim HR untuk meningkatkan produktivitas kerja sehari-hari.',
 'Produktivitas tim HR sangat menentukan kelancaran operasional perusahaan. Berikut beberapa tips yang dapat diterapkan:\n\n1. Rapikan administrasi data karyawan secara berkala\n2. Otomatisasi pelaporan absensi dan penggajian\n3. Jadwalkan evaluasi kinerja secara konsisten\n4. Manfaatkan sistem informasi untuk pengambilan keputusan\n\nDengan proses yang rapi dan terstruktur, tim HR dapat fokus pada pengembangan SDM, bukan sekadar urusan administrasi.',
 NULL, 'Admin HRM', 'Edukasi, HRM, Produktivitas', 'draft', '2025-02-02 09:00:00');
