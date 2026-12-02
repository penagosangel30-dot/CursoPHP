<?php
// ============================================================
// CÓDIGO IMPERATIVO O TÉCNICA DE CÓDIGO ESPAGUETI
// Archivo: 01_codigo_imperativo.php
// ============================================================

// 1. Declaración de variables de tipo objeto (StdClass genérico)
$automovil1 = (object)["marca" => "Toyota", "modelo" => "Corolla"];
$automovil2 = (object)["marca" => "Hyundai", "modelo" => "Accent Vision"];

// 2. Definición de función global con parámetro
function mostrar($automovil) {
    echo "<p>Hola, soy un $automovil->marca modelo $automovil->modelo</p>";
}

// 3. Invocación o ejecución de la función reemplazando el parámetro
mostrar($automovil1);
mostrar($automovil2);
?>
