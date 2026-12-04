# Guía 10 – Fundamentos de la Arquitectura MVC, Conexión Segura con PDO y Estructura Base en PHP 8.x

Programa ADSO (228118) – SENA

## Estructura del proyecto

```
guia_10/
├── config/
│   └── Database.php              # Clase de conexión PDO singleton o estática
├── controllers/
│   ├── FormularioController.php  # Controlador para la plantilla principal
│   └── PaginasController.php     # Controlador de navegación
├── models/
│   ├── Conexion.php              # Modelo base de conexión (PDO)
│   └── Enlaces.php               # Lista blanca de módulos (enrutamiento seguro)
├── views/
│   ├── modules/
│   │   ├── inicio.php            # Módulo de vista inicial
│   │   ├── registro.php          # Registro de usuarios (página por defecto)
│   │   ├── ingreso.php
│   │   ├── usuarios.php
│   │   ├── perfil.php            # Taller 8.3 – Ejercicio 2
│   │   ├── contacto.php          # Módulo de vista contacto
│   │   ├── salir.php
│   │   ├── nav.php               # Menú de navegación modular
│   │   └── error404.php          # Vista de error de navegación
│   └── template.php              # Plantilla base (Layout HTML)
├── public/
│   ├── css/estilos.css           # Estilos CSS
│   └── js/app.js                 # Scripts cliente
├── docs/
│   ├── cursophp_adso.sql         # Script para crear la base de datos
│   └── uml/
│       ├── diagrama_paquetes.puml       # 7.1 Diagrama de Paquetes
│       ├── diagrama_clases.puml         # 7.2 Diagrama de Clases
│       └── diagrama_clases_perfil.puml  # Taller 8.3 – Ejercicio 3 (PerfilController)
├── tests/
│   └── prueba_conexion.php       # Prueba de conexión PDO (6.2)
└── index.php                     # Punto de entrada principal (Front Controller)
```

## Instrucciones de ejecución

1. Copiar la carpeta `guia_10` en la carpeta pública del servidor
   (ejemplo: `C:/xampp/htdocs/guia_10/`).
2. Iniciar Apache y MySQL desde XAMPP / WAMP / Laragon.
3. Crear la base de datos `cursophp_adso` ejecutando `docs/cursophp_adso.sql` en phpMyAdmin.
4. Abrir en el navegador: `http://localhost/guia_10/index.php`

Con el servidor embebido de PHP (desde la carpeta `guia_10`):

```
php -S localhost:8000
```

y abrir `http://localhost:8000/index.php`.

## Pruebas de funcionamiento (sección 6.2)

| Prueba | URL | Resultado esperado |
|---|---|---|
| Navegación normal | `index.php?action=registro`, `?action=ingreso`, `?action=usuarios` | Se carga el módulo en `<main>` sin romper cabecera ni menú |
| Ruta inexistente | `index.php?action=archivo_inexistente` | Vista `error404.php` |
| Path Traversal | `index.php?action=../../etc/passwd` | Vista `error404.php` |
| Conexión PDO | `php tests/prueba_conexion.php` | Retorna objeto `PDO`; con credenciales malas no hay Fatal Error, el fallo va al log |

## Taller 8.3 – Ejercicio 1 (Análisis)

Se usa una **lista blanca** porque incluir directamente
`include "views/modules/" . $_GET['action'] . ".php";` permite que el usuario
manipule la ruta (por ejemplo `?action=../../config/Database`) y cargue
cualquier archivo del servidor. El ataque que se evita es la
**Inclusión Local de Archivos (LFI – Local File Inclusion)**, que suele
combinarse con **Path Traversal** (recorrido de directorios con `../`).
Con la lista blanca solo se pueden cargar los módulos registrados en `Enlaces.php`;
cualquier otro valor muestra `error404.php`.

## Taller 8.3 – Ejercicio 2 (Modificación)

Se agregó el módulo `views/modules/perfil.php`, la clave `'perfil'` en la lista
blanca de `models/Enlaces.php` y el enlace **Perfil** en `views/modules/nav.php`.
