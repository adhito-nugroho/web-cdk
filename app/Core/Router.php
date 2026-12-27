<?php

declare(strict_types=1);

namespace App\Core;

final class Router
{
    /** @var array<string, array<string, callable|array{0: class-string, 1: string}>> */
    private array $routes = [];

    /** @var callable|array{0: class-string, 1: string}|null */
    private $notFoundHandler = null;

    private string $basePath = '';

    public function __construct(string $baseUrl = '')
    {
        $path = (string) parse_url($baseUrl, PHP_URL_PATH);
        $this->basePath = $path === '' ? '' : rtrim($path, '/');
    }

    public function get(string $path, callable|array $handler): void
    {
        $this->add('GET', $path, $handler);
    }

    public function post(string $path, callable|array $handler): void
    {
        $this->add('POST', $path, $handler);
    }

    public function setNotFoundHandler(callable|array $handler): void
    {
        $this->notFoundHandler = $handler;
    }

    private function add(string $method, string $path, callable|array $handler): void
    {
        $path = '/' . trim($path, '/');
        $this->routes[$method][$path === '/' ? '/' : $path] = $handler;
    }

    public function dispatch(?string $method = null, ?string $uri = null): void
    {
        $method = strtoupper($method ?? ($_SERVER['REQUEST_METHOD'] ?? 'GET'));
        if ($method === 'HEAD') {
            $method = 'GET';
        }

        $path = $this->normalizePath($uri ?? ($_SERVER['REQUEST_URI'] ?? '/'));

        foreach ($this->routes[$method] ?? [] as $pattern => $handler) {
            $params = $this->match($pattern, $path);
            if ($params !== null) {
                $this->invoke($handler, $params);
                return;
            }
        }

        if ($this->notFoundHandler !== null) {
            $this->invoke($this->notFoundHandler);
            return;
        }

        http_response_code(404);
        echo 'Halaman tidak ditemukan.';
    }

    private function invoke(callable|array $handler, array $params = []): void
    {
        if (
            is_array($handler)
            && isset($handler[0], $handler[1])
            && is_string($handler[0])
            && class_exists($handler[0])
        ) {
            $controller = new $handler[0]();
            $controller->{$handler[1]}($params);
            return;
        }

        call_user_func($handler, $params);
    }

    private function normalizePath(string $uri): string
    {
        $path = rawurldecode((string) parse_url($uri, PHP_URL_PATH));

        if ($this->basePath !== '') {
            if ($path === $this->basePath) {
                $path = '/';
            } elseif (str_starts_with($path, $this->basePath . '/')) {
                $path = substr($path, strlen($this->basePath));
            }
        }

        if ($path === '' || $path === false) {
            return '/';
        }

        if ($path !== '/' && str_ends_with($path, '/')) {
            $path = rtrim($path, '/');
        }

        return $path === '' ? '/' : $path;
    }

    /** @return array<string, string>|null */
    private function match(string $pattern, string $path): ?array
    {
        if ($pattern === $path) {
            return [];
        }

        if (!str_contains($pattern, '{')) {
            return null;
        }

        $quoted = preg_quote($pattern, '#');
        $regex = preg_replace(
            '#\\\\\{([A-Za-z_][A-Za-z0-9_]*)\\\\\}#',
            '(?P<$1>[^/]+)',
            $quoted
        );

        if ($regex === null) {
            return null;
        }

        if (preg_match('#^' . $regex . '$#', $path, $matches) !== 1) {
            return null;
        }

        $params = [];
        foreach ($matches as $key => $value) {
            if (is_string($key)) {
                $params[$key] = rawurldecode($value);
            }
        }

        return $params;
    }
}
