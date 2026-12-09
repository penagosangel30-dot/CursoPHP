<?php

declare(strict_types=1);

namespace App\Middleware;

class SessionGuard
{
    // Metodo para Iniciar la sesión de forma segura si no se ha iniciado.

    public static function iniciarSesion(): void
    {
        if (session_status() === PHP_SESSION_NONE) {
            // Cookie de sesión no accesible desde JavaScript y no enviada desde otros sitios
            session_set_cookie_params(['httponly' => true, 'samesite' => 'Lax']);
            session_start();
        }
    }

    //Metodo para verificar que el usuario tenga una sesión.
    // Si no se redirige al login si no está autorizado.

    public static function proteger(): void
    {
        self::iniciarSesion();

        if (empty($_SESSION['is_logged']) || $_SESSION['is_logged'] !== true) {
            header('Location: index.php?action=login&error=unauthorized');
            exit();
        }

        // Las vistas privadas no se guardan en la caché del navegador:
        // tras cerrar sesión, el botón "Atrás" no vuelve a mostrar datos sensibles.
        header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');
        header('Pragma: no-cache');
        header('Expires: 0');
    }
}
