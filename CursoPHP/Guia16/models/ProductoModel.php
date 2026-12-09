<?php

declare(strict_types=1);

namespace App\Models;

use App\Models\Conexion;
use PDO;
use PDOException;

require_once __DIR__ . '/Conexion.php';

// Tabla HIJA de la relación 1:N (cada producto pertenece a una categoría)
class ProductoModel extends Conexion
{

    public function registrarProductoModel(string $tabla, array $datos): bool
    {

        try {
            $sql = "INSERT INTO {$tabla} (categoria_id, codigo, nombre, precio, stock, estado)
                VALUES (:categoria_id, :codigo, :nombre, :precio, :stock, 1)";
            $stmt = $this->conectar()->prepare($sql);
            return $stmt->execute([
                ':categoria_id' => $datos['categoria_id'],
                ':codigo'       => $datos['codigo'],
                ':nombre'       => $datos['nombre'],
                ':precio'       => $datos['precio'],
                ':stock'        => $datos['stock']
            ]);
        } catch (PDOException $e) {
            // SQLSTATE 23000: código repetido (UNIQUE) o categoría inexistente (FOREIGN KEY)
            error_log("Error en registrarProductoModel: " . $e->getMessage());
            return false;
        }
    }

    // Listado con INNER JOIN: muestra el NOMBRE de la categoría en lugar de su id
    public function listarProductosConCategoriasModel(): array
    {
        try {
            $sql = "SELECT p.id, p.codigo, p.nombre, p.precio, p.stock, c.nombre AS categoria_nombre
                FROM productos p
                INNER JOIN categorias c ON p.categoria_id = c.id
                WHERE p.estado = 1
                ORDER BY p.id DESC";
            $stmt = $this->conectar()->prepare($sql);
            if ($stmt->execute()) {
                return $stmt->fetchAll(PDO::FETCH_ASSOC);
            }
            return [];
        } catch (\PDOException $e) {
            error_log("Error en listarProductosConCategoriasModel: " . $e->getMessage());
            return [];
        }
    }
}
