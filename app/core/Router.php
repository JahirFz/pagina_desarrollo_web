<?php

class Router
{
    private $routes = [];

    public function get(string $path, callable $handler): void
    {
        $this->routes['GET'][$this->normalizePath($path)] = $handler;
    }

    public function dispatch(string $method, string $path): void
    {
        $method = strtoupper($method);
        $path = $this->normalizePath($path);

        if (!isset($this->routes[$method][$path])) {
            http_response_code(404);
            echo 'Página no encontrada';
            return;
        }

        call_user_func($this->routes[$method][$path]);
    }

    private function normalizePath(string $path): string
    {
        return '/' . trim($path, '/');
    }

    public function post(string $path, callable $handler): void
    {
        $this->routes['POST'][$this->normalizePath($path)] = $handler;
    }
}