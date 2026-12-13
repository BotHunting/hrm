<?php
declare(strict_types=1);
// Halaman error HTTP standalone — tanpa CDN/framework agar tetap tampil saat koneksi mati.
$esc = static fn($v): string => htmlspecialchars((string) ($v ?? ''), ENT_QUOTES, 'UTF-8');
$category = $code >= 500 ? 'Server Error' : 'Client Error';
$badge = $code >= 500 ? '5xx' : '4xx';
$base = rtrim($GLOBALS['base_path'] ?? '', '/');
$homeUrl = $base . '/';
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?= $esc($code) ?> <?= $esc($title) ?> — SIM HRM</title>
<style>
    * { margin: 0; padding: 0; box-sizing: border-box; }
    body {
        font-family: "Segoe UI", system-ui, -apple-system, sans-serif;
        min-height: 100vh;
        display: flex;
        align-items: center;
        justify-content: center;
        background: linear-gradient(135deg, #1e2a38 0%, #2c3e50 60%, #34495e 100%);
        color: #1d2939;
        padding: 24px;
    }
    .card {
        background: #fff;
        border-radius: 16px;
        box-shadow: 0 20px 60px rgba(0,0,0,.35);
        max-width: 640px;
        width: 100%;
        overflow: hidden;
    }
    .card-head {
        background: #ffcc00;
        padding: 14px 28px;
        display: flex;
        align-items: center;
        justify-content: space-between;
    }
    .card-head .brand { font-weight: 700; color: #1e2a38; font-size: .95rem; }
    .badge {
        background: #1e2a38;
        color: #ffcc00;
        font-size: .72rem;
        font-weight: 700;
        letter-spacing: .06em;
        padding: 4px 12px;
        border-radius: 999px;
        text-transform: uppercase;
    }
    .card-body { padding: 36px 32px 28px; text-align: center; }
    .code {
        font-size: 5.5rem;
        font-weight: 800;
        line-height: 1;
        color: #1e2a38;
        letter-spacing: -2px;
    }
    .code small { font-size: 1.4rem; font-weight: 600; color: #98a2b3; letter-spacing: 0; }
    h1 { font-size: 1.5rem; margin: 10px 0 6px; color: #1d2939; }
    .cause { color: #475467; font-size: .95rem; line-height: 1.6; margin-bottom: 22px; }
    .solutions {
        background: #f9fafb;
        border: 1px solid #eaecf0;
        border-radius: 10px;
        padding: 18px 22px;
        text-align: left;
        margin-bottom: 26px;
    }
    .solutions h2 {
        font-size: .8rem;
        text-transform: uppercase;
        letter-spacing: .08em;
        color: #667085;
        margin-bottom: 10px;
    }
    .solutions ul { list-style: none; }
    .solutions li {
        padding: 6px 0 6px 26px;
        position: relative;
        font-size: .9rem;
        color: #344054;
        line-height: 1.5;
    }
    .solutions li::before {
        content: "✓";
        position: absolute;
        left: 4px;
        color: #12b76a;
        font-weight: 700;
    }
    .actions { display: flex; gap: 10px; justify-content: center; flex-wrap: wrap; }
    .btn {
        display: inline-block;
        padding: 10px 22px;
        border-radius: 8px;
        font-size: .88rem;
        font-weight: 600;
        text-decoration: none;
        border: 1px solid transparent;
        cursor: pointer;
    }
    .btn-primary { background: #ffcc00; color: #1e2a38; }
    .btn-primary:hover { background: #ffd633; }
    .btn-outline { background: #fff; color: #344054; border-color: #d0d5dd; }
    .btn-outline:hover { background: #f9fafb; }
    .debug {
        margin-top: 24px;
        background: #101828;
        color: #f2f4f7;
        border-radius: 10px;
        padding: 16px;
        text-align: left;
        font-family: Consolas, "Courier New", monospace;
        font-size: .78rem;
        overflow-x: auto;
        white-space: pre-wrap;
        word-break: break-word;
    }
    .debug h2 { color: #f2f4f7; font-size: .75rem; text-transform: uppercase; letter-spacing: .08em; margin-bottom: 8px; }
    .footer-note { margin-top: 20px; font-size: .75rem; color: #98a2b3; }
    @media (max-width: 480px) {
        .code { font-size: 4rem; }
        .card-body { padding: 28px 20px 22px; }
        .actions .btn { flex: 1; text-align: center; }
    }
</style>
</head>
<body>
    <div class="card">
        <div class="card-head">
            <span class="brand">CV. Saksana Antakara — SIM HRM</span>
            <span class="badge"><?= $esc($category) ?> <?= $esc($badge) ?></span>
        </div>
        <div class="card-body">
            <div class="code"><?= $esc($code) ?><small> ERROR</small></div>
            <h1><?= $esc($title) ?></h1>
            <p class="cause">
                <?= $esc($message ?? $cause) ?>
            </p>

            <div class="solutions">
                <h2>Solusi yang Dapat Dilakukan</h2>
                <ul>
                    <?php foreach ($solutions as $s): ?>
                        <li><?= $esc($s) ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>

            <div class="actions">
                <button type="button" class="btn btn-outline" onclick="history.back()">Kembali</button>
                <button type="button" class="btn btn-outline" onclick="location.reload()">Muat Ulang</button>
                <a class="btn btn-primary" href="<?= $esc($homeUrl) ?>">Ke Beranda</a>
            </div>

            <?php if ($debug && $exception instanceof \Throwable): ?>
            <div class="debug">
                <h2>Debug Trace (APP_DEBUG=true)</h2>
<?= $esc(get_class($exception) . ': ' . $exception->getMessage() . "\n" . $exception->getTraceAsString()) ?>
            </div>
            <?php endif; ?>

            <p class="footer-note">Butuh bantuan? Hubungi administrator sistem.</p>
        </div>
    </div>
</body>
</html>
