<?php

declare(strict_types=1);

class App
{
    public function run(): void
    {
        $uri = rawurldecode((string) parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH));
        $baseUrl = $GLOBALS['baseUrl'] ?? '';

        if ($baseUrl !== '' && str_starts_with($uri, $baseUrl)) {
            $uri = substr($uri, strlen($baseUrl));
        }
        $uri = '/' . trim($uri, '/');
        if ($uri !== '/') {
            $uri = rtrim($uri, '/');
        }

        $method = strtoupper($_SERVER['REQUEST_METHOD'] ?? 'GET');

        $routes = [
            'GET' => [
                '#^/$#' => ['Home', 'index'],
                '#^/students$#' => ['Students', 'index'],
                '#^/students/create$#' => ['Students', 'create'],
                '#^/students/show/([1-9][0-9]*)$#' => ['Students', 'show'],
                '#^/students/update/([1-9][0-9]*)$#' => ['Students', 'update'],
            ],
            'POST' => [
                '#^/students/create$#' => ['Students', 'store'],
                '#^/students/update/([1-9][0-9]*)$#' => ['Students', 'storeUpdate'],
                '#^/students/delete/([1-9][0-9]*)$#' => ['Students', 'delete'],
            ],
        ];

        foreach ($routes[$method] ?? [] as $pattern => $target) {
            if (preg_match($pattern, $uri, $matches)) {
                [$controllerName, $action] = $target;
                $controllerClass = $controllerName;
                if (!class_exists($controllerClass)) {
                    $this->notFound();
                }
                $controller = new $controllerClass();
                array_shift($matches);
                if (method_exists($controller, $action)) {
                    call_user_func_array([$controller, $action], $matches);
                    return;
                }
                $this->notFound();
            }
        }

        $this->notFound();
    }

    private function notFound(): void
    {
        http_response_code(404);
        $baseUrl = $GLOBALS['baseUrl'] ?? '';
        require dirname(__DIR__) . '/views/layouts/header.php';
        echo '<main class="main-content"><div class="container-fluid"><div class="card border-0 shadow-sm"><div class="card-body p-5 text-center"><h1 class="display-6">404</h1><p class="text-muted">The requested page could not be found.</p><a class="btn btn-primary" href="' . htmlspecialchars($baseUrl . '/', ENT_QUOTES, 'UTF-8') . '">Back to dashboard</a></div></div></div></main>';
        require dirname(__DIR__) . '/views/layouts/footer.php';
        exit;
    }
}
