# Guía 14 – Borrado y Actualización Dinámica en la Arquitectura MVC con PHP 8.x

Programa ADSO (228118) – SENA. Incluye todo lo de las guías 10 a 13 y completa el CRUD
(CREATE, READ, UPDATE y DELETE lógico) de usuarios.

## ⚠️ Antes de ejecutar: ajustar la tabla usuarios (paso 1 de la guía)

Si su base `cursophp_adso` viene de las guías 11 a 13, ejecute **una sola vez** en MySQL Workbench:

```sql
USE cursophp_adso;
ALTER TABLE usuarios ADD COLUMN activo TINYINT(1) NOT NULL DEFAULT 1;
```

(Está en `docs/actualizar_tabla_guia14.sql`.) Si la base es nueva, `database.sql` ya crea la columna.
Para comprobarlo abra `tests/prueba_conexion.php`: debe decir que la tabla tiene la columna `activo`.

## Cambios de la Guía 13 (incluidos)

| Archivo | Cambio |
|---|---|
| `controllers/UsuarioController.php` | Nuevo controlador del CRUD: `registrarUsuario()` (trasladado de FormularioController) y `listarUsuarios()` |
| `views/helpers.php` | Función `Views\e()` con `htmlspecialchars(..., ENT_QUOTES \| ENT_SUBSTITUTE, 'UTF-8')` |
| `models/UsuarioModel.php` | `obtenerTodosUsuarios()` con `fetchAll(PDO::FETCH_ASSOC)` |
| `views/modules/usuarios.php` | Tabla con `foreach (...): ... endforeach;` y `e()` en cada campo |
| `index.php` | Importa `views/helpers.php` y `controllers/UsuarioController.php` |

## Cambios de la Guía 14

| Paso | Archivo | Cambio |
|---|---|---|
| 1 | Base de datos | Columna `activo TINYINT(1) NOT NULL DEFAULT 1` |
| 2 | `UsuarioModel::obtenerTodosUsuarios()` | `WHERE activo = 1` |
| 3, 5 | `UsuarioModel::obtenerUsuarioPorId(int $id)` | `SELECT ... WHERE id = :id AND activo = 1` |
| 4 | `UsuarioModel::obtenerPorEmail()` | `AND activo = 1` (un usuario eliminado ya no puede iniciar sesión) |
| 6 | `UsuarioModel::actualizarUsuario(int $id, array $datos)` | `UPDATE usuarios SET usuario, email WHERE id` |
| 7 | `UsuarioModel::eliminarUsuario(int $id)` | **Soft Delete**: `UPDATE usuarios SET activo = 0 WHERE id = :id` |
| 8–11 | `UsuarioController` | `obtenerUsuarioPorId()`, `actualizarUsuario()`, `eliminarUsuario()` |
| 12 | `models/Enlaces.php` | Rutas `editar` y `borrar` |
| 14 | `views/modules/editar.php` | Formulario de actualización en dos fases con `<input type="hidden" name="id">` |
| 15 | `views/modules/usuarios.php` | `onclick="return confirm('¿Está seguro de eliminar este usuario?');"` en Eliminar |
| 16 | `controllers/FormularioController.php` | Acción `borrar`: llama a `UsuarioController::eliminarUsuario($id)` y redirige al listado |
| 18 | `docs/uml/diagrama_componentes_crud.puml` | Diagrama de Componentes UML (Gráfica 18) |

Métodos finales (Gráficas 12 y 13):

- **UsuarioModel:** `registrarUsuarioModel()`, `obtenerPorEmail()`, `obtenerTodosUsuarios()`, `obtenerUsuarioPorId()`, `actualizarUsuario()`, `eliminarUsuario()` ← Soft Delete
- **UsuarioController:** `registrarUsuario()`, `listarUsuarios()`, `obtenerUsuarioPorId()`, `actualizarUsuario()`, `eliminarUsuario()`

## Estructura del proyecto

```
guia_14/
├── config/Database.php
├── controllers/ AuthController.php, FormularioController.php, UsuarioController.php, PaginasController.php
├── middleware/SessionGuard.php
├── models/ Conexion.php, Enlaces.php, UsuarioModel.php
├── views/
│   ├── modules/ dashboard, editar (nuevo), error404, login, nav, registro, usuarios, ok, perfil, ...
│   ├── partials/ header.php, footer.php
│   ├── helpers.php
│   └── template.php
├── docs/
│   ├── actualizar_tabla_guia14.sql
│   ├── prueba_xss.sql
│   └── uml/ diagrama_actividades_usuarios.puml (G13), diagrama_paquetes.puml (G13),
│            diagrama_componentes_crud.puml (G14)
├── logs/app.log
├── tests/prueba_conexion.php
├── database.sql
└── index.php
```

## Pruebas (paso 17)

1. Inicie sesión con `demo@sena.edu.co` y entre a **Usuarios**.
2. **Editar:** el formulario se precarga con los datos (GET). Al guardar (POST) vuelve al listado con
   "Usuario actualizado correctamente".
3. **Eliminar:** aparece la confirmación. Al aceptar, el usuario desaparece del listado, pero en la base
   sigue existiendo con `activo = 0` (verifíquelo en Workbench con `SELECT * FROM usuarios;`).
   Un usuario eliminado ya no puede iniciar sesión.
4. Para reactivar un usuario: `UPDATE usuarios SET activo = 1 WHERE id = X;`

## Seguridad agregada (además del código de la guía)

- `borrar` exige sesión iniciada (`SessionGuard::proteger()`); en la guía cualquiera podía borrar con la URL.
- Los `id` se validan con `filter_input(..., FILTER_VALIDATE_INT)` (GET y campo oculto POST).
- Antes de actualizar se comprueba que el usuario exista y esté activo, y el `UPDATE` incluye `AND activo = 1`.
- No se permite eliminar el propio usuario con la sesión abierta.
- Actualizar usa PRG (redirección al listado) igual que el registro, para que F5 no reenvíe el formulario.
- Se corrigieron errores de la guía: ruta `editar.*hp` → `editar.php` y el mensaje de log de `eliminarUsuario`.
- Con borrado lógico, el usuario y el correo de un registro eliminado siguen ocupados (UNIQUE):
  no se pueden volver a registrar hasta reactivarlo.

## Conexión a la base de datos

Configurada para el MySQL Server 8.0 (Workbench) en `localhost:3306`, base `cursophp_adso`
(`models/Conexion.php` y `config/Database.php`). **Quite la contraseña antes de compartir o subir el proyecto a GitHub.**
