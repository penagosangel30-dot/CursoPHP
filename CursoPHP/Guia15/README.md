# Guía 15 – Ajuste del Proyecto con la Arquitectura MVC (Refactorización Fase 1)

Programa ADSO (228118) – SENA. Continúa el proyecto de las guías 10 a 14
(CRUD completo de usuarios con autenticación, sesiones y borrado lógico).

## Refactorización aplicada

### 4.1 Nuevo `controllers/RouterController.php`

`RouterController::dispatch()` interpreta las acciones de la aplicación y las delega:

| Acción | Delegado a |
|---|---|
| `validarLogin` | `(new AuthController())->login()` |
| `salir` / `logout` | `(new AuthController())->logout()` |
| `borrar` | `SessionGuard::proteger()` + `UsuarioController::eliminarUsuario($id)` y redirección al listado |

Se llama en `index.php` **antes** de cargar la plantilla:

```php
//Importamos RouterController.php//
require_once 'controllers/RouterController.php';

\App\Controllers\RouterController::dispatch();

$app = new \App\Controllers\FormularioController();
$app->cargarPlantilla();
```

Como se ejecuta antes de escribir HTML, las redirecciones de estas acciones salen limpias (sin cuerpo HTML).

### 4.1.3 `FormularioController` limpio

Solo conserva `cargarPlantilla()` y `traerPaginaController()` (cargar plantilla y resolver vistas).

### 4.2 Principio de Responsabilidad Única (SRP)

| Componente | Responsabilidad |
|---|---|
| FormularioController | Gestionar vistas y navegación |
| UsuarioController | Gestionar CRUD de usuarios |
| AuthController | Gestionar autenticación |
| RouterController | Gestionar acciones de la aplicación |
| UsuarioModel | Acceso a datos de usuarios |
| SessionGuard | Controlar acceso a rutas protegidas |

## Diagramas (docs/uml)

| Archivo | Guía | Gráfica |
|---|---|---|
| `g15_arquitectura_refactorizada.puml` | 15 | 7 – Arquitectura MVC Refactorizada |
| `g15_estructura_fisica.puml` | 15 | 8 – Estructura Física Refactorizada |
| `g15_flujo_solicitud.puml` | 15 | 9 – Flujo de Solicitud Refactorizado |
| `g15_secuencia_soft_delete.puml` | 15 | 10 – Secuencia de Soft Delete (actualizado) |
| `g15_diagrama_clases.puml` | 15 | 11 – Diagrama de Clases Refactorizado |
| `g14_componentes_crud.puml` | 14 | 18 – Componentes CRUD completo |
| `g13_actividades_usuarios.puml`, `g13_paquetes.puml` | 13 | 1 y 2 |

Se pueden ver en https://www.plantuml.com/plantuml o con la extensión PlantUML de VS Code.

## Estructura del proyecto

```
guia_15/
├── config/Database.php
├── controllers/
│   ├── RouterController.php      ← nuevo (Guía 15)
│   ├── FormularioController.php  ← limpio (solo vistas)
│   ├── UsuarioController.php
│   ├── AuthController.php
│   └── PaginasController.php     (página activa del menú)
├── middleware/SessionGuard.php
├── models/ Conexion.php, Enlaces.php, UsuarioModel.php
├── views/
│   ├── modules/ nav, registro, login, dashboard, usuarios, editar, error404, ok, perfil, ...
│   ├── partials/ header.php, footer.php
│   ├── helpers.php
│   └── template.php
├── docs/ (SQL de apoyo y diagramas UML)
├── logs/app.log
├── tests/prueba_conexion.php
├── database.sql
└── index.php
```

## Base de datos

- Base nueva: ejecute `database.sql` (ya incluye la columna `activo`).
- Base de las guías 11 a 13: ejecute una vez `docs/actualizar_tabla_guia14.sql`
  (`ALTER TABLE usuarios ADD COLUMN activo TINYINT(1) NOT NULL DEFAULT 1;`).
- Conexión configurada para MySQL Server 8.0 (Workbench) en `localhost:3306` en `models/Conexion.php`
  y `config/Database.php`. **Quite la contraseña antes de compartir o subir el proyecto a GitHub.**

## Pruebas de regresión realizadas (la funcionalidad se conserva)

Navegación y lista blanca (404), registro con PRG y duplicados, login correcto / incorrecto / vacío,
dashboard protegido, listado, edición, borrado lógico (sin sesión, propio usuario, id inválido, id válido),
usuario eliminado sin acceso al login, `logout` y `salir`.
