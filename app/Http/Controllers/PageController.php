<?php
declare(strict_types=1);

namespace App\Http\Controllers;

use App\Core\Controller;
use App\Models\Blog;
use App\Models\Galery;
use App\Models\Testimoni;

class PageController extends Controller
{
    public function home(): void
    {
        $this->view('pages/home', ['title' => 'Beranda', 'active' => '']);
    }

    public function about(): void
    {
        $this->view('pages/about', [
            'title' => 'Tentang Perusahaan', 'active' => '',
            'tim' => \App\Models\TimKami::allPublished(),
        ]);
    }

    public function blog(): void
    {
        $q = trim((string) ($_GET['q'] ?? ''));
        $kategori = trim((string) ($_GET['kategori'] ?? ''));
        $tag = trim((string) ($_GET['tag'] ?? ''));
        $kw = $q !== '' ? $q : null;
        $kat = $kategori !== '' ? $kategori : null;
        $tg = $tag !== '' ? $tag : null;

        $total = Blog::countFiltered($kw, $kat, $tg);
        $pages = max(1, (int) ceil($total / Blog::PER_PAGE));
        $page = max(1, min($pages, (int) ($_GET['page'] ?? 1)));
        $posts = Blog::searchAndFilter($kw, $kat, $tg, Blog::PER_PAGE, ($page - 1) * Blog::PER_PAGE);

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
        $items = Galery::allPublished();

        // Kategori unik + jumlah item per kategori (untuk pill filter)
        $counts = [];
        foreach ($items as $it) {
            $k = (string) $it['kategori'];
            $counts[$k] = ($counts[$k] ?? 0) + 1;
        }
        $kategori = array_keys($counts);
        sort($kategori, SORT_NATURAL | SORT_FLAG_CASE);

        $this->view('pages/portfolio', [
            'title' => 'Galery', 'active' => '',
            'items' => $items,
            'kategori' => $kategori,
            'counts' => $counts,
        ]);
    }

    public function portfolioDetails(string $slug = ''): void
    {
        $items = Galery::allPublished();
        $item = null;
        $index = -1;

        if ($slug !== '') {
            foreach ($items as $i => $it) {
                if ($it['slug'] === $slug || (ctype_digit($slug) && (int) $it['id_galery'] === (int) $slug)) {
                    $item = $it;
                    $index = $i;
                    break;
                }
            }
        } elseif (!empty($items)) {
            $item = $items[0];
            $index = 0;
        }

        if ($item === null) {
            http_response_code(404);
            $this->view('pages/portfolio', [
                'title' => 'Portofolio Tidak Ditemukan', 'active' => '',
                'items' => [], 'kategori' => [], 'counts' => [],
                'pesan' => 'Item portofolio tidak ditemukan.',
            ]);
            return;
        }

        // Navigasi Sebelumnya / Berikutnya mengikuti urutan tampil
        $prev = $items[$index - 1] ?? null;
        $next = $items[$index + 1] ?? null;

        $data = [
            'title' => $item['judul'], 'active' => '',
            'item' => $item,
            'prev' => $prev,
            'next' => $next,
        ];

        // Mode modal/lightbox: render tanpa layout penuh
        $isModal = isset($_GET['modal'])
            || strtolower((string) ($_SERVER['HTTP_X_REQUESTED_WITH'] ?? '')) === 'xmlhttprequest';
        $this->view('pages/portfolio-details' . ($isModal ? '-modal' : ''), $data, $isModal ? null : 'auto');
    }

    public function testimonials(): void
    {
        $this->view('pages/testimonials', [
            'title' => 'Testimonials', 'active' => '',
            'items' => Testimoni::allPublished(),
        ]);
    }
}
