<?php

declare(strict_types=1);

$verduras = [
    "verdura1" => "lechuga",
    "verdura2" => "cebolla"
];

echo "Esto es una variable arreglo con propiedades: $verduras[verdura1] <br>";

$frutas = (object) [
    "fruta1" => "pera",
    "fruta2" => "manzana"
];

echo "Esto es una variable objeto: $frutas->fruta1 <br>";

?>