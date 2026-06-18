<?php
$statusCards = [
    'Pendiente' => ['class' => 'text-bg-warning', 'value' => (int) ($stats['Pendiente'] ?? 0)],
    'En proceso' => ['class' => 'text-bg-primary', 'value' => (int) ($stats['En proceso'] ?? 0)],
    'Resuelto' => ['class' => 'text-bg-success', 'value' => (int) ($stats['Resuelto'] ?? 0)],
];
?>

<div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mb-4">
    <div>
        <h1 class="h3 fw-bold mb-1">Panel de seguimiento</h1>
        <p class="text-secondary mb-0">Resumen de incidentes registrados en el sistema.</p>
    </div>
    <?php if (is_operator()): ?>
        <a class="btn btn-primary" href="index.php?route=incidentes/crear">Registrar incidente</a>
    <?php endif; ?>
</div>

<div class="row g-3 mb-4">
    <?php foreach ($statusCards as $label => $card): ?>
        <div class="col-12 col-md-4">
            <div class="metric-card">
                <span class="badge <?= e($card['class']) ?>"><?= e($label) ?></span>
                <strong><?= (int) $card['value'] ?></strong>
            </div>
        </div>
    <?php endforeach; ?>
</div>

<div class="content-panel mb-4">
    <div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mb-3">
        <div>
            <h2 class="h5 fw-semibold mb-1">Gestiona tus incidentes</h2>
            <p class="text-secondary mb-0">Desde aquí ve el historial o registra un nuevo incidente si eres operador.</p>
        </div>
        <div class="d-flex flex-wrap gap-2">
            <a class="btn btn-outline-secondary" href="index.php?route=incidentes">Ver incidentes</a>
            <?php if (is_operator()): ?>
                <a class="btn btn-primary" href="index.php?route=incidentes/crear">Nuevo incidente</a>
            <?php endif; ?>
        </div>
    </div>
</div>

<section class="content-panel">
    <div class="d-flex align-items-center justify-content-between gap-3 mb-3">
        <h2 class="h5 fw-semibold mb-0">Ultimos incidentes</h2>
        <a class="btn btn-outline-secondary btn-sm" href="index.php?route=incidentes">Ver todos</a>
    </div>

    <?php if (empty($recentIncidents)): ?>
        <p class="text-secondary mb-0">Aun no hay incidentes registrados.</p>
    <?php else: ?>
        <div class="table-responsive">
            <table class="table align-middle">
                <thead>
                    <tr>
                        <th>Titulo</th>
                        <th>Tipo</th>
                        <th>Fecha y hora</th>
                        <th>Estado</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($recentIncidents as $incident): ?>
                        <tr>
                            <td class="fw-semibold"><?= e($incident['titulo']) ?></td>
                            <td><?= e($incident['tipo_incidente']) ?></td>
                            <td><?= e(date('d/m/Y H:i', strtotime((string) $incident['fecha_hora']))) ?></td>
                            <td><span class="status-pill"><?= e($incident['estado']) ?></span></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</section>
