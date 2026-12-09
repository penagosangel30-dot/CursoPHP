<?php

use App\Middleware\SessionGuard;

//Proteccion para las vistas privadas
SessionGuard::proteger();

?>

<div style="max-width: 800px;">
    <h2>Panel Privado de Control (Dashboard)</h2>
    <div class="alerta alerta-exito">
        Bienvenido(a), <strong><?= htmlspecialchars($_SESSION['user_name'], ENT_QUOTES, 'UTF-8'); ?></strong>.
        Autenticación exitosa.
    </div>
    <p><strong>Detalles de la Sesión Activa:</strong></p>
    <ul>
        <li><strong>ID de Usuario: <?= htmlspecialchars((string)$_SESSION['user_id'], ENT_QUOTES, 'UTF-8') ?></strong> </li>
        <li><strong>Correo Registrado: <?= htmlspecialchars((string)$_SESSION['user_email'], ENT_QUOTES, 'UTF-8') ?></strong> </li>
        <li><strong>ID de Sesión Servidor:</strong> <?= session_id() ?></li>
    </ul>
    <hr /> <a href="index.php?action=logout" class="btn btn-danger">Cerrar Sesión Segura</a>
</div>
