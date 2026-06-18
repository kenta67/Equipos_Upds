<?php

declare(strict_types=1);

use App\Controllers\AuthController;
use App\Controllers\DashboardController;
use App\Controllers\IncidentController;
use App\Core\Auth;

require dirname(__DIR__) . DIRECTORY_SEPARATOR . 'app' . DIRECTORY_SEPARATOR . 'bootstrap.php';

$route = trim((string) ($_GET['route'] ?? 'dashboard'), '/');
$method = $_SERVER['REQUEST_METHOD'] ?? 'GET';

$publicRoutes = ['login'];

if (!in_array($route, $publicRoutes, true)) {
    Auth::requireLogin();
}

match ([$method, $route]) {
    ['GET', 'login'] => (new AuthController())->showLogin(),
    ['POST', 'login'] => (new AuthController())->login(),
    ['GET', 'logout'] => (new AuthController())->logout(),
    ['GET', 'dashboard'], ['GET', ''] => (new DashboardController())->index(),
    ['GET', 'incidentes'] => (new IncidentController())->index(),
    ['GET', 'incidentes/crear'] => (new IncidentController())->create(),
    ['POST', 'incidentes/guardar'] => (new IncidentController())->store(),
    ['POST', 'incidentes/actualizar'] => (new IncidentController())->update(),
    default => not_found(),
};

function not_found(): never
{
    http_response_code(404);
    exit('Pagina no encontrada');
}
