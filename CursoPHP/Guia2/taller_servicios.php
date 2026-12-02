<?php

declare(strict_types=1);

$nombreEmpresa = "Hotel Girardot";
$anioFundacion = 2015;

$servicio = [
    "nombre" => "Hospedaje Ejecutivo",
    "precio" => 250000,
    "disponible" => true,
    "categoria" => "Turismo"
];

$servicioObj = (object) $servicio;

echo "<h2>Ficha Técnica del Servicio</h2>";
echo "Empresa: $nombreEmpresa <br>";
echo "Año de fundación: $anioFundacion <br>";
echo "Nombre del servicio: $servicioObj->nombre <br>";
echo "Precio: $" . number_format($servicioObj->precio = 250000) . "<br>";
echo "Disponible: " . ($servicioObj->disponible ? "Sí" : "No") . "<br>";
echo "Categoría: $servicioObj->categoria <br>";

?>