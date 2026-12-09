<header>
    <div class="container">
        <h1>Plataforma de Gestión MVC</h1>
        <?php if (!empty($_SESSION['is_logged']) && $_SESSION['is_logged'] === true): ?>
            <p class="usuario-sesion">
                Sesión iniciada como
                <strong><?= htmlspecialchars((string) $_SESSION['user_name'], ENT_QUOTES, 'UTF-8') ?></strong>
            </p>
        <?php endif; ?>
    </div>
</header>
