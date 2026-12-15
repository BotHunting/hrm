# SIM HRM — CV. Saksana Antakara

Sistem Informasi Manajemen Human Resource (HRM) berbasis web untuk internal perusahaan. Dibangun dengan PHP native berarsitektur **MVC gaya Laravel** (Front Controller + Router + Middleware + Model PDO + View) tanpa framework dan tanpa dependency eksternal.

- **Author:** Bot Hunting
- **TikTok:** [@bot.hunting](https://www.tiktok.com/@bot.hunting)
- **Web/Blog:** [github.com/BotHunting](https://github.com/BotHunting)

---

## Fitur

**Portal Publik** (`layouts/app.php`): Beranda (`/`), Tentang & Tim Kami (`/about`), Galeri/Portofolio (`/portfolio`), Blog (`/blog`), Testimonials (`/testimonials`), Kontak (`/contact`).

**Ruang Kerja Internal** (`layouts/dashboard.php`, auth + role `admin`/`ceo`/`karyawan`):

- Manajemen karyawan, pengguna, master jabatan & besaran gaji
- Absensi: self-service masuk/keluar/izin/sakit + input admin & absen alpha (bolos); kartu statistik kehadiran hari ini, filter status cepat, badge keterangan berwarna, rekap bulanan + total tahun untuk karyawan, validasi tanggal/jam & `old()` input
- Kinerja: penilaian bulanan (`kinerja` + `kinerja_laporan`)
- Pelatihan: CRUD, peserta, penilaian/nilai, grafik Chart.js
- Penggajian: perhitungan otomatis terpusat di `Gaji::hitung()` — PPh 2,5% **dari gaji bruto** (bukan tarif harian), tunjangan kinerja hanya bila hadir > 0, total tidak pernah minus; bulk action checkbox (cetak terpilih A4, rekalkulasi ulang, hapus massal)
- Pelaporan: absensi, gaji, kinerja, pelatihan, kuantitas SDM — filter periode seragam + halaman cetak **A4** (kop surat, tabel `thead` berulang, blok tanda tangan, `@page` portrait/landscape); laporan gaji 7 kolom ringkas + cetak karyawan terpilih via `?ids=`
- CMS Konten Publik: Kelola Blog, Kelola Galery, Kelola Testimoni, Kelola Tim Kami (`/kelola-tim`)
- UX internal: sidebar menu dikelompokkan per role (Operasional SDM / Laporan & Keuangan / CMS Konten Publik / Akun), page header + breadcrumb semantik (`nav[aria-label]`, `aria-current`), action-bar seragam, live-search toolbar + counter "Menampilkan X data" otomatis, modal konfirmasi hapus ber-CSRF, format Rupiah & tanggal Indonesia (`tanggal_label()`) konsisten
- API JSON `/api/*` untuk kebutuhan AJAX
- Redirect 301 untuk seluruh URL lama berekstensi `.php`

## Stack

- **PHP 8.6.0** (`declare(strict_types=1)` di semua file, tanpa dependency eksternal) + PDO — kompatibel MySQL **9.4.0** / MariaDB 10.6+ (`utf8mb4`, database `sim_hrm`)
- **Apache 2.4.71+** (`.htaccess` root → `public/`), **phpMyAdmin 5.2.3** untuk manajemen DB
- Bootstrap 5, Bootstrap Icons, vanilla JS, Chart.js (lokal di `public/assets/vendor/`)
- Tanpa Composer dependency — `composer.json` hanya PSR-4 autoload `App\`
- Tidak ada build step

## Struktur Proyek

```
public/                  # Web root (index.php front controller, .htaccess, assets/)
app/
  Core/                  # Router, Controller, Database (PDO), helpers, ErrorHandler
  Http/Controllers/      # Logika per modul
  Http/Middleware/       # AuthMiddleware, RoleMiddleware
  Models/                # Model PDO per tabel
config/                  # app.php, database.php
resources/views/
  layouts/               # app.php (publik), dashboard.php (sidebar internal), menu.php
  pages/                 # view halaman publik (home, about, blog, portfolio, ...)
  <modul>/               # view per modul internal & laporan/cetak_*
routes/web.php           # Seluruh route GET/POST + /api/*
docs/                    # ARSITEKTUR.md, AUDIT.md, sim_hrm.sql, migrations/
.devin/skills/           # Skill agen (fullstack-audit, dsb.)
```

## Instalasi & Menjalankan

1. Clone repository, lalu arahkan docroot ke `public/` (disarankan) atau biarkan `.htaccess` root yang meneruskan request; untuk dev subfolder, akses via `http://localhost/hrm/`.
2. Import skema database `docs/sim_hrm.sql` ke database `sim_hrm` (phpMyAdmin / mysql CLI). Migrasi modul CMS tersedia di `docs/migrations/*.sql`.
3. Set kredensial database via environment variable:

   ```
   DB_HOST=localhost
   DB_NAME=sim_hrm
   DB_USER=root
   DB_PASS=
   ```

   > Kredensial produksi tidak lagi ditulis di repository — atur via env di server.

4. Opsional: `composer install` untuk autoload standar (tanpa itu, fallback autoloader native tetap jalan).

### Tools Pengembang (Opsional)

- **Chrome DevTools MCP** — audit UI live di browser. Konfigurasi di `.devin/mcp_config.json` (`npx -y chrome-devtools-mcp@latest --no-usage-statistics`). Prasyarat: Node.js LTS + Google Chrome. Skill audit frontend/backend: `.devin/skills/fullstack-audit/SKILL.md` (lihat juga `AGENTS.md`).

### Automated Test Suite (`tests/`)

Satu perintah untuk verifikasi sebelum commit (PHP CLI 8.6, tanpa dependency eksternal — cURL/stream HTTP + cookie jar):

```
php tests/run.php [base_url]        # default: http://localhost/hrm
php tests/run.php http://localhost/hrm
```

Runner menjalankan 3 suite dan keluar dengan **exit code 1 bila ada FAIL** (siap jadi pre-commit hook):

| File | Isi |
|---|---|
| `tests/syntax_and_lint_test.php` | `php -l` (atau `token_get_all` fallback) seluruh `.php` di `app/`, `config/`, `public/`, `resources/views/`, `routes/`, `tests/` + scan pola deprecated PHP 8.6 (`SORT_LOCALE_STRING`, `strftime`, implicit nullable, dsb.) + `declare(strict_types=1)` |
| `tests/security_audit_test.php` | Rute `routes/web.php` wajib middleware `auth`/`role:` yang tepat; setiap `<form method="post">` di view wajib `csrf_field()`; aset penting di `public/assets/img/` tidak hilang |
| `tests/http_routes_test.php` | Smoke test HTTP semua rute GET lintas role — **guest** (publik 200, internal ditolak), **karyawan/admin/ceo** (halaman yang diizinkan 200, rute terlarang 403); tiap respons HTML dipindai `Deprecated:`/`Warning:`/`Notice:`/`Fatal error:` |
| `tests/gaji_calculation_test.php` | Unit test `Gaji::hitung()` — 4 skenario: hadir 0 (anti-minus), hadir 1 + tunjangan/honor (PPh dari bruto), hadir penuh 26 hari, batas bawah input ekstrem |

Kredensial role via environment variable (password tidak ditulis di repo):

```
TEST_ADMIN_USER=admin TEST_ADMIN_PASS=... \
TEST_KARYAWAN_USER=2024001 TEST_KARYAWAN_PASS=... \
TEST_CEO_USER=ceo TEST_CEO_PASS=... \
php tests/run.php http://localhost/hrm
```

Role tanpa env kredensial di-**SKIP** secara anggun (tidak gagal). Smoke test murni (tanpa DB/HTTP) tetap tersedia: `php tests/smoke.php`.

## Keamanan

- Semua query memakai PDO prepared statements
- Output view di-escape dengan `e()` (anti-XSS)
- CSRF token pada seluruh form POST
- Otorisasi role ditegakkan di middleware server-side
- Password disimpan `password_hash()`
- Endpoint AJAX lama tanpa login telah dihapus/digabung ke `/api/*` yang wajib autentikasi
- Login punya rate limiting (5 gagal → lockout 5 menit per username+IP)
- Upload gambar divalidasi ekstensi + ukuran + magic bytes (`is_valid_image()`)
- Lihat [SECURITY.md](SECURITY.md) untuk kebijakan pelaporan kerentanan

## Kontribusi & Kolaborasi

- [CONTRIBUTING.md](CONTRIBUTING.md) — alur kerja, standar kode & cara menjalankan test suite
- [SECURITY.md](SECURITY.md) — cara melaporkan celah keamanan secara bertanggung jawab
- [CHANGELOG.md](CHANGELOG.md) — ringkasan perubahan per versi (detail lengkap di Riwayat Versi di atas)
- Template PR: [.github/PULL_REQUEST_TEMPLATE.md](.github/PULL_REQUEST_TEMPLATE.md)

## Lisensi

**Proprietary** — © CV. Saksana Antakara / Bot Hunting. Bukan open-source: kode hanya untuk evaluasi **30 hari**; penggunaan produksi/komersial memerlukan lisensi tertulis terpisah. Lihat [LICENSE](LICENSE).

---

## Riwayat Versi

### Versi 1.5.0
- **Perbaikan PPh gaji** — `Gaji::hitung()` ditulis ulang sebagai satu-satunya sumber rumus: `pajak = round(gaji_bruto × 2,5%)` (bukan lagi `pokok_harian × 2,5%`), tunjangan kinerja hanya bila `hadir > 0`, `total_gaji = max(0, bruto − pajak)` (tidak pernah minus). Semua titik — `store()`, `update()`, `generateBulanan()`, endpoint `kalkulasi()`, slip, laporan & cetak — memakai method yang sama; data lama di-rekalkulasi (25 slip Des 2026 yang minus → 0)
- **Bulk action checkbox** — `/gaji`: pilih multi-slip → Cetak Laporan Terpilih (A4 gabungan), Rekalkulasi Ulang, Hapus Terpilih (modal CSRF); `/laporan/gaji`: Cetak Karyawan Terpilih via `?ids=` — select-all pintar mengikuti live-search & filter periode; endpoint baru `POST /gaji/rekalkulasi`, `POST /gaji/hapus-massal`, `GET /gaji/cetak-terpilih` (validasi `ids[]` int, placeholder `IN (?)`)
- **Unit test perhitungan gaji** — `tests/gaji_calculation_test.php` (18 assertion, 4 skenario) terdaftar di `tests/run.php`; baseline suite kini **487 PASS / 0 FAIL**
- **Upgrade modul Absensi** — kartu statistik admin (Total Karyawan, Hadir/Izin+Sakit Hari Ini, Belum Pernah Absen via `Absensi::hariIni()`), filter status cepat + badge keterangan berwarna, tombol absen alpha (`/absensi/bolos`), strip total tahun + persentase presensi untuk karyawan; `store()` memvalidasi tanggal (`checkdate`), format jam & whitelist keterangan + `flash_old_input()`; form create menampilkan toggle jam per status & `old()`; form self-service menampilkan nama karyawan
- **Upgrade UI/UX site-wide** — sidebar menu dikelompokkan per role dengan label grup ("Operasional SDM", "Laporan & Keuangan", "CMS Konten Publik", "Menu Saya"); counter "Menampilkan X data" otomatis di semua toolbar live-search (menghormati counter kustom halaman); label `for`↔`id` diperbaiki di form karyawan/profil; fix Warning PHP di `/karyawan/edit/{id invalid}`; format tanggal Indonesia `tanggal_label()` di absensi; CLS fix gambar mitra homepage; tabel laporan gaji dirampingkan 12 → 7 kolom (tanpa scroll horizontal)

### Versi 1.4.0
- **Aksesibilitas breadcrumb** — 57 view dibungkus `<nav aria-label="breadcrumb"><ol class="breadcrumb">` + `aria-current="page"`; `#breadcrumbs` kini hierarki vertikal (judul 1.3rem/700 + aksen brand, breadcrumb 0.8125rem `#64748b`, gap proporsional)
- **Action-bar seragam** — seluruh tombol aksi modul dipindah ke `.action-bar` di bawah breadcrumb (pola `/absensi`); tooltip & modal konfirmasi POST+CSRF tetap
- **Live-search toolbar** — `.js-live-search` generik di 9 halaman index (karyawan, absensi, kinerja, pelatihan, gaji, pengguna, blog, galery, testimoni) + empty state `.js-live-empty`
- **Format & detail UI** — Rupiah `Rp x.xxx` konsisten, jam absensi kosong tampil `-`, sel status kosong jadi badge center, `label for` lengkap di semua form, `th` nowrap, touch target ≥36px, `:focus-visible` tegas
- **Cetak A4 standar** — `public/assets/css/print.css` baru: `@page` A4 (portrait; landscape untuk gaji 10 kolom), kop surat seragam (logo + alamat + periode + tanggal cetak), `thead` berulang, blok tanda tangan Direktur/CEO; `@media print` dashboard menyembunyikan sidebar/topbar/breadcrumbs dan melebar penuh
- **Kuantitas SDM** — halaman diubah ke layout dashboard + kop `print-only`

### Versi 1.3.3
- **Audit & pemanfaatan aset `public/assets/`** — logo `Logo.jpeg` dipakai di navbar publik, sidebar dashboard, halaman login, dan kop 5 laporan cetak; `team-*.jpg` -> section Tim Kami di `about.php`; `client-*.png` -> strip Mitra & Klien di `home.php`; `blog-1..5.jpg` jadi fallback bergilir artikel; `blog-author.jpg` -> foto penulis di `blog-single.php`
- **Login rewrite** — split-card memakai Bootstrap 5 + bootstrap-icons lokal + logo asli (tanpa CDN font)
- **Modal konfirmasi hapus** — Bootstrap Modal bersama di `layouts/dashboard.php` via atribut `data-confirm` (menggantikan `confirm()` browser)
- **Tooltip & notifikasi** — tooltip otomatis pada tombol aksi tabel, alert flash auto-dismiss 6 detik
- **Perbaikan `main.js`** — null-guard untuk `#hero-carousel-indicators`, Swiper, GLightbox, Isotope (sebelumnya berpotensi error di halaman tanpa elemen tsb)
- **Tanpa duplikasi/ CDN baru** — semua library memakai `public/assets/vendor/` lokal; Chart.js tetap CDN (tidak ada copy lokal di vendor)

### Versi 1.3.2
- **Kompatibilitas PHP 8.3–8.6** — audit `strict_types`, tidak ada implicit nullable / properti dinamis / API deprecated; `composer.json` -> `^8.3 || ^8.4 || ^8.5 || ^8.6`; PDO utf8mb4 + `ERRMODE_EXCEPTION` kompatibel MySQL 8.x / MariaDB 10.6+ / phpMyAdmin 5.2+
- **Halaman login baru** — split-card (panel brand + form), ikon input, toggle tampil/sembunyikan password, loading state saat submit, alert error, tautan ke Beranda
- **Design system internal** — `dashboard.css` ditulis ulang dengan CSS custom properties (token warna/shadow/radius), page header modern dari `#breadcrumbs`, `.stat-card`/`.stat-grid`, `.toolbar`, tabel modern, badge pill semantik, thumbnail `aspect-ratio`, form card, dan `@media print`
- **Dashboard internal baru** — sapaan waktu, stat cards (karyawan, absensi hari ini, pelatihan, pengguna), grid modul sesuai hak akses (menggantikan hero carousel)
- **Page header seragam** — tombol aksi utama (`+ Tambah`, `Lihat di Web`, dll.) di sisi kanan header tiap modul index (karyawan, absensi, kinerja, pelatihan, gaji, pengguna, kelola-blog/galery/testimoni); duplikasi tombol di konten dihapus
- **Kop surat cetak** — 5 halaman `laporan/cetak_*` kini menampilkan kop **CV. SAKSANA ANTAKARA** + aturan `@media print` yang lebih bersih
- **Polish halaman publik** — layer design tokens di `style.css` (tipografi Poppins, radius, shadow, CTA, form, scrollbar) menyelaraskan portal publik dengan dashboard

### Versi 1.3.1
- **Perbaikan foto karyawan** — `Karyawan::fotoUrl()` diperbaiki (kedalaman path `dirname`), prioritas `{id_karyawan}.{ext}` di `public/assets/img/pp/` dengan fallback `pp.jpg`
- **Pemisahan routing publik vs internal** — `/` kini halaman landing publik (`pages/home.php`); area kerja dipindah ke `/dashboard` + modul; redirect pasca-login per role (admin/ceo → `/karyawan`, karyawan → `/absensi`, lainnya → `/profil`)
- **Layout sidebar dashboard** — `layouts/dashboard.php` baru (sidebar collapsible/drawer mobile + topbar ringkas); `Controller::view()` mendukung layout per-controller; 10 controller internal memakai sidebar, layout publik `app.php` tetap untuk guest
- **CMS dinamis Blog** — tabel `blog`, model `Blog`, CRUD `/kelola-blog*` (admin/ceo), halaman `/blog` + `/blog/{slug}` dengan search/kategori/tags/pagination
- **CMS dinamis Galery** — tabel `galery`, model `Galery`, CRUD `/kelola-galery*`, halaman `/portfolio` + `/portfolio/details/{slug}`
- **CMS dinamis Testimonials** — tabel `testimonials`, model `Testimoni`, CRUD `/kelola-testimoni*`, rating bintang + avatar fallback
- **Redesign UX Portfolio** — grid responsif `aspect-ratio 4/3`, pill filter kategori dinamis + live search, kartu hover zoom, lazy loading, halaman detail dengan nav Sebelumnya/Berikutnya, mode modal `?modal=1` tanpa navbar/footer untuk GLightbox
- **Halaman error modern** — `ErrorHandler` terpusat + `errors/error.php` untuk 13 kode HTTP (HTML standalone / JSON untuk `/api`), CSRF gagal → 419
- **Migrasi SQL** — `docs/migrations/blog.sql`, `galery_testimoni.sql` (di-append ke `docs/sim_hrm.sql`); model CMS degrade-graceful bila tabel belum diimport
- **Dokumentasi** — `docs/ARSITEKTUR.md` ditulis ulang sesuai arsitektur saat ini; `docs/AUDIT.md` audit ulang pasca-refactor (0 critical/high)

### Versi 1.3
- Refactor total ke arsitektur MVC gaya Laravel (Front Controller `public/index.php`, Router custom, Middleware auth/role)
- Pisahkan logika ke `app/Http/Controllers`, `app/Models` (PDO), `resources/views`, `routes/web.php`
- Ganti seluruh query mysqli raw menjadi PDO prepared statements (menutup SQL injection)
- Escape output view dengan helper `e()` (menutup XSS)
- Tambah CSRF token di semua form POST
- Pusatkan pengecekan login di `AuthMiddleware`; role check di `RoleMiddleware`
- Gabung endpoint AJAX (`get_*`, `fetch_*`, `load_*`) ke route `/api/*` yang wajib login — endpoint `get_table.php` (dump tabel) dihapus
- Password pengguna disimpan hash `password_hash()`
- Upload foto divalidasi (ekstensi + ukuran) ke `public/assets/img/pp/`
- URL bersih tanpa ekstensi; URL lama `.php` dialihkan 301 via `.htaccess`
- Hapus file prosedural lama di root, `functions.php`, `koneksi.php`, `header/footer/navbar.php`, `forms/`, `assets/` root, `script.js`, `requirements.txt`, `start.sh`, file backup `tambah_gaji -hans fix.php`
- Halaman cetak laporan dibuat standalone dengan grafik Chart.js
- Update `AGENTS.md`, `docs/ARSITEKTUR.md`, `docs/AUDIT.md`

### Versi 1.2.6
- Upgrade UI Bootstrap
- fix bug UI
- ganti foto

### Versi 1.2.5
- perapian kode
- fix bug navbar
- update css
- fix bug toggle

### Versi 1.2.4
- navbar statis
- penyesuaian toggle
- fix panggil kinerja
- fig panggil gaji harian
- fix bug foto
- perbaikan absen sesuai pengguna
- simpan foto di folder image
- bug fungsi update data
- perbarui foto
- tambah tab profil
- tambah foto
- update tabel sql

### Versi 1.2.3
- scroll tabel horizon
- perbaikan tampilan mobile browser
- fix tabel
- tambahan toggle

### Versi 1.2.2
- perbaikan UI cetak
- fix tombol penambahan data
- penambahan rule jabatan login

### Versi 1.2.1
- perbaikan tabel
- tambahan js tombol
- perapian UI
- fix tombol tambah
- fix bug login jabatan
- fix bug tab per jabatan

### Versi 1.2.0
- tambahan fitur login
- perbaikan navbar
- rubah tampilan warna perusahaan

### Versi 1.0
- penambahan laporan grafik
- fitur basic
