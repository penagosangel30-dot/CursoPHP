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
    <?php include 'views/partials/header.php'; ?>

    <?php include 'views/modules/nav.php'; ?>

    <main class="contenedor-principal">
        <?php
        $controller = new \App\Controllers\FormularioController();
        $controller->traerPaginaController();
        ?>
    </main>

    <?php include 'views/partials/footer.php'; ?>
</body>

</html>
