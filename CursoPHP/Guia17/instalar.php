<?php

declare(strict_types=1);

/**
 * INSTALADOR DE LA BASE DE DATOS (para llevar el proyecto a otro computador)
 *
 * Abrirlo UNA vez en el navegador:  http://localhost/.../guia_16/instalar.php
 *
 * Usa la misma conexión de models/Conexion.php (host, puerto, usuario y contraseña).
 * Crea, solo si no existen: la base cursophp_adso, las tablas usuarios (con "activo"),
 * categorias, productos, proveedores y producto_proveedor (tabla pivote), el usuario demo
 * y los datos de ejemplo de las guías 16 y 17.
 * No borra ni modifica datos existentes, por eso se puede ejecutar varias veces.
 */

require_once __DIR__ . '/models/Conexion.php';

use App\Models\Conexion;

// Reutiliza la configuración de Conexion, pero se conecta al servidor SIN elegir base
// (porque la base todavía puede no existir).
final class Instalador extends Conexion
{
    public function conectarServidor(): PDO
    {
        $dsn = "mysql:host={$this->host};port={$this->port};charset={$this->charset}";
        return new PDO($dsn, $this->user, $this->password, [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        ]);
    }

    public function servidor(): string
    {
        return "{$this->host}:{$this->port} (usuario {$this->user})";
    }

    public function nombreBase(): string
    {
        return $this->dbName;
    }
}

// Separa un archivo .sql en sentencias (quita las líneas de comentario)
function sentenciasDe(string $archivo): array
{
    $lineas = array_filter(
        preg_split('/\R/', (string) file_get_contents($archivo)),
        static fn(string $l): bool => !str_starts_with(ltrim($l), '--')
    );
    $sentencias = preg_split('/;\s*(\R|$)/', implode("\n", $lineas));
    return array_values(array_filter(array_map('trim', $sentencias), static fn(string $s): bool => $s !== ''));
}

$pasos = [];
$exito = true;
$instalador = new Instalador();

try {
    $pdo = $instalador->conectarServidor();
    $pasos[] = ['ok', 'Conexión al servidor MySQL ' . $instalador->servidor() . ' (versión ' . $pdo->getAttribute(PDO::ATTR_SERVER_VERSION) . ')'];

    $scripts = [
        'database.sql'                        => 'Base de datos, usuarios, usuario demo, categorias, productos, proveedores y producto_proveedor',
        'docs/guia16_datos_ejemplo.sql'       => 'Datos de ejemplo: 5 categorías y 15 productos',
        'docs/guia17_datos_ejemplo.sql'       => 'Datos de ejemplo: 4 proveedores y sus asignaciones N:M (tabla pivote)',
    ];

    foreach ($scripts as $archivo => $descripcion) {
        foreach (sentenciasDe(__DIR__ . '/' . $archivo) as $sql) {
            if (stripos($sql, 'SELECT') === 0) {
                continue; // consultas de verificación del script
            }
            $pdo->exec($sql);

            // Base creada en guías anteriores sin la columna "activo" (Guía 14)
            if (stripos($sql, 'CREATE TABLE IF NOT EXISTS `usuarios`') === 0) {
                $tieneActivo = $pdo->query("SHOW COLUMNS FROM usuarios LIKE 'activo'")->fetch();
                if (!$tieneActivo) {
                    $pdo->exec('ALTER TABLE usuarios ADD COLUMN activo TINYINT(1) NOT NULL DEFAULT 1');
                    $pasos[] = ['ok', "Se agregó la columna 'activo' a la tabla usuarios (venía de una guía anterior)"];
                }
            }
        }
        $pasos[] = ['ok', "{$archivo}: {$descripcion}"];
    }

    $pdo->exec('USE `' . $instalador->nombreBase() . '`');
    $conteo = static fn(string $tabla): int => (int) $pdo->query("SELECT COUNT(*) FROM {$tabla}")->fetchColumn();
    $pasos[] = ['ok', 'Registros en ' . $instalador->nombreBase() . ': '
        . $conteo('usuarios') . ' usuario(s), '
        . $conteo('categorias') . ' categoría(s), '
        . $conteo('productos') . ' producto(s), '
        . $conteo('proveedores') . ' proveedor(es), '
        . $conteo('producto_proveedor') . ' asignación(es) producto-proveedor'];
} catch (PDOException $e) {
    $exito = false;
    $pasos[] = ['error', 'Error de MySQL: ' . $e->getMessage()];
}

?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Instalador - Sistema Web MVC ADSO</title>
    <link rel="stylesheet" href="public/css/estilos.css">
</head>
<body>
    <header><div class="container"><h1>Instalador de la base de datos</h1></div></header>
    <main class="contenedor-principal">
        <section>
            <h2><?= $exito ? 'Instalación completada' : 'No se pudo completar la instalación' ?></h2>

            <?php foreach ($pasos as [$tipo, $texto]): ?>
                <div class="alerta <?= $tipo === 'ok' ? 'alerta-exito' : 'alerta-error' ?>" style="max-width:none">
                    <?= htmlspecialchars($texto, ENT_QUOTES, 'UTF-8') ?>
                </div>
            <?php endforeach; ?>

            <?php if ($exito): ?>
                <p>Ya puede ingresar con <strong>demo@sena.edu.co</strong> / <strong>PasswordDemo2026!</strong>
                   y ver las categorías, productos y proveedores.</p>
                <a href="index.php?action=login" class="btn btn-primary">Ir al login</a>
            <?php else: ?>
                <p><strong>Revise en <code>models/Conexion.php</code> y <code>config/Database.php</code>:</strong></p>
                <ul style="margin-left:1.5rem">
                    <li><strong>[2002] ... denegó la conexión:</strong> MySQL está apagado o el puerto no es el correcto.
                        Encienda MySQL en XAMPP y ponga en <code>$port</code> el número de la columna <em>Port(s)</em>.</li>
                    <li><strong>[1045] Access denied:</strong> la contraseña no es la de ese computador.
                        En XAMPP normal es vacía: <code>$password = '';</code></li>
                </ul>
                <p>Después vuelva a cargar esta página.</p>
            <?php endif; ?>
        </section>
    </main>
</body>
</html>
