CREATE DATABASE IF NOT EXISTS club_deportivo CHARACTER SET utf8mb4 COLLATE utf8mb4_spanish_ci;
USE club_deportivo;

SET SQL_MODE = 'NO_AUTO_VALUE_ON_ZERO';
SET FOREIGN_KEY_CHECKS = 0;
DROP TABLE IF EXISTS citas;
DROP TABLE IF EXISTS testimonio;
DROP TABLE IF EXISTS noticia;
DROP TABLE IF EXISTS producto;
DROP TABLE IF EXISTS servicio;
DROP TABLE IF EXISTS socio;
SET FOREIGN_KEY_CHECKS = 1;

CREATE TABLE socio (
    Id INT NOT NULL AUTO_INCREMENT PRIMARY KEY,
    Nombre VARCHAR(100) NOT NULL,
    DNI VARCHAR(20) NULL,
    Edad INT NULL,
    usuario VARCHAR(50) NOT NULL UNIQUE,
    Correo VARCHAR(120) NULL,
    password VARCHAR(255) NOT NULL,
    Telefono VARCHAR(20) NULL,
    Foto VARCHAR(255) NULL,
    Tipo ENUM('admin','socio') NOT NULL DEFAULT 'socio'
) ENGINE=InnoDB;

CREATE TABLE servicio (
    Id INT AUTO_INCREMENT PRIMARY KEY,
    Descripcion VARCHAR(150) NOT NULL,
    Duracion INT NOT NULL,
    Precio DECIMAL(8,2) NOT NULL
) ENGINE=InnoDB;

CREATE TABLE testimonio (
    Id INT AUTO_INCREMENT PRIMARY KEY,
    Autor INT NOT NULL,
    Contenido TEXT NOT NULL,
    fecha DATE NOT NULL,
    FOREIGN KEY (Autor) REFERENCES socio(Id)
) ENGINE=InnoDB;

CREATE TABLE noticia (
    Id INT AUTO_INCREMENT PRIMARY KEY,
    Titulo VARCHAR(150) NOT NULL,
    Contenido TEXT NOT NULL,
    Imagen VARCHAR(255),
    `Fecha publicación` DATE NOT NULL
) ENGINE=InnoDB;

CREATE TABLE citas (
    socio INT NOT NULL,
    servicio INT NOT NULL,
    Fecha DATE NOT NULL,
    Hora TIME NOT NULL,
    PRIMARY KEY (socio, Fecha, Hora),
    FOREIGN KEY (socio) REFERENCES socio(Id),
    FOREIGN KEY (servicio) REFERENCES servicio(Id)
) ENGINE=InnoDB;

CREATE TABLE producto (
    Id INT AUTO_INCREMENT PRIMARY KEY,
    Nombre VARCHAR(100) NOT NULL,
    Descripcion TEXT NOT NULL,
    Precio DECIMAL(8,2) NOT NULL,
    Stock INT NOT NULL DEFAULT 0
) ENGINE=InnoDB;

INSERT INTO socio (Id,Nombre,DNI,Edad,usuario,Correo,password,Telefono,Foto,Tipo)
VALUES (0,'Administrador',NULL,NULL,'admin',NULL,'$2y$12$zJq4nYxRYEexXrBchLRxxuaaIq.5FtUTGU.LSRz441AB5/hsQyyey',NULL,NULL,'admin');
SET SQL_MODE = DEFAULT;

INSERT INTO socio (Nombre,DNI,Edad,usuario,Correo,password,Telefono,Foto,Tipo) VALUES
('Laura García','12345678A',25,'laura','laura@example.com','$2y$12$3E5/xrNgzNbXal3zVTQIUuNNpxbRMiFveNEMN4LWkufwlG8zWb2AW','600123456','img/socio1.jpg','socio'),
('Carlos López','23456789B',32,'carlos','carlos@example.com','$2y$12$cDBRNi0VbvmaA0qVUNoijexBy3q0P4Eg36965sh0uSu27ta5NVzAy','600234567','img/socio2.jpg','socio'),
('Ana Martín','34567890C',28,'ana','ana@example.com','$2y$12$sQBZCeWT8vymaFKSL31CCuypSQ12VaXcrLh4jga.XIXXLeAj05YVi','600345678','img/socio3.jpg','socio'),
('David Sánchez','45678901D',35,'david','david@example.com','$2y$12$jggKcIEYUmTZFG8G1XyPOeO1KHRkaYbXMmxwguzh5OqxIQEgCCvzK','600456789','img/socio4.jpg','socio');

INSERT INTO servicio (Descripcion,Duracion,Precio) VALUES
('Entrenamiento personal',60,30.00),
('Clases de yoga',45,15.00),
('Entrenamiento funcional',50,20.00);

INSERT INTO testimonio (Autor,Contenido,fecha) VALUES
(1,'Estoy encantada con los entrenamientos y el trato recibido.','2026-11-10'),
(2,'Un club fantástico y con grandes profesionales.','2026-11-15'),
(3,'He conseguido mejorar mi forma física muchísimo.','2026-11-20'),
(4,'Las instalaciones son estupendas.','2026-11-25');

INSERT INTO noticia (Titulo,Contenido,Imagen,`Fecha publicación`) VALUES
('Nuevas clases de yoga','Ya tenemos disponibles nuevas clases de yoga para todos los niveles. Consulta nuestros horarios y reserva tu plaza.','img/noticia1.jpg','2026-11-01'),
('Jornada deportiva','El próximo evento deportivo reunirá a todos nuestros socios en una jornada llena de actividades y diversión.','img/noticia2.jpg','2026-11-10'),
('Nuevos entrenamientos','Incorporamos nuevas rutinas de entrenamiento funcional para mejorar la fuerza y la resistencia.','img/noticia3.jpg','2026-11-15'),
('Promoción especial','Durante este mes ofrecemos precios especiales en nuestros servicios de entrenamiento personal.','img/noticia4.jpg','2026-11-20'),
('Próxima actividad del club','Muy pronto anunciaremos una nueva actividad para todos los socios del club deportivo.','img/noticia5.jpg','2026-12-05');

INSERT INTO citas (socio,servicio,Fecha,Hora) VALUES
(1,1,'2026-12-20','10:00:00'),
(2,2,'2026-12-23','11:00:00'),
(3,3,'2026-12-25','12:00:00'),
(4,1,'2026-12-28','17:00:00');

INSERT INTO producto (Nombre,Descripcion,Precio,Stock) VALUES
('Camiseta del club','Camiseta deportiva oficial del club.',18.00,20),
('Botella reutilizable','Botella para llevar agua a los entrenamientos.',8.50,30),
('Toalla deportiva','Toalla ligera para el gimnasio.',12.00,15);
