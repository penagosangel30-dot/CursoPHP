<?php
// models/EmpresaModel.php
declare(strict_types=1);

namespace App\Models;

use App\Config\Conexion;
use PDO;
use PDOException;

class EmpresaModel {
    private PDO $conexion;

    public function __construct() {
        // La conexión PDO se obtiene desde /config
        $this->conexion = Conexion::obtener();
    }

    // Guarda una empresa nueva y devuelve su id
    public function registrar(array $empresa): int {
        $sql = "INSERT INTO empresas (nit, razon_social, email, telefono, municipio, numero_empleados)
                VALUES (:nit, :razon_social, :email, :telefono, :municipio, :numero_empleados)";

        try {
            // Consulta preparada: los datos nunca se pegan directamente al SQL
            $stmt = $this->conexion->prepare($sql);
            $stmt->bindValue(':nit', $empresa['nit']);
            $stmt->bindValue(':razon_social', $empresa['razon_social']);
            $stmt->bindValue(':email', $empresa['email']);
            $stmt->bindValue(':telefono', $empresa['telefono']);
            $stmt->bindValue(':municipio', $empresa['municipio']);
            $stmt->bindValue(':numero_empleados', $empresa['numero_empleados'], PDO::PARAM_INT);
            $stmt->execute();

            return (int) $this->conexion->lastInsertId();
        } catch (PDOException $e) {
            // El detalle técnico va al log; a la vista solo llega un mensaje general
            error_log('Error al registrar empresa: ' . $e->getMessage());
            throw new PDOException('No se pudo registrar la empresa. Intente de nuevo.');
        }
    }

    // Indica si ya hay una empresa con ese NIT
    public function existeNit(string $nit): bool {
        try {
            $stmt = $this->conexion->prepare("SELECT COUNT(*) FROM empresas WHERE nit = :nit");
            $stmt->bindValue(':nit', $nit);
            $stmt->execute();

            return (int) $stmt->fetchColumn() > 0;
        } catch (PDOException $e) {
            error_log('Error al consultar NIT: ' . $e->getMessage());
            throw new PDOException('Error interno en la capa de datos.');
        }
    }

    // Devuelve todas las empresas, de la más reciente a la más antigua
    public function listar(): array {
        try {
            $stmt = $this->conexion->prepare(
                "SELECT nit, razon_social, email, telefono, municipio, numero_empleados
                 FROM empresas ORDER BY id_empresa DESC"
            );
            $stmt->execute();

            return $stmt->fetchAll();
        } catch (PDOException $e) {
            error_log('Error al listar empresas: ' . $e->getMessage());
            throw new PDOException('Error interno en la capa de datos.');
        }
    }
}
