-- BiblioRatón
-- Creación de base de datos, usuarios y roles

CREATE DATABASE IF NOT EXISTS biblioteca
CHARACTER SET utf8mb4
COLLATE utf8mb4_0900_ai_ci;

-- Creación de roles
CREATE ROLE 'bib_rol_admin'@'%';
CREATE ROLE 'bib_rol_operador'@'%';
CREATE ROLE 'bib_rol_auditor'@'%';

-- Usuarios de conexión PHP
CREATE USER 'app_login'@'localhost'
IDENTIFIED BY RANDOM PASSWORD;

CREATE USER 'bib_admin'@'localhost'
IDENTIFIED BY RANDOM PASSWORD;

CREATE USER 'bib_operador'@'localhost'
IDENTIFIED BY RANDOM PASSWORD;

CREATE USER 'bib_auditor'@'localhost'
IDENTIFIED BY RANDOM PASSWORD;

-- Usuarios internos de MySQL
CREATE USER 'trigger_runner'@'localhost'
IDENTIFIED BY RANDOM PASSWORD ACCOUNT LOCK;

CREATE USER 'report_runner'@'localhost'
IDENTIFIED BY RANDOM PASSWORD ACCOUNT LOCK;