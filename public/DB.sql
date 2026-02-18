CREATE TABLE clientes (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100),
    apellido VARCHAR(100),
    rut VARCHAR(12),
    telefono VARCHAR(15),
    email VARCHAR(100),
    total DECIMAL(10,2),
    serial VARCHAR(100),
    foto VARCHAR(255)
);
