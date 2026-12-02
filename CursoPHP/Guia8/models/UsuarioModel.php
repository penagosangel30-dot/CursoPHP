<?php
// models/UsuarioModel.php
declare(strict_types=1);

namespace App\Models;

use App\Config\Conexion;
use PDO;

class UsuarioModel {
    private PDO $conexion;

    public function __construct() {
        // La conexión PDO se obtiene desde /config
        $this->conexion = Conexion::obtener();
    }

    public function obtenerPorId(int $id): ?array {
        // Capa de Protección de BD: Consultas Preparadas
        $sql = "SELECT id_usuario, nombre, email, rol FROM usuarios WHERE id_usuario = :id";
        $stmt = $this->conexion->prepare($sql);
        $stmt->bindValue(':id', $id, PDO::PARAM_INT);
        $stmt->execute();

        $resultado = $stmt->fetch();
        return $resultado !== false ? $resultado : null;
    }
}
