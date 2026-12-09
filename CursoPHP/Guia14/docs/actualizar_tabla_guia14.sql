-- ==========================================================
-- Guía 14 - Paso 1 (Gráfica 1): ajuste de la tabla usuarios
-- para el Borrado Lógico (Soft Delete).
--
-- Ejecútelo UNA sola vez sobre la base que ya tiene de las guías 11 a 13
-- (en MySQL Workbench: pegar en una pestaña de consulta y presionar el rayo).
-- Si responde "Duplicate column name 'activo'", la columna ya existe: no hay que hacer nada.
-- ==========================================================

USE `cursophp_adso`;

ALTER TABLE usuarios
ADD COLUMN activo TINYINT(1) NOT NULL DEFAULT 1;

-- Verificación: todos los usuarios existentes quedan activos (activo = 1)
SELECT id, usuario, email, activo FROM usuarios;
