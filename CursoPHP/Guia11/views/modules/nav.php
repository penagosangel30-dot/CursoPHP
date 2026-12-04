<?php use App\Controllers\PaginasController; ?>
<nav class="navegacion-principal">
    <ul>
        <li><a class="<?= PaginasController::claseActiva('inicio') ?>" href="index.php?action=inicio">Inicio</a></li>
        <li><a class="<?= PaginasController::claseActiva('registro') ?>" href="index.php?action=registro">Registro</a></li>
        <li><a class="<?= PaginasController::claseActiva('ingreso') ?>" href="index.php?action=ingreso">Ingreso</a></li>
        <li><a class="<?= PaginasController::claseActiva('usuarios') ?>" href="index.php?action=usuarios">Usuarios</a></li>
        <li><a class="<?= PaginasController::claseActiva('perfil') ?>" href="index.php?action=perfil">Perfil</a></li>
        <li><a class="<?= PaginasController::claseActiva('contacto') ?>" href="index.php?action=contacto">Contacto</a></li>
        <li><a class="<?= PaginasController::claseActiva('salir') ?>" href="index.php?action=salir">Salir</a></li>
    </ul>
</nav>
