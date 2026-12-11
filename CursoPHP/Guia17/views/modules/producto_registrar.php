<?php

declare(strict_types=1);

use App\Controllers\ProductoController;
use App\Controllers\ProveedorController;
use App\Middleware\SessionGuard;

use function Views\e;

// Módulo administrativo: requiere sesión iniciada
SessionGuard::proteger();

//controladores
$productoController = new ProductoController();

///Procesamiento del formulario
$productoController->registrarProductoController();

//Datos necesarios para la vista
$categorias = $productoController->obtenerCategoriasController();
$proveedores = ProveedorController::listarProveedoresController();

$msg = $_GET['msg'] ?? '';

?>
<section>
<h2>Registrar Nuevo Producto</h2>
<?php if ($msg === 'ok'): ?>

    <div class="alerta alerta-exito">
        Producto registrado correctamente.
    </div>

<?php endif; ?>

<?php if ($msg === 'error'): ?>

    <div class="alerta alerta-error">
        Ocurrió un error al registrar el producto. Verifique que el código no esté repetido.
        (La transacción se revirtió con rollBack: no se guardó nada.)
    </div>

<?php endif; ?>

<?php if ($msg === 'invalido'): ?>

    <div class="alerta alerta-error">
        Datos inválidos: seleccione una categoría y revise código, nombre, precio (mayor o igual a 0) y stock (entero mayor o igual a 0).
    </div>

<?php endif; ?>

<?php if (empty($categorias)): ?>
    <div class="alerta alerta-error">Primero debe registrar al menos una categoría.</div>
    <a href="index.php?action=categoria_registrar">Ir a registrar categorías</a>
<?php else: ?>

<form method="POST">
    <div>
        <label for="categoria_id">
            Categoría:
        </label>
        <select name="categoria_id" id="categoria_id" required>
            <option value="">-- Seleccione una categoría --</option>

            <?php foreach ($categorias as $cat): ?>
                <option value="<?= e((string)$cat['id']) ?>"><?= e($cat['nombre']) ?></option>
            <?php endforeach; ?>

        </select>
    </div>
    <div>
        <label for="codigo">Código:</label>
        <input type="text" name="codigo" id="codigo" maxlength="50" required>
    </div>
    <div>
        <label for="nombre">Nombre del Producto:</label>
        <input type="text" name="nombre" id="nombre" maxlength="150" required>
    </div>
    <div>
        <label for="precio">Precio ($):</label>
        <input type="number" step="0.01" min="0" name="precio" id="precio" required>
    </div>
    <div>
        <label for="stock">Stock Inicial:</label>
        <input type="number" min="0" name="stock" id="stock" required>
    </div>

    <fieldset class="grupo-checkbox">
        <legend>Asignar Proveedores (Relación N:M)</legend>

        <?php if (empty($proveedores)): ?>

            <p>No hay proveedores registrados o activos.
               <a href="index.php?action=proveedor_registrar">Registrar proveedor</a></p>

        <?php else: ?>

            <?php foreach ($proveedores as $prov): ?>

                <label style="display:block;">
                    <input type="checkbox" name="proveedores[]" value="<?= (int)$prov['id'] ?>">
                    <?= e($prov['razon_social']) ?>
                    (NIT: <?= e($prov['nit']) ?>)
                </label>

            <?php endforeach; ?>

        <?php endif; ?>

    </fieldset>
    <button type="submit">Guardar Producto</button>
</form>
<?php endif; ?>

<p class="texto-ayuda"><a href="index.php?action=producto_listado">Ver listado de productos</a></p>
</section>
