-- 15 productos adicionales para el catálogo.
-- Ejecutar después de importar papeleria_db.sql. Es idempotente: no duplica productos
-- (se identifican por nombre) ni sus movimientos de "Stock inicial".

SET NAMES utf8mb4;

INSERT INTO productos (id_categoria, nombre, descripcion, precio, existencias, activo)
SELECT c.id_categoria, n.nombre, n.descripcion, n.precio, n.existencias, 1
FROM (
    SELECT 'Cuadernos y libretas' AS categoria, 'Cuaderno forma francesa cuadro chico' AS nombre, '100 hojas de cuadro de 5 mm con espiral' AS descripcion, 32.50 AS precio, 40 AS existencias
    UNION ALL SELECT 'Cuadernos y libretas', 'Cuaderno forma italiana raya', '100 hojas de raya, cosido', 28.00, 35
    UNION ALL SELECT 'Cuadernos y libretas', 'Libreta de dibujo', '50 hojas blancas de 120 g', 69.00, 18
    UNION ALL SELECT 'Cuadernos y libretas', 'Notas adhesivas (4 blocks)', '4 blocks de 100 notas de 76 x 76 mm', 54.00, 30
    UNION ALL SELECT 'Cuadernos y libretas', 'Agenda semanal 2027', 'Vista semanal, pasta dura', 189.00, 12
    UNION ALL SELECT 'Escritura', 'Bolígrafos azules (12 piezas)', 'Punto mediano de 1.0 mm', 64.00, 25
    UNION ALL SELECT 'Escritura', 'Plumas de gel de colores (10 piezas)', 'Punto de 0.7 mm, 10 colores', 95.00, 20
    UNION ALL SELECT 'Escritura', 'Marcatextos (6 piezas)', 'Tonos fluorescentes, punta biselada', 72.00, 22
    UNION ALL SELECT 'Escritura', 'Portaminas 0.5 mm', 'Incluye 12 minas HB y goma', 48.00, 15
    UNION ALL SELECT 'Escritura', 'Marcadores permanentes negros (4 piezas)', 'Punta fina, tinta resistente al agua', 58.00, 4
    UNION ALL SELECT 'Material escolar', 'Tijeras escolares punta roma', '13 cm, mango ergonómico', 26.00, 30
    UNION ALL SELECT 'Material escolar', 'Lápiz adhesivo 40 g (3 piezas)', 'Pegamento en barra lavable', 45.00, 28
    UNION ALL SELECT 'Material escolar', 'Juego de geometría', 'Regla de 30 cm, escuadras y transportador', 39.00, 16
    UNION ALL SELECT 'Material escolar', 'Plastilina (10 barras)', '10 colores, no tóxica', 35.00, 3
    UNION ALL SELECT 'Material escolar', 'Calculadora científica', '240 funciones, pantalla de 2 líneas', 289.00, 8
) AS n
INNER JOIN categorias c ON c.nombre = n.categoria
WHERE NOT EXISTS (SELECT 1 FROM productos p WHERE p.nombre = n.nombre);

-- Movimiento de inventario "Stock inicial", registrado por el primer administrador.
INSERT INTO movimientos_inventario (id_producto, id_usuario, tipo, cantidad, observacion)
SELECT p.id_producto, a.id_usuario, 'entrada', p.existencias, 'Stock inicial'
FROM productos p
CROSS JOIN (
    SELECT u.id_usuario
    FROM usuarios u
    INNER JOIN roles r ON r.id_rol = u.id_rol
    WHERE r.nombre = 'administrador'
    ORDER BY u.id_usuario
    LIMIT 1
) AS a
WHERE p.nombre IN (
    'Cuaderno forma francesa cuadro chico', 'Cuaderno forma italiana raya', 'Libreta de dibujo',
    'Notas adhesivas (4 blocks)', 'Agenda semanal 2027', 'Bolígrafos azules (12 piezas)',
    'Plumas de gel de colores (10 piezas)', 'Marcatextos (6 piezas)', 'Portaminas 0.5 mm',
    'Marcadores permanentes negros (4 piezas)', 'Tijeras escolares punta roma',
    'Lápiz adhesivo 40 g (3 piezas)', 'Juego de geometría', 'Plastilina (10 barras)',
    'Calculadora científica'
)
AND NOT EXISTS (
    SELECT 1 FROM movimientos_inventario m
    WHERE m.id_producto = p.id_producto AND m.observacion = 'Stock inicial'
);
