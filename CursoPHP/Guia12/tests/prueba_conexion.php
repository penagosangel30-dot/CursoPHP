<?php

declare(strict_types=1);

/**
 * Prueba de Conexión PDO y de Lectura Puntual (READ).
 * Ejecutar desde la consola en la carpeta del proyecto:
 *     php tests/prueba_conexion.php
 */

require_once dirname(__DIR__) . '/config/Database.php';
require_once dirname(__DIR__) . '/models/Conexion.php';
require_once dirname(__DIR__) . '/models/UsuarioModel.php';

use App\Models\Conexion;
use App\Models\UsuarioModel;
use Config\Database;

if (PHP_SAPI !== 'cli') {
    header('Content-Type: text/plain; charset=utf-8');
}

// 1. Conexion (clase base de los modelos)
$conexion = (new Conexion())->conectar();
if ($conexion instanceof PDO) {
    echo "OK: Conexion::conectar() retornó PDO" . PHP_EOL;

    try {
        $columnas = $conexion->query("SHOW COLUMNS FROM usuarios")->fetchAll(PDO::FETCH_COLUMN);
        echo "Columnas de la tabla usuarios: " . implode(', ', $columnas) . PHP_EOL;
    } catch (PDOException $e) {
        echo "ATENCIÓN: la tabla usuarios no existe. Ejecute database.sql." . PHP_EOL;
    }
}

// 2. Config\Database (Guía 12)
try {
    $pdo = (new Database())->conectar();
    echo "OK: Config\\Database::conectar() retornó " . get_class($pdo) . PHP_EOL;
} catch (PDOException $e) {
    echo "FALLO: " . $e->getMessage() . PHP_EOL;
}

// 3. Lectura puntual + password_verify con el usuario de prueba
$usuario = (new UsuarioModel())->obtenerPorEmail('demo@sena.edu.co');
if ($usuario === false) {
    echo "ATENCIÓN: no existe el usuario demo@sena.edu.co. Ejecute database.sql." . PHP_EOL;
} else {
    $valida = password_verify('PasswordDemo2026!', $usuario['password']);
    echo "OK: obtenerPorEmail() encontró a '{$usuario['usuario']}'. password_verify: "
        . ($valida ? 'correcta' : 'INCORRECTA') . PHP_EOL;
}

$noExiste = (new UsuarioModel())->obtenerPorEmail('no.existe@correo.com');
echo "OK: obtenerPorEmail() con correo inexistente retorna " . var_export($noExiste, true) . PHP_EOL;
