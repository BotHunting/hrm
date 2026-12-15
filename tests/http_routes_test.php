<?php
declare(strict_types=1);
/**
 * Test 3 — Smoke test HTTP seluruh rute GET + matriks multi-role.
 *
 * Base URL: argumen CLI pertama, env TEST_BASE_URL, atau default http://localhost/hrm
 * Kredensial (opsional via env):
 *   TEST_ADMIN_USER/TEST_ADMIN_PASS   (default admin/admin123)
 *   TEST_KARYAWAN_USER/TEST_KARYAWAN_PASS (default 2024001/2024001)
 *   TEST_CEO_USER/TEST_CEO_PASS       (default ceo/<coba ceo123 lalu ceo>)
 *
 * Jalankan: php tests/run.php [base_url]
 */

$root = dirname(__DIR__);
require_once __DIR__ . '/lib.php';

$base = $argv[1] ?? getenv('TEST_BASE_URL') ?: 'http://localhost/hrm';
$base = rtrim($base, '/');
echo "== HTTP routes ($base) ==\n";

$env = static fn(string $k, string $d = '') => getenv($k) ?: $d;

$adminUser = $env('TEST_ADMIN_USER', 'admin');
$adminPass = $env('TEST_ADMIN_PASS', 'admin123');
$karUser   = $env('TEST_KARYAWAN_USER', '2024001');
$karPass   = $env('TEST_KARYAWAN_PASS', '2024001');
$ceoUser   = $env('TEST_CEO_USER', 'ceo');
$ceoPass   = $env('TEST_CEO_PASS', '');

// Daftar rute uji
$publicRoutes = [
    '/', '/about', '/tentang', '/testimonials', '/portfolio', '/galery',
    '/portfolio/details', '/blog', '/contact', '/login',
];

$guestForbidden = [
    '/dashboard', '/karyawan', '/absensi', '/kinerja', '/pelatihan', '/gaji',
    '/gaji/besaran', '/besaran-gaji', '/gaji/cetak-terpilih?ids=14', '/slip-gaji', '/pengguna', '/laporan',
    '/profil', '/profil/edit', '/kelola-blog', '/kelola-galery',
    '/kelola-testimoni', '/kelola-tim', '/kuantitas-sdm', '/jabatan/tambah',
    '/api/karyawan/2024001/nama',
];

// Rute yang boleh diakses tiap role (harus 200)
$roleAllowed = [
    'karyawan' => [
        '/dashboard', '/absensi', '/absensi/masuk', '/absensi/keluar',
        '/absensi/izin', '/absensi/sakit', '/kinerja', '/pelatihan',
        '/slip-gaji', '/profil', '/profil/edit',
    ],
    'admin' => [
        '/dashboard', '/karyawan', '/karyawan/tambah', '/karyawan/edit/2024001',
        '/absensi', '/absensi/tambah', '/kinerja', '/kinerja/tambah', '/kinerja/edit/46',
        '/pelatihan', '/pelatihan/tambah', '/pelatihan/penilaian', '/pelatihan/grafik',
        '/gaji', '/gaji/tambah', '/gaji/edit/14', '/gaji/besaran', '/besaran-gaji',
        '/gaji/cetak-terpilih?ids=14',
        '/laporan', '/laporan/absensi', '/laporan/gaji', '/laporan/kinerja',
        '/laporan/pelatihan', '/laporan/absensi/cetak', '/laporan/cetak/gaji?bulan=1&tahun=2024', '/kuantitas-sdm',
        '/pengguna', '/pengguna/tambah', '/profil', '/profil/edit',
        '/kelola-blog', '/kelola-blog/tambah', '/kelola-galery', '/kelola-galery/tambah',
        '/kelola-testimoni', '/kelola-testimoni/tambah', '/kelola-tim', '/kelola-tim/tambah',
        '/api/gaji-by-jabatan?jabatan=Manajer%20SDM',
    ],
    'ceo' => [
        '/dashboard', '/karyawan', '/karyawan/tambah', '/karyawan/edit/2024001',
        '/absensi', '/absensi/tambah', '/kinerja', '/kinerja/tambah', '/kinerja/edit/46',
        '/pelatihan', '/pelatihan/tambah', '/pelatihan/penilaian', '/pelatihan/grafik',
        '/gaji', '/gaji/tambah', '/gaji/edit/14', '/gaji/besaran', '/besaran-gaji',
        '/gaji/cetak-terpilih?ids=14',
        '/jabatan/tambah', '/jabatan/edit/1',
        '/laporan', '/laporan/absensi', '/laporan/gaji', '/laporan/kinerja',
        '/laporan/pelatihan', '/laporan/absensi/cetak', '/laporan/cetak/gaji?bulan=1&tahun=2024', '/kuantitas-sdm',
        '/pengguna', '/pengguna/tambah', '/profil', '/profil/edit',
        '/kelola-blog', '/kelola-blog/tambah', '/kelola-galery', '/kelola-galery/tambah',
        '/kelola-testimoni', '/kelola-testimoni/tambah', '/kelola-tim', '/kelola-tim/tambah',
        '/api/gaji-by-jabatan?jabatan=Manajer%20SDM',
    ],
];

// Rute terlarang per role (harus 403)
$roleForbidden = [
    'karyawan' => [
        '/karyawan', '/karyawan/tambah', '/absensi/tambah', '/absensi/bolos',
        '/kinerja/tambah', '/kinerja/edit/46', '/pelatihan/tambah', '/pelatihan/grafik',
        '/gaji', '/gaji/besaran', '/gaji/slip/14', '/gaji/cetak-terpilih?ids=14', '/slip-gaji/cetak/18',
        '/pengguna', '/laporan', '/laporan/absensi', '/kuantitas-sdm',
        '/kelola-blog', '/kelola-galery', '/kelola-testimoni', '/kelola-tim',
        '/jabatan/tambah', '/api/gaji-by-jabatan?jabatan=Manajer%20SDM',
    ],
    'admin' => [
        '/jabatan/tambah', '/jabatan/edit/1',
        '/slip-gaji', '/slip-gaji/cetak/14',
    ],
    'ceo' => [
        '/slip-gaji', '/slip-gaji/cetak/14',
    ],
];

// ---------- Guest ----------
$guest = new HrmClient($base);

foreach ($publicRoutes as $p) {
    $res = $guest->get($p);
    $phpErr = hrm_has_php_error($res['body']);
    hrm_check("guest GET $p → 200", $res['status'] === 200, "status={$res['status']}");
    hrm_check("guest GET $p → tanpa error PHP", $phpErr === null, (string) $phpErr);
}

foreach ($guestForbidden as $p) {
    $res = $guest->get($p, false); // tanpa follow — cek status mentah
    hrm_check("guest GET $p → ditolak (302/401/403)",
        in_array($res['status'], [301, 302, 401, 403], true),
        "status={$res['status']}");
}

// ---------- Login per role ----------
$clients = [];
foreach (['admin' => [$adminUser, $adminPass], 'karyawan' => [$karUser, $karPass]] as $role => [$u, $p]) {
    $c = new HrmClient($base);
    $ok = $c->login($u, $p);
    hrm_check("login $role ($u)", $ok);
    if ($ok) {
        $clients[$role] = $c;
    }
}

// CEO: env pass, atau coba kandidat umum (maks 2 untuk hindari lockout)
$ceoClient = new HrmClient($base);
$ceoLogged = false;
if ($ceoPass !== '') {
    $ceoLogged = $ceoClient->login($ceoUser, $ceoPass);
} else {
    foreach (['ceo123', 'ceo'] as $guess) {
        $tmp = new HrmClient($base);
        if ($tmp->login($ceoUser, $guess)) {
            $ceoClient = $tmp;
            $ceoLogged = true;
            break;
        }
    }
}
if ($ceoLogged) {
    $clients['ceo'] = $ceoClient;
    hrm_check("login ceo ($ceoUser)", true);
} else {
    hrm_skip('login ceo', 'kredensial tidak diketahui — set TEST_CEO_USER/TEST_CEO_PASS');
}

// ---------- Matriks role ----------
foreach ($clients as $role => $client) {
    echo "-- role $role --\n";
    foreach (($roleAllowed[$role] ?? []) as $p) {
        $res = $client->get($p);
        $phpErr = hrm_has_php_error($res['body']);
        hrm_check("$role GET $p → 200", $res['status'] === 200, "status={$res['status']}");
        hrm_check("$role GET $p → tanpa error PHP", $phpErr === null, (string) $phpErr);
    }
    foreach (($roleForbidden[$role] ?? []) as $p) {
        $res = $client->get($p, false);
        hrm_check("$role GET $p → 403", $res['status'] === 403, "status={$res['status']}");
    }
}
