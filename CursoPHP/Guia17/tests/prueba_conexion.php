<?php

declare(strict_types=1);

/**
 * Prueba de Conexión PDO, Lectura Puntual (fetch), Multirregistro (fetchAll)
 * columna "activo" del Borrado Lógico (Guía 14), relación 1:N Categorías/Productos (Guía 16)
 * y relación N:M Productos/Proveedores con tabla pivote (Guía 17).
 * Ejecutar desde la consola en la carpeta del proyecto:
 *     php tests/prueba_conexion.php
 * o en el navegador: http://localhost/.../guia_13/tests/prueba_conexion.php
 */

require_once dirname(__DIR__) . '/views/helpers.php';
require_once dirname(__DIR__) . '/config/Database.php';
require_once dirname(__DIR__) . '/models/Conexion.php';
require_once dirname(__DIR__) . '/models/UsuarioModel.php';
require_once dirname(__DIR__) . '/models/CategoriaModel.php';
require_once dirname(__DIR__) . '/models/ProductoModel.php';
require_once dirname(__DIR__) . '/models/ProveedorModel.php';

use App\Models\Conexion;
use App\Models\CategoriaModel;
use App\Models\ProductoModel;
use App\Models\ProveedorModel;
use App\Models\UsuarioModel;
use Config\Database;

use function Views\e;

if (PHP_SAPI !== 'cli') {
    header('Content-Type: text/plain; charset=utf-8');
}

// 1. Conexion (clase base de los modelos)
$conexion = (new Conexion())->conectar();
if ($conexion instanceof PDO) {
    echo "OK: Conexion::conectar() retornó PDO (servidor "
        . $conexion->getAttribute(PDO::ATTR_SERVER_VERSION) . ")" . PHP_EOL;
}

// 2. Config\Database
try {
    (new Database())->conectar();
    echo "OK: Config\\Database::conectar() retornó PDO" . PHP_EOL;
} catch (PDOException $e) {
    echo "FALLO: " . $e->getMessage() . PHP_EOL;
}

// 2b. Columna activo (Guía 14)
if ($conexion instanceof PDO) {
    $columnas = $conexion->query("SHOW COLUMNS FROM usuarios")->fetchAll(PDO::FETCH_COLUMN);
    echo in_array('activo', $columnas, true)
        ? "OK: la tabla usuarios tiene la columna 'activo' (borrado lógico)" . PHP_EOL
        : "ATENCIÓN: falta la columna 'activo'. Ejecute docs/actualizar_tabla_guia14.sql y vuelva a probar." . PHP_EOL;
    if (!in_array('activo', $columnas, true)) {
        exit;
    }
}

// 3. Lectura puntual (fetch) + password_verify
$modelo = new UsuarioModel();
$demo = $modelo->obtenerPorEmail('demo@sena.edu.co');
echo $demo === false
    ? "ATENCIÓN: no existe el usuario demo@sena.edu.co. Ejecute database.sql." . PHP_EOL
    : "OK: obtenerPorEmail() encontró a '{$demo['usuario']}'. password_verify: "
        . (password_verify('PasswordDemo2026!', $demo['password']) ? 'correcta' : 'INCORRECTA') . PHP_EOL;

// 4. Lectura multirregistro (fetchAll) - Guía 13
$usuarios = $modelo->obtenerTodosUsuarios();
echo "OK: obtenerTodosUsuarios() retornó un arreglo con " . count($usuarios) . " registro(s)" . PHP_EOL;
if ($usuarios !== []) {
    echo "    Columnas de cada fila: " . implode(', ', array_keys($usuarios[0])) . PHP_EOL;
}

// 4b. Lectura por ID (Guía 14)
if ($usuarios !== []) {
    $primero = $modelo->obtenerUsuarioPorId((int) $usuarios[0]['id']);
    echo $primero !== false
        ? "OK: obtenerUsuarioPorId({$primero['id']}) encontró a '{$primero['usuario']}'" . PHP_EOL
        : "FALLO: obtenerUsuarioPorId() no encontró el usuario" . PHP_EOL;
}
echo "OK: obtenerUsuarioPorId(999999) retorna " . var_export($modelo->obtenerUsuarioPorId(999999), true) . PHP_EOL;

// 4c. Relación 1:N Categorías / Productos (Guía 16)
if ($conexion instanceof PDO) {
    $tablas = $conexion->query("SHOW TABLES")->fetchAll(PDO::FETCH_COLUMN);
    foreach (['categorias', 'productos'] as $tabla) {
        echo in_array($tabla, $tablas, true)
            ? "OK: existe la tabla '{$tabla}'" . PHP_EOL
            : "ATENCIÓN: falta la tabla '{$tabla}'. Ejecute docs/guia16_categorias_productos.sql" . PHP_EOL;
    }
    $fk = $conexion->query("SELECT CONSTRAINT_NAME FROM information_schema.KEY_COLUMN_USAGE
        WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'productos' AND REFERENCED_TABLE_NAME = 'categorias'")->fetchColumn();
    echo $fk ? "OK: llave foránea {$fk} (productos.categoria_id -> categorias.id)" . PHP_EOL
             : "ATENCIÓN: no se encontró la llave foránea de productos hacia categorias" . PHP_EOL;
    echo "OK: obtenerCategoriasModel() retornó " . count((new CategoriaModel())->obtenerCategoriasModel()) . " categoría(s) activa(s)" . PHP_EOL;
    echo "OK: listarProductosConCategoriasModel() (INNER JOIN) retornó " . count((new ProductoModel())->listarProductosConCategoriasModel()) . " producto(s)" . PHP_EOL;

    // Guía 17: relación N:M con tabla pivote
    foreach (['proveedores', 'producto_proveedor'] as $tabla) {
        echo in_array($tabla, $tablas, true)
            ? "OK: existe la tabla '{$tabla}'" . PHP_EOL
            : "ATENCIÓN: falta la tabla '{$tabla}'. Ejecute docs/guia17_proveedores_pivote.sql" . PHP_EOL;
    }
    if (in_array('producto_proveedor', $tablas, true)) {
        $fks = $conexion->query("SELECT CONSTRAINT_NAME FROM information_schema.KEY_COLUMN_USAGE
            WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'producto_proveedor' AND REFERENCED_TABLE_NAME IS NOT NULL")->fetchAll(PDO::FETCH_COLUMN);
        echo "OK: llaves foráneas de la tabla pivote: " . implode(', ', $fks) . PHP_EOL;
        echo "OK: obtenerTodosProveedoresModel() retornó " . count((new ProveedorModel())->obtenerTodosProveedoresModel()) . " proveedor(es) activo(s)" . PHP_EOL;
        $conProv = ProductoModel::obtenerTodosProductosConProveedoresModel();
        $asignados = count(array_filter($conProv, static fn(array $p): bool => $p['proveedores_nombres'] !== null));
        echo "OK: obtenerTodosProductosConProveedoresModel() (3 tablas + GROUP_CONCAT): " . count($conProv)
            . " producto(s), {$asignados} con proveedores" . PHP_EOL;
    }
}

// 5. Helper de desinfección e()
$entrada = "<script>alert('XSS')</script>";
echo "OK: e() convierte " . $entrada . " en " . e($entrada) . PHP_EOL;
