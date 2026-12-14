# AGENTS.md — Panduan untuk AI Agent

## Gambaran Proyek

SIM HRM (Sistem Informasi Manajemen Human Resource) — aplikasi web PHP native (tanpa framework, tanpa dependency Composer) untuk CV. Saksana Antakara. Database MySQL/MariaDB (`sim_hrm`).

## Stack & Environment

- PHP 8.3+ + PDO (MySQLi tidak dipakai), Bootstrap 5 + vanilla JS di sisi klien.
- Arsitektur **MVC gaya Laravel**: Front Controller `public/index.php` → `Router` → `Controller` → `Model` (PDO) → `View`.
- Tidak ada build step. Autoload PSR-4 `App\` via Composer bila `vendor/` ada, fallback autoloader native.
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
  <modul>/               # view per modul internal (karyawan/, blog/, galery/, ...)
routes/web.php           # Seluruh route GET/POST + /api/*
docs/                    # ARSITEKTUR.md, AUDIT.md, sim_hrm.sql, migrations/
```

## Alur Request

`.htaccess` root → `public/index.php` → deteksi `base_path` → set session flags → `session_start()` → `routes/web.php` → `Router::dispatch()` → middleware (`auth`, `role:`) → Controller → Model → `view()` dengan layout.

- Layout dipilih via properti `protected ?string $layout` di controller: `'layouts/dashboard'` untuk internal, `'layouts/app'` untuk publik, `null` untuk halaman tanpa layout (login, cetak, modal iframe).
- Error ditangani terpusat: `render_error($code)` → `errors/error.php` (HTML) atau JSON untuk `/api` & request `Accept: application/json`.

## Aturan Penting

1. **Semua query SQL wajib PDO prepared statements** (`Database::query($sql, $params)`) — jangan pernah interpolasi input ke SQL.
2. **Output HTML wajib `e()`** untuk data dari DB/user; konten blog dirender `nl2br(e())`.
3. **CSRF**: semua form POST memakai `csrf_field()`; verifikasi via `csrf_verify()` (gagal → render 419).
4. **Otorisasi server-side**: rute internal & `/api/*` wajib middleware `auth` (+ `role:admin,ceo` dsb.) — jangan hanya menyembunyikan menu.
5. **Password**: `password_hash()`/`password_verify()` — jangan pernah simpan plaintext.
6. **Login**: rate limiting bawaan (5 gagal → lockout 5 menit per username+IP) — pertahankan saat mengubah `AuthController::login`.
7. **Upload gambar**: validasi ekstensi + ukuran + `is_valid_image()` (magic bytes); simpan di `public/assets/img/<modul>/` dengan nama acak atau `{id}.{ext}`.
8. **Role**: `admin`, `ceo`, `karyawan` — cek `$_SESSION['jabatan']`; menu sidebar/publik dibangun dari `nav_tabs()` (`layouts/menu.php`).
9. Komentar & UI dalam Bahasa Indonesia; pertahankan gaya penamaan yang ada.
10. PHP CLI tidak selalu tersedia — verifikasi manual via browser; selalu `declare(strict_types=1);` di file PHP baru.

## Verifikasi

- **Audit**: gunakan skill `.devin/skills/fullstack-audit/SKILL.md` — checklist frontend (aset, UI live via Chrome DevTools MCP) & backend (PHP 8.6, MVC, PDO, CSRF, MySQL).
- **Chrome DevTools MCP**: dikonfigurasi di `.devin/mcp_config.json` (`npx -y chrome-devtools-mcp@latest --no-usage-statistics`). Prasyarat: Node.js LTS + Google Chrome. Base URL lokal: `http://localhost/hrm/` (docroot `public/`).
- Smoke test tanpa DB: `php tests/smoke.php` (fungsi murni: `e()`, `url()`, `slugify`, `ErrorHandler::meta`).
- Full test suite (PHP 8.6 CLI): `php tests/run.php [base_url]` — lint sintaks + audit keamanan statis + smoke HTTP multi-role; kredensial via env `TEST_ADMIN_USER/PASS`, `TEST_KARYAWAN_USER/PASS`, `TEST_CEO_USER/PASS`; exit 1 bila ada FAIL.
- Tidak ada test suite DB — verifikasi manual: cek syntax PHP bila CLI tersedia (`php -l`), lalu uji alur di browser dengan akun `admin`/`ceo`/`karyawan` (lihat `sim_hrm.sql` untuk data seed).
- Perubahan skema → tambah file di `docs/migrations/` DAN append ke `docs/sim_hrm.sql`.
