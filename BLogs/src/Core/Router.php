<?php
declare(strict_types=1);

namespace App\Core;

use App\Core\Response;

class Router
{
    private array $routes = [];

    public function get(string $path, callable $handler): void { $this->add('GET', $path, $handler); }
    public function post(string $path, callable $handler): void { $this->add('POST', $path, $handler); }
    public function put(string $path, callable $handler): void { $this->add('PUT', $path, $handler); }

    private function add(string $method, string $path, callable $handler): void
    {
        $pattern = preg_replace('#\{([\w]+)\}#', '(?P<$1>[^/]+)', $path);
        $pattern = '#^' . $pattern . '$#';

        $this->routes[] = [
            'method' => strtoupper($method),
            'pattern' => $pattern,
            'handler' => $handler
        ];
    }

    public function dispatch(string $method, string $uri): void
    {
        $method = strtoupper($method);

        // normalize path: remove trailing slash (except "/")
        if ($uri !== '/' && str_ends_with($uri, '/')) {
            $uri = rtrim($uri, '/');
        }

        foreach ($this->routes as $route) {
            if ($route['method'] !== $method) continue;

            if (preg_match($route['pattern'], $uri, $matches)) {
                $params = array_filter($matches, fn($k) => !is_int($k), ARRAY_FILTER_USE_KEY);

                // If handler expects params, pass them; otherwise call without args
                $ref = new \ReflectionFunction(\Closure::fromCallable($route['handler']));
                if ($ref->getNumberOfParameters() > 0) {
                    call_user_func($route['handler'], $params);
                } else {
                    call_user_func($route['handler']);
                }
                return;
            }
        }

        Response::json([
            'message' => 'Route not found',
            'method' => $method,
            'uri' => $uri
        ], 404);
    }
}
