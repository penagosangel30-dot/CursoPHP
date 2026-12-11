-- ==========================================================
-- Guía 16 - Relación Uno a Muchos (1:N): Categorías (1) y Productos (N)
-- Ejecutar sobre la base del proyecto (cursophp_adso) en MySQL Workbench.
-- Se puede ejecutar varias veces: solo crea lo que falta.
-- ==========================================================

USE `cursophp_adso`;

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

-- Verificación de la llave foránea
SELECT CONSTRAINT_NAME, TABLE_NAME, COLUMN_NAME, REFERENCED_TABLE_NAME, REFERENCED_COLUMN_NAME
FROM information_schema.KEY_COLUMN_USAGE
WHERE TABLE_SCHEMA = 'cursophp_adso' AND REFERENCED_TABLE_NAME = 'categorias';

-- Prueba de integridad referencial (opcional, después de crear categorías y productos):
-- DELETE FROM categorias WHERE id = 1;
--   -> Error 1451 (SQLSTATE 23000): no se puede borrar una categoría que tiene productos (ON DELETE RESTRICT)
