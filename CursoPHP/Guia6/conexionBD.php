<?php
declare(strict_types=1);

class ConexionBD {
    private string $host;

    public function __construct(string $host) {
        $this->host = $host;
        echo "[CONEXIÓN] Conectado a {$this->host}\n";
    }

    public function __destruct() {
        echo "[DESTRUCTOR] Liberando recurso y cerrando conexión con {$this->host}\n";
    }
}

function procesarTransaccion(): void {
    $db = new ConexionBD("localhost");
}

procesarTransaccion();
echo "[SISTEMA] Fin del script.\n";
?>
