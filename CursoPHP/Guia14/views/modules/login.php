<section>
    <div>
        <h2>Iniciar Sesión</h2>

        <?php if (isset($_GET['error']) && $_GET['error'] === 'invalid_credentials'): ?>
            <div class="alerta alerta-error">Credenciales incorrectas. Verifique su correo y contraseña.</div>
        <?php endif; ?>

        <?php if (isset($_GET['error']) && $_GET['error'] === 'unauthorized'): ?>
            <div class="alerta alerta-error">Acceso denegado. Debe iniciar sesión para acceder al panel.</div>
        <?php endif; ?>

        <?php if (isset($_GET['error']) && $_GET['error'] === 'empty_fields'): ?>
            <div class="alerta alerta-error">Digite un correo electrónico válido y su contraseña.</div>
        <?php endif; ?>

        <?php if (isset($_GET['status']) && $_GET['status'] === 'logged_out'): ?>
            <div class="alerta alerta-exito">Ha cerrado sesión correctamente.</div>
        <?php endif; ?>
    </div>


    <form action="index.php?action=validarLogin" method="POST">
        <div>
            <label for="email">Correo Electrónico:</label>
            <input type="email" id="email" name="email" required placeholder="correo@ejemplo.com">
        </div>

        <div>
            <label for="password">Contraseña:</label>
            <input type="password" id="password" name="password" required placeholder="••••••••">
        </div>

        <button type="submit">Ingresar al Sistema</button>

    </form>

    <p class="texto-ayuda">¿No tiene cuenta? <a href="index.php?action=registro">Regístrese aquí</a></p>
</section>
