<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Models\UsuarioModel;

/**
 * Controlador del CRUD de usuarios (Crear, Leer, Actualizar y Eliminar).
 * Se separa de FormularioController para evitar el "Controlador Dios" (Guía 13).
 */
class UsuarioController
{
    // CREATE - Método trasladado desde FormularioController (Guía 13)
    public static function registrarUsuario(): void
    {
        if (!isset($_POST['usuario'])) {
            return;
        }

        // 1. Desinfección inicial de las entradas con filter_input()
        $usuario  = trim((string) filter_input(INPUT_POST, 'usuario', FILTER_UNSAFE_RAW));
        $email    = trim((string) filter_input(INPUT_POST, 'email', FILTER_SANITIZE_EMAIL));
        $password = (string) filter_input(INPUT_POST, 'password', FILTER_UNSAFE_RAW);

        // 2. Validación de campos requeridos y formato
        if ($usuario === '' || $email === '' || $password === '') {
            echo '<div class="alerta alerta-error">Todos los campos son obligatorios.</div>';
            return;
        }

        $errorFormato = self::validarUsuarioEmail($usuario, $email);
        if ($errorFormato !== null) {
            echo '<div class="alerta alerta-error">' . $errorFormato . '</div>';
            return;
        }

        // 3. Empaquetado de datos y cifrado de la contraseña con password_hash()
        $datos = [
            'usuario'  => $usuario,
            'email'    => $email,
            'password' => password_hash($password, PASSWORD_DEFAULT),
        ];

        // 4. Envío de los datos al Modelo
        $respuesta = UsuarioModel::registrarUsuarioModel('usuarios', $datos);

        if ($respuesta) {
            // 5. Patrón PRG (Post/Redirect/Get): evita el reenvío del formulario con F5
            header('Location: index.php?action=ok');
            exit();
        } else {
            echo '<div class="alerta alerta-error">
                    Error al registrar el usuario. Verifique que el usuario o el correo no estén registrados.
                  </div>';
        }
    }

    // READ (multirregistro) - Guía 13
    public static function listarUsuarios(): array
    {
        $usuarioModel = new UsuarioModel();
        return $usuarioModel->obtenerTodosUsuarios();
    }

    //Metodo para obtener un Usuario Por su Id (READ puntual - precarga del formulario)
    public static function obtenerUsuarioPorId(int $id): array | false
    {
        $usuarioModel = new UsuarioModel();
        return $usuarioModel->obtenerUsuarioPorId($id);
    }

    // Metodo para ejecutar actualizar un usuario (UPDATE - fase 2: guardado vía POST):
    public static function actualizarUsuario(): void
    {
        if (isset($_POST['id'])) {
            // Validación estricta del identificador recibido en el campo oculto
            $id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
            if ($id === false || $id === null) {
                echo '<div class="alerta alerta-error">Identificador de usuario no válido.</div>';
                return;
            }

            $datos = [
                'usuario' => trim((string) filter_input(INPUT_POST, 'usuario', FILTER_UNSAFE_RAW)),
                'email'   => trim((string) filter_input(INPUT_POST, 'email', FILTER_SANITIZE_EMAIL)),
            ];

            if ($datos['usuario'] === '' || $datos['email'] === '') {
                echo '<div class="alerta alerta-error">Todos los campos son obligatorios.</div>';
                return;
            }

            $errorFormato = self::validarUsuarioEmail($datos['usuario'], $datos['email']);
            if ($errorFormato !== null) {
                echo '<div class="alerta alerta-error">' . $errorFormato . '</div>';
                return;
            }

            $usuarioModel = new UsuarioModel();

            // Evita "actualizar" un id inexistente o eliminado (manipulación del campo oculto)
            if ($usuarioModel->obtenerUsuarioPorId($id) === false) {
                echo '<div class="alerta alerta-error">Usuario no encontrado.</div>';
                return;
            }

            $respuesta = $usuarioModel->actualizarUsuario($id, $datos);

            if ($respuesta) {
                // PRG: vuelve al listado con el mensaje de confirmación
                header('Location: index.php?action=usuarios&status=actualizado');
                exit();
            } else {
                echo '<div class="alerta alerta-error">
                        Error al actualizar el usuario. Verifique que el usuario o el correo no pertenezcan a otro registro.
                      </div>';
            }
        }
    }

    // Metodo para eliminar un usuario (DELETE lógico - Soft Delete):
    public static function eliminarUsuario(int $id): bool
    {
        $usuarioModel = new UsuarioModel();
        return $usuarioModel->eliminarUsuario($id);
    }

    // Reglas comunes de formato para registrar y actualizar (longitudes de la tabla usuarios)
    private static function validarUsuarioEmail(string $usuario, string $email): ?string
    {
        if (mb_strlen($usuario) > 50) {
            return 'El usuario no puede tener más de 50 caracteres.';
        }

        if (filter_var($email, FILTER_VALIDATE_EMAIL) === false || mb_strlen($email) > 100) {
            return 'El correo electrónico no es válido.';
        }

        return null;
    }
}
