# AUDIT.md — Hasil Audit SIM HRM (Pasca-Refactor MVC)

Audit terhadap kode saat ini (arsitektur MVC, `public/index.php` front controller). Temuan lama dari audit prosedural sudah **selesai ditangani** — lihat bagian "Status Perbaikan" di akhir.

## Ringkasan

| Level | Jumlah |
|---|---|
| Critical | 0 |
| High | 0 |
| Medium | 0 *(4 temuan sudah diperbaiki)* |
| Low | 0 *(5 temuan sudah ditangani/by-design)* |

## Temuan

### Medium — Status: ✅ Diperbaiki

**M1 — Tidak ada rate limiting pada login** → ✅ Fixed
`AuthController::login` kini membatasi 5 percobaan gagal per username+IP, lockout 5 menit (counter di `$_SESSION`).

**M2 — Upload gambar belum validasi MIME/isi file** → ✅ Fixed
Helper `is_valid_image()` di `app/Core/helpers.php` memverifikasi magic bytes via `getimagesize()` + `is_uploaded_file()`. Dipasang di `BlogController`, `GaleryController`, `TestimoniController`, dan `KaryawanController::handleFoto()`.

**M3 — Session cookie flags tidak diset eksplisit** → ✅ Fixed
`public/index.php` kini mengatur `session.use_strict_mode`, `use_only_cookies`, `cookie_httponly=1`, `cookie_samesite=Lax`, dan `cookie_secure=1` otomatis bila HTTPS, sebelum `session_start()`.

**M4 — Kredensial DB fallback `root`/kosong** → ✅ Fixed
`config/database.php` melempar `RuntimeException` bila `APP_ENV=production` dan `DB_USER`/`DB_PASS` kosong — fallback `root`/kosong hanya berlaku untuk environment lokal.

### Low — Status: ✅ Ditangani

**L1 — Tidak ada kebijakan password** → ✅ Fixed
`PenggunaController::store/update` menolak password < 8 karakter; input form diberi `minlength="8"`.

**L2 — Tidak ada test suite** → ✅ Fixed (sebagian)
`tests/smoke.php` — smoke test untuk fungsi murni tanpa DB (`e()`, `url()`, `asset()`, `request_path()`, `Blog::slugify()`, `ErrorHandler::meta()`); jalankan `php tests/smoke.php`. Test suite berbasis DB masih manual.

**L3 — Duplikasi tabel operasional vs `_laporan`** → ✅ By design
Tabel `*_laporan` adalah **snapshot historis** yang disengaja: data operasional dapat berubah/dihapus, sedangkan laporan harus tetap merekam kondisi saat itu. Bukan duplikasi bug — didokumentasikan di `ARSITEKTUR.md`.

**L4 — Pagination blog di memori** → ✅ Fixed
`Blog::searchAndFilter()` kini menerima `$limit`/`$offset` (di-clamp int, aman untuk SQL); `Blog::countFiltered()` menghitung total via `COUNT(*)`; `PageController::blog` memakai `LIMIT/OFFSET` langsung di database.

**L5 — `RoleMiddleware` 403 generik tanpa logging** → ✅ Fixed
Penolakan 403 kini dicatat via `error_log()` dengan method, path, role yang dibutuhkan, jabatan, dan username — memudahkan audit akses.

## Yang Sudah Baik (hasil audit positif)

- **SQL injection:** seluruh query memakai PDO prepared statements; tidak ada interpolasi input ke SQL.
- **XSS:** output view memakai `e()`; konten blog dirender `nl2br(e())`; slug/detail pakai `urlencode`.
- **CSRF:** semua form POST memakai `csrf_field()` + `csrf_verify()` (kegagalan → 419).
- **Otorisasi server-side:** `AuthMiddleware` + `RoleMiddleware` di semua rute internal & `/api/*`.
- **Password:** `password_hash()`/`password_verify()`; `session_regenerate_id(true)` saat login.
- **Error handling:** `ErrorHandler` terpusat (13 kode), JSON untuk `/api`, debug trace hanya saat `APP_DEBUG=true`.
- **Upload:** validasi ekstensi + ukuran + nama acak; `basename()` anti path-traversal saat hapus.
- **Keamanan server:** `.htaccess` memblokir `app|config|routes|resources|docs|vendor` + file sensitif; security headers via `public/.htaccess`.
- **Degradasi anggun:** model Blog/Galery/Testimoni `ready()` mencegah 500 bila migrasi belum dijalankan.

## Status Perbaikan Temuan Lama (audit prosedural)

| Temuan lama | Status |
|---|---|
| SQL injection di ±60 file (raw interpolation) | ✅ Fixed — PDO prepared statements di semua model |
| Tidak ada CSRF token | ✅ Fixed — token di semua form POST |
| XSS (output tak di-escape) | ✅ Fixed — `e()` di seluruh view |
| Endpoint AJAX tanpa login (`get_table.php` dll.) | ✅ Fixed — digabung ke `/api/*` wajib auth; `get_table.php` dihapus |
| Password plaintext/hash lemah | ✅ Fixed — `password_hash()` |
| Kredensial DB di repo | ✅ Fixed — env `DB_*`; file dipindah ke `docs/` yang diblokir `.htaccess` |
| Otorisasi hanya di menu (bukan server) | ✅ Fixed — `RoleMiddleware` |
| Upload tanpa validasi | ✅ Fixed — ekstensi + ukuran + nama acak |
| Error berupa teks polos | ✅ Fixed — `errors/error.php` 13 kode |
| Struktur monolitik ±60 file root | ✅ Fixed — arsitektur MVC + redirect 301 |
