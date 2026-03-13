<?php

namespace App\Core;

abstract class Controller {
    protected function view(string $name, array $data = []): void {
        extract($data);
        $viewPath = __DIR__ . "/../Views/{$name}.php";
        
        if (file_exists($viewPath)) {
            require_once $viewPath;
        } else {
            die("View {$name} not found.");
        }
    }

    protected function json(array $data): void {
        header('Content-Type: application/json');
        echo json_encode($data);
        exit;
    }

    protected function redirect(string $url): void {
        header("Location: {$url}");
        exit;
    }
}
