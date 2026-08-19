<?php

namespace App\Core;

class Router
{
    private array $routes = [];

    public function get(string $uri, array $action, array $middleware = []): self
    {
        return $this->add('GET', $uri, $action, $middleware);
    }

    public function post(string $uri, array $action, array $middleware = []): self
    {
        return $this->add('POST', $uri, $action, $middleware);
    }

    private function add(string $method, string $uri, array $action, array $middleware): self
    {
        $this->routes[$method][$this->normalize($uri)] = [
            'action' => $action,
            'middleware' => $middleware,
        ];

        return $this;
    }

    public function dispatch(string $method, string $requestUri): void
    {
        $uri = $this->currentPath($requestUri);
        $route = $this->routes[$method][$uri] ?? null;

        if (!$route) {
            http_response_code(404);
            require VIEW_PATH . '/errors/404.php';
            return;
        }

        $this->runMiddleware($route['middleware']);

        [$controller, $methodName] = $route['action'];
        (new $controller())->$methodName();
    }

    private function runMiddleware(array $middleware): void
    {
        foreach ($middleware as $item) {
            if ($item === 'auth' && !Auth::check()) {
                flash('error', 'Faca login para acessar o painel.');
                redirect('login');
            }

            if ($item === 'guest' && Auth::check()) {
                redirect('painel');
            }

            if (str_starts_with($item, 'role:')) {
                $allowed = explode(',', substr($item, 5));

                if (!in_array(Auth::role(), $allowed, true)) {
                    http_response_code(403);
                    require VIEW_PATH . '/errors/403.php';
                    exit;
                }
            }
        }
    }

    private function currentPath(string $requestUri): string
    {
        $path = parse_url($requestUri, PHP_URL_PATH) ?: '/';
        $base = rtrim(str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'])), '/');

        if ($base && $base !== '/' && str_starts_with($path, $base)) {
            $path = substr($path, strlen($base));
        }

        return $this->normalize($path);
    }

    private function normalize(string $uri): string
    {
        $uri = '/' . trim($uri, '/');

        return $uri === '/' ? '/' : rtrim($uri, '/');
    }
}
