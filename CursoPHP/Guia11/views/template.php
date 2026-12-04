<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistema Web MVC - ADSO</title>
    <link rel="stylesheet" href="public/css/estilos.css">
    <script src="public/js/app.js" defer></script>
</head>

<body>
    <header>
        <div class="container">
            <h1>Plataforma de Gestión MVC</h1>
        </div>
    </header>

    <?php include 'views/modules/nav.php'; ?>

    <main class="contenedor-principal">
        <?php
        $controller = new \App\Controllers\FormularioController();
        $controller->traerPaginaController();
        ?>
    </main>

    <footer>
        <p>&copy; <?php echo date('Y'); ?> Programa ADSO - SENA. Todos los derechos reservados.</p>
    </footer>
</body>

</html>
