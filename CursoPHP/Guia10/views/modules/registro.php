<section class="contenido-modulo">
    <h2>Registro de Usuarios</h2>
    <p>Formulario de registro del módulo base MVC.</p>

    <form class="formulario" method="post" action="index.php?action=registro" novalidate>
        <label for="reg-nombre">Nombre completo</label>
        <input type="text" id="reg-nombre" name="nombre" required>

        <label for="reg-email">Correo electrónico</label>
        <input type="email" id="reg-email" name="email" required>

        <label for="reg-password">Contraseña</label>
        <input type="password" id="reg-password" name="password" minlength="8" required>

        <button type="submit">Registrar</button>
        <p class="mensaje-formulario" aria-live="polite"></p>
    </form>
</section>
