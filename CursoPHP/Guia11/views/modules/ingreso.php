<section class="contenido-modulo">
    <h2>Ingreso al Sistema</h2>
    <p>Digite sus credenciales para acceder a la plataforma.</p>

    <form class="formulario" data-demo method="post" action="index.php?action=ingreso" novalidate>
        <label for="ing-email">Correo electrónico</label>
        <input type="email" id="ing-email" name="email" required>

        <label for="ing-password">Contraseña</label>
        <input type="password" id="ing-password" name="password" required>

        <button type="submit">Ingresar</button>
        <p class="mensaje-formulario" aria-live="polite"></p>
    </form>
</section>
