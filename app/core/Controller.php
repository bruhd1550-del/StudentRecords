<?php
declare(strict_types=1);

abstract class Controller
{
    protected function render(string $view, array $data = [], int $statusCode = 200): void
    {
        http_response_code($statusCode);
        $viewFile = Config::appRoot() . '/app/views/' . $view . '.php';

        if (!is_file($viewFile)) {
            throw new RuntimeException('The requested page could not be loaded.');
        }

        extract($data, EXTR_SKIP);
        require Config::appRoot() . '/app/views/index.php';
    }

    protected function redirect(string $path): never
    {
        header('Location: ' . Config::baseUrl() . $path, true, 303);
        exit;
    }

    protected function flash(string $type, string $message): void
    {
        $_SESSION['flash'] = ['type' => $type, 'message' => $message];
    }
}
