-- ==========================================================
-- Guía 10 - Base de datos del curso (paso 5 de la sección 6.1)
-- Ejecutar en phpMyAdmin o en la consola de MySQL/MariaDB.
-- ==========================================================

CREATE DATABASE IF NOT EXISTS cursophp_adso
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE cursophp_adso;

-- Tabla base para los módulos de Registro, Ingreso y Usuarios
CREATE TABLE IF NOT EXISTS usuarios (
    id          INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nombre      VARCHAR(100) NOT NULL,
    email       VARCHAR(150) NOT NULL UNIQUE,
    password    VARCHAR(255) NOT NULL,
    fecha_registro TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;
