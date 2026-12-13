<?php
declare(strict_types=1);

namespace App\Core;

class Controller
{
    /** Layout default untuk controller ini. null = layouts/app (publik). */
    protected ?string $layout = null;

    /**
     * Render view dengan layout opsional.
     * $layout: 'auto' (default) -> pakai $this->layout atau layouts/app;
     *          null -> tanpa layout (cetak/JSON);
     *          string -> layout tertentu.
     */
    protected function view(string $template, array $data = [], ?string $layout = 'auto'): void
    {
        extract($data, EXTR_SKIP);
        $viewFile = dirname(__DIR__, 2) . '/resources/views/' . $template . '.php';
        if (!is_file($viewFile)) {
            throw new \RuntimeException("View tidak ditemukan: {$template}");
        }
        ob_start();
        require $viewFile;
        $content = ob_get_clean();

        $layout = $layout === 'auto' ? ($this->layout ?? 'layouts/app') : $layout;
        if ($layout === null) {
            echo $content;
            return;
        }
        $layoutFile = dirname(__DIR__, 2) . '/resources/views/' . $layout . '.php';
        if (!is_file($layoutFile)) {
            throw new \RuntimeException("Layout tidak ditemukan: {$layout}");
        }
        echo $content === '' ? '' : $this->renderLayout($layoutFile, $content, $data);
    }

    private function renderLayout(string $layoutFile, string $content, array $data): string
    {
        extract($data, EXTR_SKIP);
        ob_start();
        require $layoutFile;
        return (string) ob_get_clean();
    }

    protected function json($data, int $status = 200): void
    {
        http_response_code($status);
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode($data);
        exit;
    }

    protected function redirect(string $path): void
    {
        \redirect($path);
    }

    /** Ambil instance DB PDO. */
    protected function db(): \PDO
    {
        return Database::pdo();
    }
}
