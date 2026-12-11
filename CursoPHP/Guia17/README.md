# Guía 17 – Relaciones Muchos a Muchos (N:M) con Tabla Pivote en Arquitectura MVC con PHP 8.x

Programa ADSO (228118) – SENA. Continúa el proyecto de las guías 10 a 16 (misma base `cursophp_adso`).
Caso de estudio: **Productos (N) ↔ Proveedores (M)** a través de la tabla pivote **`producto_proveedor`**,
con **transacciones PDO** (`beginTransaction()`, `commit()`, `rollBack()`) y checkboxes `proveedores[]`.

## 1. Crear las tablas en MySQL Workbench (paso 3.3.1)

Requisito: las tablas `categorias` y `productos` de la Guía 16 ya deben existir.

1. Abra Workbench → conexión **Local instance MySQL80** → *File › Open SQL Script…*
2. Abra **`docs/guia17_proveedores_pivote.sql`** y ejecútelo con el rayo ⚡ (*Execute*).
   Crea `proveedores` y `producto_proveedor` (solo si no existen) y al final muestra las dos llaves foráneas.
3. (Opcional) Ejecute **`docs/guia17_datos_ejemplo.sql`**: 4 proveedores y 19 asignaciones a los productos
   de la Guía 16. No duplica si se ejecuta otra vez.
4. Actualice el panel *Schemas* (🔄) y verá las 4 tablas: `categorias`, `productos`, `producto_proveedor`, `proveedores`.

### ⚠️ Por qué el script cambia una línea de la Gráfica 6

En la Gráfica 6 la columna `producto_id` es `INT UNSIGNED`, pero `productos.id` (Guía 16) es `INT` con signo.
MySQL exige que la columna de una llave foránea tenga **exactamente el mismo tipo** que la columna referenciada,
y con el script literal Workbench responde:

```
Error Code: 3780. Referencing column 'producto_id' and referenced column 'id'
in foreign key constraint 'fk_pp_producto' are incompatible.
```

Por eso el script usa `producto_id INT NOT NULL` (igual que en la Gráfica 2) y `proveedor_id INT UNSIGNED NOT NULL`
(porque `proveedores.id` sí es `INT UNSIGNED`).

`database.sql` (base nueva desde cero) ya incluye las 5 tablas de las guías 10 a 17.

## 2. Llevar el proyecto a otro computador

1. Copie la carpeta en `htdocs` y encienda **Apache** y **MySQL**.
2. En `models/Conexion.php` y `config/Database.php` ajuste `$port` (normalmente `3306`) y `$password`.
3. Abra **`instalar.php`** en el navegador (por ejemplo `http://localhost/php/guia_17/guia_17/instalar.php`).
   Crea la base, todas las tablas, el usuario demo y los datos de ejemplo de las guías 16 y 17. No borra nada.
4. Ingrese con `demo@sena.edu.co` / `PasswordDemo2026!`.

Errores frecuentes: **[2002]** MySQL apagado o puerto distinto · **[1045]** contraseña incorrecta.

## 3. Archivos nuevos y modificados

| Archivo | Contenido |
|---|---|
| `docs/guia17_proveedores_pivote.sql` | Tablas `proveedores` y `producto_proveedor` (Gráfica 6, corregida) |
| `docs/guia17_datos_ejemplo.sql` | 4 proveedores y 19 asignaciones producto–proveedor |
| `models/ProveedorModel.php` | CRUD de proveedores: registrar, listar activos, obtener por id, actualizar, eliminar (borrado lógico `estado = 0`) |
| `controllers/ProveedorController.php` | Controlador estático: valida NIT, razón social, teléfono y correo; patrón PRG |
| `models/ProductoModel.php` | `registrarProductoProveedoresModel()` y `actualizarProductosConProveedoresModel()` con **transacción**; `obtenerTodosProductosConProveedoresModel()` con **LEFT JOIN + GROUP_CONCAT**; `obtenerProveedoresAsignadosModel()`; `eliminarProductoModel()` |
| `controllers/ProductoController.php` | Registrar y actualizar con `proveedores[]`, listar, obtener por id, proveedores asignados, eliminar |
| `views/modules/proveedor_registrar.php` | Formulario de proveedores |
| `views/modules/proveedor_listado.php` | Tabla de proveedores activos (Editar / Eliminar) |
| `views/modules/proveedor_editar.php` | Edición de proveedor |
| `views/modules/producto_registrar.php` | Formulario con **checkboxes** `proveedores[]` (Relación N:M) |
| `views/modules/producto_listado.php` | Productos con categoría y **proveedores concatenados** |
| `views/modules/producto_editar.php` | Edición con los checkboxes de los proveedores ya asignados **marcados** |
| `views/modules/nav.php` | Menús desplegables **Productos** y **Proveedores** |
| `models/Enlaces.php` | Rutas `producto_listado`, `producto_editar`, `proveedor_registrar`, `proveedor_listado`, `proveedor_editar` |
| `controllers/RouterController.php` | Acciones `proveedor_borrar` y `producto_borrar` |
| `index.php` | Importa `ProveedorModel` y `ProveedorController` |
| `instalar.php` | También carga los datos de la Guía 17 |
| `tests/prueba_transaccion.php` | Demuestra el `rollBack()` (ver abajo) |
| `docs/uml/g17_*.puml` | Gráficas 3 (E-R), 4 (MVC), 5 (clases) y 7 (asignación de proveedores) |

## 4. Rutas

| URL | Vista o acción |
|---|---|
| `index.php?action=proveedor_registrar` | Registrar proveedor |
| `index.php?action=proveedor_listado` | Listado de proveedores |
| `index.php?action=proveedor_editar&id=1` | Editar proveedor |
| `index.php?action=proveedor_borrar&id=1` | Borrado lógico del proveedor |
| `index.php?action=producto_registrar` | Registrar producto con proveedores |
| `index.php?action=producto_listado` | Listado de productos con proveedores (`productos` sigue funcionando) |
| `index.php?action=producto_editar&id=1` | Editar producto y sincronizar proveedores |
| `index.php?action=producto_borrar&id=1` | Borrado lógico del producto |

Todas requieren sesión iniciada (`SessionGuard::proteger()`).

## 5. Cómo funciona la transacción

```php
$pdo->beginTransaction();
// 1. INSERT INTO productos ...
$productoId = (int) $pdo->lastInsertId();
// 2. INSERT INTO producto_proveedor (producto_id, proveedor_id) ... por cada checkbox
$pdo->commit();          // todo se guarda junto
// catch: $pdo->rollBack(); // si algo falla, no se guarda NADA
```

Al **editar** se hace en una sola transacción: `UPDATE productos` → `DELETE` de las asignaciones anteriores →
`INSERT` de las marcadas (sincronización de la tabla pivote).

## 6. Pruebas

1. **Proveedores:** registre uno; intente repetir el NIT (muestra error); edite y elimine desde el listado.
2. **Producto con varios proveedores:** marque 2 o 3 checkboxes; en el listado aparecen separados por coma.
3. **Editar:** los proveedores asignados aparecen marcados; desmarque uno y guarde.
4. **Rollback:** abra `tests/prueba_transaccion.php`. Intenta guardar un producto con el proveedor `999999`
   (no existe): la FK falla, se ejecuta `rollBack()` y el producto **no** queda en la base.
5. **Llave primaria compuesta:** en Workbench, insertar dos veces el mismo par
   `(producto_id, proveedor_id)` responde **Error 1062 (Duplicate entry)**.
6. **ON DELETE CASCADE:** al borrar físicamente un producto (`DELETE FROM productos ...`) se borran
   solas sus filas en `producto_proveedor`.
7. `tests/prueba_conexion.php` revisa tablas, llaves foráneas y conteos.

## 7. Ajustes respecto al código de la guía

- **Gráfica 6:** `producto_id INT` en lugar de `INT UNSIGNED` (error 3780, explicado arriba).
- Se agregó `SessionGuard::proteger()` a todas las vistas nuevas y a las acciones `producto_borrar` y `proveedor_borrar`.
- Los `id` se validan con `filter_input(..., FILTER_VALIDATE_INT)` y los checkboxes solo aceptan números enteros positivos.
- Validación en el servidor (código, nombre, precio ≥ 0, stock entero ≥ 0, NIT, correo válido).
- Patrón PRG (redirección) después de registrar o actualizar, para que el formulario no muestre datos viejos
  ni se reenvíe al recargar.
- El listado solo concatena proveedores **activos** (`LEFT JOIN proveedores ... AND pr.estado = 1`):
  un proveedor eliminado deja de aparecer en los productos.
- `rollBack()` solo se ejecuta si la transacción sigue abierta (`inTransaction()`).
- El precio se muestra con `number_format()`; se corrigió el texto "ombre del Producto".
- Se conserva la ruta `productos` de la Guía 16 apuntando al nuevo listado.

## Conexión

MySQL Server 8.0 (Workbench) en `localhost:3306`, base `cursophp_adso` (`models/Conexion.php` y `config/Database.php`).
**Quite la contraseña antes de compartir o subir el proyecto a GitHub.**
