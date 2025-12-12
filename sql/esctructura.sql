CREATE DATABASE sgp;
USE sgp;

CREATE TABLE usuarios (
    id INT AUTO_INCREMENT PRIMARY KEY,
    usuario VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    rol ENUM('admin','operador','supervisor') DEFAULT 'operador'
);

CREATE TABLE clientes (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100) NOT NULL,
    rut VARCHAR(12) NOT NULL UNIQUE,
    direccion VARCHAR(150),
    telefono VARCHAR(20)
);

CREATE TABLE polizas (
    id INT AUTO_INCREMENT PRIMARY KEY,
    id_cliente INT NOT NULL,
    tipo VARCHAR(50) NOT NULL,
    cobertura VARCHAR(255),
    prima DECIMAL(10,2) NOT NULL,
    fecha_emision DATE NOT NULL,
    estado ENUM('activa','vencida','pendiente') DEFAULT 'activa',
    FOREIGN KEY (id_cliente) REFERENCES clientes(id)
);

CREATE TABLE pagos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    id_poliza INT NOT NULL,
    monto DECIMAL(10,2) NOT NULL,
    fecha_pago DATE NOT NULL,
    metodo_pago ENUM('efectivo','tarjeta','transferencia') NOT NULL,
    FOREIGN KEY (id_poliza) REFERENCES polizas(id)
);

CREATE TABLE siniestros (
    id INT AUTO_INCREMENT PRIMARY KEY,
    id_poliza INT NOT NULL,
    fecha DATE NOT NULL,
    descripcion TEXT,
    estado ENUM('abierto','en proceso','cerrado') DEFAULT 'abierto',
    FOREIGN KEY (id_poliza) REFERENCES polizas(id)
);
