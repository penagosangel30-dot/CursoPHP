<?php

declare(strict_types=1);

// Carga manual de clases (en la Guía 2 se implementará Composer / Autoload PSR-4)
require_once 'config/Database.php';
require_once 'models/Conexion.php';
require_once 'models/Enlaces.php';
require_once 'controllers/FormularioController.php';
require_once 'controllers/PaginasController.php';

$app = new \App\Controllers\FormularioController();
$app->cargarPlantilla();
