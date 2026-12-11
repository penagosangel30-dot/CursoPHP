-- ==========================================================
-- Guía 17 - Relación Muchos a Muchos (N:M): Productos <-> Proveedores
-- Ejecutar en MySQL Workbench sobre la base del proyecto (cursophp_adso),
-- DESPUÉS de las tablas de la Guía 16 (categorias y productos).
-- Se puede ejecutar varias veces: solo crea lo que falta.
-- ==========================================================

USE `cursophp_adso`;

-- ----------------------------------------------------------
-- 1. Tabla proveedores (Gráfica 3. Modelo Entidad Relación)
--    id es INT UNSIGNED porque la tabla pivote declara
--    proveedor_id INT UNSIGNED (Gráficas 2 y 6).
-- ----------------------------------------------------------
CREATE TABLE IF NOT EXISTS `proveedores` (
    `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `nit` VARCHAR(20) NOT NULL,
    `razon_social` VARCHAR(150) NOT NULL,
    `telefono` VARCHAR(20) NULL,
    `email` VARCHAR(100) NULL,
    `estado` TINYINT(1) NOT NULL DEFAULT 1,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    UNIQUE KEY `uk_proveedores_nit` (`nit`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------------------------------------
-- 2. Tabla pivote producto_proveedor (Gráfica 6)
--    IMPORTANTE: producto_id es INT (no UNSIGNED) porque productos.id
--    se creó como INT en la Guía 16. Con INT UNSIGNED (como aparece en la
--    Gráfica 6) MySQL responde: Error 3780 "Referencing column 'producto_id'
--    and referenced column 'id' in foreign key constraint 'fk_pp_producto'
--    are incompatible". Así lo declara también la Gráfica 2.
-- ----------------------------------------------------------
CREATE TABLE IF NOT EXISTS `producto_proveedor` (
    `producto_id` INT NOT NULL,
    `proveedor_id` INT UNSIGNED NOT NULL,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    -- Clave primaria compuesta para evitar registros duplicados de la misma relación
    PRIMARY KEY (`producto_id`, `proveedor_id`),

    -- Claves foráneas con eliminación en cascada
    CONSTRAINT `fk_pp_producto`
        FOREIGN KEY (`producto_id`)
        REFERENCES `productos` (`id`)
        ON DELETE CASCADE
        ON UPDATE CASCADE,

    CONSTRAINT `fk_pp_proveedor`
        FOREIGN KEY (`proveedor_id`)
        REFERENCES `proveedores` (`id`)
        ON DELETE CASCADE
        ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------------------------------------
-- 3. Verificación de las llaves foráneas de la tabla pivote
-- ----------------------------------------------------------
SELECT CONSTRAINT_NAME, TABLE_NAME, COLUMN_NAME, REFERENCED_TABLE_NAME, REFERENCED_COLUMN_NAME
FROM information_schema.KEY_COLUMN_USAGE
WHERE TABLE_SCHEMA = 'cursophp_adso' AND TABLE_NAME = 'producto_proveedor'
  AND REFERENCED_TABLE_NAME IS NOT NULL;
