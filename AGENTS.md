# AGENTS.md — Panduan untuk AI Agent

## Gambaran Proyek

SIM HRM (Sistem Informasi Manajemen Human Resource) — aplikasi web PHP native (tanpa framework, **tanpa dependency Composer** — tidak ada `vendor/`) untuk CV. Saksana Antakara. Database **MySQL 9.4** (`sim_hrm`).

## Stack & Environment

Versi terpasang di mesin dev (Laragon, Windows x64):

| Komponen | Versi | Catatan |
|---|---|---|
| PHP | **8.6.0 NTS** (VS18 x64) | CLI: `C:\laragon\bin\php\php-8.6-nts-Win32-vs18-x64\php.exe` — **tidak ada di PATH global**, panggil dengan path penuh |
| MySQL | **9.4.0** Community Server | `C:\laragon\bin\mysql\mysql-9.4.0-winx64\` |
| Web server | Apache **2.4.71** (aktif) / Nginx 1.31.10 (tersedia) | Docroot → `public/` |
| Node.js | **v22.23.5 LTS** | dipakai `npx` untuk chrome-devtools-mcp |
| npm | 10.9.9 | |
| Composer | 2.11.3 | tersedia, tapi proyek **tidak** memakainya |
| Git | 2.56.1 | |

- PHP 8.6 + PDO (`pdo_mysql`; `mysqli` juga termuat tapi **jangan dipakai**), Bootstrap 5 + Bootstrap Icons + vanilla JS di sisi klien.
- Arsitektur **MVC gaya Laravel**: Front Controller `public/index.php` → `Router` → `Controller` → `Model` (PDO) → `View`.
- Tidak ada build step. Autoload PSR-4 `App\` via fallback autoloader native (`vendor/` tidak ada).
- Jalankan lokal: arahkan docroot ke `public/` (disarankan) atau biarkan `.htaccess` root yang meneruskan request; untuk dev subfolder, akses via `http://localhost/hrm/`.
- Skema database: `docs/sim_hrm.sql`; migrasi modul CMS di `docs/migrations/*.sql`.
- Kredensial DB via env `DB_HOST/DB_NAME/DB_USER/DB_PASS` (+ `APP_ENV`, `APP_DEBUG`, `APP_URL`). Jangan commit kredensial produksi — `APP_ENV=production` mewajibkan `DB_USER`/`DB_PASS` via env.

## Struktur

```
public/                  # Web root: index.php (front controller), .htaccess, assets/
app/
  Core/                  # Router, Controller (base), Database (PDO singleton), helpers.php, ErrorHandler
  Http/Controllers/      # Logika per modul (Page, Auth, Karyawan, Absensi, Kinerja,
                         #  Pelatihan, Gaji, Laporan, Pengguna, Profil, Dashboard,
                         #  Blog, Galery, Testimoni, Jabatan, Contact)
  Http/Middleware/       # AuthMiddleware, RoleMiddleware
  Models/                # Model PDO per tabel (Karyawan, Pengguna, Blog, Galery, ...)
config/                  # app.php, database.php
resources/views/
  layouts/               # app.php (publik), dashboard.php (sidebar internal), menu.php
  pages/                 # view halaman publik (home, blog, portfolio, ...)
  errors/error.php       # halaman error 13 kode HTTP (standalone, tanpa CDN)
  <modul>/               # view per modul internal (karyawan/, absensi/, gaji/, ...)
routes/web.php           # Seluruh route GET/POST + /api/*
tests/                   # run.php (suite penuh), lib.php (HrmClient), *_test.php
docs/                    # ARSITEKTUR.md, AUDIT.md, sim_hrm.sql, migrations/
```

## Alur Request

`.htaccess` root → `public/index.php` → deteksi `base_path` → set session flags → `session_start()` → `routes/web.php` → `Router::dispatch()` → middleware (`auth`, `role:`) → Controller → Model → `view()` dengan layout.

- Layout dipilih via properti `protected ?string $layout` di controller: `'layouts/dashboard'` untuk internal, `'layouts/app'` untuk publik, `null` untuk halaman tanpa layout (login, cetak, modal iframe).
- Error ditangani terpusat: `render_error($code)` → `errors/error.php` (HTML) atau JSON untuk `/api` & request `Accept: application/json`.
- Helper penting di `app/Core/helpers.php`: `e()`, `url()`, `csrf_field()`, `csrf_verify()`, `old()`, `flash_old_input()`, `tanggal_label()` ("14 Des 2026").
- Perhitungan gaji **terpusat** di `Gaji::hitung()` (PPh 2,5% dari gaji bruto, anti-minus) — semua view/controller laporan & penggajian wajib memakainya, jangan duplikasi rumus.

## Aturan Penting

1. **Semua query SQL wajib PDO prepared statements** (`Database::query($sql, $params)`) — jangan pernah interpolasi input ke SQL.
2. **Output HTML wajib `e()`** untuk data dari DB/user; konten blog dirender `nl2br(e())`.
3. **CSRF**: semua form POST memakai `csrf_field()`; verifikasi via `csrf_verify()` (gagal → render 419).
4. **Otorisasi server-side**: rute internal & `/api/*` wajib middleware `auth` (+ `role:admin,ceo` dsb.) — jangan hanya menyembunyikan menu.
5. **Password**: `password_hash()`/`password_verify()` — jangan pernah simpan plaintext.
6. **Login**: rate limiting bawaan (5 gagal → lockout 5 menit per username+IP) — pertahankan saat mengubah `AuthController::login`.
7. **Upload gambar**: validasi ekstensi + ukuran + `is_valid_image()` (magic bytes); simpan di `public/assets/img/<modul>/` dengan nama acak atau `{id}.{ext}`.
8. **Role**: `admin`, `ceo`, `karyawan` — cek `$_SESSION['jabatan']`; menu sidebar/publik dibangun dari `nav_tabs()` (`layouts/menu.php`) dengan pengelompokan `group`.
9. Komentar & UI dalam Bahasa Indonesia; pertahankan gaya penamaan yang ada.
10. Selalu `declare(strict_types=1);` di file PHP baru. PHP CLI tersedia via path Laragon di atas (bukan `php` langsung).

## Verifikasi

- **Audit**: gunakan skill `.devin/skills/fullstack-audit/SKILL.md` — checklist frontend (aset, UI live via Chrome DevTools MCP) & backend (PHP 8.6, MVC, PDO, CSRF, MySQL).
- **Chrome DevTools MCP**: dikonfigurasi di `.devin/mcp_config.json` (`npx -y chrome-devtools-mcp@latest --no-usage-statistics`). Prasyarat: Node.js v22 LTS + Google Chrome. Base URL lokal: `http://localhost/hrm/` (docroot `public/`).
- **Test suite penuh**: `C:\laragon\bin\php\php-8.6-nts-Win32-vs18-x64\php.exe tests/run.php [base_url]` — lint sintaks semua PHP + audit keamanan statis + smoke HTTP multi-role; kredensial via env `TEST_ADMIN_USER/PASS` (default `admin/admin123`), `TEST_KARYAWAN_USER/PASS` (default `2024001/2024001`), `TEST_CEO_USER/PASS`; exit 1 bila ada FAIL. Baseline saat ini: **487 PASS / 0 FAIL**.
- Smoke test tanpa DB: `php tests/smoke.php` (fungsi murni: `e()`, `url()`, `slugify`, `ErrorHandler::meta`).
- Tidak ada test suite DB terpisah — skenario perhitungan bisnis diuji di `tests/gaji_calculation_test.php` (memanggil model langsung).
- Uji manual browser: akun `admin`/`ceo`/`karyawan` (seed di `docs/sim_hrm.sql`).
- Perubahan skema → tambah file di `docs/migrations/` DAN append ke `docs/sim_hrm.sql`.
