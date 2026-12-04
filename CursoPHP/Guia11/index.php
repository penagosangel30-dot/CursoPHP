<?php

declare(strict_types=1);

// Búfer de salida: permite ejecutar header('Location: ...') (patrón PRG)
// desde la vista registro.php aunque la plantilla ya haya escrito HTML.
ob_start();

// Carga manual de clases (en la Guía 2 se implementará Composer / Autoload PSR-4)
require_once 'config/Database.php';
require_once 'models/Conexion.php';
require_once 'models/Enlaces.php';
require_once 'controllers/FormularioController.php';
require_once 'controllers/PaginasController.php';
require_once 'models/UsuarioModel.php';

$app = new \App\Controllers\FormularioController();
$app->cargarPlantilla();
