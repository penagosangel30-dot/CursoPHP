<?php

declare(strict_types=1);

use App\Controllers\ProductoController;
use App\Controllers\ProveedorController;
use App\Middleware\SessionGuard;

use function Views\e;

// Módulo administrativo: requiere sesión iniciada
SessionGuard::proteger();

$productoController = new ProductoController();

// Procesar actualización
$productoController->actualizarProductoController();

// Obtener el id (validación estricta)
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
$id = is_int($id) ? $id : 0;

if ($id <= 0) {
    echo '<section><div class="alerta alerta-error">Producto no válido.</div>
          <a href="index.php?action=producto_listado">Volver al listado</a></section>';
    return;
}

// Datos del producto
$producto = $productoController->obtenerProductoPorIdController($id);

if (!$producto) {
    echo '<section><div class="alerta alerta-error">Producto no encontrado.</div>
          <a href="index.php?action=producto_listado">Volver al listado</a></section>';
    return;
}

// Categorías
$categorias = $productoController->obtenerCategoriasController();

//Obtener Todos los proveedores
$proveedores = ProveedorController::listarProveedoresController();

// Proveedores ya asignados al producto
$proveedoresAsignados = $productoController->obtenerProveedoresAsignadosController($id);
?>

<section>
<h2>Actualizar Producto</h2>

<?php if (($_GET['msg'] ?? '') === 'invalido'): ?>
    <div class="alerta alerta-error">
        Datos inválidos: revise código, nombre, precio (mayor o igual a 0) y stock (entero mayor o igual a 0).
    </div>
<?php endif; ?>

<form method="POST">

    <input type="hidden" name="id" value="<?= e((string)$producto['id']) ?>">
    <div>
        <label for="categoria_id">Categoría:</label>

        <select name="categoria_id" id="categoria_id" required>

            <?php foreach ($categorias as $cat): ?>

                <option value="<?= e((string)$cat['id']) ?>" <?= ((int)$cat['id'] === (int)$producto['categoria_id']) ? 'selected' : '' ?>>
                    <?= e($cat['nombre']) ?>
                </option>

            <?php endforeach; ?>

        </select>
    </div>
    <div>
        <label for="codigo">Código:</label>
        <input type="text" id="codigo" name="codigo" value="<?= e($producto['codigo']) ?>" maxlength="50" required>
    </div>

    <div>
        <label for="nombre">Nombre:</label>
        <input type="text" id="nombre" name="nombre" value="<?= e($producto['nombre']) ?>" maxlength="150" required>
    </div>

    <div>
        <label for="precio">Precio:</label>
        <input type="number" step="0.01" min="0" id="precio" name="precio" value="<?= e((string)$producto['precio']) ?>" required>
    </div>

    <div>
        <label for="stock">Stock:</label>
        <input type="number" min="0" id="stock" name="stock" value="<?= e((string)$producto['stock']) ?>" required>
    </div>

    <fieldset class="grupo-checkbox">
        <legend>Proveedores Asociados</legend>

        <?php if (empty($proveedores)): ?>
            <p>No hay proveedores registrados o activos.</p>
        <?php endif; ?>

        <?php foreach ($proveedores as $proveedor): ?>
            <label style="display:block;">
                <input type="checkbox" name="proveedores[]" value="<?= (int)$proveedor['id'] ?>"
                    <?= in_array((int)$proveedor['id'], array_map('intval', $proveedoresAsignados), true) ? 'checked' : '' ?>><?= e($proveedor['razon_social']) ?> (<?= e($proveedor['nit']) ?>)
            </label>

        <?php endforeach; ?>

    </fieldset>

    <button type="submit">Actualizar Producto</button>
    <a href="index.php?action=producto_listado" class="btn btn-secundario">Cancelar</a>

</form>
</section>
