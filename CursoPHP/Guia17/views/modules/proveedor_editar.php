<?php

declare(strict_types=1);

use App\Controllers\ProveedorController;
use App\Middleware\SessionGuard;
use function Views\e;

SessionGuard::proteger();

// Validación estricta del id recibido por la URL
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
$id = is_int($id) ? $id : 0;

$proveedor =
    ProveedorController::obtenerProveedorPorIdController($id);

if (!$proveedor) {

    echo '
    <section>
        <div class="alerta alerta-error">
            Proveedor no encontrado.
        </div>
        <a href="index.php?action=proveedor_listado">Volver al listado de proveedores</a>
    </section>';

    return;

}

?>

<div>
    <div>
        <div>
            <div>
                <div>
                    <h2>Actualizar Proveedor</h2>
                </div>
                <div>
                    <form method="POST">
                        <input type="hidden" name="id" value="<?= e((string)$proveedor['id']) ?>">
                        <div>
                            <label for="nit">
                                NIT
                            </label>
                            <input type="text" id="nit" name="nit" value="<?= e($proveedor['nit']) ?>" maxlength="20" required>
                        </div>
                        <div>
                            <label for="razon_social">
                                Razón Social
                            </label>
                            <input type="text" id="razon_social" name="razon_social" value="<?= e($proveedor['razon_social']) ?>" maxlength="150" required>
                        </div>
                        <div>
                            <label for="telefono">
                                Teléfono
                            </label>
                            <input type="text" id="telefono" name="telefono" value="<?= e($proveedor['telefono']) ?>" maxlength="20">
                        </div>
                        <div>
                            <label for="email">
                                Correo Electrónico
                            </label>
                            <input type="email" id="email" name="email" value="<?= e($proveedor['email']) ?>" maxlength="100">
                        </div>
                        <button type="submit">
                            Actualizar Proveedor
                        </button>
                        <a href="index.php?action=proveedor_listado" class="btn btn-secundario">
                            Cancelar
                        </a>
                    </form>
                    <hr>

                    <?php
                    ProveedorController::actualizarProveedorController();
                    ?>
                </div>
            </div>
        </div>
    </div>
</div>
