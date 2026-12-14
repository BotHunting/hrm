<?php
declare(strict_types=1);

namespace App\Http\Controllers;

use App\Core\Controller;
use App\Models\Salary;

class JabatanController extends Controller
{
    protected ?string $layout = 'layouts/dashboard';
    public function salaryIndex(): void
    {
        $this->view('jabatan/index', [
            'title' => 'Besaran Gaji',
            'active' => 'gaji',
            'jabatan' => Salary::all(),
        ]);
    }

    public function create(): void
    {
        $this->view('jabatan/create', [
            'title' => 'Tambah Jabatan',
            'active' => 'gaji',
            'pesan' => '',
        ]);
    }

    public function store(): void
    {
        if (!csrf_verify()) {
            $this->redirect('/jabatan/tambah');
        }
        $jabatan = trim((string) ($_POST['jabatan'] ?? ''));
        $upah = (int) ($_POST['upah'] ?? 0);

        if ($jabatan === '' || $upah <= 0) {
            $this->view('jabatan/create', [
                'title' => 'Tambah Jabatan',
                'active' => 'gaji',
                'pesan' => 'Jabatan dan upah wajib diisi dengan benar.',
            ]);
            return;
        }

        Salary::create($jabatan, $upah);
        $_SESSION['pesan'] = 'Jabatan berhasil ditambahkan.';
        $this->redirect('/besaran-gaji');
    }

    public function edit(string $id): void
    {
        $this->view('jabatan/edit', [
            'title' => 'Edit Jabatan',
            'active' => 'gaji',
            'jabatan' => Salary::find((int) $id),
            'pesan' => '',
        ]);
    }

    public function update(string $id): void
    {
        if (!csrf_verify()) {
            $this->redirect('/jabatan/edit/' . $id);
        }
        $jabatan = trim((string) ($_POST['jabatan'] ?? ''));
        $upah = (int) ($_POST['upah'] ?? 0);

        if ($jabatan === '' || $upah <= 0) {
            $this->redirect('/jabatan/edit/' . $id);
        }

        Salary::update((int) $id, $jabatan, $upah);
        $_SESSION['pesan'] = 'Data jabatan berhasil diperbarui.';
        $this->redirect('/besaran-gaji');
    }

    /** POST /jabatan/hapus/{id} — hapus besaran gaji (khusus CEO). */
    public function destroy(string $id): void
    {
        if (!csrf_verify()) {
            $this->redirect('/besaran-gaji');
        }
        Salary::delete((int) $id);
        $_SESSION['pesan'] = 'Besaran gaji berhasil dihapus.';
        $this->redirect('/besaran-gaji');
    }
}
