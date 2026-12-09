-- ==========================================================
-- Guías 10 a 16 - Base de datos del proyecto cursophp_adso
-- Ejecutar en phpMyAdmin, DBeaver o MySQL Workbench.
--
-- Nota: la guía menciona la base "curso_php_mvc"; este proyecto usa
-- "cursophp_adso" (la misma de las guías 10 y 11) para conservar los
-- usuarios ya registrados. Si su instructor exige "curso_php_mvc",
-- cambie el nombre aquí y en $dbName de models/Conexion.php y config/Database.php.
--
-- Si la tabla "usuarios" ya existe (guías 11 a 13) y no tiene la columna "activo",
-- ejecute docs/actualizar_tabla_guia14.sql.
--
-- Si existe una tabla "usuarios" de la Guía 10 (columna "nombre"),
-- quite el comentario de la línea DROP TABLE antes de ejecutar.
-- ==========================================================

CREATE DATABASE IF NOT EXISTS `cursophp_adso` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

USE `cursophp_adso`;

-- DROP TABLE IF EXISTS `usuarios`;

CREATE TABLE IF NOT EXISTS `usuarios` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `usuario` VARCHAR(50) NOT NULL UNIQUE,
    `password` VARCHAR(255) NOT NULL,
    `email` VARCHAR(100) NOT NULL UNIQUE,
    `fecha_registro` DATETIME DEFAULT CURRENT_TIMESTAMP,
    `activo` TINYINT(1) NOT NULL DEFAULT 1   -- Guía 14: borrado lógico (1 = activo, 0 = eliminado)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Usuario de prueba (sección 3.3.5 de la guía)
--   Correo:     demo@sena.edu.co
--   Contraseña: PasswordDemo2026!
-- Hash generado con password_hash('PasswordDemo2026!', PASSWORD_BCRYPT)
INSERT IGNORE INTO `usuarios` (`usuario`, `password`, `email`) VALUES
('demo', '$2y$10$Aczk.lEbhvaxHyb/SPMX/uBR/pj9VpetMcZ6.qe4Rz7hjRbRduE7q', 'demo@sena.edu.co');

-- ==========================================================
-- Guía 16 - Relación 1:N Categorías / Productos
-- ==========================================================

-- Tabla Padre: Categorías (Gráfica 1)
CREATE TABLE IF NOT EXISTS categorias (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100) NOT NULL UNIQUE,
    descripcion TEXT NULL,
    estado TINYINT(1) DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Tabla Hija: Productos (Relación 1:N) (Gráfica 2)
CREATE TABLE IF NOT EXISTS productos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    categoria_id INT NOT NULL,
    codigo VARCHAR(50) NOT NULL UNIQUE,
    nombre VARCHAR(150) NOT NULL,
    precio DECIMAL(10,2) NOT NULL,
    stock INT NOT NULL DEFAULT 0,
    estado TINYINT(1) DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_productos_categorias
        FOREIGN KEY (categoria_id) REFERENCES categorias(id)
        ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
