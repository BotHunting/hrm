<?php
declare(strict_types=1);

namespace App\Http\Controllers;

use App\Core\Controller;
use App\Models\Blog;

class PageController extends Controller
{
    public function home(): void
    {
        $this->view('pages/home', ['title' => 'Beranda', 'active' => '']);
    }

    public function about(): void
    {
        $this->view('pages/about', ['title' => 'Tentang Perusahaan', 'active' => '']);
    }

    public function blog(): void
    {
        $q = trim((string) ($_GET['q'] ?? ''));
        $kategori = trim((string) ($_GET['kategori'] ?? ''));
        $tag = trim((string) ($_GET['tag'] ?? ''));

        $semua = Blog::searchAndFilter($q !== '' ? $q : null, $kategori !== '' ? $kategori : null, $tag !== '' ? $tag : null);
        $total = count($semua);
        $pages = max(1, (int) ceil($total / Blog::PER_PAGE));
        $page = max(1, min($pages, (int) ($_GET['page'] ?? 1)));
        $posts = array_slice($semua, ($page - 1) * Blog::PER_PAGE, Blog::PER_PAGE);

        $this->view('pages/blog', [
            'title' => 'Blog', 'active' => '',
            'posts' => $posts,
            'kategori' => $kategori,
            'tag' => $tag,
            'q' => $q,
            'page' => $page,
            'pages' => $pages,
            'total' => $total,
            'kategoriList' => Blog::getCategoriesWithCount(),
            'tags' => Blog::getAllTags(),
            'recent' => Blog::getRecentPosts(5),
            'pesan' => $_SESSION['blog_pesan'] ?? '',
        ]);
        unset($_SESSION['blog_pesan']);
    }

    public function blogSingle(string $slug = ''): void
    {
        $artikel = $slug !== '' ? Blog::findBySlugOrId($slug) : null;
        if ($artikel === null) {
            http_response_code(404);
            $this->view('pages/blog', [
                'title' => 'Artikel Tidak Ditemukan', 'active' => '',
                'posts' => [], 'kategori' => '', 'tag' => '', 'q' => '',
                'page' => 1, 'pages' => 1, 'total' => 0,
                'kategoriList' => Blog::getCategoriesWithCount(),
                'tags' => Blog::getAllTags(),
                'recent' => Blog::getRecentPosts(5),
                'pesan' => 'Artikel yang Anda cari tidak ditemukan atau belum dipublikasikan.',
            ]);
            return;
        }
        $this->view('pages/blog-single', [
            'title' => $artikel['judul'], 'active' => '',
            'artikel' => $artikel,
            'kategoriList' => Blog::getCategoriesWithCount(),
            'tags' => Blog::getAllTags(),
            'recent' => Blog::getRecentPosts(6),
        ]);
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
