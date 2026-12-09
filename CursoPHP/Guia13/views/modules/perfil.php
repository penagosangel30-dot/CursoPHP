<?php

use App\Middleware\SessionGuard;

// Vista privada: requiere sesión activa
SessionGuard::proteger();

?>
<section class="contenido-modulo">
    <h2>Perfil de Usuario</h2>
    <p>Información de la cuenta del usuario que inició sesión.</p>

    <dl class="perfil">
        <dt>Usuario</dt>
        <dd><?= htmlspecialchars((string) $_SESSION['user_name'], ENT_QUOTES, 'UTF-8') ?></dd>

        <dt>Correo electrónico</dt>
        <dd><?= htmlspecialchars((string) $_SESSION['user_email'], ENT_QUOTES, 'UTF-8') ?></dd>

        <dt>ID de usuario</dt>
        <dd><?= htmlspecialchars((string) $_SESSION['user_id'], ENT_QUOTES, 'UTF-8') ?></dd>
    </dl>
</section>
