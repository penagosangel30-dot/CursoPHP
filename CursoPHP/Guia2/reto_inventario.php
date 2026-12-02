<?php

declare(strict_types=1);

$categoria = (object) [
    "id" => 101,
    "nombre" => "Hospedaje Ejecutivo",
    "impuesto" => 0.19
];

$inventario = [
    [
        "sku" => "SERV-001",
        "nombre" => "Habitación Suite Vista al Río",
        "precioBase" => 250000.00,
        "activo" => true
    ],
    [
        "sku" => "SERV-002",
        "nombre" => "Pasadía Campestre Familiar",
        "precioBase" => 85000.00,
        "activo" => true
    ]
];

$precioFinalItem = $inventario[0]["precioBase"] * (1 + $categoria->impuesto);

echo "<h1>SISTEMA DE GESTIÓN DE SERVICIOS - GIRARDOT</h1>";
echo "<strong>Categoría:</strong> {$categoria->nombre} (ID: {$categoria->id})<br>";
echo "<hr>";

echo "<h3>Ficha del Producto Principal</h3>";
echo "SKU: " . $inventario[0]["sku"] . "<br>";
echo "Servicio: " . $inventario[0]["nombre"] . "<br>";
echo "Precio Base: $" . number_format($inventario[0]["precioBase"]) . " COP<br>";
echo "Precio Con IVA (" . ($categoria->impuesto * 100) . "%): $" . number_format($precioFinalItem) . " COP<br>";
echo "Estado: " . ($inventario[0]["activo"] ? "DISPONIBLE EN SISTEMA" : "AGOTADO") . "<br>";

?>