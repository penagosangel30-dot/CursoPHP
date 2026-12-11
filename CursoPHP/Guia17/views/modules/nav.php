<?php
use App\Controllers\PaginasController;

$sesionActiva = !empty($_SESSION['is_logged']) && $_SESSION['is_logged'] === true;

// Página activa para resaltar los menús desplegables
$activoProductos   = PaginasController::claseActiva('producto_registrar') . PaginasController::claseActiva('producto_listado')
                   . PaginasController::claseActiva('producto_editar') . PaginasController::claseActiva('productos');
$activoProveedores = PaginasController::claseActiva('proveedor_registrar') . PaginasController::claseActiva('proveedor_listado')
                   . PaginasController::claseActiva('proveedor_editar');
?>
<nav class="navegacion-principal">
    <ul>
        <li class="nav-item">
            <a class="nav-link <?= PaginasController::claseActiva('inicio') ?>" href="index.php?action=inicio">Inicio</a>
        </li>

        <?php if ($sesionActiva): ?>
            <li class="nav-item">
                <a class="nav-link <?= PaginasController::claseActiva('dashboard') ?>" href="index.php?action=dashboard">Dashboard</a>
            </li>
            <li class="nav-item">
                <a class="nav-link <?= PaginasController::claseActiva('usuarios') ?>" href="index.php?action=usuarios">Usuarios</a>
            </li>
            <li class="nav-item">
                <a class="nav-link <?= PaginasController::claseActiva('categoria_registrar') ?>" href="index.php?action=categoria_registrar">Categorías</a>
            </li>

            <!-- Guía 17: Productos (registrar y listado) -->
            <li class="nav-item nav-desplegable">
                <a class="nav-link <?= $activoProductos ?>" href="index.php?action=producto_listado" aria-haspopup="true">Productos ▾</a>
                <ul class="submenu">
                    <li class="nav-item">
                        <a class="nav-link" href="index.php?action=producto_registrar">Productos</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="index.php?action=producto_listado">Listado Productos</a>
                    </li>
                </ul>
            </li>

            <!-- Guía 17: Proveedores (registrar y listado) -->
            <li class="nav-item nav-desplegable">
                <a class="nav-link <?= $activoProveedores ?>" href="index.php?action=proveedor_listado" aria-haspopup="true">Proveedores ▾</a>
                <ul class="submenu">
                    <li class="nav-item">
                        <a class="nav-link" href="index.php?action=proveedor_registrar">Proveedores</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="index.php?action=proveedor_listado">Listado Proveedores</a>
                    </li>
                </ul>
            </li>

            <li class="nav-item">
                <a class="nav-link <?= PaginasController::claseActiva('perfil') ?>" href="index.php?action=perfil">Perfil</a>
            </li>
            <li class="nav-item nav-derecha">
                <a href="index.php?action=salir" class="btn btn-danger">Cerrar sesión</a>
            </li>
        <?php else: ?>
            <li class="nav-item">
                <a class="nav-link <?= PaginasController::claseActiva('registro') ?>" href="index.php?action=registro">Registro</a>
            </li>
            <li class="nav-item">
                <a class="nav-link <?= PaginasController::claseActiva('contacto') ?>" href="index.php?action=contacto">Contacto</a>
            </li>
            <li class="nav-item nav-derecha">
                <a class="nav-link <?= PaginasController::claseActiva('login') ?>" href="index.php?action=login">Login</a>
            </li>
        <?php endif; ?>
    </ul>
</nav>
