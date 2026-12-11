<?php

declare(strict_types=1);

namespace App\Models;

use PDO;
use PDOException;

class Conexion
{
    protected string $host = 'localhost';
    protected string $port = '3306';
    protected string $dbName = 'cursophp_adso';
    protected string $user = 'root';
    protected string $password = '';
    protected string $charset = 'utf8mb4';

    public function conectar(): ?PDO
    {
        try {
            $conexion = "mysql:host={$this->host};port={$this->port};dbname={$this->dbName};charset={$this->charset}";
            $opciones = [
                PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES   => false,
            ];

            return new PDO($conexion, $this->user, $this->password, $opciones);
        }
        catch (PDOException $e) {

            die("Error de conexión PDO: " . $e->getMessage());
            //En Produccion se deja este codigo//
            //error_log("Error de conexión a la base de datos: " . $e->getMessage());
            return null;
        }
    }
}
