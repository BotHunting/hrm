-- Migrasi: komponen tunjangan kinerja per penilaian.
-- Rumus: nominal_kinerja = ROUND(persentase_absensi / 100 * besaran_tunjangan)
-- persentase_absensi = hadir / hari kerja efektif bulan tsb (logika modul Absensi).
-- Jalankan sekali setelah kinerja_nominal.sql.

ALTER TABLE `kinerja_laporan`
    ADD COLUMN `persentase_absensi` DECIMAL(5,1) NULL DEFAULT NULL AFTER `nominal_kinerja`,
    ADD COLUMN `besaran_tunjangan` INT NULL DEFAULT NULL AFTER `persentase_absensi`;
