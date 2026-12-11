<?php

declare(strict_types=1);

use App\Controllers\ProductoController;
use App\Middleware\SessionGuard;

use function Views\e;

SessionGuard::proteger();

$productoController =
    new ProductoController();

$productos = $productoController->listarProductosConProveedoresController();

$msg = $_GET['msg'] ?? '';

?>

<section>
    <h2>
        Listado General de Productos
    </h2>

    <?php if ($msg === 'deleted'): ?>
        <div class="alerta alerta-exito">Producto eliminado correctamente.</div>
    <?php elseif ($msg === 'updated'): ?>
        <div class="alerta alerta-exito">Producto y proveedores actualizados correctamente.</div>
    <?php elseif ($msg === 'error'): ?>
        <div class="alerta alerta-error">
            Ocurrió un error: no se aplicó ningún cambio (rollBack). Verifique que el código no esté repetido.
        </div>
    <?php endif; ?>

    <p><a href="index.php?action=producto_registrar" class="btn btn-primary">+ Registrar nuevo producto</a></p>

    <?php if (empty($productos)): ?>

        <div>
            No existen productos registrados.
        </div>

    <?php else: ?>

        <div class="tabla-contenedor">
        <table class="tabla">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Código</th>
                    <th>Producto</th>
                    <th>Categoría</th>
                    <th>Precio</th>
                    <th>Stock</th>
                    <th>Proveedores</th>
                    <th>Acciones</th>
                </tr>
            </thead>

            <tbody>
                <?php foreach ($productos as $producto): ?>
                    <tr>
                        <td>
                            <?= e((string)$producto['id']) ?>
                        </td>
                        <td class="sin-salto">
                            <?= e($producto['codigo']) ?>
                        </td>
                        <td>
                            <?= e($producto['nombre']) ?>
                        </td>
                        <td>
                            <?= e($producto['categoria_nombre']) ?>
                        </td>
                        <td>
                            $<?= number_format((float)$producto['precio'], 2) ?>
                        </td>
                        <td>
                            <?= e((string)$producto['stock']) ?>
                        </td>
                        <td>
                            <?= e($producto['proveedores_nombres'] ?? 'Sin proveedores') ?>
                        </td>
                        <td class="acciones">
                            <a href="index.php?action=producto_editar&id=<?= e((string)$producto['id']) ?>">Editar</a>
                            <a href="index.php?action=producto_borrar&id=<?= e((string)$producto['id']) ?>"
                               onclick="return confirm('¿Desea eliminar este producto?');">Eliminar</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
        </div>
        <p class="texto-ayuda">Total de productos: <?= e((string) count($productos)) ?></p>
    <?php endif; ?>
</section>
