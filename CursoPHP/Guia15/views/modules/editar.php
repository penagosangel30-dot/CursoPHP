<?php

declare(strict_types=1);

use App\Controllers\UsuarioController;
use App\Middleware\SessionGuard;
use function Views\e;

SessionGuard::proteger();

// Fase 1 (GET - precarga): validación estricta del id recibido por la URL
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
$id = is_int($id) ? $id : 0;

$usuario = UsuarioController::obtenerUsuarioPorId($id);

if (!$usuario) {
    echo '
    <section>
        <div class="alerta alerta-error">
            Usuario no encontrado.
        </div>
        <a href="index.php?action=usuarios">Volver al listado de usuarios</a>
    </section>';

    return;
}

?>

<div>
    <h2>Actualizar Usuario</h2>
    <form method="POST">
        <input type="hidden" name="id" value="<?= e((string)$usuario['id']) ?>">
        <div>
            <label for="usuario">Nombre de Usuario</label>
            <input type="text" id="usuario" name="usuario" value="<?= e($usuario['usuario']) ?>" maxlength="50" required>
        </div>

        <div>
            <label for="email">Correo Electrónico</label>
            <input type="email" id="email" name="email" value="<?= e($usuario['email']) ?>" maxlength="100" required>
        </div>

        <button type="submit">
            Actualizar Usuario
        </button>

        <a href="index.php?action=usuarios" class="btn btn-secundario">
            Cancelar
        </a>

    </form>

    <?php

    // Fase 2 (POST - guardado)
    UsuarioController::actualizarUsuario();

    ?>

</div>
