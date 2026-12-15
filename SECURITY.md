# Kebijakan Keamanan

## Melaporkan Kerentanan

**Jangan** membuka issue publik atau diskusi untuk celah keamanan.

Laporkan langsung ke maintainer:

- **Email:** lewat kontak di profil GitHub [@BotHunting](https://github.com/BotHunting)
- Sertakan: deskripsi celah, langkah reproduksi, dampak, dan versi/commit terkait.

Anda akan mendapat balasan dalam waktu yang wajar. Kami berkomitmen merespons laporan yang valid dan tidak menuntut tindakan hukum terhadap peneliti yang bertindak itikad baik (responsible disclosure).

## Ruang Lingkup

Aplikasi ini menangani data HR internal (data karyawan, absensi, penggajian). Prioritas kami:

- **Autentikasi & sesi** — bypass login, session fixation, privilege escalation lintas role (`admin`/`ceo`/`karyawan`).
- **Otorisasi** — akses halaman/API lintas role tanpa middleware yang tepat.
- **Injeksi** — SQL injection (harusnya mustahil: semua query PDO prepared statements), XSS via output tak ter-escape, command injection.
- **CSRF** — form POST tanpa token / verifikasi yang bisa dilewati.
- **Unggahan file** — bypass validasi `is_valid_image()` untuk upload shell/script.
- **Kebocoran data** — kredensial DB di repo, error verbose yang membocorkan stack/path, endpoint `/api/*` tanpa auth.
- **Logika bisnis** — manipulasi perhitungan gaji/absensi lewat parameter yang tidak divalidasi.

## Praktik Keamanan yang Sudah Diterapkan

- PDO prepared statements di semua query (`Database::query()`)
- `e()` escaping di seluruh output view
- `csrf_field()` + `csrf_verify()` di semua form POST (gagal → HTTP 419)
- `AuthMiddleware` + `RoleMiddleware` server-side; endpoint lama tanpa login dihapus
- `password_hash()`/`password_verify()`; rate limiting login (5 gagal → lockout 5 menit)
- Upload gambar: validasi ekstensi + ukuran + magic bytes, nama file acak
- Kredensial DB via env (`DB_*`), tidak ada secret di repository
- Error terpusat via `ErrorHandler` (HTML/JSON sesuai konteks)
- Test suite `tests/security_audit_test.php` memindai rute tanpa middleware & form tanpa CSRF

## Versi yang Didukung

Hanya versi terbaru di branch `main` yang menerima patch keamanan.
