<?php

use App\Middleware\SessionGuard;

// Vista privada: requiere sesión activa
SessionGuard::proteger();

?>
<section class="contenido-modulo">
    <h2>Usuarios</h2>
    <p>Listado de usuarios registrados en el sistema.</p>

    <div class="tabla-contenedor">
        <table class="tabla">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Usuario</th>
                    <th>Correo electrónico</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td colspan="4" class="tabla-vacia">
                        El listado completo (lectura de todos los registros) se implementará en la siguiente guía.
                    </td>
                </tr>
            </tbody>
        </table>
    </div>
</section>
