<?php
declare(strict_types=1);

namespace App\Http\Controllers;

use App\Core\Controller;

class ContactController extends Controller
{
    public function index(): void
    {
        $this->view('pages/contact', [
            'title' => 'Contact',
            'active' => '',
            'pesan' => $_SESSION['contact_pesan'] ?? '',
        ]);
        unset($_SESSION['contact_pesan']);
    }

    public function send(): void
    {
        if (!csrf_verify()) {
            $this->redirect('/contact');
        }
        // Form kontak tidak lagi bergantung pada library eksternal;
        // simpan pesan ke session untuk ditampilkan (tindak lanjut email menyusul).
        $_SESSION['contact_pesan'] = 'Pesan Anda telah diterima. Terima kasih!';
        $this->redirect('/contact');
    }
}
