# AGENTS.md — Panduan untuk AI Agent

## Gambaran Proyek

SIM HRM (Sistem Informasi Manajemen Human Resource) — aplikasi web PHP untuk CV. Saksana Antakara. Database MySQL/MariaDB (`sim_hrm`).

## Stack & Environment

- PHP native + PDO (tanpa framework, tanpa dependency Composer — `composer.json` hanya PSR-4 autoload `App\`).
- Arsitektur MVC gaya Laravel: Front Controller `public/index.php` + Router custom + Middleware + Model + View.
- Bootstrap 5 + vanilla JS + Chart.js di sisi klien.
- Tidak ada build step. Web root = `public/` (atau root project yang diteruskan via `.htaccess` root).
- Kredensial DB via env `DB_HOST/DB_NAME/DB_USER/DB_PASS` — JANGAN commit kredensial produksi.

## Struktur

- `public/index.php` — Front Controller (autoload fallback PSR-4 bila `vendor/` tidak ada).
- `public/.htaccess` — rewrite ke index.php + security headers.
- `.htaccess` (root) — redirect 301 URL lama `.php` → route baru + teruskan request ke `public/`.
- `config/app.php`, `config/database.php` — konfigurasi.
- `app/Core/` — `Router`, `Controller` (view/json/redirect), `Database` (PDO singleton), `helpers.php` (`e()`, `url()`, `redirect()`, `csrf_*`, `nav_tabs()`).
- `app/Http/Middleware/` — `AuthMiddleware`, `RoleMiddleware` (nama middleware di routes: `'auth'`, `'role:admin,ceo'`).
- `app/Http/Controllers/` — per modul: Auth, Dashboard, Profil, Pengguna, Karyawan, Jabatan, Absensi, Kinerja, Pelatihan, Gaji, Laporan, Page, Contact.
- `app/Models/` — Karyawan, Pengguna, Salary, Absensi, Kinerja, Pelatihan, PesertaPelatihan, Gaji.
- `resources/views/` — `layouts/app.php` + `layouts/menu.php`, subfolder per modul (nama file Indonesia: tambah/edit/hapus/create), halaman cetak standalone (layout `null`).
- `routes/web.php` — seluruh route GET/POST + `/api/*` JSON.
- `public/assets/` — aset statis (foto profil di `assets/img/pp/{id}.{ext}`).
- Skema database: `docs/sim_hrm.sql` (phpMyAdmin dump) — referensi saja, jangan diubah tanpa update file ini.

## Aturan Penting

1. **Semua query via `App\Core\Database::query()` / model dengan prepared statements** — PDO saja, dilarang mysqli & interpolasi SQL.
2. Output HTML wajib `e()` — dilarang echo data mentah.
3. Semua form POST wajib `csrf_field()`; verifikasi via `csrf_verify()`.
4. Otorisasi server-side via middleware route (`role:admin,ceo`), bukan hanya sembunyikan menu.
5. Password `password_hash()`/`password_verify()` — jangan plaintext.
6. Role: `karyawan`, `admin`, `ceo`. Self-service absensi/profil untuk semua role.
7. Komentar & UI Bahasa Indonesia; pertahankan pola route tanpa ekstensi.
8. Endpoint AJAX lama (`get_*.php`, `fetch_*.php`, `load_*.php`) sudah dihapus — gunakan route `/api/*`.

## Verifikasi

- Tidak ada test suite & tidak ada PHP CLI di mesin dev — verifikasi manual di browser: login sebagai `admin`/`ceo`/`karyawan` (seed di `docs/sim_hrm.sql`), uji tiap modul + cetak laporan.
- Uji redirect 301 URL lama `.php` → route baru.
- Perubahan skema → update `docs/sim_hrm.sql`.
