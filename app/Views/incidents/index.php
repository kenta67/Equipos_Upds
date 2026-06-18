<div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mb-4">
    <div>
        <h1 class="h3 fw-bold mb-1">Incidentes</h1>
        <p class="text-secondary mb-0">
            <?= is_coordinator() ? 'Consulta, cambia estados y asigna responsables.' : 'Registra y consulta tus reportes.' ?>
        </p>
    </div>
    <?php if (is_operator()): ?>
        <a class="btn btn-primary" href="index.php?route=incidentes/crear">Nuevo incidente</a>
    <?php endif; ?>
</div>

<section class="content-panel mb-3">
    <form class="row g-2 align-items-end" method="get" action="index.php">
        <input type="hidden" name="route" value="incidentes">
        <div class="col-12 col-md-4">
            <label class="form-label" for="estado_id">Filtrar por estado</label>
            <select class="form-select" id="estado_id" name="estado_id">
                <option value="">Todos</option>
                <?php foreach ($statuses as $status): ?>
                    <option value="<?= (int) $status['id'] ?>" <?= (string) $selectedStatus === (string) $status['id'] ? 'selected' : '' ?>>
                        <?= e($status['nombre']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="col-12 col-md-auto">
            <button class="btn btn-outline-primary" type="submit">Consultar</button>
            <a class="btn btn-outline-secondary" href="index.php?route=incidentes">Limpiar</a>
        </div>
    </form>
</section>

<section class="content-panel">
    <?php if (empty($incidents)): ?>
        <p class="text-secondary mb-0">No se encontraron incidentes.</p>
    <?php else: ?>
        <div class="table-responsive">
            <table class="table table-hover align-middle incident-table">
                <thead>
                    <tr>
                        <th>Titulo</th>
                        <th>Descripcion</th>
                        <th>Tipo</th>
                        <th>Fecha</th>
                        <th>Estado</th>
                        <th>Reportador</th>
                        <th>Asignado</th>
                        <?php if (is_coordinator()): ?>
                            <th>Gestion</th>
                        <?php endif; ?>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($incidents as $incident): ?>
                        <tr>
                            <td class="fw-semibold"><?= e($incident['titulo']) ?></td>
                            <td class="text-secondary description-cell"><?= e($incident['descripcion']) ?></td>
                            <td><?= e($incident['tipo_incidente']) ?></td>
                            <td><?= e(date('d/m/Y H:i', strtotime((string) $incident['fecha_hora']))) ?></td>
                            <td><span class="status-pill"><?= e($incident['estado']) ?></span></td>
                            <td><?= e($incident['reportador']) ?></td>
                            <td><?= e($incident['asignado'] ?? 'Sin asignar') ?></td>
                            <?php if (is_coordinator()): ?>
                                <td class="management-cell">
                                    <form method="post" action="index.php?route=incidentes/actualizar" class="management-form">
                                        <?= csrf_field() ?>
                                        <input type="hidden" name="id" value="<?= (int) $incident['id'] ?>">
                                        <select class="form-select form-select-sm" name="estado_id" aria-label="Estado">
                                            <?php foreach ($statuses as $status): ?>
                                                <option value="<?= (int) $status['id'] ?>" <?= (int) $incident['estado_id'] === (int) $status['id'] ? 'selected' : '' ?>>
                                                    <?= e($status['nombre']) ?>
                                                </option>
                                            <?php endforeach; ?>
                                        </select>
                                        <select class="form-select form-select-sm" name="usuario_asignado_id" aria-label="Responsable">
                                            <option value="">Sin asignar</option>
                                            <?php foreach ($assignableUsers as $user): ?>
                                                <option value="<?= (int) $user['id'] ?>" <?= (int) ($incident['usuario_asignado_id'] ?? 0) === (int) $user['id'] ? 'selected' : '' ?>>
                                                    <?= e($user['nombre'] . ' - ' . $user['rol']) ?>
                                                </option>
                                            <?php endforeach; ?>
                                        </select>
                                        <button class="btn btn-primary btn-sm" type="submit">Actualizar</button>
                                    </form>
                                </td>
                            <?php endif; ?>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</section>
