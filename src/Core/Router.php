<?php
declare(strict_types=1);
final class Router {
    private array $routes = [];
    public function __construct(string $file) {
        $handle = fopen($file, 'rb');
        if ($handle === false) throw new RuntimeException('Не удалось открыть маршруты.');
        try {
            fgetcsv($handle, 0, ';', '"', '');
            while (($row = fgetcsv($handle, 0, ';', '"', '')) !== false) {
                if (count($row) !== 4) continue;
                [$method, $path, $controller, $action] = $row;
                $this->routes[$method][$path] = [$controller, $action];
            }
        } finally { fclose($handle); }
    }
    public function resolve(string $method, string $uri): array {
        $path = parse_url($uri, PHP_URL_PATH) ?: '/';
        return $this->routes[$method][$path] ?? ['ErrorController', 'notFound'];
    }
}
