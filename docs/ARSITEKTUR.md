# Arsitektur SIM HRM

## Gambaran Umum

Aplikasi web monolitik PHP native (tanpa framework) untuk pengelolaan SDM CV. Saksana Antakara. Pola **multi-page application (MPA)**: setiap file `.php` di root adalah satu halaman mandiri yang meng-include `koneksi.php`, `header.php`, dan `footer.php`.

```
Browser ──► Apache/PHP built-in server ──► file .php per halaman
                                          │
                                          ├─ koneksi.php ──► MySQL (sim_hrm)
                                          ├─ session PHP (login, jabatan)
                                          └─ header/footer.php (Bootstrap 5 layout)
```

## Lapisan

| Lapisan | File | Tanggung jawab |
|---|---|---|
| Konfigurasi | `koneksi.php` | Koneksi mysqli global `$koneksi` |
| Layout | `header.php`, `footer.php`, `navbar.php` | HTML head, menu per jabatan, footer |
| Auth | `login.php`, `logout.php` | Session login, role `jabatan` |
| Dashboard | `index.php` | Kartu menu dinamis per role |
| Modul CRUD | `karyawan.php`, `absensi.php`, `kinerja.php`, `pelatihan.php`, `gaji.php`, `pengguna.php` | Halaman utama tiap modul |
| Form aksi | `tambah_*.php`, `edit_*.php`, `hapus_*.php` | Form tambah/edit/hapus per entitas |
| Absensi self-service | `absen_masuk/keluar/izin/sakit/bolos.php` | Karyawan mencatat absensi sendiri |
| Laporan | `laporan*.php`, `cetak_laporan_*.php` | Tabel + cetak laporan |
| Endpoint AJAX | `get_*.php`, `fetch_gaji.php`, `load_*.php` | JSON/HTML parsial (tanpa auth — lihat AUDIT.md) |
| Helper | `functions.php` | Fungsi CRUD generik + handler POST global |

## Alur Autentikasi & Otorisasi

1. `login.php` — `SELECT * FROM pengguna WHERE nama_pengguna = ?`, lalu `password_verify()`.
2. Session menyimpan `logged_in`, `id_pengguna`, `username`, `jabatan` (`karyawan` | `admin` | `ceo`).
3. Setiap halaman cek `$_SESSION['logged_in']` dan redirect ke `login.php` bila belum login.
4. `header.php` membangun `$allowed_tabs` dari `$_SESSION['jabatan']` — menu difilter per role, tetapi **tidak semua halaman memeriksa role di server-side** (celah otorisasi, lihat AUDIT.md).
5. `navbar.php` mengambil `id_karyawan` dari `pengguna` berdasarkan `username` session untuk foto profil.

## Model Data (sim_hrm)

| Tabel | Isi | Catatan |
|---|---|---|
| `karyawan` | Data diri + `jabatan`, `upah`, `gaji_harian`, `foto` | `id_karyawan` format `YYYY###` |
| `pengguna` | Akun login: `id_karyawan`, `nama_pengguna`, `password` (hash), `jabatan` | Role diambil dari sini |
| `absensi` | Log absensi harian per karyawan | Ada juga `absensi_laporan` (snapshot laporan) |
| `kinerja` / `kinerja_laporan` | Penilaian per bulan/tahun + saran | Tabel laporan terpisah |
| `pelatihan` / `peserta_pelatihan` | Program pelatihan & peserta + nilai + honor | |
| `gaji` / `gaji_laporan` | Payroll per bulan/tahun | `total_gaji` dihitung di PHP |
| `salary` | Upah & gaji harian per jabatan | Master untuk dropdown jabatan |
| `jabatan` (via `tambah_jabatan.php`) | Referensi jabatan | |

Catatan desain: ada **duplikasi tabel operasional vs `_laporan`** (mis. `absensi` vs `absensi_laporan`, `gaji` vs `gaji_laporan`, `kinerja` vs `kinerja_laporan`) — kemungkinan snapshot untuk histori laporan, tetapi integritasnya tidak dijaga constraint.

## Pola Kode yang Berlaku

- Query SQL: string interpolation langsung (`"... '$var' ..."`) — **tidak ada prepared statement**.
- Output HTML: campuran `echo` mentah dan `htmlspecialchars()` — escaping tidak konsisten.
- Form POST → handler di file yang sama → `header("Location: ...")` + `exit` (PRG pattern) di sebagian halaman; `functions.php` punya handler global `$_POST` yang duplikat.
- Upload foto karyawan → folder `image/` (tambah) atau `assets/img/pp/` (edit) — tidak konsisten.
- Frontend: Bootstrap 5 + template "Sakanya" (assets/css/style.css), carousel/glightbox/isotope; halaman cetak memakai CSS print terpisah.

## Ketergantungan Eksternal

- Google Fonts, Bootstrap Icons, Boxicons, Remixicon (CDN).
- Trakteer.id donation button (login.php, footer credits).
- Link survey Google Forms di footer.
- `.htaccess` redirect `hrm.bot` → `http://hrm.bot` (perhatikan: HTTP, bukan HTTPS).

## Kelemahan Arsitektural Utama

1. Tidak ada layer data access — SQL tersebar di ±60 file.
2. `functions.php` mencampur definisi fungsi dan eksekusi handler POST top-level → side effect saat include.
3. Tidak ada CSRF token di form manapun.
4. Endpoint AJAX tidak memerlukan login → kebocoran data.
5. Tidak ada validasi server-side yang konsisten; banyak `$_GET['id']` langsung masuk query.
