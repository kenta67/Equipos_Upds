<?php

use App\Core\Auth;

$appName = (string) env_value('APP_NAME', 'Gestion de Incidentes UPDS');
$user = Auth::user();
$success = flash('success');
$error = flash('error');
?>
<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e(($title ?? 'Inicio') . ' - ' . $appName) ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="assets/css/app.css" rel="stylesheet">
</head>
<body>
<?php if (Auth::check()): ?>
    <nav class="navbar navbar-expand-lg bg-white border-bottom sticky-top">
        <div class="container">
            <a class="navbar-brand fw-semibold" href="index.php?route=dashboard"><?= e($appName) ?></a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav" aria-controls="mainNav" aria-expanded="false" aria-label="Menu">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="mainNav">
                <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                    <li class="nav-item">
                        <a class="nav-link" href="index.php?route=dashboard">Panel</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="index.php?route=incidentes">Incidentes</a>
                    </li>
                    <?php if (is_operator()): ?>
                        <li class="nav-item">
                            <a class="nav-link" href="index.php?route=incidentes/crear">Registrar</a>
                        </li>
                    <?php endif; ?>
                </ul>
                <div class="d-flex align-items-center gap-3">
                    <div class="small text-end">
                        <div class="fw-semibold"><?= e($user['nombre'] ?? '') ?></div>
                        <span class="badge text-bg-light border"><?= e($user['rol'] ?? 'Sin rol') ?></span>
                    </div>
                    <a class="btn btn-outline-danger btn-sm" href="index.php?route=logout">Salir</a>
                </div>
            </div>
        </div>
    </nav>
<?php endif; ?>

<main class="<?= Auth::check() ? 'container py-4' : 'auth-shell' ?>">
    <?php if ($success): ?>
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <?= e($success) ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Cerrar"></button>
        </div>
    <?php endif; ?>

    <?php if ($error): ?>
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <?= e($error) ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Cerrar"></button>
        </div>
    <?php endif; ?>

    <?= $content ?>
</main>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="assets/js/app.js"></script>
</body>
</html>
