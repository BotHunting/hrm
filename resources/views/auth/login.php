<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login — Portal SIM HRM | CV. Saksana Antakara</title>
    <link rel="icon" href="<?= url('assets/img/favicon.png') ?>" type="image/png">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --brand: #f5b301;
            --brand-dark: #d99e00;
            --ink: #1f2430;
            --muted: #6b7280;
            --line: #e5e7eb;
            --bg: #f3f4f6;
            --card: #ffffff;
            --danger: #dc2626;
            --radius: 16px;
        }
        * { box-sizing: border-box; }
        body {
            margin: 0;
            font-family: 'Poppins', 'Segoe UI', Arial, sans-serif;
            background: var(--bg);
            color: var(--ink);
            min-height: 100vh;
        }
        .login-wrap {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 1.5rem;
        }
        .login-card {
            display: grid;
            grid-template-columns: 1fr 1fr;
            width: 100%;
            max-width: 880px;
            background: var(--card);
            border-radius: var(--radius);
            overflow: hidden;
            box-shadow: 0 20px 50px rgba(15, 23, 42, .12);
        }
        /* Panel brand */
        .brand-panel {
            background: linear-gradient(150deg, #1f2430 0%, #2d3442 55%, #3a2f10 100%);
            color: #fff;
            padding: 3rem 2.5rem;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }
        .brand-panel .logo {
            width: 56px; height: 56px;
            border-radius: 14px;
            background: var(--brand);
            display: flex; align-items: center; justify-content: center;
            font-weight: 700; font-size: 1.4rem; color: #1f2430;
        }
        .brand-panel h2 { font-size: 1.6rem; font-weight: 700; margin: 1.25rem 0 .5rem; line-height: 1.3; }
        .brand-panel p { color: #c7ccd6; font-size: .95rem; line-height: 1.7; margin: 0; }
        .brand-features { margin-top: 2rem; display: grid; gap: .75rem; }
        .brand-features span {
            display: flex; align-items: center; gap: .6rem;
            font-size: .88rem; color: #d7dce4;
        }
        .brand-features i {
            width: 8px; height: 8px; border-radius: 50%;
            background: var(--brand); flex: none;
        }
        /* Panel form */
        .form-panel { padding: 3rem 2.75rem; display: flex; flex-direction: column; justify-content: center; }
        .form-panel h1 { font-size: 1.45rem; font-weight: 700; margin: 0 0 .3rem; }
        .form-panel .sub { color: var(--muted); font-size: .9rem; margin: 0 0 1.75rem; }
        .field { margin-bottom: 1.1rem; }
        .field label { display: block; font-size: .85rem; font-weight: 600; margin-bottom: .4rem; }
        .input-wrap { position: relative; }
        .input-wrap svg {
            position: absolute; left: .9rem; top: 50%; transform: translateY(-50%);
            width: 18px; height: 18px; color: #9ca3af; pointer-events: none;
        }
        .input-wrap input {
            width: 100%;
            padding: .8rem .9rem .8rem 2.6rem;
            border: 1.5px solid var(--line);
            border-radius: 10px;
            font: inherit; font-size: .95rem;
            transition: border-color .15s, box-shadow .15s;
            background: #fafafa;
        }
        .input-wrap input:focus {
            outline: none; border-color: var(--brand);
            box-shadow: 0 0 0 3px rgba(245, 179, 1, .18);
            background: #fff;
        }
        .pw-toggle {
            position: absolute; right: .5rem; top: 50%; transform: translateY(-50%);
            border: none; background: none; color: #9ca3af; cursor: pointer;
            padding: .4rem; border-radius: 8px; display: flex; align-items: center;
        }
        .pw-toggle:hover { color: var(--ink); background: #f0f0f0; }
        .pw-toggle svg { width: 18px; height: 18px; }
        .alert-error {
            display: flex; align-items: flex-start; gap: .6rem;
            background: #fef2f2; border: 1px solid #fecaca; color: var(--danger);
            border-radius: 10px; padding: .75rem .9rem; font-size: .88rem;
            margin-bottom: 1.1rem;
        }
        .alert-error svg { flex: none; width: 18px; height: 18px; margin-top: .1rem; }
        .btn-login {
            width: 100%; padding: .85rem;
            border: none; border-radius: 10px;
            background: var(--brand); color: #1f2430;
            font: inherit; font-weight: 600; font-size: .95rem;
            cursor: pointer;
            display: flex; align-items: center; justify-content: center; gap: .5rem;
            transition: background .15s, transform .05s;
        }
        .btn-login:hover { background: var(--brand-dark); color: #fff; }
        .btn-login:active { transform: scale(.99); }
        .btn-login:disabled { opacity: .7; cursor: wait; }
        .btn-login .spinner {
            width: 16px; height: 16px; border: 2px solid rgba(0,0,0,.25);
            border-top-color: #1f2430; border-radius: 50%;
            animation: spin .7s linear infinite; display: none;
        }
        .btn-login.loading .spinner { display: inline-block; }
        .btn-login.loading .btn-text { opacity: .7; }
        @keyframes spin { to { transform: rotate(360deg); } }
        .back-home {
            display: inline-flex; align-items: center; gap: .4rem;
            margin-top: 1.4rem; font-size: .85rem; color: var(--muted);
            text-decoration: none;
        }
        .back-home:hover { color: var(--ink); }
        .back-home svg { width: 15px; height: 15px; }
        /* Responsive: stacked di HP */
        @media (max-width: 720px) {
            .login-card { grid-template-columns: 1fr; max-width: 440px; }
            .brand-panel { padding: 2rem 1.75rem; }
            .brand-panel .brand-features { display: none; }
            .form-panel { padding: 2rem 1.75rem; }
        }
    </style>
</head>

<body>
    <div class="login-wrap">
        <div class="login-card">
            <!-- Panel brand -->
            <aside class="brand-panel">
                <div class="logo">SA</div>
                <div>
                    <h2>Portal SIM HRM</h2>
                    <p>Sistem Informasi Manajemen Human Resource untuk internal CV. Saksana Antakara — absensi, kinerja, pelatihan, dan penggajian dalam satu tempat.</p>
                    <div class="brand-features">
                        <span><i></i> Manajemen karyawan &amp; jabatan</span>
                        <span><i></i> Absensi &amp; rekap otomatis</span>
                        <span><i></i> Penggajian &amp; laporan terintegrasi</span>
                    </div>
                </div>
                <p style="font-size:.8rem;color:#8b93a1">&copy; <?= date('Y') ?> CV. Saksana Antakara</p>
            </aside>

            <!-- Panel form -->
            <section class="form-panel">
                <h1>Selamat Datang</h1>
                <p class="sub">Masuk dengan akun pegawai Anda untuk melanjutkan.</p>

                <?php if (!empty($error)): ?>
                    <div class="alert-error" role="alert">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
                        <span><?= e($error) ?></span>
                    </div>
                <?php endif; ?>

                <form action="<?= url('login') ?>" method="post" id="loginForm">
                    <?= csrf_field() ?>
                    <div class="field">
                        <label for="username">Username</label>
                        <div class="input-wrap">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
                            <input type="text" id="username" name="username" required autocomplete="username" placeholder="Masukkan username">
                        </div>
                    </div>
                    <div class="field">
                        <label for="password">Password</label>
                        <div class="input-wrap">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="11" width="18" height="11" rx="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
                            <input type="password" id="password" name="password" required autocomplete="current-password" placeholder="Masukkan password">
                            <button type="button" class="pw-toggle" id="pwToggle" aria-label="Tampilkan password" aria-pressed="false">
                                <svg id="eyeOpen" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
                                <svg id="eyeClosed" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="display:none"><path d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94"/><path d="M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19"/><line x1="1" y1="1" x2="23" y2="23"/></svg>
                            </button>
                        </div>
                    </div>
                    <button type="submit" class="btn-login" id="btnLogin">
                        <span class="spinner" aria-hidden="true"></span>
                        <span class="btn-text">Masuk</span>
                    </button>
                </form>

                <a class="back-home" href="<?= url('/') ?>">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M19 12H5"/><path d="M12 19l-7-7 7-7"/></svg>
                    Kembali ke Beranda
                </a>
            </section>
        </div>
    </div>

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
