<?php
// Dashboard internal — sambutan + ringkasan + grid modul sesuai hak akses.
$username = (string) ($_SESSION['username'] ?? '');
$jam = (int) date('G');
$sapaan = $jam < 11 ? 'Selamat pagi' : ($jam < 15 ? 'Selamat siang' : ($jam < 19 ? 'Selamat sore' : 'Selamat malam'));

$modul = [
    'karyawan'  => ['Karyawan', 'Kelola data karyawan & foto profil', 'bi bi-people', 'brand'],
    'absensi'   => ['Absensi', 'Catat & pantau kehadiran harian', 'bi bi-calendar-check', 'info'],
    'kinerja'   => ['Kinerja', 'Penilaian kinerja berkala', 'bi bi-graph-up-arrow', 'success'],
    'pelatihan' => ['Pelatihan', 'Program & penilaian pelatihan', 'bi bi-mortarboard', 'warning'],
    'gaji'      => ['Penggajian', 'Perhitungan gaji otomatis', 'bi bi-cash-coin', 'success'],
    'pengguna'  => ['Pengguna', 'Kelola akun & hak akses', 'bi bi-person-gear', 'info'],
    'laporan'   => ['Pelaporan', 'Laporan & halaman cetak', 'bi bi-file-earmark-text', 'warning'],
    'profil'    => ['Profil', 'Data diri & preferensi', 'bi bi-person-circle', 'brand'],
    'slip-gaji' => ['Slip Gaji Saya', 'Lihat & cetak slip gaji pribadi', 'bi bi-receipt', 'success'],
    'kelola-blog' => ['Kelola Blog', 'Artikel & konten blog publik', 'bi bi-newspaper', 'info'],
    'kelola-galery' => ['Kelola Galery', 'Portofolio & galeri foto', 'bi bi-images', 'warning'],
    'kelola-testimoni' => ['Kelola Testimoni', 'Kutipan & testimoni klien', 'bi bi-chat-quote', 'success'],
    'kelola-tim' => ['Kelola Tim', 'Anggota tim & struktur organisasi', 'bi bi-diagram-3', 'brand'],
];
?>

<div class="page-head">
    <div>
        <h1><?= e($sapaan) ?>, <?= e($username) ?>!</h1>
        <p class="page-desc">Ringkasan hari ini dan akses cepat ke modul SIM HRM.</p>
    </div>
</div>

<?php if (!empty($stats)): ?>
<div class="stat-grid">
    <div class="stat-card">
        <div class="stat-icon brand"><i class="bi bi-people"></i></div>
        <div><div class="stat-num"><?= (int) $stats['karyawan'] ?></div><div class="stat-label">Total Karyawan</div></div>
    </div>
    <div class="stat-card">
        <div class="stat-icon info"><i class="bi bi-calendar-check"></i></div>
        <div><div class="stat-num"><?= (int) $stats['absen_hari'] ?></div><div class="stat-label">Absensi Hari Ini</div></div>
    </div>
    <div class="stat-card">
        <div class="stat-icon success"><i class="bi bi-mortarboard"></i></div>
        <div><div class="stat-num"><?= (int) $stats['pelatihan'] ?></div><div class="stat-label">Program Pelatihan</div></div>
    </div>
    <div class="stat-card">
        <div class="stat-icon warning"><i class="bi bi-person-gear"></i></div>
        <div><div class="stat-num"><?= (int) $stats['pengguna'] ?></div><div class="stat-label">Akun Pengguna</div></div>
    </div>
</div>
<?php endif; ?>

<div class="row g-3">
    <?php $lastGroup = null; foreach (nav_tabs() as $tab):
        $seg = explode('/', $tab['route'])[0];
        $m = $modul[$seg] ?? [$tab['label'], 'Akses modul ' . $tab['label'], 'bi bi-grid', 'info'];
        $grp = (string) ($tab['group'] ?? '');
        if ($grp !== '' && $grp !== $lastGroup): ?>
            <div class="col-12"><div class="hrm-group-label"><?= e($grp) ?></div></div>
        <?php endif;
        $lastGroup = $grp;
    ?>
    <div class="col-md-6 col-lg-4">
        <a href="<?= url($tab['route']) ?>" class="text-decoration-none">
            <div class="stat-card h-100" style="transition:transform .15s,box-shadow .15s;">
                <div class="stat-icon <?= e($m[3]) ?>"><i class="bi <?= e($m[2]) ?>"></i></div>
                <div>
                    <div style="font-weight:600;color:var(--hrm-ink);"><?= e($m[0]) ?></div>
                    <div class="stat-label"><?= e($m[1]) ?></div>
                </div>
            </div>
        </a>
    </div>
    <?php endforeach; ?>
</div>
