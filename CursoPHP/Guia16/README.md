# Guía 16 – Gestión de Relaciones Uno a Muchos (1:N) en Arquitectura MVC con PHP 8.x

Programa ADSO (228118) – SENA. Continúa el proyecto de las guías 10 a 15 (misma base `cursophp_adso`).
Caso de estudio: **Categorías (1) → Productos (N)**.

## Base de datos (paso 3.3.1)

Ejecute en MySQL Workbench `docs/guia16_categorias_productos.sql` (crea las tablas solo si no existen):

- `categorias` (tabla padre): `id`, `nombre` UNIQUE, `descripcion`, `estado`, `created_at`.
- `productos` (tabla hija): `id`, `categoria_id`, `codigo` UNIQUE, `nombre`, `precio`, `stock`, `estado`, `created_at`
  con `CONSTRAINT fk_productos_categorias FOREIGN KEY (categoria_id) REFERENCES categorias(id) ON DELETE RESTRICT ON UPDATE CASCADE`.

`database.sql` (base nueva) ya incluye estas tablas.

## Archivos nuevos y modificados

| Archivo | Contenido |
|---|---|
| `models/CategoriaModel.php` | `registrarCategoriaModel()` (retorna `'ok'`, `'duplicado'` o `'error'`) y `obtenerCategoriasModel()` (categorías activas) |
| `models/ProductoModel.php` | `registrarProductoModel()` y `listarProductosConCategoriasModel()` con **INNER JOIN** |
| `controllers/CategoriaController.php` | `registrarCategoriaController()` y `listarCategoriasActController()` |
| `controllers/ProductoController.php` | `mostrarFormularioCrear()` (usa **CategoriaModel** para el select), `registrarProductoController()` y `listarProductosConCategoriasController()` |
| `views/modules/categoria_registrar.php` | Formulario de categorías + tabla de categorías activas |
| `views/modules/producto_registrar.php` | Formulario con **`<select>` dinámico** alimentado desde `categorias` |
| `views/modules/producto_listado.php` | Inventario con el **nombre** de la categoría (INNER JOIN) |
| `views/modules/nav.php` | Enlaces **Productos** y **Categorías** |
| `models/Enlaces.php` | Rutas `categoria_registrar`, `producto_registrar` y `productos` (listado) |
| `index.php` | Importa `CategoriaModel`, `ProductoModel`, `CategoriaController` y `ProductoController` |
| `docs/uml/g16_diagrama_clases.puml` | Diagrama de Clases y Asociación UML (Gráfica 3) |
| `docs/uml/g16_entidad_relacion.puml` | Diagrama Entidad-Relación categorías 1:N productos |

## Rutas

| URL | Vista |
|---|---|
| `index.php?action=categoria_registrar` | Registrar y ver categorías |
| `index.php?action=producto_registrar` | Registrar producto (select dinámico) |
| `index.php?action=productos` | Inventario de productos (INNER JOIN) |

Las tres requieren sesión iniciada (`SessionGuard::proteger()`).

## Pruebas

1. Inicie sesión y entre a **Categorías**: registre, por ejemplo, *Bebidas* y *Snacks*.
2. Entre a **Productos**: el `<select>` muestra las categorías registradas. Registre un producto.
3. El inventario muestra el nombre de la categoría (no el número).
4. Integridad referencial: en Workbench, `DELETE FROM categorias WHERE id = 1;` con productos asociados
   responde **Error 1451 (SQLSTATE 23000)** por `ON DELETE RESTRICT`.

## Ajustes respecto al código de la guía

- `ProductoModel` usa el namespace `App\Models` (la guía escribe `Models` y el controlador lo importa con alias).
- El método del listado se llama `listarProductosConCategoriasModel()` en modelo y controlador
  (la guía usa `listarTodasCategoriasModel` en el modelo y otro nombre en el controlador).
- `registrarCategoriaModel()` retorna una cadena: el controlador compara `=== 'ok'`
  (con `if ($respuesta)` la cadena `'error'` también se mostraba como "registrada").
- Se creó la ruta `productos` (listado), a la que redirige el registro de productos (`action=productos&msg=creado`).
- La vista de categorías decía "Registrar Nuevo Producto" / "Guardar Producto": se corrigió a "Categoría".
- Validación en el servidor de categoría, código, nombre, precio y stock; mensajes de error cuando el código
  está repetido o la categoría no existe (SQLSTATE 23000); el formulario conserva los datos si falla.
- Patrón PRG (redirección) al registrar categorías, igual que en productos.
- Los nombres de los archivos siguen el código de la guía (`producto_registrar.php`, `producto_listado.php`);
  en la Gráfica 4 aparecen como `productos_crear.php` y `productos_listado.php`.

## Conexión

MySQL Server 8.0 (Workbench) en `localhost:3306`, base `cursophp_adso` (`models/Conexion.php` y `config/Database.php`).
**Quite la contraseña antes de compartir o subir el proyecto a GitHub.**
