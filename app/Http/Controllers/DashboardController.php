<?php

namespace App\Http\Controllers;

use App\Core\Controller;

class DashboardController extends Controller
{
    public function index(): void
    {
        $this->view('dashboard/index', [
            'title' => 'Dashboard',
            'active' => '',
        ]);
    }
}
