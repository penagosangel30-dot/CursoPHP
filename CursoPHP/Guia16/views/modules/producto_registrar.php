<?php

declare(strict_types = 1);

use App\Controllers\ProductoController;
use App\Middleware\SessionGuard;

use function Views\e;

// Módulo administrativo: requiere sesión iniciada
SessionGuard::proteger();

// Conserva lo escrito por el usuario si el registro falla
$anterior = static fn(string $campo): string => is_string($_POST[$campo] ?? null) ? $_POST[$campo] : '';

?>
<section>
<h2>Registrar Nuevo Producto</h2>

<?php
$controller = new ProductoController();
$controller->registrarProductoController();
$categorias = $controller->mostrarFormularioCrear();
?>

<?php if (empty($categorias)): ?>
    <div class="alerta alerta-error">
        Primero debe registrar al menos una categoría.
    </div>
    <a href="index.php?action=categoria_registrar">Ir a registrar categorías</a>
<?php else: ?>
<form action="" method="POST">
    <div>
        <label for="categoria_id">Categoría:</label>
        <select name="categoria_id" id="categoria_id" required>
            <option value="">-- Seleccione una categoría --</option>
            <?php foreach ($categorias as $cat): ?>
                <option value="<?= e((string)$cat['id']) ?>" <?= $anterior('categoria_id') === (string)$cat['id'] ? 'selected' : '' ?>>
                    <?= e($cat['nombre']) ?>
                </option>
            <?php endforeach; ?>
        </select>
    </div>
    <div>
        <label for="codigo">Código:</label>
        <input type="text" name="codigo" id="codigo" maxlength="50" value="<?= e($anterior('codigo')) ?>" required>
    </div>
    <div>
        <label for="nombre">Nombre del Producto:</label>
        <input type="text" name="nombre" id="nombre" maxlength="150" value="<?= e($anterior('nombre')) ?>" required>
    </div>
    <div>
        <label for="precio">Precio ($):</label>
        <input type="number" step="0.01" min="0" name="precio" id="precio" value="<?= e($anterior('precio')) ?>" required>
    </div>
    <div>
        <label for="stock">Stock Inicial:</label>
        <input type="number" min="0" name="stock" id="stock" value="<?= e($anterior('stock')) ?>" required>
    </div>
    <button type="submit">Guardar Producto</button>
</form>
<?php endif; ?>

<p class="texto-ayuda"><a href="index.php?action=productos">Ver inventario de productos</a></p>
</section>
