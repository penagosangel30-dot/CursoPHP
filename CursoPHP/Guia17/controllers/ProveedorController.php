<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Models\ProveedorModel;

class ProveedorController
{
    public static function registrarProveedorController(): void
    {
        if (!isset($_POST['nit'])) {
            return;
        }

        $datos = self::datosFormulario();

        $error = self::validar($datos);
        if ($error !== null) {
            echo '<div class="alerta alerta-error">' . $error . '</div>';
            return;
        }

        $proveedorModel = new ProveedorModel();
        $respuesta = $proveedorModel->registrarProveedorModel($datos);

        if ($respuesta) {
            // PRG: evita registrar el mismo proveedor otra vez al presionar F5
            header('Location: index.php?action=proveedor_registrar&msg=ok');
            exit();
        } else {
            echo '
            <div class="alerta alerta-error">
                Error al registrar proveedor. Verifique que el NIT no esté registrado.
            </div>';
        }
    }

    public static function listarProveedoresController(): array
    {
        $proveedorModel = new ProveedorModel();
        return $proveedorModel->obtenerTodosProveedoresModel();
    }

    public static function obtenerProveedorPorIdController(int $id): array|false
    {

        $proveedorModel = new ProveedorModel();

        return $proveedorModel->obtenerProveedorPorIdModel($id);
    }

    public static function actualizarProveedorController(): void
    {
        if (!isset($_POST['id'])) {
            return;
        }

        $id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
        if (!is_int($id)) {
            echo '<div class="alerta alerta-error">Identificador de proveedor no válido.</div>';
            return;
        }

        $datos = self::datosFormulario();

        $error = self::validar($datos);
        if ($error !== null) {
            echo '<div class="alerta alerta-error">' . $error . '</div>';
            return;
        }

        $proveedorModel = new ProveedorModel();

        if ($proveedorModel->obtenerProveedorPorIdModel($id) === false) {
            echo '<div class="alerta alerta-error">Proveedor no encontrado.</div>';
            return;
        }

        $respuesta = $proveedorModel->actualizarProveedorModel($id, $datos);

        if ($respuesta) {
            // PRG: vuelve al listado con el mensaje de confirmación
            header('Location: index.php?action=proveedor_listado&msg=updated');
            exit();
        } else {
            echo '
            <div class="alerta alerta-error">
                Error al actualizar proveedor. Verifique que el NIT no pertenezca a otro proveedor.
            </div>';
        }
    }

    public static function eliminarProveedorController(int $id): bool {

        $proveedorModel = new ProveedorModel();
        return $proveedorModel->eliminarProveedorModel($id);
    }

    // Lee los campos del formulario como texto (un arreglo enviado a propósito queda vacío)
    private static function datosFormulario(): array
    {
        return [
            'nit'          => trim((string) filter_input(INPUT_POST, 'nit', FILTER_UNSAFE_RAW)),
            'razon_social' => trim((string) filter_input(INPUT_POST, 'razon_social', FILTER_UNSAFE_RAW)),
            'telefono'     => trim((string) filter_input(INPUT_POST, 'telefono', FILTER_UNSAFE_RAW)),
            'email'        => trim((string) filter_input(INPUT_POST, 'email', FILTER_UNSAFE_RAW)),
        ];
    }

    // Validación del lado del servidor según las columnas de la tabla proveedores
    private static function validar(array $datos): ?string
    {
        if ($datos['nit'] === '' || mb_strlen($datos['nit']) > 20) {
            return 'El NIT es obligatorio (máximo 20 caracteres).';
        }
        if ($datos['razon_social'] === '' || mb_strlen($datos['razon_social']) > 150) {
            return 'La razón social es obligatoria (máximo 150 caracteres).';
        }
        if (mb_strlen($datos['telefono']) > 20) {
            return 'El teléfono admite máximo 20 caracteres.';
        }
        if ($datos['email'] !== '' && (filter_var($datos['email'], FILTER_VALIDATE_EMAIL) === false || mb_strlen($datos['email']) > 100)) {
            return 'El correo electrónico no es válido.';
        }
        return null;
    }
}
