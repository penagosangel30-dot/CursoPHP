<?php

declare(strict_types=1);

/**
 * Guía 17 - Prueba de Transacción ACID (pregunta orientadora 3).
 *
 * Intenta registrar un producto con DOS proveedores: uno real y uno que NO existe (id 999999).
 * El INSERT del producto se ejecuta, pero la segunda fila de la tabla pivote viola la llave
 * foránea fk_pp_proveedor. Como todo va dentro de beginTransaction() ... commit(), el catch
 * ejecuta rollBack() y el producto TAMPOCO queda guardado: la base no queda inconsistente.
 *
 * Ejecutar:  php tests/prueba_transaccion.php   o abrirlo en el navegador.
 * No deja datos: el producto de prueba se revierte (solo avanza el contador AUTO_INCREMENT).
 */

require_once dirname(__DIR__) . '/models/Conexion.php';
require_once dirname(__DIR__) . '/models/ProductoModel.php';
require_once dirname(__DIR__) . '/models/ProveedorModel.php';
require_once dirname(__DIR__) . '/models/CategoriaModel.php';

use App\Models\CategoriaModel;
use App\Models\Conexion;
use App\Models\ProductoModel;
use App\Models\ProveedorModel;

if (PHP_SAPI !== 'cli') {
    header('Content-Type: text/plain; charset=utf-8');
}

$categorias  = (new CategoriaModel())->obtenerCategoriasModel();
$proveedores = (new ProveedorModel())->obtenerTodosProveedoresModel();

if ($categorias === [] || $proveedores === []) {
    echo "Se necesita al menos una categoría y un proveedor activos (ejecute instalar.php o registre datos)." . PHP_EOL;
    exit;
}

$codigo = 'PRUEBA-ROLLBACK-' . date('His');
$datos = [
    'categoria_id' => (int) $categorias[0]['id'],
    'codigo'       => $codigo,
    'nombre'       => 'Producto de prueba de transacción',
    'precio'       => 1000.0,
    'stock'        => 1,
];
$proveedoresIds = [(int) $proveedores[0]['id'], 999999];

echo "1. Se intenta registrar '{$codigo}' con los proveedores " . implode(' y ', $proveedoresIds) . " (999999 no existe)." . PHP_EOL;

echo "   (El mensaje \"Error en ProductoModel...\" que aparece es ESPERADO: lo registra el catch antes del rollBack.)" . PHP_EOL;
$resultado = ProductoModel::registrarProductoProveedoresModel($datos, $proveedoresIds);
echo "2. registrarProductoProveedoresModel() retornó: " . var_export($resultado, true) . PHP_EOL;

$pdo = (new Conexion())->conectar();
$stmt = $pdo->prepare('SELECT COUNT(*) FROM productos WHERE codigo = :codigo');
$stmt->execute([':codigo' => $codigo]);
$guardados = (int) $stmt->fetchColumn();

echo "3. Productos con ese código en la base: {$guardados}" . PHP_EOL;
echo $resultado === false && $guardados === 0
    ? "OK: rollBack() revirtió también el INSERT del producto. La transacción es atómica (todo o nada)." . PHP_EOL
    : "FALLO: la transacción no se comportó como se esperaba." . PHP_EOL;
