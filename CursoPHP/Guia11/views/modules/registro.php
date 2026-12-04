<section>

    <h2>Registro de Usuarios</h2>

    <form method="post">

        <div>
            <label for="usuario">Usuario</label>
            <input type="text" id="usuario" name="usuario" maxlength="50" required>
        </div>

        <div>
            <label for="email">Correo electrónico</label>
            <input type="email" id="email" name="email" maxlength="100" required>
        </div>

        <div>
            <label for="password">Contraseña</label>
            <input type="password" id="password" name="password" required>
        </div>

        <button
            type="submit" class="btn btn-primary">Registrar</button>

    </form>

    <?php

    \App\Controllers\FormularioController::registrarUsuarioController();

    ?>

</section>
