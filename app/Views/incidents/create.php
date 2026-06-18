<div class="d-flex align-items-center justify-content-between gap-3 mb-4">
    <div>
        <h1 class="h3 fw-bold mb-1">Registrar incidente</h1>
        <p class="text-secondary mb-0">El incidente se crea automaticamente en estado pendiente.</p>
    </div>
    <a class="btn btn-outline-secondary" href="index.php?route=incidentes">Volver</a>
</div>

<section class="content-panel">
    <form method="post" action="index.php?route=incidentes/guardar" class="row g-3">
        <?= csrf_field() ?>

        <div class="col-12 col-lg-8">
            <label class="form-label" for="titulo">Titulo</label>
            <input class="form-control" id="titulo" name="titulo" maxlength="100" required>
        </div>

        <div class="col-12 col-lg-4">
            <label class="form-label" for="tipo_incidente">Tipo de incidente</label>
            <select class="form-select" id="tipo_incidente" name="tipo_incidente" required>
                <option value="Sistemas">Sistemas</option>
                <option value="Redes">Redes</option>
                <option value="Hardware">Hardware</option>
                <option value="Software">Software</option>
                <option value="Seguridad">Seguridad</option>
                <option value="Otro">Otro</option>
            </select>
        </div>

        <div class="col-12 col-lg-4">
            <label class="form-label" for="fecha_hora">Fecha y hora</label>
            <input class="form-control" id="fecha_hora" name="fecha_hora" type="datetime-local" value="<?= e(date('Y-m-d\TH:i')) ?>" required>
        </div>

        <div class="col-12">
            <label class="form-label" for="descripcion">Descripcion</label>
            <textarea class="form-control" id="descripcion" name="descripcion" rows="6" required></textarea>
        </div>

        <div class="col-12 d-flex justify-content-end gap-2">
            <a class="btn btn-outline-secondary" href="index.php?route=incidentes">Cancelar</a>
            <button class="btn btn-primary" type="submit">Guardar incidente</button>
        </div>
    </form>
</section>
