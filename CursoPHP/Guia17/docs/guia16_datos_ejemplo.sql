-- ==========================================================
-- Guía 16 - Datos de ejemplo: 5 categorías y 15 productos
-- (los mismos registrados desde la aplicación en cursophp_adso)
--
-- Ejecutar DESPUÉS de docs/guia16_categorias_productos.sql.
-- Se puede ejecutar varias veces: INSERT IGNORE no duplica
-- (nombre de categoría y código de producto son UNIQUE).
-- El id de cada categoría se busca por su nombre, así la llave
-- foránea queda correcta aunque los id sean otros.
-- ==========================================================

USE `cursophp_adso`;

-- Tabla padre: categorías
INSERT IGNORE INTO categorias (nombre, descripcion, estado) VALUES
('Bebidas', 'Gaseosas, jugos, aguas y bebidas hidratantes', 1),
('Lácteos', 'Leche, quesos, yogures y derivados lácteos', 1),
('Snacks',  'Papas, galletas, maní y otros pasabocas', 1),
('Aseo',    'Productos de limpieza para el hogar', 1),
('Granos',  'Arroz, fríjol, lenteja y otros granos', 1);

-- Tabla hija: productos (categoria_id = id de la categoría por nombre)
INSERT IGNORE INTO productos (categoria_id, codigo, nombre, precio, stock, estado)
SELECT c.id, p.codigo, p.nombre, p.precio, p.stock, 1
FROM (
    SELECT 'Bebidas' AS categoria, 'BEB-001' AS codigo, 'Gaseosa cola 1.5 L' AS nombre, 6500.00 AS precio, 24 AS stock
    UNION ALL SELECT 'Bebidas', 'BEB-002', 'Jugo de naranja 1 L',        5200.00, 18
    UNION ALL SELECT 'Bebidas', 'BEB-003', 'Agua sin gas 600 ml',        2000.00, 48
    UNION ALL SELECT 'Lácteos', 'LAC-001', 'Leche entera 1 L',           4800.00, 30
    UNION ALL SELECT 'Lácteos', 'LAC-002', 'Queso campesino 500 g',     12500.00, 12
    UNION ALL SELECT 'Lácteos', 'LAC-003', 'Yogur de fresa 1 L',         7900.00, 15
    UNION ALL SELECT 'Snacks',  'SNK-001', 'Papas fritas 150 g',         4500.00, 40
    UNION ALL SELECT 'Snacks',  'SNK-002', 'Galletas de chocolate x 12', 5800.00, 25
    UNION ALL SELECT 'Snacks',  'SNK-003', 'Maní salado 200 g',          3900.00, 30
    UNION ALL SELECT 'Aseo',    'ASE-001', 'Detergente en polvo 1 kg',  11900.00, 20
    UNION ALL SELECT 'Aseo',    'ASE-002', 'Lavaloza líquido 500 ml',    6200.00, 22
    UNION ALL SELECT 'Aseo',    'ASE-003', 'Blanqueador 2 L',            7500.00, 16
    UNION ALL SELECT 'Granos',  'GRA-001', 'Arroz blanco 1 kg',          4900.00, 50
    UNION ALL SELECT 'Granos',  'GRA-002', 'Fríjol rojo 500 g',          6800.00, 26
    UNION ALL SELECT 'Granos',  'GRA-003', 'Lenteja 500 g',              3600.00, 35
) AS p
INNER JOIN categorias c ON c.nombre = p.categoria;

-- Verificación con INNER JOIN (igual al listado de la aplicación)
SELECT p.id, p.codigo, p.nombre, c.nombre AS categoria, p.precio, p.stock
FROM productos p
INNER JOIN categorias c ON p.categoria_id = c.id
WHERE p.estado = 1
ORDER BY c.nombre, p.codigo;
