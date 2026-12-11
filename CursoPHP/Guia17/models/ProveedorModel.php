<?php

declare(strict_types=1);

namespace App\Models;

use PDO;
use PDOException;

require_once __DIR__ . '/Conexion.php';

class ProveedorModel extends Conexion
{
    public function registrarProveedorModel(array $datos): bool
    {
        try {
            $pdo = $this->conectar();

            if ($pdo === null) {
                return false;
            }

            $sql = "INSERT INTO proveedores (nit, razon_social, telefono, email, estado)
            VALUES (:nit, :razon_social, :telefono, :email, 1)";

            $stmt = $pdo->prepare($sql);
            $stmt->bindParam(':nit', $datos['nit'], PDO::PARAM_STR);
            $stmt->bindParam(':razon_social', $datos['razon_social'], PDO::PARAM_STR);
            $stmt->bindParam(':telefono', $datos['telefono'], PDO::PARAM_STR);
            $stmt->bindParam(':email', $datos['email'], PDO::PARAM_STR);

            return $stmt->execute();
        } catch (PDOException $e) {

            error_log('Error en ProveedorModel->registrarProveedorModel() - ' . $e->getMessage());

            return false;
        }
    }

    public function obtenerTodosProveedoresModel(): array
    {

        try {

            $pdo = $this->conectar();

            if ($pdo === null) {
                return [];
            }

            $sql = "SELECT id, nit, razon_social, telefono, email
            FROM proveedores WHERE estado = 1 ORDER BY razon_social ASC";

            $stmt = $pdo->prepare($sql);
            $stmt->execute();

            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {

            error_log('Error en ProveedorModel->obtenerTodosProveedoresModel() - ' . $e->getMessage());

            return [];
        }
    }

    public function obtenerProveedorPorIdModel(int $id): array|false
    {

        try {

            $pdo = $this->conectar();

            if ($pdo === null) {
                return false;
            }

            $sql = "SELECT id, nit, razon_social, telefono, email
            FROM proveedores WHERE id = :id AND estado = 1";

            $stmt = $pdo->prepare($sql);
            $stmt->bindParam(':id', $id, PDO::PARAM_INT);
            $stmt->execute();

            return $stmt->fetch();
        } catch (PDOException $e) {

            error_log('Error en ProveedorModel->obtenerProveedorPorIdModel() - ' . $e->getMessage());
            return false;
        }
    }

    public function actualizarProveedorModel(int $id, array $datos): bool
    {

        try {

            $pdo = $this->conectar();

            if ($pdo === null) {
                return false;
            }

            $sql = "UPDATE proveedores SET nit = :nit, razon_social = :razon_social, telefono = :telefono, email = :email WHERE id = :id AND estado = 1";

            $stmt = $pdo->prepare($sql);

            $stmt->bindParam(':id', $id, PDO::PARAM_INT);
            $stmt->bindParam(':nit', $datos['nit'], PDO::PARAM_STR);
            $stmt->bindParam(':razon_social', $datos['razon_social'], PDO::PARAM_STR);
            $stmt->bindParam(':telefono', $datos['telefono'], PDO::PARAM_STR);
            $stmt->bindParam(':email', $datos['email'], PDO::PARAM_STR);

            return $stmt->execute();
        } catch (PDOException $e) {

            error_log('Error en ProveedorModel->actualizarProveedorModel() - ' . $e->getMessage());

            return false;
        }
    }

    // Borrado lógico (Soft Delete): el proveedor se conserva con estado = 0
    public function eliminarProveedorModel(int $id): bool
    {
        try {

            $pdo = $this->conectar();

            if ($pdo === null) {
                return false;
            }

            $sql = "UPDATE proveedores SET estado = 0 WHERE id = :id";

            $stmt = $pdo->prepare($sql);
            $stmt->bindParam(':id', $id, PDO::PARAM_INT);

            return $stmt->execute();
        } catch (PDOException $e) {

            error_log('Error en ProveedorModel->eliminarProveedorModel() - ' . $e->getMessage());

            return false;
        }
    }
}
