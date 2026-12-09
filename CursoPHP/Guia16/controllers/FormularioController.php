<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Models\Enlaces;

// Guía 15: solo gestiona vistas y navegación (cargar plantilla y resolver vistas).
// Las acciones (validarLogin, salir, borrar) las atiende RouterController.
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

        $respuesta = Enlaces::obtenerRutaModulo($action);
        $rutaModulo = dirname(__DIR__) . DIRECTORY_SEPARATOR . $respuesta;

        include $rutaModulo;
    }
}
