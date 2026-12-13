<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login — Portal SIM HRM | CV. Saksana Antakara</title>
    <link rel="icon" href="<?= url('assets/img/favicon.png') ?>" type="image/png">
    <link href="<?= url('assets/vendor/bootstrap/css/bootstrap.min.css') ?>" rel="stylesheet">
    <link href="<?= url('assets/vendor/bootstrap-icons/bootstrap-icons.css') ?>" rel="stylesheet">
    <style>
        :root {
            --brand: #f5b301;
            --brand-dark: #d99e00;
            --ink: #1f2430;
            --muted: #6b7280;
            --line: #e5e7eb;
            --bg: #f3f4f6;
        }
        body {
            font-family: 'Poppins', 'Segoe UI', Arial, sans-serif;
            background: var(--bg);
            min-height: 100vh;
        }
        .login-wrap { min-height: 100vh; display: flex; align-items: center; justify-content: center; padding: 1.5rem; }
        .login-card {
            display: grid; grid-template-columns: 1fr 1fr;
            width: 100%; max-width: 900px;
            background: #fff; border-radius: 18px; overflow: hidden;
            box-shadow: 0 24px 60px rgba(15,23,42,.14);
        }
        .brand-panel {
            position: relative;
            background: linear-gradient(155deg, #17202b 0%, #232c3b 55%, #3a2f10 100%);
            color: #fff; padding: 3rem 2.5rem;
            display: flex; flex-direction: column; justify-content: space-between;
            overflow: hidden;
        }
        .brand-panel::after {
            content: ''; position: absolute; right: -70px; bottom: -70px;
            width: 240px; height: 240px; border-radius: 50%;
            background: rgba(245,179,1,.12);
        }
        .brand-logo {
            width: 64px; height: 64px; border-radius: 16px; object-fit: cover;
            background: #fff; padding: 6px; box-shadow: 0 8px 20px rgba(0,0,0,.25);
        }
        .brand-panel h2 { font-size: 1.55rem; font-weight: 700; margin: 1.4rem 0 .5rem; line-height: 1.3; }
        .brand-panel p { color: #c7ccd6; font-size: .95rem; line-height: 1.7; margin: 0; }
        .brand-features { margin-top: 2rem; display: grid; gap: .8rem; }
        .brand-features span { display: flex; align-items: center; gap: .65rem; font-size: .9rem; color: #d7dce4; }
        .brand-features i { color: var(--brand); font-size: 1.05rem; }
        .brand-copy { font-size: .78rem; color: #8b93a1; margin-top: 2rem; }
        .form-panel { padding: 3rem 2.75rem; display: flex; flex-direction: column; justify-content: center; }
        .form-panel h1 { font-size: 1.5rem; font-weight: 700; margin: 0 0 .3rem; }
        .form-panel .sub { color: var(--muted); font-size: .9rem; margin: 0 0 1.6rem; }
        .form-label { font-weight: 600; font-size: .85rem; }
        .input-group-text {
            background: #f8f9fa; border-color: var(--line); color: #98a2b3;
        }
        .form-control {
            border-color: var(--line); padding: .8rem .9rem; font-size: .95rem;
        }
        .form-control:focus {
            border-color: var(--brand);
            box-shadow: 0 0 0 3px rgba(245,179,1,.18);
        }
        .input-group:focus-within .input-group-text { border-color: var(--brand); color: var(--brand-dark); }
        .pw-toggle {
            border-color: var(--line); background: #f8f9fa; color: #98a2b3;
        }
        .pw-toggle:hover { color: var(--ink); background: #eef0f3; }
        .btn-login {
            width: 100%; padding: .85rem; border: none; border-radius: 10px;
            background: var(--brand); color: var(--ink);
            font-weight: 600; font-size: .95rem;
            display: flex; align-items: center; justify-content: center; gap: .5rem;
            transition: background .15s;
        }
        .btn-login:hover { background: var(--brand-dark); color: #fff; }
        .btn-login:disabled { opacity: .7; cursor: wait; }
        .btn-login .spinner-border { width: 1rem; height: 1rem; display: none; }
        .btn-login.loading .spinner-border { display: inline-block; }
        .back-home {
            display: inline-flex; align-items: center; gap: .4rem;
            margin-top: 1.4rem; font-size: .85rem; color: var(--muted); text-decoration: none;
        }
        .back-home:hover { color: var(--ink); }
        @media (max-width: 720px) {
            .login-card { grid-template-columns: 1fr; max-width: 440px; }
            .brand-panel { padding: 2rem 1.75rem; }
            .brand-features { display: none; }
            .form-panel { padding: 2rem 1.75rem; }
        }
    </style>
</head>

<body>
    <div class="login-wrap">
        <div class="login-card">
            <!-- Panel brand -->
            <aside class="brand-panel">
                <img src="<?= url('assets/img/Logo.jpeg') ?>" alt="Logo CV. Saksana Antakara" class="brand-logo">
                <div>
                    <h2>Portal SIM HRM</h2>
                    <p>Sistem Informasi Manajemen Human Resource untuk internal CV. Saksana Antakara — absensi, kinerja, pelatihan, dan penggajian dalam satu tempat.</p>
                    <div class="brand-features">
                        <span><i class="bi bi-people"></i> Manajemen karyawan &amp; jabatan</span>
                        <span><i class="bi bi-calendar-check"></i> Absensi &amp; rekap otomatis</span>
                        <span><i class="bi bi-cash-coin"></i> Penggajian &amp; laporan terintegrasi</span>
                    </div>
                </div>
                <p class="brand-copy">&copy; <?= date('Y') ?> CV. Saksana Antakara</p>
            </aside>

            <!-- Panel form -->
            <section class="form-panel">
                <h1>Selamat Datang</h1>
                <p class="sub">Masuk dengan akun pegawai Anda untuk melanjutkan.</p>

                <?php if (!empty($error)): ?>
                    <div class="alert alert-danger d-flex align-items-start gap-2 py-2" role="alert">
                        <i class="bi bi-exclamation-circle-fill mt-1"></i>
                        <span><?= e($error) ?></span>
                    </div>
                <?php endif; ?>

                <form action="<?= url('login') ?>" method="post" id="loginForm">
                    <?= csrf_field() ?>
                    <div class="mb-3">
                        <label for="username" class="form-label">Username</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="bi bi-person"></i></span>
                            <input type="text" class="form-control" id="username" name="username" required autocomplete="username" placeholder="Masukkan username">
                        </div>
                    </div>
                    <div class="mb-4">
                        <label for="password" class="form-label">Password</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="bi bi-lock"></i></span>
                            <input type="password" class="form-control" id="password" name="password" required autocomplete="current-password" placeholder="Masukkan password">
                            <button type="button" class="btn pw-toggle" id="pwToggle" aria-label="Tampilkan password" aria-pressed="false">
                                <i class="bi bi-eye" id="eyeOpen"></i>
                                <i class="bi bi-eye-slash" id="eyeClosed" style="display:none"></i>
                            </button>
                        </div>
                    </div>
                    <button type="submit" class="btn-login" id="btnLogin">
                        <span class="spinner-border" role="status" aria-hidden="true"></span>
                        <span>Masuk</span>
                    </button>
                </form>

                <a class="back-home" href="<?= url('/') ?>">
                    <i class="bi bi-arrow-left"></i> Kembali ke Beranda
                </a>
            </section>
        </div>
    </div>

    <script src="<?= url('assets/vendor/bootstrap/js/bootstrap.bundle.min.js') ?>"></script>
    <script>
        (function () {
            var pw = document.getElementById('password');
            var toggle = document.getElementById('pwToggle');
            var eyeOpen = document.getElementById('eyeOpen');
            var eyeClosed = document.getElementById('eyeClosed');
            toggle.addEventListener('click', function () {
                var show = pw.type === 'password';
                pw.type = show ? 'text' : 'password';
                eyeOpen.style.display = show ? 'none' : '';
                eyeClosed.style.display = show ? '' : 'none';
                toggle.setAttribute('aria-pressed', String(show));
                toggle.setAttribute('aria-label', show ? 'Sembunyikan password' : 'Tampilkan password');
            });
            document.getElementById('loginForm').addEventListener('submit', function () {
                var btn = document.getElementById('btnLogin');
                btn.classList.add('loading');
                btn.disabled = true;
            });
        })();
    </script>
</body>

</html>
