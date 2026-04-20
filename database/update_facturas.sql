-- Agregar columna tipo_comprobante a la tabla facturas
USE techsolutions_inventory;

-- Verificar si la columna ya existe antes de agregarla
ALTER TABLE facturas 
ADD COLUMN IF NOT EXISTS tipo_comprobante ENUM('boleta','factura') NOT NULL DEFAULT 'factura' AFTER pedido_id;

-- Actualizar facturas existentes basándose en el serie_correlativo
UPDATE facturas 
SET tipo_comprobante = CASE 
    WHEN serie_correlativo LIKE 'B001%' THEN 'boleta'
    WHEN serie_correlativo LIKE 'F001%' THEN 'factura'
    ELSE 'factura'
END
WHERE tipo_comprobante = 'factura';

SELECT 'Columna tipo_comprobante agregada correctamente' AS resultado;
