<?php

namespace App\Core;

class Router {
    protected array $routes = [];

    public function add(string $method, string $uri, string $controller, array $roles = []): void {
        $this->routes[] = [
            'method' => $method,
            'uri' => $uri,
            'controller' => $controller,
            'roles' => $roles
        ];
    }

    public function dispatch(string $method, string $uri): void {
        foreach ($this->routes as $route) {
            if ($route['method'] === $method && $route['uri'] === $uri) {
                // Security Check
                if (!empty($route['roles'])) {
                    if (session_status() === PHP_SESSION_NONE) session_start();
                    if (!isset($_SESSION['user']) || !in_array($_SESSION['user']['role'], $route['roles'])) {
                        header('Location: /login');
                        exit;
                    }
                }

                $parts = explode('@', $route['controller']);
                $controllerName = "App\\Controllers\\" . $parts[0];
                $methodName = $parts[1];

                $controller = new $controllerName();
                $controller->$methodName();
                return;
            }
        }

        // Simple 404
        http_response_code(404);
        echo "404 - Page NOT Found";
    }
}
