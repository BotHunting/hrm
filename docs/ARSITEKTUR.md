# Arsitektur SIM HRM

## Gambaran Umum

Aplikasi web monolitik PHP native (tanpa framework eksternal) untuk CV. Saksana Antakara, hasil refactor dari ±60 file `.php` prosedural menjadi struktur **MVC sederhana** bergaya Laravel. Pola **front controller**: seluruh request masuk ke `public/index.php` → `Router` → `Controller` → `View` + `Layout`.

```
Browser ──► Apache (.htaccess root) ──► public/index.php
                                          │
                                          ├─ config/app.php, config/database.php
                                          ├─ app/Core: Router, Controller, Database, ErrorHandler, helpers
                                          ├─ app/Http/Middleware: Auth, Role
                                          ├─ app/Http/Controllers ──► app/Models ──► MySQL (sim_hrm, PDO)
                                          └─ resources/views (layouts + modul)
```

## Struktur Folder

```
hrm/
├── .htaccess                  # Redirect 301 URL lama + forward ke public/
├── composer.json              # PSR-4 App\ → app/ (fallback autoloader tanpa vendor/)
├── config/                    # app.php (debug, timezone), database.php (PDO)
├── routes/web.php             # Seluruh definisi route + middleware
├── public/                    # Document root
│   ├── index.php              # Front controller + autoloader + error handler global
│   ├── .htaccess              # Rewrite ke index.php, security headers
│   └── assets/                # css, js, img (portfolio, blog, pp, testimonials, slide, ...)
├── app/
│   ├── Core/                  # Database (PDO singleton), Router, Controller, ErrorHandler, helpers.php
│   ├── Http/
│   │   ├── Controllers/       # Auth, Dashboard, Page, Contact, Karyawan, Pengguna, Jabatan,
│   │   │                       # Absensi, Kinerja, Pelatihan, Gaji, Laporan,
│   │   │                       # Blog, Galery, Testimoni
│   │   └── Middleware/        # AuthMiddleware, RoleMiddleware
│   └── Models/                # Pengguna, Karyawan, Absensi, Kinerja, Pelatihan, Gaji, Salary,
│                               # Blog, Galery, Testimoni
├── resources/views/
│   ├── layouts/app.php        # Layout publik (top navbar)
│   ├── layouts/dashboard.php  # Layout internal (sidebar + topbar)
│   ├── layouts/menu.php       # nav_menu(jabatan) — sumber menu sidebar per role
│   ├── errors/error.php       # Halaman error HTTP standalone (13 kode)
│   ├── auth/, dashboard/, pages/, blog/, galery/, testimoni/,
│   └── modul internal: karyawan/, absensi/, kinerja/, pelatihan/, gaji/, laporan/, pengguna/, profil/, jabatan/
└── docs/                      # ARSITEKTUR.md, AUDIT.md, sim_hrm.sql, migrations/
```

## Lapisan

| Lapisan | Lokasi | Tanggung jawab |
|---|---|---|
| Entry point | `public/index.php` | Autoload, session flags aman (`httponly`, `samesite=Lax`, `strict_mode`, `secure` bila HTTPS), base-path detection, dispatch, global try/catch → 500 |
| Routing | `routes/web.php` + `app/Core/Router.php` | GET/POST + `{param}` + middleware chain (`auth`, `role:a,b`) |
| Controller | `app/Http/Controllers/*` | Validasi input, orkestrasi model, render view |
| Model | `app/Models/*` | PDO prepared statements, query per entitas |
| View | `resources/views/**` | Template PHP dengan `e()` escaping |
| Layout | `layouts/app.php` (publik), `layouts/dashboard.php` (internal) | Dipilih via properti `$layout` di controller |
| Middleware | `AuthMiddleware`, `RoleMiddleware` | Guard session login & jabatan |
| Error | `app/Core/ErrorHandler.php` + `views/errors/error.php` | HTML/JSON error page terpusat |

## Dua Mode Aplikasi

1. **Publik** (`/`, `/about`, `/portfolio`, `/blog`, `/testimonials`, `/contact`, `/login`) — layout `app.php` dengan top navbar; tanpa auth.
2. **Internal** (`/dashboard`, `/karyawan`, `/absensi`, `/kinerja`, `/pelatihan`, `/gaji`, `/pengguna`, `/laporan`, `/profil`, `/kelola-*`) — layout `dashboard.php` dengan sidebar per role; wajib `auth` (+ `role:` pada modul tertentu).

Pemisahan layout: `Controller::view($tpl, $data, $layout)` — `$layout = 'auto'` memakai properti `protected ?string $layout` controller (`layouts/dashboard` untuk controller internal, default `layouts/app` untuk publik); `null` = tanpa layout (cetak/login/modal).

## Alur Autentikasi & Otorisasi

1. `AuthController::login` — rate limiting 5 gagal → lockout 5 menit (per username+IP, counter `$_SESSION`); `password_verify()` ke tabel `pengguna`; `session_regenerate_id(true)`; simpan `logged_in`, `id_pengguna`, `username`, `jabatan`.
2. Redirect pasca-login per role: `admin`/`ceo` → `/karyawan`, `karyawan` → `/absensi`.
3. `AuthMiddleware` — guard semua rute internal; `/api/*` mendapat JSON 401, HTML redirect ke `/login`.
4. `RoleMiddleware` — `role:admin,ceo` dsb.; gagal → error page 403 (atau JSON).
5. Menu sidebar dibangun `nav_menu($jabatan)` di `layouts/menu.php` — hak akses ditegakkan di server (middleware), bukan hanya menyembunyikan menu.

## Penanganan Error Terpusat

- `render_error($code, $message, $e)` → `ErrorHandler::render()`.
- HTML → `views/errors/error.php` (standalone CSS, 13 kode: 400–504, debug trace hanya bila `APP_DEBUG=true`).
- JSON (`/api/*` atau `Accept: application/json`) → `{error, code, title, message, solution[]}`.
- Terhubung ke: global catch `index.php` (500), Router (404/405), RoleMiddleware (403), `csrf_verify()` (419).

## Fitur Konten Publik (CMS-lite)

Tiga modul CRUD admin/CEO di `/kelola-*` dengan sidebar menu:

| Modul | Tabel | Upload | Catatan |
|---|---|---|---|
| Blog | `blog` | `public/assets/img/blog/` | slug otomatis, search/filter/pagination publik |
| Galery | `galery` | `public/assets/img/portfolio/` | slug, kategori, urutan; detail modal GLightbox `?modal=1` |
| Testimoni | `testimonials` | `public/assets/img/testimonials/` | rating 1–5, avatar inisial fallback |

Semua model publik punya guard `ready()` — halaman tetap tampil empty-state bila migrasi `docs/migrations/*.sql` belum dijalankan.

## Model Data (sim_hrm)

| Tabel | Isi |
|---|---|
| `karyawan` | Data diri + jabatan, gaji_harian, foto (nama file `{id_karyawan}.{ext}` di `public/assets/img/pp/`) |
| `pengguna` | Akun login (PK `id_karyawan`), password hash, jabatan |
| `absensi`, `absensi_laporan` | Log absensi + snapshot laporan (by design) |
| `kinerja`, `kinerja_laporan` | Penilaian + snapshot laporan (by design) |
| `pelatihan`, `peserta_pelatihan` | Program + peserta + nilai + honor |
| `gaji`, `gaji_laporan` | Payroll per bulan/tahun + snapshot laporan (by design) |
| `salary` | Upah & gaji harian per jabatan |
| `blog`, `galery`, `testimonials` | Konten halaman publik (migrasi di `docs/migrations/`) |

## Pola Kode yang Berlaku

- **PDO prepared statements** di semua model (`Database::query($sql, $params)`); DSN `charset=utf8mb4`, `ERRMODE_EXCEPTION`, `EMULATE_PREPARES=false` — kompatibel MySQL 8.x / MariaDB 10.6+ / phpMyAdmin 5.2+.
- **PHP 8.3–8.6**: `declare(strict_types=1)` di seluruh file kode (view adalah template); tidak ada implicit nullable / properti dinamis / API deprecated; view tidak memakai `strict_types` karena merupakan template HTML+PHP.
- Output HTML wajib `e()` (`htmlspecialchars ENT_QUOTES`); form POST wajib `csrf_field()` + `csrf_verify()`.
- Upload file: validasi ekstensi + ukuran + `is_valid_image()` (magic bytes via `getimagesize()`), nama acak bertenaga-waktu, simpan nama file ke DB.
- Kredensial DB via env `DB_*`; `APP_ENV=production` mewajibkan `DB_USER`/`DB_PASS` (fallback `root`/kosong hanya untuk lokal).
- `declare(strict_types=1)` di seluruh PHP; redirect via `redirect()`/`$this->redirect()` (PRG).
- Frontend: Bootstrap 5 + template "Sakanya" (`assets/css/style.css`) untuk halaman publik; `dashboard.css` untuk layout internal; `portfolio.css` untuk galeri.

## Deployment & Subfolder

- Mendukung subfolder (`/hrm/`) maupun docroot `public/` — base path dideteksi dari `SCRIPT_NAME` di `index.php`, `url()`/`asset()` otomatis menyertakannya; `Router` men-strip base path + segmen `/public`.
- Root `.htaccess`: 301 URL lama `.php` → route baru, blokir `app|config|routes|resources|docs|vendor`, forward sisanya ke `public/`.
- Kredensial DB via env `DB_*` (fallback konfigurasi di `config/database.php`).

## Migrasi Database

File SQL terpisah di `docs/migrations/` (`blog.sql`, `galery_testimoni.sql`) — juga di-append ke `docs/sim_hrm.sql` untuk import phpMyAdmin.
