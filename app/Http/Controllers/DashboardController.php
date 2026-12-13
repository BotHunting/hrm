<?php
declare(strict_types=1);

namespace App\Http\Controllers;

use App\Core\Controller;

class DashboardController extends Controller
{
    protected ?string $layout = 'layouts/dashboard';
    public function index(): void
    {
        $this->view('dashboard/index', [
            'title' => 'Dashboard',
            'active' => '',
        ]);
    }
}
