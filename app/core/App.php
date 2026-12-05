<?php
declare(strict_types=1);

final class App
{
    public function run(): void
    {
        try {
            $route = $this->route();
            $method = strtoupper($_SERVER['REQUEST_METHOD'] ?? 'GET');

            if ($route === '/') {
                if ($method !== 'GET') {
                    $this->methodNotAllowed();
                    return;
                }
                (new Home())->index();
                return;
            }

            if ($route === '/students') {
                if ($method !== 'GET') {
                    $this->methodNotAllowed();
                    return;
                }
                (new Students())->index();
                return;
            }

            if ($route === '/students/create') {
                if (!in_array($method, ['GET', 'POST'], true)) {
                    $this->methodNotAllowed();
                    return;
                }
                (new Students())->create();
                return;
            }

            if (preg_match('#^/students/update/([1-9][0-9]*)$#', $route, $matches) === 1) {
                if (!in_array($method, ['GET', 'POST'], true)) {
                    $this->methodNotAllowed();
                    return;
                }
                (new Students())->update($matches[1]);
                return;
            }

            if (preg_match('#^/students/delete/([1-9][0-9]*)$#', $route, $matches) === 1) {
                if ($method !== 'POST') {
                    $this->methodNotAllowed();
                    return;
                }
                (new Students())->delete($matches[1]);
                return;
            }

            http_response_code(404);
            (new ControllerError())->notFound();
        } catch (Throwable $exception) {
            error_log('Student Records request failed: ' . $exception->getMessage());
            http_response_code(500);
            require Config::appRoot() . '/app/views/error.php';
        }
    }

    private function route(): string
    {
        $path = isset($_GET['url']) && is_string($_GET['url'])
            ? $_GET['url']
            : (string) (parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/');
        $baseUrl = Config::baseUrl();

        if ($baseUrl !== '' && str_starts_with($path, $baseUrl)) {
            $path = substr($path, strlen($baseUrl));
        }

        $path = '/' . trim(rawurldecode($path), '/');
        return $path === '/' ? '/' : rtrim($path, '/');
    }

    private function methodNotAllowed(): void
    {
        header('Allow: GET, POST');
        http_response_code(405);
        require Config::appRoot() . '/app/views/error.php';
    }
}
