<?php

require_once 'clases/Automovil.php';

$automovil1 = new Automovil("Toyota", "Corolla");

$automovil2 = new Automovil("Hyundai", "Accent Vision");

$automovil3 = new Automovil("Mazda", "Mazda 2");

echo "<h2>GESTIÓN DE VEHÍCULOS</h2>";

$automovil1->mostrar();
$automovil2->mostrar();
$automovil3->mostrar();

?>
