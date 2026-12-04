<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Models\UsuarioModel;
use App\Middleware\SessionGuard;

class AuthController
{
    private UsuarioModel $usuarioModel;

    public function __construct()
    {
        $this->usuarioModel = new UsuarioModel();
    }

    // Metodo para procesar la solicitud de ingreso del usuario

    public function login(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: index.php?action=login');
            exit();
        }

        $email = filter_input(INPUT_POST, 'email', FILTER_VALIDATE_EMAIL);
        $password = $_POST['password'] ?? '';
        if (!is_string($password)) {
            $password = '';
        }
        if (!$email || empty($password)) {
            header('Location: index.php?action=login&error=empty_fields');
            exit();
        }

        // Consultar el usuario a traves del modelo
        $usuario = $this->usuarioModel->obtenerPorEmail($email);

        // Verificar la contraseña hash del usuario
        if ($usuario && password_verify($password, $usuario['password'])) {
            // Inicia una sesion segura
            SessionGuard::iniciarSesion();
            session_regenerate_id(true);
            $_SESSION['user_id'] = $usuario['id'];
            $_SESSION['user_name'] = $usuario['usuario'];
            $_SESSION['user_email'] = $usuario['email'];
            $_SESSION['is_logged'] = true;

            // Se redirecciona al área privada
            header('Location: index.php?action=dashboard');
            exit();
        }
        // Si las credenciales son inválidas se redirecciona con error
        header('Location: index.php?action=login&error=invalid_credentials');
        exit();
    }

    // Metodo para finalizar la sesión del usuario de forma segura
    public function logout(): void
    {
        SessionGuard::iniciarSesion();

        // Se elimina o limpia el arreglo de sesión
        $_SESSION = [];

        // Se elimina la cookie de sesión en el cliente
        if (ini_get("session.use_cookies")) {
            $params = session_get_cookie_params();
            setcookie(
                session_name(),
                '',
                time() - 42000,
                $params["path"],
                $params["domain"],
                $params["secure"],
                $params["httponly"]
            );
        }
        // Se destruye la sesión en el servidor
        session_destroy();
        header('Location: index.php?action=login&status=logged_out');
        exit();
    }
}
