<?php
declare(strict_types=1);

namespace App\Http\Controllers;

use App\Core\Controller;
use App\Core\Database;
use App\Models\Karyawan;
use App\Models\Pelatihan;
use App\Models\PesertaPelatihan;

class PelatihanController extends Controller
{
    protected ?string $layout = 'layouts/dashboard';
    public function index(): void
    {
        $jabatan = (string) ($_SESSION['jabatan'] ?? 'karyawan');

        // Role karyawan: hanya riwayat pelatihan yang diikuti sendiri, filter tahun.
        if ($jabatan === 'karyawan') {
            $myId = $this->myIdKaryawan();
            $tahunSekarang = (int) date('Y');
            $tahunAwal = $tahunSekarang;
            $tahunAkhir = $tahunSekarang;
            if ($myId) {
                [$tahunAwal, $tahunAkhir] = PesertaPelatihan::tahunRentangKaryawan($myId);
            }
            $tahunOptions = [];
            for ($t = $tahunAkhir; $t >= $tahunAwal; $t--) {
                $tahunOptions[] = $t;
            }
            $req = (int) ($_GET['tahun'] ?? $tahunAkhir);
            $tahunTerpilih = null; // null = semua tahun
            if ($req !== 0 && $req >= $tahunAwal && $req <= $tahunAkhir) {
                $tahunTerpilih = $req;
            } elseif ($req !== 0) {
                $tahunTerpilih = $tahunAkhir;
            }
            $riwayat = $myId ? PesertaPelatihan::riwayatKaryawan($myId, $tahunTerpilih) : [];

            $this->view('pelatihan/index', [
                'title' => 'Pelatihan',
                'active' => 'pelatihan',
                'jabatan' => $jabatan,
                'modeKaryawan' => true,
                'namaSendiri' => $myId ? (Karyawan::find($myId)['nama'] ?? '') : '',
                'riwayat' => $riwayat,
                'tahunTerpilih' => $tahunTerpilih,
                'tahunOptions' => $tahunOptions,
                'pesan' => $_SESSION['pesan'] ?? '',
            ]);
            unset($_SESSION['pesan']);
            return;
        }

        $this->view('pelatihan/index', [
            'title' => 'Pelatihan',
            'active' => 'pelatihan',
            'pelatihan' => Pelatihan::all(),
            'pesertaMap' => Pelatihan::pesertaPerPelatihan(),
            'jabatan' => $jabatan,
            'modeKaryawan' => false,
            'pesan' => $_SESSION['pesan'] ?? '',
        ]);
        unset($_SESSION['pesan']);
    }

    public function create(): void
    {
        $this->view('pelatihan/create', [
            'title' => 'Tambah Pelatihan',
            'active' => 'pelatihan',
            'pesan' => $_SESSION['pesan'] ?? '',
        ]);
        unset($_SESSION['pesan']);
    }

    public function store(): void
    {
        if (!csrf_verify()) {
            $this->redirect('/pelatihan/tambah');
        }
        Pelatihan::create($this->readForm());
        $_SESSION['pesan'] = 'Data pelatihan berhasil ditambahkan.';
        $this->redirect('/pelatihan');
    }

    public function edit(string $id): void
    {
        $this->view('pelatihan/edit', [
            'title' => 'Edit Pelatihan',
            'active' => 'pelatihan',
            'pelatihan' => Pelatihan::find((int) $id),
            'pesan' => '',
        ]);
    }

    public function update(string $id): void
    {
        if (!csrf_verify()) {
            $this->redirect('/pelatihan/edit/' . $id);
        }
        Pelatihan::update((int) $id, $this->readForm());
        $_SESSION['pesan'] = 'Data pelatihan berhasil diupdate.';
        $this->redirect('/pelatihan');
    }

    public function confirmDelete(string $id): void
    {
        $this->view('pelatihan/delete', [
            'title' => 'Hapus Pelatihan',
            'active' => 'pelatihan',
            'pelatihan' => Pelatihan::find((int) $id),
        ]);
    }

    public function destroy(string $id): void
    {
        if (!csrf_verify()) {
            $this->redirect('/pelatihan');
        }
        Pelatihan::delete((int) $id);
        $_SESSION['pesan'] = 'Pelatihan berhasil dihapus.';
        $this->redirect('/pelatihan');
    }

    public function ikutiForm(string $id): void
    {
        $pelatihan = Pelatihan::find((int) $id);
        if (!$pelatihan) {
            $this->redirect('/pelatihan');
        }
        $this->view('pelatihan/ikuti', [
            'title' => 'Ikuti Pelatihan',
            'active' => 'pelatihan',
            'pelatihan' => $pelatihan,
            'karyawan' => PesertaPelatihan::karyawanBelumTerdaftar((int) $id),
            'pesan' => $_SESSION['pesan'] ?? '',
        ]);
        unset($_SESSION['pesan']);
    }

    public function ikuti(string $id): void
    {
        if (!csrf_verify()) {
            $this->redirect('/pelatihan/ikuti/' . $id);
        }
        $pelatihan = Pelatihan::find((int) $id);
        if (!$pelatihan) {
            $this->redirect('/pelatihan');
        }
        $terpilih = (array) ($_POST['karyawan'] ?? []);
        foreach ($terpilih as $idKaryawan) {
            $karyawan = Karyawan::find((string) $idKaryawan);
            if (!$karyawan) {
                continue;
            }
            PesertaPelatihan::daftar(
                (int) $id,
                (string) $idKaryawan,
                (string) $karyawan['nama'],
                (string) $pelatihan['nama_pelatihan'],
                $pelatihan['biaya']
            );
        }
        $_SESSION['pesan'] = 'Karyawan berhasil mendaftar pelatihan!';
        $this->redirect('/pelatihan');
    }

    public function penilaianForm(): void
    {
        $this->view('pelatihan/penilaian', [
            'title' => 'Penilaian Pelatihan',
            'active' => 'pelatihan',
            'peserta' => PesertaPelatihan::allWithNames(),
        ]);
    }

    /** GET /pelatihan/penilaian/aksi/{idPeserta} — form nilai */
    public function nilaiForm(string $id): void
    {
        $peserta = PesertaPelatihan::find((int) $id);
        if (!$peserta) {
            $this->redirect('/pelatihan/penilaian');
        }
        $this->view('pelatihan/nilai', [
            'title' => 'Isi Nilai dan Honor Pelatihan',
            'active' => 'pelatihan',
            'peserta' => $peserta,
            'pesan' => $_SESSION['pesan'] ?? '',
        ]);
        unset($_SESSION['pesan']);
    }

    /** POST /pelatihan/penilaian/aksi/{idPeserta} */
    public function nilaiStore(string $id): void
    {
        if (!csrf_verify()) {
            $this->redirect('/pelatihan/penilaian/aksi/' . $id);
        }
        $peserta = PesertaPelatihan::find((int) $id);
        if (!$peserta) {
            $this->redirect('/pelatihan/penilaian');
        }
        PesertaPelatihan::updateNilai((int) $id, (int) ($_POST['nilai'] ?? 0));
        $_SESSION['pesan'] = 'Data nilai dan honor pelatihan berhasil disimpan!';
        $this->redirect('/pelatihan/penilaian');
    }

    public function grafik(): void
    {
        $this->view('pelatihan/grafik', [
            'title' => 'Grafik Pelatihan',
            'active' => 'pelatihan',
            'data' => PesertaPelatihan::grafik(),
        ]);
    }

    /** API: GET /api/pelatihan-list (load_pelatihan.php lama) */
    public function apiList(): void
    {
        $this->json(Database::query('SELECT id_pelatihan, nama_pelatihan FROM pelatihan ORDER BY id_pelatihan')->fetchAll());
    }

    /** API: GET /api/peserta-list?id_pelatihan=... */
    public function apiPeserta(): void
    {
        $id = (int) ($_GET['id_pelatihan'] ?? 0);
        $stmt = Database::query('SELECT * FROM peserta_pelatihan WHERE id_pelatihan = ? ORDER BY id_peserta', [$id]);
        $this->json($stmt->fetchAll());
    }

    private function myIdKaryawan(): ?string
    {
        $username = (string) ($_SESSION['username'] ?? '');
        return $username !== '' ? Karyawan::idByUsername($username) : null;
    }

    private function readForm(): array
    {
        return [
            'nama_pelatihan' => trim((string) ($_POST['nama_pelatihan'] ?? '')),
            'tanggal_mulai' => (string) ($_POST['tanggal_mulai'] ?? ''),
            'tanggal_selesai' => (string) ($_POST['tanggal_selesai'] ?? ''),
            'lokasi' => trim((string) ($_POST['lokasi'] ?? '')),
            'durasi' => (int) ($_POST['durasi'] ?? 0),
            'biaya' => (float) ($_POST['biaya'] ?? 0),
        ];
    }
}
