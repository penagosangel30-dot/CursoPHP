<?php

declare(strict_types = 1);

use App\Controllers\CategoriaController;
use App\Middleware\SessionGuard;

use function Views\e;

// Módulo administrativo: requiere sesión iniciada
SessionGuard::proteger();

?>
<section>
<h2>Registrar Nueva Categoría</h2>

<?php if (($_GET['msg'] ?? '') === 'creada'): ?>
    <div class="alerta alerta-exito">Categoría registrada correctamente.</div>
<?php endif; ?>

<?php
$categoriaController = new CategoriaController();
$categoriaController->registrarCategoriaController();

$categorias = CategoriaController::listarCategoriasActController();
?>

<form action="" method="POST">
    <div>
        <label for="nombre">Nombre de la Categoría:</label>
        <input type="text" name="nombre" id="nombre" maxlength="100" required>
    </div>
    <div>
        <label for="descripcion">Descripción de la Categoría:</label>
        <input type="text" name="descripcion" id="descripcion" required>
    </div>
    <button type="submit">Guardar Categoría</button>
</form>

<h3>Categorías activas</h3>
<?php if (empty($categorias)): ?>
    <p class="texto-ayuda">Aún no hay categorías registradas.</p>
<?php else: ?>
    <div class="tabla-contenedor">
        <table class="tabla">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nombre</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($categorias as $cat): ?>
                    <tr>
                        <td><?= e((string)$cat['id']) ?></td>
                        <td><?= e($cat['nombre']) ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    <p class="texto-ayuda"><a href="index.php?action=producto_registrar">Registrar un producto en estas categorías</a></p>
<?php endif; ?>
</section>
