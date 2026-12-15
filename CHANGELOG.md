# Changelog

Semua perubahan penting pada proyek ini didokumentasikan di sini.
Format mengikuti [Keep a Changelog](https://keepachangelog.com/id/1.1.0/);
riwayat versi detail per modul ada di [README.md — Riwayat Versi](README.md#riwayat-versi).

## [1.5.0] — Belum dirilis

### Ditambahkan
- Kartu statistik kehadiran admin + filter status absensi + badge keterangan berwarna (`Absensi::hariIni()`)
- Strip total kehadiran setahun untuk karyawan (hadir/izin/sakit/alpha + persentase)
- Bulk action checkbox di `/gaji` (cetak terpilih, rekalkulasi, hapus massal) dan `/laporan/gaji` (cetak terpilih via `?ids=`)
- Endpoint `GET /gaji/cetak-terpilih` — slip gaji A4 gabungan untuk ID terpilih
- `tests/gaji_calculation_test.php` — 18 assertion skenario perhitungan gaji
- Helper `tanggal_label()` — format tanggal Indonesia ("14 Des 2026")
- Sidebar menu dikelompokkan per role dengan label grup
- Counter "Menampilkan X data" otomatis di semua toolbar live-search

### Diperbaiki
- **PPh gaji 2,5% kini dari gaji bruto** (sebelumnya dari tarif harian → total gaji bisa minus); rumus terpusat di `Gaji::hitung()`, dipakai modul gaji, slip, laporan & cetak
- Validasi input absensi: tanggal (`checkdate`), format jam, whitelist keterangan + `flash_old_input()`
- Toggle kolom jam pada form absensi sesuai status (non-Hadir tidak wajib jam)
- Warning PHP `array offset on null` di `/karyawan/edit/{id invalid}`
- Label `for`↔`id` yang tidak terpasang di form karyawan & profil
- Tabel laporan gaji 12 → 7 kolom (hilang scroll horizontal)
- CLS gambar mitra di homepage publik (dimensi `width`/`height` + `height:auto`)

### Diubah
- `Gaji::hitung()` mengembalikan `gaji_kehadiran`, `gaji_bruto`, `tunjangan_nilai` tambahan
- Data `gaji` & `gaji_laporan` lama di-rekalkulasi dengan rumus baru

## [1.4.0]

- Aksesibilitas breadcrumb (`aria-label`, `aria-current`) di 57 view
- Action-bar seragam + live-search toolbar + empty state
- Format Rupiah konsisten, jam kosong `-`, label lengkap, touch target ≥36px
- `print.css` — cetak A4 standar (kop surat, `thead` berulang, tanda tangan)

## [1.3.3] s.d. [1.0]

Lihat [README.md — Riwayat Versi](README.md#riwayat-versi) untuk detail lengkap.
