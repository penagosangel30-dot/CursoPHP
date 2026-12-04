<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Models\Enlaces;
use App\Models\UsuarioModel;
//Adicionar AuthController
use App\Controllers\AuthController;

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

    //ADICIONAR EL METODO registrarUsuarioController (Guía 11)
    public static function registrarUsuarioController(): void {
        if (!isset($_POST['usuario'])) {
            return;
        }

        // 1. Desinfección inicial de las entradas con filter_input()
        $usuario  = trim((string) filter_input(INPUT_POST, 'usuario', FILTER_UNSAFE_RAW));
        $email    = trim((string) filter_input(INPUT_POST, 'email', FILTER_SANITIZE_EMAIL));
        $password = (string) filter_input(INPUT_POST, 'password', FILTER_UNSAFE_RAW);

        // 2. Validación de campos requeridos y formato
        if ($usuario === '' || $email === '' || $password === '') {
            echo '
        <div class="alerta alerta-error">
            Todos los campos son obligatorios.
        </div>';
            return;
        }

        if (mb_strlen($usuario) > 50) {
            echo '
        <div class="alerta alerta-error">
            El usuario no puede tener más de 50 caracteres.
        </div>';
            return;
        }

        if (filter_var($email, FILTER_VALIDATE_EMAIL) === false || mb_strlen($email) > 100) {
            echo '
        <div class="alerta alerta-error">
            El correo electrónico no es válido.
        </div>';
            return;
        }

        // 3. Empaquetado de datos y cifrado de la contraseña con password_hash()
        $datos = [
            'usuario' => $usuario,
            'email' => $email,
            'password' => password_hash($password, PASSWORD_DEFAULT)
        ];

        // 4. Envío de los datos al Modelo
        $respuesta = UsuarioModel::registrarUsuarioModel('usuarios', $datos);

        if ($respuesta) {

            // 5. Patrón PRG (Post/Redirect/Get): evita el reenvío del formulario con F5
            header('Location: index.php?action=ok');
            exit();
        } else {

            echo '
        <div class="alerta alerta-error">
            Error al registrar el usuario. Verifique que el usuario o el correo no estén registrados.
        </div>';
        }
    }
}
