<?php

declare(strict_types=1);

function procesarPedido(array $productos, float $descuento): float {
    $total = 0;

    foreach ($productos as $producto) {
        $total += $producto["precio"] * $producto["cantidad"];
    }

    $total = $total - ($total * $descuento);

    return $total;
}

$productos = [
    [
        "nombre" => "Celular",
        "precio" => 100000,
        "cantidad" => 1
    ],
    [
        "nombre" => "Pantalla",
        "precio" => 400000,
        "cantidad" => 1
    ],
    [
        "nombre" => "Portatil",
        "precio" => 800000,
        "cantidad" => 1
    ]
];

$descuento = 0.10;

$totalPagar = procesarPedido($productos, $descuento);

echo "<h1>FACTURA DE COMPRA</h1>";

foreach ($productos as $producto) {
    echo "Producto: " . $producto["nombre"] . "<br>";
    echo "Precio: $" . number_format($producto["precio"], 0, ',', '.') . "<br>";
    echo "Cantidad: " . $producto["cantidad"] . "<br><hr>";
}

echo "Descuento: " . ($descuento * 100) . "%<br>";
echo "<h3>Total a pagar: $" . number_format($totalPagar, 0, ',', '.') . "</h3>";

?>
