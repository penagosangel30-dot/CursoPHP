<?php

declare(strict_types=1);

namespace App\Models;

use App\Models\Conexion;
use PDO;
use PDOException;

require_once __DIR__ . '/Conexion.php';

// Tabla PADRE de la relación 1:N (una categoría tiene muchos productos)
class CategoriaModel extends Conexion {

    public function registrarCategoriaModel(string $tabla, array $datos): string
    {
        try {
            $stmt = $this->conectar()->prepare(
                "INSERT INTO {$tabla} (nombre, descripcion, estado)
                 VALUES (:nombre, :descripcion, 1)"
            );

            $stmt->bindParam(':nombre', $datos['nombre'], PDO::PARAM_STR);
            $stmt->bindParam(':descripcion', $datos['descripcion'], PDO::PARAM_STR);

            if ($stmt->execute()) {
                return 'ok';
            }
            return 'error';
        } catch (PDOException $e) {
            error_log("Error en registrarCategoriaModel: " . $e->getMessage());
            // SQLSTATE 23000: el nombre ya existe (restricción UNIQUE)
            return $e->getCode() === '23000' ? 'duplicado' : 'error';
        }
    }

    // Categorías activas para el <select> dinámico de productos
    public function obtenerCategoriasModel(): array {
        try {
            $stmt = $this->conectar()->prepare(
                "SELECT id, nombre FROM categorias WHERE estado = 1 ORDER BY nombre ASC"
            );
            $stmt->execute();
            return $stmt->fetchAll(PDO::FETCH_ASSOC) ?: [];
        } catch (PDOException $e) {
            error_log("Error en obtenerCategoriasModel: " . $e->getMessage());
            return [];
        }
    }

}
