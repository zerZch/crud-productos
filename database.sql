-- ================================================
-- SCRIPT DE BASE DE DATOS PARA CRUD DE PRODUCTOS
-- ================================================
-- Aplicación: Sistema CRUD de Productos
-- Base de datos: productosdb
-- Fecha: 2025-11-21
-- ================================================

-- Crear la base de datos si no existe
CREATE DATABASE IF NOT EXISTS productosdb
CHARACTER SET utf8mb4
COLLATE utf8mb4_general_ci;

-- Usar la base de datos
USE productosdb;

-- Eliminar la tabla si ya existe (opcional - comentar si no quieres perder datos)
-- DROP TABLE IF EXISTS productos;

-- Crear la tabla productos
CREATE TABLE IF NOT EXISTS productos (
    id INT(11) NOT NULL AUTO_INCREMENT,
    codigo VARCHAR(50) NOT NULL,
    producto VARCHAR(200) NOT NULL,
    precio DECIMAL(10,2) NOT NULL,
    cantidad INT(11) NOT NULL DEFAULT 0,
    fecha_registro TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    fecha_actualizacion TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    INDEX idx_codigo (codigo),
    INDEX idx_producto (producto)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- ================================================
-- DATOS DE EJEMPLO (OPCIONAL)
-- ================================================
-- Puedes descomentar las siguientes líneas para insertar datos de prueba

/*
INSERT INTO productos (codigo, producto, precio, cantidad) VALUES
('PROD001', 'Laptop HP Pavilion 15', 899.99, 15),
('PROD002', 'Mouse Logitech MX Master 3', 99.99, 50),
('PROD003', 'Teclado Mecánico Corsair K95', 179.99, 30),
('PROD004', 'Monitor Samsung 27" 4K', 349.99, 20),
('PROD005', 'Auriculares Sony WH-1000XM4', 279.99, 25),
('PROD006', 'Webcam Logitech C920', 79.99, 40),
('PROD007', 'Disco Duro Externo 2TB Seagate', 69.99, 60),
('PROD008', 'Memoria RAM DDR4 16GB Corsair', 89.99, 35),
('PROD009', 'SSD Samsung 1TB 970 EVO', 129.99, 45),
('PROD010', 'Impresora HP LaserJet Pro', 199.99, 12);
*/

-- ================================================
-- VERIFICAR LA CREACIÓN
-- ================================================
-- Mostrar la estructura de la tabla
DESCRIBE productos;

-- Contar registros en la tabla
SELECT COUNT(*) as total_productos FROM productos;
