<?php // views/error.php ?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Error</title>
</head>
<body>
    <h2>No se pudo completar la petición</h2>
    <p style="color: red;"><?= htmlspecialchars($mensajeError) ?></p>
    <a href="index.php?action=consulta">Nueva consulta</a> |
    <a href="index.php">Inicio</a>
</body>
</html>
