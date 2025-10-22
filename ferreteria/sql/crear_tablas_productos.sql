-- Script para crear la tabla productos en la base de datos ferreteria_db
CREATE TABLE IF NOT EXISTS productos (
    id_producto INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(255) NOT NULL,
    precio DECIMAL(10,2) NOT NULL DEFAULT 0.00,
    stock INT NOT NULL DEFAULT 0,
    descripcion TEXT,
    fecha_creacion TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Datos de ejemplo
INSERT INTO productos (nombre, precio, stock, descripcion) VALUES
('Cemento 50kg', 30.00, 50, 'Cemento gris para construcción'),
('Tornillo M8 x 50', 0.60, 1000, 'Tornillo de acero galvanizado'),
('Pintura látex 1L', 25.50, 120, 'Pintura interior blanco');
