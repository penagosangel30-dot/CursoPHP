<?php

declare(strict_types=1);

/**
 * Prueba de Conexión PDO.
 * Ejecutar desde la consola en la carpeta del proyecto:
 *     php tests/prueba_conexion.php
 * o desde el navegador:
 *     http://localhost/guia_11/tests/prueba_conexion.php
 *
 * Nota (Guía 11): Conexion::conectar() usa die() en modo desarrollo,
 * por lo que si la conexión falla se muestra el mensaje de PDO y el script se detiene.
 */

require_once dirname(__DIR__) . '/models/Conexion.php';
require_once dirname(__DIR__) . '/config/Database.php';

use App\Config\Database;
use App\Models\Conexion;

if (PHP_SAPI !== 'cli') {
    header('Content-Type: text/plain; charset=utf-8');
}

$conexion = (new Conexion())->conectar();

if ($conexion instanceof PDO) {
    echo "OK: Conexion::conectar() retornó un objeto de tipo " . get_class($conexion) . PHP_EOL;
    echo "Servidor MySQL: " . $conexion->getAttribute(PDO::ATTR_SERVER_VERSION) . PHP_EOL;

    try {
        $tabla = $conexion->query("SHOW COLUMNS FROM usuarios")->fetchAll(PDO::FETCH_COLUMN);
        echo "Columnas de la tabla usuarios: " . implode(', ', $tabla) . PHP_EOL;
        if (!in_array('usuario', $tabla, true)) {
            echo "ATENCIÓN: la tabla usuarios no tiene la columna 'usuario'. Ejecute database.sql (ver nota DROP TABLE)." . PHP_EOL;
        }
    } catch (PDOException $e) {
        echo "ATENCIÓN: la tabla usuarios no existe. Ejecute el script database.sql." . PHP_EOL;
    }
}

$singleton1 = Database::getConexion();
$singleton2 = Database::getConexion();

if ($singleton1 instanceof PDO) {
    echo "OK: Database::getConexion() retornó PDO. ¿Misma instancia (Singleton)? "
        . ($singleton1 === $singleton2 ? 'Sí' : 'No') . PHP_EOL;
} else {
    echo "FALLO: Database::getConexion() retornó null (ver log del servidor)." . PHP_EOL;
}
