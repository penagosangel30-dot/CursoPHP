<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Middleware\SessionGuard;

/**
 * Guía 15 - Refactorización Fase 1.
 * Interpreta las acciones de la aplicación (las que no muestran una vista):
 * validarLogin, salir/logout, borrar (usuarios) y, desde la Guía 17, proveedor_borrar y producto_borrar
 * y las delega al controlador adecuado. Se ejecuta en index.php ANTES de
 * cargar la plantilla, por eso las redirecciones ocurren sin haber enviado HTML.
 */
class RouterController
{
    public static function dispatch(): void
    {
        $action = $_GET['action'] ?? '';

        switch ($action) {

            case 'validarLogin':

                (new AuthController())->login();

                break;

            case 'salir':
            case 'logout': // enlace "Cerrar Sesión Segura" del dashboard

                (new AuthController())->logout();

                break;

            case 'borrar':

                // Solo un usuario autenticado puede eliminar registros
                SessionGuard::proteger();

                // Validación estricta del identificador recibido por GET
                $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
                $id = is_int($id) ? $id : 0;

                $estado = '';

                if ($id > 0 && $id === (int) ($_SESSION['user_id'] ?? 0)) {
                    // Evita que el usuario elimine su propia cuenta con la sesión abierta
                    $estado = '&error=propio';
                } elseif ($id > 0) {

                    $estado = UsuarioController::eliminarUsuario(
                        $id
                    ) ? '&status=eliminado' : '&error=eliminar';
                }

                header('Location: index.php?action=usuarios' . $estado);

                exit;

            case 'proveedor_borrar': // Guía 17

                SessionGuard::proteger();

                $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);

                $estado = '';
                if (is_int($id)) {

                    $estado = ProveedorController::eliminarProveedorController($id) ? '&msg=deleted' : '&msg=error';
                }

                header(
                    'Location: index.php?action=proveedor_listado' . $estado
                );

                exit();

            case 'producto_borrar': // Guía 17

                SessionGuard::proteger();

                $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);

                $estado = '';
                if (is_int($id)) {

                    $productoController = new ProductoController();
                    $estado = $productoController->eliminarProductoController($id) ? '&msg=deleted' : '&msg=error';
                }

                header(
                    'Location:index.php?action=producto_listado' . $estado
                );

                exit;
        }
    }
}
