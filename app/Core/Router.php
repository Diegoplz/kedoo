<?php

declare(strict_types=1);

namespace App\Core;

class Router
{
    private array $routes = [];

    public function get(string $uri, callable|array $action): void
    {
        $this->routes['GET'][$this->normalize($uri)] = $action;
    }

    public function dispatch(): void
    {
        $method = $_SERVER['REQUEST_METHOD'];
        $uri = $this->normalize(parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH));

        // Eliminamos la carpeta del proyecto (/kedoo/public)
        $base = '/kedoo/public';

        if (str_starts_with($uri, $base)) {
            $uri = substr($uri, strlen($base));
            $uri = $uri === '' ? '/' : $uri;
        }

        if (!isset($this->routes[$method][$uri])) {
            http_response_code(404);
            echo "404 - Página no encontrada";
            return;
        }

        $action = $this->routes[$method][$uri];

        if (is_callable($action)) {
            $action();
            return;
        }

        [$controller, $method] = $action;

        $controller = new $controller();

        $controller->$method();
    }

    private function normalize(string $uri): string
    {
        if ($uri === '') {
            return '/';
        }

        return rtrim($uri, '/') ?: '/';
    }
}