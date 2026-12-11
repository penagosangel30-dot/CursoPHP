<?php

declare(strict_types=1);

namespace App\Controllers;

/**
 * Controlador de navegación.
 * Identifica la página solicitada (parámetro GET "action") para que el
 * menú modular (nav.php) pueda resaltar el enlace activo.
 * La validación de la ruta del módulo la hace el modelo Enlaces (lista blanca).
 */
class PaginasController
{
    public static function paginaActual(): string
    {
        $action = $_GET['action'] ?? 'index';

        // Si no es un texto simple (por ejemplo, un arreglo), no hay página activa
        if (!is_string($action)) {
            return '';
        }

        // Página por defecto (igual que en Enlaces::obtenerRutaModulo)
        if ($action === '' || $action === 'index') {
            return 'registro';
        }

        return $action;
    }

    public static function claseActiva(string $pagina): string
    {
        return self::paginaActual() === $pagina ? 'activo' : '';
    }
}
