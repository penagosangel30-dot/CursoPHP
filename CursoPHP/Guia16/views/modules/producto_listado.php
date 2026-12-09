<?php

declare(strict_types = 1);

use App\Controllers\ProductoController;
use App\Middleware\SessionGuard;

// Módulo administrativo: requiere sesión iniciada
SessionGuard::proteger();

$controller = new ProductoController();
$productos = $controller->listarProductosConCategoriasController();

use function Views\e;

?>
<section>
<h2>Inventario de Productos</h2>

<?php if (($_GET['msg'] ?? '') === 'creado'): ?>
    <div class="alerta alerta-exito">Producto registrado correctamente.</div>
<?php endif; ?>

<p><a href="index.php?action=producto_registrar" class="btn btn-primary">+ Registrar nuevo producto</a></p>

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
        </tr>
    </thead>
    <tbody>
        <?php if (empty($productos)): ?>
            <tr>
                <td colspan="6" class="tabla-vacia">No hay productos registrados.</td>
            </tr>
        <?php else: ?>
            <?php foreach ($productos as $p): ?>
                <tr>
                    <td><?= e((string)$p['id']) ?></td>
                    <td><?= e($p['codigo']) ?></td>
                    <td><?= e($p['nombre']) ?></td>
                    <td><strong><?= e($p['categoria_nombre']) ?></strong></td>
                    <td>$<?= number_format((float)$p['precio'], 2) ?></td>
                    <td><?= e((string)$p['stock']) ?></td>
                </tr>
            <?php endforeach; ?>
        <?php endif; ?>
    </tbody>
</table>
</div>
<?php if (!empty($productos)): ?>
    <p class="texto-ayuda">Total de productos: <?= e((string) count($productos)) ?></p>
<?php endif; ?>
</section>
