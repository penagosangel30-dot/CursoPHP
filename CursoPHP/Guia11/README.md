# Guía 11 – Persistencia de Datos: Operación CREATE y Procesamiento POST en MVC con PHP 8.x

Programa ADSO (228118) – SENA. Continúa el proyecto de la Guía 10.

## Estructura del proyecto

```
guia_11/
├── config/
│   └── Database.php              # Conexión PDO Singleton (alternativa)
├── controllers/
│   ├── FormularioController.php  # + registrarUsuarioController() (POST, filter_input, password_hash, PRG)
│   └── PaginasController.php     # Página activa del menú
├── models/
│   ├── Conexion.php              # Clase base PDO
│   ├── Enlaces.php               # Lista blanca de módulos (+ 'ok')
│   └── UsuarioModel.php          # extends Conexion: INSERT con prepare() + bindParam()
├── views/
│   ├── modules/
│   │   ├── registro.php          # Formulario POST que llama a registrarUsuarioController()
│   │   ├── ok.php                # Confirmación del registro (destino del patrón PRG)
│   │   ├── nav.php, error404.php, inicio.php, ingreso.php,
│   │   └── usuarios.php, perfil.php, contacto.php, salir.php
│   └── template.php              # Plantilla base (Layout HTML)
├── public/
│   ├── css/estilos.css
│   └── js/app.js
├── docs/uml/
│   └── diagrama_clases_create.puml   # Diagrama de Clases de la guía (Gráfica 1)
├── tests/
│   └── prueba_conexion.php       # Verifica la conexión y las columnas de la tabla usuarios
├── database.sql                  # Script de la base de datos cursophp_adso
└── index.php                     # Front Controller
```

## Instrucciones de ejecución

1. Iniciar Apache y MySQL (XAMPP, WAMP, Laragon o MySQL/MariaDB).
2. Ejecutar `database.sql` en phpMyAdmin, DBeaver o MySQL Workbench.
   > Si ya existe una tabla `usuarios` de la Guía 10 (con la columna `nombre`),
   > quite el comentario de la línea `DROP TABLE IF EXISTS usuarios;` del script
   > antes de ejecutarlo.
3. Copiar la carpeta `guia_11` en `htdocs` y abrir
   `http://localhost/guia_11/index.php?action=registro`.

   O con el servidor embebido de PHP:

   ```
   cd guia_11
   php -S localhost:8000
   ```

   y abrir `http://localhost:8000/index.php?action=registro`.

## Prueba de funcionamiento

1. Diligenciar el formulario y presionar **Registrar**.
2. La aplicación redirige a `index.php?action=ok` (patrón PRG). Al presionar F5 no se reenvía el formulario.
3. En phpMyAdmin, la columna `password` de la tabla `usuarios` contiene un hash que inicia por `$2y$` (60 caracteres).
4. Si se registra de nuevo el mismo usuario o correo, se muestra
   "Error al registrar el usuario…" (el modelo captura el error 1062 *Duplicate entry* y retorna `false`).

## Flujo de la operación CREATE

1. **Vista** `registro.php`: formulario `method="post"` sin `action` (se procesa en `index.php?action=registro`).
2. **Controlador** `registrarUsuarioController()`: recibe `$_POST`, desinfecta con `filter_input()`,
   valida campos obligatorios, longitud y formato del correo, cifra la contraseña con `password_hash()`
   y envía el arreglo al modelo.
3. **Modelo** `UsuarioModel::registrarUsuarioModel()`: hereda de `Conexion`, prepara el `INSERT INTO`,
   vincula con `bindParam()` (`PDO::PARAM_STR`) y ejecuta.
4. **PRG**: si el modelo retorna `true`, `header('Location: index.php?action=ok'); exit();`.

`index.php` inicia `ob_start()` para que la redirección funcione aunque se llame desde la vista
(evita el error *headers already sent*).
