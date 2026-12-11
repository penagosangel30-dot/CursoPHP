<?php

declare(strict_types=1);

namespace Config;

use PDO;
use PDOException;

class Database
{
    private string $host = 'localhost';
    private string $port = '3306';
    private string $dbName = 'cursophp_adso';
    private string $username = 'root';
    private string $password = ''; 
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
