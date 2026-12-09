# Guía 13 – Lectura Multirregistro (READ), Iteración Dinámica en Vistas y Desinfección de Datos en MVC con PHP 8.x

Programa ADSO (228118) – SENA. Continúa el proyecto de las guías 10, 11 y 12.

## Cambios de la Guía 13

| Paso | Archivo | Cambio |
|---|---|---|
| 1 | `controllers/UsuarioController.php` | Nuevo controlador. Recibe `registrarUsuario()` (antes `registrarUsuarioController()` de FormularioController) y agrega `listarUsuarios()` |
| 2 | `views/modules/registro.php` | Llama a `\App\Controllers\UsuarioController::registrarUsuario();` |
| 3 | `index.php` | `require_once 'controllers/UsuarioController.php';` |
| 5 | `views/helpers.php` | Función `Views\e()` con `htmlspecialchars($value, ENT_QUOTES \| ENT_SUBSTITUTE, 'UTF-8')` |
| 6 | `models/UsuarioModel.php` | Método `obtenerTodosUsuarios(): array` con `prepare()` + `fetchAll(PDO::FETCH_ASSOC)` |
| 7 | `views/modules/usuarios.php` | Tabla con sintaxis alternativa `foreach (...): ... endforeach;` y `e()` en cada campo |
| 8 | `index.php` | `require_once 'views/helpers.php';` |

`FormularioController` queda solo con la navegación (`cargarPlantilla()` y `traerPaginaController()`),
`AuthController` con la autenticación y `UsuarioController` con el CRUD de usuarios (Gráfica 7).

## Estructura del proyecto

```
guia_13/
├── config/Database.php
├── controllers/
│   ├── AuthController.php
│   ├── FormularioController.php
│   ├── UsuarioController.php      ← nuevo
│   └── PaginasController.php
├── middleware/SessionGuard.php
├── models/
│   ├── Conexion.php
│   ├── Enlaces.php
│   └── UsuarioModel.php           ← + obtenerTodosUsuarios()
├── views/
│   ├── modules/ (dashboard, error404, login, nav, registro, usuarios, ...)
│   ├── partials/ (header, footer)
│   ├── helpers.php                ← nuevo
│   └── template.php
├── docs/
│   ├── prueba_xss.sql             # Registros de prueba con etiquetas HTML/script
│   └── uml/
│       ├── diagrama_actividades_usuarios.puml   # Gráfica 1
│       └── diagrama_paquetes.puml               # Gráfica 2
├── logs/app.log
├── tests/prueba_conexion.php      # Conexión, fetch(), fetchAll() y e()
├── database.sql
└── index.php
```

## Conexión a la base de datos

`models/Conexion.php` y `config/Database.php` están configurados para el **MySQL Server 8.0
(MySQL Workbench)** en `localhost:3306`, base `cursophp_adso`.
Si lo ejecuta en otro computador (por ejemplo XAMPP con root sin contraseña), cambie `$port` y `$password`
en esos dos archivos. **Quite la contraseña antes de compartir o subir el proyecto.**

## Ejecución y pruebas (paso 9 de la guía)

1. Ejecute `database.sql` si la base no existe.
2. Abra `index.php?action=login`, ingrese con `demo@sena.edu.co` y vaya a **Usuarios**.
3. Prueba XSS: ejecute `docs/prueba_xss.sql` (o registre desde el formulario un usuario llamado
   `<b>Usuario Prueba</b>`). En la tabla debe verse el texto literal `<b>Usuario Prueba</b>`, sin negrita,
   y en el inspector del navegador debe aparecer `&lt;b&gt;Usuario Prueba&lt;/b&gt;`.
   El registro `<script>alert('Aviso de Seguridad');</script>` no debe mostrar ninguna alerta.

> Nota: el ejemplo de la guía `<b onmouseover="alert('Prueba XSS')">Usuario Prueba</b>` tiene 54 caracteres
> y la columna `usuario` admite 50, por eso se usan `<b>Usuario Prueba</b>` y el `<script>` de la sección 3.1.

## Notas

- `usuarios.php` conserva `SessionGuard::proteger()` de la Guía 12: el listado (con correos) solo se ve con sesión iniciada.
- `registrarUsuario()` conserva la validación con `filter_input()` y la redirección PRG a `ok` de la Guía 11.
- `obtenerTodosUsuarios()` reutiliza la conexión `$pdo` para el `prepare()` (la guía llama `conectar()` dos veces).
- Los enlaces **Editar** y **Eliminar** apuntan a `action=editar` y `action=borrar`, que se implementan en las siguientes guías.
