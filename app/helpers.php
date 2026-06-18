<?php

declare(strict_types=1);

use App\Core\Auth;

function env_value(string $key, mixed $default = null): mixed
{
    $value = $_ENV[$key] ?? getenv($key);

    return $value === false || $value === null || $value === '' ? $default : $value;
}

function app_url(string $path = ''): string
{
    $base = rtrim((string) env_value('APP_URL', 'http://localhost:8000'), '/');
    $path = ltrim($path, '/');

    return $path === '' ? $base : $base . '/' . $path;
}

function redirect(string $route = ''): never
{
    $target = 'index.php' . ($route !== '' ? '?route=' . urlencode($route) : '');
    $url = app_url($target);
    $status = ($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST' ? 303 : 302;

    if (session_status() === PHP_SESSION_ACTIVE) {
        session_write_close();
    }

    header('Location: ' . $url, true, $status);
    exit;
}

function view(string $template, array $data = []): void
{
    extract($data, EXTR_SKIP);

    ob_start();
    require APP_PATH . DIRECTORY_SEPARATOR . 'Views' . DIRECTORY_SEPARATOR . $template . '.php';
    $content = ob_get_clean();

    require APP_PATH . DIRECTORY_SEPARATOR . 'Views' . DIRECTORY_SEPARATOR . 'layouts' . DIRECTORY_SEPARATOR . 'main.php';
}

function e(?string $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

function csrf_token(): string
{
    if (empty($_SESSION['_csrf'])) {
        $_SESSION['_csrf'] = bin2hex(random_bytes(32));
    }

    return $_SESSION['_csrf'];
}

function csrf_field(): string
{
    return '<input type="hidden" name="_csrf" value="' . e(csrf_token()) . '">';
}

function verify_csrf(): void
{
    $token = $_POST['_csrf'] ?? '';

    if (!is_string($token) || !hash_equals($_SESSION['_csrf'] ?? '', $token)) {
        http_response_code(419);
        exit('Sesion expirada. Vuelve a intentarlo.');
    }
}

function flash(?string $key = null, ?string $message = null): mixed
{
    if ($key !== null && $message !== null) {
        $_SESSION['_flash'][$key] = $message;
        return null;
    }

    if ($key !== null) {
        $value = $_SESSION['_flash'][$key] ?? null;
        unset($_SESSION['_flash'][$key]);
        return $value;
    }

    return $_SESSION['_flash'] ?? [];
}

function is_coordinator(): bool
{
    return Auth::hasRole('Coordinador');
}

function is_operator(): bool
{
    return Auth::hasRole('Operador');
}
