# AUDIT.md — Hasil Audit SIM HRM (Pasca-Refactor MVC)

Audit terhadap kode saat ini (arsitektur MVC, `public/index.php` front controller). Temuan lama dari audit prosedural sudah **selesai ditangani** — lihat bagian "Status Perbaikan" di akhir.

## Ringkasan

| Level | Jumlah |
|---|---|
| Critical | 0 |
| High | 0 |
| Medium | 4 |
| Low | 5 |

## Temuan

### Medium

**M1 — Tidak ada rate limiting pada login**
`AuthController::login` menerima percobaan password tanpa batas → brute force dimungkinkan.
*Rekomendasi:* throttle per-IP/username (mis. maks 5 gagal → blokir 5 menit, simpan di `$_SESSION` atau file cache).

**M2 — Upload gambar belum validasi MIME/isi file**
`BlogController`, `GaleryController`, `TestimoniController`, `KaryawanController` memvalidasi ekstensi + ukuran, tetapi tidak memverifikasi file benar-benar gambar (`getimagesize()` / `finfo`). File PHP bernama `.jpg` secara teori bisa lolos ke folder publik.
*Rekomendasi:* tambah `getimagesize($file['tmp_name']) !== false` sebelum `move_uploaded_file`.

**M3 — Session cookie flags tidak diset eksplisit**
`session_start()` di `public/index.php` memakai default php.ini; `session.cookie_httponly`, `session.cookie_secure`, `session.use_strict_mode` tidak diatur di kode → pada server dengan php.ini longgar, cookie sesi bisa kurang aman.
*Rekomendasi:* set `session.cookie_httponly=1`, `session.use_strict_mode=1`, dan `session.cookie_secure=1` (bila HTTPS) sebelum `session_start()`.

**M4 — Kredensial DB fallback `root`/kosong**
`config/database.php` fallback ke `DB_USER=root`, `DB_PASS=''` bila env tidak diset → di server produksi yang lupa set env, aplikasi mencoba login root tanpa password.
*Rekomendasi:* wajibkan env di production — lempar error informatif bila `DB_USER`/`DB_PASS` kosong dan `APP_ENV=production`.

### Low

**L1 — Tidak ada kebijakan password**
`PenggunaController::store/update` menerima password apa pun (termasuk pendek/lemah).
*Rekomendasi:* minimal 8 karakter.

**L2 — Tidak ada test suite**
Verifikasi masih manual (`php -l` + uji browser).

**L3 — Duplikasi tabel operasional vs `_laporan`**
`absensi`/`absensi_laporan`, `gaji`/`gaji_laporan`, `kinerja`/`kinerja_laporan` tetap ada (desain lama, bukan bug) — integritas tidak dijaga constraint.

**L4 — Pagination blog di memori**
`PageController::blog` fetch semua baris lalu `array_slice` — aman untuk skala kecil, akan lambat bila artikel ribuan.
*Rekomendasi:* `LIMIT/OFFSET` di query bila data membesar.

**L5 — `RoleMiddleware` menganggap `null` jabatan sebagai gagal** — sudah benar, tetapi role tak dikenal mendapat 403 generik; bisa ditambah logging.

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
