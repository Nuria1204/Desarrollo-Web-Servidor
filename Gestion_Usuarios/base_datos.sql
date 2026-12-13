CREATE DATABASE IF NOT EXISTS sesiones CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE sesiones;

CREATE TABLE IF NOT EXISTS usuarios (
    id INT AUTO_INCREMENT PRIMARY KEY,
    login VARCHAR(50) NOT NULL UNIQUE,
    nombre_completo VARCHAR(100) NOT NULL,
    password VARCHAR(255) NOT NULL,
    tipo ENUM('admin', 'socio', 'normal') NOT NULL DEFAULT 'normal'
);
