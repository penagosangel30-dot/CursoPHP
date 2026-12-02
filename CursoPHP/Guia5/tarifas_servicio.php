<?php

function calcularTarifa(string $dia, int $peticiones): float {

    $tarifa = 0.10;

    if ($dia == "sabado") {
        $tarifa = $tarifa * 0.80;
    } elseif ($dia == "domingo") {
        $tarifa = $tarifa * 0.50;
    }

    $total = $peticiones * $tarifa;

    if ($peticiones > 1000) {
        $total = $total * 0.95;
    }

    return $total;
}

$dia = "domingo";
$peticiones = 1600;

$total = calcularTarifa($dia, $peticiones);

echo "<h2>FACTURACIÓN DEL SERVICIO WEB</h2>";
echo "Día: " . $dia . "<br>";
echo "Peticiones: " . $peticiones . "<br>";
echo "Total a pagar: $" . number_format($total, 2);

?>
