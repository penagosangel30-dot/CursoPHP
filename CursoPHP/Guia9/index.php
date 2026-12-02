<?php
declare(strict_types=1);

/**
 * ARCHIVO: index.php
 * DESCRIPCION: Controlador Frontal / unico punto de acceso
 */

// Requerimos los archivos del controlador y del modelo
require_once "controllers/controller.php";
require_once "models/model.php";

// Instanciamos el controlador principal
$mvc = new MVCController();

// Ejecutamos la función que despliega la plantilla base
$mvc->plantilla();
?>
