<?php
declare(strict_types=1);

interface LoggerInterface {
    public function log(string $mensaje): void;
}

class FileLogger implements LoggerInterface {

    public function log(string $mensaje): void {

        $archivo = __DIR__ . "/registros.log";

        file_put_contents($archivo, $mensaje . PHP_EOL, FILE_APPEND);

    }
}

class ConsoleLogger implements LoggerInterface {

    public function log(string $mensaje): void {

        echo "[CONSOLA] " . $mensaje . "<br>";

    }
}

class DatabaseLogger implements LoggerInterface {

    public function log(string $mensaje): void {

        echo "[BASE DE DATOS] Registro guardado: " . $mensaje . "<br>";

    }
}

function procesarLogs(array $loggers, string $mensaje): void {

    foreach ($loggers as $logger) {

        $logger->log($mensaje);

    }
}

$loggers = [
    new FileLogger(),
    new ConsoleLogger(),
    new DatabaseLogger()
];

echo "<h2>SISTEMA DE REGISTRO DE LOGS</h2>";

procesarLogs($loggers, "Usuario inició sesión correctamente.");

?>
