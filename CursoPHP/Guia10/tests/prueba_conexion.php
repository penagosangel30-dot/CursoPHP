<?php

declare(strict_types=1);

/**
 * Prueba de Conexión PDO (sección 6.2 de la guía).
 * Ejecutar desde la consola en la carpeta del proyecto:
 *     php tests/prueba_conexion.php
 * o desde el navegador:
 *     http://localhost/guia_10/tests/prueba_conexion.php
 */

require_once dirname(__DIR__) . '/models/Conexion.php';
require_once dirname(__DIR__) . '/config/Database.php';

use App\Config\Database;
use App\Models\Conexion;

$esConsola = PHP_SAPI === 'cli';
if (!$esConsola) {
    header('Content-Type: text/plain; charset=utf-8');
}

$conexion = (new Conexion())->conectar();

if ($conexion instanceof PDO) {
    echo "OK: Conexion::conectar() retornó un objeto de tipo " . get_class($conexion) . PHP_EOL;
    echo "Servidor MySQL: " . $conexion->getAttribute(PDO::ATTR_SERVER_VERSION) . PHP_EOL;
} else {
    echo "FALLO: no se pudo conectar. El detalle quedó registrado en el log del servidor (error_log)." . PHP_EOL;
}

$singleton1 = Database::getConexion();
$singleton2 = Database::getConexion();

if ($singleton1 instanceof PDO) {
    echo "OK: Database::getConexion() retornó PDO. ¿Misma instancia (Singleton)? "
        . ($singleton1 === $singleton2 ? 'Sí' : 'No') . PHP_EOL;
} else {
    echo "FALLO: Database::getConexion() retornó null (ver log del servidor)." . PHP_EOL;
}
