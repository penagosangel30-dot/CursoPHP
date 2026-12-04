-- ==========================================================
-- Guía 11 - Script SQL para Creación de la Base de Datos
-- Ejecutar en phpMyAdmin, DBeaver o MySQL Workbench.
--
-- IMPORTANTE: si ya existe una tabla "usuarios" creada en la guía 10
-- (con la columna "nombre"), bórrela primero quitando el comentario
-- de la línea DROP TABLE de abajo; de lo contrario el registro fallará
-- porque la tabla no tiene la columna "usuario".
-- ==========================================================

CREATE DATABASE IF NOT EXISTS `cursophp_adso` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

USE `cursophp_adso`;

-- DROP TABLE IF EXISTS `usuarios`;

CREATE TABLE IF NOT EXISTS `usuarios` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `usuario` VARCHAR(50) NOT NULL UNIQUE,
    `password` VARCHAR(255) NOT NULL,
    `email` VARCHAR(100) NOT NULL UNIQUE,
    `fecha_registro` DATETIME DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
