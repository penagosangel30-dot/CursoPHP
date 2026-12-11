<?php

declare(strict_types=1);

use App\Controllers\ProveedorController;
use App\Middleware\SessionGuard;
use function Views\e;

SessionGuard::proteger();

$proveedores = ProveedorController::listarProveedoresController();

$msg = $_GET['msg'] ?? '';

?>

<section>

    <h2> Listado General de Proveedores</h2>

    <?php if ($msg === 'updated'): ?>
        <div class="alerta alerta-exito">Proveedor actualizado correctamente.</div>
    <?php elseif ($msg === 'deleted'): ?>
        <div class="alerta alerta-exito">Proveedor eliminado correctamente (borrado lógico: estado = 0).</div>
    <?php elseif ($msg === 'error'): ?>
        <div class="alerta alerta-error">No se pudo completar la operación.</div>
    <?php endif; ?>

    <p><a href="index.php?action=proveedor_registrar" class="btn btn-primary">+ Registrar proveedor</a></p>

    <?php if (empty($proveedores)): ?>

        <div>No se encontraron proveedores registrados.</div>

    <?php else: ?>

        <div class="tabla-contenedor">
        <table class="tabla">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>NIT</th>
                    <th>Razón Social</th>
                    <th>Teléfono</th>
                    <th>Correo Electrónico</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($proveedores as $proveedor): ?>
                    <tr>
                        <td><?= e((string)$proveedor['id']) ?></td>
                        <td class="sin-salto"><?= e($proveedor['nit']) ?></td>
                        <td><?= e($proveedor['razon_social']) ?></td>
                        <td class="sin-salto"><?= e($proveedor['telefono']) ?></td>
                        <td class="correo"><?= e($proveedor['email']) ?></td>
                        <td class="acciones">
                            <a href="index.php?action=proveedor_editar&id=<?= e((string)$proveedor['id']) ?>">Editar</a> |
                            <a href="index.php?action=proveedor_borrar&id=<?= e((string)$proveedor['id']) ?>"
                               onclick="return confirm('¿Desea eliminar este proveedor?');">Eliminar</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
        </div>
        <p class="texto-ayuda">Total de proveedores: <?= e((string) count($proveedores)) ?></p>
    <?php endif; ?>
</section>
