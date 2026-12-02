<?php

$verduras = [
    "verdura1" => "lechuga",
    "verdura2" => "tomate"
];

$frutas = [
    "fruta1" => "pera",
    "fruta2" => "manzana"
];

$frutas = (object)$frutas;

echo "Verdura: " . $verduras["verdura1"] . "<br>";
echo "Fruta: " . $frutas->fruta1 . "<br>";

var_dump($verduras);
var_dump($frutas);

?>