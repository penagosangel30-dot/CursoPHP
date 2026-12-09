<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Models\Enlaces;
use App\Middleware\SessionGuard;
//Adicionar AuthController
use App\Controllers\AuthController;
use App\Controllers\UsuarioController;

// Controlador de navegación: carga la plantilla y resuelve las vistas.
// (El CRUD de usuarios está en UsuarioController - Guías 13 y 14)
class FormularioController
{
    public function cargarPlantilla(): void
    {
        include dirname(__DIR__) . '/views/template.php';
    }

    public function traerPaginaController(): void
    {
        $action = $_GET['action'] ?? 'index';
        if (!is_string($action)) {
            // Ej.: index.php?action[]=x  -> se trata como ruta inválida (404)
            $action = 'no_valida';
        }

        // Acciones para hacer login o salir //
        if ($action === 'validarLogin') {
            $auth = new AuthController();
            $auth->login();
            return;
        }

        // 'logout' es el enlace "Cerrar Sesión Segura" del dashboard; 'salir' el del menú
        if ($action === 'salir' || $action === 'logout') {
            $auth = new AuthController();
            $auth->logout();
            return;
        }

        ///ELIMINAR USUARIO (Guía 14 - Borrado lógico) ///
        if ($action === 'borrar') {

            // Solo un usuario autenticado puede eliminar registros
            SessionGuard::proteger();

            // Validación estricta del identificador recibido por GET
            $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
            $id = is_int($id) ? $id : 0;

            if ($id > 0 && $id === (int) ($_SESSION['user_id'] ?? 0)) {
                // Evita que el usuario elimine su propia cuenta mientras tiene la sesión abierta
                header('Location: index.php?action=usuarios&error=propio');
                exit();
            }

            $estado = '';
            if ($id > 0) {
                $estado = UsuarioController::eliminarUsuario($id) ? '&status=eliminado' : '&error=eliminar';
            }

            header(
                'Location: index.php?action=usuarios' . $estado
            );

            exit();
        }

        $respuesta = Enlaces::obtenerRutaModulo($action);
        $rutaModulo = dirname(__DIR__) . DIRECTORY_SEPARATOR . $respuesta;

        include $rutaModulo;
    }
}
