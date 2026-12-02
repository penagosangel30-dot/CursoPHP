<?php
declare(strict_types=1);

abstract class CuentaBancaria {

    private string $numeroCuenta;
    private float $saldo;
    private string $titular;

    public function __construct(string $numeroCuenta, float $saldo, string $titular) {

        if (empty($numeroCuenta) || empty($titular)) {
            throw new InvalidArgumentException("Los datos no pueden estar vacíos.");
        }

        if ($saldo < 0) {
            throw new InvalidArgumentException("El saldo no puede ser negativo.");
        }

        $this->numeroCuenta = $numeroCuenta;
        $this->saldo = $saldo;
        $this->titular = $titular;
    }

    public function depositar(float $monto): void {

        if ($monto <= 0) {
            throw new InvalidArgumentException("El depósito debe ser mayor a cero.");
        }

        $this->saldo += $monto;
    }

    protected function obtenerSaldo(): float {
        return $this->saldo;
    }

    protected function actualizarSaldo(float $nuevoSaldo): void {
        $this->saldo = $nuevoSaldo;
    }

    public function consultarSaldo(): float {
        return $this->saldo;
    }

    abstract public function retirar(float $monto): void;
}

class CuentaAhorros extends CuentaBancaria {

    public function aplicarInteresMensual(): void {

        $interes = $this->obtenerSaldo() * 0.005;

        $this->actualizarSaldo($this->obtenerSaldo() + $interes);
    }

    public function retirar(float $monto): void {

        if ($monto <= 0) {
            throw new InvalidArgumentException("El retiro debe ser mayor a cero.");
        }

        if ($monto > $this->obtenerSaldo()) {
            throw new Exception("Saldo insuficiente.");
        }

        $this->actualizarSaldo($this->obtenerSaldo() - $monto);
    }
}

class CuentaCorriente extends CuentaBancaria {

    public function retirar(float $monto): void {

        if ($monto <= 0) {
            throw new InvalidArgumentException("El retiro debe ser mayor a cero.");
        }

        if (($this->obtenerSaldo() - $monto) < -500000) {
            throw new Exception("Límite de sobregiro excedido.");
        }

        $this->actualizarSaldo($this->obtenerSaldo() - $monto);
    }
}

$cuenta1 = new CuentaAhorros("AH-001", 1000000, "Carlos Gómez");
$cuenta2 = new CuentaCorriente("CC-001", 300000, "Ana López");

$cuenta1->depositar(200000);
$cuenta1->retirar(100000);
$cuenta1->aplicarInteresMensual();

$cuenta2->depositar(100000);
$cuenta2->retirar(800000);

echo "<h2>SISTEMA DE GESTIÓN BANCARIA</h2>";
echo "Saldo cuenta de ahorros: $" . number_format($cuenta1->consultarSaldo(), 0, ',', '.') . "<br>";
echo "Saldo cuenta corriente: $" . number_format($cuenta2->consultarSaldo(), 0, ',', '.') . "<br>";

?>
