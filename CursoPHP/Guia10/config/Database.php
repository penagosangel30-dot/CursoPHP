<?php

declare(strict_types=1);

namespace App\Config;

use PDO;
use PDOException;

/**
 * Clase de conexión PDO con patrón Singleton (estática).
 * Garantiza una única conexión a la base de datos durante la petición.
 */
final class Database
{
    private const HOST = 'localhost';
    private const DB_NAME = 'cursophp_adso';
    private const USER = 'root';
    private const PASSWORD = '';
    private const CHARSET = 'utf8mb4';

    private static ?PDO $instancia = null;

    // Constructor privado: no se puede instanciar con "new"
    private function __construct()
    {
    }

    // Se impide la clonación del Singleton
    private function __clone()
    {
    }

    public static function getConexion(): ?PDO
    {
        if (self::$instancia === null) {
            try {
                $dsn = 'mysql:host=' . self::HOST . ';dbname=' . self::DB_NAME . ';charset=' . self::CHARSET;
                $opciones = [
                    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                    PDO::ATTR_EMULATE_PREPARES   => false,
                ];

                self::$instancia = new PDO($dsn, self::USER, self::PASSWORD, $opciones);
            } catch (PDOException $e) {
                // Se registra el error en el log del servidor; no se muestra al usuario
                error_log('Error de conexión (Database): ' . $e->getMessage());
                return null;
            }
        }

        return self::$instancia;
    }
}
