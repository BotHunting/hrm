-- ============================================================
-- Migrasi: Tabel galery & testimonials untuk SIM HRM
-- Database: sim_hrm — CV. Saksana Antakara
-- Referensi gambar: public/assets/img/portfolio/ & testimonials/
-- ============================================================

CREATE TABLE IF NOT EXISTS `galery` (
  `id_galery` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `judul` VARCHAR(255) NOT NULL,
  `slug` VARCHAR(255) NOT NULL,
  `kategori` VARCHAR(100) NOT NULL,
  `klien` VARCHAR(150) NULL,
  `tanggal_proyek` DATE NULL,
  `deskripsi` TEXT NOT NULL,
  `gambar` VARCHAR(255) NOT NULL,
  `urutan` INT NOT NULL DEFAULT 0,
  `status` ENUM('published','draft') NOT NULL DEFAULT 'published',
  `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_galery`),
  UNIQUE KEY `uq_galery_slug` (`slug`),
  KEY `idx_galery_status` (`status`),
  KEY `idx_galery_kategori` (`kategori`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `testimonials` (
  `id_testimoni` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `nama` VARCHAR(150) NOT NULL,
  `jabatan` VARCHAR(150) NOT NULL,
  `perusahaan` VARCHAR(150) NULL,
  `isi_testimoni` TEXT NOT NULL,
  `rating` TINYINT UNSIGNED NOT NULL DEFAULT 5,
  `foto` VARCHAR(255) NULL,
  `urutan` INT NOT NULL DEFAULT 0,
  `status` ENUM('published','draft') NOT NULL DEFAULT 'published',
  `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_testimoni`),
  KEY `idx_testimoni_status` (`status`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------- Seeder: galery ----------------

INSERT INTO `galery` (`judul`, `slug`, `kategori`, `klien`, `tanggal_proyek`, `deskripsi`, `gambar`, `urutan`, `status`, `created_at`) VALUES
('Layanan Catering Kantor', 'layanan-catering-kantor', 'Layanan', 'PT Sinar Abadi', '2024-03-01',
 'Penyediaan layanan katering untuk acara dan kebutuhan harian perkantoran dengan menu bervariasi dan bergizi.',
 'portfolio-1.jpg', 1, 'published', '2024-03-01 09:00:00'),

('Dokumentasi Kegiatan Perusahaan', 'dokumentasi-kegiatan-perusahaan', 'Kegiatan', 'Internal', '2024-04-15',
 'Dokumentasi rangkaian kegiatan internal perusahaan termasuk pertemuan koordinasi dan apresiasi karyawan.',
 'portfolio-2.jpg', 2, 'published', '2024-04-15 09:00:00'),

('Fasilitas Ruang Meeting', 'fasilitas-ruang-meeting', 'Fasilitas', 'Internal', '2024-05-10',
 'Ruang meeting modern yang nyaman untuk diskusi tim, presentasi, dan pertemuan dengan klien.',
 'portfolio-3.jpg', 3, 'published', '2024-05-10 09:00:00'),

('Proyek Pelayanan Klien', 'proyek-pelayanan-klien', 'Proyek', 'CV. Barokah Jaya', '2024-06-20',
 'Dokumentasi pengerjaan proyek layanan untuk klien korporat hingga serah terima.',
 'portfolio-4.jpg', 4, 'published', '2024-06-20 09:00:00'),

('Layanan Perawatan Fasilitas', 'layanan-perawatan-fasilitas', 'Layanan', 'PT Maju Bersama', '2024-07-05',
 'Program perawatan dan pemeliharaan fasilitas untuk menjaga kenyamanan dan keamanan lingkungan kerja.',
 'portfolio-5.jpg', 5, 'published', '2024-07-05 09:00:00'),

('Kegiatan Team Building', 'kegiatan-team-building', 'Kegiatan', 'Internal', '2024-08-12',
 'Dokumentasi kegiatan team building untuk mempererat kekompakan dan komunikasi antar tim.',
 'portfolio-6.jpg', 6, 'published', '2024-08-12 09:00:00'),

('Dokumentasi Pelatihan Karyawan', 'dokumentasi-pelatihan-karyawan', 'Dokumentasi', 'Internal', '2024-09-18',
 'Foto kegiatan pelatihan pengembangan kompetensi karyawan yang diselenggarakan perusahaan.',
 'portfolio-7.jpg', 7, 'published', '2024-09-18 09:00:00'),

('Proyek Infrastruktur Pendukung', 'proyek-infrastruktur-pendukung', 'Proyek', 'Dinas Pekerjaan Umum', '2024-10-25',
 'Dokumentasi proyek penyediaan dukungan infrastruktur dan sarana pendukung kegiatan.',
 'portfolio-8.jpg', 8, 'published', '2024-10-25 09:00:00'),

('Layanan Kebersihan & Sanitasi', 'layanan-kebersihan-sanitasi', 'Layanan', 'RS Sehat Sentosa', '2024-11-08',
 'Layanan kebersihan dan sanitasi area dengan standar kebersihan tinggi dan jadwal teratur.',
 'portfolio-9.jpg', 9, 'draft', '2024-11-08 09:00:00');

-- ---------------- Seeder: testimonials ----------------

INSERT INTO `testimonials` (`nama`, `jabatan`, `perusahaan`, `isi_testimoni`, `rating`, `foto`, `urutan`, `status`, `created_at`) VALUES
('Budi Santoso', 'Direktur Operasional', 'PT Sinar Abadi',
 'CV. Saksana Antakara sangat profesional dalam pelayanan. Timnya responsif, kerja cepat, dan hasilnya memuaskan. Sangat direkomendasikan untuk kerja sama jangka panjang.',
 5, 'testimonials-1.jpg', 1, 'published', '2024-03-10 10:00:00'),

('Sari Wulandari', 'Kepala Bagian Umum', 'CV. Barokah Jaya',
 'Sistem pelayanan yang rapi dan komunikatif. Setiap kebutuhan kami ditangani dengan cepat dan tepat. Partner yang bisa diandalkan.',
 5, 'testimonials-2.jpg', 2, 'published', '2024-04-22 10:00:00'),

('Ahmad Hidayat', 'Manajer HRD', 'PT Maju Bersama',
 'Tim yang solid dan berdedikasi. Proses kerja sama berjalan lancar dari awal hingga selesai. Kami puas dengan hasilnya.',
 4, 'testimonials-3.jpg', 3, 'published', '2024-05-30 10:00:00'),

('Rina Kusuma', 'Owner', 'Toko Berkah Jaya',
 'Pelayanan yang ramah dan cepat. Masalah kecil pun ditangani dengan serius. Sangat senang bekerja sama.',
 5, 'testimonials-4.jpg', 4, 'published', '2024-07-14 10:00:00'),

('Dedi Prasetyo', 'Kepala Proyek', 'PT Karya Nusa',
 'Kualitas kerja konsisten dan tepat waktu. Komunikasi selama proyek berjalan sangat baik.',
 4, 'testimonials-5.jpg', 5, 'published', '2024-09-05 10:00:00'),

('Fitri Handayani', 'Supervisor', 'Dinas Pendidikan',
 'Meskipun baru beberapa kali bekerja sama, pelayanan selalu memuaskan. Semoga kerja sama terus berlanjut.',
 5, NULL, 6, 'published', '2024-11-20 10:00:00');
