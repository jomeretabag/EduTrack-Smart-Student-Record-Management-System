<?php

declare(strict_types=1);

class Controller
{
    protected function model(string $name): object
    {
        if (!class_exists($name)) {
            throw new RuntimeException('Model not found: ' . $name);
        }

        return new $name();
    }

    protected function view(string $view, array $data = []): void
    {
        extract($data, EXTR_SKIP);
        require dirname(__DIR__) . '/views/layouts/header.php';
        require dirname(__DIR__) . '/views/' . $view . '.php';
        require dirname(__DIR__) . '/views/layouts/footer.php';
    }

    protected function redirect(string $path): void
    {
        $baseUrl = $GLOBALS['baseUrl'] ?? '';
        header('Location: ' . $baseUrl . $path);
        exit;
    }

    protected function csrfToken(): string
    {
        if (empty($_SESSION['csrf_token'])) {
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        }
        return $_SESSION['csrf_token'];
    }

    protected function verifyCsrf(): bool
    {
        $token = $_POST['csrf_token'] ?? '';
        return is_string($token)
            && isset($_SESSION['csrf_token'])
            && hash_equals($_SESSION['csrf_token'], $token);
    }

    protected function flash(string $message, string $type = 'success'): void
    {
        $_SESSION['flash'] = ['message' => $message, 'type' => $type];
    }

    protected function escape(mixed $value): string
    {
        return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
    }

    protected function isValidId(mixed $id): bool
    {
        return is_string($id) && preg_match('/^[1-9][0-9]*$/', $id) === 1;
    }
}
