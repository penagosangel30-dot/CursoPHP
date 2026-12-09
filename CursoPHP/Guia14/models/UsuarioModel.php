<?php

declare(strict_types=1);

namespace App\Models;

use PDO;
use PDOException;

require_once __DIR__ . '/Conexion.php';

class UsuarioModel extends Conexion
{
    /**
     * Registra un nuevo usuario en la base de datos utilizando sentencias preparadas.
     * (La columna "activo" toma su valor por defecto: 1)
     *
     * @param string $tabla Nombre de la tabla
     * @param array $datos Arreglo asociativo con las claves 'usuario', 'password', 'email'
     * @return bool Retorna true si la inserción fue exitosa, false en caso contrario
     */
    public static function registrarUsuarioModel(string $tabla, array $datos): bool {
        try {
            $instanciaConexion = new self();
            $pdo = $instanciaConexion->conectar();

            $sql = "INSERT INTO {$tabla} (usuario, password, email) VALUES (:usuario, :password, :email)";
            $stmt = $pdo->prepare($sql);

            // Vinculación explícita de parámetros por referencia con su tipo de dato PDO
            $stmt->bindParam(':usuario', $datos['usuario'], PDO::PARAM_STR);
            $stmt->bindParam(':password', $datos['password'], PDO::PARAM_STR);
            $stmt->bindParam(':email', $datos['email'], PDO::PARAM_STR);

            return $stmt->execute();
        } catch (PDOException $e) {
            // Manejo de violaciones de clave única (duplicados) o errores de consulta
            error_log("Error en UsuarioModel::registrarUsuarioModel - " . $e->getMessage());
            return false;
        }
    }

    //Busca un usuario por su correo electrónico (Lectura Puntual READ)
    //Retorna un arreglo asociativo con los datos o false si no existe.
    // Guía 14: solo usuarios activos (un usuario eliminado ya no puede iniciar sesión)

    public function obtenerPorEmail(string $email): array | false
    {
        $sql = "SELECT id, usuario, email, password FROM usuarios WHERE email = :email AND activo = 1 LIMIT 1";
        $stmt = $this->conectar()->prepare($sql);
        $stmt->bindParam(':email', $email, PDO::PARAM_STR);
        $stmt->execute();
        // fetch() extrae únicamente un registro puntual
        return $stmt->fetch();
    }

    // Metodo para obtener todos los usuarios registrados.
    // Guía 14: solo usuarios activos (Soft Delete)
    public function obtenerTodosUsuarios(): array
    {
        try {
            $pdo = $this->conectar();

            if ($pdo === null) {
                return [];
            }

            $sql = "SELECT id, usuario, email, fecha_registro FROM usuarios WHERE activo = 1 ORDER BY id DESC";
            $stmt = $pdo->prepare($sql);
            $stmt->execute();
            // fetchAll con FETCH_ASSOC retorna matriz asociativa pura
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            error_log("Error en UsuarioModel::obtenerTodosUsuarios: " . $e->getMessage());
            return [];
        }
    }

    //metodo para consultar usuario por ID (solo usuarios activos)
    public function obtenerUsuarioPorId(int $id): array|false
    {
        try {
            $pdo = $this->conectar();

            if ($pdo === null) {
                return false;
            }

            $sql = "SELECT id, usuario, email FROM usuarios WHERE id = :id AND activo = 1";
            $stmt = $pdo->prepare($sql);
            $stmt->bindParam(":id", $id, PDO::PARAM_INT);
            $stmt->execute();
            //Retornamos el usuario con el id enviado.
            return $stmt->fetch();
        } catch (PDOException $e) {
            error_log("Error en UsuarioModel::obtenerUsuarioPorId(): " . $e->getMessage());
            return false;
        }
    }

    //Metodo para actualizar el usuario:
    public function actualizarUsuario(int $id, array $datos): bool
    {
        try {
            $pdo = $this->conectar();

            if ($pdo === null) {
                return false;
            }

            // "AND activo = 1": un usuario eliminado (borrado lógico) no se puede modificar
            $sql = "UPDATE usuarios SET usuario = :usuario, email = :email WHERE id = :id AND activo = 1";
            $stmt = $pdo->prepare($sql);
            $stmt->bindParam(':id', $id, PDO::PARAM_INT);
            $stmt->bindParam(':usuario', $datos['usuario'], PDO::PARAM_STR);
            $stmt->bindParam(':email', $datos['email'], PDO::PARAM_STR);

            return $stmt->execute();
        } catch (PDOException $e) {
            // Ej.: el nuevo usuario o correo ya pertenece a otro registro (clave UNIQUE)
            error_log("Error en UsuarioModel::actualizarUsuario: " . $e->getMessage());
            return false;
        }
    }

    //Metodo para eliminar usuario con DELETE SOFT:
    public function eliminarUsuario(int $id): bool
    {
        try {
            $pdo = $this->conectar();

            if ($pdo === null) {
                return false;
            }

            // Borrado lógico: el registro se conserva en la BD para auditoría
            $sql = "UPDATE usuarios SET activo = 0 WHERE id = :id";
            $stmt = $pdo->prepare($sql);
            $stmt->bindParam(':id', $id, PDO::PARAM_INT);

            return $stmt->execute();

        } catch (PDOException $e) {
            error_log("Error en UsuarioModel::eliminarUsuario: " . $e->getMessage());
            return false;
        }
    }
}
