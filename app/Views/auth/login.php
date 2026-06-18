<section class="login-panel">
    <div class="login-copy">
        <p class="text-uppercase fw-semibold text-primary mb-2">UPDS</p>
        <h1 class="h2 fw-bold mb-3">Gestion de incidentes</h1>
        <p class="text-secondary mb-0">
            Acceso para operadores y coordinadores. Los usuarios no autenticados son redirigidos a esta pantalla.
        </p>
    </div>

    <form class="login-card" method="post" action="index.php?route=login" autocomplete="on">
        <?= csrf_field() ?>
        <h2 class="h5 fw-semibold mb-4">Iniciar sesion</h2>

        <div class="mb-3">
            <label class="form-label" for="email">Correo</label>
            <input class="form-control form-control-lg" id="email" name="email" type="email" required autofocus>
        </div>

        <div class="mb-4">
            <label class="form-label" for="password">Contrasena</label>
            <input class="form-control form-control-lg" id="password" name="password" type="password" required>
        </div>

        <button class="btn btn-primary btn-lg w-100" type="submit">Entrar</button>
    </form>
</section>
