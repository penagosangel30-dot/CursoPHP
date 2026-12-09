<?php
use App\Controllers\PaginasController;

$sesionActiva = !empty($_SESSION['is_logged']) && $_SESSION['is_logged'] === true;
?>
<nav class="navegacion-principal">
    <ul>
        <li class="nav-item">
            <a class="nav-link <?= PaginasController::claseActiva('inicio') ?>" href="index.php?action=inicio">Inicio</a>
        </li>
        <li class="nav-item">
            <a class="nav-link <?= PaginasController::claseActiva('registro') ?>" href="index.php?action=registro">Registro</a>
        </li>
        <li class="nav-item">
            <a class="nav-link <?= PaginasController::claseActiva('contacto') ?>" href="index.php?action=contacto">Contacto</a>
        </li>

        <?php if ($sesionActiva): ?>
            <li class="nav-item">
                <a class="nav-link <?= PaginasController::claseActiva('dashboard') ?>" href="index.php?action=dashboard">Dashboard</a>
            </li>
            <li class="nav-item">
                <a class="nav-link <?= PaginasController::claseActiva('usuarios') ?>" href="index.php?action=usuarios">Usuarios</a>
            </li>
            <li class="nav-item">
                <a class="nav-link <?= PaginasController::claseActiva('producto_registrar') . PaginasController::claseActiva('productos') ?>" href="index.php?action=producto_registrar">Productos</a>
            </li>
            <li class="nav-item">
                <a class="nav-link <?= PaginasController::claseActiva('categoria_registrar') ?>" href="index.php?action=categoria_registrar">Categorías</a>
            </li>
            <li class="nav-item">
                <a class="nav-link <?= PaginasController::claseActiva('perfil') ?>" href="index.php?action=perfil">Perfil</a>
            </li>
            <li class="nav-item nav-derecha">
                <a href="index.php?action=salir" class="btn btn-danger">Cerrar sesión</a>
            </li>
        <?php else: ?>
            <li class="nav-item nav-derecha">
                <a class="nav-link <?= PaginasController::claseActiva('login') ?>" href="index.php?action=login">Login</a>
            </li>
        <?php endif; ?>
    </ul>
</nav>
