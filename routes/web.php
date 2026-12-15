<?php
declare(strict_types=1);
// Definisi seluruh route aplikasi.
// Middleware: 'auth' = wajib login, 'role:admin,ceo' = batasi jabatan.

use App\Core\Router;
use App\Http\Controllers\{
    AbsensiController, AuthController, ContactController, DashboardController,
    GajiController, JabatanController, KaryawanController, KinerjaController,
    LaporanController, PelatihanController, PenggunaController, PengaturanController,
    ProfilController,
};

/** @var Router $router */

// --- Publik (tanpa auth) ---
$router->get('/login', [AuthController::class, 'showLogin']);
$router->post('/login', [AuthController::class, 'login']);
$router->get('/logout', [AuthController::class, 'logout']);

// --- Halaman informasi umum perusahaan (publik) ---
$router->get('/', [\App\Http\Controllers\PageController::class, 'home']);
$router->get('/about', [\App\Http\Controllers\PageController::class, 'about']);
$router->get('/tentang', [\App\Http\Controllers\PageController::class, 'about']);
$router->get('/testimonials', [\App\Http\Controllers\PageController::class, 'testimonials']);
$router->get('/portfolio', [\App\Http\Controllers\PageController::class, 'portfolio']);
$router->get('/galery', [\App\Http\Controllers\PageController::class, 'portfolio']);
$router->get('/portfolio/details', [\App\Http\Controllers\PageController::class, 'portfolioDetails']);
$router->get('/portfolio/details/{slug}', [\App\Http\Controllers\PageController::class, 'portfolioDetails']);
$router->get('/blog', [\App\Http\Controllers\PageController::class, 'blog']);
$router->get('/blog/{slug}', [\App\Http\Controllers\PageController::class, 'blogSingle']);
$router->get('/contact', [ContactController::class, 'index']);
$router->post('/contact', [ContactController::class, 'send']);

// --- API JSON (wajib login) ---
$router->get('/api/karyawan/{id}/nama', [KaryawanController::class, 'apiNama'], ['auth', 'role:admin,ceo']);
$router->get('/api/karyawan/{id}/gaji-harian', [GajiController::class, 'apiGajiHarian'], ['auth', 'role:admin,ceo']);
$router->get('/api/gaji-by-jabatan', [GajiController::class, 'apiByJabatan'], ['auth', 'role:admin,ceo']);
$router->get('/api/kinerja', [KinerjaController::class, 'apiGet'], ['auth', 'role:admin,ceo']);
$router->get('/api/pelatihan-list', [PelatihanController::class, 'apiList'], ['auth', 'role:admin,ceo']);
$router->get('/api/peserta-list', [PelatihanController::class, 'apiPeserta'], ['auth', 'role:admin,ceo']);

// --- Dashboard internal (wajib login) ---
$router->get('/dashboard', [DashboardController::class, 'index'], ['auth']);

// --- Profil (semua role) ---
$router->get('/profil', [ProfilController::class, 'index'], ['auth']);
$router->get('/profil/edit', [ProfilController::class, 'editForm'], ['auth']);
$router->post('/profil', [ProfilController::class, 'update'], ['auth']);
$router->post('/profil/password', [ProfilController::class, 'password'], ['auth']);

// --- Pengguna (admin, ceo) ---
$router->get('/pengguna', [PenggunaController::class, 'index'], ['auth', 'role:admin,ceo']);
$router->get('/pengguna/tambah', [PenggunaController::class, 'create'], ['auth', 'role:admin,ceo']);
$router->post('/pengguna', [PenggunaController::class, 'store'], ['auth', 'role:admin,ceo']);
$router->get('/pengguna/edit/{id}', [PenggunaController::class, 'edit'], ['auth', 'role:admin,ceo']);
$router->post('/pengguna/update/{id}', [PenggunaController::class, 'update'], ['auth', 'role:admin,ceo']);
$router->get('/pengguna/hapus/{id}', [PenggunaController::class, 'confirmDelete'], ['auth', 'role:admin,ceo']);
$router->post('/pengguna/hapus/{id}', [PenggunaController::class, 'destroy'], ['auth', 'role:admin,ceo']);

// --- Karyawan (admin, ceo) ---
$router->get('/karyawan', [KaryawanController::class, 'index'], ['auth', 'role:admin,ceo']);
$router->get('/karyawan/tambah', [KaryawanController::class, 'create'], ['auth', 'role:admin,ceo']);
$router->post('/karyawan', [KaryawanController::class, 'store'], ['auth', 'role:admin,ceo']);
$router->get('/karyawan/edit/{id}', [KaryawanController::class, 'edit'], ['auth', 'role:admin,ceo']);
$router->post('/karyawan/update/{id}', [KaryawanController::class, 'update'], ['auth', 'role:admin,ceo']);
$router->get('/karyawan/hapus/{id}', [KaryawanController::class, 'confirmDelete'], ['auth', 'role:admin,ceo']);
$router->post('/karyawan/hapus/{id}', [KaryawanController::class, 'destroy'], ['auth', 'role:admin,ceo']);

// --- Jabatan / Salary / Besaran Gaji (CRUD khusus CEO; list read-only admin+ceo) ---
$router->get('/jabatan/tambah', [JabatanController::class, 'create'], ['auth', 'role:ceo']);
$router->post('/jabatan', [JabatanController::class, 'store'], ['auth', 'role:ceo']);
$router->get('/jabatan/edit/{id}', [JabatanController::class, 'edit'], ['auth', 'role:ceo']);
$router->post('/jabatan/update/{id}', [JabatanController::class, 'update'], ['auth', 'role:ceo']);
$router->post('/jabatan/hapus/{id}', [JabatanController::class, 'destroy'], ['auth', 'role:ceo']);
$router->get('/besaran-gaji', [JabatanController::class, 'salaryIndex'], ['auth', 'role:admin,ceo']);

// --- Absensi ---
$router->get('/absensi', [AbsensiController::class, 'index'], ['auth']);
$router->get('/absensi/tambah', [AbsensiController::class, 'create'], ['auth', 'role:admin,ceo']);
$router->post('/absensi', [AbsensiController::class, 'store'], ['auth', 'role:admin,ceo']);
// Self-service karyawan
$router->get('/absensi/masuk', [AbsensiController::class, 'masukForm'], ['auth']);
$router->post('/absensi/masuk', [AbsensiController::class, 'masuk'], ['auth']);
$router->get('/absensi/keluar', [AbsensiController::class, 'keluarForm'], ['auth']);
$router->post('/absensi/keluar', [AbsensiController::class, 'keluar'], ['auth']);
$router->get('/absensi/izin', [AbsensiController::class, 'izinForm'], ['auth']);
$router->post('/absensi/izin', [AbsensiController::class, 'izin'], ['auth']);
$router->get('/absensi/sakit', [AbsensiController::class, 'sakitForm'], ['auth']);
$router->post('/absensi/sakit', [AbsensiController::class, 'sakit'], ['auth']);
$router->get('/absensi/bolos', [AbsensiController::class, 'bolosForm'], ['auth', 'role:admin,ceo']);
$router->post('/absensi/bolos', [AbsensiController::class, 'bolos'], ['auth', 'role:admin,ceo']);

// --- Pengaturan situs & identitas (lihat: admin+ceo; simpan: khusus ceo) ---
$router->get('/pengaturan', [PengaturanController::class, 'index'], ['auth', 'role:admin,ceo']);
$router->post('/pengaturan', [PengaturanController::class, 'update'], ['auth', 'role:ceo']);

// --- Kinerja ---
$router->get('/kinerja', [KinerjaController::class, 'index'], ['auth']);
$router->get('/kinerja/tambah', [KinerjaController::class, 'create'], ['auth', 'role:admin,ceo']);
$router->post('/kinerja', [KinerjaController::class, 'store'], ['auth', 'role:admin,ceo']);
$router->get('/kinerja/edit/{id}', [KinerjaController::class, 'edit'], ['auth', 'role:admin,ceo']);
$router->post('/kinerja/update/{id}', [KinerjaController::class, 'update'], ['auth', 'role:admin,ceo']);
$router->post('/kinerja/hapus/{id}', [KinerjaController::class, 'destroy'], ['auth', 'role:admin,ceo']);

// --- Pelatihan ---
$router->get('/pelatihan', [PelatihanController::class, 'index'], ['auth']);
$router->get('/pelatihan/tambah', [PelatihanController::class, 'create'], ['auth', 'role:admin,ceo']);
$router->post('/pelatihan', [PelatihanController::class, 'store'], ['auth', 'role:admin,ceo']);
$router->get('/pelatihan/edit/{id}', [PelatihanController::class, 'edit'], ['auth', 'role:admin,ceo']);
$router->post('/pelatihan/update/{id}', [PelatihanController::class, 'update'], ['auth', 'role:admin,ceo']);
$router->get('/pelatihan/hapus/{id}', [PelatihanController::class, 'confirmDelete'], ['auth', 'role:admin,ceo']);
$router->post('/pelatihan/hapus/{id}', [PelatihanController::class, 'destroy'], ['auth', 'role:admin,ceo']);
$router->get('/pelatihan/ikuti/{id}', [PelatihanController::class, 'ikutiForm'], ['auth', 'role:admin,ceo']);
$router->post('/pelatihan/ikuti/{id}', [PelatihanController::class, 'ikuti'], ['auth', 'role:admin,ceo']);
$router->get('/pelatihan/penilaian', [PelatihanController::class, 'penilaianForm'], ['auth', 'role:admin,ceo']);
$router->get('/pelatihan/penilaian/aksi/{id}', [PelatihanController::class, 'nilaiForm'], ['auth', 'role:admin,ceo']);
$router->post('/pelatihan/penilaian/aksi/{id}', [PelatihanController::class, 'nilaiStore'], ['auth', 'role:admin,ceo']);
$router->get('/pelatihan/grafik', [PelatihanController::class, 'grafik'], ['auth', 'role:admin,ceo']);

// --- Gaji ---
$router->get('/gaji', [GajiController::class, 'index'], ['auth', 'role:admin,ceo']);
$router->get('/gaji/tambah', [GajiController::class, 'create'], ['auth', 'role:admin,ceo']);
$router->post('/gaji', [GajiController::class, 'store'], ['auth', 'role:admin,ceo']);
$router->post('/gaji/generate', [GajiController::class, 'generate'], ['auth', 'role:admin,ceo']);
$router->get('/gaji/edit/{id}', [GajiController::class, 'edit'], ['auth', 'role:admin,ceo']);
$router->post('/gaji/update/{id}', [GajiController::class, 'update'], ['auth', 'role:admin,ceo']);
$router->post('/gaji/hapus/{id}', [GajiController::class, 'destroy'], ['auth', 'role:admin,ceo']);
$router->post('/gaji/rekalkulasi', [GajiController::class, 'rekalkulasi'], ['auth', 'role:admin,ceo']);
$router->post('/gaji/hapus-massal', [GajiController::class, 'hapusMassal'], ['auth', 'role:admin,ceo']);
$router->get('/gaji/cetak-terpilih', [GajiController::class, 'cetakTerpilih'], ['auth', 'role:admin,ceo']);
$router->get('/gaji/besaran', [GajiController::class, 'besaran'], ['auth', 'role:admin,ceo']);
$router->get('/gaji/kalkulasi', [GajiController::class, 'kalkulasi'], ['auth', 'role:admin,ceo']);
$router->get('/gaji/slip/{id}', [GajiController::class, 'slip'], ['auth', 'role:admin,ceo']);

// --- Slip Gaji Saya (khusus karyawan, IDOR-guarded) ---
$router->get('/slip-gaji', [GajiController::class, 'saya'], ['auth', 'role:karyawan']);
$router->get('/slip-gaji/cetak/{id}', [GajiController::class, 'cetakSendiri'], ['auth', 'role:karyawan']);

// --- Laporan (admin, ceo) ---
$router->get('/laporan', [LaporanController::class, 'index'], ['auth', 'role:admin,ceo']);
$router->get('/laporan/absensi', [LaporanController::class, 'absensi'], ['auth', 'role:admin,ceo']);
$router->get('/laporan/gaji', [LaporanController::class, 'gaji'], ['auth', 'role:admin,ceo']);
$router->get('/laporan/kinerja', [LaporanController::class, 'kinerja'], ['auth', 'role:admin,ceo']);
$router->get('/laporan/pelatihan', [LaporanController::class, 'pelatihan'], ['auth', 'role:admin,ceo']);
$router->get('/laporan/absensi/cetak', [LaporanController::class, 'cetakAbsensi'], ['auth', 'role:admin,ceo']);
$router->get('/laporan/cetak/{jenis}', [LaporanController::class, 'cetak'], ['auth', 'role:admin,ceo']);
$router->get('/kuantitas-sdm', [LaporanController::class, 'kuantitasSdm'], ['auth', 'role:admin,ceo']);

// --- Blog admin (admin, ceo) ---
$router->get('/kelola-blog', [\App\Http\Controllers\BlogController::class, 'index'], ['auth', 'role:admin,ceo']);
$router->get('/kelola-blog/tambah', [\App\Http\Controllers\BlogController::class, 'create'], ['auth', 'role:admin,ceo']);
$router->post('/kelola-blog', [\App\Http\Controllers\BlogController::class, 'store'], ['auth', 'role:admin,ceo']);
$router->get('/kelola-blog/edit/{id}', [\App\Http\Controllers\BlogController::class, 'edit'], ['auth', 'role:admin,ceo']);
$router->post('/kelola-blog/update/{id}', [\App\Http\Controllers\BlogController::class, 'update'], ['auth', 'role:admin,ceo']);
$router->get('/kelola-blog/hapus/{id}', [\App\Http\Controllers\BlogController::class, 'confirmDelete'], ['auth', 'role:admin,ceo']);
$router->post('/kelola-blog/hapus/{id}', [\App\Http\Controllers\BlogController::class, 'destroy'], ['auth', 'role:admin,ceo']);

// --- Galery & Testimoni admin (admin, ceo) ---
$router->get('/kelola-galery', [\App\Http\Controllers\GaleryController::class, 'index'], ['auth', 'role:admin,ceo']);
$router->get('/kelola-galery/tambah', [\App\Http\Controllers\GaleryController::class, 'create'], ['auth', 'role:admin,ceo']);
$router->post('/kelola-galery', [\App\Http\Controllers\GaleryController::class, 'store'], ['auth', 'role:admin,ceo']);
$router->get('/kelola-galery/edit/{id}', [\App\Http\Controllers\GaleryController::class, 'edit'], ['auth', 'role:admin,ceo']);
$router->post('/kelola-galery/update/{id}', [\App\Http\Controllers\GaleryController::class, 'update'], ['auth', 'role:admin,ceo']);
$router->get('/kelola-galery/hapus/{id}', [\App\Http\Controllers\GaleryController::class, 'confirmDelete'], ['auth', 'role:admin,ceo']);
$router->post('/kelola-galery/hapus/{id}', [\App\Http\Controllers\GaleryController::class, 'destroy'], ['auth', 'role:admin,ceo']);

$router->get('/kelola-testimoni', [\App\Http\Controllers\TestimoniController::class, 'index'], ['auth', 'role:admin,ceo']);
$router->get('/kelola-testimoni/tambah', [\App\Http\Controllers\TestimoniController::class, 'create'], ['auth', 'role:admin,ceo']);
$router->post('/kelola-testimoni', [\App\Http\Controllers\TestimoniController::class, 'store'], ['auth', 'role:admin,ceo']);
$router->get('/kelola-testimoni/edit/{id}', [\App\Http\Controllers\TestimoniController::class, 'edit'], ['auth', 'role:admin,ceo']);
$router->post('/kelola-testimoni/update/{id}', [\App\Http\Controllers\TestimoniController::class, 'update'], ['auth', 'role:admin,ceo']);
$router->get('/kelola-testimoni/hapus/{id}', [\App\Http\Controllers\TestimoniController::class, 'confirmDelete'], ['auth', 'role:admin,ceo']);
$router->post('/kelola-testimoni/hapus/{id}', [\App\Http\Controllers\TestimoniController::class, 'destroy'], ['auth', 'role:admin,ceo']);

$router->get('/kelola-tim', [\App\Http\Controllers\TimKamiController::class, 'index'], ['auth', 'role:admin,ceo']);
$router->get('/kelola-tim/tambah', [\App\Http\Controllers\TimKamiController::class, 'create'], ['auth', 'role:admin,ceo']);
$router->post('/kelola-tim', [\App\Http\Controllers\TimKamiController::class, 'store'], ['auth', 'role:admin,ceo']);
$router->get('/kelola-tim/edit/{id}', [\App\Http\Controllers\TimKamiController::class, 'edit'], ['auth', 'role:admin,ceo']);
$router->post('/kelola-tim/update/{id}', [\App\Http\Controllers\TimKamiController::class, 'update'], ['auth', 'role:admin,ceo']);
$router->get('/kelola-tim/hapus/{id}', [\App\Http\Controllers\TimKamiController::class, 'confirmDelete'], ['auth', 'role:admin,ceo']);
$router->post('/kelola-tim/hapus/{id}', [\App\Http\Controllers\TimKamiController::class, 'destroy'], ['auth', 'role:admin,ceo']);

// --- Halaman template lama kini publik (lihat blok "Publik" di atas) ---
