-- Base de datos para la práctica de SQL injection + AWS WAF
-- IES Camp de Morvedre - Departamento de Informática
-- ATENCIÓN: datos ficticios. Las contraseñas se guardan en claro A PROPÓSITO (mala práctica).

SET NAMES utf8mb4;

DROP DATABASE IF EXISTS labsqli;
CREATE DATABASE labsqli CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE labsqli;

CREATE TABLE usuarios (
    id        INT AUTO_INCREMENT PRIMARY KEY,
    usuario   VARCHAR(30)  NOT NULL UNIQUE,
    password  VARCHAR(50)  NOT NULL,
    nombre    VARCHAR(60)  NOT NULL,
    email     VARCHAR(80)  NOT NULL,
    rol       ENUM('admin','profesor','alumno') NOT NULL DEFAULT 'alumno',
    saldo     DECIMAL(8,2) NOT NULL DEFAULT 0
);

INSERT INTO usuarios (usuario, password, nombre, email, rol, saldo) VALUES
('admin',    'S3cr3t0_Adm1n!', 'Administrador del sistema', 'admin@labsqli.local',  'admin',    9999.99),
('mgarcia',  'profe2026',      'María García López',        'mgarcia@labsqli.local', 'profesor',  250.00),
('jperez',   'qwerty',         'Juan Pérez Martí',          'jperez@labsqli.local',  'profesor',  180.50),
('lsanchez', 'futbol123',      'Lucía Sánchez Ferrer',      'lsanchez@labsqli.local','alumno',     15.75),
('afuster',  'contraseña',     'Andreu Fuster Climent',     'afuster@labsqli.local', 'alumno',     42.00),
('pnavarro', '123456',         'Paula Navarro Ruiz',        'pnavarro@labsqli.local','alumno',      7.30),
('dmolina',  'morvedre',       'David Molina Torres',       'dmolina@labsqli.local', 'alumno',     63.10),
('cvidal',   'FLAG{sqli_superada}', 'Carla Vidal Roig',     'cvidal@labsqli.local',  'alumno',      0.00);

-- Usuario de aplicación (sin privilegios de administración de MySQL)
DROP USER IF EXISTS 'labuser'@'localhost';
CREATE USER 'labuser'@'localhost' IDENTIFIED BY 'labpass';
GRANT SELECT ON labsqli.* TO 'labuser'@'localhost';
FLUSH PRIVILEGES;
