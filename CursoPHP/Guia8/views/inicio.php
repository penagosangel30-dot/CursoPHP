<?php // views/inicio.php ?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Guía 08 - Arquitectura MVC en PHP 8.x</title>
    <style>
        body { font-family: Arial, sans-serif; max-width: 700px; margin: 40px auto; padding: 0 15px; }
        a.opcion { display: block; padding: 15px; margin: 10px 0; border: 1px solid #cbd5e1;
                   text-decoration: none; color: #003366; font-weight: bold; }
        a.opcion:hover { background: #f1f5f9; }
    </style>
</head>
<body>
    <h1>Arquitectura MVC y POO en PHP 8.x</h1>
    <p>Seleccione un módulo:</p>

    <a class="opcion" href="index.php?action=consulta">
        Consulta de usuarios (Ejercicios 3.3.1, 3.3.2 y 3.3.3)
    </a>
    <a class="opcion" href="index.php?action=empresas">
        Registro de empresas clientes - Región Girardot (Reto 3.4.2)
    </a>
</body>
</html>
