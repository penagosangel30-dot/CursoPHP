<?php // views/usuario.php ?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Resultado de la consulta</title>
</head>
<body>
    <h2>Resultado de la consulta</h2>
    <p style="color: green;">
        Usuario encontrado: <?= htmlspecialchars($usuario['nombre']) ?>
        (<?= htmlspecialchars($usuario['email']) ?>) - Rol: <?= htmlspecialchars($usuario['rol']) ?>
    </p>
    <a href="index.php?action=consulta">Nueva consulta</a> |
    <a href="index.php">Inicio</a>
</body>
</html>
