<?php

declare(strict_types=1);

namespace App\Models;

class Enlaces
{
    public static function obtenerRutaModulo(string $enlace): string
    {
        // Lista blanca (whitelist): solo estas vistas se pueden incluir.
        // Evita ataques de inclusión local de archivos (LFI) y Path Traversal.
        $vistasPermitidas = [
            'inicio'    => 'views/modules/inicio.php',
            'ingreso'   => 'views/modules/ingreso.php',
            'registro'  => 'views/modules/registro.php',
            'usuarios'  => 'views/modules/usuarios.php',
            'login'     => 'views/modules/login.php',     // Guía 12
            'dashboard' => 'views/modules/dashboard.php', // Guía 12 (vista privada)
            'editar'    => 'views/modules/editar.php',    // Guía 14 (UPDATE en dos fases)
            'borrar'    => 'views/modules/usuarios.php',  // Guía 14 (desde la Guía 15 lo atiende RouterController)
            'producto_registrar'  => 'views/modules/producto_registrar.php',  // Guía 16 (select dinámico)
            'productos'           => 'views/modules/producto_listado.php',    // Guía 16 (INNER JOIN)
            'categoria_registrar' => 'views/modules/categoria_registrar.php', // Guía 16
            'salir'     => 'views/modules/salir.php',
            'contacto'  => 'views/modules/contacto.php',
            'perfil'    => 'views/modules/perfil.php',    // Guía 10 - Taller 8.3 - Ejercicio 2
            'ok'        => 'views/modules/ok.php',        // Guía 11 - Confirmación de registro (PRG)
        ];

        if (array_key_exists($enlace, $vistasPermitidas)) {
            $modulo = $vistasPermitidas[$enlace];
            if (file_exists($modulo)) {
                return $modulo;
            }
        }

        if ($enlace === 'index' || $enlace === '') {
            return 'views/modules/registro.php';
        }

        return 'views/modules/error404.php';
    }
}
