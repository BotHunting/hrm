<?php
declare(strict_types=1);

namespace App\Core;

class Router
{
    /** @var array<int, array{method:string, pattern:string, regex:string, params:array, handler:array, middleware:array}> */
    private array $routes = [];

    public function get(string $path, array $handler, array $middleware = []): void
    {
        $this->add('GET', $path, $handler, $middleware);
    }

    public function post(string $path, array $handler, array $middleware = []): void
    {
        $this->add('POST', $path, $handler, $middleware);
    }

    private function add(string $method, string $path, array $handler, array $middleware): void
    {
        $params = [];
        $regex = preg_replace_callback('/\{(\w+)\}/', function ($m) use (&$params) {
            $params[] = $m[1];
            return '([^/]+)';
        }, $path);
        $this->routes[] = [
            'method'     => $method,
            'pattern'    => $path,
            'regex'      => '#^' . $regex . '$#',
            'params'     => $params,
            'handler'    => $handler,
            'middleware' => $middleware,
        ];
    }

    public function dispatch(string $method, string $uri): void
    {
        $path = '/' . trim(parse_url($uri, PHP_URL_PATH) ?: '/', '/');
        $base = rtrim($GLOBALS['base_path'] ?? '', '/');
        if ($base !== '' && (str_starts_with($path, $base . '/') || $path === $base)) {
            $path = '/' . trim(substr($path, strlen($base)), '/');
        }
        // URL yang masih mengandung segmen /public (mis. akses langsung /hrm/public/login)
        if (str_starts_with($path, '/public/') || $path === '/public') {
            $path = '/' . trim(substr($path, strlen('/public')), '/');
        }
        $path = $path === '' ? '/' : $path;

        foreach ($this->routes as $route) {
            if ($route['method'] !== $method) {
                continue;
            }
            if (!preg_match($route['regex'], $path, $matches)) {
                continue;
            }
            array_shift($matches);
            $args = array_combine($route['params'], $matches) ?: [];

            if (!$this->runMiddleware($route['middleware'])) {
                return; // middleware sudah handle response (redirect/json)
            }

            [$class, $action] = $route['handler'];
            $controller = new $class();
            call_user_func_array([$controller, $action], $args);
            return;
        }

        // Path cocok dengan method lain -> 405 Method Not Allowed
        foreach ($this->routes as $route) {
            if ($route['method'] === $method) {
                continue;
            }
            if (preg_match($route['regex'], $path)) {
                \render_error(405);
            }
        }

        \render_error(404);
    }

    private function runMiddleware(array $middleware): bool
    {
        foreach ($middleware as $mw) {
            if ($mw === 'auth') {
                if (!\App\Http\Middleware\AuthMiddleware::check()) {
                    return false;
                }
            } elseif (str_starts_with($mw, 'role:')) {
                $roles = explode(',', substr($mw, 5));
                if (!\App\Http\Middleware\RoleMiddleware::check($roles)) {
                    return false;
                }
            }
        }
        return true;
    }
}
