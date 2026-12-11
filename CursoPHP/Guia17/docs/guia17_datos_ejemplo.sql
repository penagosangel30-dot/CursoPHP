-- ==========================================================
-- Guía 17 - Datos de ejemplo: 4 proveedores y sus asignaciones
-- a los productos de ejemplo de la Guía 16 (tabla pivote).
--
-- Ejecutar DESPUÉS de docs/guia16_datos_ejemplo.sql y de
-- docs/guia17_proveedores_pivote.sql. Se puede repetir:
-- INSERT IGNORE no duplica (NIT único y clave primaria compuesta).
-- Los datos de contacto son ficticios.
-- ==========================================================

USE `cursophp_adso`;

INSERT IGNORE INTO proveedores (nit, razon_social, telefono, email, estado) VALUES
('900123456-1', 'Distribuidora Andina S.A.S.',      '601 555 0101', 'ventas@distribuidora-andina.example', 1),
('800234567-2', 'Comercializadora del Tolima Ltda.', '608 555 0202', 'pedidos@comtolima.example',           1),
('901345678-3', 'Mayorista Girardot S.A.S.',        '601 555 0303', 'contacto@mayoristagirardot.example',  1),
('860456789-4', 'Alimentos y Aseo Nacional S.A.',   '601 555 0404', 'compras@aanacional.example',          1);

-- Relación N:M: cada producto puede tener varios proveedores y cada proveedor varios productos.
-- Los id se buscan por el código del producto y el NIT del proveedor.
INSERT IGNORE INTO producto_proveedor (producto_id, proveedor_id)
SELECT p.id, pr.id
FROM (
    SELECT 'BEB-001' AS codigo, '900123456-1' AS nit
    UNION ALL SELECT 'BEB-001', '901345678-3'
    UNION ALL SELECT 'BEB-002', '900123456-1'
    UNION ALL SELECT 'BEB-003', '800234567-2'
    UNION ALL SELECT 'LAC-001', '800234567-2'
    UNION ALL SELECT 'LAC-001', '860456789-4'
    UNION ALL SELECT 'LAC-002', '800234567-2'
    UNION ALL SELECT 'LAC-003', '860456789-4'
    UNION ALL SELECT 'SNK-001', '901345678-3'
    UNION ALL SELECT 'SNK-002', '901345678-3'
    UNION ALL SELECT 'SNK-002', '900123456-1'
    UNION ALL SELECT 'SNK-003', '901345678-3'
    UNION ALL SELECT 'ASE-001', '860456789-4'
    UNION ALL SELECT 'ASE-002', '860456789-4'
    UNION ALL SELECT 'ASE-003', '860456789-4'
    UNION ALL SELECT 'ASE-003', '901345678-3'
    UNION ALL SELECT 'GRA-001', '800234567-2'
    UNION ALL SELECT 'GRA-002', '800234567-2'
    UNION ALL SELECT 'GRA-003', '860456789-4'
) AS asignacion
INNER JOIN productos p    ON p.codigo = asignacion.codigo
INNER JOIN proveedores pr ON pr.nit   = asignacion.nit;

-- Verificación: productos con sus proveedores (3 tablas unidas)
SELECT p.codigo, p.nombre, GROUP_CONCAT(pr.razon_social ORDER BY pr.razon_social SEPARATOR ', ') AS proveedores
FROM productos p
INNER JOIN producto_proveedor pp ON p.id = pp.producto_id
INNER JOIN proveedores pr        ON pp.proveedor_id = pr.id
GROUP BY p.id, p.codigo, p.nombre
ORDER BY p.codigo;
