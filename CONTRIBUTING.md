# Kontribusi ke SIM HRM

Terima kasih sudah berminat berkontribusi. Dokumen ini menjelaskan alur kerja, standar kode, dan cara verifikasi sebelum perubahan diterima.

## Sebelum Mulai

1. Fork repository dan buat branch dari `main`:
   ```bash
   git checkout -b feat/nama-fitur   # atau fix/nama-perbaikan
   ```
2. Baca [AGENTS.md](AGENTS.md) — berisi stack, struktur proyek, dan aturan penting yang wajib dipatuhi agent & kontributor.
3. Baca [docs/ARSITEKTUR.md](docs/ARSITEKTUR.md) untuk memahami alur request & pola MVC.

## Standar Kode

- **PHP 8.6** dengan `declare(strict_types=1);` di setiap file baru.
- **MVC gaya Laravel**: route di `routes/web.php` → `Controller` (`app/Http/Controllers/`) → `Model` (`app/Models/`, PDO) → `View` (`resources/views/`). Jangan taruh query SQL di controller/view — letakkan di model.
- **PDO prepared statements** untuk semua query — dilarang interpolasi input ke SQL.
- **Escape output** dengan `e()` untuk semua data dari DB/user.
- **CSRF**: setiap `<form method="post">` wajib `csrf_field()`; verifikasi server-side dengan `csrf_verify()`.
- **Otorisasi**: rute internal wajib middleware `auth` (+ `role:` sesuai kebutuhan) — bukan sekadar menyembunyikan menu.
- Komentar & UI dalam **Bahasa Indonesia**; pertahankan gaya penamaan yang ada.
- Tanpa dependency eksternal baru tanpa diskusi — proyek sengaja tanpa Composer dependency.

## Menjalankan & Verifikasi

```bash
# Test suite penuh (wajib hijau sebelum PR)
C:\laragon\bin\php\php-8.6-nts-Win32-vs18-x64\php.exe tests/run.php http://localhost/hrm

# Smoke test tanpa DB
php tests/smoke.php

# Lint file yang diubah
php -l <file.php>
```

Kredensial test via env `TEST_ADMIN_USER/PASS`, `TEST_KARYAWAN_USER/PASS`, `TEST_CEO_USER/PASS` (lihat README).

Audit UI live opsional via Chrome DevTools MCP (`.devin/mcp_config.json`) — checklist di `.devin/skills/fullstack-audit/SKILL.md`.

## Pull Request

- Isi [template PR](.github/PULL_REQUEST_TEMPLATE.md) — jelaskan **mengapa**, bukan hanya *apa*.
- Sertakan tangkapan layar untuk perubahan UI.
- Pastikan `tests/run.php` PASS penuh (saat ini baseline 487 PASS / 0 FAIL).
- Satu PR untuk satu fokus perubahan.
- Perubahan skema database **wajib** menambah file di `docs/migrations/` DAN append ke `docs/sim_hrm.sql`.
- Jangan commit kredensial, `.env`, atau file backup.

## Pelaporan Masalah

Buka issue dengan template yang tersedia. Untuk celah keamanan, **jangan** buat issue publik — lihat [SECURITY.md](SECURITY.md).
