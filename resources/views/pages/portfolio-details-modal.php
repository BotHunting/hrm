<?php
// Mode modal GLightbox — HTML bersih tanpa layout (tidak ada navbar/footer).
declare(strict_types=1);
$img = static function (array $p): string {
    if (!empty($p['gambar'])) {
        $path = dirname(__DIR__, 3) . '/public/assets/img/portfolio/' . basename($p['gambar']);
        if (is_file($path)) {
            return '/' . trim($GLOBALS['base_path'] ?? '', '/') . '/assets/img/portfolio/' . basename($p['gambar']);
        }
    }
    return '/' . trim($GLOBALS['base_path'] ?? '', '/') . '/assets/img/portfolio/portfolio-1.jpg';
};
$tanggal = !empty($item['tanggal_proyek']) ? date('d F Y', strtotime($item['tanggal_proyek'])) : '-';
$base = rtrim($GLOBALS['base_path'] ?? '', '/');
$prevUrl = !empty($prev) ? $base . '/portfolio/details/' . urlencode($prev['slug']) . '?modal=1' : null;
$nextUrl = !empty($next) ? $base . '/portfolio/details/' . urlencode($next['slug']) . '?modal=1' : null;
$esc = static fn($v): string => htmlspecialchars((string) ($v ?? ''), ENT_QUOTES, 'UTF-8');
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?= $esc($item['judul']) ?> — Portofolio</title>
<style>
    * { margin:0; padding:0; box-sizing:border-box; }
    body { font-family:"Segoe UI",system-ui,sans-serif; background:#f6f7f9; color:#1d2939; }
    .wrap { max-width:860px; margin:0 auto; padding:24px 20px 40px; }
    .hero-img { width:100%; aspect-ratio:16/9; object-fit:cover; border-radius:14px; background:#eef0f3; display:block; }
    .badge-cat { display:inline-block; background:#1e2a38; color:#ffcc00; font-size:.72rem; font-weight:700; letter-spacing:.06em; text-transform:uppercase; padding:4px 12px; border-radius:999px; margin:18px 0 10px; }
    h1 { font-size:1.5rem; margin:0 0 8px; }
    .meta { color:#667085; font-size:.85rem; margin-bottom:14px; }
    .meta span { margin-right:14px; }
    .desc { line-height:1.7; color:#344054; white-space:pre-line; }
    .nav { display:flex; gap:10px; margin-top:28px; }
    .nav a { flex:1; text-align:center; padding:11px; border:1px solid #d0d5dd; border-radius:10px; text-decoration:none; color:#344054; font-size:.85rem; font-weight:600; background:#fff; }
    .nav a:hover { border-color:#ffcc00; }
    .nav a.off { opacity:.35; pointer-events:none; }
</style>
</head>
<body>
<div class="wrap">
    <img class="hero-img" src="<?= $esc($img($item)) ?>" alt="<?= $esc($item['judul']) ?>">
    <span class="badge-cat"><?= $esc($item['kategori']) ?></span>
    <h1><?= $esc($item['judul']) ?></h1>
    <div class="meta">
        <?php if (!empty($item['klien'])): ?><span>Klien: <?= $esc($item['klien']) ?></span><?php endif; ?>
        <span>Tanggal: <?= $esc($tanggal) ?></span>
    </div>
    <div class="desc"><?= $esc($item['deskripsi']) ?></div>
    <div class="nav">
        <a href="<?= $esc($prevUrl ?? 'javascript:void(0)') ?>" class="<?= $prevUrl ? '' : 'off' ?>">&larr; Sebelumnya</a>
        <a href="<?= $esc($nextUrl ?? 'javascript:void(0)') ?>" class="<?= $nextUrl ? '' : 'off' ?>">Berikutnya &rarr;</a>
    </div>
</div>
</body>
</html>
