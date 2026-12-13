# SIM HRM — CV. Saksana Antakara

Sistem Informasi Manajemen Human Resource (HRM) berbasis web untuk internal perusahaan. Dibangun dengan PHP native berarsitektur **MVC gaya Laravel** (Front Controller + Router + Middleware + Model PDO + View) tanpa framework dan tanpa dependency eksternal.

- **Author:** Bot Hunting
- **TikTok:** [@bot.hunting](https://www.tiktok.com/@bot.hunting)
- **Web/Blog:** [github.com/BotHunting](https://github.com/BotHunting)

---

## Fitur

- Autentikasi session-based dengan role `admin`, `ceo`, `karyawan`
- Manajemen karyawan, pengguna, dan master jabatan/besaran gaji
- Absensi: self-service masuk/keluar/izin/sakit/bolos + input admin
- Kinerja: penilaian bulanan (`kinerja` + `kinerja_laporan`)
- Pelatihan: CRUD, peserta, penilaian/nilai, grafik Chart.js
- Penggajian: perhitungan otomatis (pajak 2.5%, tunjangan, honor, absensi)
- Laporan: absensi, gaji, kinerja, pelatihan, kuantitas SDM + halaman cetak
- API JSON `/api/*` untuk kebutuhan AJAX
- Redirect 301 untuk seluruh URL lama berekstensi `.php`

## Stack

- PHP + PDO (MySQL/MariaDB, database `sim_hrm`)
- Bootstrap 5, vanilla JS, Chart.js
- Tanpa Composer dependency — `composer.json` hanya PSR-4 autoload `App\`
- Tidak ada build step

## Struktur Proyek

```
public/                  # Web root (index.php front controller, .htaccess, assets/)
app/
  Core/                  # Router, Controller, Database (PDO), helpers
  Http/Controllers/      # Logika per modul
  Http/Middleware/       # AuthMiddleware, RoleMiddleware
  Models/                # Model PDO per tabel
config/                  # app.php, database.php
resources/views/         # layouts/ + view per modul
routes/web.php           # Seluruh route GET/POST + /api/*
```

## Instalasi & Menjalankan

1. Import skema database: `docs/sim_hrm.sql`
2. Set kredensial database via environment variable:

   ```
   DB_HOST=localhost
   DB_NAME=sim_hrm
   DB_USER=root
   DB_PASS=
   ```

   > Kredensial produksi tidak lagi ditulis di repository — atur via env di server.

3. Web server mengarah ke `public/` (disarankan), atau tetap di root project — `.htaccess` root akan meneruskan request ke `public/` dan me-redirect URL lama `.php`.
4. Opsional: `composer install` untuk autoload standar (tanpa itu, fallback autoloader native tetap jalan).

## Keamanan

- Semua query memakai PDO prepared statements
- Output view di-escape dengan `e()` (anti-XSS)
- CSRF token pada seluruh form POST
- Otorisasi role ditegakkan di middleware server-side
- Password disimpan `password_hash()`
- Endpoint AJAX lama tanpa login telah dihapus/digabung ke `/api/*` yang wajib autentikasi

---

## Riwayat Versi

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
