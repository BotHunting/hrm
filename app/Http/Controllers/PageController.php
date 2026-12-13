<?php
declare(strict_types=1);

namespace App\Http\Controllers;

use App\Core\Controller;

class PageController extends Controller
{
    public function blog(): void
    {
        $this->view('pages/blog', ['title' => 'Blog', 'active' => '']);
    }

    public function blogSingle(): void
    {
        $this->view('pages/blog-single', ['title' => 'Blog', 'active' => '']);
    }

    public function portfolio(): void
    {
        $this->view('pages/portfolio', ['title' => 'Galery', 'active' => '']);
    }

    public function portfolioDetails(): void
    {
        $this->view('pages/portfolio-details', ['title' => 'Detail Portofolio', 'active' => '']);
    }

    public function testimonials(): void
    {
        $this->view('pages/testimonials', ['title' => 'Testimonials', 'active' => '']);
    }
}
