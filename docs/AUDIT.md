# Laporan Audit SIM HRM

Tanggal audit: 13 Desember 2026
Cakupan: seluruh file `.php`, `sim_hrm.sql`, `README.md`, `.htaccess`, `start.sh`

## Ringkasan Eksekutif

Sistem **tidak aman untuk produksi** dalam kondisi saat ini. Ditemukan kerentanan kritikal di hampir semua lapisan: kredensial database bocor di README, SQL injection sistemik, endpoint AJAX tanpa autentikasi yang bisa membuang seluruh database, password plaintext di satu jalur pembuatan akun, dan tidak ada CSRF protection. Selain itu terdapat masalah integritas data dan duplikasi kode besar.

| Severity | Jumlah temuan (kelompok) |
|---|---|
| Critical | 6 |
| High | 6 |
| Medium | 5 |
| Low | 4 |
| UI/Frontend & Konten | 9 |

---

## CRITICAL

### C1. Kredensial database produksi tertulis di README.md
`README.md` baris 15–21 memuat email, host, **nama database, username, dan password** (`sql12773598` / `IXRNLTKKCt`) untuk database `freesqldatabase.com`.
- **Dampak:** siapa pun yang membaca repo mendapat akses penuh DB produksi (semua data karyawan, gaji, hash password).
- **Rekomendasi:** segera ganti password DB, pindahkan kredensial ke environment variable / file di luar repo, hapus dari README dan riwayat git (`git filter-repo` bila perlu).

### C2. SQL Injection sistemik — seluruh query memakai interpolasi string mentah
Semua fungsi di `functions.php` dan hampir semua halaman membangun query dengan `"... '$var' ..."` tanpa `mysqli_prepare`/`real_escape_string`. Contoh: `functions.php:22,116,129,156,169,228,242,278,327,376,389,426,775`; `login.php:23`; `hapus_karyawan.php:22,34`; `edit_karyawan.php:33,57`; `tambah_karyawan.php:21,73,80`; `absen_masuk.php:22,35,43`.
- **Dampak:** bypass login (`username = ' OR '1'='1`), dump database, modifikasi/penghapusan data, potensi RCE via `INTO OUTFILE`.
- **Rekomendasi:** migrasi semua query ke prepared statement (`$stmt = $koneksi->prepare(...)`). Prioritaskan `login.php` dan semua `$_GET`/`$_POST`.

### C3. Endpoint AJAX tanpa autentikasi membocorkan seluruh database
File-file ini tidak memanggil `session_start()` maupun cek login:
- `get_table.php` — `SELECT * FROM $table_name` dengan `table_name` dari `$_GET` → **siapa pun bisa dump tabel mana pun** termasuk `pengguna` (hash password) dan `karyawan` (data pribadi + gaji).
- `get_nama.php`, `get_performance.php`, `get_salary.php`, `fetch_gaji.php`, `load_pelatihan.php`, `load_peserta.php` — bocorkan data karyawan, nilai kinerja, dan gaji harian per jabatan.
- **Rekomendasi:** tambahkan `session_start()` + cek `logged_in` di semua endpoint, whitelist nama tabel di `get_table.php` (atau hapus file ini bila tak dipakai), validasi input.

### C4. Password plaintext tersimpan lewat `functions.php`
`tambahkanPengguna()` di `functions.php:373-383` meng-INSERT `password` **tanpa hashing**, dan `editInformasiPengguna()` (`:386-396`) menimpa hash dengan plaintext. Hanya `updatePengguna()` (`:418`) dan fungsi lokal di `tambah_pengguna.php` yang hashing.
- **Dampak:** akun yang dibuat/diedit lewat jalur `functions.php` tidak bisa login (password_verify gagal) atau tersimpan plaintext → kebocoran kredensial bila DB bocor.
- **Rekomendasi:** hapus fungsi duplikat di `functions.php`, pakai satu fungsi dengan `password_hash()`.

### C5. Tidak ada proteksi CSRF di seluruh form
Tidak ada satu pun token CSRF. Semua aksi state-changing (tambah/edit/hapus karyawan, absensi, gaji, pengguna) menerima POST lintas situs.
- **Dampak:** admin yang membuka situs jahat bisa dipaksa menghapus data / mengubah gaji.
- **Rekomendasi:** implement token CSRF per session + validasi di server untuk semua POST.

### C6. Error SQL mentah ditampilkan ke pengguna
Banyak tempat `echo "Error: " . $query . "<br>" . mysqli_error($koneksi)` (mis. `functions.php:781`, `tambah_karyawan.php:89`, `hapus_karyawan.php:40`, `get_table.php:29`, `absen_masuk.php:50`).
- **Dampak:** membocorkan struktur query, nama tabel/kolom, dan versi DB — mempermudah SQLi.
- **Rekomendasi:** log error ke server, tampilkan pesan generik ke user.

---

## HIGH

### H1. Otorisasi hanya di level menu, bukan per-halaman/per-aksi
`header.php`/`index.php` memfilter menu per `jabatan`, tetapi halaman seperti `karyawan.php`, `gaji.php`, `pengguna.php`, `laporan.php`, `hapus_*.php`, `edit_*.php` **tidak memeriksa role di server-side**. User `karyawan` yang login dapat membuka URL langsung ke `pengguna.php`, `hapus_karyawan.php?id=...`, dll.
- **Rekomendasi:** buat guard terpusat (mis. `require_role('admin')`) di setiap halaman sensitif.

### H2. `functions.php` punya handler `$_POST` top-level duplikat
`functions.php` mengeksekusi handler `isset($_POST['tambah'/'edit'/'hapus'])` di top-level untuk SEMUA modul sekaligus (baris 212–757), dengan blok karyawan yang diduplikasi 3x. File ini rawan menulis ke tabel yang salah karena `$_POST` ambigu, dan mengeksekusi side-effect setiap kali di-include.
- **Rekomendasi:** hapus semua handler top-level dari `functions.php`; sisakan hanya definisi fungsi murni. Handler sudah ada per-halaman.

### H3. Upload file lemah
- `tambah_karyawan.php`: cek hanya ekstensi (`jpg/jpeg/png`) — **tanpa `getimagesize()`**, file `.php` berganti nama tidak bisa, tetapi file HTML/SVG polyglot atau gambar berisi payload tetap bisa diunggah ke `image/` (bisa dieksekusi bila server salah konfigurasi).
- `edit_karyawan.php:88-94`: "cek gambar" hanya `tmp_name !== false` — tidak memverifikasi apapun; hanya ekstensi `.jpg` yang dicek.
- Nama file `id_karyawan.ext` dapat ditebak → enumerasi foto karyawan.
- **Rekomendasi:** `getimagesize()`/`finfo`, simpan di luar webroot atau folder tanpa eksekusi, nama file acak.

### H4. XSS tersimpan/terselubung luas
Hanya 28 pemakaian `htmlspecialchars` di seluruh codebase, sementara data DB (nama, alamat, keterangan, saran) di-`echo` mentah di banyak halaman (contoh: `hapus_karyawan.php:76-83`, form edit `value="<?php echo $karyawan['nama'] ?>"` di `edit_karyawan.php:181-228`, opsi dropdown `load_pelatihan.php`, `load_peserta.php`).
- **Dampak:** script jahat di data karyawan/nama pelatihan dieksekusi di browser admin → pencurian session.
- **Rekomendasi:** escape semua output dengan `htmlspecialchars(..., ENT_QUOTES)`; audit menyeluruh.

### H5. Manipulasi `id` via GET tanpa validasi
`hapus_karyawan.php`, `edit_karyawan.php`, dan sejenisnya membaca `$_GET['id']` langsung ke query (SQLi) dan tidak memverifikasi bahwa record milik scope user. ID karyawan format `YYYY###` mudah ditebak → IDOR: user `karyawan` bisa melihat/mengedit/menghapus data karyawan lain.
- **Rekomendasi:** prepared statement + cek kepemilikan record terhadap `$_SESSION['id_pengguna']`/role.

### H6. Session & cookie hardening absen
Tidak ada `session_regenerate_id()` setelah login, tidak ada flag `HttpOnly`/`Secure`/`SameSite` eksplisit, timeout session tidak diatur. `login.php` juga membedakan "username tidak ditemukan" vs "password salah" → user enumeration.
- **Rekomendasi:** `session_regenerate_id(true)` pasca-login, set cookie params aman, samakan pesan error login.

---

## MEDIUM

### M1. Duplikasi & inkonsistensi data
- Tabel ganda `absensi`/`absensi_laporan`, `gaji`/`gaji_laporan`, `kinerja`/`kinerja_laporan` tanpa FK/constraint — rawan tidak sinkron.
- `karyawan.foto` bertipe `blob` tapi data seed berisi nama file/path — skema tidak konsisten dengan kode.
- Folder foto tidak konsisten: `image/` (tambah) vs `assets/img/pp/` (edit) vs `image/` di `navbar.php`.

### M2. Duplikasi file & kode
- `tambah_gaji -hans fix.php` — file backup dengan spasi di nama, tetap bisa diakses via web.
- `functions.php` mendefinisikan `tambahkanPengguna`, `tambahkanPenilaian`, dll. yang juga didefinisikan ulang secara lokal di `tambah_*.php` → konflik nama fungsi bila include bersamaan (PHP fatal error) atau perilaku tak terduga.
- `blog-single.php` (21 KB) kemungkinan template tidak terpakai.

### M3. Logika bisnis gaji rapuh
`total_gaji = pokok + tunjangan + honor - pajak` dihitung di PHP dari input form (`tambah_gaji.php`, `functions.php:227`) — nilai bisa dimanipulasi klien; `jumlah_absensi` tidak dipotong dari gaji; `get_performance.php` query tabel `kinerja_laporan` dengan kolom `bulan` padahal skema `kinerja_laporan.bulan` int — perlu verifikasi.

### M4. `.htaccess` redirect ke HTTP
`RewriteRule ... http://hrm.bot/` memaksa HTTP (bukan HTTPS) → downgrade, cookie session bisa disadap.

### M5. `start.sh` menjalankan `php -S 0.0.0.0:3000 -t public` padahal tidak ada folder `public/` → semua file PHP termasuk `sim_hrm.sql` dan `README.md` terekspos bila dijalankan (server mengembalikan file statis apa adanya; `.sql` bisa ter-download).
- **Rekomendasi:** jangan commit `sim_hrm.sql` yang berisi data produksi, atau batasi akses; gunakan document root yang benar.

---

## LOW

- **L1.** `navbar.php` dan `header.php` adalah dua sistem menu paralel yang tidak konsisten (navbar.php redirect ke login, dipakai halaman hapus yang merender `<html>` kedua di dalam layout — HTML nested tidak valid).
- **L2.** `hapus_karyawan.php` menghasilkan dua `<html>` documents (include `navbar.php` yang punya `<!DOCTYPE><html>` sendiri + HTML sendiri).
- **L3.** Footer menautkan `about.php` yang tidak ada (dead link); `portfolio-details.html` adalah sisa template.
- **L4.** Data dummy di `sim_hrm.sql` (nama "Kim Jong Un", email `awdawd@kjnkjn`) — pastikan tidak ikut produksi; `telepon` kolom `int` membatasi nomor HP.
- **L5.** Tidak ada `Content-Security-Policy`, `X-Frame-Options`, `X-Content-Type-Options` header.
- **L6.** `requirements.txt` kosong; tidak ada dokumentasi setup DB selain dump.

---

## AUDIT UI / FRONTEND & KONTEN (skill: project-web-guidance, modern-web-guidance, karpathy-guidelines)

Audit kedua memakai skill proyek. `modern-web-guidance legacy-scan` memindai 112 file (38 panduan, 52 aturan deterministik) → 4 temuan legacy. Berikut temuan tambahan di luar audit keamanan di atas.

### UI-1. Form kontak tidak berfungsi (library hilang + email placeholder)
`contact.php` POST ke `forms/contact.php` yang me-`include ../assets/vendor/php-email-form/php-email-form.php` — library ini hanya ada di versi **pro** template BootstrapMade. `forms/Readme.txt` mengonfirmasi. Ditambah `$receiving_email_address = 'contact@example.com'` masih placeholder.
- **Dampak:** form "Send Message" selalu gagal (`die('Unable to load...')`); tidak ada pesan masuk yang mungkin terkirim.
- **Rekomendasi:** hapus form atau ganti backend nyata (mailto/endpoint sendiri); isi alamat email tujuan yang benar.

### UI-2. `forms/contact.php` rawan mail header injection
`$_POST['name']` dan `$_POST['email']` langsung menjadi `from_name`/`from_email` tanpa sanitasi; tidak ada CSRF token; input `message` dibatasi 10 baris saja.
- **Rekomendasi:** validasi `filter_var(..., FILTER_VALIDATE_EMAIL)`, strip newline pada nama, tambah CSRF.

### UI-3. Asset & link rusak (dead links)
- `navbar.php` mereferensikan `image/logo.jpeg` dan `image/logo.png` — folder `image/` **tidak ada** di repo (foto disimpan di `assets/img/pp/`). Logo navbar + foto profil fallback rusak.
- Breadcrumb di `contact.php`, `portfolio.php`, `testimonials.php` (dan kemungkinan `blog*.php`) menautkan `index.html` — file tidak ada, seharusnya `index.php`.
- `footer.php` menautkan `about.php` — file tidak ada.
- `portfolio-details.html` adalah sisa template.
- `tambah_karyawan.php` menyimpan foto ke `image/` (folder tidak ada → `move_uploaded_file` gagal di server tanpa folder tsb; di Windows lokal lolos karena auto-create perilaku berbeda).

### UI-4. Konten template tidak relevan dengan sistem HRM
- `index.php` (halaman setelah login) menampilkan hero marketing generik, section "Clients" (logo klien template), dan "Portfolio" filter **Cook / Tools / Kitchen** — konten sisa template e-commerce, bukan HRM.
- `blog.php`/`blog-single.php`: artikel dummy "Dolorum optio...", penulis "John Doe", tanggal 2020.
- `testimonials.php`: testimoni dummy "Saul Goodman, Ceo & Founder".
- Inkonsistensi bahasa: campuran Inggris ("Read More", "Send Message", "Portfolio") dan Indonesia dalam UI yang sama.
- **Rekomendasi:** ganti konten publik dengan materi perusahaan (tentang CV Saksana Antakara) atau sembunyikan section yang tidak relevan untuk pengguna internal.

### UI-5. Temuan legacy-scan modern-web-guidance
- `login.php:143`, `edit_pengguna.php:76`, `tambah_pengguna.php:78` — input password tanpa `autocomplete="current-password"`/`"new-password"` → password manager tidak bisa autofill (panduan `autofill-sign-in-form`).
- `cetak_laporan_pelatihan.php:125` — jQuery 3.6.0 dari `code.jquery.com` tanpa `integrity`/`crossorigin`/`referrerpolicy` (panduan `secure-external-subresources`).

### UI-6. Performa aset
- `assets/img/logo.gif` ≈ **4 MB** dimuat di `login.php` → lambat di koneksi lambat; sebaiknya dikonversi ke PNG/WebP/Video kecil.
- `features-6.png` ≈ 687 KB; `apple-touch-icon.png`/`favicon.png` 151 KB (terlalu besar untuk favicon).
- Gambar blog/portfolio/testimonial tidak memakai `loading="lazy"` dan `width/height` → CLS risk.
- `alt=""` pada banyak gambar konten (portfolio items, blog) — kurangi aksesibilitas.

### UI-7. Aksesibilitas & UX dasar
- Form login & kontak: input hanya mengandalkan `placeholder` (kontak) atau label generik; tidak ada `aria-*` pada icon-only buttons (`.mobile-nav-toggle` bi-list tanpa `aria-label`).
- `contact.php` phone menampilkan "+62" saja — data tidak lengkap.
- Social links footer `href="#"` (dead) — twitter/facebook/instagram/google-plus/linkedin tidak mengarah ke mana pun; icon `google-plus` memakai `bxl-skype` (salah ikon).
- Tidak ada CSP/security headers (`X-Frame-Options`, `X-Content-Type-Options`) — form login bisa di-iframe (clickjacking).

### UI-8. Struktur HTML tidak valid
- `navbar.php` mengeluarkan `<!DOCTYPE html><html>` sendiri dan di-include di tengah halaman `hapus_*.php` yang juga punya `<html>` → nested document, browser memperbaiki dengan cara tak terduga.
- `header.php` baris 86-100: tag `<li class="dropdown">` tidak ditutup sebelum `<li>Contact` → DOM menu rusak (perlu verifikasi visual, tapi markup jelas salah).
- `script.js` adalah sisa starter Glitch ("Hello 🌎", glitch/go-to-line) — kemungkinan dead code.

### UI-9. Inkonsistensi routing file
Dua sistem menu paralel: `header.php` (untuk mayoritas halaman, filter `$allowed_tabs`) vs `navbar.php` (untuk halaman `hapus_*`, tanpa filtering title yang sama, logo path berbeda). Sebaiknya disatukan.

---

## Rekomendasi Prioritas

1. **Segera:** ganti password DB, hapus kredensial dari README + git history; matikan endpoint AJAX atau tambah auth; patch `get_table.php`.
2. **Minggu ini:** migrasi query ke prepared statements (mulai dari `login.php`, `get_*.php`, `hapus_*.php`, `edit_*.php`); tambah CSRF token; escape output HTML.
3. **Jangka pendek:** guard role server-side terpusat; hapus handler POST di `functions.php`; rapikan upload foto; perbaiki `.htaccess` ke HTTPS.
4. **Jangka panjang:** pertimbangkan migrasi ke framework (Laravel) atau minimal struktur `includes/` + `controllers/` untuk memisahkan SQL dari tampilan.

## File-file Kunci untuk Perbaikan

| File | Masalah utama |
|---|---|
| `README.md` | Kredensial DB plaintext |
| `koneksi.php` | Kredensial hardcode |
| `login.php` | SQLi + user enumeration + session hardening |
| `functions.php` | SQLi massal, password plaintext, handler duplikat |
| `get_table.php` dkk. | Tanpa auth, dump DB |
| `tambah_karyawan.php`, `edit_karyawan.php` | SQLi, upload lemah, XSS |
| `hapus_*.php`, `edit_*.php` | SQLi via GET, IDOR, XSS |
| `sim_hrm.sql` | Data produksi ter-commit |
