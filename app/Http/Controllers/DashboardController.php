<?php
declare(strict_types=1);

namespace App\Http\Controllers;

use App\Core\Controller;
use App\Core\Database;
use App\Models\Karyawan;

class DashboardController extends Controller
{
    protected ?string $layout = 'layouts/dashboard';

    public function index(): void
    {
        $this->view('dashboard/index', [
            'title' => 'Dashboard',
            'active' => '',
            // Statistik agregat hanya untuk admin/ceo — karyawan tidak perlu
            // mengetahui jumlah seluruh karyawan/pengguna.
            'stats' => (($_SESSION['jabatan'] ?? '') === 'karyawan') ? [] : $this->stats(),
        ]);
    }

    /** Ringkasan angka untuk stat cards — query ringan per tabel. */
    private function stats(): array
    {
        $count = static function (string $table): int {
            try {
                return (int) Database::query("SELECT COUNT(*) FROM `{$table}`")->fetchColumn();
            } catch (\Throwable) {
                return 0;
            }
        };

        return [
            'karyawan'   => count(Karyawan::all()),
            'absen_hari' => $this->absenHariIni(),
            'pelatihan'  => $count('pelatihan'),
            'pengguna'   => $count('pengguna'),
        ];
    }

    private function absenHariIni(): int
    {
        try {
            return (int) Database::query(
                'SELECT COUNT(*) FROM absensi WHERE tanggal = CURDATE()'
            )->fetchColumn();
        } catch (\Throwable) {
            return 0;
        }
    }
}
