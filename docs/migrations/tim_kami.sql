-- ============================================================
-- Migrasi: Tabel tim_kami untuk SIM HRM
-- Database: sim_hrm — CV. Saksana Antakara
-- Referensi gambar: public/assets/img/tim/ (fallback img/team/)
-- ============================================================

CREATE TABLE IF NOT EXISTS `tim_kami` (
  `id_tim` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `nama_divisi` VARCHAR(150) NOT NULL,
  `peran_singkat` VARCHAR(180) NOT NULL,
  `deskripsi` TEXT NOT NULL,
  `foto` VARCHAR(255) NULL,
  `urutan` INT UNSIGNED NOT NULL DEFAULT 0,
  `status` ENUM('published','draft') NOT NULL DEFAULT 'published',
  `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_tim`),
  KEY `idx_tim_status` (`status`),
  KEY `idx_tim_urutan` (`urutan`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `tim_kami` (`nama_divisi`, `peran_singkat`, `deskripsi`, `foto`, `urutan`, `status`) VALUES
('Manajemen', 'Perencanaan & Strategi', 'Memimpin perencanaan strategis, koordinasi antar divisi, dan pengambilan keputusan untuk menjaga arah perusahaan tetap tepat sasaran.', 'team-1.jpg', 1, 'published'),
('Operasional', 'Pelaksanaan Layanan', 'Menjalankan seluruh aktivitas layanan sehari-hari dengan disiplin, tanggap, dan mengutamakan ketepatan hasil kerja.', 'team-2.jpg', 2, 'published'),
('Kualitas', 'Standar & Kontrol Mutu', 'Menetapkan dan mengawasi standar mutu agar setiap hasil kerja konsisten, terukur, dan sesuai harapan klien.', 'team-3.jpg', 3, 'published'),
('HR & Umum', 'Dukungan Internal', 'Mengelola administrasi internal, pengembangan SDM, dan kebutuhan operasional perusahaan secara efisien.', 'team-4.jpg', 4, 'published');
