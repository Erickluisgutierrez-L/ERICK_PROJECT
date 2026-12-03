-- Esquema de demostración. En phpMyAdmin selecciona primero la base de datos de destino.
-- Importar en una base vacía. No ejecuta CREATE DATABASE ni USE.
SET NAMES utf8mb4;

CREATE TABLE publicadores (
    id_pub INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nombre_pub VARCHAR(120) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE tiendas (
    id_tienda INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nombre_tienda VARCHAR(100) NOT NULL,
    direccion VARCHAR(160) NULL,
    ciudad VARCHAR(80) NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE titulos (
    id_titulo INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    titulo VARCHAR(160) NOT NULL,
    tipo VARCHAR(60) NULL,
    id_pub INT UNSIGNED NOT NULL,
    precio DECIMAL(10,2) UNSIGNED NOT NULL,
    CONSTRAINT fk_titulo_publicador FOREIGN KEY (id_pub) REFERENCES publicadores(id_pub)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO publicadores (nombre_pub) VALUES
('Alba Ediciones'), ('Imprenta Horizonte'), ('Sur Editorial');

INSERT INTO tiendas (nombre_tienda, direccion, ciudad) VALUES
('Librería Naco', 'Av. Tiradentes 32', 'Santo Domingo'),
('Librería Cibao', 'Av. Juan Pablo Duarte 10', 'Santiago'),
('Punto de Lectura Este', 'Calle Duarte 18', 'San Pedro de Macorís');

INSERT INTO titulos (titulo, tipo, id_pub, precio) VALUES
('Atlas del Caribe', 'Historia', 2, 1250.00),
('Crónicas de la ciudad', 'Crónica', 1, 690.50),
('El jardín de papel', 'Novela', 3, 850.00),
('Rutas del Cibao', 'Viajes', 2, 1100.00),
('Una casa junto al mar', 'Novela', 1, 780.00);
