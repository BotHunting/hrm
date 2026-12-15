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
    'slip-gaji' => 'bi bi-receipt',
    'kelola-blog' => 'bi bi-newspaper',
    'kelola-galery' => 'bi bi-images',
    'kelola-testimoni' => 'bi bi-chat-quote',
    'kelola-tim' => 'bi bi-diagram-3',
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
                <a href="<?= url('/') ?>" class="d-flex align-items-center gap-2">
                    <img src="<?= url('assets/img/Logo.jpeg') ?>" alt="Logo" style="height:34px;width:34px;object-fit:cover;border-radius:8px;">
                    <span>CV. Saksana Antakara</span>
                </a>
                <small>SIM HRM</small>
            </div>
            <nav class="sidebar-nav">
                <ul>
                    <?php $lastGroup = null; foreach ($allowed_tabs as $tab):
                        $tabSeg = explode('/', $tab['route'])[0];
                        $isActive = $seg === $tabSeg;
                        $icon = $icons[$tabSeg] ?? 'bi bi-grid';
                        $grp = (string) ($tab['group'] ?? '');
                        if ($grp !== '' && $grp !== $lastGroup): ?>
                            <li class="sidebar-group"><?= e($grp) ?></li>
                        <?php endif;
                        $lastGroup = $grp;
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

    <!-- Modal konfirmasi terpadu (Bootstrap) -->
    <div class="modal fade" id="hrmConfirmModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <form method="post" id="hrmConfirmForm" class="modal-content d-none">
                <?= csrf_field() ?>
                <div class="modal-header border-0 pb-0">
                    <h5 class="modal-title" id="hrmConfirmTitle"><i class="bi bi-exclamation-triangle text-warning me-2"></i>Konfirmasi</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>
                <div class="modal-body">
                    <p class="mb-0" id="hrmConfirmText">Apakah Anda yakin?</p>
                </div>
                <div class="modal-footer border-0 pt-0">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" id="hrmConfirmSubmit" class="btn btn-danger">Ya, Lanjutkan</button>
                </div>
            </form>
            <div class="modal-content d-none" id="hrmConfirmLinkWrap">
                <div class="modal-header border-0 pb-0">
                    <h5 class="modal-title" id="hrmConfirmLinkTitle"><i class="bi bi-exclamation-triangle text-warning me-2"></i>Konfirmasi</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>
                <div class="modal-body">
                    <p class="mb-0" id="hrmConfirmLinkText">Apakah Anda yakin?</p>
                </div>
                <div class="modal-footer border-0 pt-0">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <a href="#" id="hrmConfirmOk" class="btn btn-danger">Ya, Lanjutkan</a>
                </div>
            </div>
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

        // Modal konfirmasi terpadu — data-confirm-post (submit POST + CSRF)
        // atau data-confirm (navigasi link). Atribut opsional:
        // data-confirm-title, data-confirm-message, data-confirm-variant="danger|warning|primary"
        (function () {
            var modalEl = document.getElementById('hrmConfirmModal');
            if (!modalEl || typeof bootstrap === 'undefined') return;
            var modal = new bootstrap.Modal(modalEl);
            var variants = { danger: 'btn-danger', warning: 'btn-warning', primary: 'btn-primary' };

            function setup(trigger) {
                var variant = trigger.getAttribute('data-confirm-variant') || 'danger';
                var okClass = variants[variant] || 'btn-danger';
                var title = trigger.getAttribute('data-confirm-title') || 'Konfirmasi';
                var message = trigger.getAttribute('data-confirm-message')
                    || trigger.getAttribute('data-confirm')
                    || 'Apakah Anda yakin ingin melanjutkan?';
                var iconClass = variant === 'danger' ? 'bi-exclamation-triangle text-warning' : 'bi-question-circle text-primary';

                var postUrl = trigger.getAttribute('data-confirm-post');
                var form = document.getElementById('hrmConfirmForm');
                var linkWrap = document.getElementById('hrmConfirmLinkWrap');
                var submitBtn = document.getElementById('hrmConfirmSubmit');
                var okBtn = document.getElementById('hrmConfirmOk');

                if (postUrl) {
                    form.classList.remove('d-none');
                    linkWrap.classList.add('d-none');
                    form.setAttribute('action', postUrl);
                    submitBtn.className = 'btn ' + okClass;
                    submitBtn.textContent = trigger.getAttribute('data-confirm-ok') || 'Ya, Lanjutkan';
                    document.getElementById('hrmConfirmTitle').innerHTML =
                        '<i class="bi ' + iconClass + ' me-2"></i>' + title;
                    document.getElementById('hrmConfirmText').textContent = message;
                } else {
                    form.classList.add('d-none');
                    linkWrap.classList.remove('d-none');
                    okBtn.setAttribute('href', trigger.getAttribute('href') || '#');
                    okBtn.className = 'btn ' + okClass;
                    okBtn.textContent = trigger.getAttribute('data-confirm-ok') || 'Ya, Lanjutkan';
                    document.getElementById('hrmConfirmLinkTitle').innerHTML =
                        '<i class="bi ' + iconClass + ' me-2"></i>' + title;
                    document.getElementById('hrmConfirmLinkText').textContent = message;
                }
            }

            document.addEventListener('click', function (e) {
                var trigger = e.target.closest('[data-confirm],[data-confirm-post]');
                if (!trigger) return;
                if (!trigger.hasAttribute('data-confirm-post') && !trigger.hasAttribute('data-confirm')) return;
                e.preventDefault();
                setup(trigger);
                modal.show();
            });
        })();

        // Tooltip otomatis untuk tombol aksi kecil di tabel + auto-dismiss alert
        (function () {
            if (typeof bootstrap === 'undefined') return;
            document.querySelectorAll('.table-responsive .btn-sm').forEach(function (btn) {
                if (!btn.title && btn.textContent.trim()) {
                    btn.title = btn.textContent.trim();
                }
            });
            document.querySelectorAll('.table-responsive [title], [data-bs-toggle="tooltip"]').forEach(function (el) {
                new bootstrap.Tooltip(el);
            });
            document.querySelectorAll('.hrm-content .alert').forEach(function (alert) {
                setTimeout(function () {
                    alert.classList.add('fade');
                    setTimeout(function () { alert.remove(); }, 400);
                }, 6000);
            });
        })();

        // Pencarian instan — input.js-live-search memfilter baris tabel
        // (tbody tr) atau kartu (.js-live-card) dalam .js-live-scope terdekat.
        // Baris anak/sub-item memakai class .js-sub-row dan ikut status baris induknya.
        // Filter tambahan: select[data-live-filter="nama"] mencocokkan atribut
        // data-f-nama pada tiap baris/kartu. Mengirim event 'hrm:livefilter'.
        (function () {
            document.querySelectorAll('input.js-live-search').forEach(function (input) {
                var scope = input.closest('.js-live-scope') || document;
                var rows = scope.querySelectorAll('tbody tr, .js-live-card');
                var empty = scope.querySelector('.js-live-empty');
                if (!rows.length) return;
                var filters = scope.querySelectorAll('select[data-live-filter]');
                function applyFilter() {
                    var q = input.value.trim().toLowerCase();
                    var visible = 0;
                    var lastVisible = true;
                    rows.forEach(function (row) {
                        if (row.classList.contains('js-sub-row')) {
                            row.style.display = lastVisible ? '' : 'none';
                            return;
                        }
                        var show = q === '' || row.textContent.toLowerCase().indexOf(q) !== -1;
                        filters.forEach(function (sel) {
                            var val = sel.value;
                            if (val !== '' && row.getAttribute('data-f-' + sel.dataset.liveFilter) !== val) {
                                show = false;
                            }
                        });
                        lastVisible = show;
                        row.style.display = show ? '' : 'none';
                        if (show) visible++;
                    });
                    if (empty) empty.classList.toggle('d-none', !(visible === 0));
                    scope.dispatchEvent(new CustomEvent('hrm:livefilter', {
                        detail: { visible: visible, total: rows.length }
                    }));
                    // Penghitung "Menampilkan X dari Y data" — dibuat otomatis
                    // di .toolbar scope bila belum ada counter khusus halaman
                    // ([data-live-count], mis. #gjCounter/#kmCounter yang punya
                    // format teks sendiri dan tidak boleh ditimpa).
                    // Hitungan memakai himpunan utama: .js-live-card bila ada
                    // (mode ganda grid+tabel), jika tidak baris non-sub-row.
                    var cards = scope.querySelectorAll('.js-live-card');
                    var primary = cards.length
                        ? Array.prototype.slice.call(cards)
                        : Array.prototype.filter.call(rows, function (r) { return !r.classList.contains('js-sub-row'); });
                    var visPrimary = primary.filter(function (r) { return r.style.display !== 'none'; }).length;
                    var countEl = scope.querySelector('.js-live-count');
                    if (!countEl && !scope.querySelector('[data-live-count]')) {
                        var tb = scope.querySelector('.toolbar');
                        if (tb) {
                            countEl = document.createElement('span');
                            countEl.className = 'js-live-count';
                            tb.appendChild(countEl);
                        }
                    }
                    if (countEl) {
                        countEl.textContent = visPrimary === primary.length
                            ? primary.length + ' data'
                            : 'Menampilkan ' + visPrimary + ' dari ' + primary.length + ' data';
                    }
                }
                input.addEventListener('input', applyFilter);
                filters.forEach(function (sel) { sel.addEventListener('change', applyFilter); });
                applyFilter();
            });
        })();
    </script>
</body>

</html>
