-- ==========================================================
-- Guía 13 - Registros de prueba para verificar la protección XSS
-- Ejecutar en MySQL Workbench o phpMyAdmin DESPUÉS de database.sql.
-- Luego abra index.php?action=usuarios (con sesión iniciada) y revise
-- con el inspector del navegador que las etiquetas aparecen como
-- &lt;b&gt;...&lt;/b&gt; y que el script NO se ejecuta.
-- (La contraseña de ambos registros es la del usuario demo: PasswordDemo2026!)
-- ==========================================================

USE `cursophp_adso`;

INSERT IGNORE INTO `usuarios` (`usuario`, `password`, `email`) VALUES
('<b>Usuario Prueba</b>',
 '$2y$10$Aczk.lEbhvaxHyb/SPMX/uBR/pj9VpetMcZ6.qe4Rz7hjRbRduE7q',
 'xss.negrita@prueba.com'),
('<script>alert(''Aviso de Seguridad'');</script>',
 '$2y$10$Aczk.lEbhvaxHyb/SPMX/uBR/pj9VpetMcZ6.qe4Rz7hjRbRduE7q',
 'xss.script@prueba.com');

-- Para borrar los registros de prueba cuando termine:
-- DELETE FROM `usuarios` WHERE `email` IN ('xss.negrita@prueba.com', 'xss.script@prueba.com');
