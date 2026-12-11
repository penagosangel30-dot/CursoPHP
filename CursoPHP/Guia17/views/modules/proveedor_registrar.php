<?php

declare(strict_types=1);

use App\Controllers\ProveedorController;
use App\Middleware\SessionGuard;

// Módulo administrativo: requiere sesión iniciada
SessionGuard::proteger();

?>

<section>
<div>
    <h2>Registro de Proveedores</h2>
</div>

<?php if (($_GET['msg'] ?? '') === 'ok'): ?>
    <div class="alerta alerta-exito">
        Proveedor registrado correctamente.
    </div>
<?php endif; ?>

<div>
    <form method="POST">
        <div>
            <label for="nit">
                NIT
            </label>
            <input type="text" id="nit" name="nit" maxlength="20" required>
        </div>
        <div>
            <label for="razon_social">
                Razón Social
            </label>
            <input type="text" id="razon_social" name="razon_social" maxlength="150" required>
        </div>
        <div>
            <label for="telefono">
                Teléfono
            </label>
            <input type="text" id="telefono" name="telefono" maxlength="20">
        </div>
        <div>
            <label for="email">
                Correo Electrónico
            </label>
            <input type="email" id="email" name="email" maxlength="100">
        </div>
        <button type="submit">Guardar Proveedor</button>
    </form>
    <hr>
    <?php
    ProveedorController::registrarProveedorController();
    ?>
    <p class="texto-ayuda"><a href="index.php?action=proveedor_listado">Ver listado de proveedores</a></p>
</div>
</section>
