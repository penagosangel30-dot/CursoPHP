<?php

declare(strict_types=1);

function bienvenida(string $nombre): void {
    echo "BIENVENIDO " . $nombre . "<br>";
}

function calcularEdad(int $anioNacimiento): int {
    return (int)date("Y") - $anioNacimiento;
}

bienvenida("Angel Esteban Penagos Lozano");

$edad = calcularEdad(2006);

echo "Edad: " . $edad . " años";

?>
