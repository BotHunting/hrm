-- Migrasi: tabel pengaturan identitas situs & konfigurasi global.
-- Menyimpan identitas perusahaan (tanpa hardcode di view) + besaran tunjangan
-- kinerja default yang dapat diubah khusus CEO.
-- Jalankan sekali. Idempotent: periksa tabel dulu bila ragu.

CREATE TABLE IF NOT EXISTS `pengaturan_situs` (
  `id` INT NOT NULL AUTO_INCREMENT,
  `nama_perusahaan` VARCHAR(255) DEFAULT NULL,
  `alamat` TEXT DEFAULT NULL,
  `telepon` VARCHAR(50) DEFAULT NULL,
  `email` VARCHAR(255) DEFAULT NULL,
  `website` VARCHAR(255) DEFAULT NULL,
  `logo` VARCHAR(255) DEFAULT NULL,
  `besaran_tunjangan_kinerja` INT NOT NULL DEFAULT 0,
  `updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO `pengaturan_situs`
  (`nama_perusahaan`, `alamat`, `telepon`, `email`, `website`, `logo`, `besaran_tunjangan_kinerja`)
SELECT 'CV. Saksana Antakara',
       'Jl. Pare No.24, Tejoagung, Kec. Metro Timur, Kota Metro, Lampung 34123',
       NULL, 'saksana.antakara@mailnesia.com', NULL, 'assets/img/Logo.jpeg', 1000000
WHERE NOT EXISTS (SELECT 1 FROM `pengaturan_situs`);
