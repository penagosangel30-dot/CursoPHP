-- database.sql
-- Ejecutar una sola vez en phpMyAdmin (pestaña SQL) con el usuario root.

-- 1. Base de datos
CREATE DATABASE IF NOT EXISTS sena_adso_db
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

-- 2. Usuario que usa la aplicación (solo con los permisos necesarios)
CREATE USER IF NOT EXISTS 'adso_user'@'localhost' IDENTIFIED BY 'SeguraPass2026!';
GRANT SELECT, INSERT, UPDATE, DELETE ON sena_adso_db.* TO 'adso_user'@'localhost';
FLUSH PRIVILEGES;

USE sena_adso_db;

-- 3. Tabla de usuarios (Ejercicios 3.3.1 a 3.3.3)
CREATE TABLE IF NOT EXISTS usuarios (
    id_usuario INT AUTO_INCREMENT PRIMARY KEY,
    nombre     VARCHAR(100) NOT NULL,
    email      VARCHAR(150) NOT NULL UNIQUE,
    rol        VARCHAR(30)  NOT NULL
);

INSERT IGNORE INTO usuarios (id_usuario, nombre, email, rol) VALUES
    (1,   'Ana López',    'ana@sena.edu.co',    'Administrador'),
    (2,   'Pedro Pérez',  'pedro@sena.edu.co',  'Instructor'),
    (3,   'Carlos Gómez', 'carlos@sena.edu.co', 'Aprendiz'),
    (105, 'Laura Martínez', 'laura@sena.edu.co', 'Aprendiz');

-- 4. Tabla de empresas clientes (Reto 3.4.2)
CREATE TABLE IF NOT EXISTS empresas (
    id_empresa       INT AUTO_INCREMENT PRIMARY KEY,
    nit              VARCHAR(12)  NOT NULL UNIQUE,
    razon_social     VARCHAR(150) NOT NULL,
    email            VARCHAR(150) NOT NULL,
    telefono         CHAR(10)     NOT NULL,
    municipio        VARCHAR(50)  NOT NULL,
    numero_empleados INT UNSIGNED NOT NULL,
    fecha_registro   TIMESTAMP    DEFAULT CURRENT_TIMESTAMP
);
