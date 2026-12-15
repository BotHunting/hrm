## Ringkasan

<!-- Apa & mengapa perubahan ini dibuat. Sertakan tangkapan layar untuk perubahan UI. -->

## Jenis Perubahan

- [ ] Fitur baru
- [ ] Perbaikan bug
- [ ] Refactor / perapian kode
- [ ] Dokumentasi
- [ ] Perubahan skema database (wajib sertakan file migrasi di `docs/migrations/`)

## Checklist

- [ ] `php tests/run.php http://localhost/hrm` → **PASS penuh, 0 FAIL**
- [ ] `php -l` bersih untuk file PHP yang diubah (tanpa Deprecated/Warning/Notice)
- [ ] Query SQL pakai PDO prepared statements; output view pakai `e()`
- [ ] Form POST baru memakai `csrf_field()` + `csrf_verify()`
- [ ] Rute internal baru punya middleware `auth`/`role:` yang tepat
- [ ] UI baru: label `for`↔`id`, breadcrumb, responsive, Bahasa Indonesia
- [ ] Tidak ada kredensial/secret yang di-commit
- [ ] `README.md` / `CHANGELOG.md` diperbarui bila relevan
