-- Migrasi: nominal/besaran kinerja per penilaian (editable khusus CEO)
-- Tabel: kinerja_laporan — menyimpan nilai rupiah nominal kinerja.
-- Aman dijalankan berulang? Tidak — jalankan sekali. NULL = belum diisi.

ALTER TABLE `kinerja_laporan`
    ADD COLUMN `nominal_kinerja` INT NULL DEFAULT NULL AFTER `saran_rekomendasi`;
