CREATE DATABASE IF NOT EXISTS club_deportivo
CHARACTER SET utf8mb4
COLLATE utf8mb4_spanish_ci;

USE club_deportivo;

CREATE TABLE socio (
    Id INT AUTO_INCREMENT PRIMARY KEY,
    Nombre VARCHAR(100) NOT NULL,
    Edad INT NOT NULL,
    usuario VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    Telefono VARCHAR(20) NOT NULL,
    Foto VARCHAR(255)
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

INSERT INTO socio (Nombre, Edad, usuario, password, Telefono, Foto) VALUES
('Laura García', 25, 'laura', '1234', '600123456', 'img/socio1.jpg'),
('Carlos López', 32, 'carlos', '1234', '600234567', 'img/socio2.jpg'),
('Ana Martín', 28, 'ana', '1234', '600345678', 'img/socio3.jpg'),
('David Sánchez', 35, 'david', '1234', '600456789', 'img/socio4.jpg');

INSERT INTO servicio (Descripcion, Duracion, Precio) VALUES
('Entrenamiento personal', 60, 30.00),
('Clases de yoga', 45, 15.00),
('Entrenamiento funcional', 50, 20.00);

INSERT INTO testimonio (Autor, Contenido, fecha) VALUES
(1, 'Estoy encantada con los entrenamientos y el trato recibido.', '2026-11-10'),
(2, 'Un club fantástico y con grandes profesionales.', '2026-11-15'),
(3, 'He conseguido mejorar mi forma física muchísimo.', '2026-11-20'),
(4, 'Las instalaciones son estupendas.', '2026-11-25');

INSERT INTO noticia (Titulo, Contenido, Imagen, `Fecha publicación`) VALUES
('Nuevas clases de yoga', 'Ya tenemos disponibles nuevas clases de yoga para todos los niveles. Consulta nuestros horarios y reserva tu plaza.', 'img/noticia1.jpg', '2026-11-01'),
('Jornada deportiva', 'El próximo evento deportivo reunirá a todos nuestros socios en una jornada llena de actividades y diversión.', 'img/noticia2.jpg', '2026-11-10'),
('Nuevos entrenamientos', 'Incorporamos nuevas rutinas de entrenamiento funcional para mejorar la fuerza y la resistencia.', 'img/noticia3.jpg', '2026-11-15'),
('Promoción especial', 'Durante este mes ofrecemos precios especiales en nuestros servicios de entrenamiento personal.', 'img/noticia4.jpg', '2026-11-20'),
('Próxima actividad del club', 'Muy pronto anunciaremos una nueva actividad para todos los socios del club deportivo.', 'img/noticia5.jpg', '2026-12-05');

INSERT INTO citas (socio, servicio, Fecha, Hora) VALUES
(1, 1, '2026-11-20', '10:00:00'),
(2, 2, '2026-12-03', '11:00:00'),
(3, 3, '2026-12-05', '12:00:00'),
(4, 1, '2026-12-10', '17:00:00');
