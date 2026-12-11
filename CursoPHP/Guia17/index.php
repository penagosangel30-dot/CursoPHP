<?php

declare(strict_types=1);

// Búfer de salida: permite las redirecciones (header) que se hacen desde las vistas
// (registro y edición con patrón PRG, y SessionGuard::proteger()).
ob_start();

// Los errores se registran en logs/app.log y no se muestran al usuario
ini_set('log_errors', '1');
ini_set('error_log', __DIR__ . '/logs/app.log');

// Importar helper.php
require_once 'views/helpers.php';

// Importar los modelos //
require_once 'config/Database.php';
require_once 'models/Conexion.php';
require_once 'models/CategoriaModel.php';
require_once 'models/Enlaces.php';
require_once 'models/ProductoModel.php';
require_once 'models/ProveedorModel.php';
require_once 'models/UsuarioModel.php';

require_once 'middleware/SessionGuard.php';

require_once 'controllers/FormularioController.php';
require_once 'controllers/AuthController.php';
require_once 'controllers/UsuarioController.php';
require_once 'controllers/ProductoController.php';
require_once 'controllers/CategoriaController.php';
require_once 'controllers/ProveedorController.php';
require_once 'controllers/PaginasController.php';

//Importamos RouterController.php//
require_once 'controllers/RouterController.php';

// Se inicia (o reanuda) la sesión para que el menú y el router sepan si hay un usuario autenticado
\App\Middleware\SessionGuard::iniciarSesion();

// Guía 15: el router atiende las acciones (validarLogin, salir/logout, borrar) antes de pintar la plantilla
\App\Controllers\RouterController::dispatch();

$app = new \App\Controllers\FormularioController();
$app->cargarPlantilla();
