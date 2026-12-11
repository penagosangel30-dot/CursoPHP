<?php

declare(strict_types=1);

namespace App\Models;

use App\Models\Conexion;
use PDO;
use PDOException;

require_once __DIR__ . '/Conexion.php';

class ProductoModel extends Conexion
{
    //Metodo para Registrar Productos con proveedores
    // Transacción ACID: el producto y TODAS sus filas en la tabla pivote se guardan juntas o ninguna.
    public static function registrarProductoProveedoresModel(array $datos, array $proveedoresIds): bool
    {
        $instanciaConexion = new self();
        $pdo = $instanciaConexion->conectar();

        if ($pdo === null) {
            return false;
        }
        try {
            $pdo->beginTransaction();

            $sqlProd = "INSERT INTO productos(categoria_id,codigo,nombre,precio,stock,estado)
            VALUES(:categoria_id,:codigo,:nombre,:precio,:stock,1)";

            $stmtProd = $pdo->prepare($sqlProd);
            $stmtProd->bindParam(":categoria_id", $datos['categoria_id'], PDO::PARAM_INT);
            $stmtProd->bindParam(":codigo", $datos['codigo'], PDO::PARAM_STR);
            $stmtProd->bindParam(":nombre", $datos['nombre'], PDO::PARAM_STR);
            $stmtProd->bindParam(":precio", $datos['precio'], PDO::PARAM_STR);
            $stmtProd->bindParam(":stock", $datos['stock'], PDO::PARAM_INT);
            $stmtProd->execute();

            $productoId = (int)$pdo->lastInsertId();

            // Inserción en Tabla Pivote
            if (!empty($proveedoresIds)) {
                $sqlPivote = "INSERT INTO producto_proveedor (producto_id, proveedor_id)
                VALUES (:producto_id, :proveedor_id)";
                $stmtPivote = $pdo->prepare($sqlPivote);
                foreach ($proveedoresIds as $provId) {
                    $provIdInt = (int)$provId;
                    $stmtPivote->bindParam(":producto_id", $productoId, PDO::PARAM_INT);
                    $stmtPivote->bindValue(":proveedor_id", $provIdInt, PDO::PARAM_INT);
                    $stmtPivote->execute();
                }
            }

            $pdo->commit();
            return true;
        } catch (PDOException $e) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }
            error_log("Error en ProductoModel::registrarProductoProveedoresModel: " . $e->getMessage());
            return false;
        }
    }

    //Listar todos los productos con sus proveedores
    public static function obtenerTodosProductosConProveedoresModel(): array
    {
        try {
            // "AND pr.estado = 1": no muestra los proveedores eliminados (borrado lógico)
            $sql = "SELECT p.id, p.codigo, p.nombre, p.precio, p.stock, c.nombre AS categoria_nombre,
                    GROUP_CONCAT(pr.razon_social ORDER BY pr.razon_social SEPARATOR ', ') AS proveedores_nombres
                FROM productos p
                INNER JOIN categorias c ON p.categoria_id = c.id
                LEFT JOIN producto_proveedor pp ON p.id = pp.producto_id
                LEFT JOIN proveedores pr ON pp.proveedor_id = pr.id AND pr.estado = 1
                WHERE p.estado = 1
                GROUP BY p.id, p.codigo, p.nombre, p.precio, p.stock, c.nombre
                ORDER BY p.id DESC";

            $instanciaConexion = new self();
            $pdo = $instanciaConexion->conectar();

            if ($pdo === null) {
                return [];
            }

            $stmt = $pdo->prepare($sql);
            $stmt->execute();

            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            error_log("Error en ProductoModel::obtenerTodosProductosConProveedores: " . $e->getMessage());
            return [];
        }
    }

    //Metodo Obtener Producto por ID
    public static function obtenerProductoPorIdModel(int $id): array|false
    {

        try {
            $instanciaConexion = new self();
            $pdo = $instanciaConexion->conectar();

            if ($pdo === null) {
                return false;
            }

            $sql = "SELECT id, categoria_id, codigo, nombre, precio, stock
            FROM productos
            WHERE id = :id AND estado = 1 LIMIT 1";

            $stmt = $pdo->prepare($sql);

            $stmt->bindParam(':id', $id, PDO::PARAM_INT);
            $stmt->execute();

            return $stmt->fetch(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {

            error_log(
                "Error en ProductoModel::obtenerProductoPorIdModel(): "
                    . $e->getMessage()
            );

            return false;
        }
    }

    //Obtiene los proveedores asignados a un producto.
    public static function obtenerProveedoresAsignadosModel(int $productoId): array {

        try {

            $instanciaConexion = new self();

            $pdo = $instanciaConexion->conectar();

            if ($pdo === null) {
                return [];
            }

            $sql = "SELECT proveedor_id FROM producto_proveedor WHERE producto_id = :producto_id";

            $stmt = $pdo->prepare($sql);

            $stmt->bindParam(':producto_id', $productoId, PDO::PARAM_INT);

            $stmt->execute();

            return $stmt->fetchAll(PDO::FETCH_COLUMN);
        } catch (PDOException $e) {

            error_log("Error en ProductoModel::obtenerProveedoresAsignadosModel(): " . $e->getMessage());

            return [];
        }
    }

    //Metodo para actualizar los productos con sus proveedores
    // Transacción ACID: actualizar producto + sincronizar la tabla pivote (borrar y volver a insertar)
    public static function actualizarProductosConProveedoresModel(array $datos, array $proveedoresIds): bool
    {
        $instanciaConexion = new self();
        $pdo = $instanciaConexion->conectar();

        if ($pdo === null) {
            return false;
        }

        try {
            $pdo->beginTransaction();
            // 1. Actualizar Producto
            $sqlProd = "UPDATE productos SET categoria_id = :categoria_id, codigo = :codigo, nombre = :nombre,
            precio = :precio, stock = :stock WHERE id = :id";
            $stmtProd = $pdo->prepare($sqlProd);
            $stmtProd->bindParam(":categoria_id", $datos['categoria_id'], PDO::PARAM_INT);
            $stmtProd->bindParam(":codigo", $datos['codigo'], PDO::PARAM_STR);
            $stmtProd->bindParam(":nombre", $datos['nombre'], PDO::PARAM_STR);
            $stmtProd->bindParam(":precio", $datos['precio'], PDO::PARAM_STR);
            $stmtProd->bindParam(":stock", $datos['stock'], PDO::PARAM_INT);
            $stmtProd->bindParam(":id", $datos['id'], PDO::PARAM_INT);
            $stmtProd->execute();
            // 2. Sincronizar Pivote: Eliminar asignaciones previas
            $stmtDel = $pdo->prepare("DELETE FROM producto_proveedor WHERE producto_id = :producto_id");
            $stmtDel->bindParam(":producto_id", $datos['id'], PDO::PARAM_INT);
            $stmtDel->execute();
            // 3. Insertar nuevas asignaciones seleccionadas
            if (!empty($proveedoresIds)) {
                $sqlPivote = "INSERT INTO producto_proveedor (producto_id, proveedor_id) VALUES (:producto_id,
                :proveedor_id)";
                $stmtPivote = $pdo->prepare($sqlPivote);

                foreach ($proveedoresIds as $provId) {
                    $proveedorId = (int)$provId;
                    $productoId = (int)$datos['id'];

                    $stmtPivote->bindValue(':producto_id', $productoId, PDO::PARAM_INT);
                    $stmtPivote->bindValue(':proveedor_id', $proveedorId, PDO::PARAM_INT);

                    $stmtPivote->execute();
                }
            }
            $pdo->commit();
            return true;
        } catch (PDOException $e) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }
            error_log("Error en ProductoModel::actualizarProductosConProveedoresModel: " . $e->getMessage());
            return false;
        }
    }

    //Metodo para listar Productos con sus caterogias (Guía 16)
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

    //Metodo para Eliminar de productos soft delete.
    public static function eliminarProductoModel(int $id): bool {

        try {

            $instanciaConexion = new self();

            $pdo = $instanciaConexion->conectar();

            if ($pdo === null) {
                return false;
            }

            $sql = "UPDATE productos SET estado = 0 WHERE id = :id";

            $stmt = $pdo->prepare($sql);

            $stmt->bindParam(':id', $id, PDO::PARAM_INT);

            return $stmt->execute();
        } catch (PDOException $e) {

            error_log('Error en ProductoModel::eliminarProductoModel(): ' . $e->getMessage());

            return false;
        }
    }
}
