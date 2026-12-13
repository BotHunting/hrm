<?php
// Layout internal — sidebar + topbar untuk pengguna yang sudah login.
// Variabel dari view: $title, $active, $content, $allowed_tabs
$title = $title ?? 'SIM HRM';
$allowed_tabs = $allowed_tabs ?? nav_tabs();

// Segment pertama URL untuk penanda menu aktif
$path = trim(request_path(), '/');
$seg = $path === '' ? '' : (explode('/', $path)[0] ?? '');

$username = (string) ($_SESSION['username'] ?? '');
$jabatan = (string) ($_SESSION['jabatan'] ?? '');
$initial = strtoupper(substr($username !== '' ? $username : 'U', 0, 1));

$icons = [
    'karyawan'  => 'bi bi-people',
    'absensi'   => 'bi bi-calendar-check',
    'kinerja'   => 'bi bi-graph-up-arrow',
    'pelatihan' => 'bi bi-mortarboard',
    'gaji'      => 'bi bi-cash-coin',
    'pengguna'  => 'bi bi-person-gear',
    'laporan'   => 'bi bi-file-earmark-text',
    'profil'    => 'bi bi-person-circle',
    'kelola-blog' => 'bi bi-newspaper',
    'kelola-galery' => 'bi bi-images',
    'kelola-testimoni' => 'bi bi-chat-quote',
];
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <title><?= e($title) ?> — SIM Saksana Antakara</title>
    <link href="<?= url('assets/img/favicon.png') ?>" rel="icon">
    <link href="https://fonts.googleapis.com/css?family=Open+Sans:300,400,600,700|Poppins:300,400,500,600,700" rel="stylesheet">
    <link href="<?= url('assets/vendor/bootstrap/css/bootstrap.min.css') ?>" rel="stylesheet">
    <link href="<?= url('assets/vendor/bootstrap-icons/bootstrap-icons.css') ?>" rel="stylesheet">
    <link href="<?= url('assets/vendor/boxicons/css/boxicons.min.css') ?>" rel="stylesheet">
    <link href="<?= url('assets/css/style.css') ?>" rel="stylesheet">
    <link href="<?= url('assets/css/dashboard.css') ?>" rel="stylesheet">
</head>

<body>
    <div class="hrm-wrapper">
        <aside class="hrm-sidebar" id="hrmSidebar">
            <div class="sidebar-brand">
                <a href="<?= url('/') ?>">CV. Saksana Antakara</a>
                <small>SIM HRM</small>
            </div>
            <nav class="sidebar-nav">
                <ul>
                    <?php foreach ($allowed_tabs as $tab):
                        $tabSeg = explode('/', $tab['route'])[0];
                        $isActive = $seg === $tabSeg;
                        $icon = $icons[$tabSeg] ?? 'bi bi-grid';
                    ?>
                        <li><a href="<?= url($tab['route']) ?>"<?= $isActive ? ' class="active"' : '' ?>><i class="<?= e($icon) ?>"></i><span><?= e($tab['label']) ?></span></a></li>
                    <?php endforeach; ?>
                </ul>
            </nav>
            <div class="sidebar-foot">
                <a href="<?= url('/') ?>"><i class="bi bi-globe"></i><span>Beranda Publik</span></a>
                <a href="<?= url('logout') ?>" class="text-danger"><i class="bi bi-box-arrow-right"></i><span>Logout</span></a>
            </div>
        </aside>
        <div class="hrm-sidebar-overlay" id="hrmOverlay"></div>

        <div class="hrm-main">
            <header class="hrm-topbar">
                <button type="button" class="toggle-btn" id="hrmToggle" aria-label="Toggle sidebar"><i class="bi bi-list"></i></button>
                <span class="topbar-title"><?= e($title) ?></span>
                <div class="topbar-user">
                    <div class="user-meta">
                        <div class="uname"><?= e($username) ?></div>
                        <div class="urole"><?= e($jabatan) ?></div>
                    </div>
                    <div class="user-avatar" aria-hidden="true"><?= e($initial) ?></div>
                </div>
            </header>

            <main class="hrm-content">
                <?= $content ?>
            </main>

            <footer class="hrm-footer">
                <span>&copy; <?= date('Y') ?> CV. Saksana Antakara — SIM HRM</span>
                <span><a href="<?= url('/') ?>" class="text-decoration-none">Beranda Publik</a></span>
            </footer>
        </div>
    </div>

    <a href="#" class="back-to-top d-flex align-items-center justify-content-center" aria-label="Kembali ke atas"><i class="bi bi-arrow-up-short"></i></a>

    <script src="<?= url('assets/vendor/bootstrap/js/bootstrap.bundle.min.js') ?>"></script>
    <script src="<?= url('assets/js/main.js') ?>"></script>
    <script>
        (function () {
            var body = document.body;
            var toggle = document.getElementById('hrmToggle');
            var overlay = document.getElementById('hrmOverlay');
            var desktop = window.matchMedia('(min-width: 992px)');

            function apply() {
                if (desktop.matches) {
                    body.classList.remove('hrm-sidebar-open');
                } else {
                    body.classList.remove('hrm-collapsed');
                }
            }
            apply();
            desktop.addEventListener('change', apply);

            toggle.addEventListener('click', function () {
                if (desktop.matches) {
                    body.classList.toggle('hrm-collapsed');
                } else {
                    body.classList.toggle('hrm-sidebar-open');
                }
            });
            overlay.addEventListener('click', function () {
                body.classList.remove('hrm-sidebar-open');
            });
        })();
    </script>
</body>

</html>
