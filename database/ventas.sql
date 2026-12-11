-- Base de datos del Sistema de Ventas (UniNorte)
-- Importar en phpMyAdmin (en hosting: seleccione primero la base creada y use "Importar").
-- NOTA: no se precarga ningún usuario; el primero se registra desde la pantalla de Login.

CREATE DATABASE IF NOT EXISTS ventas CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE ventas;
-- (En hosting gratuito, elimine las dos líneas CREATE DATABASE / USE y seleccione su base antes de importar.)

DROP TABLE IF EXISTS tm_producto;
CREATE TABLE tm_producto (
  prod_id   INT(11)      NOT NULL AUTO_INCREMENT,
  prod_nom  VARCHAR(150) NOT NULL,
  fech_crea DATETIME     DEFAULT NULL,
  fech_modi DATETIME     DEFAULT NULL,
  fech_elim DATETIME     DEFAULT NULL,
  est       INT(1)       NOT NULL DEFAULT 1,
  PRIMARY KEY (prod_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

DROP TABLE IF EXISTS tm_usuario;
CREATE TABLE tm_usuario (
  usu_id     INT(11)      NOT NULL AUTO_INCREMENT,
  usu_nom    VARCHAR(150) NOT NULL,
  usu_sesion VARCHAR(150) NOT NULL,
  usu_clave  VARCHAR(255) NOT NULL,
  fech_crea  DATETIME     DEFAULT NULL,
  fech_modi  DATETIME     DEFAULT NULL,
  fech_elim  DATETIME     DEFAULT NULL,
  est        INT(1)       NOT NULL DEFAULT 1,
  PRIMARY KEY (usu_id),
  KEY idx_usu_sesion (usu_sesion)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO tm_producto (prod_nom, fech_crea, est) VALUES
('Gaseosa Pulp Pomelo 1L', NOW(), 1),
('Agua en botella 1.5L', NOW(), 1),
('Arroz Tipo 1 1kg', NOW(), 1),
('Azúcar Blanca 1kg', NOW(), 1),
('Aceite de Girasol 900ml', NOW(), 1),
('Fideos Tallarín 500g', NOW(), 1),
('Harina de Trigo 1kg', NOW(), 1),
('Leche Entera 1L', NOW(), 1),
('Yerba Mate 500g', NOW(), 1),
('Galletitas Dulces 300g', NOW(), 1),
('Jabón en Polvo 800g', NOW(), 1),
('Papel Higiénico x4', NOW(), 1),
('Cerveza Lata 473ml', NOW(), 0),
('Jugo en Caja 1L', NOW(), 0),
('Mayonesa 500g', NOW(), 0),
('Detergente 750ml', NOW(), 0);
