<?php

declare(strict_types=1);

namespace App\Models;

use PDO;
use PDOException;

class Conexion
{
    private string $host = 'localhost';
    // Puerto de MySQL: 3306 = MySQL Server 8.0 (el de MySQL Workbench, servicio MySQL80)
    private string $port = '3306';
    private string $dbName = 'cursophp_adso';
    private string $user = 'root';
    private string $password = 'ranger2026'; // Contraseña de root de MySQL Workbench (quítela antes de compartir el proyecto)
    private string $charset = 'utf8mb4';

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
