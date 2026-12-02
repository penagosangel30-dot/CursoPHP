<?php

declare(strict_types=1);

function calcularIVA(float $monto, float $tasa = 0.19): float {
    return $monto * $tasa;
}

function formatearMoneda(float $cantidad): string {
    return "$" . number_format($cantidad);
}

$monto = 200000;

$iva = calcularIVA($monto);

echo "Monto: " . formatearMoneda($monto) . "<br>";
echo "IVA: " . formatearMoneda($iva) . "<br>";
echo "Total: " . formatearMoneda($monto + $iva);

?>
