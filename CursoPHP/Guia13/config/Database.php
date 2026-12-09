<?php

declare(strict_types=1);

namespace Config;

use PDO;
use PDOException;

class Database
{
    private string $host = 'localhost';
    // Puerto de MySQL: 3306 = MySQL Server 8.0 (el de MySQL Workbench, servicio MySQL80)
    private string $port = '3306';
    // La guía escribe 'curso_php_mvc'; se usa 'cursophp_adso' para que coincida
    // con models/Conexion.php y con los usuarios registrados en la Guía 11.
    private string $dbName = 'cursophp_adso';
    private string $username = 'root';
    private string $password = 'ranger2026'; // Contraseña de root de MySQL Workbench (quítela antes de compartir el proyecto)
    private string $charset = 'utf8mb4';

    public function conectar(): PDO
    {
        $conexion = "mysql:host={$this->host};port={$this->port};dbname={$this->dbName};charset={$this->charset}";
        $opciones = [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false
        ];

        try {
            return new PDO($conexion, $this->username, $this->password, $opciones);
        } catch (PDOException $e) {
            error_log("Error de Conexión: " . $e->getMessage());
            throw new PDOException("No fue posible establecer la conexión con la base de datos.");
        }
    }
}
