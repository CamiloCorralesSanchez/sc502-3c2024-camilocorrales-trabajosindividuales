CREATE DATABASE IF NOT EXISTS sc502_productos_p04 CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE sc502_productos_p04;
CREATE TABLE IF NOT EXISTS categorias (
 id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 nombre VARCHAR(80) NOT NULL UNIQUE,
 descripcion VARCHAR(160) NOT NULL DEFAULT ''
) ENGINE=InnoDB;
CREATE TABLE IF NOT EXISTS productos (
 id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 nombre VARCHAR(100) NOT NULL,
 precio DECIMAL(12,2) NOT NULL,
 existencias INT UNSIGNED NOT NULL,
 categoria_id INT UNSIGNED NOT NULL,
 FOREIGN KEY (categoria_id) REFERENCES categorias(id)
) ENGINE=InnoDB;
INSERT IGNORE INTO categorias (id, nombre, descripcion) VALUES
 (1,'Papeleria','Material de oficina'),
 (2,'Tecnologia','Equipo y accesorios'),
 (3,'Limpieza','Insumos de mantenimiento');
INSERT IGNORE INTO productos (id, nombre, precio, existencias, categoria_id) VALUES
 (1,'Cuaderno rayado',1500.00,40,1),
 (2,'Mouse inalambrico',8990.50,15,2),
 (3,'Desinfectante 1L',2300.00,25,3);
