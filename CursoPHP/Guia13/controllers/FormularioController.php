<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Models\Enlaces;
//Adicionar AuthController
use App\Controllers\AuthController;

// Controlador de navegación: carga la plantilla y resuelve las vistas públicas.
// (El registro de usuarios se trasladó a UsuarioController - Guía 13)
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

        $respuesta = Enlaces::obtenerRutaModulo($action);
        $rutaModulo = dirname(__DIR__) . DIRECTORY_SEPARATOR . $respuesta;

        include $rutaModulo;
    }
}
