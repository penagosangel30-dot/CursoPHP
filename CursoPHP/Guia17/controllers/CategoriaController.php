<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Models\CategoriaModel;

class CategoriaController
{
    public static function registrarCategoriaController(): void
    {
        if (!isset($_POST['nombre'])) {
            return;
        }

        $datos = [
            'nombre'      => trim((string) filter_input(INPUT_POST, 'nombre', FILTER_UNSAFE_RAW)),
            'descripcion' => trim((string) filter_input(INPUT_POST, 'descripcion', FILTER_UNSAFE_RAW)),
        ];

        if ($datos['nombre'] === '' || mb_strlen($datos['nombre']) > 100) {
            echo '<div class="alerta alerta-error">El nombre de la categoría es obligatorio (máximo 100 caracteres).</div>';
            return;
        }

        $categoriaModel = new CategoriaModel();

        $respuesta = $categoriaModel->registrarCategoriaModel('categorias', $datos);

        // El modelo retorna 'ok' | 'duplicado' | 'error' (una cadena no vacía siempre es "verdadera")
        if ($respuesta === 'ok') {
            // PRG: evita registrar la misma categoría otra vez al presionar F5
            header('Location: index.php?action=categoria_registrar&msg=creada');
            exit();
        } elseif ($respuesta === 'duplicado') {
            echo '
            <div class="alerta alerta-error">
                Ya existe una categoría con ese nombre.
            </div>';
        } else {
            echo '
            <div class="alerta alerta-error">
                Error al registrar la categoría.
            </div>';
        }
    }

    // Categorías activas (para el listado y el <select> de productos)
    public static function listarCategoriasActController(): array
    {
        $categoriaModel = new CategoriaModel();

        return $categoriaModel->obtenerCategoriasModel();
    }

}
