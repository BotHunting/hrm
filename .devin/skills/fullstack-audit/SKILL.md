---
name: fullstack-audit
description: Audit frontend (UI/UX, aset, browser live via Chrome DevTools MCP) dan backend (PHP 8.6, MVC, PDO, CSRF, MySQL sim_hrm) untuk SIM HRM — CV. Saksana Antakara. Gunakan saat diminta mengaudit, mengecek UI live, atau verifikasi menyeluruh project.
---

# Skill: Full-Stack Audit SIM HRM

Audit terstruktur & berulang untuk project PHP native MVC (tanpa framework). Jalankan checklist sesuai scope yang diminta; laporkan temuan berprioritas (Critical/High/Medium/Low) dengan file:baris.

## Prasyarat

- **Chrome DevTools MCP**: server `chrome-devtools` via `npx -y chrome-devtools-mcp@latest --no-usage-statistics` (lihat `.devin/mcp_config.json`). Butuh Node.js LTS + Google Chrome. Verifikasi: `mcp_list_tools` server `chrome-devtools` → gunakan tool `navigate_page`/`new_page` ke `http://localhost/hrm/` (atau base path aktual).
- **PHP CLI**: bila tersedia, `php -l <file>` untuk syntax check; `php tests/smoke.php` untuk smoke test.
- **phpMyAdmin/MySQL**: database `sim_hrm`, charset `utf8mb4`.

## A. Checklist Frontend (UI/UX, Aset & Browser)

### A1. Audit statis
- [ ] Tidak ada CDN eksternal untuk aset yang sudah ada di `public/assets/vendor/` (Bootstrap, Bootstrap Icons, Boxicons, GLightbox, Isotope, Swiper, Waypoints, RemixIcon, Animate.css).
- [ ] Tidak ada link gambar/CSS/JS yang broken — cek `url('assets/...')`/`asset()` vs file riil di `public/assets/`.
- [ ] Tidak ada tombol/aksi dobel di satu halaman; aksi utama berada di `.action-bar` di bawah `#breadcrumbs`.
- [ ] Semua tabel data memakai `.table-responsive` + kolom aksi `.col-action` (`nowrap`, rata kanan).
- [ ] Semua nominal uang memakai `Rp ` + `number_format(..., 0, ',', '.')`; tanggal/bulan konsisten (`F Y` / `d M Y`).
- [ ] Setiap link `*/hapus/{id}` punya `data-confirm-post` (modal Bootstrap + CSRF) — bukan `confirm()` browser.
- [ ] Halaman internal memakai layout `layouts/dashboard.php` (sidebar, `#breadcrumbs`, `.toolbar`, `.js-live-search`); halaman publik `layouts/app.php`.
- [ ] Form create/edit: `csrf_field()`, `enctype="multipart/form-data"` bila ada upload, tombol Simpan/Batal.

### A2. Audit live via Chrome DevTools MCP
Untuk setiap halaman kunci — publik: `/`, `/about`, `/portfolio`, `/blog`, `/testimonials`, `/contact`, `/login`; internal (butuh login admin/ceo/karyawan): `/dashboard`, `/karyawan`, `/absensi`, `/kinerja`, `/pelatihan`, `/gaji`, `/pengguna`, `/laporan` (+ sub-laporan & cetak), `/kelola-blog`, `/kelola-galery`, `/kelola-testimoni`, `/kelola-tim`, `/profil`:

- [ ] Buka halaman → tidak ada error console ( merah ) & tidak ada request gagal di Network (404/500 untuk CSS/JS/gambar).
- [ ] Screenshot desktop (1280px) & mobile (390px) → tidak ada overflow horizontal, tabel tidak meluber, kartu proporsional.
- [ ] Live-search `.js-live-search` memfilter baris & menampilkan `.js-live-empty` saat tanpa hasil.
- [ ] Klik hapus → modal konfirmasi muncul → konfirmasi mengirim POST dengan `_csrf` (bukan GET langsung).
- [ ] Filter laporan bulan/tahun → data & link cetak membawa parameter `?bulan=&tahun=`; halaman cetak menampilkan label periode & `@media print` bersih.
- [ ] Form login: toggle password, validasi error, redirect sesuai role.

## B. Checklist Backend (PHP 8.6 + MVC + MySQL)

### B1. Kualitas kode PHP
- [ ] Semua file `app/`, `config/`, `public/`, `routes/` memakai `declare(strict_types=1);`.
- [ ] Bebas implicit nullable parameter, dynamic properties, dan API deprecated PHP 8.4–8.6 (`PDO::MYSQL_ATTR_*`, `utf8_encode`, dsb.).
- [ ] `composer.json` constraint php mencakup `^8.3 || ^8.4 || ^8.5 || ^8.6`.

### B2. Keamanan & arsitektur MVC
- [ ] Semua query via `Database::query($sql, $params)` prepared statements — tidak ada interpolasi input ke SQL.
- [ ] Semua output dinamis di view memakai `e()` (anti-XSS); konten blog `nl2br(e())`.
- [ ] Semua endpoint POST/PUT/DELETE memanggil `csrf_verify()` (gagal → 419); form menyertakan `csrf_field()`.
- [ ] Route internal & `/api/*` punya middleware `auth` (+ `role:admin,ceo` dsb.); otorisasi dicek server-side, bukan hanya menyembunyikan menu.
- [ ] Password: `password_hash()`/`password_verify()`; login punya rate limiting (5 gagal → lockout 5 menit).
- [ ] Upload gambar: `is_valid_image()` (magic bytes) + whitelist ekstensi + batas ukuran.
- [ ] Session: `use_strict_mode`, `use_only_cookies`, `cookie_httponly`, `cookie_samesite=Lax`, `cookie_secure` saat HTTPS.
- [ ] `config/database.php`: `APP_ENV=production` mewajibkan `DB_USER`/`DB_PASS` via env.

### B3. Database `sim_hrm`
- [ ] Skema sesuai `docs/sim_hrm.sql` + `docs/migrations/*.sql`; tabel baru punya migrasi + append ke `sim_hrm.sql`.
- [ ] Query kompatibel `STRICT_TRANS_TABLES` & `ONLY_FULL_GROUP_BY` (semua kolom non-agregat di GROUP BY / fungsional bergantung).
- [ ] Kolom uang bertipe DECIMAL; enum status konsisten `published`/`draft`.

### B4. Routing & error
- [ ] `routes/web.php` lengkap; base path subfolder (`/hrm`) ditangani `request_path()`/`url()`.
- [ ] Error HTTP terpusat `render_error()` → `errors/error.php` untuk 13 kode; `/api/*` mengembalikan JSON.
- [ ] `RoleMiddleware` mencatat penolakan 403 via `error_log`.

## C. Format Laporan Audit

1. Ringkasan eksekutif: jumlah temuan per level (Critical/High/Medium/Low).
2. Tabel temuan: `| Level | File:Baris | Temuan | Rekomendasi |`.
3. Bukti: screenshot path / output console / query yang diuji.
4. Daftar file yang diubah (bila perbaikan langsung dilakukan) + langkah verifikasi manual.
