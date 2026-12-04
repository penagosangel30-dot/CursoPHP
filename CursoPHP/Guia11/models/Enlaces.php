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
            'inicio'   => 'views/modules/inicio.php',
            'ingreso'  => 'views/modules/ingreso.php',
            'registro' => 'views/modules/registro.php',
            'usuarios' => 'views/modules/usuarios.php',
            'salir'    => 'views/modules/salir.php',
            'contacto' => 'views/modules/contacto.php',
            'perfil'   => 'views/modules/perfil.php', // Guía 10 - Taller 8.3 - Ejercicio 2
            'ok'       => 'views/modules/ok.php',     // Guía 11 - Confirmación de registro (PRG)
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
