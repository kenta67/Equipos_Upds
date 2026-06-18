<?php

declare(strict_types=1);

use App\Core\Env;

define('BASE_PATH', dirname(__DIR__));
define('APP_PATH', BASE_PATH . DIRECTORY_SEPARATOR . 'app');

spl_autoload_register(function (string $class): void {
    $prefix = 'App\\';
    $baseDir = APP_PATH . DIRECTORY_SEPARATOR;

    if (strncmp($prefix, $class, strlen($prefix)) !== 0) {
        return;
    }

    $relativeClass = substr($class, strlen($prefix));
    $file = $baseDir . str_replace('\\', DIRECTORY_SEPARATOR, $relativeClass) . '.php';

    if (is_file($file)) {
        require $file;
    }
});

require APP_PATH . DIRECTORY_SEPARATOR . 'helpers.php';

Env::load(BASE_PATH . DIRECTORY_SEPARATOR . '.env');

// Configurar directorio seguro para sesiones
$sessionPath = BASE_PATH . DIRECTORY_SEPARATOR . 'storage' . DIRECTORY_SEPARATOR . 'sessions';
if (!is_dir($sessionPath)) {
    mkdir($sessionPath, 0755, true);
}
// Normalizar la ruta para Windows y asegurar que exista
$resolved = realpath($sessionPath);
$savePath = $resolved !== false ? $resolved : $sessionPath;
$savePath = str_replace('\\', '/', $savePath);
ini_set('session.save_path', $savePath);

// Parámetros de cookie de sesión para entorno local
ini_set('session.cookie_lifetime', '0');
ini_set('session.cookie_path', '/');
ini_set('session.cookie_domain', parse_url(env_value('APP_URL', 'http://localhost'), PHP_URL_HOST) ?: '');
ini_set('session.cookie_secure', '0');
ini_set('session.cookie_httponly', '1');
// 'session.cookie_samesite' está disponible en PHP >= 7.3
if (PHP_VERSION_ID >= 70300) {
    ini_set('session.cookie_samesite', 'Lax');
}

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
