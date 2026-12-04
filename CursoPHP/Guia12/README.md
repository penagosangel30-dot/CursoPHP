# Guía 12 – Lectura Puntual (READ), Autenticación de Usuarios y Control de Sesiones en MVC con PHP 8.x

Programa ADSO (228118) – SENA. Continúa el proyecto de las guías 10 y 11.

## Estructura del proyecto

```
guia_12/
├── config/
│   └── Database.php              # Clase Config\Database (conectar(): PDO con excepción)
├── controllers/
│   ├── FormularioController.php  # + acciones validarLogin y salir/logout
│   ├── AuthController.php        # login() y logout()
│   └── PaginasController.php     # Página activa del menú
├── models/
│   ├── Conexion.php              # Clase base PDO
│   ├── Enlaces.php               # Lista blanca (+ login y dashboard)
│   └── UsuarioModel.php          # + obtenerPorEmail(): array|false (SELECT ... WHERE + fetch())
├── middleware/
│   └── SessionGuard.php          # iniciarSesion() y proteger()
├── views/
│   ├── modules/
│   │   ├── login.php             # Formulario de ingreso + alertas
│   │   ├── dashboard.php         # Vista privada (protegida con SessionGuard)
│   │   ├── registro.php, ok.php  # Guía 11 (CREATE)
│   │   ├── usuarios.php, perfil.php   # Vistas privadas
│   │   ├── nav.php, inicio.php, contacto.php, ingreso.php, salir.php, error404.php
│   ├── partials/
│   │   ├── header.php
│   │   └── footer.php
│   └── template.php
├── public/css/estilos.css, public/js/app.js
├── logs/
│   └── app.log                   # Registro de errores (error_log)
├── docs/uml/
│   ├── diagrama_arquitectura.puml      # Gráfica 1
│   └── diagrama_secuencia_login.puml   # Gráfica 2 (Diagrama de Secuencia)
├── tests/prueba_conexion.php     # Prueba de conexión, obtenerPorEmail() y password_verify()
├── database.sql                  # Tabla usuarios + usuario de prueba
└── index.php                     # Front Controller
```

## Instrucciones de ejecución

1. Iniciar Apache y MySQL (XAMPP, WAMP, Laragon).
2. Ejecutar `database.sql` (crea la tabla si no existe e inserta el usuario de prueba).
3. Copiar `guia_12` en `htdocs` y abrir `http://localhost/guia_12/index.php?action=login`,
   o desde la carpeta del proyecto ejecutar `php -S localhost:8000` y abrir
   `http://localhost:8000/index.php?action=login`.

**Usuario de prueba:** `demo@sena.edu.co` / `PasswordDemo2026!`
(también sirven los usuarios registrados en la Guía 11).

## Pruebas de laboratorio (sección 3.3.5)

| Prueba | Pasos | Resultado esperado |
|---|---|---|
| 1. Login fallido | Correo inexistente o contraseña incorrecta | Alerta "Credenciales incorrectas" |
| 2. Login exitoso | `demo@sena.edu.co` / `PasswordDemo2026!` | Dashboard con el ID de sesión |
| 3. Acceso directo | Ventana privada → `index.php?action=dashboard` | Redirige al login con "Acceso denegado" |
| 4. Logout seguro | "Cerrar Sesión Segura" y luego botón Atrás | `$_SESSION` vacío, cookie eliminada, el dashboard no vuelve a mostrarse |

## Notas sobre el código de la guía

- La redirección por campos vacíos usaba `login?error=empty_fields`; se corrigió a `login&error=empty_fields`
  y se agregó su mensaje en `login.php`.
- El enlace "Cerrar Sesión Segura" del dashboard apunta a `action=logout` y el menú a `action=salir`;
  `FormularioController` atiende las dos.
- La guía menciona la base `curso_php_mvc`, pero `Conexion.php` (que usa el modelo) apunta a `cursophp_adso`.
  Se dejó `cursophp_adso` en ambos archivos para conservar los usuarios de la Guía 11.
- `SessionGuard::proteger()` envía encabezados `Cache-Control: no-store` para que el botón Atrás
  no muestre la vista privada después de cerrar sesión (Prueba 4).
- `index.php` inicia la sesión al comienzo (para que el menú muestre "Login" o "Cerrar sesión")
  y usa `ob_start()` para que las redirecciones funcionen desde las vistas.
