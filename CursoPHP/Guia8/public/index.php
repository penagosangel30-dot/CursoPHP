<?php
// public/index.php (Front Controller: única puerta de entrada de la aplicación)
declare(strict_types=1);

use App\Controllers\EmpresaController;
use App\Controllers\UsuarioController;

require_once __DIR__ . '/../config/Conexion.php';
require_once __DIR__ . '/../models/UsuarioModel.php';
require_once __DIR__ . '/../models/EmpresaModel.php';
require_once __DIR__ . '/../controllers/UsuarioController.php';
require_once __DIR__ . '/../controllers/EmpresaController.php';

// Enrutamiento: la acción llega por la URL (index.php?action=...)
$action = $_GET['action'] ?? 'inicio';
$esPost = $_SERVER['REQUEST_METHOD'] === 'POST';

try {
    if ($action === 'consulta') {
        // Ejercicio 3: formulario con primer filtro (JavaScript)
        require __DIR__ . '/../views/formulario_busqueda.php';
    } elseif ($action === 'buscar' && $esPost) {
        // Ejercicios 1 y 2: controlador (segundo filtro) y modelo (PDO)
        $controlador = new UsuarioController();
        $controlador->procesarSolicitud();
    } elseif ($action === 'empresas') {
        // Reto 3.4.2: registro de empresas clientes
        $controlador = new EmpresaController();
        $controlador->mostrarFormulario();
    } elseif ($action === 'registrar' && $esPost) {
        $controlador = new EmpresaController();
        $controlador->registrar();
    } else {
        // Cualquier otra acción lleva al inicio
        require __DIR__ . '/../views/inicio.php';
    }
} catch (PDOException $e) {
    // El detalle técnico quedó en el log; aquí solo se muestra un mensaje general
    $mensajeError = $e->getMessage();
    require __DIR__ . '/../views/error.php';
}
